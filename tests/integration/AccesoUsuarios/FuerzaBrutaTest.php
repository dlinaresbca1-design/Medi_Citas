<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Services\Captcha;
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
            $this->entrar('Clave#2027', '10.0.0.1', 'atacante')->assertOk();
            $this->entrar('Mala#0000')->assertStatus(422);
        }
        $this->entrar('Mala#0000')->assertStatus(429);
    }

    public function test_desde_una_sola_ip_no_se_hace_esperar_al_titular_en_otra(): void
    {
        $maximo = $this->maximoPorHora($this->atacar(fn () => '10.0.0.1'));
        $this->assertLessThan(70, $maximo);

        $this->entrar('Clave#2027', '10.0.0.2')->assertOk();
    }

    public function test_la_espera_es_progresiva_y_nunca_un_bloqueo(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->entrar('Mala#0000')->assertStatus(422);
        }

        foreach ([5, 10, 20, 40, 60, 60] as $espera) {
            $this->entrar('Mala#0000')->assertStatus(422);
            $this->entrar('Clave#2027')->assertStatus(429)->assertHeader('Retry-After', $espera)
                ->assertExactJson(['message' => 'Demasiados intentos. Espere 1 minuto(s) antes de volver a intentar.']);
            $this->travel($espera)->seconds();
        }

        $this->entrar('Clave#2027')->assertOk();
    }

    public function test_con_un_ataque_distribuido_el_titular_espera_como_mucho_dos_minutos(): void
    {
        for ($i = 1; $i <= 70; $i++) {
            $this->entrar('Mala#0000', "10.1.{$i}.1")->assertStatus(422);
        }

        $this->entrar('Clave#2027')->assertStatus(429)->assertHeader('Retry-After', 120);
        $this->travel(120)->seconds();
        $this->entrar('Clave#2027')->assertOk();
    }

    public function test_acertar_no_borra_los_fallos_de_la_cuenta(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            $this->entrar('Mala#0000')->assertStatus(422);
        }
        $this->entrar('Clave#2027')->assertOk();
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

        $this->entrar('Clave#2027')->assertStatus(429)->assertHeader('Retry-After', 1);
    }

    #[DataProvider('accesos')]
    public function test_60_inicios_correctos_por_minuto_desde_una_misma_ip(string $rol, string $tipo): void
    {
        for ($i = 1; $i <= 60; $i++) {
            $this->crearUsuario($rol, ['username' => "persona{$i}"]);
            $datos = ['username' => "persona{$i}", 'password' => 'Clave#2027', 'tipo' => $tipo];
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
