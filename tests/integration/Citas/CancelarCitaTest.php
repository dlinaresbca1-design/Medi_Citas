<?php

namespace Tests\Feature\Citas;

use App\Models\Cita;
use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-013 (cancelar_cita.feature). Cita de Ana: lunes 22/03/2027 10:00. */
class CancelarCitaTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    private Cita $cita;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-22 07:00');
        $this->cita = $this->citaDe($this->ana, $this->luis, '2027-03-22', '10:00');
    }

    private function cancelar($user)
    {
        return $this->actingAs($user)->postJson("/api/citas/{$this->cita->id}/cancelar");
    }

    private function franjasDel22(): array
    {
        return $this->actingAs($this->anaUser)
            ->getJson("/api/disponibilidad/franjas?medico_id={$this->luis->id}&fecha=2027-03-22")->json('franjas.*.hora_inicio');
    }

    /** BDD-CIT-013-01 */
    public function test_cancelacion_por_el_paciente_y_por_el_personal(): void
    {
        $this->assertNotContains('10:00', $this->franjasDel22());

        $this->cancelar($this->anaUser)->assertOk()->assertJsonPath('data.estado', 'cancelada');
        $this->assertContains('10:00', $this->franjasDel22());

        $otra = $this->citaDe($this->ana, $this->luis, '2027-03-22', '10:30');
        $this->actingAs($this->personal)->postJson("/api/citas/{$otra->id}/cancelar")->assertOk();
    }

    /** BDD-CIT-013-02 */
    public function test_limite_de_2_horas(): void
    {
        $casos = [
            ['2027-03-22 07:59', 200, 'cancelada'],
            ['2027-03-22 08:00', 200, 'cancelada'],
            ['2027-03-22 08:01', 422, 'confirmada'],
            ['2027-03-22 10:30', 422, 'confirmada'],
        ];

        foreach ($casos as [$ahora, $status, $estado]) {
            $this->cita->refresh()->update(['estado' => Cita::CONFIRMADA]);
            $this->ahora($ahora);
            $this->cancelar($this->anaUser)->assertStatus($status);
            $this->assertSame($estado, $this->cita->fresh()->estado, "Caso {$ahora}");
        }
    }

    /** BDD-CIT-013-03 */
    public function test_solo_citas_confirmadas(): void
    {
        foreach ([Cita::ATENDIDA, Cita::NO_ASISTIO, Cita::CANCELADA, Cita::REPROGRAMADA] as $estado) {
            $this->cita->update(['estado' => $estado]);
            $this->cancelar($this->anaUser)->assertStatus(422)->assertJsonValidationErrors(['cita']);
            $this->assertSame($estado, $this->cita->fresh()->estado);
        }
    }

    /** BDD-CIT-013-04 */
    public function test_un_paciente_no_cancela_la_cita_de_otro(): void
    {
        $this->cancelar($this->pedroUser)->assertForbidden();
        $this->assertSame('confirmada', $this->cita->fresh()->estado);
    }

    /** BDD-CIT-013-05 */
    public function test_la_cita_cancelada_se_conserva_en_mis_citas(): void
    {
        $this->cancelar($this->anaUser)->assertOk();

        $this->actingAs($this->anaUser)->getJson('/api/mis-citas')
            ->assertJsonPath('data.0.fecha', '2027-03-22')
            ->assertJsonPath('data.0.hora_inicio', '10:00')
            ->assertJsonPath('data.0.estado_texto', 'Cancelada');
    }

    /** BDD-ACC-002-01 (Cancelar cita): Médico y Administrador no cancelan. */
    public function test_medico_y_administrador_no_cancelan(): void
    {
        $this->actingAs($this->luis->user)->postJson("/api/citas/{$this->cita->id}/cancelar")->assertForbidden();
        $this->actingAs($this->crearUsuario(Rol::ADMINISTRADOR))->postJson("/api/citas/{$this->cita->id}/cancelar")->assertForbidden();
    }
}
