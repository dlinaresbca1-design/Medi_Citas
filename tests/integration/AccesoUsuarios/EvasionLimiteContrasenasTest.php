<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Services\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HU-001 — Formas de escribir el usuario que no deben evitar el límite de contraseñas por cuenta. */
class EvasionLimiteContrasenasTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeSecond();
        $this->sembrarRoles();
    }

    private function entrar(string $username, string $password, string $tipo = 'interno'): int
    {
        return $this->withSession([Captcha::CLAVE_SESION => ['respuesta' => 4, 'expira' => now()->addMinutes(5)->getTimestamp()]])
            ->postJson('/api/login', ['username' => $username, 'password' => $password, 'tipo' => $tipo, 'captcha' => '4'])
            ->status();
    }

    /**
     * PostgreSQL corta el texto en el byte nulo: "mgarcia\0x" encuentra a "mgarcia",
     * pero LimiteContrasenas lo cuenta como otra cuenta y no hay límite. SQLite no
     * lo corta, así que aquí se comprueba que ese texto nunca llegue a la base.
     */
    #[DataProvider('accesos')]
    public function test_un_byte_nulo_en_el_usuario_no_llega_a_la_base(string $rol, string $tipo): void
    {
        $this->crearUsuario($rol, ['username' => 'mgarcia']);
        $conNulo = [];
        DB::listen(function ($consulta) use (&$conNulo) {
            foreach ($consulta->bindings as $valor) {
                if (is_string($valor) && str_contains($valor, "\0")) {
                    $conNulo[] = $consulta->sql;
                }
            }
        });

        $this->entrar("mgarcia\0x", 'Mala#0000', $tipo);

        $this->assertSame([], $conNulo);
    }

    /** Todas las formas que abren la misma cuenta comparten el mismo contador. */
    #[DataProvider('accesos')]
    public function test_las_variantes_que_abren_la_cuenta_comparten_el_limite(string $rol, string $tipo): void
    {
        $this->crearUsuario($rol, ['username' => 'mgarcia']);
        $variantes = ['mgarcia', 'MGARCIA', ' mgarcia', "mgarcia\t", "\u{200B}mGarcia\u{00A0}"];

        foreach ($variantes as $variante) {
            $this->assertSame(422, $this->entrar($variante, 'Mala#0000', $tipo));
        }
        foreach ($variantes as $variante) {
            $this->assertSame(429, $this->entrar($variante, 'ClavePrueba#2027', $tipo));
        }

        $this->travel(5)->seconds();
        $this->assertSame(200, $this->entrar($variantes[4], 'ClavePrueba#2027', $tipo));
    }

    public static function accesos(): array
    {
        return ['personal' => [Rol::PERSONAL_ADMINISTRATIVO, 'interno'], 'pacientes' => [Rol::PACIENTE, 'paciente']];
    }
}
