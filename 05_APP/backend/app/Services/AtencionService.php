<?php

namespace App\Services;

use App\Models\Atencion;
use App\Models\AtencionVersion;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Atención médica (FR-017 a FR-019):
 *   - solo el médico asignado a la cita registra su atención o su inasistencia (BR-007);
 *   - solo sobre citas Confirmadas y a partir de la hora de la cita;
 *   - registrar la atención pasa la cita a Atendida; las correcciones guardan
 *     antes una copia del registro vigente en atencion_versiones (NFR-007).
 */
class AtencionService
{
    /** Médico asociado al usuario, o null si el usuario no tiene ficha de médico (HU-017 CA-11). */
    public static function medicoDe(User $user): ?Medico
    {
        return Medico::where('user_id', $user->id)->first();
    }

    public function registrar(Cita $cita, User $user, array $datos): Atencion
    {
        return DB::transaction(function () use ($cita, $user, $datos) {
            $cita = $this->bloquearPropia($cita, $user);
            $this->exigirConfirmadaYComenzada($cita, 'registrar la atención');

            if ($cita->atencion()->exists()) {
                throw ValidationException::withMessages(['cita' => 'Esta cita ya tiene una atención registrada.']);
            }

            $atencion = Atencion::create([...$this->soloClinicos($datos), 'cita_id' => $cita->id, 'user_id' => $user->id]);
            $cita->update(['estado' => Cita::ATENDIDA]);

            return $atencion;
        });
    }

    /** Corrección: el registro vigente pasa a ser una versión anterior y se guarda el nuevo. */
    public function corregir(Cita $cita, User $user, array $datos): Atencion
    {
        return DB::transaction(function () use ($cita, $user, $datos) {
            $cita = $this->bloquearPropia($cita, $user);
            $atencion = Atencion::where('cita_id', $cita->id)->lockForUpdate()->first();

            if ($cita->estado !== Cita::ATENDIDA || $atencion === null) {
                throw ValidationException::withMessages(['cita' => 'Solo se puede corregir la atención de una cita Atendida.']);
            }

            AtencionVersion::create([
                'atencion_id' => $atencion->id,
                'version' => (int) AtencionVersion::where('atencion_id', $atencion->id)->max('version') + 1,
                ...$atencion->only(Atencion::CAMPOS_CLINICOS),
                'user_id' => $atencion->user_id,
                'created_at' => $atencion->updated_at ?? $atencion->created_at,
            ]);

            $atencion->update([...$this->soloClinicos($datos), 'user_id' => $user->id]);

            return $atencion->refresh();
        });
    }

    public function marcarInasistencia(Cita $cita, User $user): Cita
    {
        return DB::transaction(function () use ($cita, $user) {
            $cita = $this->bloquearPropia($cita, $user);
            $this->exigirConfirmadaYComenzada($cita, 'marcar la inasistencia');

            $cita->update(['estado' => Cita::NO_ASISTIO]);

            return $cita;
        });
    }

    /** Lanza 403 si la cita no es del médico del usuario (BR-007, BR-011). */
    public function exigirPropia(Cita $cita, User $user): Medico
    {
        $medico = self::medicoDe($user);

        if ($medico === null || (int) $cita->medico_id !== (int) $medico->id) {
            throw new AuthorizationException('Solo el médico asignado a la cita puede hacer esta operación.');
        }

        return $medico;
    }

    private function bloquearPropia(Cita $cita, User $user): Cita
    {
        $cita = Cita::whereKey($cita->id)->lockForUpdate()->firstOrFail();
        $this->exigirPropia($cita, $user);

        if ($cita->archivado_en !== null) {
            throw ValidationException::withMessages(['cita' => 'La cita está archivada y no se puede modificar.']);
        }

        return $cita;
    }

    private function exigirConfirmadaYComenzada(Cita $cita, string $accion): void
    {
        if ($cita->estado !== Cita::CONFIRMADA) {
            throw ValidationException::withMessages([
                'cita' => "No se puede {$accion} de una cita en estado ".mb_strtolower(Cita::ESTADOS[$cita->estado] ?? $cita->estado).'.',
            ]);
        }

        if (! $cita->yaComenzo()) {
            throw ValidationException::withMessages(['cita' => "Todavía no es la hora de la cita: no se puede {$accion}."]);
        }
    }

    private function soloClinicos(array $datos): array
    {
        $clinicos = array_intersect_key($datos, array_flip(Atencion::CAMPOS_CLINICOS));
        $clinicos['requiere_proxima_visita'] = (bool) ($datos['requiere_proxima_visita'] ?? false);

        return $clinicos;
    }

    public static function datosAtencion(Atencion $a, bool $conVersiones = false): array
    {
        $datos = [
            'id' => $a->id,
            'diagnostico' => $a->diagnostico,
            'receta' => $a->receta,
            'indicaciones' => $a->indicaciones,
            'examenes_solicitados' => $a->examenes_solicitados,
            'requiere_proxima_visita' => $a->requiere_proxima_visita,
            'registrada_por' => $a->registradaPor ? trim($a->registradaPor->nombres.' '.$a->registradaPor->apellidos) : null,
            'creada' => $a->created_at?->toIso8601String(),
            'actualizada' => $a->updated_at?->toIso8601String(),
        ];

        if ($conVersiones) {
            $datos['versiones'] = $a->versiones()->with('registradaPor')->get()->map(fn (AtencionVersion $v) => [
                'version' => $v->version,
                'diagnostico' => $v->diagnostico,
                'receta' => $v->receta,
                'indicaciones' => $v->indicaciones,
                'examenes_solicitados' => $v->examenes_solicitados,
                'requiere_proxima_visita' => $v->requiere_proxima_visita,
                'registrada_por' => $v->registradaPor ? trim($v->registradaPor->nombres.' '.$v->registradaPor->apellidos) : null,
                'registrada' => $v->created_at?->toIso8601String(),
            ])->values();
        }

        return $datos;
    }
}
