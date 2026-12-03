<?php

namespace Tests\Feature\Catalogos;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-006 y HU-007 (centros_especialidades.feature). */
class CentrosEspecialidadesTest extends TestCase
{
    use CreaCatalogos, RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
        $this->admin = $this->crearUsuario(Rol::ADMINISTRADOR);
    }

    /** BDD-CAT-006-01 */
    public function test_registrar_centro(): void
    {
        $this->actingAs($this->admin)->postJson('/api/centros', [
            'nombre' => 'Centro Sur', 'direccion' => 'Av. Blanco Galindo 123', 'telefono' => '4400000',
        ])->assertCreated()->assertJsonPath('data.estado', true);

        $this->assertDatabaseHas('centros_medicos', ['nombre' => 'Centro Sur', 'estado' => true]);
    }

    /** BDD-CAT-007-01 */
    public function test_registrar_especialidad(): void
    {
        $this->actingAs($this->admin)->postJson('/api/especialidades', ['nombre' => 'Pediatría', 'descripcion' => 'Atención infantil'])
            ->assertCreated()->assertJsonPath('data.estado', true);
    }

    /** BDD-CAT-006-02 */
    public function test_nombre_obligatorio(): void
    {
        $this->actingAs($this->admin)->postJson('/api/centros', ['nombre' => ''])->assertStatus(422)->assertJsonValidationErrors(['nombre']);
        $this->actingAs($this->admin)->postJson('/api/especialidades', ['nombre' => ' '])->assertStatus(422)->assertJsonValidationErrors(['nombre']);
    }

    /** BDD-CAT-006-03 */
    public function test_nombre_repetido(): void
    {
        $this->centro('Centro Sur');
        $this->especialidad('Pediatría');

        $this->actingAs($this->admin)->postJson('/api/centros', ['nombre' => 'centro sur'])->assertStatus(422)->assertJsonValidationErrors(['nombre']);
        $this->actingAs($this->admin)->postJson('/api/especialidades', ['nombre' => 'PEDIATRÍA'])->assertStatus(422);
    }

    /** BDD-CAT-006-04 */
    public function test_editar(): void
    {
        $centro = $this->centro('Centro Sur', ['telefono' => '4400000']);
        $esp = $this->especialidad('Pediatría');

        $this->actingAs($this->admin)->putJson("/api/centros/{$centro->id}", ['nombre' => 'Centro Sur', 'telefono' => '4411111'])
            ->assertOk()->assertJsonPath('data.telefono', '4411111');
        $this->actingAs($this->admin)->putJson("/api/especialidades/{$esp->id}", ['nombre' => 'Pediatría', 'descripcion' => 'Atención de 0 a 14 años'])
            ->assertOk()->assertJsonPath('data.descripcion', 'Atención de 0 a 14 años');
    }

    /** BDD-CAT-006-05 y 006-06 */
    public function test_desactivar_conserva_citas_y_reactivar(): void
    {
        $centro = $this->centro();
        $esp = $this->especialidad();
        $medico = $this->medico('Luis', 'Paz', $esp, $centro);
        $h = $this->horario($medico, 1, '08:00', '10:00');
        $cita = $this->cita($medico, $h, now()->addWeek()->toDateString(), '08:00', '08:30');

        $this->actingAs($this->admin)->patchJson("/api/centros/{$centro->id}/estado", ['estado' => false])
            ->assertOk()->assertJsonPath('citas_confirmadas_futuras', 1);
        $this->actingAs($this->admin)->patchJson("/api/especialidades/{$esp->id}/estado", ['estado' => false])->assertOk();

        $this->assertDatabaseHas('citas', ['id' => $cita->id, 'estado' => 'confirmada']);

        $paciente = $this->crearUsuario(Rol::PACIENTE);
        $this->actingAs($paciente)->getJson('/api/disponibilidad/centros')->assertOk()->assertJsonCount(0, 'data');

        $this->actingAs($this->admin)->patchJson("/api/centros/{$centro->id}/estado", ['estado' => true])->assertOk();
        $this->actingAs($this->admin)->patchJson("/api/especialidades/{$esp->id}/estado", ['estado' => true])->assertOk();
        $this->actingAs($paciente)->getJson('/api/disponibilidad/centros')->assertOk()->assertJsonPath('data.0.nombre', 'Centro Sur');
    }

    public function test_no_existe_eliminacion_y_solo_admin(): void
    {
        $centro = $this->centro();
        $this->actingAs($this->admin)->deleteJson("/api/centros/{$centro->id}")->assertStatus(405);

        foreach ([Rol::MEDICO, Rol::CONTABILIDAD, Rol::PERSONAL_ADMINISTRATIVO, Rol::PACIENTE] as $rol) {
            $u = $this->crearUsuario($rol);
            $this->actingAs($u)->getJson('/api/centros')->assertForbidden();
            $this->actingAs($u)->postJson('/api/especialidades', ['nombre' => 'X'])->assertForbidden();
            $this->actingAs($u)->getJson('/api/medicos')->assertForbidden();
            $this->actingAs($u)->getJson('/api/horarios?medico_id=1')->assertForbidden();
        }
    }
}
