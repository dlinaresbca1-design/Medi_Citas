<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Services\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** HU-001 — Iniciar y cerrar sesión (autenticacion.feature). */
class AutenticacionTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
        $this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO, ['username' => 'mgarcia']);
        $this->crearUsuario(Rol::PACIENTE, ['username' => 'jperez']);
    }

    private function conCaptcha(int $respuesta = 7): static
    {
        return $this->withSession([Captcha::CLAVE_SESION => [
            'respuesta' => $respuesta,
            'expira' => now()->addMinutes(5)->getTimestamp(),
        ]]);
    }

    /** BDD-ACC-001-01 */
    public function test_usuario_interno_inicia_sesion_sin_captcha(): void
    {
        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClavePrueba#2027'])
            ->assertOk()
            ->assertJsonPath('user.rol', Rol::PERSONAL_ADMINISTRATIVO);

        $this->assertAuthenticated();
    }

    public function test_el_usuario_no_distingue_mayusculas(): void
    {
        $this->postJson('/api/login', ['username' => 'MGarcia', 'password' => 'ClavePrueba#2027'])->assertOk();
    }

    /** BDD-ACC-001-02 */
    public function test_paciente_inicia_sesion_resolviendo_el_captcha(): void
    {
        $this->conCaptcha(7)
            ->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => '7'])
            ->assertOk()
            ->assertJsonPath('user.rol', Rol::PACIENTE);
    }

    public function test_el_captcha_genera_una_pregunta_en_texto(): void
    {
        $this->getJson('/api/captcha')
            ->assertOk()
            ->assertJson(fn ($json) => $json->where('pregunta', fn ($p) => str_starts_with($p, '¿Cuánto es')));
    }

    public function test_paciente_no_puede_entrar_por_el_acceso_interno(): void
    {
        $this->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027'])
            ->assertStatus(422)
            ->assertJsonPath('errors.username.0', 'Usuario o contraseña incorrectos.');
        $this->assertGuest();
    }

    /** BDD-ACC-001-03 */
    public function test_credenciales_incorrectas_dan_mensaje_generico(): void
    {
        foreach ([['mgarcia', 'Otra#0000'], ['noexiste', 'ClavePrueba#2027']] as [$usuario, $clave]) {
            $this->postJson('/api/login', ['username' => $usuario, 'password' => $clave])
                ->assertStatus(422)
                ->assertJsonPath('errors.username.0', 'Usuario o contraseña incorrectos.');
        }
        $this->assertGuest();
    }

    /** BDD-ACC-001-04 */
    public function test_usuario_desactivado_no_inicia_sesion(): void
    {
        DB::table('users')->where('username', 'mgarcia')->update(['estado' => false]);

        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClavePrueba#2027'])
            ->assertStatus(422);
        $this->assertGuest();
    }

    /** BDD-ACC-001-05 */
    public function test_campos_obligatorios(): void
    {
        $this->postJson('/api/login', ['username' => '', 'password' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['username', 'password']);
    }

    /** BDD-ACC-001-07 */
    public function test_captcha_incorrecto_impide_el_inicio_de_sesion(): void
    {
        $this->conCaptcha(7)
            ->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => '8'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['captcha']);
        $this->assertGuest();
    }

    /** BDD-ACC-001-08 */
    public function test_bloqueo_al_quinto_fallo_del_captcha(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->conCaptcha(7)
                ->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => '1'])
                ->assertStatus(422);
        }

        $this->conCaptcha(7)
            ->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => '1'])
            ->assertStatus(429);

        // Aun con el captcha correcto sigue bloqueado.
        $this->conCaptcha(7)
            ->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => '7'])
            ->assertStatus(429);
        $this->assertGuest();
    }

    /** BDD-ACC-001-09 */
    public function test_cierre_de_sesion(): void
    {
        $this->postJson('/api/login', ['username' => 'mgarcia', 'password' => 'ClavePrueba#2027'])->assertOk();
        $this->postJson('/api/logout')->assertNoContent();
        $this->assertGuest('web');
        $this->getJson('/api/me')->assertUnauthorized();
    }

    /** BDD-ACC-001-10 */
    public function test_la_contrasena_se_guarda_como_hash(): void
    {
        $guardada = DB::table('users')->where('username', 'mgarcia')->value('password');

        $this->assertNotSame('ClavePrueba#2027', $guardada);
        $this->assertTrue(password_verify('ClavePrueba#2027', $guardada));
    }
}
