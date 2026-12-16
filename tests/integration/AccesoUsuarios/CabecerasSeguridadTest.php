<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

/** HU-001 / RNF-04 — Cabeceras de la API y cookie de sesión segura. */
class CabecerasSeguridadTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private function comprobar(TestResponse $respuesta): void
    {
        $respuesta->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertHeaderMissing('Access-Control-Allow-Origin');
        $this->assertStringContainsString('no-store', $respuesta->headers->get('Cache-Control'));
    }

    public function test_respuestas_con_y_sin_sesion_llevan_las_cabeceras(): void
    {
        $this->sembrarRoles();
        $this->crearUsuario(Rol::ADMINISTRADOR, ['username' => 'admin']);
        $this->withHeader('Origin', 'https://otro.example');

        $this->comprobar($this->getJson('/api/me')->assertUnauthorized());
        $this->comprobar($this->getJson('/api/no-existe')->assertNotFound());
        $this->comprobar($this->postJson('/api/login')->assertStatus(422));
        $this->comprobar($this->postJson('/api/login', ['username' => 'admin', 'password' => 'Clave#2027'])->assertOk());
        $this->comprobar($this->getJson('/api/me')->assertOk());
        $this->comprobar($this->getJson('/api/usuarios')->assertOk());
        $this->comprobar($this->getJson('/api/mis-citas')->assertForbidden());
    }

    public function test_no_autoriza_peticiones_de_otro_origen(): void
    {
        $this->call('OPTIONS', '/api/login', server: [
            'HTTP_ORIGIN' => 'https://otro.example', 'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
        ])->assertHeaderMissing('Access-Control-Allow-Origin')->assertHeaderMissing('Access-Control-Allow-Methods');
    }

    /** X-Powered-By la agrega PHP al enviar la respuesta: solo se ve con un servidor real. */
    public function test_el_servidor_no_expone_x_powered_by(): void
    {
        $libre = stream_socket_server('tcp://127.0.0.1:0');
        $direccion = stream_socket_get_name($libre, false);
        fclose($libre);

        $servidor = new Process(
            [PHP_BINARY, '-d', 'expose_php=1', '-S', $direccion, '-t', public_path(), public_path('index.php')],
            env: ['APP_KEY' => config('app.key') ?: 'base64:'.base64_encode(random_bytes(32)), 'SESSION_DRIVER' => 'array', 'CACHE_STORE' => 'array'],
        );
        $servidor->start();

        try {
            $respuesta = Http::retry(50, 100)->get("http://{$direccion}/api/csrf-cookie");
        } finally {
            $servidor->stop();
        }

        $this->assertSame(204, $respuesta->status());
        $this->assertSame('DENY', $respuesta->header('X-Frame-Options'));
        $this->assertArrayNotHasKey('X-Powered-By', $respuesta->headers());
        $this->assertArrayNotHasKey('Access-Control-Allow-Origin', $respuesta->headers());
    }

    #[DataProvider('entornos')]
    public function test_la_cookie_de_sesion_es_segura_en_produccion(string $entorno, ?string $valor, bool $segura): void
    {
        $previo = $_SERVER;
        $_SERVER['APP_ENV'] = $entorno;
        unset($_SERVER['SESSION_SECURE_COOKIE']);
        if ($valor !== null) {
            $_SERVER['SESSION_SECURE_COOKIE'] = $valor;
        }

        try {
            config(['session.secure' => (require config_path('session.php'))['secure']]);
        } finally {
            $_SERVER = $previo;
        }

        $respuesta = $this->get('/api/csrf-cookie')->assertNoContent();
        foreach ([config('session.cookie'), 'XSRF-TOKEN'] as $cookie) {
            $this->assertSame($segura, $respuesta->getCookie($cookie, false)->isSecure(), $cookie);
        }
    }

    public static function entornos(): array
    {
        return [
            'producción, por defecto' => ['production', null, true],
            'producción, desactivada a propósito' => ['production', 'false', false],
            'local, por defecto' => ['local', null, false],
            'local, activada' => ['local', 'true', true],
        ];
    }
}
