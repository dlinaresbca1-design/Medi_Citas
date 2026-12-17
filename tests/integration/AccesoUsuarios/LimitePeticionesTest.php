<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Services\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Límite de peticiones de las rutas públicas (RNF-14, CA-001-05, CA-004-06).
 * Recorre el flujo real: cada intento pide antes su captcha, como el frontend.
 */
class LimitePeticionesTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private const AVISO_BLOQUEO = 'Demasiados intentos fallidos. Espere 15 minuto(s) antes de volver a intentar.';

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeTime();
        $this->sembrarRoles();
        $this->crearUsuario(Rol::PACIENTE, ['username' => 'jperez']);
    }

    private function intentar(string $contexto, bool $acierta): TestResponse
    {
        $this->getJson("/api/captcha?contexto={$contexto}")->assertOk();
        $correcta = session(Captcha::claveSesion($contexto))['respuesta'];
        $captcha = (string) ($acierta ? $correcta : $correcta + 1);

        return $contexto === 'login'
            ? $this->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => $captcha])
            : $this->postJson('/api/registro', [
                'nombres' => 'Ana', 'apellidos' => 'Rojas', 'documento_identidad' => '1234567', 'correo' => 'arojas@correo.bo',
                'telefono' => '71111111', 'username' => 'arojas', 'password' => 'ClavePrueba#2027', 'captcha' => $captcha,
            ]);
    }

    /** BDD-ACC-001-08 y BDD-PAC-004-05 */
    #[DataProvider('contextos')]
    public function test_el_bloqueo_del_captcha_informa_los_minutos_de_espera(string $contexto): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->intentar($contexto, false)->assertStatus(422);
        }

        $this->intentar($contexto, false)->assertStatus(429)->assertJsonPath('errors.captcha.0', self::AVISO_BLOQUEO);
        $this->intentar($contexto, true)->assertStatus(429)->assertJsonPath('errors.captcha.0', self::AVISO_BLOQUEO);
    }

    public static function contextos(): array
    {
        return ['login' => ['login'], 'registro' => ['registro']];
    }

    /** El bloqueo dura 15 minutos desde el quinto fallo, aunque el primero sea de hace 14. */
    #[DataProvider('contextos')]
    public function test_el_bloqueo_del_captcha_se_cuenta_desde_el_quinto_fallo(string $contexto): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->intentar($contexto, false)->assertStatus(422);
        }
        $this->travel(14)->minutes();
        $this->intentar($contexto, false)->assertStatus(429)->assertJsonPath('errors.captcha.0', self::AVISO_BLOQUEO);

        $this->travel(15 * 60 - 1)->seconds();
        $this->intentar($contexto, true)->assertStatus(429);

        $this->travel(1)->seconds();
        $this->assertContains($this->intentar($contexto, true)->status(), [200, 201]);
    }

    /** Tener una sesión abierta no da un contador aparte: todas las rutas cuentan por IP. */
    #[DataProvider('rutasLimitadas')]
    public function test_una_sesion_abierta_no_renueva_el_limite(string $metodo, string $ruta, int $limite): void
    {
        for ($i = 1; $i <= $limite; $i++) {
            $this->json($metodo, $ruta);
        }

        $this->actingAs($this->crearUsuario(Rol::CONTABILIDAD))->json($metodo, $ruta)->assertStatus(429);
    }

    /** Cada ruta cuenta sus propias peticiones: agotar una no bloquea las demás. */
    public function test_el_limite_de_una_ruta_no_consume_el_de_las_otras(): void
    {
        for ($i = 1; $i <= 120; $i++) {
            $this->getJson('/api/captcha')->assertOk();
        }
        $this->getJson('/api/captcha')->assertStatus(429);

        foreach (['/api/login', '/api/registro', '/api/password/solicitar', '/api/password/restablecer'] as $ruta) {
            $this->postJson($ruta)->assertStatus(422);
        }
    }

    #[DataProvider('rutasLimitadas')]
    public function test_al_superar_el_limite_avisa_en_espanol_cuanto_esperar(string $metodo, string $ruta, int $limite): void
    {
        for ($i = 1; $i <= $limite; $i++) {
            $this->assertNotSame(429, $this->json($metodo, $ruta)->status(), "Petición {$i}");
        }

        $this->json($metodo, $ruta)
            ->assertStatus(429)
            ->assertHeader('Retry-After', 60)
            ->assertExactJson(['message' => 'Demasiados intentos. Espere 1 minuto(s) antes de volver a intentar.']);
    }

    public static function rutasLimitadas(): array
    {
        return [
            'captcha' => ['GET', '/api/captcha', 120],
            'login' => ['POST', '/api/login', 120],
            'registro' => ['POST', '/api/registro', 10],
            'solicitar restablecimiento' => ['POST', '/api/password/solicitar', 5],
            'restablecer contraseña' => ['POST', '/api/password/restablecer', 10],
        ];
    }
}
