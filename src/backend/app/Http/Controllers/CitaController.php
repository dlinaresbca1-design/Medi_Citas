<?php

namespace App\Http\Controllers;

use App\Models\CentroMedico;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Services\CitaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Citas (RF-11 a RF-16):
 *   - reservar: el paciente para sí (HU-011) o el personal para un paciente (HU-012);
 *   - mis citas del paciente (HU-015);
 *   - búsqueda para Personal administrativo y Administrador (HU-016);
 *   - cancelar (HU-013): paciente (propias) y personal;
 *   - reprogramar (HU-014): solo el personal.
 * Las citas archivadas (más de 1 año, RF-25) no se muestran.
 */
class CitaController extends Controller
{
    public function __construct(private CitaService $servicio) {}

    public function store(Request $request): JsonResponse
    {
        $esPersonal = $request->user()->tieneRol(Rol::PERSONAL_ADMINISTRATIVO);

        $datos = $request->validate(
            [
                'paciente_id' => [$esPersonal ? 'required' : 'prohibited', 'integer', 'exists:pacientes,id'],
                'medico_id' => ['required', 'integer'],
                'fecha' => ['required', 'date_format:Y-m-d'],
                'hora_inicio' => ['required', 'date_format:H:i'],
                'motivo' => ['nullable', 'string', 'max:500'], // opcional: el paciente no lo indica
            ],
            [
                'paciente_id.required' => 'Seleccione el paciente.',
                'paciente_id.exists' => 'El paciente seleccionado no existe.',
                'medico_id.required' => 'Seleccione el médico.',
                'fecha.required' => 'Seleccione la fecha.',
                'fecha.date_format' => 'La fecha no es válida.',
                'hora_inicio.required' => 'Elija una franja horaria.',
                'hora_inicio.date_format' => 'La franja no es válida.',
                'motivo.max' => 'El motivo no debe superar 500 caracteres.',
            ]
        );

        $paciente = $esPersonal
            ? Paciente::findOrFail($datos['paciente_id'])
            : $this->miFicha($request);

        $cita = $this->servicio->reservar(
            $paciente, (int) $datos['medico_id'], $datos['fecha'], $datos['hora_inicio'], trim((string) ($datos['motivo'] ?? '')) ?: null, $request->user()
        );

        return response()->json([
            'message' => 'Cita confirmada.',
            'data' => CitaService::datos($this->cargar($cita), true),
        ], 201);
    }

    /** HU-015: solo las citas del paciente con sesión, todas sus estados. */
    public function misCitas(Request $request): JsonResponse
    {
        $paciente = $this->miFicha($request);

        $citas = Cita::with(['medico.user', 'especialidad', 'centroMedico'])
            ->noArchivadas()
            ->where('paciente_id', $paciente->id)
            ->orderByDesc('fecha')->orderByDesc('hora_inicio')
            ->get();

        return response()->json([
            'data' => $citas->map(fn (Cita $c) => CitaService::datos($c)),
            'mensaje' => $citas->isEmpty() ? 'No tiene citas registradas.' : null,
        ]);
    }

