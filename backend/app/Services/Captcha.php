<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Captcha aritmético local y accesible (NFR-005, NFR-014): una pregunta en
 * texto que un lector de pantalla puede leer. La respuesta se guarda en la
 * sesión, vence a los 5 minutos y sirve para un solo intento.
 *
 * Se usa en dos contextos, cada uno con su propia pregunta y su contador:
 *   - login:    inicio de sesión del paciente (HU-001), bloqueo por usuario + IP.
 *   - registro: autorregistro del paciente (HU-004), bloqueo por IP.
 * 5 respuestas incorrectas seguidas bloquean durante MINUTOS_BLOQUEO.
 */
class Captcha
{
    public const CONTEXTOS = ['login', 'registro'];

    /** Clave de sesión del contexto "login" (se mantiene por compatibilidad). */
    public const CLAVE_SESION = 'captcha_login';

    public const MAX_FALLOS = 5;

    public const MINUTOS_BLOQUEO = 15;

    public const MINUTOS_VIGENCIA = 5;

    public static function claveSesion(string $contexto = 'login'): string
    {
        return 'captcha_'.$contexto;
    }

    public static function generar(Request $request, string $contexto = 'login'): string
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        $suma = random_int(0, 1) === 1;

        if (! $suma && $b > $a) {
            [$a, $b] = [$b, $a];
        }

        $request->session()->put(self::claveSesion($contexto), [
            'respuesta' => $suma ? $a + $b : $a - $b,
            'expira' => now()->addMinutes(self::MINUTOS_VIGENCIA)->getTimestamp(),
        ]);

        return sprintf('¿Cuánto es %d %s %d?', $a, $suma ? 'más' : 'menos', $b);
    }

    /** Verifica y consume el captcha de la sesión (un solo intento). */
    public static function verificar(Request $request, mixed $respuesta, string $contexto = 'login'): bool
    {
        $guardado = $request->session()->pull(self::claveSesion($contexto));

        if (! is_array($guardado) || $guardado['expira'] < now()->getTimestamp()) {
            return false;
        }

        $respuesta = trim((string) $respuesta);

        return preg_match('/^-?\d+$/', $respuesta) === 1
            && (int) $respuesta === $guardado['respuesta'];
    }

    public static function claveBloqueo(Request $request, string $username): string
    {
        return 'captcha-login:'.mb_strtolower($username).'|'.$request->ip();
    }

    public static function claveBloqueoRegistro(Request $request): string
    {
        return 'captcha-registro:'.$request->ip();
    }

    public static function bloqueado(string $clave): bool
    {
        return RateLimiter::tooManyAttempts($clave, self::MAX_FALLOS);
    }

    public static function registrarFallo(string $clave): void
    {
        RateLimiter::hit($clave, self::MINUTOS_BLOQUEO * 60);
    }

    public static function limpiarFallos(string $clave): void
    {
        RateLimiter::clear($clave);
    }

    public static function minutosRestantes(string $clave): int
    {
        return max(1, (int) ceil(RateLimiter::availableIn($clave) / 60));
    }
}
