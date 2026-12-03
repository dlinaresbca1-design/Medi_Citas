<?php

namespace Tests\Feature\Atencion;

use App\Models\Atencion;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/** HU-017, HU-018 y HU-019 (agenda_atencion_medica.feature). Ahora: lunes 22/03/2027 12:00. */
class AgendaAtencionTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    private Medico $sara;

    /** @var array<string, Cita> por hora */
    private array $citas = [];

    private Cita $deSara;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-22 12:00');

        $filas = [
            ['10:00', $this->pedro, Cita::CONFIRMADA],
            ['08:00', $this->ana, Cita::CONFIRMADA],
            ['09:00', $this->paciente('Carlos', 'Mena', '2000001')[1], Cita::CANCELADA],
            ['08:30', $this->paciente('Rosa', 'Quispe', '2000002')[1], Cita::ATENDIDA],
            ['09:30', $this->paciente('Juan', 'Mamani', '2000003')[1], Cita::NO_ASISTIO],
            ['11:00', $this->paciente('Eva', 'Torrez', '2000004')[1], Cita::REPROGRAMADA],
        ];
        foreach ($filas as [$hora, $paciente, $estado]) {
            $this->citas[$hora] = $this->citaDe($paciente, $this->luis, '2027-03-22', $hora, $estado);
        }

        $this->sara = $this->medico('Sara', 'Vela', $this->luis->especialidad, $this->luis->centroMedico);
        $this->horario($this->sara, 1, '08:00', '12:00');
        $this->deSara = $this->citaDe($this->paciente('Lucía', 'Cruz', '2000005')[1], $this->sara, '2027-03-22', '08:00');
    }

    private function luisUser()
    {
        return $this->luis->user;
    }

    private function atencion(array $cambios = []): array
    {
        return [
            'diagnostico' => 'Faringitis aguda', 'receta' => 'Amoxicilina 500 mg', 'indicaciones' => 'Reposo 3 días',
            'examenes_solicitados' => 'Hemograma', 'requiere_proxima_visita' => true, ...$cambios,
        ];
    }

    /** BDD-ATH-017-01 */
    public function test_agenda_del_dia(): void
    {
        $resp = $this->actingAs($this->luisUser())->getJson('/api/agenda?fecha=2027-03-22')->assertOk()->assertJsonCount(6, 'data');

        $this->assertSame(['08:00', '08:30', '09:00', '09:30', '10:00', '11:00'], $resp->json('data.*.hora_inicio'));
        $this->assertNotContains('Lucía Cruz', $resp->json('data.*.paciente'));
        foreach (['paciente', 'hora_inicio', 'motivo', 'estado_texto'] as $campo) {
            $this->assertNotNull($resp->json("data.0.{$campo}"));
        }
    }

    /** BDD-ATH-017-02 */
    public function test_dia_sin_citas(): void
    {
        $this->actingAs($this->luisUser())->getJson('/api/agenda?fecha=2027-03-23')
            ->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('mensaje', 'No tiene citas para esta fecha.');
    }

    /** BDD-ATH-017-03 y 017-04 */
    public function test_la_agenda_refleja_los_cambios(): void
    {
        $agenda = fn () => collect($this->actingAs($this->luisUser())->getJson('/api/agenda?fecha=2027-03-22')->json('data'))->keyBy('hora_inicio');

        $this->assertTrue($agenda()['08:00']['puede_registrar']);
        $this->assertFalse($agenda()['08:30']['puede_registrar']);

        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$this->citas['08:00']->id}/atencion", $this->atencion())->assertCreated();
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$this->citas['10:00']->id}/inasistencia")->assertOk();

        $this->assertSame('Atendida', $agenda()['08:00']['estado_texto']);
        $this->assertSame('No asistió', $agenda()['10:00']['estado_texto']);
    }

    /** BDD-ATH-017-05 */
    public function test_usuario_medico_sin_medico_asociado(): void
    {
        $nmedico = $this->crearUsuario(Rol::MEDICO, ['username' => 'nmedico']);
        $this->actingAs($nmedico)->getJson('/api/agenda')->assertNotFound()
            ->assertJsonPath('message', 'Su usuario no tiene una agenda asociada. Pida al Administrador que lo registre como médico.');
    }

    /** BDD-ATH-018-01 */
    public function test_registrar_atencion(): void
    {
        $cita = $this->citas['08:00'];
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$cita->id}/atencion", $this->atencion())
            ->assertCreated()->assertJsonPath('data.registrada_por', 'Luis Paz');

        $this->assertSame('atendida', $cita->fresh()->estado);
        $this->assertDatabaseHas('atenciones', [
            'cita_id' => $cita->id, 'diagnostico' => 'Faringitis aguda', 'receta' => 'Amoxicilina 500 mg',
            'indicaciones' => 'Reposo 3 días', 'examenes_solicitados' => 'Hemograma', 'requiere_proxima_visita' => true,
            'user_id' => $this->luis->user_id,
        ]);
        $this->actingAs($this->luisUser())->getJson("/api/agenda/citas/{$cita->id}/atencion")
            ->assertOk()->assertJsonPath('data.diagnostico', 'Faringitis aguda');
    }

    /** BDD-ATH-018-02 y 019-02 */
    public function test_no_opera_sobre_la_cita_de_otro_medico(): void
    {
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$this->deSara->id}/atencion", $this->atencion())->assertForbidden();
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$this->deSara->id}/inasistencia")->assertForbidden();
        $this->actingAs($this->luisUser())->getJson("/api/agenda/citas/{$this->deSara->id}/atencion")->assertForbidden();
        $this->assertSame('confirmada', $this->deSara->fresh()->estado);
    }

    /** BDD-ATH-018-03 y 019-03 */
    public function test_solo_citas_confirmadas(): void
    {
        foreach (['09:00' => 'cancelada', '09:30' => 'no_asistio', '11:00' => 'reprogramada', '08:30' => 'atendida'] as $hora => $estado) {
            $cita = $this->citas[$hora];
            $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$cita->id}/atencion", $this->atencion())->assertStatus(422);
            $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$cita->id}/inasistencia")->assertStatus(422);
            $this->assertSame($estado, $cita->fresh()->estado);
        }
    }

    /** BDD-ATH-018-04 */
    public function test_diagnostico_obligatorio(): void
    {
        $cita = $this->citas['08:00'];
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$cita->id}/atencion", $this->atencion(['diagnostico' => '']))
            ->assertStatus(422)->assertJsonValidationErrors(['diagnostico']);

        $this->assertDatabaseCount('atenciones', 0);
        $this->assertSame('confirmada', $cita->fresh()->estado);
    }

    /** BDD-ATH-018-05 */
    public function test_la_correccion_conserva_el_registro_previo(): void
    {
        $cita = $this->citas['08:30'];
        Atencion::create(['cita_id' => $cita->id, 'diagnostico' => 'Resfrío común', 'user_id' => $this->luis->user_id]);

        $this->travel(1)->hours();
        $this->actingAs($this->luisUser())->putJson("/api/agenda/citas/{$cita->id}/atencion", ['diagnostico' => 'Rinitis alérgica'])
            ->assertOk()
            ->assertJsonPath('data.diagnostico', 'Rinitis alérgica')
            ->assertJsonPath('data.registrada_por', 'Luis Paz')
            ->assertJsonPath('data.versiones.0.version', 1)
            ->assertJsonPath('data.versiones.0.diagnostico', 'Resfrío común');

        $this->assertSame('atendida', $cita->fresh()->estado);
        $this->assertDatabaseCount('atencion_versiones', 1);
    }

    /** BDD-ATH-019-01 */
    public function test_marcar_inasistencia(): void
    {
        $cita = $this->citas['10:00'];
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$cita->id}/inasistencia")->assertOk()->assertJsonPath('data.estado_texto', 'No asistió');

        $this->assertDatabaseMissing('atenciones', ['cita_id' => $cita->id]);
        $this->actingAs($this->pedroUser)->getJson('/api/historial')->assertJsonPath('data.0.estado_texto', 'No asistió');
    }

    public function test_no_se_registra_antes_de_la_hora_de_la_cita(): void
    {
        $futura = $this->citaDe($this->ana, $this->luis, '2027-03-29', '08:00');
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$futura->id}/atencion", $this->atencion())->assertStatus(422);
        $this->actingAs($this->luisUser())->postJson("/api/agenda/citas/{$futura->id}/inasistencia")->assertStatus(422);
    }

    /** BDD-ACC-002-01 (Agenda, atención e inasistencia) y BDD-ACC-002-05 */
    public function test_otros_roles_no_acceden(): void
    {
        foreach ([Rol::PACIENTE, Rol::PERSONAL_ADMINISTRATIVO, Rol::ADMINISTRADOR, Rol::CONTABILIDAD] as $rol) {
            $u = $this->crearUsuario($rol);
            $this->actingAs($u)->getJson('/api/agenda')->assertForbidden();
            $this->actingAs($u)->postJson("/api/agenda/citas/{$this->citas['08:00']->id}/atencion", $this->atencion())->assertForbidden();
            $this->actingAs($u)->postJson("/api/agenda/citas/{$this->citas['10:00']->id}/inasistencia")->assertForbidden();
            $this->actingAs($u)->getJson("/api/agenda/citas/{$this->citas['08:30']->id}/atencion")->assertForbidden();
        }
    }
}
