<?php

namespace App\Services;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;

/**
 * Recuerda en el navegador las cuentas que ya iniciaron sesión en él (HU-001).
 * No da acceso: solo permite que el titular intente su contraseña aunque otros
 * estén atacando su cuenta (LimiteContrasenas).
 *
 * Laravel cifra y autentica la cookie: no se puede leer ni fabricar sin APP_KEY.
 * Guarda varias cuentas porque en un centro médico se comparten computadoras.
 */
class DispositivoConocido
{
    public const COOKIE = 'dispositivo_conocido';

    private const DIAS = 90;

    private const MAX_CUENTAS = 10;

    public static function reconoce(Request $request, string $username): bool
    {
        return isset(self::cuentas($request)[LimiteContrasenas::cuenta($username)]);
    }

    /** Cookie que agrega la cuenta a las ya conocidas; solo tras un acceso correcto. */
    public static function recordar(Request $request, string $username): Cookie
    {
        $cuentas = [LimiteContrasenas::cuenta($username) => now()->getTimestamp()] + self::cuentas($request);

        return cookie(
            self::COOKIE,
            json_encode(array_slice($cuentas, 0, self::MAX_CUENTAS, true)),
            self::DIAS * 24 * 60,
            '/api/login',
        );
    }

    /** @return array<string, int> cuenta => momento del último acceso, sin las vencidas */
    private static function cuentas(Request $request): array
    {
        $valor = $request->cookie(self::COOKIE);
        $cuentas = is_string($valor) ? json_decode($valor, true) : null;
        $desde = now()->subDays(self::DIAS)->getTimestamp();

        return array_filter(is_array($cuentas) ? $cuentas : [], fn ($momento) => is_int($momento) && $momento > $desde);
    }
}
