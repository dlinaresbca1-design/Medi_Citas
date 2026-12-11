<?php

namespace App\Services;

use App\Models\Feriado;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Calendario de feriados de Bolivia (RF-29, BR-014).
 *
 * Feriados nacionales con suspensión de actividades (DS 2750, art. 2):
 *   1 de enero, 22 de enero, lunes y martes de Carnaval, Viernes Santo,
 *   1 de mayo, Corpus Christi, 21 de junio, 6 de agosto, 2 de noviembre y
 *   25 de diciembre.
 * Traslado (DS 2750 art. 3, modificado por DS 5483): si caen en domingo, el
 * feriado pasa al lunes siguiente, salvo Carnaval, Viernes Santo y Corpus
 * Christi. Lo mismo vale para la efeméride departamental (config/feriados.php).
 * Los cambios decretados cada año (adicionales y anulaciones) vienen de la
 * tabla feriados.
 */
class FeriadoService
{
    /** Nombre del feriado de esa fecha, o null si es día hábil. */
    public function feriadoDe(CarbonInterface|string $fecha): ?string
    {
        $dia = $fecha instanceof CarbonInterface ? $fecha->toDateString() : Carbon::parse($fecha)->toDateString();

        return $this->delAnio((int) substr($dia, 0, 4))[$dia]['nombre'] ?? null;
    }

    public function esFeriado(CarbonInterface|string $fecha): bool
    {
        return $this->feriadoDe($fecha) !== null;
    }

    /**
     * Feriados entre dos fechas (inclusive), ordenados.
     *
     * @return array<int, array{fecha: string, nombre: string, origen: string}>
     */
    public function entre(string $desde, string $hasta): array
    {
        $lista = [];
        for ($anio = (int) substr($desde, 0, 4); $anio <= (int) substr($hasta, 0, 4); $anio++) {
            foreach ($this->delAnio($anio) as $fecha => $f) {
                if ($fecha >= $desde && $fecha <= $hasta) {
                    $lista[] = ['fecha' => $fecha] + $f;
                }
            }
        }

        return $lista;
    }

    /**
     * Feriados efectivos de un año: los calculados, sin los anulados y con
     * los adicionales.
     *
     * @return array<string, array{nombre: string, origen: string}>
     */
    public function delAnio(int $anio): array
    {
        $feriados = $this->calculados($anio);

        $cambios = Feriado::vigentes()
            ->whereDate('fecha', '>=', "{$anio}-01-01")
            ->whereDate('fecha', '<=', "{$anio}-12-31")
            ->get();
        foreach ($cambios as $c) {
            $dia = $c->fecha->toDateString();
            if ($c->tipo === Feriado::ANULADO) {
                unset($feriados[$dia]);
            } else {
                $feriados[$dia] = ['nombre' => $c->nombre, 'origen' => 'decreto'];
            }
        }

        ksort($feriados);

        // Sin caché: Laravel puede reutilizar esta instancia entre peticiones y
        // un cambio del Administrador debe verse de inmediato.
        return $feriados;
    }

    /**
     * Feriados que salen de la norma general, sin cambios decretados.
     *
     * @return array<string, array{nombre: string, origen: string}>
     */
    public function calculados(int $anio): array
    {
        $pascua = self::pascua($anio);
        $f = [];

        // Fijos que se trasladan al lunes si caen en domingo.
        $trasladables = [
            [1, 1, 'Año Nuevo'],
            [1, 22, 'Día de la Creación del Estado Plurinacional de Bolivia'],
            [5, 1, 'Día del Trabajo'],
            [6, 21, 'Año Nuevo Andino Amazónico Chaqueño'],
            [8, 6, 'Día de la Independencia de Bolivia'],
            [11, 2, 'Día de Todos los Difuntos'],
            [12, 25, 'Navidad'],
        ];
        foreach ($trasladables as [$mes, $dia, $nombre]) {
            $this->agregarConTraslado($f, Carbon::create($anio, $mes, $dia), $nombre, 'ley');
        }

        // Móviles (no se trasladan).
        $f[$pascua->copy()->subDays(48)->toDateString()] = ['nombre' => 'Lunes de Carnaval', 'origen' => 'ley'];
        $f[$pascua->copy()->subDays(47)->toDateString()] = ['nombre' => 'Martes de Carnaval', 'origen' => 'ley'];
        $f[$pascua->copy()->subDays(2)->toDateString()] = ['nombre' => 'Viernes Santo', 'origen' => 'ley'];
        $f[$pascua->copy()->addDays(60)->toDateString()] = ['nombre' => 'Corpus Christi', 'origen' => 'ley'];

        // Efeméride departamental.
        $departamento = config('feriados.departamento');
        $efemeride = $departamento ? (config('feriados.efemerides')[$departamento] ?? null) : null;
        if ($efemeride !== null) {
            $this->agregarConTraslado($f, Carbon::create($anio, $efemeride[0], $efemeride[1]), "Efeméride departamental de {$departamento}", 'departamental');
        }

        ksort($f);

        return $f;
    }

    private function agregarConTraslado(array &$f, Carbon $fecha, string $nombre, string $origen): void
    {
        if ($fecha->dayOfWeekIso === 7) {
            $fecha = $fecha->copy()->addDay();
            $nombre .= ' (trasladado del domingo)';
        }
        $f[$fecha->toDateString()] = ['nombre' => $nombre, 'origen' => $origen];
    }

    /** Domingo de Pascua (algoritmo de Meeus/Jones/Butcher; no requiere la extensión calendar de PHP). */
    public static function pascua(int $anio): Carbon
    {
        $a = $anio % 19;
        $b = intdiv($anio, 100);
        $c = $anio % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $mes = intdiv($h + $l - 7 * $m + 114, 31);
        $dia = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::create($anio, $mes, $dia)->startOfDay();
    }

    /** Mensaje para el usuario cuando una fecha es feriado. */
    public static function mensaje(string $fecha, string $nombre): string
    {
        return 'El '.Carbon::parse($fecha)->format('d/m/Y')." es feriado ({$nombre}): los centros no atienden ese día. Elija otra fecha.";
    }
}
