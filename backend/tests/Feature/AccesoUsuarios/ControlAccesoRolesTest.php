<?php

namespace Tests\Feature\AccesoUsuarios;

use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-002 — Restringir acceso por rol (control_acceso_roles.feature). */
class ControlAccesoRolesTest extends TestCase
{
    use CreaUsuarios, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sembrarRoles();
    }

    /** BDD-ACC-002-01 (Gestión de usuarios) y BDD-ACC-002-03 */
    public function test_solo_el_administrador_gestiona_usuarios(): void
    {
        $noAutorizados = [Rol::PERSONAL_ADMINISTRATIVO, Rol::MEDICO, Rol::CONTABILIDAD, Rol::PACIENTE];

        foreach ($noAutorizados as $rol) {
            $usuario = $this->crearUsuario($rol);
            $this->actingAs($usuario)->getJson('/api/usuarios')->assertForbidden();
            $this->actingAs($usuario)->postJson('/api/usuarios', [])->assertForbidden();
            $this->actingAs($usuario)->getJson('/api/roles')->assertForbidden();
        }

        $admin = $this->crearUsuario(Rol::ADMINISTRADOR);
        $this->actingAs($admin)->getJson('/api/usuarios')->assertOk();
    }

    /** BDD-ACC-002-04 */
    public function test_sin_sesion_no_se_accede(): void
    {
        $this->getJson('/api/usuarios')->assertUnauthorized();
        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_un_cambio_de_rol_se_aplica_de_inmediato(): void
    {
        $usuario = $this->crearUsuario(Rol::ADMINISTRADOR);
        $this->crearUsuario(Rol::ADMINISTRADOR); // otro admin, para no dejar el sistema sin uno

        $this->actingAs($usuario)->getJson('/api/usuarios')->assertOk();

        $usuario->update(['rol_id' => $this->rolId(Rol::CONTABILIDAD)]);
        $usuario->unsetRelation('rol');

        $this->actingAs($usuario)->getJson('/api/usuarios')->assertForbidden();
    }

    public function test_usuario_desactivado_con_sesion_abierta_es_expulsado(): void
    {
        $usuario = $this->crearUsuario(Rol::CONTABILIDAD, ['estado' => false]);

        $this->actingAs($usuario)->getJson('/api/me')->assertUnauthorized();
    }
}
