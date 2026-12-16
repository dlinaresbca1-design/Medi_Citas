<?php

namespace App\Services;

use App\Models\CentroMedico;
use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Medico;
use Illuminate\Support\Carbon;

/**
 * Reportes (RF-21, RF-22). Solo cifras y datos no clínicos (BR-013):
 * nunca se consulta la tabla atenciones. Las citas archivadas no se incluyen.
 *
 * Categorías del reporte de citas (H-01, propuesta del análisis BDD):
 *   programadas   = Confirmadas cuya hora todavía no llega
 *   pendientes    = Confirmadas cuya hora ya pasó sin registrar atención ni inasistencia (H-02)
 *   atendidas, canceladas, no asistidas = sus estados
 *   reprogramadas = categoría propia (la cita nueva se cuenta aparte)
 */
class ReporteService
{
    public const CATEGORIAS = [
        'programadas' => 'Programadas',
        'pendientes' => 'Pendientes de registrar',
        'atendidas' => 'Atendidas',
        'canceladas' => 'Canceladas',
        'no_asistidas' => 'No asistidas',
        'reprogramadas' => 'Reprogramadas',
    ];

    public const PERIODOS = ['dia' => 'Día', 'semana' => 'Semana', 'mes' => 'Mes'];

    public static function categoria(Cita $c): string
    {
        return match ($c->estado) {
            Cita::CONFIRMADA => $c->yaComenzo() ? 'pendientes' : 'programadas',
            Cita::ATENDIDA => 'atendidas',
            Cita::CANCELADA => 'canceladas',
            Cita::NO_ASISTIO => 'no_asistidas',
            default => 'reprogramadas',
        };
    }

    /** HU-021: cantidades por categoría y listado de las citas del rango (por fecha de la cita). */
    public function citas(array $f): array
    {
        $citas = Cita::with(['paciente', 'medico.user', 'especialidad', 'centroMedico'])
            ->noArchivadas()
            ->whereDate('fecha', '>=', $f['desde'])
            ->whereDate('fecha', '<=', $f['hasta'])
            ->when($f['centro_medico_id'] ?? null, fn ($q, $id) => $q->where('centro_medico_id', $id))
            ->when($f['medico_id'] ?? null, fn ($q, $id) => $q->where('medico_id', $id))
            ->when($f['especialidad_id'] ?? null, fn ($q, $id) => $q->where('especialidad_id', $id))
            ->when($f['estado'] ?? null, fn ($q, $e) => $q->where('estado', $e))
            ->orderBy('fecha')->orderBy('hora_inicio')
            ->get();

        $resumen = array_fill_keys(array_keys(self::CATEGORIAS), 0);
        $filas = [];

        foreach ($citas as $c) {
            $categoria = self::categoria($c);
            $resumen[$categoria]++;
            $filas[] = [
                'id' => $c->id,
                'fecha' => $c->fecha->toDateString(),
                'hora' => substr($c->hora_inicio, 0, 5),
                'paciente' => trim($c->paciente->nombres.' '.$c->paciente->apellidos),
                'medico' => $c->medico?->nombreCompleto(),
                'especialidad' => $c->especialidad?->nombre,
                'centro_medico' => $c->centroMedico?->nombre,
                'estado' => $c->estado,
                'estado_texto' => Cita::ESTADOS[$c->estado] ?? $c->estado,
                'categoria' => $categoria,
            ];
        }

        return [
            'filtros' => $this->describirFiltros($f),
            'resumen' => collect(self::CATEGORIAS)
                ->map(fn ($texto, $clave) => ['clave' => $clave, 'categoria' => $texto, 'cantidad' => $resumen[$clave]])
                ->values()->all(),
            'total' => count($filas),
            'filas' => $filas,
        ];
    }

    /**
     * HU-022: pacientes distintos con al menos una cita Atendida en el período,
     * por centro y en total. La fecha de atención es la fecha de la cita (H-12).
     * Semana: de lunes a domingo. Un paciente atendido en dos centros cuenta en
     * cada centro, pero una sola vez en el total.
     */
    public function atendidos(string $periodo, string $fecha): array
    {
        [$desde, $hasta] = $this->rango($periodo, $fecha);

        $atenciones = Cita::noArchivadas()
            ->where('estado', Cita::ATENDIDA)
            ->whereDate('fecha', '>=', $desde->toDateString())
            ->whereDate('fecha', '<=', $hasta->toDateString())
            ->get(['paciente_id', 'centro_medico_id']);

        $porCentro = CentroMedico::orderBy('nombre')->get(['id', 'nombre'])
            ->map(fn (CentroMedico $c) => [
                'centro_medico' => $c->nombre,
                'pacientes' => $atenciones->where('centro_medico_id', $c->id)->pluck('paciente_id')->unique()->count(),
            ])->values()->all();

        return [
            'filtros' => [
                'periodo' => $periodo,
                'periodo_texto' => self::PERIODOS[$periodo],
                'desde' => $desde->toDateString(),
                'hasta' => $hasta->toDateString(),
                'descripcion' => $this->describirPeriodo($periodo, $desde, $hasta),
            ],
            'por_centro' => $porCentro,
            'total' => $atenciones->pluck('paciente_id')->unique()->count(),
        ];
    }

