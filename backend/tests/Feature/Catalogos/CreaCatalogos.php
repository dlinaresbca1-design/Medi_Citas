<?php

namespace Tests\Feature\Catalogos;

use App\Models\CentroMedico;
use App\Models\Cita;
use App\Models\Especialidad;
use App\Models\HorarioAtencion;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Rol;
use App\Models\User;
use Tests\Feature\AccesoUsuarios\CreaUsuarios;

trait CreaCatalogos
{
    use CreaUsuarios;

    protected function centro(string $nombre = 'Centro Sur', array $datos = []): CentroMedico
    {
        return CentroMedico::create(['nombre' => $nombre, 'estado' => true, ...$datos]);
    }

    protected function especialidad(string $nombre = 'Pediatría', array $datos = []): Especialidad
    {
        return Especialidad::create(['nombre' => $nombre, 'estado' => true, ...$datos]);
    }

    protected function medico(string $nombres, string $apellidos, Especialidad $esp, CentroMedico $centro, array $datos = []): Medico
    {
        $user = $this->crearUsuario(Rol::MEDICO, ['nombres' => $nombres, 'apellidos' => $apellidos]);

        return Medico::create([
            'user_id' => $user->id, 'especialidad_id' => $esp->id, 'centro_medico_id' => $centro->id, 'estado' => true, ...$datos,
        ]);
    }

    protected function horario(Medico $m, int $dia, string $inicio, string $fin, int $duracion = 30): HorarioAtencion
    {
        return HorarioAtencion::create([
            'medico_id' => $m->id, 'dia_semana' => $dia, 'hora_inicio' => $inicio, 'hora_fin' => $fin,
            'duracion_franja_minutos' => $duracion, 'estado' => true,
        ]);
    }

    protected function cita(Medico $m, HorarioAtencion $h, string $fecha, string $inicio, string $fin, string $estado = Cita::CONFIRMADA): Cita
    {
        static $doc = 1000000;
        $paciente = Paciente::create(['documento_identidad' => (string) $doc++, 'nombres' => 'Ana', 'apellidos' => 'Rojas']);
        $registra = User::query()->first() ?? $this->crearUsuario(Rol::PERSONAL_ADMINISTRATIVO);

        return Cita::create([
            'paciente_id' => $paciente->id, 'medico_id' => $m->id, 'especialidad_id' => $m->especialidad_id,
            'centro_medico_id' => $m->centro_medico_id, 'horario_atencion_id' => $h->id, 'fecha' => $fecha,
            'hora_inicio' => $inicio, 'hora_fin' => $fin, 'motivo' => 'Control', 'estado' => $estado, 'user_id' => $registra->id,
        ]);
    }
}
