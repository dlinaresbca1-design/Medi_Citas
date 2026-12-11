<?php

namespace App\Http\Controllers;

use App\Models\CentroMedico;
use App\Models\Especialidad;
use App\Models\Medico;
use App\Services\DisponibilidadService;
use App\Services\FeriadoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * Consultar disponibilidad (RF-10, HU-010), para Paciente y Personal
 * administrativo. Solo ofrece centros, especialidades y médicos activos
 * (HU-010 RN-05) y filtra los médicos por centro y especialidad (CA-08).
 */
class DisponibilidadController extends Controller
{
    public function centros(): JsonResponse
    {
        $centros = CentroMedico::activos()
            ->whereHas('medicos', fn ($q) => $q->reservables())
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'direccion', 'telefono']);

        return response()->json(['data' => $centros]);
    }

    public function especialidades(Request $request): JsonResponse
    {
        $centroId = $request->validate(['centro_medico_id' => ['nullable', 'integer']])['centro_medico_id'] ?? null;

        $especialidades = Especialidad::activas()
            ->whereHas('medicos', fn ($q) => $q->reservables()
                ->when($centroId, fn ($m) => $m->where('centro_medico_id', $centroId)))
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'descripcion']);

        return response()->json(['data' => $especialidades]);
    }

    public function medicos(Request $request): JsonResponse
    {
        $filtros = $request->validate([
            'centro_medico_id' => ['nullable', 'integer'],
            'especialidad_id' => ['nullable', 'integer'],
        ]);

        $medicos = Medico::reservables()
            ->with(['user', 'especialidad', 'centroMedico'])
            ->when($filtros['centro_medico_id'] ?? null, fn ($q, $id) => $q->where('centro_medico_id', $id))
            ->when($filtros['especialidad_id'] ?? null, fn ($q, $id) => $q->where('especialidad_id', $id))
            ->get()
            ->sortBy(fn (Medico $m) => mb_strtolower($m->nombreCompleto()))
            ->values()
            ->map(fn (Medico $m) => [
                'id' => $m->id,
                'nombre_completo' => $m->nombreCompleto(),
                'especialidad_id' => $m->especialidad_id,
                'especialidad' => $m->especialidad->nombre,
                'centro_medico_id' => $m->centro_medico_id,
                'centro_medico' => $m->centroMedico->nombre,
            ]);

        return response()->json(['data' => $medicos]);
    }

    /** RF-29: feriados entre dos fechas, para marcarlos en el calendario. */
    public function feriados(Request $request, FeriadoService $feriados): JsonResponse
    {
        $datos = $request->validate([
            'desde' => ['required', 'date_format:Y-m-d'],
            'hasta' => ['required', 'date_format:Y-m-d', 'after_or_equal:desde'],
        ]);
        abort_if(Carbon::parse($datos['desde'])->diffInDays(Carbon::parse($datos['hasta'])) > 800, 422, 'El rango no puede superar dos años.');

        return response()->json(['data' => $feriados->entre($datos['desde'], $datos['hasta'])]);
    }

    public function franjas(Request $request, DisponibilidadService $servicio, FeriadoService $feriados): JsonResponse
    {
        $datos = $request->validate(
            [
                'medico_id' => ['required', 'integer'],
                'fecha' => ['required', 'date_format:Y-m-d'],
            ],
            [
                'medico_id.required' => 'Seleccione el médico.',
                'fecha.required' => 'Seleccione la fecha.',
                'fecha.date_format' => 'La fecha no es válida.',
            ]
        );

        $medico = Medico::with(['user', 'especialidad', 'centroMedico'])->find($datos['medico_id']);
        if ($medico === null || ! $medico->esReservable()) {
            throw ValidationException::withMessages(['medico_id' => 'El médico no está disponible para nuevas reservas.']);
        }

        $fecha = Carbon::createFromFormat('Y-m-d', $datos['fecha'])->startOfDay();
        if ($fecha->lt(now()->startOfDay())) {
            throw ValidationException::withMessages(['fecha' => 'La fecha no es válida: no se puede consultar una fecha pasada.']);
        }

        $franjas = $servicio->franjasLibres($medico, $fecha);
        $feriado = $feriados->feriadoDe($fecha); // BR-014

        return response()->json([
            'fecha' => $fecha->toDateString(),
            'medico' => [
                'id' => $medico->id,
                'nombre_completo' => $medico->nombreCompleto(),
                'especialidad' => $medico->especialidad->nombre,
                'centro_medico' => $medico->centroMedico->nombre,
            ],
            'franjas' => $franjas,
            'feriado' => $feriado,
            'mensaje' => $feriado !== null
                ? FeriadoService::mensaje($fecha->toDateString(), $feriado)
                : ($franjas === [] ? 'No hay franjas disponibles para esta fecha.' : null),
        ]);
    }
}
