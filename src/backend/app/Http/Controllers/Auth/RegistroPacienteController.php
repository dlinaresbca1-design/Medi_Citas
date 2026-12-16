<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroPacienteRequest;
use App\Services\PacienteService;
use Illuminate\Http\JsonResponse;

/**
 * Autorregistro del paciente (RF-04, HU-004): crea la ficha y la cuenta con
 * rol Paciente. RegistroPacienteRequest exige el captcha (RNF-14).
 * No inicia sesión automáticamente: el paciente entra desde el login.
 */
class RegistroPacienteController extends Controller
{
    public function __invoke(RegistroPacienteRequest $request, PacienteService $servicio): JsonResponse
    {
        $datos = $request->validated();
        $servicio->registrar($datos, [
            'username' => $datos['username'],
            'password' => $datos['password'],
        ]);

        return response()->json([
            'message' => 'Su cuenta fue creada. Ya puede iniciar sesión como paciente.',
        ], 201);
    }
}