    /**
     * HU-016: búsqueda con filtros combinables (todos deben cumplirse).
     * Sin filtros (H-04) lista las citas desde hace un año, paginadas.
     */
    public function index(Request $request): JsonResponse
    {
        $f = $request->validate([
            'paciente' => ['nullable', 'string', 'max:100'],
            'medico_id' => ['nullable', 'integer'],
            'centro_medico_id' => ['nullable', 'integer'],
            'especialidad_id' => ['nullable', 'integer'],
            'estado' => ['nullable', Rule::in(array_keys(Cita::ESTADOS))],
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'fecha_desde' => ['nullable', 'date_format:Y-m-d'],
            'fecha_hasta' => ['nullable', 'date_format:Y-m-d'],
            'por_pagina' => ['nullable', 'integer', 'min:5', 'max:100'],
            'pagina' => ['nullable', 'integer', 'min:1'],
        ]);

        $sinFiltros = collect($f)->except(['por_pagina', 'pagina'])->filter(fn ($v) => filled($v))->isEmpty();

        $citas = Cita::query()
            ->with(['paciente', 'medico.user', 'especialidad', 'centroMedico'])
            ->noArchivadas()
            ->when($f['paciente'] ?? null, fn ($q, $texto) => $q->whereHas('paciente', fn ($p) => $p->buscar($texto)))
            ->when($f['medico_id'] ?? null, fn ($q, $id) => $q->where('medico_id', $id))
            ->when($f['centro_medico_id'] ?? null, fn ($q, $id) => $q->where('centro_medico_id', $id))
            ->when($f['especialidad_id'] ?? null, fn ($q, $id) => $q->where('especialidad_id', $id))
            ->when($f['estado'] ?? null, fn ($q, $e) => $q->where('estado', $e))
            ->when($f['fecha'] ?? null, fn ($q, $d) => $q->whereDate('fecha', $d))
            ->when($f['fecha_desde'] ?? null, fn ($q, $d) => $q->whereDate('fecha', '>=', $d))
            ->when($f['fecha_hasta'] ?? null, fn ($q, $d) => $q->whereDate('fecha', '<=', $d))
            ->when($sinFiltros, fn ($q) => $q->whereDate('fecha', '>=', now()->subYear()->toDateString()))
            ->orderByDesc('fecha')->orderByDesc('hora_inicio')
            ->paginate($f['por_pagina'] ?? 10, ['*'], 'pagina', $f['pagina'] ?? 1);

        $puedeGestionar = $request->user()->tieneRol(Rol::PERSONAL_ADMINISTRATIVO);

        return response()->json([
            'data' => $citas->getCollection()->map(function (Cita $c) use ($puedeGestionar) {
                $d = CitaService::datos($c, true);
                $d['admite_cambios'] = $puedeGestionar && $d['admite_cambios'];

                return $d;
            })->values(),
            'total' => $citas->total(),
            'pagina' => $citas->currentPage(),
            'por_pagina' => $citas->perPage(),
            'mensaje' => $citas->total() === 0 ? 'No se encontraron citas con esos filtros.' : null,
        ]);
    }

    /** Opciones para los filtros de la búsqueda (incluye inactivos: hay citas antiguas). */
    public function filtros(): JsonResponse
    {
        return response()->json([
            'centros' => CentroMedico::orderBy('nombre')->get(['id', 'nombre']),
            'medicos' => Medico::with(['user', 'especialidad'])->get()
                ->map(fn (Medico $m) => ['id' => $m->id, 'nombre' => $m->nombreCompleto(), 'especialidad' => $m->especialidad?->nombre])
                ->sortBy('nombre')->values(),
            'estados' => collect(Cita::ESTADOS)->map(fn ($texto, $valor) => ['value' => $valor, 'label' => $texto])->values(),
        ]);
    }

    public function cancelar(Request $request, Cita $cita): JsonResponse
    {
        $cita = $this->servicio->cancelar($cita, $request->user());

        return response()->json([
            'message' => 'Cita cancelada. La franja quedó libre.',
            'data' => CitaService::datos($this->cargar($cita), true),
        ]);
    }

    public function reprogramar(Request $request, Cita $cita): JsonResponse
    {
        $datos = $request->validate(
            [
                'fecha' => ['required', 'date_format:Y-m-d'],
                'hora_inicio' => ['required', 'date_format:H:i'],
            ],
            [
                'fecha.required' => 'Seleccione la nueva fecha.',
                'hora_inicio.required' => 'Elija la nueva franja horaria.',
                'date_format' => 'La fecha u hora no es válida.',
            ]
        );

        $nueva = $this->servicio->reprogramar($cita, $datos['fecha'], $datos['hora_inicio'], $request->user());

        return response()->json([
            'message' => 'Cita reprogramada.',
            'data' => CitaService::datos($this->cargar($nueva), true),
        ], 201);
    }

    private function miFicha(Request $request): Paciente
    {
        $paciente = Paciente::where('user_id', $request->user()->id)->first();
        abort_if($paciente === null, 404, 'No se encontró su ficha de paciente. Acuda al personal administrativo.');

        return $paciente;
    }

    private function cargar(Cita $cita): Cita
    {
        return $cita->load(['paciente', 'medico.user', 'especialidad', 'centroMedico']);
    }
}
