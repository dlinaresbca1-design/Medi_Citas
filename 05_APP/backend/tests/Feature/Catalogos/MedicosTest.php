<?php

namespace Tests\Feature\Catalogos;

use App\Models\Medico;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-008 (medicos.feature). */
class MedicosTest extends TestCase
{
    use CreaCatalogos, RefreshDatabase;

    private User $admin;

    private User $lpaz;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
        $this->admin = $this->crearUsuario(Rol::ADMINISTRADOR);
        $this->lpaz = $this->crearUsuario(Rol::MEDICO, ['username' => 'lpaz', 'nombres' => 'Luis', 'apellidos' => 'Paz', 'telefono' => '75555555']);
    }

    private function registrarLpaz(): Medico
    {
        $this->actingAs($this->admin)->postJson('/api/medicos', [
            'user_id' => $this->lpaz->id,
            'especialidad_id' => $this->especialidad()->id,
            'centro_medico_id' => $this->centro('Centro Sur')->id,
        ])->assertCreated();

        return Medico::where('user_id', $this->lpaz->id)->firstOrFail();
    }

    /** BDD-CAT-008-01 */
    public function test_registrar_medico(): void
    {
        $medico = $this->registrarLpaz();

        $this->assertTrue($medico->estado);
        $this->assertSame('Centro Sur', $medico->centroMedico->nombre);
    }

    public function test_usuarios_disponibles_excluye_los_ya_asociados(): void
    {
        $this->actingAs($this->admin)->getJson('/api/medicos/usuarios-disponibles')->assertJsonCount(1, 'data');
        $this->registrarLpaz();
        $this->actingAs($this->admin)->getJson('/api/medicos/usuarios-disponibles')->assertJsonCount(0, 'data');
    }

    /** BDD-CAT-008-02 */
    public function test_datos_obligatorios(): void
    {
        $base = ['user_id' => $this->lpaz->id, 'especialidad_id' => $this->especialidad()->id, 'centro_medico_id' => $this->centro()->id];

        foreach (['especialidad_id', 'centro_medico_id', 'user_id'] as $campo) {
            $this->actingAs($this->admin)->postJson('/api/medicos', [...$base, $campo => null])
                ->assertStatus(422)->assertJsonValidationErrors([$campo]);
        }
        $this->assertDatabaseCount('medicos', 0);
    }

    public function test_el_usuario_debe_tener_rol_medico(): void
    {
        $contador = $this->crearUsuario(Rol::CONTABILIDAD);

        $this->actingAs($this->admin)->postJson('/api/medicos', [
            'user_id' => $contador->id, 'especialidad_id' => $this->especialidad()->id, 'centro_medico_id' => $this->centro()->id,
        ])->assertStatus(422)->assertJsonValidationErrors(['user_id']);
    }

    /** BDD-CAT-008-03 */
    public function test_no_puede_tener_un_segundo_centro(): void
    {
        $medico = $this->registrarLpaz();
        $norte = $this->centro('Centro Norte');

        $this->actingAs($this->admin)->putJson("/api/medicos/{$medico->id}", [
            'especialidad_id' => $medico->especialidad_id, 'centro_medico_id' => $norte->id,
        ])->assertStatus(422)->assertJsonValidationErrors(['centro_medico_id']);

        $this->assertSame('Centro Sur', $medico->fresh()->centroMedico->nombre);
    }

    /** BDD-CAT-008-04 */
    public function test_un_usuario_no_se_asocia_a_dos_medicos(): void
    {
        $medico = $this->registrarLpaz();

        $this->actingAs($this->admin)->postJson('/api/medicos', [
            'user_id' => $this->lpaz->id, 'especialidad_id' => $medico->especialidad_id, 'centro_medico_id' => $this->centro('Centro Norte')->id,
        ])->assertStatus(422)->assertJsonValidationErrors(['user_id']);

        $this->assertDatabaseCount('medicos', 1);
    }

    /** BDD-CAT-008-05 */
    public function test_editar_telefono(): void
    {
        $medico = $this->registrarLpaz();

        $this->actingAs($this->admin)->putJson("/api/medicos/{$medico->id}", [
            'especialidad_id' => $medico->especialidad_id, 'centro_medico_id' => $medico->centro_medico_id, 'telefono' => '76666666',
        ])->assertOk()->assertJsonPath('data.telefono', '76666666');

        $this->actingAs($this->admin)->getJson('/api/medicos')->assertJsonPath('data.0.telefono', '76666666');
    }

    /** BDD-CAT-008-06 y 008-07 */
    public function test_desactivar_y_reactivar(): void
    {
        $medico = $this->registrarLpaz();
        $h = $this->horario($medico, 1, '08:00', '10:00');
        $cita = $this->cita($medico, $h, now()->addWeek()->toDateString(), '08:00', '08:30');
        $paciente = $this->crearUsuario(Rol::PACIENTE);

        $this->actingAs($this->admin)->patchJson("/api/medicos/{$medico->id}/estado", ['estado' => false])
            ->assertOk()->assertJsonPath('citas_confirmadas_futuras', 1);
        $this->actingAs($paciente)->getJson('/api/disponibilidad/medicos')->assertJsonCount(0, 'data');
        $this->assertDatabaseHas('citas', ['id' => $cita->id]);

        $this->actingAs($this->admin)->patchJson("/api/medicos/{$medico->id}/estado", ['estado' => true])->assertOk();
        $this->actingAs($paciente)->getJson('/api/disponibilidad/medicos')->assertJsonCount(1, 'data');
    }

    public function test_no_se_cambia_el_rol_de_un_usuario_medico(): void
    {
        $this->registrarLpaz();

        $this->actingAs($this->admin)->putJson("/api/usuarios/{$this->lpaz->id}", [
            ...$this->lpaz->only(['nombres', 'apellidos', 'email', 'username', 'telefono']),
            'rol_id' => $this->rolId(Rol::CONTABILIDAD),
        ])->assertStatus(422)->assertJsonValidationErrors(['rol_id']);
    }
}
