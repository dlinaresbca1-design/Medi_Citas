<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\HorarioAtencion;
use App\Models\Medico;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Franjas libres de un médico en una fecha (RF-10, HU-010):
 *   - solo dentro de sus horarios activos de ese día de la semana (BR-009);
 *   - sin las ocupadas por citas confirmadas (BR-002); las canceladas,
 *     reprogramadas, atendidas o no asistidas no ocupan la franja;
 *   - en la fecha actual, solo las que empiezan después de ahora;
 *   - ninguna en un feriado de Bolivia: el centro está cerrado (BR-014, RF-29).
 * La hora es la de la aplicación (America/La_Paz, config/app.php).
 *
 * El módulo Citas usará franjaLibre() para validar una reserva.
 */
class DisponibilidadService
{
    public function __construct(private FeriadoService $feriados) {}

    /** @return array<int, array{hora_inicio: string, hora_fin: string, horario_atencion_id: int}> */
    public function franjasLibres(Medico $medico, CarbonInterface $fecha): array
    {
        $fecha = Carbon::parse($fecha->toDateString());
        $ahora = now();

        if ($fecha->lt($ahora->copy()->startOfDay()) || $this->feriados->esFeriado($fecha)) {
            return [];
        }

        $horarios = HorarioAtencion::activos()
            ->where('medico_id', $medico->id)
            ->where('dia_semana', $fecha->dayOfWeekIso)
            ->orderBy('hora_inicio')
            ->get();

        $ocupadas = Cita::confirmadas()
            ->where('medico_id', $medico->id)
            ->whereDate('fecha', $fecha->toDateString())
            ->get(['hora_inicio', 'hora_fin'])
            ->map(fn (Cita $c) => [HorarioAtencion::aMinutos($c->hora_inicio), HorarioAtencion::aMinutos($c->hora_fin)]);

        $libres = [];
        foreach ($horarios as $horario) {
            foreach ($horario->franjas() as $franja) {
                $inicio = HorarioAtencion::aMinutos($franja['inicio']);
                $fin = HorarioAtencion::aMinutos($franja['fin']);

                if ($fecha->copy()->setTime(intdiv($inicio, 60), $inicio % 60)->lte($ahora)) {
                    continue; // pasada o en curso
                }
                if ($ocupadas->contains(fn ($o) => $o[0] < $fin && $o[1] > $inicio)) {
                    continue; // ocupada por una cita confirmada
                }

                $libres[] = [
                    'hora_inicio' => $franja['inicio'],
                    'hora_fin' => $franja['fin'],
                    'horario_atencion_id' => $horario->id,
                ];
            }
        }

        usort($libres, fn ($a, $b) => strcmp($a['hora_inicio'], $b['hora_inicio']));

        return $libres;
    }

    /** La franja que empieza a $horaInicio está libre? Devuelve la franja o null. */
    public function franjaLibre(Medico $medico, CarbonInterface $fecha, string $horaInicio): ?array
    {
        $horaInicio = substr($horaInicio, 0, 5);

        foreach ($this->franjasLibres($medico, $fecha) as $franja) {
            if ($franja['hora_inicio'] === $horaInicio) {
                return $franja;
            }
        }

        return null;
    }
}
