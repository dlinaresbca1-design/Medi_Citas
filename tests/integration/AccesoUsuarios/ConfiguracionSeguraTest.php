<?php

namespace Tests\Feature\AccesoUsuarios;

use Illuminate\Http\Request;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HU-001 / RNF-04 — Variables SESSION_SECURE_COOKIE y TRUSTED_PROXIES. */
class ConfiguracionSeguraTest extends TestCase
{
    /** Arranca de nuevo la aplicación con esas variables de entorno (null = sin definir). */
    private function arrancarCon(array $variables): void
    {
        $previo = $_SERVER;
        foreach ($variables as $nombre => $valor) {
            $_SERVER[$nombre] = $valor;
            if ($valor === null) {
                unset($_SERVER[$nombre]);
            }
        }

        // Olvida lo leído del archivo .env: si no, sus valores pisan a los de la prueba.
        Env::enablePutenv();

        try {
            $this->refreshApplication();
        } finally {
            $_SERVER = $previo;
            Env::enablePutenv();
        }
    }

    #[DataProvider('entornos')]
    public function test_la_cookie_de_sesion_es_segura_en_produccion(string $entorno, ?string $valor, bool $segura): void
    {
        $this->arrancarCon(['APP_ENV' => $entorno, 'SESSION_SECURE_COOKIE' => $valor]);

        $respuesta = $this->get('/api/csrf-cookie')->assertNoContent();
        foreach ([config('session.cookie'), 'XSRF-TOKEN'] as $cookie) {
            $this->assertSame($segura, $respuesta->getCookie($cookie, false)->isSecure(), $cookie);
        }
    }

    public static function entornos(): array
    {
        return [
            'producción, por defecto' => ['production', null, true],
            'producción, vacía' => ['production', '', true],
            'producción, "null"' => ['production', 'null', true],
            'producción, desactivada a propósito' => ['production', 'false', false],
            'local, por defecto' => ['local', null, false],
            'local, vacía' => ['local', '', false],
            'local, activada' => ['local', 'true', true],
        ];
    }

    private function ipVista(string $remota, array $cabeceras): string
    {
        Route::get('/ip-de-prueba', fn (Request $request) => $request->ip().' '.$request->getHost());

        return $this->withServerVariables(['REMOTE_ADDR' => $remota])->get('http://medicita.test/ip-de-prueba', $cabeceras)->getContent();
    }

    /** Sin proxy configurado nadie elige su IP, ni con un Host de los que Laravel trata aparte. */
    #[DataProvider('hosts')]
    public function test_sin_proxy_se_ignora_x_forwarded_for(?string $variable, string $host): void
    {
        $this->arrancarCon(['TRUSTED_PROXIES' => $variable]);
        Route::get('/ip-de-prueba', fn (Request $request) => $request->ip());

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->get("http://{$host}/ip-de-prueba", ['X-Forwarded-For' => '1.2.3.4'])
            ->assertOk()->assertSeeText('203.0.113.9');
    }

    public static function hosts(): array
    {
        return [
            'sin definir' => [null, 'medicita.test'],
            'sin definir, Host de Forge' => [null, 'x.on-forge.com'],
            'sin definir, Host de Vapor' => [null, 'x.on-vapor.com'],
            'vacía, Host de Forge' => ['', 'x.on-forge.com'],
            'con proxy, Host de Forge' => ['10.0.0.5', 'x.on-forge.com'],
        ];
    }

    public function test_detras_del_proxy_cada_cliente_conserva_su_ip_y_su_limite(): void
    {
        $this->arrancarCon(['TRUSTED_PROXIES' => ' 10.0.0.5 , 172.18.0.0/16,']);

        // El cliente antepone una IP falsa; vale la que agrega el proxy. El Host del proxy no se acepta.
        $cabeceras = ['X-Forwarded-For' => '1.2.3.4, 198.51.100.1', 'X-Forwarded-Host' => 'falso.example'];
        $this->assertSame('198.51.100.1 medicita.test', $this->ipVista('10.0.0.5', $cabeceras));
        $this->assertSame('198.51.100.1 medicita.test', $this->ipVista('172.18.3.4', $cabeceras));
        $this->assertSame('203.0.113.9 medicita.test', $this->ipVista('203.0.113.9', $cabeceras));

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5']);
        $estado = fn (string $cliente) => $this->postJson('/api/password/solicitar', [], ['X-Forwarded-For' => $cliente])->status();
        for ($i = 1; $i <= 5; $i++) {
            $this->assertSame(422, $estado('198.51.100.1'));
        }
        $this->assertSame(429, $estado('198.51.100.1'));
        $this->assertSame(422, $estado('198.51.100.2'));
    }

    #[DataProvider('proxiesInvalidos')]
    public function test_rechaza_confiar_en_cualquier_proxy(string $valor): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('TRUSTED_PROXIES');

        $previo = $_SERVER;
        $_SERVER['TRUSTED_PROXIES'] = $valor;
        try {
            require config_path('trustedproxy.php');
        } finally {
            $_SERVER = $previo;
        }
    }

    public static function proxiesInvalidos(): array
    {
        return array_map(fn (string $v) => [$v], ['*', '**', '10.0.0.5,*', '0.0.0.0/0', '::/0', '10.0.0.0/33', '10.0.0.5/', 'REMOTE_ADDR', 'proxy']);
    }
}
