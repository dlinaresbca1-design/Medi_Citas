<?php

namespace App\Services;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Cache;

/**
 * Límite de contraseñas fallidas por cuenta (HU-001; ASVS 4.0.3, 2.2.1: no más
 * de 100 por hora). Nunca bloquea la cuenta: solo obliga a esperar entre un
 * fallo y el siguiente intento, como mucho ESPERA_CUENTA segundos.
 *
 *   - Misma cuenta y misma IP: 5 fallos libres; luego 5, 10, 20, 40 y 60 s.
 *     Desde una sola IP no se llega a FALLOS_CUENTA, así que quien ataca desde
 *     una IP no hace esperar al titular que entra desde otra.
 *   - Misma cuenta, cualquier IP: con 70 fallos en la última hora, 120 s entre
 *     intentos. Peor caso por hora: 70 + 3600/120 = 100.
 *
 * La cuenta es el nombre escrito, exista o no: no revela qué usuarios existen.
 * Un acceso correcto no borra los fallos, para no regalar intentos al atacante.
 */
class LimiteContrasenas
{
    private const VENTANA = 3600;

    private const FALLOS_LIBRES = 5;

    private const ESPERA_INICIAL = 5;

    private const ESPERA_MAXIMA_IP = 60;

    private const FALLOS_CUENTA = 70;

    private const ESPERA_CUENTA = 120;

    /**
     * Ejecuta la comprobación de la contraseña si la cuenta no está en espera y
     * anota el fallo cuando devuelve null. El candado evita que peticiones
     * simultáneas se cuelen antes de que se anote el fallo anterior.
     *
     * @template T
     *
     * @param  Closure(): ?T  $comprobar
     * @return ?T
     */
    public static function intentar(string $username, string $ip, Closure $comprobar): mixed
    {
        $clave = 'contrasenas-fallidas:'.hash('sha256', mb_strtolower(trim($username)));

        try {
            return Cache::lock($clave.':candado', 10)->betweenBlockedAttemptsSleepFor(50)
                ->block(10, function () use ($clave, $ip, $comprobar) {
                    $fallos = self::fallosVigentes($clave);
                    self::exigirEspera($fallos, $ip);

                    $resultado = $comprobar();

                    if ($resultado === null) {
                        $fallos[] = [now()->getTimestamp(), $ip];
                        Cache::put($clave, $fallos, self::VENTANA);
                    }

                    return $resultado;
                });
        } catch (LockTimeoutException) {
            self::rechazar(1);
        }
    }

    /** @return list<array{int, string}> fallos de la última hora: [momento, IP] */
    private static function fallosVigentes(string $clave): array
    {
        $desde = now()->getTimestamp() - self::VENTANA;

        return array_values(array_filter(Cache::get($clave, []), fn (array $fallo) => $fallo[0] > $desde));
    }

    private static function exigirEspera(array $fallos, string $ip): void
    {
        $deLaIp = array_values(array_filter($fallos, fn (array $fallo) => $fallo[1] === $ip));
        $disponible = 0;

        if (count($deLaIp) >= self::FALLOS_LIBRES) {
            $espera = min(self::ESPERA_MAXIMA_IP, self::ESPERA_INICIAL * 2 ** (count($deLaIp) - self::FALLOS_LIBRES));
            $disponible = end($deLaIp)[0] + $espera;
        }

        if (count($fallos) >= self::FALLOS_CUENTA) {
            $disponible = max($disponible, end($fallos)[0] + self::ESPERA_CUENTA);
        }

        $restante = $disponible - now()->getTimestamp();

        if ($restante > 0) {
            self::rechazar($restante);
        }
    }

    /** El aviso en español y el 429 los arma bootstrap/app.php, igual que para las rutas. */
    private static function rechazar(int $segundos): never
    {
        throw new ThrottleRequestsException('Demasiados intentos.', null, ['Retry-After' => $segundos]);
    }
}
