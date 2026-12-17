<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Services\Captcha;
use App\Services\DispositivoConocido;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Sleep;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HU-001 — Límite de contraseñas fallidas por cuenta (ASVS 4.0.3, 2.2.1) e IP compartida. */
class FuerzaBrutaTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeSecond();
        $this->sembrarRoles();
        $this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO, ['username' => 'mgarcia']);
    }

    private function entrar(string $clave, string $ip = '10.0.0.1', string $username = 'mgarcia'): TestResponse
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/login', ['username' => $username, 'password' => $clave]);
    }

    /**
     * Ataca durante dos horas sin perder un segundo: espera justo lo que pide Retry-After.
     *
     * @return list<int> momentos en que el sistema llegó a comprobar una contraseña
     */
    private function atacar(callable $ip): array
    {
        $inicio = now()->getTimestamp();
        $comprobadas = [];

        for ($n = 0; now()->getTimestamp() < $inicio + 7200; $n++) {
            $this->assertLessThan(1000, $n, 'El límite no actuó: el ataque nunca tuvo que esperar.');
            $r = $this->entrar('Mala#0000', $ip($n), $n % 2 ? 'mgarcia' : ' MGarcia ');
            if ($r->status() === 429) {
                $this->travel((int) $r->headers->get('Retry-After'))->seconds();
            } else {
                $r->assertStatus(422);
                $comprobadas[] = now()->getTimestamp();
            }
        }

        return $comprobadas;
    }

    private function maximoPorHora(array $momentos): int
    {
        return max(array_map(
            fn (int $desde) => count(array_filter($momentos, fn (int $m) => $m >= $desde && $m < $desde + 3600)),
            $momentos
        ));
    }

    public function test_no_pasan_100_fallos_por_hora_aunque_cambie_la_ip(): void
    {
        $maximo = $this->maximoPorHora($this->atacar(fn (int $n) => "10.1.{$n}.1"));

        $this->assertLessThanOrEqual(100, $maximo);
        $this->assertGreaterThan(70, $maximo); // el ataque sí llegó al límite de la cuenta
    }

    public function test_una_sesion_abierta_no_evita_el_limite_de_la_cuenta(): void
    {
        $this->actingAs($this->crearUsuario(Rol::CONTABILIDAD));
        $this->assertLessThanOrEqual(100, $this->maximoPorHora($this->atacar(fn (int $n) => "10.1.{$n}.1")));

        // Tampoco cambiar de sesión, ni iniciar la propia entre un intento y otro.
        $this->crearUsuario(Rol::CONTABILIDAD, ['username' => 'atacante']);
        $this->travel(2)->hours();
        for ($i = 1; $i <= 5; $i++) {
            $this->entrar('ClavePrueba#2027', '10.0.0.1', 'atacante')->assertOk();
            $this->entrar('Mala#0000')->assertStatus(422);
        }
        $this->entrar('Mala#0000')->assertStatus(429);
    }

    public function test_desde_una_sola_ip_no_se_hace_esperar_al_titular_en_otra(): void
    {
        $maximo = $this->maximoPorHora($this->atacar(fn () => '10.0.0.1'));
        $this->assertLessThan(70, $maximo);

        $this->entrar('ClavePrueba#2027', '10.0.0.2')->assertOk();
    }

    public function test_la_espera_es_progresiva_y_nunca_un_bloqueo(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->entrar('Mala#0000')->assertStatus(422);
        }

        foreach ([5, 10, 20, 40, 60, 60] as $espera) {
            $this->entrar('Mala#0000')->assertStatus(422);
            $this->entrar('ClavePrueba#2027')->assertStatus(429)->assertHeader('Retry-After', $espera)
                ->assertExactJson(['message' => 'Demasiados intentos. Espere 1 minuto(s) antes de volver a intentar.']);
            $this->travel($espera)->seconds();
        }

        $this->entrar('ClavePrueba#2027')->assertOk();
    }

    public function test_con_un_ataque_distribuido_el_titular_espera_como_mucho_tres_minutos(): void
    {
        for ($i = 1; $i <= 70; $i++) {
            $this->entrar('Mala#0000', "10.1.{$i}.1")->assertStatus(422);
        }

        $this->entrar('ClavePrueba#2027')->assertStatus(429)->assertHeader('Retry-After', 180);
        $this->travel(180)->seconds();
        $this->entrar('ClavePrueba#2027')->assertOk();
    }

    private function cookieDe(string $username): string
    {
        $cookie = $this->entrar('ClavePrueba#2027', '10.9.9.9', $username)->assertOk()->getCookie(DispositivoConocido::COOKIE);
        $this->assertTrue($cookie->isHttpOnly());

        return $cookie->getValue();
    }

    private function entrarConCookie(string $valor, string $clave, string $username = 'mgarcia'): TestResponse
    {
        $respuesta = $this->withCredentials()->withCookie(DispositivoConocido::COOKIE, $valor)->entrar($clave, '10.0.0.1', $username);
        $this->defaultCookies = []; // el atacante no tiene esta cookie

        return $respuesta;
    }

    /**
     * Durante dos horas, un atacante con muchas IP (también la del titular) falla
     * en el instante en que vence cada espera.
     */
    public function test_con_un_ataque_sostenido_el_titular_entra_desde_su_dispositivo(): void
    {
        $cookie = $this->cookieDe('mgarcia');
        $fin = now()->addHours(2);
        $fallos = $errores = [];
        $rechazosSinCookie = 0;

        for ($n = 0; now()->lt($fin); $n++) {
            $this->assertLessThan(1000, $n, 'El límite no actuó.');
            $r = $this->entrar('Mala#0000', $n % 5 ? "10.1.{$n}.1" : '10.0.0.1');
            if ($r->status() === 422) {
                $fallos[] = now()->getTimestamp();

                continue;
            }

            // Cuenta en espera: sin la cookie el titular no entra; con ella, sí.
            $rechazosSinCookie += $this->entrar('ClavePrueba#2027')->status() === 429 ? 1 : 0;
            $this->entrarConCookie($cookie, 'ClavePrueba#2027')->assertOk();
            if (count(array_filter($errores, fn (int $m) => $m > now()->getTimestamp() - 3600)) < 9) {
                $this->entrarConCookie($cookie, 'Mala#0000')->assertStatus(422); // el titular también se equivoca
                $fallos[] = $errores[] = now()->getTimestamp();
            }
            $this->travel((int) $r->headers->get('Retry-After'))->seconds();
        }

        $this->assertGreaterThan(20, $rechazosSinCookie);
        $this->assertGreaterThan(80, $this->maximoPorHora($fallos));
        $this->assertLessThanOrEqual(100, $this->maximoPorHora($fallos));
    }

    /** Robar o compartir la cookie tampoco permite pasar de 100 por hora. */
    public function test_el_cupo_del_dispositivo_conocido_es_limitado_y_el_total_no_pasa_de_100(): void
    {
        $cookie = $this->cookieDe('mgarcia');
        for ($i = 1; $i <= 70; $i++) {
            $this->entrar('Mala#0000', "10.1.{$i}.1")->assertStatus(422);
        }
        for ($i = 1; $i <= 10; $i++) {
            $this->entrarConCookie($cookie, 'Mala#0000')->assertStatus(422);
        }
        $this->entrarConCookie($cookie, 'ClavePrueba#2027')->assertStatus(429);

        $total = 80;
        for ($segundos = 0; $segundos < 3600 - 180; $segundos += 180) {
            $this->travel(180)->seconds();
            $this->entrarConCookie($cookie, 'Mala#0000')->assertStatus(422);
            $total++;
            $this->entrarConCookie($cookie, 'Mala#0000')->assertStatus(429);
        }
        $this->assertSame(99, $total);
    }

    public function test_la_cookie_solo_vale_para_su_cuenta_y_mientras_no_venza(): void
    {
        $this->crearUsuario(Rol::CONTABILIDAD, ['username' => 'atacante']);
        $ajena = $this->cookieDe('atacante');
        $propia = $this->cookieDe('mgarcia');
        $ataque = function () {
            for ($i = 1; $i <= 5; $i++) {
                $this->entrar('Mala#0000')->assertStatus(422);
            }
        };

        $ataque();
        $this->entrarConCookie($ajena, 'ClavePrueba#2027')->assertStatus(429);
        foreach (['', 'no es json', '"texto"', '[1]'] as $invalida) {
            $this->entrarConCookie($invalida, 'ClavePrueba#2027')->assertStatus(429);
        }
        $this->withCredentials()->withUnencryptedCookie(DispositivoConocido::COOKIE, $propia); // sin cifrar = fabricada
        $this->entrar('ClavePrueba#2027')->assertStatus(429);
        $this->unencryptedCookies = [];
        $this->entrarConCookie($propia, 'ClavePrueba#2027')->assertOk();

        $this->travel(91)->days();
        $ataque();
        $this->entrarConCookie($propia, 'ClavePrueba#2027')->assertStatus(429);
    }

    /** En un centro médico varias personas usan la misma computadora. */
    public function test_el_dispositivo_recuerda_varias_cuentas_sin_mostrarlas(): void
    {
        $this->crearUsuario(Rol::CONTABILIDAD, ['username' => 'lrojas']);
        $valor = $this->entrarConCookie($this->cookieDe('mgarcia'), 'ClavePrueba#2027', 'lrojas')
            ->assertOk()->getCookie(DispositivoConocido::COOKIE)->getValue();

        foreach (['mgarcia', 'lrojas'] as $username) {
            $this->assertStringNotContainsString($username, $valor);
            for ($i = 1; $i <= 5; $i++) {
                $this->entrar('Mala#0000', '10.0.0.1', $username)->assertStatus(422);
            }
            $this->entrarConCookie($valor, 'ClavePrueba#2027', $username)->assertOk();
        }
    }

    public function test_un_acceso_fallido_no_entrega_la_cookie(): void
    {
        $this->entrar('Mala#0000')->assertStatus(422)->assertCookieMissing(DispositivoConocido::COOKIE);
    }

    /** El fallo queda anotado antes de calcular el hash, aunque el proceso se interrumpa. */
    public function test_el_intento_se_anota_antes_de_comprobar_la_contrasena(): void
    {
        Hash::shouldReceive('check')->times(5)->andThrow(new \RuntimeException('proceso interrumpido'));
        for ($i = 1; $i <= 5; $i++) {
            $this->entrar('Mala#0000')->assertStatus(500);
        }

        $this->entrar('Mala#0000')->assertStatus(429);
    }

    /** La respuesta a un nombre con formato inválido no depende de que la cuenta exista. */
    public function test_un_nombre_con_formato_invalido_se_rechaza_igual_exista_o_no(): void
    {
        $esperada = $this->entrar('Mala#0000', '10.0.0.1', 'noexiste')->assertStatus(422)->json();
        Hash::shouldReceive('check')->never();

        foreach (["mgarcia\0a1", "noexiste\0a1", 'mgarcia;x', 'mgarcía', "mgarcia\nx"] as $username) {
            $respuesta = $this->entrar('ClavePrueba#2027', '10.0.0.1', $username)->assertStatus(422);
            $this->assertSame($esperada, $respuesta->json());
        }
    }

    public function test_acertar_no_borra_los_fallos_de_la_cuenta(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->entrar('Mala#0000')->assertStatus(422);
        }
        $this->entrar('ClavePrueba#2027')->assertOk();
        $this->entrar('Mala#0000')->assertStatus(422);
        $this->entrar('Mala#0000')->assertStatus(429);
    }

    public function test_usuario_inexistente_y_existente_se_comportan_igual(): void
    {
        $recorrido = function (string $username): array {
            $respuestas = [];
            for ($i = 1; $i <= 7; $i++) {
                $r = $this->entrar('Mala#0000', '10.0.0.1', $username);
                $respuestas[] = [$r->status(), $r->json(), $r->headers->get('Retry-After')];
            }

            return $respuestas;
        };

        $existente = $recorrido('mgarcia');
        $this->assertSame($existente, $recorrido('noexiste'));
        $this->assertSame(429, $existente[6][0]);
    }

    /** Si no se calculara el hash, el usuario inexistente respondería antes. */
    public function test_usuario_inexistente_tambien_calcula_un_hash_del_mismo_costo(): void
    {
        $hashes = [];
        Hash::shouldReceive('check')->twice()->andReturnUsing(function ($clave, $hash) use (&$hashes) {
            $hashes[] = password_get_info($hash);

            return password_verify($clave, $hash);
        });

        $this->entrar('Mala#0000')->assertStatus(422);
        $this->entrar('Mala#0000', '10.0.0.1', 'noexiste')->assertStatus(422);

        $this->assertSame('bcrypt', $hashes[0]['algoName']);
        $this->assertSame($hashes[0], $hashes[1]);
    }

    /** Con otra petición comprobando la misma cuenta, no se prueba la contraseña en paralelo. */
    public function test_los_intentos_simultaneos_no_se_cuelan(): void
    {
        $clave = 'contrasenas-fallidas:'.hash('sha256', 'mgarcia').':candado';
        $this->assertTrue(Cache::lock($clave, 3600)->get());
        Sleep::fake(syncWithCarbon: true); // el reloj avanza sin esperar de verdad
        Hash::shouldReceive('check')->never();

        $this->entrar('ClavePrueba#2027')->assertStatus(429)->assertHeader('Retry-After', 1);
    }

    #[DataProvider('accesos')]
    public function test_60_inicios_correctos_por_minuto_desde_una_misma_ip(string $rol, string $tipo): void
    {
        for ($i = 1; $i <= 60; $i++) {
            $this->crearUsuario($rol, ['username' => "persona{$i}"]);
            $datos = ['username' => "persona{$i}", 'password' => 'ClavePrueba#2027', 'tipo' => $tipo];
            if ($tipo === 'paciente') {
                $this->getJson('/api/captcha')->assertOk();
                $datos['captcha'] = (string) session(Captcha::CLAVE_SESION)['respuesta'];
            }

            $this->postJson('/api/login', $datos)->assertOk();
        }
    }

    public static function accesos(): array
    {
        return ['personal' => [Rol::PERSONAL_ADMINISTRATIVO, 'interno'], 'pacientes' => [Rol::PACIENTE, 'paciente']];
    }
}
