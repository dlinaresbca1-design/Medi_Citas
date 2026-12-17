<?php

namespace Tests\Feature\Catalogos;

use App\Models\Cita;
use App\Models\HorarioAtencion;
use App\Models\Medico;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * HU-010 (consultar_disponibilidad.feature).
 * "Ahora" = lunes 15/03/2027 08:00 en America/La_Paz.
 */
class DisponibilidadTest extends TestCase
{
    use CreaCatalogos, RefreshDatabase;

    private User $ana;

    private Medico $luis;

    private HorarioAtencion $lunes;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2027-03-15 08:00', 'America/La_Paz'));
        $this->sembrarRoles();
        $this->luis = $this->medico('Luis', 'Paz', $this->especialidad('Pediatría'), $this->centro('Centro Sur'));
        $this->lunes = $this->horario($this->luis, 1, '08:00', '10:00');
        $this->ana = $this->crearUsuario(Rol::PACIENTE);
    }

    private function franjas(string $fecha, ?Medico $medico = null)
    {
        return $this->actingAs($this->ana)->getJson('/api/disponibilidad/franjas?medico_id='.($medico ?? $this->luis)->id.'&fecha='.$fecha);
    }

    /** BDD-CAT-010-01 */
    public function test_consulta_de_fecha_futura(): void
    {
        $this->franjas('2027-03-22')->assertOk()
            ->assertJsonPath('franjas.*.hora_inicio', ['08:00', '08:30', '09:00', '09:30']);
    }

    /** BDD-CAT-010-02 */
    public function test_franja_ocupada_y_liberada(): void
    {
        $cita = $this->cita($this->luis, $this->lunes, '2027-03-22', '08:30', '09:00');
        $this->franjas('2027-03-22')->assertJsonPath('franjas.*.hora_inicio', ['08:00', '09:00', '09:30']);

        $cita->update(['estado' => Cita::CANCELADA]);
        $this->franjas('2027-03-22')->assertJsonPath('franjas.*.hora_inicio', ['08:00', '08:30', '09:00', '09:30']);
    }

    /** BDD-CAT-010-03 */
    public function test_hoy_solo_franjas_futuras(): void
    {
        $this->travelTo(Carbon::parse('2027-03-15 08:45', 'America/La_Paz'));
        $this->franjas('2027-03-15')->assertJsonPath('franjas.*.hora_inicio', ['09:00', '09:30']);
    }

    /** BDD-CAT-010-04 */
    public function test_fecha_pasada(): void
    {
        $this->franjas('2027-03-08')->assertStatus(422)->assertJsonValidationErrors(['fecha']);
    }

    /** BDD-CAT-010-05 */
    public function test_dia_sin_atencion(): void
    {
        $this->franjas('2027-03-23')->assertOk()->assertJsonCount(0, 'franjas')
            ->assertJsonPath('mensaje', 'No hay franjas disponibles para esta fecha.');
    }

    /** BDD-CAT-009-07: no hay franjas fuera del horario. */
    public function test_no_hay_franjas_fuera_del_horario(): void
    {
        $this->lunes->update(['hora_fin' => '12:00']);
        $horas = $this->franjas('2027-03-22')->json('franjas.*.hora_inicio');

        $this->assertNotContains('13:00', $horas);
        foreach ($horas as $h) {
            $this->assertTrue($h >= '08:00' && $h < '12:00');
        }
    }

    /** BDD-CAT-010-06 */
    public function test_elementos_desactivados_no_se_ofrecen(): void
    {
        foreach (['medico' => $this->luis, 'especialidad' => $this->luis->especialidad, 'centro' => $this->luis->centroMedico] as $modelo) {
            $modelo->update(['estado' => false]);

            $this->actingAs($this->ana)->getJson('/api/disponibilidad/medicos')->assertJsonCount(0, 'data');
            $this->actingAs($this->ana)->getJson('/api/disponibilidad/centros')->assertJsonCount(0, 'data');
            $this->franjas('2027-03-22')->assertStatus(422)->assertJsonValidationErrors(['medico_id']);

            $modelo->update(['estado' => true]);
        }
    }

    /** BDD-CAT-010-07 */
    public function test_medicos_filtrados_por_centro_y_especialidad(): void
    {
        $norte = $this->centro('Centro Norte');
        $cardio = $this->especialidad('Cardiología');
        $this->medico('Sara', 'Vela', $this->luis->especialidad, $norte);
        $this->medico('Raúl', 'Soto', $cardio, $this->luis->centroMedico);

        $this->actingAs($this->ana)
            ->getJson("/api/disponibilidad/medicos?centro_medico_id={$this->luis->centro_medico_id}&especialidad_id={$this->luis->especialidad_id}")
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.nombre_completo', 'Luis Paz');
    }

    /** BDD-ACC-002-01 (Consulta de disponibilidad) */
    public function test_roles_sin_acceso(): void
    {
        foreach ([Rol::MEDICO, Rol::ADMINISTRADOR, Rol::CONTABILIDAD] as $rol) {
            $this->actingAs($this->crearUsuario($rol))->getJson('/api/disponibilidad/centros')->assertForbidden();
        }
        $this->actingAs($this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO))->getJson('/api/disponibilidad/centros')->assertOk();
    }
}
