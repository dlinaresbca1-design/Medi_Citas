<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use App\Services\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HU-001, HU-003, HU-004, HU-005 y HU-024 — Valores que no son el texto esperado: 422, nunca 500. */
class EntradaInvalidaTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
    }

    private function registrar(array $cambios): TestResponse
    {
        return $this->withSession([Captcha::claveSesion('registro') => ['respuesta' => 9, 'expira' => now()->addMinutes(5)->getTimestamp()]])
            ->postJson('/api/registro', [
                'nombres' => 'Ana', 'apellidos' => 'Rojas', 'documento_identidad' => '1234567', 'correo' => 'arojas@correo.bo',
                'username' => 'arojas', 'password' => 'ClavePrueba#2027', 'captcha' => '9', ...$cambios,
            ]);
    }

    public function test_una_lista_en_un_campo_unico_se_rechaza(): void
    {
        foreach (['documento_identidad', 'correo', 'username'] as $campo) {
            $this->registrar([$campo => ['x']])->assertStatus(422)->assertJsonValidationErrors([$campo]);
        }

        $this->actingAs($this->crearUsuario(Rol::ADMINISTRADOR));
        foreach (['/api/centros' => 'nombre', '/api/especialidades' => 'nombre', '/api/usuarios' => 'email'] as $ruta => $campo) {
            $this->postJson($ruta, [$campo => ['x']])->assertStatus(422)->assertJsonValidationErrors([$campo]);
        }
    }

    /** La política común protege todas las vías que fijan una contraseña. */
    #[DataProvider('contrasenas')]
    public function test_ninguna_via_acepta_un_hash_como_contrasena(string $password): void
    {
        $this->registrar(['password' => $password])->assertStatus(422)->assertJsonValidationErrors(['password']);

        $conta = $this->crearUsuario(Rol::CONTABILIDAD, ['email' => 'conta@medicita.bo']);
        $this->postJson('/api/password/restablecer', [
            'token' => Password::broker()->createToken($conta), 'email' => $conta->email,
            'password' => $password, 'password_confirmation' => $password,
        ])->assertStatus(422)->assertJsonValidationErrors(['password']);

        $this->actingAs($this->crearUsuario(Rol::ADMINISTRADOR));
        $datos = ['nombres' => 'Eva', 'apellidos' => 'Paz', 'email' => 'epaz@medicita.bo', 'username' => 'epaz', 'rol_id' => $conta->rol_id, 'password' => $password];
        $this->postJson('/api/usuarios', $datos)->assertStatus(422)->assertJsonValidationErrors(['password']);
        $this->putJson("/api/usuarios/{$conta->id}", $datos)->assertStatus(422)->assertJsonValidationErrors(['password']);

        $this->actingAs($this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO));
        $ficha = Paciente::create(['documento_identidad' => '7654321', 'nombres' => 'Pedro', 'apellidos' => 'Luna']);
        $this->postJson("/api/pacientes/{$ficha->id}/cuenta", ['correo' => 'pluna@correo.bo', 'username' => 'pluna', 'password' => $password])
            ->assertStatus(422)->assertJsonValidationErrors(['password']);

        $this->assertTrue(password_verify('ClavePrueba#2027', User::find($conta->id)->password));
    }

    public static function contrasenas(): iterable
    {
        yield 'bcrypt' => [password_hash('corta', PASSWORD_BCRYPT, ['cost' => 4])];
        foreach (['argon2i', 'argon2id'] as $algoritmo) {
            if (in_array($algoritmo, password_algos(), true)) {
                yield $algoritmo => [password_hash('corta', $algoritmo)];
            }
        }
        yield 'byte nulo' => ["ClavePrueba#2027\0x"];
    }

    public function test_una_contrasena_que_solo_empieza_como_un_hash_es_valida(): void
    {
        $this->registrar(['password' => '$2y$Clave2027'])->assertCreated();
    }
}
