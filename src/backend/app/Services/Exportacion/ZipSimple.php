<?php

namespace App\Services\Exportacion;

/**
 * Archivo ZIP mínimo (sin compresión, método "store"), escrito en PHP puro
 * para no depender de la extensión zip del servidor. Se usa para armar el .xlsx.
 */
class ZipSimple
{
    /** @var array<int, array{nombre: string, datos: string, crc: int, offset: int}> */
    private array $archivos = [];

    private string $cuerpo = '';

    public function agregar(string $nombre, string $datos): void
    {
        $crc = crc32($datos);
        $offset = strlen($this->cuerpo);
        [$hora, $fecha] = $this->fechaDos();
        $largo = strlen($datos);

        $this->cuerpo .= pack('VvvvvvVVVvv', 0x04034B50, 20, 0x0800, 0, $hora, $fecha, $crc, $largo, $largo, strlen($nombre), 0)
            .$nombre.$datos;

        $this->archivos[] = ['nombre' => $nombre, 'crc' => $crc, 'largo' => $largo, 'offset' => $offset, 'hora' => $hora, 'fecha' => $fecha];
    }

    public function contenido(): string
    {
        $central = '';
        foreach ($this->archivos as $a) {
            $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014B50, 20, 20, 0x0800, 0, $a['hora'], $a['fecha'], $a['crc'],
                $a['largo'], $a['largo'], strlen($a['nombre']), 0, 0, 0, 0, 32, $a['offset']).$a['nombre'];
        }

        $fin = pack('VvvvvVVv', 0x06054B50, 0, 0, count($this->archivos), count($this->archivos), strlen($central), strlen($this->cuerpo), 0);

        return $this->cuerpo.$central.$fin;
    }

    /** @return array{0: int, 1: int} hora y fecha en formato MS-DOS */
    private function fechaDos(): array
    {
        $t = getdate();

        return [
            ($t['hours'] << 11) | ($t['minutes'] << 5) | intdiv($t['seconds'], 2),
            (($t['year'] - 1980) << 9) | ($t['mon'] << 5) | $t['mday'],
        ];
    }
}
