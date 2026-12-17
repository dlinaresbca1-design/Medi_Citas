<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Ciclo de vida de las citas (RF-11 a RF-14, y aviso a la lista de espera RF-27):
 *   reservar  -> confirmada
 *   cancelar  -> cancelada (libera la franja)
 *   reprogramar -> la original pasa a reprogramada y se crea una nueva
 *                  confirmada vinculada, todo en una sola transacción.
 *
 * Concurrencia (BR-002, RNF-08): cada operación bloquea la fila del médico
 * y la del paciente (SELECT ... FOR UPDATE) antes de comprobar la franja, así
 * dos reservas de la misma franja se atienden una tras otra. Además, en
 * PostgreSQL la restricción EXCLUDE y el índice único parcial de la tabla
 * citas rechazan cualquier duplicado; ese error se traduce al mismo aviso.
 */
class CitaService
{
    public const FRANJA_NO_DISPONIBLE = 'La franja elegida ya no está disponible. Elija otra.';

    public const YA_TIENE_CITA = 'El paciente ya tiene una cita confirmada ese día (solo se permite una por día).';

    public function __construct(
        private DisponibilidadService $disponibilidad,
        private ListaEsperaService $listaEspera,
        private FeriadoService $feriados,
    ) {}

    public function reservar(Paciente $paciente, int $medicoId, string $fecha, string $hora, ?string $motivo, User $registra): Cita
    {
        $cita = $this->conTraduccionDeConflictos(fn () => DB::transaction(function () use ($paciente, $medicoId, $fecha, $hora, $motivo, $registra) {
            $medico = $this->bloquearMedico($medicoId);
            $paciente = Paciente::whereKey($paciente->id)->lockForUpdate()->firstOrFail();

            if (! $paciente->estado) {
                throw ValidationException::withMessages(['paciente_id' => 'El paciente no está activo.']);
            }

            $dia = $this->validarFecha($fecha);
            $franja = $this->validarFranja($medico, $dia, $hora);
            $this->validarUnaPorDia($paciente, $dia);

            return $this->crear($paciente, $medico, $dia, $franja, $motivo, $registra);
        }));

        $this->trasConfirmar(fn () => $this->listaEspera->marcarReservada($cita)); // RF-27

        return $cita;
    }

    public function cancelar(Cita $cita, User $actor): Cita
    {
        $cita = DB::transaction(function () use ($cita, $actor) {
            $cita = Cita::whereKey($cita->id)->lockForUpdate()->firstOrFail();
            $this->autorizar($cita, $actor);
            $this->validarAdmiteCambios($cita, 'cancelar');

            $cita->update(['estado' => Cita::CANCELADA]);

            return $cita;
        });

        // RF-27: la franja quedó libre; se avisa a la lista de espera después
        // de confirmar la cancelación (un fallo no la deshace).
        $this->trasConfirmar(fn () => $this->listaEspera->avisarFranjaLiberada($cita));

        return $cita;
    }

    public function reprogramar(Cita $cita, string $fecha, string $hora, User $actor): Cita
    {
        $nueva = $this->conTraduccionDeConflictos(fn () => DB::transaction(function () use ($cita, $fecha, $hora, $actor) {
            $original = Cita::whereKey($cita->id)->lockForUpdate()->firstOrFail();
            $this->autorizar($original, $actor);
            $this->validarAdmiteCambios($original, 'reprogramar');

            $medico = $this->bloquearMedico($original->medico_id);
            $paciente = Paciente::whereKey($original->paciente_id)->lockForUpdate()->firstOrFail();
            $dia = $this->validarFecha($fecha);

            if ($dia->isSameDay($original->fecha) && substr($hora, 0, 5) === substr($original->hora_inicio, 0, 5)) {
                throw ValidationException::withMessages(['hora_inicio' => 'Elija una franja distinta de la cita actual.']);
            }

            // La original deja de estar activa antes de validar la nueva:
            // así no cuenta para BR-001 (reprogramar al mismo día) y su franja
            // queda libre. Si algo falla, la transacción deshace este cambio.
            $original->update(['estado' => Cita::REPROGRAMADA]);

            $franja = $this->validarFranja($medico, $dia, $hora);
            $this->validarUnaPorDia($paciente, $dia);

            return $this->crear($paciente, $medico, $dia, $franja, $original->motivo, $actor, $original->id);
        }));

        // RF-27: la franja original quedó libre.
        $this->trasConfirmar(function () use ($nueva) {
            $this->listaEspera->avisarFranjaLiberada(Cita::findOrFail($nueva->cita_original_id));
            $this->listaEspera->marcarReservada($nueva);
        });

        return $nueva;
    }

    /** Paciente: solo sus citas. Personal administrativo: cualquiera (BR-010). */
    public function autorizar(Cita $cita, User $actor): void
    {
        if ($actor->tieneRol(Rol::PERSONAL_ADMINISTRATIVO)) {
            return;
        }

        $esPropia = $actor->tieneRol(Rol::PACIENTE)
            && Paciente::whereKey($cita->paciente_id)->where('user_id', $actor->id)->exists();

        if (! $esPropia) {
            throw new AuthorizationException('No puede modificar la cita de otro paciente.');
        }
    }

    private function bloquearMedico(int $medicoId): Medico
    {
        $medico = Medico::whereKey($medicoId)->lockForUpdate()->first();

        if ($medico === null || ! $medico->esReservable()) {
            throw ValidationException::withMessages(['medico_id' => 'El médico no está disponible para nuevas reservas.']);
        }

        return $medico;
    }

