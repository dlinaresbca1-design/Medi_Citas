<?php

namespace App\Services\Exportacion;

/**
 * PDF simple (A4 horizontal, Helvetica) escrito en PHP puro, sin librerías
 * externas: títulos, líneas de texto y tablas con salto de página automático,
 * encabezado de tabla repetido y pie "Página n de N".
 * El texto se codifica en Windows-1252 (WinAnsi), que cubre el español.
 */
class PdfSimple
{
    private const ANCHO = 842;

    private const ALTO = 595;

    private const MARGEN = 36;

    /** @var array<int, string> contenido de cada página */
    private array $paginas = [];

    private string $actual = '';

    private float $y;

    public function __construct(private string $pie = '')
    {
        $this->nuevaPagina();
    }

    public function titulo(string $texto): self
    {
        return $this->texto($texto, 16, true, 22);
    }

    public function texto(string $texto, float $tamano = 10, bool $negrita = false, ?float $interlineado = null): self
    {
        $interlineado ??= $tamano * 1.45;
        $this->asegurarEspacio($interlineado);
        $this->y -= $interlineado;
        $this->escribir(self::MARGEN, $this->y, $texto, $tamano, $negrita);

        return $this;
    }

    public function espacio(float $puntos = 8): self
    {
        $this->y -= $puntos;

        return $this;
    }

    /**
     * @param  array<int, string>  $encabezados
     * @param  array<int, float>  $anchos  en puntos; deben sumar como máximo 770
     * @param  array<int, array<int, string|int|float|null>>  $filas
     */
    public function tabla(array $encabezados, array $anchos, array $filas, float $tamano = 8.5): self
    {
        $alto = $tamano * 1.9;
        $this->asegurarEspacio($alto * 2);
        $this->filaTabla($encabezados, $anchos, $tamano, true, $alto);

        foreach ($filas as $i => $fila) {
            if ($this->y - $alto < self::MARGEN + 20) {
                $this->nuevaPagina();
                $this->filaTabla($encabezados, $anchos, $tamano, true, $alto);
            }
            $this->filaTabla($fila, $anchos, $tamano, false, $alto, $i % 2 === 1);
        }

        return $this;
    }

    public function contenido(): string
    {
        $this->paginas[] = $this->actual;
        $total = count($this->paginas);

        $objetos = [];
        $objetos[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objetos[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objetos[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $kids = [];
        foreach ($this->paginas as $n => $contenido) {
            $pie = $this->comando(self::MARGEN, 20, $this->pie, 7.5, false)
                .$this->comando(self::ANCHO - self::MARGEN - 70, 20, 'Página '.($n + 1).' de '.$total, 7.5, false);
            $stream = $contenido.$pie;
            $idPagina = 5 + $n * 2;
            $idContenido = $idPagina + 1;
            $kids[] = $idPagina.' 0 R';
            $objetos[$idPagina] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '.self::ANCHO.' '.self::ALTO.'] '
                .'/Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '.$idContenido.' 0 R >>';
            $objetos[$idContenido] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream";
        }
        $objetos[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.$total.' >>';
        ksort($objetos);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        foreach ($objetos as $id => $cuerpo) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$cuerpo."\nendobj\n";
        }

        $xref = strlen($pdf);
        $max = max(array_keys($objetos));
        $pdf .= 'xref'."\n0 ".($max + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= $max; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        return $pdf."trailer\n<< /Size ".($max + 1)." /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF\n";
    }

    private function filaTabla(array $celdas, array $anchos, float $tamano, bool $encabezado, float $alto, bool $sombreada = false): void
    {
        $this->y -= $alto;
        $anchoTotal = array_sum($anchos);

        if ($encabezado || $sombreada) {
            $gris = $encabezado ? '0.85' : '0.96';
            $this->actual .= sprintf("%s g %.2F %.2F %.2F %.2F re f 0 g\n", $gris, self::MARGEN, $this->y, $anchoTotal, $alto);
        }

        $x = self::MARGEN;
        foreach ($anchos as $i => $ancho) {
            $valor = (string) ($celdas[$i] ?? '');
            $this->escribir($x + 3, $this->y + $alto * 0.32, $this->recortar($valor, $ancho - 6, $tamano, $encabezado), $tamano, $encabezado);
            $x += $ancho;
        }
    }

    private function escribir(float $x, float $y, string $texto, float $tamano, bool $negrita): void
    {
        $this->actual .= $this->comando($x, $y, $texto, $tamano, $negrita);
    }

    private function comando(float $x, float $y, string $texto, float $tamano, bool $negrita): string
    {
        return sprintf("BT /%s %.1F Tf %.2F %.2F Td (%s) Tj ET\n", $negrita ? 'F2' : 'F1', $tamano, $x, $y, $this->cadena($texto));
    }

    /** Recorta el texto para que quepa en la columna (anchos aproximados de Helvetica). */
    private function recortar(string $texto, float $ancho, float $tamano, bool $negrita): string
    {
        $porCaracter = $tamano * ($negrita ? 0.56 : 0.52);
        $maximo = max(1, (int) floor($ancho / $porCaracter));

        return mb_strlen($texto) > $maximo ? mb_substr($texto, 0, $maximo - 1).'…' : $texto;
    }

    private function cadena(string $texto): string
    {
        $win = mb_convert_encoding($texto, 'Windows-1252', 'UTF-8');

        return strtr($win, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)', "\r" => '', "\n" => ' ']);
    }

    private function asegurarEspacio(float $necesario): void
    {
        if ($this->y - $necesario < self::MARGEN + 20) {
            $this->nuevaPagina();
        }
    }

    private function nuevaPagina(): void
    {
        if ($this->actual !== '') {
            $this->paginas[] = $this->actual;
        }
        $this->actual = '';
        $this->y = self::ALTO - self::MARGEN;
    }
}
