<?php

namespace App\Http\Controllers;

use App\Models\CentroMedico;
use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Services\Exportacion\PdfSimple;
use App\Services\Exportacion\XlsxSimple;
use App\Services\ReporteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

/**
 * Reportes (RF-21 a RF-23) e indicador de inasistencias (RF-28), solo Administrador y Contabilidad (BR-012).
 * La exportación usa exactamente la misma consulta que la pantalla, así el
 * archivo contiene los mismos datos (HU-023). Fechas dd/mm/aaaa, horas 24 h
 * en America/La_Paz. Sin información clínica (BR-013).
 */
class ReporteController extends Controller
{
    private const PRIMERO_GENERE = 'Primero genere un reporte para poder exportarlo.';

    public function __construct(private ReporteService $servicio) {}

    public function filtros(): JsonResponse
    {
        return response()->json([
            'centros' => CentroMedico::orderBy('nombre')->get(['id', 'nombre']),
            'especialidades' => Especialidad::orderBy('nombre')->get(['id', 'nombre']),
            'medicos' => Medico::with('user')->get()->map(fn (Medico $m) => ['id' => $m->id, 'nombre' => $m->nombreCompleto()])->sortBy('nombre')->values(),
            'estados' => collect(Cita::ESTADOS)->map(fn ($t, $v) => ['value' => $v, 'label' => $t])->values(),
            'periodos' => collect(ReporteService::PERIODOS)->map(fn ($t, $v) => ['value' => $v, 'label' => $t])->values(),
        ]);
    }

    public function citas(Request $request): JsonResponse
    {
        return response()->json($this->servicio->citas($this->filtrosCitas($request)));
    }

    public function atendidos(Request $request): JsonResponse
    {
        [$periodo, $fecha] = $this->filtrosAtendidos($request);

        return response()->json($this->servicio->atendidos($periodo, $fecha));
    }

    /** RF-28: indicador de inasistencias por especialidad y por médico. */
    public function inasistencias(Request $request): JsonResponse
    {
        $f = $request->validate(
            [
                'desde' => ['required', 'date_format:Y-m-d'],
                'hasta' => ['required', 'date_format:Y-m-d', 'after_or_equal:desde'],
                'centro_medico_id' => ['nullable', 'integer'],
            ],
            [
                'desde.required' => 'Indique la fecha inicial.',
                'hasta.required' => 'Indique la fecha final.',
                'date_format' => 'La fecha no es válida.',
                'hasta.after_or_equal' => 'El rango de fechas no es válido: la fecha final es anterior a la inicial.',
            ]
        );

        return response()->json($this->servicio->inasistencias($f));
    }

