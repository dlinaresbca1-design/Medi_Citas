<?php

namespace Tests\Feature\Citas;

use App\Models\Cita;
use App\Models\HorarioAtencion;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Support\Carbon;
use Tests\Feature\Catalogos\CreaCatalogos;

/**
 * Datos comunes de los escenarios de citas:
 *   Luis Paz (Pediatría, Centro Sur): lunes y martes 08:00-12:00, franjas de 30 min.
 *   Raúl Soto (Cardiología, Centro Norte): lunes 14:00-18:00.
 *   Ana Rojas (con cuenta) y Pedro Luna (con cuenta).
 * Fechas: 15/03/2027 y 22/03/2027 son lunes; 23/03/2027 es martes.
 */
trait EscenarioCitas
{
    use CreaCatalogos;

    protected Medico $luis;

    protected Medico $raul;

    protected HorarioAtencion $luisLunes;

    protected HorarioAtencion $luisMartes;

    protected HorarioAtencion $raulLunes;

    protected User $anaUser;

    protected User $pedroUser;

    protected Paciente $ana;

    protected Paciente $pedro;

    protected User $personal;

    protected function prepararEscenario(string $ahora = '2027-03-15 08:00'): void
    {
        $this->ahora($ahora);
        $this->sembrarRoles();

        $this->luis = $this->medico('Luis', 'Paz', $this->especialidad('Pediatría'), $this->centro('Centro Sur'));
        $this->raul = $this->medico('Raúl', 'Soto', $this->especialidad('Cardiología'), $this->centro('Centro Norte'));
        $this->luisLunes = $this->horario($this->luis, 1, '08:00', '12:00');
        $this->luisMartes = $this->horario($this->luis, 2, '08:00', '12:00');
        $this->raulLunes = $this->horario($this->raul, 1, '14:00', '18:00');

        [$this->anaUser, $this->ana] = $this->paciente('Ana', 'Rojas', '1234567');
        [$this->pedroUser, $this->pedro] = $this->paciente('Pedro', 'Luna', '7654321');
        $this->personal = $this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO);
    }

    protected function ahora(string $momento): void
    {
        $this->travelTo(Carbon::parse($momento, 'America/La_Paz'));
    }

    /** @return array{0: User, 1: Paciente} */
    protected function paciente(string $nombres, string $apellidos, string $documento): array
    {
        $user = $this->crearUsuario(Rol::PACIENTE, ['nombres' => $nombres, 'apellidos' => $apellidos]);
        $paciente = Paciente::create([
            'user_id' => $user->id, 'documento_identidad' => $documento, 'nombres' => $nombres, 'apellidos' => $apellidos,
        ]);

        return [$user, $paciente];
    }

    /** Crea una cita directamente (como dato previo del escenario). */
    protected function citaDe(Paciente $p, Medico $m, string $fecha, string $hora, string $estado = Cita::CONFIRMADA): Cita
    {
        $horario = HorarioAtencion::where('medico_id', $m->id)
            ->where('dia_semana', Carbon::parse($fecha)->dayOfWeekIso)->firstOrFail();
        $fin = HorarioAtencion::aHora(HorarioAtencion::aMinutos($hora) + $horario->duracion_franja_minutos);

        return Cita::create([
            'paciente_id' => $p->id, 'medico_id' => $m->id, 'especialidad_id' => $m->especialidad_id,
            'centro_medico_id' => $m->centro_medico_id, 'horario_atencion_id' => $horario->id, 'fecha' => $fecha,
            'hora_inicio' => $hora, 'hora_fin' => $fin, 'motivo' => 'Control', 'estado' => $estado, 'user_id' => $this->personal->id,
        ]);
    }

    protected function confirmadasDe(Paciente $p, string $fecha): int
    {
        return Cita::confirmadas()->where('paciente_id', $p->id)->whereDate('fecha', $fecha)->count();
    }
}
