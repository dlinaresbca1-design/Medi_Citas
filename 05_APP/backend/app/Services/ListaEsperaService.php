<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\HorarioAtencion;
use App\Models\ListaEspera;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\User;
use App\Notifications\FranjaLiberadaNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

/**
 * Lista de espera (RF-27).
 *   - Un paciente se anota para un médico y una fecha futura en la que el
 *     médico atiende pero no quedan franjas libres.
 *   - Cuando una cita confirmada de ese médico y esa fecha se cancela o se
 *     reprograma, se avisa por correo a todos los inscritos vigentes, en orden
 *     de inscripción. No se reserva nada automáticamente: la franja es de
 *     quien reserve primero (las reglas BR-001 y BR-002 se aplican igual).
 *   - Al reservar con ese médico ese día, su inscripción pasa a "reservada".
 */
class ListaEsperaService
{
    public function __construct(private DisponibilidadService $disponibilidad, private FeriadoService $feriados) {}

    public function inscribir(Paciente $paciente, int $medicoId, string $fecha, User $registra): ListaEspera
    {
        $medico = Medico::find($medicoId);
        if ($medico === null || ! $medico->esReservable()) {
            throw ValidationException::withMessages(['medico_id' => 'El médico no está disponible para nuevas reservas.']);
        }

        $dia = Carbon::createFromFormat('Y-m-d', $fecha)->startOfDay();
        if ($dia->lt(now()->startOfDay())) {
            throw ValidationException::withMessages(['fecha' => 'No puede anotarse para una fecha pasada.']);
        }

        $feriado = $this->feriados->feriadoDe($dia); // BR-014: ese día no se atiende
        if ($feriado !== null) {
            throw ValidationException::withMessages(['fecha' => FeriadoService::mensaje($dia->toDateString(), $feriado)]);
        }

        $atiende = HorarioAtencion::activos()->where('medico_id', $medico->id)->where('dia_semana', $dia->dayOfWeekIso)->exists();
        if (! $atiende) {
            throw ValidationException::withMessages(['fecha' => 'El médico no atiende ese día.']);
        }

        if ($this->disponibilidad->franjasLibres($medico, $dia) !== []) {
            throw ValidationException::withMessages(['fecha' => 'Todavía hay franjas libres ese día: reserve directamente.']);
        }

        // BR-001: si ya tiene una cita confirmada ese día no podría reservar otra.
        $yaTieneCita = Cita::confirmadas()->where('paciente_id', $paciente->id)->whereDate('fecha', $dia->toDateString())->exists();
        if ($yaTieneCita) {
            throw ValidationException::withMessages(['fecha' => CitaService::YA_TIENE_CITA]);
        }

        $duplicada = ListaEspera::vigentes()
            ->where('paciente_id', $paciente->id)->where('medico_id', $medico->id)
            ->whereDate('fecha', $dia->toDateString())->exists();
        if ($duplicada) {
            throw ValidationException::withMessages(['fecha' => 'Ya está en la lista de espera de este médico para ese día.']);
        }

        return ListaEspera::create([
            'paciente_id' => $paciente->id,
            'medico_id' => $medico->id,
            'fecha' => $dia->toDateString(),
            'estado' => ListaEspera::ACTIVA,
            'user_id' => $registra->id,
        ]);
    }

    public function retirar(ListaEspera $inscripcion, Paciente $paciente): ListaEspera
    {
        if ($inscripcion->paciente_id !== $paciente->id) {
            throw new AuthorizationException('No puede modificar la lista de espera de otro paciente.');
        }
        if (! in_array($inscripcion->estado, [ListaEspera::ACTIVA, ListaEspera::AVISADA], true)) {
            throw ValidationException::withMessages(['lista_espera' => 'Esta inscripción ya no está vigente.']);
        }

        $inscripcion->update(['estado' => ListaEspera::RETIRADA]);

        return $inscripcion;
    }

    /**
     * Se liberó la franja de $liberada (cancelada o reprogramada): avisa a los
     * inscritos activos de ese médico y esa fecha. Devuelve cuántos se avisaron.
     * Un fallo del correo no deshace la cancelación: se registra en el log.
     */
    public function avisarFranjaLiberada(Cita $liberada): int
    {
        if ($liberada->inicio()->lte(now())) {
            return 0; // la franja ya pasó: nadie puede usarla
        }

        $inscritos = ListaEspera::with('paciente.user')
            ->where('estado', ListaEspera::ACTIVA)
            ->where('medico_id', $liberada->medico_id)
            ->whereDate('fecha', $liberada->fecha->toDateString())
            ->orderBy('created_at')->orderBy('id')
            ->get();

        $liberada->loadMissing('medico.user');

        foreach ($inscritos as $inscripcion) {
            $inscripcion->update(['estado' => ListaEspera::AVISADA, 'avisado_en' => now()]);

            $correo = self::correoDe($inscripcion->paciente);
            if ($correo === null) {
                continue; // sin correo: verá el aviso en su lista de espera
            }

            try {
                Notification::route('mail', $correo)->notify(new FranjaLiberadaNotification($inscripcion, $liberada));
            } catch (\Throwable $e) {
                Log::warning('No se pudo enviar el aviso de lista de espera.', ['lista_espera_id' => $inscripcion->id, 'error' => $e->getMessage()]);
            }
        }

        return $inscritos->count();
    }

    /** El paciente reservó con ese médico ese día: su inscripción ya se cumplió. */
    public function marcarReservada(Cita $cita): void
    {
        ListaEspera::vigentes()
            ->where('paciente_id', $cita->paciente_id)
            ->where('medico_id', $cita->medico_id)
            ->whereDate('fecha', $cita->fecha->toDateString())
            ->update(['estado' => ListaEspera::RESERVADA, 'updated_at' => now()]);
    }

    /** Correo de contacto del paciente: el de su ficha o, si no tiene, el de su cuenta. */
    public static function correoDe(Paciente $paciente): ?string
    {
        return $paciente->correo ?: $paciente->user?->email;
    }

    public static function datos(ListaEspera $l): array
    {
        return [
            'id' => $l->id,
            'fecha' => $l->fecha->toDateString(),
            'medico_id' => $l->medico_id,
            'medico' => $l->medico?->nombreCompleto(),
            'especialidad' => $l->medico?->especialidad?->nombre,
            'centro_medico' => $l->medico?->centroMedico?->nombre,
            'estado' => $l->estado,
            'estado_texto' => ListaEspera::ESTADOS[$l->estado] ?? $l->estado,
            'avisado_en' => $l->avisado_en?->format('d/m/Y H:i'),
            'vigente' => in_array($l->estado, [ListaEspera::ACTIVA, ListaEspera::AVISADA], true),
        ];
    }
}
