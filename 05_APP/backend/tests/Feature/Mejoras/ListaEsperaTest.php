<?php

namespace Tests\Feature\Mejoras;

use App\Models\Cita;
use App\Models\ListaEspera;
use App\Notifications\FranjaLiberadaNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/**
 * RF-27 / HU-027 (mejoras.feature): lista de espera.
 * Luis Paz atiende el lunes 22/03/2027 de 08:00 a 12:00 (8 franjas), todas ocupadas.
 */
class ListaEsperaTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    /** @var array<string, Cita> */
    private array $ocupadas = [];

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->prepararEscenario('2027-03-21 08:00');

        foreach (['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30'] as $i => $hora) {
            [, $paciente] = $this->paciente('Paciente', "N{$i}", (string) (3000000 + $i));
            $this->ocupadas[$hora] = $this->citaDe($paciente, $this->luis, '2027-03-22', $hora);
        }
    }

    private function anotar($user, string $fecha = '2027-03-22', ?int $medicoId = null)
    {
        return $this->actingAs($user)->postJson('/api/lista-espera', ['medico_id' => $medicoId ?? $this->luis->id, 'fecha' => $fecha]);
    }

    /** BDD-MEJ-027-01 */
    public function test_el_paciente_se_anota_cuando_no_hay_franjas_libres(): void
    {
        $this->anotar($this->anaUser)->assertCreated()->assertJsonPath('data.estado', 'activa');

        $this->actingAs($this->anaUser)->getJson('/api/lista-espera')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.medico', 'Luis Paz');
    }

    /** BDD-MEJ-027-02 */
    public function test_rechaza_inscripciones_que_no_corresponden(): void
    {
        $this->anotar($this->anaUser, '2027-03-23')->assertStatus(422)  // martes: hay franjas libres
            ->assertJsonPath('errors.fecha.0', 'Todavía hay franjas libres ese día: reserve directamente.');
        $this->anotar($this->anaUser, '2027-03-24')->assertStatus(422)  // miércoles: no atiende
            ->assertJsonPath('errors.fecha.0', 'El médico no atiende ese día.');
        $this->anotar($this->anaUser, '2027-03-15')->assertStatus(422); // fecha pasada

        $this->anotar($this->anaUser)->assertCreated();
        $this->anotar($this->anaUser)->assertStatus(422)                // duplicada
            ->assertJsonPath('errors.fecha.0', 'Ya está en la lista de espera de este médico para ese día.');

        $this->anotar($this->personal)->assertForbidden();              // solo pacientes
    }

    /** BDD-MEJ-027-03 */
    public function test_al_cancelar_una_cita_se_avisa_a_la_lista_en_orden(): void
    {
        $this->anotar($this->anaUser)->assertCreated();
        $this->anotar($this->pedroUser)->assertCreated();

        $this->actingAs($this->personal)->postJson("/api/citas/{$this->ocupadas['10:00']->id}/cancelar")->assertOk();

        Notification::assertSentOnDemandTimes(FranjaLiberadaNotification::class, 2);
        Notification::assertSentOnDemand(FranjaLiberadaNotification::class,
            fn ($n, $c, $destino) => $destino->routes['mail'] === $this->anaUser->email && $n->liberada->hora_inicio === '10:00:00'
                || $destino->routes['mail'] === $this->pedroUser->email);
        $this->assertSame(2, ListaEspera::where('estado', ListaEspera::AVISADA)->whereNotNull('avisado_en')->count());
    }

    /** BDD-MEJ-027-04 */
    public function test_la_franja_no_se_reserva_sola_y_al_reservar_la_inscripcion_se_cierra(): void
    {
        $this->anotar($this->anaUser)->assertCreated();
        $this->actingAs($this->personal)->postJson("/api/citas/{$this->ocupadas['10:00']->id}/cancelar")->assertOk();

        $this->assertSame(0, $this->confirmadasDe($this->ana, '2027-03-22'));

        $this->actingAs($this->anaUser)->postJson('/api/citas', [
            'medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '10:00', 'motivo' => 'Control',
        ])->assertCreated();

        $this->assertSame(ListaEspera::RESERVADA, ListaEspera::first()->estado);
    }

    /** BDD-MEJ-027-05 */
    public function test_reprogramar_tambien_libera_la_franja(): void
    {
        $this->anotar($this->anaUser)->assertCreated();

        $this->actingAs($this->personal)->postJson("/api/citas/{$this->ocupadas['11:30']->id}/reprogramar", [
            'fecha' => '2027-03-23', 'hora_inicio' => '09:00',
        ])->assertCreated();

        Notification::assertSentOnDemandTimes(FranjaLiberadaNotification::class, 1);
        $this->assertSame(ListaEspera::AVISADA, ListaEspera::first()->estado);
    }

    /** BDD-MEJ-027-06 */
    public function test_el_paciente_puede_retirarse_solo_de_sus_inscripciones(): void
    {
        $id = $this->anotar($this->anaUser)->json('data.id');

        $this->actingAs($this->pedroUser)->postJson("/api/lista-espera/{$id}/retirar")->assertForbidden();
        $this->actingAs($this->anaUser)->postJson("/api/lista-espera/{$id}/retirar")
            ->assertOk()->assertJsonPath('data.estado', 'retirada');

        // Retirada: ya no recibe avisos.
        $this->actingAs($this->personal)->postJson("/api/citas/{$this->ocupadas['10:00']->id}/cancelar")->assertOk();
        Notification::assertNothingSent();
    }

    /** Si la lista de espera falla (por ejemplo, falta la migración), la reserva y la cancelación igual responden bien. */
    public function test_un_fallo_de_la_lista_de_espera_no_convierte_en_error_una_operacion_ya_guardada(): void
    {
        Schema::drop('lista_espera');

        $this->actingAs($this->anaUser)->postJson('/api/citas', [
            'medico_id' => $this->luis->id, 'fecha' => '2027-03-23', 'hora_inicio' => '09:00', 'motivo' => 'Control',
        ])->assertCreated();
        $this->assertSame(1, $this->confirmadasDe($this->ana, '2027-03-23'));

        $this->actingAs($this->personal)->postJson("/api/citas/{$this->ocupadas['10:00']->id}/cancelar")->assertOk();
        $this->assertSame(Cita::CANCELADA, $this->ocupadas['10:00']->fresh()->estado);
    }
}
