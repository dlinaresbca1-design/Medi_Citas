<?php

namespace App\Services;

use App\Models\HorarioAtencion;
use Illuminate\Validation\ValidationException;

/**
 * Reglas de los horarios de atención (FR-009, HU-009):
 *   - fin posterior al inicio y franja que quepa (RN-06);
 *   - sin solape entre horarios activos del mismo médico y día, con rangos
 *     semiabiertos [inicio, fin): 08:00-12:00 y 12:00-16:00 son consecutivos
 *     y se aceptan (RN-02, BDD-CAT-009-04).
 * En PostgreSQL la restricción EXCLUDE de la tabla lo garantiza también.
 */
class HorarioService
{
    public function validarRango(string $inicio, string $fin, int $duracion, string $campo = 'hora_fin'): void
    {
        $i = HorarioAtencion::aMinutos($inicio);
        $f = HorarioAtencion::aMinutos($fin);

        if ($f <= $i) {
            throw ValidationException::withMessages([$campo => 'La hora de fin debe ser posterior a la hora de inicio.']);
        }
        if ($duracion > $f - $i) {
            throw ValidationException::withMessages([
                'duracion_franja_minutos' => 'La duración de la franja no cabe en el horario.',
            ]);
        }
    }

    /** Lanza un error si [inicio, fin) se cruza con otro horario activo del médico ese día. */
    public function validarSinSolape(int $medicoId, int $dia, string $inicio, string $fin, ?int $ignorarId = null): void
    {
        $i = HorarioAtencion::aMinutos($inicio);
        $f = HorarioAtencion::aMinutos($fin);

        $choque = HorarioAtencion::query()
            ->activos()
            ->where('medico_id', $medicoId)
            ->where('dia_semana', $dia)
            ->when($ignorarId, fn ($q) => $q->whereKeyNot($ignorarId))
            ->get()
            ->first(fn (HorarioAtencion $h) => HorarioAtencion::aMinutos($h->hora_inicio) < $f
                && HorarioAtencion::aMinutos($h->hora_fin) > $i);

        if ($choque) {
            throw ValidationException::withMessages([
                'hora_inicio' => sprintf(
                    'Se solapa con el horario del %s de %s a %s.',
                    mb_strtolower(HorarioAtencion::DIAS[$dia]),
                    substr($choque->hora_inicio, 0, 5),
                    substr($choque->hora_fin, 0, 5)
                ),
            ]);
        }
    }
}
