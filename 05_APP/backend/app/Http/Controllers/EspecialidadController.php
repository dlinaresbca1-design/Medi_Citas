<?php

namespace App\Http\Controllers;

use App\Http\Requests\EspecialidadRequest;
use App\Models\Cita;
use App\Models\Especialidad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Gestión de especialidades por el Administrador (FR-007, HU-007). Sin eliminación (BR-008). */
class EspecialidadController extends Controller
{
    public function index(): JsonResponse
    {
        $especialidades = Especialidad::withCount('medicos')->orderBy('nombre')->get();

        return response()->json(['data' => $especialidades->map(fn ($e) => $this->datos($e))]);
    }

    public function store(EspecialidadRequest $request): JsonResponse
    {
        $especialidad = Especialidad::create([...$request->validated(), 'estado' => true]);

        return response()->json(['message' => 'Especialidad registrada.', 'data' => $this->datos($especialidad)], 201);
    }

    public function update(EspecialidadRequest $request, Especialidad $especialidad): JsonResponse
    {
        $especialidad->fill($request->validated())->save();

        return response()->json(['message' => 'Especialidad actualizada.', 'data' => $this->datos($especialidad)]);
    }

    public function cambiarEstado(Request $request, Especialidad $especialidad): JsonResponse
    {
        $estado = filter_var($request->validate(['estado' => ['required', 'boolean']])['estado'], FILTER_VALIDATE_BOOLEAN);
        $especialidad->update(['estado' => $estado]);

        $pendientes = $estado ? 0 : Cita::confirmadasFuturas()->where('especialidad_id', $especialidad->id)->count();

        return response()->json([
            'message' => $estado ? 'Especialidad activada.' : 'Especialidad desactivada: ya no se ofrece para nuevas reservas.',
            'citas_confirmadas_futuras' => $pendientes,
            'data' => $this->datos($especialidad),
        ]);
    }

    private function datos(Especialidad $e): array
    {
        return [
            'id' => $e->id,
            'nombre' => $e->nombre,
            'descripcion' => $e->descripcion,
            'estado' => $e->estado,
            'medicos' => $e->medicos_count ?? $e->medicos()->count(),
        ];
    }
}
