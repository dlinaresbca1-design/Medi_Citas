<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\GuardarUsuarioRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

/**
 * Restablecer contraseña por correo (RF-24, HU-024).
 *
 * - La respuesta a la solicitud es siempre la misma, exista o no el correo
 *   (RN-05); a usuarios desactivados no se envía enlace (CA-07).
 * - El enlace es de un solo uso, vence a los 60 minutos (config/auth.php)
 *   y una nueva solicitud reemplaza a la anterior (password_reset_tokens).
 */
class PasswordResetController extends Controller
{
    public const MENSAJE_SOLICITUD = 'Si el correo está registrado, recibirá un enlace para restablecer su contraseña. Revise su bandeja de entrada.';

    public const MENSAJE_ENLACE_INVALIDO = 'El enlace no es válido o ya venció. Solicite uno nuevo.';

    public function solicitar(Request $request): JsonResponse
    {
        $datos = $request->validate(
            ['email' => ['required', 'string', 'email', 'max:150']],
            [
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'Ingrese un correo electrónico válido.',
            ]
        );

        $user = User::porEmail($datos['email'])->where('estado', true)->first();

        if ($user !== null) {
            try {
                // Devuelve RESET_THROTTLED si se pidió hace menos de 60 s;
                // la respuesta sigue siendo la genérica.
                Password::broker()->sendResetLink(['email' => $user->email]);
            } catch (Throwable $e) {
                report($e);

                return response()->json([
                    'message' => 'No se pudo procesar la solicitud. Intente nuevamente más tarde.',
                ], 503);
            }
        }

        return response()->json(['message' => self::MENSAJE_SOLICITUD]);
    }

    public function restablecer(Request $request): JsonResponse
    {
        $datos = $request->validate(
            [
                'token' => ['required', 'string'],
                'email' => ['required', 'string', 'email', 'max:150'],
                'password' => ['required', 'confirmed', ...GuardarUsuarioRequest::REGLAS_PASSWORD],
            ],
            [
                'token.required' => self::MENSAJE_ENLACE_INVALIDO,
                'email.required' => self::MENSAJE_ENLACE_INVALIDO,
                'email.email' => self::MENSAJE_ENLACE_INVALIDO,
                'password.required' => 'La nueva contraseña es obligatoria.',
                'password.confirmed' => 'La confirmación no coincide con la nueva contraseña.',
                'password.min' => GuardarUsuarioRequest::MENSAJE_PASSWORD,
                'password.regex' => GuardarUsuarioRequest::MENSAJE_PASSWORD,
                'password.not_regex' => GuardarUsuarioRequest::MENSAJE_HASH,
            ]
        );

        $user = User::porEmail($datos['email'])->first();

        if ($user === null || ! $user->estado) {
            return $this->enlaceInvalido();
        }

        $estado = Password::broker()->reset(
            [
                'email' => $user->email,
                'token' => $datos['token'],
                'password' => $datos['password'],
                'password_confirmation' => $request->input('password_confirmation'),
            ],
            function (User $usuario, string $password) {
                $usuario->password = $password; // el cast 'hashed' guarda solo el hash
                $usuario->setRememberToken(Str::random(60));
                $usuario->save();
                $usuario->cerrarSesiones(); // la contraseña anterior deja de servir en todas partes

                event(new PasswordReset($usuario));
            }
        );

        if ($estado !== Password::PASSWORD_RESET) {
            return $this->enlaceInvalido();
        }

        return response()->json(['message' => 'Su contraseña fue actualizada. Ya puede iniciar sesión.']);
    }

    private function enlaceInvalido(): JsonResponse
    {
        return response()->json([
            'message' => self::MENSAJE_ENLACE_INVALIDO,
            'errors' => ['token' => [self::MENSAJE_ENLACE_INVALIDO]],
        ], 422);
    }
}
