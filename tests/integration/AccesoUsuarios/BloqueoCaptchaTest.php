<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Providers\AppServiceProvider;
use App\Services\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Casos límite del bloqueo por captcha y del cupo por ruta
 * (RNF-14, CA-001-05, CA-004-06). Complementa LimitePeticionesTest.
 */
class BloqueoCaptchaTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private const RUTAS = [
        '/api/captcha' => ['GET', AppServiceProvider::PETICIONES_POR_MINUTO['captcha']],
        '/api/login' => ['POST', AppServiceProvider::PETICIONES_POR_MINUTO['login']],
        '/api/registro' => ['POST', 10],
        '/api/password/solicitar' => ['POST', 5],
        '/api/password/restablecer' => ['POST', 10],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeTime();
        $this->sembrarRoles();
        $this->crearUsuario(Rol::PACIENTE, ['username' => 'jperez']);
    }

    private function intentar(string $contexto, bool $acierta, string $sufijo = ''): TestResponse
    {
        $this->getJson("/api/captcha?contexto={$contexto}")->assertOk();
        $correcta = session(Captcha::claveSesion($contexto))['respuesta'];
        $captcha = (string) ($acierta ? $correcta : $correcta + 1);

        return $contexto === 'login'
            ? $this->postJson('/api/login', ['username' => 'jperez', 'password' => 'ClavePrueba#2027', 'tipo' => 'paciente', 'captcha' => $captcha])
            : $this->postJson('/api/registro', [
                'nombres' => 'Ana', 'apellidos' => 'Rojas', 'documento_identidad' => '1234567'.$sufijo, 'correo' => "arojas{$sufijo}@correo.bo",
                'telefono' => '71111111', 'username' => 'arojas'.$sufijo, 'password' => 'ClavePrueba#2027', 'captcha' => $captcha,
            ]);
    }

    private function fallar(string $contexto, int $veces): void
    {
        for ($i = 1; $i <= $veces; $i++) {
            $this->intentar($contexto, false)->assertStatus($i < Captcha::MAX_FALLOS ? 422 : 429);
        }
    }

    public static function contextos(): array
    {
        return ['login' => ['login', 200], 'registro' => ['registro', 201]];
    }

    /** El aviso dice los minutos que faltan, no siempre 15, y el bloqueo termina. */
    #[DataProvider('contextos')]
    public function test_los_minutos_informados_bajan_y_el_bloqueo_termina(string $contexto, int $exito): void
    {
        $this->fallar($contexto, 5);

        $this->travel(10)->minutes();
        $this->intentar($contexto, true)->assertStatus(429)
            ->assertJsonPath('errors.captcha.0', 'Demasiados intentos fallidos. Espere 5 minuto(s) antes de volver a intentar.');

        $this->travel(5)->minutes();
        $this->travel(1)->seconds();
        $this->intentar($contexto, true)->assertStatus($exito);
    }

    /** Solo cuentan los fallos consecutivos: un acierto reinicia la cuenta. */
    #[DataProvider('contextos')]
    public function test_un_acierto_reinicia_la_cuenta_de_fallos(string $contexto, int $exito): void
    {
        $this->fallar($contexto, 4);
        $this->intentar($contexto, true)->assertStatus($exito);

        $this->travel(61)->seconds(); // deja libre el límite de peticiones por minuto
        for ($i = 1; $i <= 4; $i++) {
            $this->intentar($contexto, false, '8')->assertStatus(422);
        }
        $this->intentar($contexto, false, '8')->assertStatus(429);
    }

    /** El bloqueo de un formulario no alcanza al otro. */
    public function test_el_bloqueo_de_un_contexto_no_afecta_al_otro(): void
    {
        $this->fallar('login', 5);
        $this->intentar('registro', true)->assertCreated();

        $this->travel(61)->seconds(); // deja libre el límite de peticiones por minuto
        $this->intentar('login', true)->assertStatus(429);
    }

    /** Agotar el cupo de cualquier ruta pública deja intacto el de todas las demás. */
    #[DataProvider('rutas')]
    public function test_agotar_una_ruta_deja_completo_el_cupo_de_las_demas(string $agotada): void
    {
        $this->consumir($agotada);
        $this->json(self::RUTAS[$agotada][0], $agotada)->assertStatus(429);

        foreach (array_keys(self::RUTAS) as $otra) {
            if ($otra !== $agotada) {
                $this->consumir($otra);
            }
        }
    }

    public static function rutas(): array
    {
        return array_map(fn (string $ruta) => [$ruta], array_combine(array_keys(self::RUTAS), array_keys(self::RUTAS)));
    }

    private function consumir(string $ruta): void
    {
        [$metodo, $limite] = self::RUTAS[$ruta];
        for ($i = 1; $i <= $limite; $i++) {
            $this->assertNotSame(429, $this->json($metodo, $ruta)->status(), "{$ruta}, petición {$i}");
        }
    }
}
