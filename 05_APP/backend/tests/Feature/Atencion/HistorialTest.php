<?php

namespace Tests\Feature\Atencion;

use App\Models\Atencion;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/** HU-020 (historial_citas.feature). Ahora: 22/03/2027 12:00. */
class HistorialTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    private Medico $sara;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-22 12:00');
        $this->horario($this->luis, 3, '08:00', '12:00'); // miércoles
        $this->sara = $this->medico('Sara', 'Vela', $this->especialidad('Dermatología'), $this->luis->centroMedico);
        $this->horario($this->sara, 5, '08:00', '12:00'); // viernes

        $faringitis = $this->citaDe($this->ana, $this->luis, '2027-03-01', '09:00', Cita::ATENDIDA);
        $dermatitis = $this->citaDe($this->ana, $this->sara, '2027-03-05', '10:00', Cita::ATENDIDA);
        $this->citaDe($this->ana, $this->luis, '2027-03-08', '09:00', Cita::CANCELADA);
        $this->citaDe($this->ana, $this->luis, '2027-03-10', '09:00', Cita::NO_ASISTIO);
        $this->citaDe($this->ana, $this->sara, '2027-03-12', '10:00', Cita::REPROGRAMADA);
        $this->citaDe($this->ana, $this->luis, '2027-03-29', '09:00');
        $gastritis = $this->citaDe($this->pedro, $this->luis, '2027-03-02', '09:30', Cita::ATENDIDA);

        Atencion::create(['cita_id' => $faringitis->id, 'diagnostico' => 'Faringitis', 'user_id' => $this->luis->user_id]);
        Atencion::create(['cita_id' => $dermatitis->id, 'diagnostico' => 'Dermatitis', 'user_id' => $this->sara->user_id]);
        Atencion::create(['cita_id' => $gastritis->id, 'diagnostico' => 'Gastritis', 'user_id' => $this->luis->user_id]);
    }

    /** BDD-ATH-020-01 */
    public function test_el_paciente_consulta_su_historial(): void
    {
        $resp = $this->actingAs($this->anaUser)->getJson('/api/historial')->assertOk()->assertJsonCount(5, 'data');

        $this->assertEqualsCanonicalizing(['Atendida', 'Atendida', 'Cancelada', 'No asistió', 'Reprogramada'], $resp->json('data.*.estado_texto'));
        $this->assertNotContains('2027-03-29', $resp->json('data.*.fecha'));
        $this->assertStringNotContainsString('Faringitis', $resp->getContent());
        $this->assertStringNotContainsString('Dermatitis', $resp->getContent());
        foreach (['fecha', 'centro_medico', 'medico', 'especialidad', 'estado'] as $campo) {
            $this->assertNotNull($resp->json("data.0.{$campo}"));
        }
    }

    /** BDD-ATH-020-02 */
    public function test_el_paciente_no_accede_al_historial_de_otro(): void
    {
        $this->actingAs($this->anaUser)->getJson("/api/historial/pacientes/{$this->pedro->id}")->assertForbidden();
    }

    /** BDD-ATH-020-03 */
    public function test_historial_vacio(): void
    {
        [$carlos] = $this->paciente('Carlos', 'Mena', '3333333');
        $this->actingAs($carlos)->getJson('/api/historial')->assertJsonCount(0, 'data')->assertJsonPath('mensaje', 'No hay citas en el historial.');
    }

    /** BDD-ATH-020-04 */
    public function test_el_medico_ve_la_informacion_clinica_solo_de_lo_que_atendio(): void
    {
        $resp = $this->actingAs($this->luis->user)->getJson("/api/historial/pacientes/{$this->ana->id}")->assertOk()->assertJsonCount(5, 'data');

        $this->assertStringContainsString('Faringitis', $resp->getContent());
        $this->assertStringNotContainsString('Dermatitis', $resp->getContent());

        $this->actingAs($this->luis->user)->getJson('/api/historial/pacientes?buscar=rojas')->assertJsonPath('data.0.apellidos', 'Rojas');
    }

    public function test_el_medico_no_ve_pacientes_que_no_son_suyos(): void
    {
        [, $otro] = $this->paciente('Mario', 'Quiroga', '4444444');
        $this->actingAs($this->sara->user)->getJson("/api/historial/pacientes/{$this->pedro->id}")->assertForbidden();
        $this->actingAs($this->luis->user)->getJson("/api/historial/pacientes/{$otro->id}")->assertForbidden();
    }

    /** BDD-ATH-020-05 */
    public function test_el_administrador_ve_todo_sin_informacion_clinica(): void
    {
        $admin = $this->crearUsuario(Rol::ADMINISTRADOR);
        $resp = $this->actingAs($admin)->getJson("/api/historial/pacientes/{$this->pedro->id}")->assertOk()
            ->assertJsonPath('data.0.fecha', '2027-03-02')->assertJsonPath('data.0.estado_texto', 'Atendida');

        $this->assertStringNotContainsString('Gastritis', $resp->getContent());
        $this->assertArrayNotHasKey('atencion', $resp->json('data.0'));
    }

    /** BDD-ACC-002-01 (Historial de citas) */
    public function test_roles_sin_acceso(): void
    {
        foreach ([Rol::PERSONAL_ADMINISTRATIVO, Rol::CONTABILIDAD] as $rol) {
            $u = $this->crearUsuario($rol);
            $this->actingAs($u)->getJson('/api/historial')->assertForbidden();
            $this->actingAs($u)->getJson("/api/historial/pacientes/{$this->ana->id}")->assertForbidden();
        }
    }
}
