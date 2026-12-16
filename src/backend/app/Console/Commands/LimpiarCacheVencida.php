<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Borra las filas vencidas de la caché en base de datos: Laravel las ignora,
 * pero solo las elimina si se vuelven a leer (HU-001: los contadores de
 * intentos dejan una fila por cada nombre o IP que se haya probado).
 */
class LimpiarCacheVencida extends Command
{
    protected $signature = 'cache:limpiar-vencida';

    protected $description = 'Borra las filas vencidas de las tablas de caché';

    public function handle(): int
    {
        $cache = config('cache.stores.database');
        $ahora = now()->getTimestamp();
        $borradas = 0;

        foreach ([[$cache['connection'], $cache['table']], [$cache['lock_connection'], $cache['lock_table'] ?? 'cache_locks']] as [$conexion, $tabla]) {
            $borradas += DB::connection($conexion)->table($tabla)->where('expiration', '<=', $ahora)->delete();
        }

        $this->info("Filas vencidas borradas: {$borradas}");

        return self::SUCCESS;
    }
}
