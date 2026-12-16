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
 *   - Misma cuenta, cualquier IP: con 70 fallos en la última hora, 180 s entre
 *     intentos. Peor caso por hora: 70 + 3600/180 = 90.
 *   - Dispositivo conocido (DispositivoConocido): 10 fallos por hora sin espera,
 *     aparte de los anteriores, para que un ataque sostenido no deje fuera al
 *     titular. Agotados, sigue las reglas comunes. Total: 90 + 10 = 100.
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

    private const ESPERA_CUENTA = 180;

    private const FALLOS_CONOCIDO = 10;

    /** Ocupa el lugar de la IP en los intentos desde un dispositivo conocido. */
    private const CONOCIDO = 'conocido';

    /** Identifica la cuenta por el nombre escrito, igual que User::porUsername(). */
    public static function cuenta(string $username): string
    {
        return hash('sha256', mb_strtolower(trim($username)));
    }

    /**
     * Ejecuta la comprobación de la contraseña si la cuenta no está en espera.
     * El intento se anota como fallo antes de comprobar y se retira si acierta:
     * así las peticiones simultáneas lo ven, el candado dura milisegundos y un
     * proceso interrumpido deja el fallo anotado.
     *
     * @template T
     *
     * @param  Closure(): ?T  $comprobar  null si la contraseña no es correcta
     * @return ?T
     */
    public static function intentar(string $username, string $ip, bool $conocido, Closure $comprobar): mixed
    {
        $clave = 'contrasenas-fallidas:'.self::cuenta($username);

        try {
            $intento = self::actualizar($clave, function (array $fallos) use ($ip, $conocido) {
                $origen = $conocido && count(self::de($fallos, self::CONOCIDO)) < self::FALLOS_CONOCIDO ? self::CONOCIDO : $ip;
                if ($origen !== self::CONOCIDO) {
                    self::exigirEspera($fallos, $ip);
                }
                $intento = [now()->getTimestamp(), $origen];

                return [[...$fallos, $intento], $intento];
            });
        } catch (LockTimeoutException) {
            self::rechazar(1);
        }

        $resultado = $comprobar();

        if ($resultado !== null) {
            try {
                self::actualizar($clave, function (array $fallos) use ($intento) {
                    $posicion = array_search($intento, $fallos, true);
                    if ($posicion !== false) {
                        unset($fallos[$posicion]);
                    }

                    return [array_values($fallos), null];
                });
            } catch (LockTimeoutException) {
                // Queda como un fallo de más: no impide entrar ahora.
            }
        }

        return $resultado;
    }

    /**
     * Lee y guarda los fallos de la última hora sin que otra petición se cruce.
     *
     * @param  Closure  $cambio  recibe los fallos [momento, origen] y devuelve [fallos nuevos, resultado]
     */
    private static function actualizar(string $clave, Closure $cambio): mixed
    {
        return Cache::lock($clave.':candado', 5)->betweenBlockedAttemptsSleepFor(20)
            ->block(2, function () use ($clave, $cambio) {
                $desde = now()->getTimestamp() - self::VENTANA;
                $fallos = array_filter(Cache::get($clave, []), fn (array $fallo) => $fallo[0] > $desde);

                [$nuevos, $resultado] = $cambio(array_values($fallos));
                Cache::put($clave, $nuevos, self::VENTANA);

                return $resultado;
            });
    }

    /** @return list<array{int, string}> */
    private static function de(array $fallos, string $origen): array
    {
        return array_values(array_filter($fallos, fn (array $fallo) => $fallo[1] === $origen));
    }

    private static function exigirEspera(array $fallos, string $ip): void
    {
        $deLaIp = self::de($fallos, $ip);
        $comunes = array_values(array_filter($fallos, fn (array $fallo) => $fallo[1] !== self::CONOCIDO));
        $disponible = 0;

        if (count($deLaIp) >= self::FALLOS_LIBRES) {
            $espera = min(self::ESPERA_MAXIMA_IP, self::ESPERA_INICIAL * 2 ** (count($deLaIp) - self::FALLOS_LIBRES));
            $disponible = end($deLaIp)[0] + $espera;
        }

        if (count($comunes) >= self::FALLOS_CUENTA) {
            $disponible = max($disponible, end($comunes)[0] + self::ESPERA_CUENTA);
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
