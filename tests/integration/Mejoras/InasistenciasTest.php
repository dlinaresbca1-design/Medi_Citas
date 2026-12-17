<?php

namespace Tests\Feature\Mejoras;

use App\Models\Cita;
use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/**
 * RF-28 / HU-028 (mejoras.feature): indicador de inasistencias.
 * Luis Paz (Pediatría, Centro Sur): 3 atendidas y 1 no asistió -> 25 %.
 * Raúl Soto (Cardiología, Centro Norte): 1 atendida y 1 no asistió -> 50 %.
 */
class InasistenciasTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-30 08:00');
        $pacientes = collect(range(1, 4))->map(fn ($i) => $this->paciente('P', "N{$i}", (string) (4000000 + $i))[1]);

        $this->citaDe($pacientes[0], $this->luis, '2027-03-22', '08:00', Cita::ATENDIDA);
        $this->citaDe($pacientes[1], $this->luis, '2027-03-22', '08:30', Cita::ATENDIDA);
        $this->citaDe($pacientes[2], $this->luis, '2027-03-22', '09:00', Cita::ATENDIDA);
        $this->citaDe($pacientes[3], $this->luis, '2027-03-22', '09:30', Cita::NO_ASISTIO);
        $this->citaDe($pacientes[0], $this->raul, '2027-03-22', '14:00', Cita::ATENDIDA);
        $this->citaDe($pacientes[1], $this->raul, '2027-03-22', '14:30', Cita::NO_ASISTIO);
        // No cuentan: no se sabe si el paciente faltó.
        $this->citaDe($pacientes[2], $this->raul, '2027-03-22', '15:00', Cita::CANCELADA);
        $this->citaDe($pacientes[3], $this->luis, '2027-03-29', '08:00', Cita::REPROGRAMADA);
    }

    private function reporte($user, string $query = 'desde=2027-03-01&hasta=2027-03-31')
    {
        return $this->actingAs($user)->getJson("/api/reportes/inasistencias?{$query}");
    }

    /** BDD-MEJ-028-01 */
    public function test_tasa_de_inasistencias_por_especialidad_y_por_medico(): void
    {
        $admin = $this->crearUsuario(Rol::ADMINISTRADOR);

        $this->reporte($admin)->assertOk()
            ->assertJsonPath('total', ['nombre' => 'Total', 'atendidas' => 4, 'no_asistio' => 2, 'cerradas' => 6, 'tasa' => 33.3])
            ->assertJsonPath('por_especialidad.0.nombre', 'Cardiología')
            ->assertJsonPath('por_especialidad.0.tasa', 50)
            ->assertJsonPath('por_especialidad.1.nombre', 'Pediatría')
            ->assertJsonPath('por_especialidad.1.tasa', 25)
            ->assertJsonPath('por_medico.0.nombre', 'Raúl Soto')
            ->assertJsonPath('por_medico.1.no_asistio', 1)
            ->assertJsonPath('por_medico.1.cerradas', 4);
    }

    /** BDD-MEJ-028-02 */
    public function test_filtra_por_centro(): void
    {
        $contabilidad = $this->crearUsuario(Rol::CONTABILIDAD);

        $this->reporte($contabilidad, "desde=2027-03-01&hasta=2027-03-31&centro_medico_id={$this->luis->centro_medico_id}")
            ->assertOk()
            ->assertJsonCount(1, 'por_medico')
            ->assertJsonPath('total.tasa', 25);
    }

    /** BDD-MEJ-028-03 */
    public function test_solo_administrador_y_contabilidad(): void
    {
        $this->reporte($this->anaUser)->assertForbidden();
        $this->reporte($this->personal)->assertForbidden();
        $this->reporte($this->luis->user)->assertForbidden();
    }

    public function test_rango_sin_citas_cerradas_no_divide_por_cero(): void
    {
        $this->reporte($this->crearUsuario(Rol::ADMINISTRADOR), 'desde=2027-01-01&hasta=2027-01-31')
            ->assertOk()->assertJsonPath('total.tasa', null)->assertJsonCount(0, 'por_medico');
    }
}