    /**
     * RF-28 Indicador de inasistencias: entre las citas ya cerradas del rango
     * (Atendidas + No asistió), cuántas fueron inasistencias, por especialidad
     * y por médico. Tasa = No asistió / cerradas × 100. Las citas confirmadas,
     * canceladas o reprogramadas no cuentan: no se sabe si el paciente faltó.
     * Sin información clínica (BR-013).
     */
    public function inasistencias(array $f): array
    {
        $citas = Cita::with(['medico.user', 'especialidad'])
            ->noArchivadas()
            ->whereIn('estado', [Cita::ATENDIDA, Cita::NO_ASISTIO])
            ->whereDate('fecha', '>=', $f['desde'])
            ->whereDate('fecha', '<=', $f['hasta'])
            ->when($f['centro_medico_id'] ?? null, fn ($q, $id) => $q->where('centro_medico_id', $id))
            ->get(['id', 'estado', 'medico_id', 'especialidad_id']);

        $fila = function (string $nombre, $grupo): array {
            $faltas = $grupo->where('estado', Cita::NO_ASISTIO)->count();
            $cerradas = $grupo->count();

            return [
                'nombre' => $nombre,
                'atendidas' => $cerradas - $faltas,
                'no_asistio' => $faltas,
                'cerradas' => $cerradas,
                'tasa' => $cerradas > 0 ? round($faltas * 100 / $cerradas, 1) : null,
            ];
        };
        $ordenar = fn (array $filas) => collect($filas)
            ->sortBy([['tasa', 'desc'], ['no_asistio', 'desc'], ['nombre', 'asc']])->values()->all();

        $porEspecialidad = $citas->groupBy('especialidad_id')
            ->map(fn ($g) => $fila($g->first()->especialidad?->nombre ?? '—', $g))->all();
        $porMedico = $citas->groupBy('medico_id')
            ->map(fn ($g) => $fila($g->first()->medico?->nombreCompleto() ?? '—', $g) + [
                'especialidad' => $g->first()->especialidad?->nombre,
            ])->all();

        $centro = isset($f['centro_medico_id']) ? CentroMedico::find($f['centro_medico_id'])?->nombre : null;

        return [
            'filtros' => [
                'desde' => $f['desde'],
                'hasta' => $f['hasta'],
                'centro_medico_id' => $f['centro_medico_id'] ?? null,
                'descripcion' => 'Del '.self::fecha($f['desde']).' al '.self::fecha($f['hasta']).($centro ? ' · '.$centro : ' · Todos los centros'),
            ],
            'total' => $fila('Total', $citas),
            'por_especialidad' => $ordenar($porEspecialidad),
            'por_medico' => $ordenar($porMedico),
        ];
    }

    /** @return array{0: Carbon, 1: Carbon} */
    public function rango(string $periodo, string $fecha): array
    {
        $dia = Carbon::createFromFormat('Y-m-d', $fecha)->startOfDay();

        return match ($periodo) {
            'semana' => [$dia->copy()->startOfWeek(Carbon::MONDAY), $dia->copy()->endOfWeek(Carbon::SUNDAY)->startOfDay()],
            'mes' => [$dia->copy()->startOfMonth(), $dia->copy()->endOfMonth()->startOfDay()],
            default => [$dia, $dia->copy()],
        };
    }

    public static function fecha(string $iso): string
    {
        return Carbon::createFromFormat('Y-m-d', $iso)->format('d/m/Y');
    }

    private function describirPeriodo(string $periodo, Carbon $desde, Carbon $hasta): string
    {
        return match ($periodo) {
            'dia' => 'Día '.$desde->format('d/m/Y'),
            'semana' => 'Semana del '.$desde->format('d/m/Y').' al '.$hasta->format('d/m/Y'),
            default => 'Mes de '.mb_strtolower($this->mes($desde->month)).' de '.$desde->year,
        };
    }

    private function mes(int $n): string
    {
        return ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'][$n - 1];
    }

    private function describirFiltros(array $f): array
    {
        $partes = ['Del '.self::fecha($f['desde']).' al '.self::fecha($f['hasta'])];

        if (! empty($f['centro_medico_id'])) {
            $partes[] = 'Centro: '.(CentroMedico::whereKey($f['centro_medico_id'])->value('nombre') ?? '—');
        }
        if (! empty($f['especialidad_id'])) {
            $partes[] = 'Especialidad: '.(Especialidad::whereKey($f['especialidad_id'])->value('nombre') ?? '—');
        }
        if (! empty($f['medico_id'])) {
            $partes[] = 'Médico: '.(Medico::with('user')->find($f['medico_id'])?->nombreCompleto() ?? '—');
        }
        if (! empty($f['estado'])) {
            $partes[] = 'Estado: '.(Cita::ESTADOS[$f['estado']] ?? $f['estado']);
        }

        return ['desde' => $f['desde'], 'hasta' => $f['hasta'], 'descripcion' => implode(' · ', $partes)];
    }
}
