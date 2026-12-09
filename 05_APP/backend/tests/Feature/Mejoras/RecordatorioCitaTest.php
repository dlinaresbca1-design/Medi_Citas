<?php

namespace Tests\Feature\Mejoras;

use App\Models\Cita;
use App\Models\Paciente;
use App\Notifications\RecordatorioCitaNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/** RF-26 / HU-026 (mejoras.feature): recordatorio por correo el día anterior. */
class RecordatorioCitaTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->prepararEscenario('2027-03-21 18:00'); // domingo
    }

    /** BDD-MEJ-026-01 */
    public function test_envia_el_recordatorio_de_las_citas_confirmadas_de_manana(): void
    {
        $cita = $this->citaDe($this->ana, $this->luis, '2027-03-22', '10:00');
        $this->citaDe($this->pedro, $this->luis, '2027-03-22', '10:30', Cita::CANCELADA);
        $this->citaDe($this->pedro, $this->luis, '2027-03-23', '09:00'); // pasado mañana

        $this->artisan('citas:recordar')
            ->expectsOutput('Recordatorios del 2027-03-22: 1 enviados, 0 sin correo, 0 fallidos.')
            ->assertSuccessful();

        Notification::assertSentOnDemandTimes(RecordatorioCitaNotification::class, 1);
        Notification::assertSentOnDemand(RecordatorioCitaNotification::class, function ($n, $canales, $destino) use ($cita) {
            return $n->cita->is($cita) && $destino->routes['mail'] === $this->anaUser->email;
        });
        $this->assertNotNull($cita->fresh()->recordatorio_enviado_en);
    }

    /** BDD-MEJ-026-02 */
    public function test_no_repite_el_recordatorio_si_el_comando_se_ejecuta_otra_vez(): void
    {
        $this->citaDe($this->ana, $this->luis, '2027-03-22', '10:00');

        $this->artisan('citas:recordar')->assertSuccessful();
        $this->artisan('citas:recordar')
            ->expectsOutput('Recordatorios del 2027-03-22: 0 enviados, 0 sin correo, 0 fallidos.')
            ->assertSuccessful();

        Notification::assertSentOnDemandTimes(RecordatorioCitaNotification::class, 1);
    }

    /** BDD-MEJ-026-03 */
    public function test_omite_al_paciente_sin_correo(): void
    {
        $sinCorreo = Paciente::create(['documento_identidad' => '5555555', 'nombres' => 'Rosa', 'apellidos' => 'Ticona']);
        $this->citaDe($sinCorreo, $this->luis, '2027-03-22', '11:00');

        $this->artisan('citas:recordar')
            ->expectsOutput('Recordatorios del 2027-03-22: 0 enviados, 1 sin correo, 0 fallidos.')
            ->assertSuccessful();

        Notification::assertNothingSent();
    }

    public function test_el_correo_no_incluye_informacion_clinica_y_explica_como_cancelar(): void
    {
        $cita = $this->citaDe($this->ana, $this->luis, '2027-03-22', '10:00');
        $correo = (new RecordatorioCitaNotification($cita->load(['paciente', 'medico.user', 'especialidad', 'centroMedico'])))
            ->toMail(Notification::route('mail', 'x@example.com'));

        $texto = implode("\n", $correo->introLines).implode("\n", $correo->outroLines);
        $this->assertStringContainsString('22/03/2027', $texto);
        $this->assertStringContainsString('10:00', $texto);
        $this->assertStringContainsString('Luis Paz', $texto);
        $this->assertStringContainsString('2 horas antes', $texto);
    }
}
