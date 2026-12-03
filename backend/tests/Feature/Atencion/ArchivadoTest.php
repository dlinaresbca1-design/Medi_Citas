<?php

namespace Tests\Feature\Atencion;

use App\Models\Atencion;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/** HU-025 (archivar_registros.feature). Ahora: 22/03/2027 02:00. */
class ArchivadoTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    /** @var array<string, Cita> */
    private array $c = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-22 02:00');
        $sara = $this->medico('Sara', 'Vela', $this->luis->especialidad, $this->luis->centroMedico);
        $this->horario($sara, 1, '08:00', '12:00');

        $filas = [
            'C1' => [$this->ana, $this->luis, '2026-02-22', Cita::ATENDIDA],
            'C2' => [$this->ana, $this->luis, '2026-01-10', Cita::CANCELADA],
            'C3' => [$this->pedro, $this->luis, '2026-02-05', Cita::NO_ASISTIO],
            'C4' => [$this->pedro, $sara, '2026-01-15', Cita::REPROGRAMADA],
            'C5' => [$this->ana, $this->luis, '2026-04-22', Cita::ATENDIDA],
        ];
        foreach ($filas as $id => [$paciente, $medico, $fecha, $estado]) {
            $this->c[$id] = $this->citaDirecta($paciente, $medico, $fecha, $estado);
        }
        Atencion::create(['cita_id' => $this->c['C1']->id, 'diagnostico' => 'Faringitis', 'user_id' => $this->luis->user_id]);
        Atencion::create(['cita_id' => $this->c['C5']->id, 'diagnostico' => 'Control', 'user_id' => $this->luis->user_id]);
    }

    /** Cita en cualquier fecha (sin depender del día de la semana). */
    private function citaDirecta(Paciente $p, Medico $m, string $fecha, string $estado): Cita
    {
        return Cita::create([
            'paciente_id' => $p->id, 'medico_id' => $m->id, 'especialidad_id' => $m->especialidad_id,
            'centro_medico_id' => $m->centro_medico_id, 'horario_atencion_id' => $m->horarios()->first()->id,
            'fecha' => $fecha, 'hora_inicio' => '09:00', 'hora_fin' => '09:30', 'motivo' => 'Control',
            'estado' => $estado, 'user_id' => $this->personal->id,
        ]);
    }

    /** BDD-ATH-025-01 y 025-02 */
    public function test_ejecutar_el_archivado(): void
    {
        $antes = DB::table('citas')->where('id', $this->c['C1']->id)->first();
        $atencionAntes = DB::table('atenciones')->where('cita_id', $this->c['C1']->id)->first();

        $this->artisan('citas:archivar')->assertSuccessful();

        foreach (['C1', 'C2', 'C3', 'C4'] as $id) {
            $this->assertNotNull($this->c[$id]->fresh()->archivado_en, "{$id} debe quedar archivada");
        }
        $this->assertNull($this->c['C5']->fresh()->archivado_en);

        // Nada se altera ni se elimina, salvo la marca de archivado.
        $despues = DB::table('citas')->where('id', $this->c['C1']->id)->first();
        foreach (['paciente_id', 'medico_id', 'centro_medico_id', 'especialidad_id', 'fecha', 'hora_inicio', 'motivo', 'estado'] as $campo) {
            $this->assertEquals($antes->$campo, $despues->$campo);
        }
        $this->assertEquals($atencionAntes, DB::table('atenciones')->where('cita_id', $this->c['C1']->id)->first());
        $this->assertDatabaseCount('citas', 5);
        $this->assertDatabaseCount('atenciones', 2);
        $this->assertTrue($this->ana->fresh()->estado);
        $this->assertTrue($this->luis->fresh()->estado);
    }

    /** BDD-ATH-025-03 */
    public function test_las_archivadas_no_aparecen_en_las_consultas(): void
    {
        $this->travelTo(now()->setDate(2026, 3, 1)); // cuando C1 aún estaba en el último año
        $this->actingAs($this->anaUser)->getJson('/api/mis-citas')->assertJsonFragment(['fecha' => '2026-02-22']);
        $this->travelBack();
        $this->ahora('2027-03-22 02:00');

        $this->artisan('citas:archivar');
        $c1 = $this->c['C1']->id;

        $this->assertNotContains($c1, $this->actingAs($this->anaUser)->getJson('/api/mis-citas')->json('data.*.id'));
        $this->assertNotContains($c1, $this->actingAs($this->anaUser)->getJson('/api/historial')->json('data.*.id'));
        $this->assertNotContains($c1, $this->actingAs($this->luis->user)->getJson("/api/historial/pacientes/{$this->ana->id}")->json('data.*.id'));
        $this->assertNotContains($c1, $this->actingAs($this->personal)->getJson('/api/citas?fecha=2026-02-22')->json('data.*.id'));
        $this->actingAs($this->luis->user)->getJson('/api/agenda?fecha=2026-02-22')->assertJsonCount(0, 'data');
        $this->actingAs($this->luis->user)->getJson("/api/agenda/citas/{$c1}/atencion")->assertNotFound();
    }

    /** BDD-ATH-025-04 */
    public function test_es_idempotente(): void
    {
        $this->artisan('citas:archivar');
        $marcas = Cita::whereNotNull('archivado_en')->pluck('archivado_en', 'id');

        $this->travel(1)->days();
        $this->artisan('citas:archivar')->expectsOutputToContain('Citas archivadas: 0');

        $this->assertEquals($marcas, Cita::whereNotNull('archivado_en')->pluck('archivado_en', 'id'));
    }

    /** BDD-ATH-025-05 */
    public function test_sin_vencidas_no_cambia_nada(): void
    {
        Atencion::whereIn('cita_id', [$this->c['C1']->id])->delete();
        Cita::whereKeyNot($this->c['C5']->id)->delete();

        $this->artisan('citas:archivar')->expectsOutputToContain('Citas archivadas: 0');
        $this->assertNull($this->c['C5']->fresh()->archivado_en);
    }

    /** BDD-ATH-025-07: no existe una función para consultar el archivo. */
    public function test_no_hay_funcion_para_consultar_el_archivo(): void
    {
        $admin = $this->crearUsuario(Rol::ADMINISTRADOR);
        $this->actingAs($admin)->getJson('/api/archivo')->assertNotFound();
        $this->actingAs($admin)->getJson('/api/citas/archivadas')->assertNotFound();
    }
}
