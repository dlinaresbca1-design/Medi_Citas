<?php

namespace App\Http\Controllers;

use App\Http\Requests\CentroMedicoRequest;
use App\Models\CentroMedico;
use App\Models\Cita;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Gestión de centros médicos por el Administrador (FR-006, HU-006). Sin eliminación (BR-008). */
class CentroMedicoController extends Controller
{
    public function index(): JsonResponse
    {
        $centros = CentroMedico::withCount('medicos')->orderBy('nombre')->get();

        return response()->json(['data' => $centros->map(fn ($c) => $this->datos($c))]);
    }

    public function store(CentroMedicoRequest $request): JsonResponse
    {
        $centro = CentroMedico::create([...$request->validated(), 'estado' => true]);

        return response()->json(['message' => 'Centro médico registrado.', 'data' => $this->datos($centro)], 201);
    }

    public function update(CentroMedicoRequest $request, CentroMedico $centro): JsonResponse
    {
        $centro->fill($request->validated())->save();

        return response()->json(['message' => 'Centro médico actualizado.', 'data' => $this->datos($centro)]);
    }

    /**
     * Activar o desactivar (HU-006 CA-05, CA-06). Desactivar no toca las citas:
     * se conservan, y la respuesta informa cuántas confirmadas futuras quedan (H-15).
     */
    public function cambiarEstado(Request $request, CentroMedico $centro): JsonResponse
    {
        $estado = filter_var($request->validate(['estado' => ['required', 'boolean']])['estado'], FILTER_VALIDATE_BOOLEAN);
        $centro->update(['estado' => $estado]);

        $pendientes = $estado ? 0 : Cita::confirmadasFuturas()->where('centro_medico_id', $centro->id)->count();

        return response()->json([
            'message' => $estado ? 'Centro activado.' : 'Centro desactivado: ya no se ofrece para nuevas reservas.',
            'citas_confirmadas_futuras' => $pendientes,
            'data' => $this->datos($centro),
        ]);
    }

    private function datos(CentroMedico $c): array
    {
        return [
            'id' => $c->id,
            'nombre' => $c->nombre,
            'direccion' => $c->direccion,
            'telefono' => $c->telefono,
            'estado' => $c->estado,
            'medicos' => $c->medicos_count ?? $c->medicos()->count(),
        ];
    }
}
