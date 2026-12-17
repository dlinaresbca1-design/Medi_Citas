<?php

namespace Tests\Feature\Mejoras;

use App\Models\Cita;
use App\Models\Feriado;
use App\Models\HorarioAtencion;
use App\Models\Rol;
use App\Services\FeriadoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/**
 * RF-29 / HU-029 (feriados.feature): calendario de feriados de Bolivia.
 * En un feriado nadie reserva ni reprograma: el centro está cerrado (BR-014).
 */
class FeriadosTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-20 08:00');
        // Luis Paz atiende también los viernes (para probar el Viernes Santo 26/03/2027).
        HorarioAtencion::create(['medico_id' => $this->luis->id, 'dia_semana' => 5, 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'duracion_franja_minutos' => 30, 'estado' => true]);
    }

    private function servicio(): FeriadoService
    {
        return app(FeriadoService::class);
    }

    /** BDD-FER-029-01 */
    public function test_calendario_de_feriados_2027_de_la_paz(): void
    {
        $this->assertSame([
            '2027-01-01' => 'Año Nuevo',
            '2027-01-22' => 'Día de la Creación del Estado Plurinacional de Bolivia',
            '2027-02-08' => 'Lunes de Carnaval',
            '2027-02-09' => 'Martes de Carnaval',
            '2027-03-26' => 'Viernes Santo',
            '2027-05-01' => 'Día del Trabajo',
            '2027-05-27' => 'Corpus Christi',
            '2027-06-21' => 'Año Nuevo Andino Amazónico Chaqueño',
            '2027-07-16' => 'Efeméride departamental de La Paz',
            '2027-08-06' => 'Día de la Independencia de Bolivia',
            '2027-11-02' => 'Día de Todos los Difuntos',
            '2027-12-25' => 'Navidad',
        ], array_map(fn ($f) => $f['nombre'], $this->servicio()->delAnio(2027)));
    }

    /** BDD-FER-029-02 */
    public function test_traslado_al_lunes_cuando_cae_en_domingo(): void
    {
        $s = $this->servicio();
        // 2028: 16 de julio y 6 de agosto caen en domingo.
        $this->assertTrue($s->esFeriado('2028-07-17'));
        $this->assertFalse($s->esFeriado('2028-07-16'));
        $this->assertSame('Día de la Independencia de Bolivia (trasladado del domingo)', $s->feriadoDe('2028-08-07'));
        // 2031: el 2 de noviembre cae en domingo y también se traslada (DS 5483).
        $this->assertTrue($s->esFeriado('2031-11-03'));
        // Carnaval, Viernes Santo y Corpus Christi nunca caen en domingo; la Pascua sale bien.
        $this->assertSame('2028-04-16', FeriadoService::pascua(2028)->toDateString());
        $this->assertSame('Corpus Christi', $s->feriadoDe('2028-06-15'));
    }

    /** BDD-FER-029-03 */
    public function test_cambios_decretados_de_2026(): void
    {
        $s = $this->servicio();
        $this->assertFalse($s->esFeriado('2026-01-22'));   // trasladado por el DS 5521
        $this->assertTrue($s->esFeriado('2026-01-23'));
        $this->assertTrue($s->esFeriado('2026-06-05'));
        $this->assertTrue($s->esFeriado('2026-06-22'));    // 21/06 cayó en domingo
        $this->assertTrue($s->esFeriado('2026-08-07'));
    }

    /** BDD-FER-029-04 */
    public function test_nadie_reserva_en_un_feriado(): void
    {
        $datos = ['medico_id' => $this->luis->id, 'fecha' => '2027-03-26', 'hora_inicio' => '09:00'];

        $this->actingAs($this->anaUser)->postJson('/api/citas', $datos)
            ->assertStatus(422)
            ->assertJsonPath('errors.fecha.0', 'El 26/03/2027 es feriado (Viernes Santo): los centros no atienden ese día. Elija otra fecha.');
        $this->actingAs($this->personal)->postJson('/api/citas', $datos + ['paciente_id' => $this->pedro->id])
            ->assertStatus(422)->assertJsonValidationErrors(['fecha']);

        $this->assertDatabaseCount('citas', 0);
    }

    /** BDD-FER-029-05 */
    public function test_la_disponibilidad_de_un_feriado_no_tiene_franjas(): void
    {
        $this->actingAs($this->anaUser)->getJson("/api/disponibilidad/franjas?medico_id={$this->luis->id}&fecha=2027-03-26")
            ->assertOk()
            ->assertJsonPath('franjas', [])
            ->assertJsonPath('feriado', 'Viernes Santo');

        $this->actingAs($this->anaUser)->getJson('/api/disponibilidad/feriados?desde=2027-03-01&hasta=2027-05-31')
            ->assertOk()
            ->assertJsonPath('data.0.fecha', '2027-03-26')
            ->assertJsonCount(3, 'data'); // Viernes Santo, 1 de mayo y Corpus Christi
    }

    /** BDD-FER-029-06 */
    public function test_no_se_reprograma_ni_se_anota_en_lista_de_espera_para_un_feriado(): void
    {
        $cita = $this->citaDe($this->ana, $this->luis, '2027-03-22', '10:00');

        $this->actingAs($this->personal)->postJson("/api/citas/{$cita->id}/reprogramar", ['fecha' => '2027-03-26', 'hora_inicio' => '09:00'])
            ->assertStatus(422)->assertJsonValidationErrors(['fecha']);
        $this->assertSame(Cita::CONFIRMADA, $cita->fresh()->estado);

        $this->actingAs($this->pedroUser)->postJson('/api/lista-espera', ['medico_id' => $this->luis->id, 'fecha' => '2027-03-26'])
            ->assertStatus(422)->assertJsonValidationErrors(['fecha']);
    }

    /** BDD-FER-029-07 */
    public function test_el_administrador_registra_un_feriado_decretado(): void
    {
        $admin = $this->crearUsuario(Rol::ADMINISTRADOR);
        $this->citaDe($this->ana, $this->luis, '2027-03-23', '10:00');

        $this->actingAs($admin)->postJson('/api/feriados', [
            'fecha' => '2027-03-23', 'nombre' => 'Feriado de prueba', 'tipo' => 'adicional', 'norma' => 'DS 9999',
        ])->assertCreated()->assertJsonPath('message', 'Feriado registrado. Atención: hay 1 cita(s) confirmada(s) ese día; el Personal administrativo debe reprogramarlas o cancelarlas.');

        $this->actingAs($this->pedroUser)->postJson('/api/citas', ['medico_id' => $this->luis->id, 'fecha' => '2027-03-23', 'hora_inicio' => '09:00'])
            ->assertStatus(422);

        // Anular un feriado de ley (traslado) lo vuelve día hábil.
        $this->actingAs($admin)->postJson('/api/feriados', ['fecha' => '2027-03-26', 'nombre' => 'Trasladado', 'tipo' => 'anulado'])->assertCreated();
        $this->actingAs($this->pedroUser)->postJson('/api/citas', ['medico_id' => $this->luis->id, 'fecha' => '2027-03-26', 'hora_inicio' => '09:00'])
            ->assertCreated();

        // Desactivar el cambio restablece el calendario.
        $id = Feriado::whereDate('fecha', '2027-03-23')->value('id');
        $this->actingAs($admin)->patchJson("/api/feriados/{$id}/estado", ['estado' => false])->assertOk();
        $this->assertFalse(app(FeriadoService::class)->esFeriado('2027-03-23'));

        $this->actingAs($admin)->getJson('/api/feriados?anio=2027')->assertOk()->assertJsonPath('anio', 2027);
    }

    /** BDD-FER-029-08 */
    public function test_validaciones_y_permisos_de_la_gestion_de_feriados(): void
    {
        $admin = $this->crearUsuario(Rol::ADMINISTRADOR);

        $this->actingAs($admin)->postJson('/api/feriados', ['fecha' => '2027-03-24', 'nombre' => 'X', 'tipo' => 'anulado'])
            ->assertStatus(422)->assertJsonPath('errors.fecha.0', 'Esa fecha no es un feriado de ley: no hay nada que anular.');
        $this->actingAs($admin)->postJson('/api/feriados', ['fecha' => '2027-12-25', 'nombre' => 'X', 'tipo' => 'adicional'])
            ->assertStatus(422)->assertJsonPath('errors.fecha.0', 'Esa fecha ya es feriado por ley.');

        $this->actingAs($this->anaUser)->getJson('/api/feriados')->assertForbidden();
        $this->actingAs($this->personal)->postJson('/api/feriados', ['fecha' => '2027-03-24', 'nombre' => 'X', 'tipo' => 'adicional'])->assertForbidden();
    }
}
