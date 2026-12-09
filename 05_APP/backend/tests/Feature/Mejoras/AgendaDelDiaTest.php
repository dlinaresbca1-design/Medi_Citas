<?php

namespace Tests\Feature\Mejoras;

use App\Models\Cita;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/** Mejora "agenda del día" de HU-017 (mejoras.feature): resumen y siguiente paciente. */
class AgendaDelDiaTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    private Cita $atendida;

    private Cita $enCurso;

    private Cita $proxima;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-22 09:10');
        [, $tercero] = $this->paciente('Rosa', 'Ticona', '9999999');

        $this->atendida = $this->citaDe($this->ana, $this->luis, '2027-03-22', '08:00', Cita::ATENDIDA);
        $this->enCurso = $this->citaDe($this->pedro, $this->luis, '2027-03-22', '09:00');
        $this->proxima = $this->citaDe($tercero, $this->luis, '2027-03-22', '10:00');
        $this->citaDe($this->ana, $this->luis, '2027-03-22', '11:00', Cita::CANCELADA);
    }

    private function agenda(string $fecha = '2027-03-22')
    {
        return $this->actingAs($this->luis->user)->getJson("/api/agenda?fecha={$fecha}");
    }

    /** BDD-MEJ-017-01 */
    public function test_resumen_del_dia_y_siguiente_paciente(): void
    {
        $this->agenda()->assertOk()
            ->assertJsonPath('es_hoy', true)
            ->assertJsonPath('resumen', ['total' => 4, 'por_atender' => 2, 'atendidas' => 1, 'no_asistio' => 0, 'canceladas' => 1])
            ->assertJsonPath('siguiente_id', $this->enCurso->id)   // en curso: 09:00-09:30
            ->assertJsonPath('data.1.puede_registrar', true);

        $this->ahora('2027-03-22 09:40');
        $this->agenda()->assertJsonPath('siguiente_id', $this->proxima->id);
    }

    /** BDD-MEJ-017-02 */
    public function test_marcar_desde_la_agenda_actualiza_el_resumen(): void
    {
        $this->actingAs($this->luis->user)->postJson("/api/agenda/citas/{$this->enCurso->id}/inasistencia")->assertOk();

        $this->agenda()
            ->assertJsonPath('resumen.por_atender', 1)
            ->assertJsonPath('resumen.no_asistio', 1)
            ->assertJsonPath('siguiente_id', $this->proxima->id);
    }

    public function test_un_dia_pasado_no_tiene_siguiente_paciente(): void
    {
        $this->ahora('2027-03-23 08:00');
        $this->agenda()->assertJsonPath('es_hoy', false)->assertJsonPath('siguiente_id', null);
    }
}
