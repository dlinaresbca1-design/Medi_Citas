<?php

namespace Tests\Feature\Pacientes;

use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use App\Services\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\AccesoUsuarios\CreaUsuarios;
use Tests\TestCase;

/** HU-004 — Autorregistro y actualización de datos (autorregistro_paciente.feature). */
class AutorregistroPacienteTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
    }

    private function conCaptcha(int $respuesta = 9): static
    {
        return $this->withSession([Captcha::claveSesion('registro') => [
            'respuesta' => $respuesta,
            'expira' => now()->addMinutes(5)->getTimestamp(),
        ]]);
    }

    private function datos(array $cambios = []): array
    {
        return [
            'nombres' => 'Ana',
            'apellidos' => 'Rojas',
            'documento_identidad' => '1234567',
            'correo' => 'arojas@correo.bo',
            'telefono' => '71111111',
            'username' => 'arojas',
            'password' => 'ClavePrueba#2027',
            'captcha' => '9',
            ...$cambios,
        ];
    }

    private function registrarAna(): User
    {
        $this->conCaptcha()->postJson('/api/registro', $this->datos())->assertCreated();

        return User::porUsername('arojas')->firstOrFail();
    }

    /** BDD-PAC-004-01 */
    public function test_registro_exitoso(): void
    {
        $user = $this->registrarAna();

        $this->assertTrue($user->tieneRol(Rol::PACIENTE));
        $this->assertDatabaseHas('pacientes', ['documento_identidad' => '1234567', 'user_id' => $user->id]);

        $this->withSession([Captcha::CLAVE_SESION => ['respuesta' => 4, 'expira' => now()->addMinutes(5)->getTimestamp()]])
            ->postJson('/api/login', ['username' => 'arojas', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => '4'])
            ->assertOk()->assertJsonPath('user.rol', Rol::PACIENTE);

        $this->getJson('/api/usuarios')->assertForbidden();
        $this->getJson('/api/pacientes')->assertForbidden();
    }

    /** BDD-PAC-004-02 */
    public function test_campos_obligatorios(): void
    {
        foreach (['nombres', 'apellidos', 'documento_identidad', 'correo', 'username', 'password'] as $campo) {
            $this->conCaptcha()->postJson('/api/registro', $this->datos([$campo => '']))
                ->assertStatus(422)->assertJsonValidationErrors([$campo]);
        }
        $this->assertDatabaseCount('pacientes', 0);
    }

    /** BDD-PAC-004-03 */
    public function test_documento_o_usuario_repetidos(): void
    {
        Paciente::create(['documento_identidad' => '1234567', 'nombres' => 'Otra', 'apellidos' => 'Persona']);
        $this->conCaptcha()->postJson('/api/registro', $this->datos())
            ->assertStatus(422)->assertJsonValidationErrors(['documento_identidad']);

        $this->crearUsuario(Rol::PACIENTE, ['username' => 'jperez']);
        $this->conCaptcha()->postJson('/api/registro', $this->datos(['documento_identidad' => '9876543', 'username' => 'JPerez']))
            ->assertStatus(422)->assertJsonValidationErrors(['username']);

        $this->assertNull(User::porUsername('arojas')->first());
    }

    /** BDD-PAC-004-04 */
    public function test_captcha_incorrecto(): void
    {
        $this->conCaptcha(9)->postJson('/api/registro', $this->datos(['captcha' => '3']))
            ->assertStatus(422)->assertJsonValidationErrors(['captcha']);
        $this->assertDatabaseCount('pacientes', 0);
    }

    /** BDD-PAC-004-05 */
    public function test_bloqueo_tras_5_fallos(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->conCaptcha(9)->postJson('/api/registro', $this->datos(['captcha' => '0']))->assertStatus(422);
        }
        $this->conCaptcha(9)->postJson('/api/registro', $this->datos(['captcha' => '0']))->assertStatus(429);
        $this->conCaptcha(9)->postJson('/api/registro', $this->datos())->assertStatus(429);
        $this->assertDatabaseCount('pacientes', 0);
    }

    /** Sin captcha correcto, la respuesta es igual para un paciente registrado que para un desconocido. */
    public function test_sin_captcha_correcto_no_se_consulta_si_los_datos_existen(): void
    {
        $this->registrarAna();
        $desconocido = ['documento_identidad' => '5555555', 'correo' => 'nadie@correo.bo', 'username' => 'nadie'];
        $consultas = [];
        DB::listen(function ($consulta) use (&$consultas) {
            $consultas[] = $consulta->sql;
        });

        foreach (['', '3', '3', '3', '3', '3', '9'] as $i => $captcha) { // vacío, 5 fallos y bloqueado
            $existente = $this->conCaptcha()->postJson('/api/registro', $this->datos(['captcha' => $captcha]));
            $existente->assertStatus($i < 5 ? 422 : 429)->assertJsonValidationErrors(['captcha']);
            $this->assertSame(['captcha'], array_keys($existente->json('errors')));
        }
        $this->conCaptcha()->postJson('/api/registro', $this->datos($desconocido))->assertStatus(429)
            ->assertExactJson($existente->json());

        $this->assertSame([], $consultas);
    }

    public function test_con_captcha_correcto_se_conservan_los_mensajes(): void
    {
        $this->registrarAna();

        $this->conCaptcha()->postJson('/api/registro', $this->datos(['nombres' => '']))
            ->assertStatus(422)
            ->assertJsonPath('errors.nombres.0', 'El campo nombres es obligatorio.')
            ->assertJsonPath('errors.documento_identidad.0', 'Este documento ya está registrado. Si se registró en ventanilla, pida al personal administrativo que le cree su cuenta.')
            ->assertJsonPath('errors.correo.0', 'El correo ya está registrado.')
            ->assertJsonPath('errors.username.0', 'El nombre de usuario ya está registrado.');

        // Esa pregunta ya se usó: no sirve para preguntar por otro documento.
        $this->postJson('/api/registro', $this->datos())
            ->assertStatus(422)->assertJsonMissingValidationErrors(['documento_identidad']);
    }

    public function test_los_campos_vacios_se_informan_aunque_falte_o_falle_el_captcha(): void
    {
        foreach (['', '3'] as $captcha) {
            $this->conCaptcha()->postJson('/api/registro', $this->datos(['nombres' => '', 'documento_identidad' => '', 'captcha' => $captcha]))
                ->assertStatus(422)->assertJsonValidationErrors(['nombres', 'documento_identidad', 'captcha']);
        }
    }

    /** BDD-PAC-004-06 */
    public function test_actualizar_datos_propios(): void
    {
        $user = $this->registrarAna();

        $this->actingAs($user)->putJson('/api/mis-datos', [
            'nombres' => 'Ana', 'apellidos' => 'Rojas', 'correo' => 'arojas@correo.bo', 'telefono' => '72222222',
        ])->assertOk()->assertJsonPath('data.telefono', '72222222');

        $this->actingAs($user)->getJson('/api/mis-datos')->assertOk()->assertJsonPath('data.telefono', '72222222');
        $this->assertSame('72222222', $user->fresh()->telefono); // cuenta sincronizada
    }

    /** BDD-PAC-004-07 */
    public function test_actualizacion_con_datos_invalidos(): void
    {
        $user = $this->registrarAna();
        $base = ['nombres' => 'Ana', 'apellidos' => 'Rojas', 'correo' => 'arojas@correo.bo', 'telefono' => '71111111'];

        $this->actingAs($user)->putJson('/api/mis-datos', [...$base, 'nombres' => ''])
            ->assertStatus(422)->assertJsonValidationErrors(['nombres']);
        $this->actingAs($user)->putJson('/api/mis-datos', [...$base, 'correo' => 'arojas-arroba-correo'])
            ->assertStatus(422)->assertJsonValidationErrors(['correo']);
        $this->actingAs($user)->putJson('/api/mis-datos', [...$base, 'documento_identidad' => '0000000'])
            ->assertStatus(422)->assertJsonValidationErrors(['documento_identidad']);

        $this->assertDatabaseHas('pacientes', ['user_id' => $user->id, 'nombres' => 'Ana', 'correo' => 'arojas@correo.bo', 'documento_identidad' => '1234567']);
    }

    /** BDD-PAC-004-08 */
    public function test_no_puede_ver_ni_editar_otro_paciente(): void
    {
        $user = $this->registrarAna();
        $pedro = Paciente::create(['documento_identidad' => '7654321', 'nombres' => 'Pedro', 'apellidos' => 'Luna']);

        $this->actingAs($user)->getJson("/api/pacientes/{$pedro->id}")->assertForbidden();
        $this->actingAs($user)->putJson("/api/pacientes/{$pedro->id}", ['nombres' => 'X'])->assertForbidden();
        $this->actingAs($user)->getJson('/api/mis-datos')->assertJsonPath('data.nombres', 'Ana');
    }
}
