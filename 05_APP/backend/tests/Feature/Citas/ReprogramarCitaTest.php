<?php

namespace Tests\Feature\Citas;

use App\Models\Cita;
use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-014 (reprogramar_cita.feature). Cita de Ana: lunes 22/03/2027 10:00; ahora 07:00. */
class ReprogramarCitaTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    private Cita $cita;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-22 07:00');
        $this->cita = $this->citaDe($this->ana, $this->luis, '2027-03-22', '10:00');
    }

    private function reprogramar($user, string $fecha, string $hora)
    {
        return $this->actingAs($user)->postJson("/api/citas/{$this->cita->id}/reprogramar", ['fecha' => $fecha, 'hora_inicio' => $hora]);
    }

    /** BDD-CIT-014-01 */
    public function test_reprogramacion_exitosa(): void
    {
        foreach ([$this->anaUser, $this->personal] as $actor) {
            Cita::query()->whereKeyNot($this->cita->id)->delete();
            $this->cita->refresh()->update(['estado' => Cita::CONFIRMADA]);

            $nueva = $this->reprogramar($actor, '2027-03-23', '09:00')->assertCreated()
                ->assertJsonPath('data.estado', 'confirmada')
                ->assertJsonPath('data.cita_original_id', $this->cita->id)->json('data');

            $this->assertSame('reprogramada', $this->cita->fresh()->estado);
            $this->assertSame('2027-03-23', $nueva['fecha']);
            $this->assertContains('10:00', $this->actingAs($this->anaUser)
                ->getJson("/api/disponibilidad/franjas?medico_id={$this->luis->id}&fecha=2027-03-22")->json('franjas.*.hora_inicio'));
        }
    }

    /** BDD-CIT-014-02 */
    public function test_reprogramar_al_mismo_dia(): void
    {
        $this->reprogramar($this->anaUser, '2027-03-22', '11:30')->assertCreated();
        $this->assertSame(1, $this->confirmadasDe($this->ana, '2027-03-22'));
    }

    /** BDD-CIT-014-03 */
    public function test_un_fallo_no_deja_cambios_parciales(): void
    {
        Cita::creating(function () {
            throw new \RuntimeException('Fallo simulado al registrar la nueva cita');
        });

        $this->withoutExceptionHandling();
        try {
            $this->reprogramar($this->anaUser, '2027-03-23', '09:00');
            $this->fail('Se esperaba el fallo simulado');
        } catch (\RuntimeException) {
            // esperado
        }

        $this->assertSame('confirmada', $this->cita->fresh()->estado);
        $this->assertSame(0, Cita::whereDate('fecha', '2027-03-23')->count());
    }

    /** BDD-CIT-014-04 */
    public function test_limite_de_2_horas(): void
    {
        $this->ahora('2027-03-22 08:01');
        $this->reprogramar($this->anaUser, '2027-03-23', '09:00')->assertStatus(422);
        $this->assertSame('confirmada', $this->cita->fresh()->estado);

        $this->ahora('2027-03-22 08:00');
        $this->reprogramar($this->anaUser, '2027-03-23', '09:00')->assertCreated();
        $this->assertSame('reprogramada', $this->cita->fresh()->estado);
    }

    /** BDD-CIT-014-05 */
    public function test_nueva_franja_no_valida(): void
    {
        $this->citaDe($this->pedro, $this->luis, '2027-03-23', '09:00');

        foreach ([['2027-03-23', '09:00'], ['2027-03-24', '09:00'], ['2027-03-15', '09:00'], ['2027-03-22', '10:00']] as [$fecha, $hora]) {
            $this->reprogramar($this->anaUser, $fecha, $hora)->assertStatus(422);
            $this->assertSame('confirmada', $this->cita->fresh()->estado);
        }
        $this->assertSame(0, Cita::whereNotNull('cita_original_id')->count());
    }

    /** BDD-CIT-014-06 */
    public function test_conflicto_con_otra_cita_del_paciente(): void
    {
        $otra = $this->citaDe($this->ana, $this->luis, '2027-03-23', '08:00');

        $this->reprogramar($this->anaUser, '2027-03-23', '11:00')->assertStatus(422)->assertJsonValidationErrors(['fecha']);
        $this->assertSame('confirmada', $this->cita->fresh()->estado);
        $this->assertSame('confirmada', $otra->fresh()->estado);
    }

    /** BDD-CIT-014-08 */
    public function test_solo_citas_confirmadas(): void
    {
        foreach ([Cita::ATENDIDA, Cita::NO_ASISTIO, Cita::CANCELADA, Cita::REPROGRAMADA] as $estado) {
            $this->cita->update(['estado' => $estado]);
            $this->reprogramar($this->anaUser, '2027-03-23', '09:00')->assertStatus(422);
            $this->assertSame($estado, $this->cita->fresh()->estado);
        }
    }

    /** BDD-CIT-014-09 */
    public function test_un_paciente_no_reprograma_la_cita_de_otro(): void
    {
        $this->reprogramar($this->pedroUser, '2027-03-23', '09:00')->assertForbidden();
        $this->assertSame('confirmada', $this->cita->fresh()->estado);
    }

    /** BDD-ACC-002-01 (Reprogramar cita): Contabilidad no reprograma. */
    public function test_contabilidad_no_reprograma(): void
    {
        $this->reprogramar($this->crearUsuario(Rol::CONTABILIDAD), '2027-03-23', '09:00')->assertForbidden();
    }
}
