<?php

namespace App\Services\Exportacion;

/**
 * Libro de Excel (.xlsx, Office Open XML) de una sola hoja, sin librerías externas.
 * Los números se guardan como valores numéricos (se pueden sumar en Excel);
 * el texto, como cadenas en línea. Las filas marcadas como título van en negrita.
 */
class XlsxSimple
{
    /** @var array<int, array{celdas: array<int, string|int|float|null>, negrita: bool}> */
    private array $filas = [];

    /** @var array<int, float> anchos de columna */
    private array $anchos = [];

    public function __construct(private string $nombreHoja = 'Reporte') {}

    public function fila(array $celdas, bool $negrita = false): self
    {
        $this->filas[] = ['celdas' => array_values($celdas), 'negrita' => $negrita];

        return $this;
    }

    public function filaVacia(): self
    {
        return $this->fila([]);
    }

    public function anchos(array $anchos): self
    {
        $this->anchos = array_values($anchos);

        return $this;
    }

    public function contenido(): string
    {
        $zip = new ZipSimple;
        $zip->agregar('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>');
        $zip->agregar('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>');
        $zip->agregar('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="'.$this->xml(mb_substr($this->nombreHoja, 0, 31)).'" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->agregar('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>');
        $zip->agregar('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            .'<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>');
        $zip->agregar('xl/worksheets/sheet1.xml', $this->hoja());

        return $zip->contenido();
    }

    private function hoja(): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';

        if ($this->anchos !== []) {
            $xml .= '<cols>';
            foreach ($this->anchos as $i => $ancho) {
                $xml .= sprintf('<col min="%d" max="%d" width="%s" customWidth="1"/>', $i + 1, $i + 1, $ancho);
            }
            $xml .= '</cols>';
        }

        $xml .= '<sheetData>';
        foreach ($this->filas as $n => $fila) {
            $r = $n + 1;
            $xml .= '<row r="'.$r.'">';
            foreach ($fila['celdas'] as $c => $valor) {
                if ($valor === null || $valor === '') {
                    continue;
                }
                $ref = $this->columna($c).$r;
                $estilo = $fila['negrita'] ? ' s="1"' : '';
                $xml .= (is_int($valor) || is_float($valor))
                    ? '<c r="'.$ref.'"'.$estilo.'><v>'.$valor.'</v></c>'
                    : '<c r="'.$ref.'" t="inlineStr"'.$estilo.'><is><t xml:space="preserve">'.$this->xml((string) $valor).'</t></is></c>';
            }
            $xml .= '</row>';
        }

        return $xml.'</sheetData></worksheet>';
    }

    private function columna(int $i): string
    {
        $letras = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $letras = chr(65 + ($i - 1) % 26).$letras;
        }

        return $letras;
    }

    private function xml(string $texto): string
    {
        // Quita caracteres de control no válidos en XML.
        $texto = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $texto) ?? '';

        return htmlspecialchars($texto, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
