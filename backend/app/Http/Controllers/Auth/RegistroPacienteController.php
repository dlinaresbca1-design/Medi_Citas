<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroPacienteRequest;
use App\Services\Captcha;
use App\Services\PacienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

/**
 * Autorregistro del paciente (FR-004, HU-004): crea la ficha y la cuenta con
 * rol Paciente. Exige captcha con bloqueo tras 5 fallos seguidos (NFR-014).
 * No inicia sesión automáticamente: el paciente entra desde el login.
 */
class RegistroPacienteController extends Controller
{
    public function __invoke(RegistroPacienteRequest $request, PacienteService $servicio): JsonResponse
    {
        $clave = Captcha::claveBloqueoRegistro($request);

        if (Captcha::bloqueado($clave)) {
            $this->rechazarPorBloqueo($clave);
        }

        if (! Captcha::verificar($request, $request->input('captcha'), 'registro')) {
            Captcha::registrarFallo($clave);
            if (Captcha::bloqueado($clave)) {
                $this->rechazarPorBloqueo($clave);
            }

            throw ValidationException::withMessages([
                'captcha' => 'La respuesta de verificación es incorrecta. Responda la nueva pregunta.',
            ]);
        }

        Captcha::limpiarFallos($clave);

        $datos = $request->validated();
        $servicio->registrar($datos, [
            'username' => $datos['username'],
            'password' => $datos['password'],
        ]);

        return response()->json([
            'message' => 'Su cuenta fue creada. Ya puede iniciar sesión como paciente.',
        ], 201);
    }

    private function rechazarPorBloqueo(string $clave): never
    {
        $minutos = Captcha::minutosRestantes($clave);

        throw ValidationException::withMessages([
            'captcha' => "Demasiados intentos fallidos. Espere {$minutos} minuto(s) antes de volver a intentar.",
        ])->status(429);
    }
}
