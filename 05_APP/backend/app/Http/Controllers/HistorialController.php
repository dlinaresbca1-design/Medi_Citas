<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Rol;
use App\Services\AtencionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Historial de citas (FR-020, HU-020): citas pasadas del último año, no archivadas.
 *   - Paciente: el suyo, sin información clínica (BR-010, BR-011).
 *   - Médico: el de "sus pacientes" = pacientes con al menos una cita con él (H-11);
 *     ve la información clínica solo de las citas que él atendió (BR-011).
 *   - Administrador: el de cualquier paciente, sin información clínica.
 * Una cita Confirmada cuya hora pasó sin registrarse se muestra tal cual (H-02).
 */
class HistorialController extends Controller
{
    public function mio(Request $request): JsonResponse
    {
        $paciente = Paciente::where('user_id', $request->user()->id)->first();
        abort_if($paciente === null, 404, 'No se encontró su ficha de paciente. Acuda al personal administrativo.');

        return $this->respuesta($paciente, null);
    }

    /** Pacientes cuyo historial puede abrir el usuario (Médico: los suyos; Administrador: todos). */
    public function pacientes(Request $request): JsonResponse
    {
        $buscar = $request->validate(['buscar' => ['nullable', 'string', 'max:100']])['buscar'] ?? null;
        $medicoId = $this->medicoIdSiEsMedico($request);

        $pacientes = Paciente::query()
            ->buscar($buscar)
            ->when($medicoId !== null, fn (Builder $q) => $q->whereHas('citas', fn ($c) => $c->noArchivadas()->where('medico_id', $medicoId)))
            ->orderBy('apellidos')->orderBy('nombres')
            ->limit(50)
            ->get(['id', 'nombres', 'apellidos', 'documento_identidad']);

        return response()->json(['data' => $pacientes]);
    }

    public function dePaciente(Request $request, Paciente $paciente): JsonResponse
    {
        $medicoId = $this->medicoIdSiEsMedico($request);

        if ($medicoId !== null) {
            $esSuyo = Cita::noArchivadas()->where('paciente_id', $paciente->id)->where('medico_id', $medicoId)->exists();
            abort_unless($esSuyo, 403, 'Solo puede consultar el historial de sus pacientes.');
        }

        return $this->respuesta($paciente, $medicoId);
    }

    /** Si el usuario es Médico, el id de su ficha (o -1 si no tiene: no ve a nadie). Si no, null. */
    private function medicoIdSiEsMedico(Request $request): ?int
    {
        if (! $request->user()->tieneRol(Rol::MEDICO)) {
            return null;
        }

        return AtencionService::medicoDe($request->user())?->id ?? -1;
    }

    private function respuesta(Paciente $paciente, ?int $medicoQueConsulta): JsonResponse
    {
        $ahora = now();

        $citas = Cita::with(['medico.user', 'especialidad', 'centroMedico', 'atencion.registradaPor'])
            ->noArchivadas()
            ->where('paciente_id', $paciente->id)
            ->whereDate('fecha', '>=', $ahora->copy()->subYear()->toDateString())
            ->where(fn (Builder $q) => $q
                ->whereDate('fecha', '<', $ahora->toDateString())
                ->orWhere(fn (Builder $hoy) => $hoy->whereDate('fecha', $ahora->toDateString())
                    ->where('hora_inicio', '<', $ahora->format('H:i'))))
            ->orderByDesc('fecha')->orderByDesc('hora_inicio')
            ->get();

        return response()->json([
            'paciente' => [
                'id' => $paciente->id,
                'nombre_completo' => trim($paciente->nombres.' '.$paciente->apellidos),
                'documento_identidad' => $paciente->documento_identidad,
            ],
            'data' => $citas->map(function (Cita $c) use ($medicoQueConsulta) {
                $fila = [
                    'id' => $c->id,
                    'fecha' => $c->fecha->toDateString(),
                    'hora_inicio' => substr($c->hora_inicio, 0, 5),
                    'centro_medico' => $c->centroMedico?->nombre,
                    'medico' => $c->medico?->nombreCompleto(),
                    'especialidad' => $c->especialidad?->nombre,
                    'motivo' => $c->motivo,
                    'estado' => $c->estado,
                    'estado_texto' => Cita::ESTADOS[$c->estado] ?? $c->estado,
                ];

                // BR-011: la información clínica solo para el médico que atendió la cita.
                if ($medicoQueConsulta !== null && (int) $c->medico_id === $medicoQueConsulta && $c->atencion !== null) {
                    $fila['atencion'] = AtencionService::datosAtencion($c->atencion);
                }

                return $fila;
            })->values(),
            'mensaje' => $citas->isEmpty() ? 'No hay citas en el historial.' : null,
        ]);
    }
}
