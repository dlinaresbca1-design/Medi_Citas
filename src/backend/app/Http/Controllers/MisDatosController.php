<?php

namespace App\Http\Controllers;

use App\Http\Requests\MisDatosRequest;
use App\Models\Paciente;
use App\Services\PacienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * El paciente consulta y actualiza sus propios datos (HU-004 CA-08 a CA-10).
 * Siempre trabaja sobre la ficha de la cuenta con sesión: no recibe un id,
 * así no puede abrir la ficha de otro paciente (BR-010).
 */
class MisDatosController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json(['data' => PacienteService::datos($this->miFicha($request))]);
    }

    public function update(MisDatosRequest $request, PacienteService $servicio): JsonResponse
    {
        $paciente = $servicio->actualizar($this->miFicha($request), $request->validated());

        return response()->json([
            'message' => 'Sus datos fueron actualizados.',
            'data' => PacienteService::datos($paciente),
        ]);
    }

    private function miFicha(Request $request): Paciente
    {
        $paciente = Paciente::with('user')->where('user_id', $request->user()->id)->first();
        abort_if($paciente === null, 404, 'No se encontró su ficha de paciente. Acuda al personal administrativo.');

        return $paciente;
    }
}
