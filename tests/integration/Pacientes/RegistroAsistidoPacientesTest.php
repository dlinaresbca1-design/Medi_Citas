<?php

namespace Tests\Feature\Pacientes;

use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use App\Services\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\AccesoUsuarios\CreaUsuarios;
use Tests\TestCase;

/** HU-005 — Registrar y editar pacientes (registro_asistido_pacientes.feature). */
class RegistroAsistidoPacientesTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private User $personal;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
        $this->personal = $this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO);
    }

    private function pedro(array $cambios = []): array
    {
        return ['nombres' => 'Pedro', 'apellidos' => 'Luna', 'documento_identidad' => '7654321', 'telefono' => '73333333', ...$cambios];
    }

    /** BDD-PAC-005-01 */
    public function test_registrar_paciente_nuevo_sin_cuenta(): void
    {
        $this->actingAs($this->personal)->postJson('/api/pacientes', $this->pedro())
            ->assertCreated()
            ->assertJsonPath('data.documento_identidad', '7654321')
            ->assertJsonPath('data.tiene_cuenta', false);

        $this->assertDatabaseHas('pacientes', ['documento_identidad' => '7654321', 'user_id' => null, 'estado' => true]);
    }

    public function test_registrar_paciente_con_cuenta(): void
    {
        $this->actingAs($this->personal)->postJson('/api/pacientes', $this->pedro([
            'correo' => 'pluna@correo.bo', 'crear_cuenta' => true, 'username' => 'pluna', 'password' => 'ClavePrueba#2027',
        ]))->assertCreated()->assertJsonPath('data.tiene_cuenta', true)->assertJsonPath('data.username', 'pluna');

        $this->assertTrue(User::porUsername('pluna')->first()->tieneRol(Rol::PACIENTE));
    }

    /** BDD-PAC-005-02 */
    public function test_campos_obligatorios(): void
    {
        foreach (['nombres', 'apellidos', 'documento_identidad'] as $campo) {
            $this->actingAs($this->personal)->postJson('/api/pacientes', $this->pedro([$campo => '']))
                ->assertStatus(422)->assertJsonValidationErrors([$campo]);
        }
        $this->assertDatabaseCount('pacientes', 0);
    }

    /** BDD-PAC-005-03 */
    public function test_documento_repetido(): void
    {
        Paciente::create(['documento_identidad' => '1234567', 'nombres' => 'Ana', 'apellidos' => 'Rojas']);

        $this->actingAs($this->personal)->postJson('/api/pacientes', $this->pedro(['documento_identidad' => '1234567']))
            ->assertStatus(422)->assertJsonValidationErrors(['documento_identidad']);
        $this->assertSame(1, Paciente::where('documento_identidad', '1234567')->count());
    }

    /** BDD-PAC-005-04 y 005-05 */
    public function test_buscar_por_nombre_o_documento(): void
    {
        Paciente::create(['documento_identidad' => '7654321', 'nombres' => 'Pedro', 'apellidos' => 'Luna']);
        Paciente::create(['documento_identidad' => '1234567', 'nombres' => 'Ana', 'apellidos' => 'Rojas']);

        foreach (['Luna', 'pedro luna', '7654321'] as $criterio) {
            $this->actingAs($this->personal)->getJson('/api/pacientes?buscar='.urlencode($criterio))
                ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('data.0.apellidos', 'Luna');
        }

        $this->actingAs($this->personal)->getJson('/api/pacientes?buscar=9999999')
            ->assertOk()->assertJsonPath('total', 0);
    }

    /** BDD-PAC-005-06 */
    public function test_editar_datos(): void
    {
        $pedro = Paciente::create($this->pedro());

        $this->actingAs($this->personal)->putJson("/api/pacientes/{$pedro->id}", $this->pedro(['telefono' => '74444444']))
            ->assertOk()->assertJsonPath('data.telefono', '74444444');
    }

    public function test_editar_paciente_con_cuenta_sincroniza_la_cuenta(): void
    {
        $this->actingAs($this->personal)->postJson('/api/pacientes', $this->pedro([
            'correo' => 'pluna@correo.bo', 'crear_cuenta' => true, 'username' => 'pluna', 'password' => 'ClavePrueba#2027',
        ]))->assertCreated();
        $pedro = Paciente::where('documento_identidad', '7654321')->first();

        $this->actingAs($this->personal)->putJson("/api/pacientes/{$pedro->id}", $this->pedro(['correo' => 'nuevo@correo.bo']))
            ->assertOk();
        $this->assertSame('nuevo@correo.bo', User::porUsername('pluna')->first()->email);

        // Con cuenta, el correo es obligatorio.
        $this->actingAs($this->personal)->putJson("/api/pacientes/{$pedro->id}", $this->pedro(['correo' => '']))
            ->assertStatus(422)->assertJsonValidationErrors(['correo']);
    }

    /** BDD-PAC-005-07 */
    public function test_edicion_con_datos_invalidos(): void
    {
        $pedro = Paciente::create($this->pedro());

        $this->actingAs($this->personal)->putJson("/api/pacientes/{$pedro->id}", $this->pedro(['apellidos' => '']))
            ->assertStatus(422)->assertJsonValidationErrors(['apellidos']);
        $this->actingAs($this->personal)->putJson("/api/pacientes/{$pedro->id}", $this->pedro(['correo' => 'pluna-sin-arroba']))
            ->assertStatus(422)->assertJsonValidationErrors(['correo']);

        $this->assertDatabaseHas('pacientes', ['id' => $pedro->id, 'apellidos' => 'Luna', 'correo' => null]);
    }

    /** BDD-PAC-005-08: solo datos personales y de contacto. */
    public function test_solo_datos_personales_y_de_contacto(): void
    {
        $pedro = Paciente::create($this->pedro());

        $claves = array_keys($this->actingAs($this->personal)->getJson("/api/pacientes/{$pedro->id}")->assertOk()->json('data'));
        sort($claves);

        $this->assertSame(
            ['apellidos', 'correo', 'creado', 'documento_identidad', 'estado', 'id', 'nombres', 'telefono', 'tiene_cuenta', 'username'],
            $claves
        );
    }

    /** H-06: el personal crea la cuenta de un paciente registrado sin cuenta. */
    public function test_crear_cuenta_a_paciente_sin_cuenta(): void
    {
        $pedro = Paciente::create($this->pedro());

        $this->actingAs($this->personal)->postJson("/api/pacientes/{$pedro->id}/cuenta", [
            'correo' => 'pluna@correo.bo', 'username' => 'pluna', 'password' => 'ClavePrueba#2027',
        ])->assertCreated()->assertJsonPath('data.tiene_cuenta', true);

        auth()->guard('web')->logout();
        $this->withSession([Captcha::CLAVE_SESION => ['respuesta' => 2, 'expira' => now()->addMinutes(5)->getTimestamp()]])
            ->postJson('/api/login', ['username' => 'pluna', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => '2'])
            ->assertOk();

        // No se crea una segunda cuenta.
        $this->actingAs($this->personal)->postJson("/api/pacientes/{$pedro->id}/cuenta", [
            'correo' => 'otro@correo.bo', 'username' => 'otro', 'password' => 'ClavePrueba#2027',
        ])->assertStatus(422);
    }

    /** HU-005 CA-10 / BDD-TRV-008-01: no existe eliminación. */
    public function test_no_existe_eliminacion(): void
    {
        $pedro = Paciente::create($this->pedro());
        $this->actingAs($this->personal)->deleteJson("/api/pacientes/{$pedro->id}")->assertStatus(405);
        $this->assertDatabaseHas('pacientes', ['id' => $pedro->id]);
    }

    /** BDD-ACC-002-01 (Registrar y buscar pacientes) */
    public function test_otros_roles_no_acceden(): void
    {
        foreach ([Rol::MEDICO, Rol::CONTABILIDAD, Rol::PACIENTE, Rol::ADMINISTRADOR] as $rol) {
            $this->actingAs($this->crearUsuario($rol))->getJson('/api/pacientes')->assertForbidden();
        }
    }
}
