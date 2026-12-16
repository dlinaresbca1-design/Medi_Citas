<?php

namespace Tests\Unit;

use App\Services\FeriadoService;
use App\Services\ReporteService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Cálculos de fechas sin base de datos: Pascua (RF-29) y períodos de reporte (RF-22). */
class CalendarioTest extends TestCase
{
    /** Fechas publicadas del Domingo de Pascua (calendario gregoriano). */
    public static function pascuas(): array
    {
        return [[2024, '2024-03-31'], [2025, '2025-04-20'], [2026, '2026-04-05'], [2027, '2027-03-28'], [2038, '2038-04-25']];
    }

    #[DataProvider('pascuas')]
    public function test_domingo_de_pascua(int $anio, string $esperada): void
    {
        $this->assertSame($esperada, FeriadoService::pascua($anio)->toDateString());
    }

    /** @return array<string, array{string, string, string, string}> */
    public static function periodos(): array
    {
        return [
            'día' => ['dia', '2027-03-03', '2027-03-03', '2027-03-03'],
            'la semana va de lunes a domingo' => ['semana', '2027-03-07', '2027-03-01', '2027-03-07'],
            'semana que cruza de mes' => ['semana', '2027-04-01', '2027-03-29', '2027-04-04'],
            'febrero bisiesto' => ['mes', '2028-02-10', '2028-02-01', '2028-02-29'],
        ];
    }

    #[DataProvider('periodos')]
    public function test_rango_del_periodo(string $periodo, string $fecha, string $desde, string $hasta): void
    {
        $rango = array_map(fn ($d) => $d->toDateString(), (new ReporteService)->rango($periodo, $fecha));

        $this->assertSame([$desde, $hasta], $rango);
    }

    public function test_fecha_en_formato_boliviano(): void
    {
        $this->assertSame('09/03/2027', ReporteService::fecha('2027-03-09'));
    }
}
