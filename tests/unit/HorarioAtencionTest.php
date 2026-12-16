<?php

namespace Tests\Unit;

use App\Models\HorarioAtencion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Generación de franjas (RF-09, BR-009) sin base de datos. */
class HorarioAtencionTest extends TestCase
{
    /** @return array<string, array{string, string, int, list<string>}> */
    public static function horarios(): array
    {
        return [
            'franjas exactas de 30 minutos' => ['08:00', '10:00', 30, ['08:00', '08:30', '09:00', '09:30']],
            'la franja que no cabe entera se descarta' => ['08:00', '10:00', 45, ['08:00', '08:45']],
            'una sola franja' => ['08:00', '08:30', 30, ['08:00']],
            'franja más larga que el horario' => ['08:00', '08:20', 30, []],
        ];
    }

    #[DataProvider('horarios')]
    public function test_genera_solo_franjas_completas_dentro_del_horario(string $inicio, string $fin, int $duracion, array $esperadas): void
    {
        $h = new HorarioAtencion(['hora_inicio' => $inicio, 'hora_fin' => $fin, 'duracion_franja_minutos' => $duracion]);

        $this->assertSame($esperadas, array_column($h->franjas(), 'inicio'));
    }

    public function test_a_minutos(): void
    {
        $this->assertSame(0, HorarioAtencion::aMinutos('00:00'));
        $this->assertSame(510, HorarioAtencion::aMinutos('08:30:00'));
    }
}
