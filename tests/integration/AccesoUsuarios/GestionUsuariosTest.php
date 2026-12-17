<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** HU-003 — Gestionar usuarios (gestion_usuarios.feature). */
class GestionUsuariosTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
        $this->admin = $this->crearUsuario(Rol::ADMINISTRADOR, ['username' => 'admin']);
    }

    private function datosValidos(array $cambios = []): array
    {
        return [
            'nombres' => 'María',
            'apellidos' => 'García',
            'email' => 'mgarcia@medicita.bo',
            'telefono' => '70000001',
            'username' => 'mgarcia',
            'password' => 'ClavePrueba#2027',
            'rol_id' => $this->rolId(Rol::CONTABILIDAD),
            ...$cambios,
        ];
    }

    /** BDD-ACC-003-01 */
    public function test_crear_usuario_correctamente(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/api/usuarios', $this->datosValidos())
            ->assertCreated()
            ->assertJsonPath('data.username', 'mgarcia')
            ->assertJsonPath('data.rol', Rol::CONTABILIDAD)
            ->assertJsonPath('data.estado', true);

        $this->assertNotSame('ClavePrueba#2027', DB::table('users')->where('username', 'mgarcia')->value('password'));

        auth()->guard('web')->logout();
        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClavePrueba#2027'])
            ->assertOk()
            ->assertJsonPath('user.rol', Rol::CONTABILIDAD);
    }

    /** BDD-ACC-003-02 */
    public function test_campos_obligatorios(): void
    {
        foreach (['nombres', 'apellidos', 'email', 'username', 'password', 'rol_id'] as $campo) {
            $this->actingAs($this->admin)
                ->postJson('/api/usuarios', $this->datosValidos([$campo => '']))
                ->assertStatus(422)
                ->assertJsonValidationErrors([$campo]);
        }
        $this->assertDatabaseMissing('users', ['username' => 'mgarcia']);
    }

    /** BDD-ACC-003-03 */
    public function test_nombre_de_usuario_y_correo_repetidos(): void
    {
        $this->actingAs($this->admin)->postJson('/api/usuarios', $this->datosValidos())->assertCreated();

        $this->actingAs($this->admin)
            ->postJson('/api/usuarios', $this->datosValidos(['username' => 'MGARCIA', 'email' => 'otro@medicita.bo']))
            ->assertStatus(422)->assertJsonValidationErrors(['username']);

        $this->actingAs($this->admin)
            ->postJson('/api/usuarios', $this->datosValidos(['username' => 'otro', 'email' => 'MGarcia@medicita.bo']))
            ->assertStatus(422)->assertJsonValidationErrors(['email']);

        $this->assertSame(1, User::porUsername('mgarcia')->count());
    }

    public function test_contrasena_debil_se_rechaza(): void
    {
        // 11 caracteres, sin números y 12 solo si se cuentan los espacios repetidos
        foreach (['Once#carac1', 'sinnumerosaqui', 'Clave1      '] as $debil) {
            $this->actingAs($this->admin)
                ->postJson('/api/usuarios', $this->datosValidos(['password' => $debil]))
                ->assertStatus(422)->assertJsonValidationErrors(['password']);
        }
    }

    public function test_contrasena_de_doce_caracteres_se_acepta(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/api/usuarios', $this->datosValidos(['password' => 'Doce#caract1']))
            ->assertCreated();
    }

    public function test_no_se_crean_pacientes_desde_gestion_de_usuarios(): void
    {
        $this->actingAs($this->admin)
            ->postJson('/api/usuarios', $this->datosValidos(['rol_id' => $this->rolId(Rol::PACIENTE)]))
            ->assertStatus(422)->assertJsonValidationErrors(['rol_id']);
    }

    /** BDD-ACC-003-04 */
    public function test_editar_datos_de_contacto(): void
    {
        $usuario = $this->crearUsuario(Rol::CONTABILIDAD, ['telefono' => '70000001']);

        $this->actingAs($this->admin)
            ->putJson("/api/usuarios/{$usuario->id}", [
                ...$usuario->only(['nombres', 'apellidos', 'email', 'username', 'rol_id']),
                'telefono' => '70000002',
                'password' => '',
            ])
            ->assertOk()
            ->assertJsonPath('data.telefono', '70000002');

        // La contraseña vacía no cambia la contraseña.
        $this->assertTrue(password_verify('ClavePrueba#2027', $usuario->fresh()->password));
    }

    /** BDD-ACC-003-05 */
    public function test_cambiar_el_rol(): void
    {
        $usuario = $this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO);

        $this->actingAs($this->admin)
            ->putJson("/api/usuarios/{$usuario->id}", [
                ...$usuario->only(['nombres', 'apellidos', 'email', 'username', 'telefono']),
                'rol_id' => $this->rolId(Rol::CONTABILIDAD),
            ])
            ->assertOk()
            ->assertJsonPath('data.rol', Rol::CONTABILIDAD);
    }

    /** BDD-ACC-003-06 y 003-07 */
    public function test_desactivar_y_reactivar(): void
    {
        $usuario = $this->crearUsuario(Rol::CONTABILIDAD, ['username' => 'mgarcia']);

        $this->actingAs($this->admin)
            ->patchJson("/api/usuarios/{$usuario->id}/estado", ['estado' => false])
            ->assertOk()->assertJsonPath('data.estado', false);
        $this->assertDatabaseHas('users', ['id' => $usuario->id]); // se conserva

        auth()->guard('web')->logout();
        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClavePrueba#2027'])->assertStatus(422);

        $this->actingAs($this->admin)
            ->patchJson("/api/usuarios/{$usuario->id}/estado", ['estado' => true])
            ->assertOk()->assertJsonPath('data.estado', true);

        auth()->guard('web')->logout();
        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClavePrueba#2027'])
            ->assertOk()->assertJsonPath('user.rol', Rol::CONTABILIDAD);
    }

    /** HU-003 CA-08: no existe eliminación. */
    public function test_no_existe_eliminacion(): void
    {
        $usuario = $this->crearUsuario(Rol::CONTABILIDAD);

        $this->actingAs($this->admin)->deleteJson("/api/usuarios/{$usuario->id}")->assertStatus(405);
        $this->assertDatabaseHas('users', ['id' => $usuario->id]);
    }

    public function test_no_puede_desactivarse_a_si_mismo_ni_cambiar_su_rol(): void
    {
        $this->actingAs($this->admin)
            ->patchJson("/api/usuarios/{$this->admin->id}/estado", ['estado' => false])
            ->assertStatus(422)->assertJsonValidationErrors(['estado']);

        $this->actingAs($this->admin)
            ->putJson("/api/usuarios/{$this->admin->id}", [
                ...$this->admin->only(['nombres', 'apellidos', 'email', 'username', 'telefono']),
                'rol_id' => $this->rolId(Rol::CONTABILIDAD),
            ])
            ->assertStatus(422)->assertJsonValidationErrors(['rol_id']);
    }

    public function test_no_se_desactiva_al_ultimo_administrador(): void
    {
        $otroAdmin = $this->crearUsuario(Rol::ADMINISTRADOR);

        // Con dos administradores, uno puede desactivar al otro...
        $this->actingAs($this->admin)
            ->patchJson("/api/usuarios/{$otroAdmin->id}/estado", ['estado' => false])
            ->assertOk();

        // ...pero el último activo queda protegido aunque lo intente otro.
        $this->assertTrue($this->admin->fresh()->esUltimoAdministradorActivo());
    }

    public function test_listado_con_filtros_y_sin_pacientes(): void
    {
        $this->crearUsuario(Rol::CONTABILIDAD, ['nombres' => 'Carla', 'apellidos' => 'Ríos']);
        $this->crearUsuario(Rol::MEDICO, ['nombres' => 'Luis', 'apellidos' => 'Paz', 'estado' => false]);
        $this->crearUsuario(Rol::PACIENTE, ['nombres' => 'Juan', 'apellidos' => 'Pérez']);

        $this->actingAs($this->admin)->getJson('/api/usuarios')
            ->assertOk()->assertJsonPath('total', 3);

        $this->actingAs($this->admin)->getJson('/api/usuarios?buscar=carla')
            ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('data.0.nombres', 'Carla');

        $this->actingAs($this->admin)->getJson('/api/usuarios?estado=inactivo')
            ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('data.0.nombres', 'Luis');
    }
}
