<?php

namespace Tests\Feature\Catalogos;

use App\Models\HorarioAtencion;
use App\Models\Medico;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-009 (horarios_atencion.feature). Días: 1 = lunes ... 7 = domingo. */
class HorariosTest extends TestCase
{
    use CreaCatalogos, RefreshDatabase;

    private User $admin;

    private Medico $luis;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
        $this->admin = $this->crearUsuario(Rol::ADMINISTRADOR);
        $this->luis = $this->medico('Luis', 'Paz', $this->especialidad(), $this->centro());
    }

    private function registrar(array $datos)
    {
        return $this->actingAs($this->admin)->postJson('/api/horarios', ['medico_id' => $this->luis->id, ...$datos]);
    }

    /** BDD-CAT-009-01 */
    public function test_registrar_horario_y_generar_franjas(): void
    {
        $this->registrar(['dias' => [1], 'hora_inicio' => '08:00', 'hora_fin' => '10:00'])
            ->assertCreated()->assertJsonPath('data.0.franjas', ['08:00', '08:30', '09:00', '09:30'])
            ->assertJsonPath('data.0.duracion_franja_minutos', 30);

        $this->registrar(['dias' => [2], 'hora_inicio' => '08:00', 'hora_fin' => '10:00', 'duracion_franja_minutos' => 40])
            ->assertCreated()->assertJsonPath('data.0.franjas', ['08:00', '08:40', '09:20']);
    }

    public function test_varios_dias_a_la_vez(): void
    {
        $this->registrar(['dias' => [1, 3, 5], 'hora_inicio' => '08:00', 'hora_fin' => '12:00'])->assertCreated();
        $this->assertSame(3, HorarioAtencion::where('medico_id', $this->luis->id)->count());
    }

    /** BDD-CAT-009-02 */
    public function test_campos_obligatorios(): void
    {
        $base = ['medico_id' => $this->luis->id, 'dias' => [1], 'hora_inicio' => '08:00', 'hora_fin' => '10:00', 'duracion_franja_minutos' => 30];

        foreach (['medico_id', 'dias', 'hora_inicio', 'hora_fin', 'duracion_franja_minutos'] as $campo) {
            $this->actingAs($this->admin)->postJson('/api/horarios', [...$base, $campo => $campo === 'dias' ? [] : ''])
                ->assertStatus(422)->assertJsonValidationErrors([$campo]);
        }
        $this->assertDatabaseCount('horarios_atencion', 0);
    }

    /** BDD-CAT-009-03 */
    public function test_fin_posterior_al_inicio(): void
    {
        foreach ([['10:00', '10:00'], ['10:00', '09:00']] as [$i, $f]) {
            $this->registrar(['dias' => [2], 'hora_inicio' => $i, 'hora_fin' => $f])
                ->assertStatus(422)->assertJsonValidationErrors(['hora_fin']);
        }
    }

    public function test_la_franja_debe_caber(): void
    {
        $this->registrar(['dias' => [2], 'hora_inicio' => '08:00', 'hora_fin' => '08:20', 'duracion_franja_minutos' => 30])
            ->assertStatus(422)->assertJsonValidationErrors(['duracion_franja_minutos']);
    }

    /** BDD-CAT-009-04 */
    public function test_solapamiento_y_horarios_consecutivos(): void
    {
        $this->horario($this->luis, 1, '08:00', '12:00');

        $this->registrar(['dias' => [1], 'hora_inicio' => '11:00', 'hora_fin' => '14:00'])
            ->assertStatus(422)->assertJsonValidationErrors(['hora_inicio']);
        $this->registrar(['dias' => [1], 'hora_inicio' => '12:00', 'hora_fin' => '16:00'])->assertCreated();
    }

    public function test_si_un_dia_se_solapa_no_se_registra_ninguno(): void
    {
        $this->horario($this->luis, 3, '08:00', '12:00');

        $this->registrar(['dias' => [1, 3], 'hora_inicio' => '09:00', 'hora_fin' => '11:00'])->assertStatus(422);
        $this->assertSame(1, HorarioAtencion::count());
    }

    /** BDD-CAT-009-05 */
    public function test_editar_horario_sin_citas(): void
    {
        $h = $this->horario($this->luis, 3, '08:00', '12:00');

        $this->actingAs($this->admin)->putJson("/api/horarios/{$h->id}", ['dia_semana' => 3, 'hora_inicio' => '09:00', 'hora_fin' => '11:00'])
            ->assertOk()->assertJsonPath('data.franjas', ['09:00', '09:30', '10:00', '10:30']);
    }

    /** BDD-CAT-009-06 */
    public function test_editar_generando_solapamiento(): void
    {
        $this->horario($this->luis, 4, '08:00', '10:00');
        $segundo = $this->horario($this->luis, 4, '14:00', '16:00');

        $this->actingAs($this->admin)->putJson("/api/horarios/{$segundo->id}", ['dia_semana' => 4, 'hora_inicio' => '09:00', 'hora_fin' => '16:00'])
            ->assertStatus(422);
        $this->assertSame('14:00', substr($segundo->fresh()->hora_inicio, 0, 5));
    }

    public function test_no_se_edita_un_horario_con_citas_futuras(): void
    {
        $h = $this->horario($this->luis, 1, '08:00', '10:00');
        $this->cita($this->luis, $h, now()->next('Monday')->toDateString(), '08:00', '08:30');

        $this->actingAs($this->admin)->putJson("/api/horarios/{$h->id}", ['dia_semana' => 1, 'hora_inicio' => '09:00', 'hora_fin' => '10:00'])
            ->assertStatus(422);
    }

    public function test_reactivar_valida_solapamiento(): void
    {
        $viejo = $this->horario($this->luis, 1, '08:00', '12:00');
        $this->actingAs($this->admin)->patchJson("/api/horarios/{$viejo->id}/estado", ['estado' => false])->assertOk();
        $this->horario($this->luis, 1, '10:00', '14:00');

        $this->actingAs($this->admin)->patchJson("/api/horarios/{$viejo->id}/estado", ['estado' => true])->assertStatus(422);
    }
}
