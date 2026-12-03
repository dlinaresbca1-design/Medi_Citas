<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\User;
use App\Services\Captcha;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Inicio y cierre de sesión (FR-001, HU-001).
 *
 * Hay dos accesos: "interno" (Administrador, Personal administrativo, Médico,
 * Contabilidad) sin captcha, y "paciente" con captcha aritmético y bloqueo
 * temporal tras 5 fallos seguidos (NFR-005, NFR-014). Cada acceso solo
 * admite cuentas de su tipo, así el paciente no puede saltarse el captcha.
 */
class AuthController extends Controller
{
    public const MENSAJE_GENERICO = 'Usuario o contraseña incorrectos.';

    /** Entrega la cookie XSRF-TOKEN antes del primer POST. */
    public function csrf(): Response
    {
        return response()->noContent();
    }

    /** Nueva pregunta de captcha: ?contexto=login (por defecto) o registro. */
    public function captcha(Request $request): JsonResponse
    {
        $contexto = $request->validate([
            'contexto' => ['nullable', Rule::in(Captcha::CONTEXTOS)],
        ])['contexto'] ?? 'login';

        return response()->json(['pregunta' => Captcha::generar($request, $contexto)]);
    }

    public function login(Request $request): JsonResponse
    {
        $datos = $request->validate(
            [
                'username' => ['required', 'string', 'max:50'],
                'password' => ['required', 'string', 'max:255'],
                'tipo' => ['nullable', Rule::in(['interno', 'paciente'])],
                'captcha' => ['nullable', 'required_if:tipo,paciente', 'string', 'max:10'],
            ],
            [
                'username.required' => 'El nombre de usuario es obligatorio.',
                'password.required' => 'La contraseña es obligatoria.',
                'captcha.required_if' => 'Responda la pregunta de verificación.',
            ]
        );

        $esPaciente = ($datos['tipo'] ?? 'interno') === 'paciente';

        if ($esPaciente) {
            $this->verificarCaptcha($request, $datos['username'], $datos['captcha'] ?? '');
        }

        $user = User::with('rol')->porUsername($datos['username'])->first();

        // RN-05: el mismo mensaje para usuario inexistente, contraseña errónea
        // o cuenta que no corresponde al acceso elegido.
        $tipoCorrecto = $user !== null && ($user->tieneRol(Rol::PACIENTE) === $esPaciente);

        if (! $user || ! $tipoCorrecto || ! Hash::check($datos['password'], $user->password)) {
            throw ValidationException::withMessages(['username' => self::MENSAJE_GENERICO]);
        }

        // RN-02 / CA-06: un usuario desactivado no inicia sesión.
        if (! $user->estado) {
            throw ValidationException::withMessages([
                'username' => 'La cuenta está desactivada. Contacte al Administrador.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(['user' => self::datosUsuario($user)]);
    }

    public function logout(Request $request): Response
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => self::datosUsuario($request->user()->load('rol'))]);
    }

    public static function datosUsuario(User $user): array
    {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'nombres' => $user->nombres,
            'apellidos' => $user->apellidos,
            'email' => $user->email,
            'rol' => $user->rol?->nombre,
            'paciente_id' => $user->tieneRol(Rol::PACIENTE) ? $user->paciente?->id : null,
        ];
    }

    private function verificarCaptcha(Request $request, string $username, string $respuesta): void
    {
        $clave = Captcha::claveBloqueo($request, $username);

        if (Captcha::bloqueado($clave)) {
            $this->rechazarPorBloqueo($clave);
        }

        if (Captcha::verificar($request, $respuesta)) {
            Captcha::limpiarFallos($clave);

            return;
        }

        Captcha::registrarFallo($clave);

        if (Captcha::bloqueado($clave)) {
            $this->rechazarPorBloqueo($clave);
        }

        throw ValidationException::withMessages([
            'captcha' => 'La respuesta de verificación es incorrecta. Responda la nueva pregunta.',
        ]);
    }

    private function rechazarPorBloqueo(string $clave): never
    {
        $minutos = Captcha::minutosRestantes($clave);

        throw ValidationException::withMessages([
            'captcha' => "Demasiados intentos fallidos. Espere {$minutos} minuto(s) antes de volver a intentar.",
        ])->status(429);
    }
}
