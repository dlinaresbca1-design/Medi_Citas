<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Http\Requests\GuardarUsuarioRequest;
use App\Models\Rol;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

/** HU-003, RNF-03 — Administrador inicial de la instalación (SEC-01). */
class AdministradorInicialTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private const VARIABLES = [
        'ADMIN_USERNAME' => 'username',
        'ADMIN_NOMBRES' => 'nombres',
        'ADMIN_APELLIDOS' => 'apellidos',
        'ADMIN_EMAIL' => 'email',
        'ADMIN_PASSWORD' => 'password',
    ];

    private function configurar(array $cambios = []): array
    {
        $datos = [
            'username' => 'jefa.sistemas',
            'nombres' => 'Ana',
            'apellidos' => 'Rojas',
            'email' => 'ana.rojas@medicita.test',
            'password' => Str::random(20).'a1',
            ...$cambios,
        ];
        config(['administrador' => $datos]);

        return $datos;
    }

    /** Siembra esperando el rechazo y devuelve el mensaje de error. */
    private function sembrarConError(): string
    {
        try {
            $this->seed(DatabaseSeeder::class);
        } catch (RuntimeException $e) {
            $this->assertSame(0, User::count());

            return $e->getMessage();
        }

        $this->fail('La instalación debía rechazar los datos del Administrador.');
    }

    public function test_crea_el_administrador_con_los_datos_configurados(): void
    {
        $datos = $this->configurar(['email' => ' Ana.Rojas@medicita.test ']);

        $this->seed(DatabaseSeeder::class);

        $admin = User::sole();
        $this->assertSame('jefa.sistemas', $admin->username);
        $this->assertSame('ana.rojas@medicita.test', $admin->email);
        $this->assertTrue($admin->tieneRol(Rol::ADMINISTRADOR));
        $this->assertTrue($admin->estado);
        $this->assertTrue(Hash::check($datos['password'], $admin->password));
    }

    public function test_la_configuracion_sale_de_las_variables_de_entorno_sin_valor_por_defecto(): void
    {
        $entorno = Env::getRepository();
        $previas = [];
        foreach (array_keys(self::VARIABLES) as $variable) {
            $previas[$variable] = $entorno->get($variable);
        }

        try {
            foreach (self::VARIABLES as $variable => $campo) {
                $entorno->clear($variable);
                $this->assertNull((require config_path('administrador.php'))[$campo]);

                $entorno->set($variable, "valor-$campo");
                $this->assertSame("valor-$campo", (require config_path('administrador.php'))[$campo]);
            }
        } finally {
            foreach ($previas as $variable => $valor) {
                $valor === null ? $entorno->clear($variable) : $entorno->set($variable, $valor);
            }
        }
    }

    public function test_env_example_documenta_las_variables_con_valor_vacio(): void
    {
        $ejemplo = file_get_contents(base_path('.env.example'));

        foreach (array_keys(self::VARIABLES) as $variable) {
            $this->assertMatchesRegularExpression("/^$variable=\\r?$/m", $ejemplo);
        }
    }

    #[DataProvider('camposObligatorios')]
    public function test_sin_un_dato_obligatorio_no_crea_la_cuenta(string $campo, ?string $vacio): void
    {
        $this->configurar([$campo => $vacio]);

        $this->assertStringContainsString('es obligatorio', $this->sembrarConError());
    }

    public static function camposObligatorios(): iterable
    {
        foreach (self::VARIABLES as $variable => $campo) {
            yield "$variable sin definir" => [$campo, null];
            yield "$variable vacía" => [$campo, ''];
        }
    }

    #[DataProvider('contrasenasDebiles')]
    public function test_aplica_la_politica_de_contrasenas_sin_revelar_el_valor(string $debil): void
    {
        $this->configurar(['password' => $debil]);

        $mensaje = $this->sembrarConError();

        $this->assertStringContainsString(GuardarUsuarioRequest::MENSAJE_PASSWORD, $mensaje);
        $this->assertStringNotContainsString($debil, $mensaje);
    }

    public static function contrasenasDebiles(): array
    {
        return [
            'corta' => ['xyz1234'],
            'solo letras' => ['soloLetrasAqui'],
            'solo números' => ['9081726354'],
        ];
    }

    /** En el .env, ADMIN_PASSWORD=true llega como booleano. */
    public function test_un_valor_que_no_es_texto_se_rechaza_en_espanol(): void
    {
        $this->configurar(['password' => true]);

        $mensaje = $this->sembrarConError();

        $this->assertStringContainsString('El campo contraseña debe ser un texto.', $mensaje);
        $this->assertStringNotContainsString('must be', $mensaje);
    }

    /** El cast 'hashed' guardaría el hash sin comprobar la contraseña que esconde. */
    #[DataProvider('algoritmosDeHash')]
    public function test_rechaza_un_hash_como_contrasena(string $algoritmo, array $opciones): void
    {
        $hash = password_hash('corta', $algoritmo, $opciones);
        $this->configurar(['password' => $hash]);

        $mensaje = $this->sembrarConError();

        $this->assertStringContainsString('no un hash', $mensaje);
        $this->assertStringNotContainsString($hash, $mensaje);
    }

    public static function algoritmosDeHash(): iterable
    {
        yield 'bcrypt con el costo configurado' => [PASSWORD_BCRYPT, ['cost' => 4]];
        yield 'bcrypt con otro costo' => [PASSWORD_BCRYPT, ['cost' => 5]];
        if (defined('PASSWORD_ARGON2ID')) {
            yield 'argon2id' => [PASSWORD_ARGON2ID, []];
        }
    }

    public function test_volver_a_sembrar_no_modifica_ni_reactiva_al_administrador(): void
    {
        $this->configurar();
        $this->seed(DatabaseSeeder::class);
        User::sole()->update(['password' => 'Cambiada#2031', 'estado' => false, 'nombres' => 'Otra']);
        $antes = User::sole()->getAttributes();

        $this->configurar(); // mismo usuario, otra contraseña
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($antes, User::sole()->getAttributes());
    }

    public function test_si_ya_hay_un_administrador_no_crea_otro_ni_exige_las_variables(): void
    {
        $this->sembrarRoles();
        $existente = $this->crearUsuario(Rol::ADMINISTRADOR, ['username' => 'otro.admin'])->fresh()->getAttributes();

        $this->configurar();
        $this->seed(DatabaseSeeder::class);
        $this->assertSame($existente, User::sole()->getAttributes());

        config(['administrador' => array_fill_keys(self::VARIABLES, null)]);
        $this->seed(DatabaseSeeder::class);
        $this->assertSame($existente, User::sole()->getAttributes());
    }

    public function test_no_toma_la_cuenta_de_un_usuario_que_no_es_administrador(): void
    {
        $this->sembrarRoles();
        $antes = $this->crearUsuario(Rol::CONTABILIDAD, ['username' => 'jefa.sistemas'])->fresh()->getAttributes();
        $this->configurar(['username' => 'Jefa.Sistemas']);

        try {
            $this->seed(DatabaseSeeder::class);
            $this->fail('Debía rechazar un nombre de usuario ya registrado.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('ya está registrado', $e->getMessage());
        }

        $this->assertSame($antes, User::sole()->getAttributes());
    }
}
