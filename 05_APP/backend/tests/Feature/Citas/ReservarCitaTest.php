<?php

namespace Tests\Feature\Citas;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU-011 y HU-012 (reservar_cita.feature). Ahora: lunes 15/03/2027 08:00. */
class ReservarCitaTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario();
    }

    private function reservaPaciente($user, array $datos)
    {
        return $this->actingAs($user)->postJson('/api/citas', ['motivo' => 'Control anual', ...$datos]);
    }

    /** BDD-CIT-011-01 */
    public function test_el_paciente_reserva(): void
    {
        $this->reservaPaciente($this->anaUser, ['medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:00'])
            ->assertCreated()
            ->assertJsonPath('data.estado', 'confirmada')
            ->assertJsonPath('data.centro_medico', 'Centro Sur')
            ->assertJsonPath('data.medico', 'Luis Paz')
            ->assertJsonPath('data.especialidad', 'Pediatría')
            ->assertJsonPath('data.fecha', '2027-03-22')
            ->assertJsonPath('data.hora_inicio', '09:00')
            ->assertJsonPath('data.paciente', 'Ana Rojas');

        $this->assertDatabaseHas('citas', ['paciente_id' => $this->ana->id, 'estado' => 'confirmada', 'hora_fin' => '09:30', 'user_id' => $this->anaUser->id]);
    }

    /** BDD-CIT-012-01 */
    public function test_el_personal_reserva_a_nombre_del_paciente(): void
    {
        $this->actingAs($this->personal)->postJson('/api/citas', [
            'paciente_id' => $this->pedro->id, 'medico_id' => $this->luis->id, 'fecha' => '2027-03-22',
            'hora_inicio' => '10:00', 'motivo' => 'Dolor de garganta',
        ])->assertCreated()->assertJsonPath('data.paciente', 'Pedro Luna');

        $cita = Cita::firstOrFail();
        $this->assertSame($this->pedro->id, $cita->paciente_id);
        $this->assertSame($this->personal->id, $cita->user_id); // quién la registró (S-10)
    }

    public function test_el_paciente_no_reserva_para_otro(): void
    {
        $this->reservaPaciente($this->anaUser, [
            'paciente_id' => $this->pedro->id, 'medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:00',
        ])->assertStatus(422)->assertJsonValidationErrors(['paciente_id']);
    }

    /** BDD-CIT-011-03 */
    public function test_segunda_cita_el_mismo_dia_rechazada(): void
    {
        $this->citaDe($this->ana, $this->luis, '2027-03-22', '08:00');

        $this->reservaPaciente($this->anaUser, ['medico_id' => $this->raul->id, 'fecha' => '2027-03-22', 'hora_inicio' => '15:00'])
            ->assertStatus(422)->assertJsonValidationErrors(['fecha']);
        $this->actingAs($this->personal)->postJson('/api/citas', [
            'paciente_id' => $this->ana->id, 'medico_id' => $this->raul->id, 'fecha' => '2027-03-22', 'hora_inicio' => '15:00', 'motivo' => 'X',
        ])->assertStatus(422)->assertJsonValidationErrors(['fecha']);

        $this->assertSame(1, $this->confirmadasDe($this->ana, '2027-03-22'));
    }

    /** BDD-CIT-011-04 */
    public function test_citas_en_dias_distintos(): void
    {
        $this->citaDe($this->ana, $this->luis, '2027-03-22', '08:00');
        $this->reservaPaciente($this->anaUser, ['medico_id' => $this->luis->id, 'fecha' => '2027-03-29', 'hora_inicio' => '08:00'])->assertCreated();
    }

    /** BDD-CIT-011-05 */
    public function test_cita_inactiva_no_impide_reservar_ese_dia(): void
    {
        foreach ([Cita::CANCELADA, Cita::NO_ASISTIO] as $estado) {
            Cita::query()->delete();
            $this->citaDe($this->ana, $this->luis, '2027-03-22', '08:00', $estado);

            $this->reservaPaciente($this->anaUser, ['medico_id' => $this->raul->id, 'fecha' => '2027-03-22', 'hora_inicio' => '15:00'])
                ->assertCreated();
        }
    }

    /** BDD-CIT-011-06 y 011-07 (secuencial): la franja tomada se rechaza sin dejar cita. */
    public function test_franja_tomada(): void
    {
        $this->reservaPaciente($this->pedroUser, ['medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '11:00'])->assertCreated();

        $this->reservaPaciente($this->anaUser, ['medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '11:00'])
            ->assertStatus(422)->assertJsonPath('errors.hora_inicio.0', 'La franja elegida ya no está disponible. Elija otra.');

        $this->assertSame(1, Cita::where('hora_inicio', '11:00')->count());
        $this->assertSame(0, Cita::where('paciente_id', $this->ana->id)->count());
    }

    /** BDD-CIT-011-08 */
    public function test_franja_pasada_o_fuera_de_horario(): void
    {
        foreach ([['2027-03-08', '09:00'], ['2027-03-22', '12:00'], ['2027-03-23', '13:00'], ['2027-03-24', '09:00'], ['2027-03-15', '08:00']] as [$fecha, $hora]) {
            $this->reservaPaciente($this->anaUser, ['medico_id' => $this->luis->id, 'fecha' => $fecha, 'hora_inicio' => $hora])->assertStatus(422);
        }
        $this->assertDatabaseCount('citas', 0);
    }

    /** BDD-CIT-011-09 */
    public function test_catalogo_desactivado_antes_de_confirmar(): void
    {
        foreach ([$this->luis, $this->luis->especialidad, $this->luis->centroMedico] as $modelo) {
            $modelo->update(['estado' => false]);
            $this->reservaPaciente($this->anaUser, ['medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:00'])
                ->assertStatus(422)->assertJsonValidationErrors(['medico_id']);
            $modelo->update(['estado' => true]);
        }
        $this->assertDatabaseCount('citas', 0);
    }

    /** BDD-CIT-011-13: el paciente reserva sin indicar el motivo de la consulta (HU-011 RN-07). */
    public function test_el_paciente_reserva_sin_motivo(): void
    {
        $this->actingAs($this->anaUser)->postJson('/api/citas', [
            'medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:00',
        ])->assertCreated()->assertJsonPath('data.motivo', null);

        $this->actingAs($this->pedroUser)->postJson('/api/citas', [
            'medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:30', 'motivo' => '   ',
        ])->assertCreated()->assertJsonPath('data.motivo', null);

        $this->assertSame(2, Cita::whereNull('motivo')->count());
    }

    /** BDD-CIT-011-10 */
    public function test_datos_obligatorios(): void
    {
        $base = ['medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:00', 'motivo' => 'Control'];

        $this->actingAs($this->anaUser)->postJson('/api/citas', [...$base, 'hora_inicio' => ''])->assertJsonValidationErrors(['hora_inicio']);
        $this->actingAs($this->personal)->postJson('/api/citas', $base)->assertJsonValidationErrors(['paciente_id']);
        $this->actingAs($this->personal)->postJson('/api/citas', [...$base, 'paciente_id' => $this->pedro->id, 'hora_inicio' => ''])
            ->assertJsonValidationErrors(['hora_inicio']);

        $this->assertDatabaseCount('citas', 0);
    }

    /** BDD-ACC-002-01 (Reserva asistida) */
    public function test_roles_sin_acceso_a_reservar(): void
    {
        foreach ([Rol::MEDICO, Rol::ADMINISTRADOR, Rol::CONTABILIDAD] as $rol) {
            $this->actingAs($this->crearUsuario($rol))->postJson('/api/citas', [
                'paciente_id' => $this->ana->id, 'medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:00', 'motivo' => 'X',
            ])->assertForbidden();
        }
    }

    public function test_paciente_inactivo(): void
    {
        Paciente::whereKey($this->pedro->id)->update(['estado' => false]);
        $this->actingAs($this->personal)->postJson('/api/citas', [
            'paciente_id' => $this->pedro->id, 'medico_id' => $this->luis->id, 'fecha' => '2027-03-22', 'hora_inicio' => '09:00', 'motivo' => 'X',
        ])->assertStatus(422)->assertJsonValidationErrors(['paciente_id']);
    }
}