    public function exportarCitas(Request $request): Response
    {
        $formato = $this->formato($request);
        $r = $this->servicio->citas($this->filtrosCitas($request, true));

        $encabezados = ['Fecha', 'Hora', 'Paciente', 'Médico', 'Especialidad', 'Centro', 'Estado'];
        $filas = array_map(fn ($f) => [
            ReporteService::fecha($f['fecha']), $f['hora'], $f['paciente'], $f['medico'], $f['especialidad'], $f['centro_medico'], $f['estado_texto'],
        ], $r['filas']);
        $resumen = array_map(fn ($c) => [$c['categoria'], $c['cantidad']], $r['resumen']);
        $resumen[] = ['Total', $r['total']];

        $nombre = 'reporte-citas_'.str_replace('-', '', $r['filtros']['desde']).'-'.str_replace('-', '', $r['filtros']['hasta']);

        if ($formato === 'pdf') {
            $pdf = (new PdfSimple($this->pie($request)))
                ->titulo('Reporte de citas')
                ->texto($r['filtros']['descripcion'])
                ->espacio()
                ->tabla(['Categoría', 'Cantidad'], [220, 80], $resumen)
                ->espacio(14)
                ->texto('Listado de citas ('.$r['total'].')', 11, true)
                ->espacio(4);
            $r['filas'] === []
                ? $pdf->texto('No hay citas en el rango y filtros indicados.')
                : $pdf->tabla($encabezados, [70, 45, 165, 150, 120, 120, 100], $filas);

            return $this->descarga($pdf->contenido(), $nombre.'.pdf', 'application/pdf');
        }

        $xlsx = (new XlsxSimple('Reporte de citas'))
            ->anchos([22, 10, 32, 28, 22, 22, 16])
            ->fila(['Reporte de citas'], true)
            ->fila([$r['filtros']['descripcion']])
            ->fila([$this->pie($request)])
            ->filaVacia()
            ->fila(['Categoría', 'Cantidad'], true);
        foreach ($resumen as $fila) {
            $xlsx->fila($fila);
        }
        $xlsx->filaVacia()->fila($encabezados, true);
        foreach ($filas as $fila) {
            $xlsx->fila($fila);
        }

        return $this->descarga($xlsx->contenido(), $nombre.'.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function exportarAtendidos(Request $request): Response
    {
        $formato = $this->formato($request);
        [$periodo, $fecha] = $this->filtrosAtendidos($request, true);
        $r = $this->servicio->atendidos($periodo, $fecha);

        $filas = array_map(fn ($c) => [$c['centro_medico'], $c['pacientes']], $r['por_centro']);
        $filas[] = ['Total (pacientes distintos)', $r['total']];
        $nombre = 'reporte-pacientes-atendidos_'.$periodo.'_'.str_replace('-', '', $r['filtros']['desde']);

        if ($formato === 'pdf') {
            $pdf = (new PdfSimple($this->pie($request)))
                ->titulo('Reporte de pacientes atendidos')
                ->texto($r['filtros']['descripcion'].' (del '.ReporteService::fecha($r['filtros']['desde']).' al '.ReporteService::fecha($r['filtros']['hasta']).')')
                ->espacio()
                ->tabla(['Centro médico', 'Pacientes atendidos'], [300, 120], $filas);

            return $this->descarga($pdf->contenido(), $nombre.'.pdf', 'application/pdf');
        }

        $xlsx = (new XlsxSimple('Pacientes atendidos'))
            ->anchos([34, 20])
            ->fila(['Reporte de pacientes atendidos'], true)
            ->fila([$r['filtros']['descripcion']])
            ->fila([$this->pie($request)])
            ->filaVacia()
            ->fila(['Centro médico', 'Pacientes atendidos'], true);
        foreach ($filas as $fila) {
            $xlsx->fila($fila);
        }

        return $this->descarga($xlsx->contenido(), $nombre.'.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    private function filtrosCitas(Request $request, bool $exportando = false): array
    {
        return $request->validate(
            [
                'desde' => ['required', 'date_format:Y-m-d'],
                'hasta' => ['required', 'date_format:Y-m-d', 'after_or_equal:desde'],
                'centro_medico_id' => ['nullable', 'integer'],
                'medico_id' => ['nullable', 'integer'],
                'especialidad_id' => ['nullable', 'integer'],
                'estado' => ['nullable', Rule::in(array_keys(Cita::ESTADOS))],
            ],
            [
                'desde.required' => $exportando ? self::PRIMERO_GENERE : 'Indique la fecha inicial.',
                'hasta.required' => $exportando ? self::PRIMERO_GENERE : 'Indique la fecha final.',
                'date_format' => 'La fecha no es válida.',
                'hasta.after_or_equal' => 'El rango de fechas no es válido: la fecha final es anterior a la inicial.',
            ]
        );
    }

    /** @return array{0: string, 1: string} */
    private function filtrosAtendidos(Request $request, bool $exportando = false): array
    {
        $datos = $request->validate(
            [
                'periodo' => ['required', Rule::in(array_keys(ReporteService::PERIODOS))],
                'fecha' => ['required', 'date_format:Y-m-d'],
            ],
            [
                'periodo.required' => $exportando ? self::PRIMERO_GENERE : 'Indique el período (día, semana o mes).',
                'periodo.in' => 'El período no es válido.',
                'fecha.required' => $exportando ? self::PRIMERO_GENERE : 'Indique la fecha del período.',
                'fecha.date_format' => 'La fecha no es válida.',
            ]
        );

        return [$datos['periodo'], $datos['fecha']];
    }

    private function formato(Request $request): string
    {
        return $request->validate(
            ['formato' => ['required', Rule::in(['pdf', 'xlsx'])]],
            ['formato.required' => 'Elija el formato (PDF o Excel).', 'formato.in' => 'Formato no válido: use PDF o Excel.']
        )['formato'];
    }

    private function pie(Request $request): string
    {
        $u = $request->user();

        return 'MediCita · Generado el '.now()->format('d/m/Y H:i').' (America/La_Paz) por '.trim($u->nombres.' '.$u->apellidos);
    }

    private function descarga(string $contenido, string $nombre, string $tipo): Response
    {
        return response($contenido, 200, [
            'Content-Type' => $tipo,
            'Content-Disposition' => 'attachment; filename="'.$nombre.'"',
            'Content-Length' => (string) strlen($contenido),
            'Cache-Control' => 'no-store',
        ]);
    }
}
