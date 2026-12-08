<?php

namespace Tests\Feature\Reportes;

use App\Models\Atencion;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Citas\EscenarioCitas;
use Tests\TestCase;

/** HU-021, HU-022 y HU-023 (reportes.feature). Ahora: 31/03/2027 18:00. */
class ReportesTest extends TestCase
{
    use EscenarioCitas, RefreshDatabase;

    private Medico $sara;

    private User $admin;

    private User $contabilidad;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararEscenario('2027-03-31 18:00');
        $this->sara = $this->medico('Sara', 'Vela', $this->especialidad('Dermatología'), $this->raul->centroMedico); // Centro Norte
        $this->horario($this->sara, 1, '08:00', '12:00');
        $this->admin = $this->crearUsuario(Rol::ADMINISTRADOR, ['nombres' => 'Admin', 'apellidos' => 'General']);
        $this->contabilidad = $this->crearUsuario(Rol::CONTABILIDAD, ['nombres' => 'Carla', 'apellidos' => 'Ríos']);

        $rosa = $this->paciente('Rosa', 'Quispe', '2000002')[1];
        $juan = $this->paciente('Juan', 'Mamani', '2000003')[1];
        $eva = $this->paciente('Eva', 'Torrez', '2000004')[1];
        $lucia = $this->paciente('Lucía', 'Cruz', '2000005')[1];

