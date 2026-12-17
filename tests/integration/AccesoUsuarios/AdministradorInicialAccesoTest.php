<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/** HU-003 (SEC-01) — El administrador instalado entra con la clave configurada y solo con esa. */
class AdministradorInicialAccesoTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    private function instalar(string $password): void
    {
        config(['administrador' => [
            'username' => ' jefa.sistemas ',
            'nombres' => 'Ana',
            'apellidos' => 'Rojas',
            'email' => 'ana.rojas@medicita.test',
            'password' => $password,
        ]]);
        $this->seed(DatabaseSeeder::class);
    }

    private function ingresar(string $password)
    {
        return $this->postJson('/api/login', ['username' => 'jefa.sistemas', 'password' => $password]);
    }

    public function test_la_contrasena_se_guarda_tal_como_se_configuro_incluidos_los_espacios(): void
    {
        $clave = ' '.Str::random(12).'a1 ';
        $this->instalar($clave);

        $this->ingresar(trim($clave))->assertUnprocessable();
        $this->assertGuest();
        $this->ingresar($clave)->assertOk()->assertJsonPath('user.rol', Rol::ADMINISTRADOR);
    }

    public function test_acepta_una_contrasena_de_exactamente_doce_caracteres(): void
    {
        $clave = Str::random(10).'a1';
        $this->instalar($clave);

        $this->ingresar($clave)->assertOk();
    }

    public function test_tras_volver_a_sembrar_solo_sirve_la_contrasena_vigente(): void
    {
        $this->instalar($inicial = Str::random(12).'a1');
        User::sole()->update(['password' => $vigente = Str::random(12).'b2']);

        $this->instalar($inicial);

        $this->ingresar($inicial)->assertUnprocessable();
        $this->ingresar($vigente)->assertOk();
    }

    public function test_crea_el_administrador_aunque_ya_existan_otras_cuentas(): void
    {
        $this->sembrarRoles();
        $this->crearUsuario(Rol::CONTABILIDAD);

        $this->instalar($clave = Str::random(12).'a1');

        $this->assertSame(2, User::count());
        $this->ingresar($clave)->assertOk()->assertJsonPath('user.rol', Rol::ADMINISTRADOR);
    }
}
