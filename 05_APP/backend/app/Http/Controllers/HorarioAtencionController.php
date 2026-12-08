<?php

namespace App\Http\Controllers;

use App\Http\Requests\HorarioRequest;
use App\Models\Cita;
use App\Models\HorarioAtencion;
use App\Services\HorarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Gestión de horarios de atención por el Administrador (FR-009, HU-009). */
class HorarioAtencionController extends Controller
{
    public function __construct(private HorarioService $servicio) {}

    public function index(Request $request): JsonResponse
    {
        $medicoId = $request->validate(['medico_id' => ['required', 'integer']])['medico_id'];

        $horarios = HorarioAtencion::where('medico_id', $medicoId)
            ->orderBy('dia_semana')->orderBy('hora_inicio')
            ->get();

        return response()->json(['data' => $horarios->map(fn ($h) => self::datos($h))]);
    }

    public function store(HorarioRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $duracion = (int) ($datos['duracion_franja_minutos'] ?? HorarioAtencion::DURACION_POR_DEFECTO);
        $dias = array_values(array_unique(array_map('intval', $datos['dias'])));
        sort($dias);

        $this->servicio->validarRango($datos['hora_inicio'], $datos['hora_fin'], $duracion);

        // Todo o nada: si un día se solapa, no se registra ninguno.
        $creados = DB::transaction(function () use ($datos, $dias, $duracion) {
            $creados = [];
            foreach ($dias as $dia) {
                $this->servicio->validarSinSolape($datos['medico_id'], $dia, $datos['hora_inicio'], $datos['hora_fin']);
                $creados[] = HorarioAtencion::create([
                    'medico_id' => $datos['medico_id'],
                    'dia_semana' => $dia,
                    'hora_inicio' => $datos['hora_inicio'],
                    'hora_fin' => $datos['hora_fin'],
                    'duracion_franja_minutos' => $duracion,
                    'estado' => true,
                ]);
            }

            return $creados;
        });

        return response()->json([
            'message' => count($creados) === 1 ? 'Horario registrado.' : count($creados).' horarios registrados.',
            'data' => array_map(fn ($h) => self::datos($h), $creados),
        ], 201);
    }

    /** Editar un horario sin citas confirmadas futuras (HU-009 CA-07, CA-08; H-15). */
    public function update(HorarioRequest $request, HorarioAtencion $horario): JsonResponse
    {
        $datos = $request->validated();
        $duracion = (int) ($datos['duracion_franja_minutos'] ?? $horario->duracion_franja_minutos);

        $citas = Cita::confirmadasFuturas()->where('horario_atencion_id', $horario->id)->count();
        if ($citas > 0) {
            throw ValidationException::withMessages([
                'hora_inicio' => "Este horario tiene {$citas} cita(s) confirmada(s) futura(s); no se puede modificar hasta que se atiendan, cancelen o reprogramen.",
            ]);
        }

        $this->servicio->validarRango($datos['hora_inicio'], $datos['hora_fin'], $duracion);
        if ($horario->estado) {
            $this->servicio->validarSinSolape($horario->medico_id, (int) $datos['dia_semana'], $datos['hora_inicio'], $datos['hora_fin'], $horario->id);
        }

        $horario->update([
            'dia_semana' => $datos['dia_semana'],
            'hora_inicio' => $datos['hora_inicio'],
            'hora_fin' => $datos['hora_fin'],
            'duracion_franja_minutos' => $duracion,
        ]);

        return response()->json(['message' => 'Horario actualizado.', 'data' => self::datos($horario)]);
    }

    /** Activar o desactivar. Las citas ya reservadas se conservan (BR-008). */
    public function cambiarEstado(Request $request, HorarioAtencion $horario): JsonResponse
    {
        $estado = filter_var($request->validate(['estado' => ['required', 'boolean']])['estado'], FILTER_VALIDATE_BOOLEAN);

        if ($estado && ! $horario->estado) {
            $this->servicio->validarSinSolape($horario->medico_id, $horario->dia_semana, $horario->hora_inicio, $horario->hora_fin, $horario->id);
        }

        $horario->update(['estado' => $estado]);
        $pendientes = $estado ? 0 : Cita::confirmadasFuturas()->where('horario_atencion_id', $horario->id)->count();

        return response()->json([
            'message' => $estado ? 'Horario activado.' : 'Horario desactivado: ya no genera franjas.',
            'citas_confirmadas_futuras' => $pendientes,
            'data' => self::datos($horario),
        ]);
    }

    public static function datos(HorarioAtencion $h): array
    {
        return [
            'id' => $h->id,
            'medico_id' => $h->medico_id,
            'dia_semana' => $h->dia_semana,
            'dia' => HorarioAtencion::DIAS[$h->dia_semana] ?? null,
            'hora_inicio' => substr($h->hora_inicio, 0, 5),
            'hora_fin' => substr($h->hora_fin, 0, 5),
            'duracion_franja_minutos' => $h->duracion_franja_minutos,
            'estado' => $h->estado,
            'franjas' => array_column($h->franjas(), 'inicio'),
        ];
    }
}