        $this->citaReporte($this->ana, $this->luis, '2027-03-01', '08:00', Cita::ATENDIDA);
        $this->citaReporte($this->ana, $this->luis, '2027-03-03', '08:00', Cita::ATENDIDA);
        $this->citaReporte($this->pedro, $this->luis, '2027-03-01', '08:30', Cita::ATENDIDA);
        $this->citaReporte($rosa, $this->sara, '2027-03-01', '09:00', Cita::ATENDIDA);
        $this->citaReporte($juan, $this->sara, '2027-03-02', '09:00', Cita::CANCELADA);
        $this->citaReporte($eva, $this->luis, '2027-03-02', '10:00', Cita::NO_ASISTIO);
        $this->citaReporte($lucia, $this->sara, '2027-03-15', '09:00', Cita::ATENDIDA);
    }

    private function citaReporte(Paciente $p, Medico $m, string $fecha, string $hora, string $estado): Cita
    {
        $cita = Cita::create([
            'paciente_id' => $p->id, 'medico_id' => $m->id, 'especialidad_id' => $m->especialidad_id,
            'centro_medico_id' => $m->centro_medico_id, 'horario_atencion_id' => $m->horarios()->first()->id,
            'fecha' => $fecha, 'hora_inicio' => $hora, 'hora_fin' => '23:00', 'motivo' => 'Control', 'estado' => $estado,
            'user_id' => $this->personal->id,
        ]);
        if ($estado === Cita::ATENDIDA) {
            Atencion::create(['cita_id' => $cita->id, 'diagnostico' => 'DiagnosticoSecreto', 'receta' => 'RecetaSecreta', 'user_id' => $m->user_id]);
        }

        return $cita;
    }

    private function reporteCitas(User $u, array $filtros)
    {
        return $this->actingAs($u)->getJson('/api/reportes/citas?'.http_build_query($filtros));
    }

    private function cantidad($resp, string $clave): int
    {
        return collect($resp->json('resumen'))->firstWhere('clave', $clave)['cantidad'];
    }

    /** BDD-REP-021-01 */
    public function test_reporte_por_rango(): void
    {
        $r = $this->reporteCitas($this->contabilidad, ['desde' => '2027-03-01', 'hasta' => '2027-03-07'])->assertOk()->assertJsonPath('total', 6);

        $this->assertSame(4, $this->cantidad($r, 'atendidas'));
        $this->assertSame(1, $this->cantidad($r, 'canceladas'));
        $this->assertSame(1, $this->cantidad($r, 'no_asistidas'));
        $this->assertCount(6, $r->json('filas'));
    }

    /** BDD-REP-021-02 */
    public function test_reporte_con_filtros(): void
    {
        $base = ['desde' => '2027-03-01', 'hasta' => '2027-03-31'];
        $norte = $this->sara->centro_medico_id;
        $sur = $this->luis->centro_medico_id;

        $this->reporteCitas($this->admin, [...$base, 'centro_medico_id' => $norte])->assertJsonPath('total', 3);
        $this->reporteCitas($this->admin, [...$base, 'medico_id' => $this->luis->id])->assertJsonPath('total', 4);
        $this->reporteCitas($this->admin, [...$base, 'especialidad_id' => $this->sara->especialidad_id])->assertJsonPath('total', 3);
        $this->reporteCitas($this->admin, [...$base, 'estado' => 'atendida'])->assertJsonPath('total', 5);
        $this->reporteCitas($this->admin, [...$base, 'centro_medico_id' => $sur, 'estado' => 'atendida'])->assertJsonPath('total', 3);
    }

    /** H-01: programadas y pendientes. */
    public function test_categorias_programadas_y_pendientes(): void
    {
        $this->citaReporte($this->ana, $this->luis, '2027-03-31', '08:00', Cita::CONFIRMADA); // pasó sin registrar
        $this->citaReporte($this->pedro, $this->luis, '2027-04-05', '08:00', Cita::CONFIRMADA); // futura

        $r = $this->reporteCitas($this->admin, ['desde' => '2027-03-01', 'hasta' => '2027-04-30']);
        $this->assertSame(1, $this->cantidad($r, 'pendientes'));
        $this->assertSame(1, $this->cantidad($r, 'programadas'));
    }

    /** BDD-REP-021-03 */
    public function test_rango_sin_citas(): void
    {
        $r = $this->reporteCitas($this->contabilidad, ['desde' => '2027-02-01', 'hasta' => '2027-02-28'])->assertOk()->assertJsonPath('total', 0);
        $this->assertSame(0, array_sum(array_column($r->json('resumen'), 'cantidad')));
    }

    /** BDD-REP-021-04 */
    public function test_rango_invalido(): void
    {
        $this->reporteCitas($this->contabilidad, ['desde' => '2027-03-31', 'hasta' => '2027-03-01'])
            ->assertStatus(422)->assertJsonValidationErrors(['hasta']);
    }

    /** BDD-REP-022-01 */
    public function test_atendidos_diario(): void
    {
        $r = $this->actingAs($this->admin)->getJson('/api/reportes/atendidos?periodo=dia&fecha=2027-03-01')->assertOk()->assertJsonPath('total', 3);
        $centros = collect($r->json('por_centro'))->pluck('pacientes', 'centro_medico');
        $this->assertSame(2, $centros['Centro Sur']);
        $this->assertSame(1, $centros['Centro Norte']);
    }

    /** BDD-REP-022-02 */
    public function test_doce_citas_de_once_pacientes(): void
    {
        $pacientes = [];
        for ($i = 0; $i < 11; $i++) {
            $pacientes[] = $this->paciente('P'.$i, 'Prueba', (string) (3000000 + $i))[1];
        }
        foreach ($pacientes as $i => $p) {
            $this->citaReporte($p, $this->luis, '2027-03-10', sprintf('%02d:00', 8 + ($i % 4)), Cita::ATENDIDA);
        }
        $this->citaReporte($pacientes[0], $this->sara, '2027-03-10', '09:00', Cita::ATENDIDA); // la cita 12, mismo paciente

        $this->actingAs($this->contabilidad)->getJson('/api/reportes/atendidos?periodo=dia&fecha=2027-03-10')->assertJsonPath('total', 11);
    }

    /** BDD-REP-022-03 */
    public function test_semanal_y_mensual_sin_duplicar(): void
    {
        $this->actingAs($this->contabilidad)->getJson('/api/reportes/atendidos?periodo=semana&fecha=2027-03-04')
            ->assertJsonPath('total', 3)->assertJsonPath('filtros.desde', '2027-03-01')->assertJsonPath('filtros.hasta', '2027-03-07');
        $this->actingAs($this->contabilidad)->getJson('/api/reportes/atendidos?periodo=mes&fecha=2027-03-20')->assertJsonPath('total', 4);
    }

    /** BDD-REP-022-04 */
    public function test_periodo_sin_atenciones(): void
    {
        $r = $this->actingAs($this->admin)->getJson('/api/reportes/atendidos?periodo=dia&fecha=2027-03-02')->assertJsonPath('total', 0);
        $this->assertSame(0, array_sum(array_column($r->json('por_centro'), 'pacientes')));
    }

    /** BDD-REP-022-05 */
    public function test_periodo_vacio_o_invalido(): void
    {
        $this->actingAs($this->admin)->getJson('/api/reportes/atendidos?periodo=dia')->assertStatus(422)->assertJsonValidationErrors(['fecha']);
        $this->actingAs($this->admin)->getJson('/api/reportes/atendidos?periodo=dia&fecha=2027-02-31')->assertStatus(422)->assertJsonValidationErrors(['fecha']);
    }

    /** BDD-REP-021-05 */
    public function test_sin_informacion_clinica(): void
    {
        $respuestas = [
            $this->reporteCitas($this->admin, ['desde' => '2027-03-01', 'hasta' => '2027-03-31'])->getContent(),
            $this->reporteCitas($this->contabilidad, ['desde' => '2027-03-01', 'hasta' => '2027-03-31'])->getContent(),
            $this->actingAs($this->contabilidad)->getJson('/api/reportes/atendidos?periodo=mes&fecha=2027-03-01')->getContent(),
            $this->actingAs($this->contabilidad)->get('/api/reportes/citas/exportar?formato=pdf&desde=2027-03-01&hasta=2027-03-31')->getContent(),
            $this->actingAs($this->admin)->get('/api/reportes/citas/exportar?formato=xlsx&desde=2027-03-01&hasta=2027-03-31')->getContent(),
        ];

        foreach ($respuestas as $contenido) {
            $this->assertStringNotContainsString('DiagnosticoSecreto', $contenido);
            $this->assertStringNotContainsString('RecetaSecreta', $contenido);
            $this->assertStringNotContainsString('diagnostico', $contenido);
        }
    }

    /** BDD-REP-023-01 */
    public function test_exportar_reporte_de_citas(): void
    {
        $sur = $this->luis->centro_medico_id;
        $filtros = ['desde' => '2027-03-01', 'hasta' => '2027-03-31', 'centro_medico_id' => $sur];
        $pantalla = $this->reporteCitas($this->contabilidad, $filtros)->json();

        $pdf = $this->actingAs($this->contabilidad)->get('/api/reportes/citas/exportar?'.http_build_query([...$filtros, 'formato' => 'pdf']))
            ->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $this->assertStringContainsString('attachment; filename="reporte-citas_20270301-20270331.pdf"', $pdf->headers->get('Content-Disposition'));
        $this->assertStringContainsString('Centro Sur', $pdf->getContent());
        $this->assertStringNotContainsString('Centro Norte', $pdf->getContent());
        $this->assertStringContainsString('01/03/2027', $pdf->getContent()); // dd/mm/aaaa

        $xlsx = $this->actingAs($this->contabilidad)->get('/api/reportes/citas/exportar?'.http_build_query([...$filtros, 'formato' => 'xlsx']))
            ->assertOk()->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $contenido = $xlsx->getContent();
        $this->assertStringStartsWith("PK\x03\x04", $contenido);
        $this->assertStringNotContainsString('Centro Norte', $contenido);
        $this->assertSame($pantalla['total'], substr_count($contenido, '>Centro Sur<'));
        $this->assertStringContainsString('<v>'.$pantalla['total'].'</v>', $contenido);

        // Exportar no cambia nada.
        $this->assertSame($pantalla, $this->reporteCitas($this->contabilidad, $filtros)->json());
    }

    /** BDD-REP-023-02 */
    public function test_exportar_pacientes_atendidos(): void
    {
        $pdf = $this->actingAs($this->admin)->get('/api/reportes/atendidos/exportar?formato=pdf&periodo=dia&fecha=2027-03-01')->assertOk()->getContent();
        $this->assertStringContainsString('(Centro Sur) Tj', $pdf);
        $this->assertStringContainsString('(2) Tj', $pdf);
        $this->assertStringContainsString('(3) Tj', $pdf);
    }

    /** BDD-REP-023-03 */
    public function test_exportar_reporte_vacio(): void
    {
        $xlsx = $this->actingAs($this->contabilidad)->get('/api/reportes/citas/exportar?formato=xlsx&desde=2027-02-01&hasta=2027-02-28')->assertOk()->getContent();
        $this->assertStringContainsString('<v>0</v>', $xlsx);
        $this->assertStringNotContainsString('>Atendida<', $xlsx);
    }

    /** BDD-REP-023-04 */
    public function test_exportar_sin_generar(): void
    {
        $this->actingAs($this->contabilidad)->getJson('/api/reportes/citas/exportar?formato=pdf')
            ->assertStatus(422)->assertJsonPath('errors.desde.0', 'Primero genere un reporte para poder exportarlo.');
    }

    /** BDD-ACC-002-01 (Reportes) */
    public function test_otros_roles_no_acceden(): void
    {
        foreach ([Rol::PACIENTE, Rol::PERSONAL_ADMINISTRATIVO, Rol::MEDICO] as $rol) {
            $u = $this->crearUsuario($rol);
            $this->actingAs($u)->getJson('/api/reportes/citas?desde=2027-03-01&hasta=2027-03-31')->assertForbidden();
            $this->actingAs($u)->getJson('/api/reportes/atendidos?periodo=dia&fecha=2027-03-01')->assertForbidden();
            $this->actingAs($u)->getJson('/api/reportes/citas/exportar?formato=pdf&desde=2027-03-01&hasta=2027-03-31')->assertForbidden();
        }
    }

    public function test_las_archivadas_no_se_incluyen(): void
    {
        Cita::whereDate('fecha', '2027-03-01')->update(['archivado_en' => now()]);
        $this->reporteCitas($this->admin, ['desde' => '2027-03-01', 'hasta' => '2027-03-31'])->assertJsonPath('total', 4);
        $this->actingAs($this->contabilidad)->getJson('/api/reportes/atendidos?periodo=dia&fecha=2027-03-01')->assertJsonPath('total', 0);
    }
}