    private function validarFecha(string $fecha): Carbon
    {
        $dia = Carbon::createFromFormat('Y-m-d', $fecha)->startOfDay();

        if ($dia->lt(now()->startOfDay())) {
            throw ValidationException::withMessages(['fecha' => 'No se pueden reservar citas en fechas pasadas.']);
        }

        // BR-014 / RF-29: en un feriado los centros no atienden (para todos los roles).
        $feriado = $this->feriados->feriadoDe($dia);
        if ($feriado !== null) {
            throw ValidationException::withMessages(['fecha' => FeriadoService::mensaje($dia->toDateString(), $feriado)]);
        }

        return $dia;
    }

    /** BR-002 y BR-009: la franja existe en el horario, es futura y está libre. */
    private function validarFranja(Medico $medico, Carbon $dia, string $hora): array
    {
        $franja = $this->disponibilidad->franjaLibre($medico, $dia, $hora);

        if ($franja === null) {
            throw ValidationException::withMessages(['hora_inicio' => self::FRANJA_NO_DISPONIBLE]);
        }

        return $franja;
    }

    /** BR-001: una sola cita confirmada por paciente y día. */
    private function validarUnaPorDia(Paciente $paciente, Carbon $dia): void
    {
        $existe = Cita::confirmadas()
            ->where('paciente_id', $paciente->id)
            ->whereDate('fecha', $dia->toDateString())
            ->exists();

        if ($existe) {
            throw ValidationException::withMessages(['fecha' => self::YA_TIENE_CITA]);
        }
    }

    /** BR-003: solo citas confirmadas y hasta 2 horas antes (inclusivo). */
    private function validarAdmiteCambios(Cita $cita, string $accion): void
    {
        if ($cita->estado !== Cita::CONFIRMADA) {
            throw ValidationException::withMessages([
                'cita' => "No se puede {$accion} una cita en estado ".mb_strtolower(Cita::ESTADOS[$cita->estado] ?? $cita->estado).'.',
            ]);
        }

        if (! $cita->admiteCambios()) {
            throw ValidationException::withMessages([
                'cita' => "Solo se puede {$accion} hasta ".Cita::HORAS_LIMITE_CAMBIO.' horas antes de la hora de la cita.',
            ]);
        }
    }

    private function crear(Paciente $paciente, Medico $medico, Carbon $dia, array $franja, ?string $motivo, User $registra, ?int $originalId = null): Cita
    {
        return Cita::create([
            'paciente_id' => $paciente->id,
            'medico_id' => $medico->id,
            'especialidad_id' => $medico->especialidad_id,
            'centro_medico_id' => $medico->centro_medico_id,
            'horario_atencion_id' => $franja['horario_atencion_id'],
            'fecha' => $dia->toDateString(),
            'hora_inicio' => $franja['hora_inicio'],
            'hora_fin' => $franja['hora_fin'],
            'motivo' => $motivo,
            'estado' => Cita::CONFIRMADA,
            'cita_original_id' => $originalId,
            'user_id' => $registra->id,
        ]);
    }

    /**
     * Si la base de datos rechaza la cita por sus restricciones (otra reserva
     * simultánea ganó la franja o el día), se responde como un rechazo normal.
     */
    private function conTraduccionDeConflictos(callable $operacion): Cita
    {
        try {
            return $operacion();
        } catch (QueryException $e) {
            $codigo = (string) ($e->errorInfo[0] ?? $e->getCode());
            $mensaje = $e->getMessage();

            if ($codigo === '23P01' || str_contains($mensaje, 'citas_medico_sin_solape_excl')) {
                throw ValidationException::withMessages(['hora_inicio' => self::FRANJA_NO_DISPONIBLE]);
            }
            if (str_contains($mensaje, 'citas_paciente_fecha_confirmada_unique')
                || str_contains($mensaje, 'citas.paciente_id, citas.fecha')) { // PostgreSQL / SQLite
                throw ValidationException::withMessages(['fecha' => self::YA_TIENE_CITA]);
            }

            throw $e;
        }
    }

    /** Datos de una cita para el frontend. $conPaciente: para el personal y el Administrador. */
    public static function datos(Cita $c, bool $conPaciente = false): array
    {
        $datos = [
            'id' => $c->id,
            'fecha' => $c->fecha->toDateString(),
            'hora_inicio' => substr($c->hora_inicio, 0, 5),
            'hora_fin' => substr($c->hora_fin, 0, 5),
            'estado' => $c->estado,
            'estado_texto' => Cita::ESTADOS[$c->estado] ?? $c->estado,
            'motivo' => $c->motivo,
            'medico_id' => $c->medico_id,
            'medico' => $c->medico?->nombreCompleto(),
            'especialidad' => $c->especialidad?->nombre,
            'centro_medico' => $c->centroMedico?->nombre,
            'cita_original_id' => $c->cita_original_id,
            'admite_cambios' => $c->admiteCambios(),
        ];

        if ($conPaciente) {
            $datos['paciente_id'] = $c->paciente_id;
            $datos['paciente'] = $c->paciente ? trim($c->paciente->nombres.' '.$c->paciente->apellidos) : null;
            $datos['documento_identidad'] = $c->paciente?->documento_identidad;
        }

        return $datos;
    }

    /**
     * Efectos de la lista de espera (RF-27) que ocurren después de confirmar
     * la reserva, la cancelación o la reprogramación. Si fallan (por ejemplo,
     * porque falta la tabla lista_espera o se cayó el correo), la operación
     * principal ya quedó guardada: se registra el error en el log y no se
     * responde con un error que haría creer al usuario que no se guardó.
     */
    private function trasConfirmar(callable $efecto): void
    {
        try {
            // En su propia transacción (o punto de guardado, si ya hay una
            // abierta): en PostgreSQL un error invalida la transacción
            // externa completa si no se aísla.
            DB::transaction(fn () => $efecto());
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
