<?php

namespace Tests\Feature\Citas;

use App\Models\Cita;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-015 y HU-016 (consultar_citas.feature). */
class ConsultarCitasTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-15 07:00');
        $this->admin = $this->crearUsuario(Rol::ADMINISTRADOR);

        // Para crear citas pasadas en días sin horario se usan los horarios existentes del lunes.
        $this->citaDe($this->ana, $this->luis, '2027-03-22', '08:00');
        $this->citaDe($this->ana, $this->luis, '2027-03-01', '09:00', Cita::ATENDIDA);
        $this->citaDe($this->ana, $this->raul, '2027-03-01', '15:00', Cita::CANCELADA);
        $this->citaDe($this->ana, $this->raul, '2027-03-08', '15:00', Cita::NO_ASISTIO);
        $this->citaDe($this->ana, $this->luis, '2027-03-08', '08:30', Cita::REPROGRAMADA);
        $this->citaDe($this->pedro, $this->luis, '2027-03-22', '09:00');
        $this->citaDe($this->pedro, $this->raul, '2027-03-22', '14:00', Cita::CANCELADA);
    }

    private function buscar(User $user, array $filtros)
    {
        return $this->actingAs($user)->getJson('/api/citas?'.http_build_query($filtros));
    }

    /** BDD-CIT-015-01 */
    public function test_mis_citas(): void
    {
        $resp = $this->actingAs($this->anaUser)->getJson('/api/mis-citas')->assertOk()->assertJsonCount(5, 'data');

        $this->assertEqualsCanonicalizing(
            ['Confirmada', 'Atendida', 'Cancelada', 'No asistió', 'Reprogramada'],
            $resp->json('data.*.estado_texto')
        );
        foreach (['fecha', 'hora_inicio', 'centro_medico', 'medico', 'especialidad', 'estado'] as $campo) {
            $this->assertNotNull($resp->json("data.0.{$campo}"));
        }
        $this->assertArrayNotHasKey('paciente', $resp->json('data.0')); // solo las suyas, sin datos de otros
    }

    /** BDD-CIT-015-02 */
    public function test_paciente_sin_citas(): void
    {
        [$carlos] = $this->paciente('Carlos', 'Mena', '3333333');
        $this->actingAs($carlos)->getJson('/api/mis-citas')->assertJsonCount(0, 'data')->assertJsonPath('mensaje', 'No tiene citas registradas.');
    }

    /** BDD-CIT-015-03 */
    public function test_desde_una_cita_confirmada_se_puede_cancelar_o_reprogramar(): void
    {
        $confirmada = collect($this->actingAs($this->anaUser)->getJson('/api/mis-citas')->json('data'))->firstWhere('estado', 'confirmada');
        $this->assertTrue($confirmada['admite_cambios']);

        $enBusqueda = $this->buscar($this->personal, ['paciente' => 'Ana', 'estado' => 'confirmada'])->json('data.0');
        $this->assertTrue($enBusqueda['admite_cambios']);

        // El Administrador solo consulta.
        $this->assertFalse($this->buscar($this->admin, ['paciente' => 'Ana', 'estado' => 'confirmada'])->json('data.0.admite_cambios'));
    }

    /** BDD-CIT-016-01 */
    public function test_buscar_con_filtros(): void
    {
        $sur = $this->luis->centro_medico_id;
        $this->buscar($this->personal, ['fecha' => '2027-03-22', 'centro_medico_id' => $sur])->assertJsonPath('total', 2);
        $this->buscar($this->personal, ['paciente' => 'Pedro Luna'])->assertJsonPath('total', 2);
        $this->buscar($this->admin, ['medico_id' => $this->raul->id])->assertJsonPath('total', 3);
        $this->buscar($this->admin, ['estado' => 'cancelada'])->assertJsonPath('total', 2);
        $this->buscar($this->personal, ['medico_id' => $this->luis->id, 'estado' => 'confirmada'])->assertJsonPath('total', 2);
    }

    /** BDD-CIT-016-02 */
    public function test_busqueda_sin_coincidencias(): void
    {
        $this->buscar($this->personal, ['paciente' => 'Pedro Luna', 'estado' => 'atendida'])
            ->assertJsonPath('total', 0)->assertJsonPath('mensaje', 'No se encontraron citas con esos filtros.');
    }

    /** BDD-CIT-016-03 */
    public function test_datos_mostrados(): void
    {
        $fila = $this->buscar($this->admin, ['paciente' => 'Pedro Luna'])->json('data.0');
        foreach (['paciente', 'fecha', 'hora_inicio', 'centro_medico', 'medico', 'especialidad', 'estado_texto'] as $campo) {
            $this->assertArrayHasKey($campo, $fila);
        }
    }

    public function test_sin_filtros_lista_el_ultimo_anio(): void
    {
        $this->buscar($this->personal, [])->assertJsonPath('total', 7);
    }

    public function test_las_archivadas_no_se_muestran(): void
    {
        Cita::whereDate('fecha', '2027-03-01')->update(['archivado_en' => now()]);
        $this->actingAs($this->anaUser)->getJson('/api/mis-citas')->assertJsonCount(3, 'data');
    }

    /** BDD-ACC-002-01 (Mis citas, Buscar citas) */
    public function test_roles_sin_acceso(): void
    {
        foreach ([Rol::PERSONAL_ADMINISTRATIVO, Rol::MEDICO, Rol::ADMINISTRADOR, Rol::CONTABILIDAD] as $rol) {
            $this->actingAs($this->crearUsuario($rol))->getJson('/api/mis-citas')->assertForbidden();
        }
        foreach ([Rol::PACIENTE, Rol::MEDICO, Rol::CONTABILIDAD] as $rol) {
            $this->actingAs($this->crearUsuario($rol))->getJson('/api/citas')->assertForbidden();
        }
    }
}
