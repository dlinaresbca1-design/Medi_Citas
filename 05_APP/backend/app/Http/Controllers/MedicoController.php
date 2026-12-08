<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicoRequest;
use App\Models\Cita;
use App\Models\Medico;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Gestión de médicos por el Administrador (FR-008, HU-008). Sin eliminación (BR-008). */
class MedicoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->validate([
            'centro_medico_id' => ['nullable', 'integer'],
            'especialidad_id' => ['nullable', 'integer'],
            'estado' => ['nullable', Rule::in(['activo', 'inactivo'])],
        ]);

        $medicos = Medico::with(['user', 'especialidad', 'centroMedico'])
            ->when($filtros['centro_medico_id'] ?? null, fn ($q, $id) => $q->where('centro_medico_id', $id))
            ->when($filtros['especialidad_id'] ?? null, fn ($q, $id) => $q->where('especialidad_id', $id))
            ->when($filtros['estado'] ?? null, fn ($q, $e) => $q->where('estado', $e === 'activo'))
            ->get()
            ->sortBy(fn (Medico $m) => mb_strtolower($m->user->apellidos.' '.$m->user->nombres))
            ->values();

        return response()->json(['data' => $medicos->map(fn ($m) => self::datos($m))]);
    }

    /** Usuarios con rol Médico, activos y aún sin médico asociado (para el formulario). */
    public function usuariosDisponibles(): JsonResponse
    {
        $usuarios = User::query()
            ->where('estado', true)
            ->whereHas('rol', fn ($q) => $q->where('nombre', Rol::MEDICO))
            ->whereNotIn('id', Medico::select('user_id'))
            ->orderBy('apellidos')->orderBy('nombres')
            ->get(['id', 'nombres', 'apellidos', 'username', 'telefono']);

        return response()->json(['data' => $usuarios]);
    }

    public function store(MedicoRequest $request): JsonResponse
    {
        $datos = $request->validated();

        $medico = DB::transaction(function () use ($datos) {
            $medico = Medico::create([
                'user_id' => $datos['user_id'],
                'especialidad_id' => $datos['especialidad_id'],
                'centro_medico_id' => $datos['centro_medico_id'],
                'estado' => true,
            ]);
            if (array_key_exists('telefono', $datos)) {
                $medico->user->update(['telefono' => $datos['telefono']]);
            }

            return $medico;
        });

        return response()->json(['message' => 'Médico registrado.', 'data' => self::datos($medico->fresh(['user', 'especialidad', 'centroMedico']))], 201);
    }

    public function update(MedicoRequest $request, Medico $medico): JsonResponse
    {
        $datos = $request->validated();

        $cambiaEspecialidad = (int) $datos['especialidad_id'] !== (int) $medico->especialidad_id;
        if ($cambiaEspecialidad && Cita::confirmadasFuturas()->where('medico_id', $medico->id)->exists()) {
            throw ValidationException::withMessages([
                'especialidad_id' => 'El médico tiene citas confirmadas futuras: no se puede cambiar su especialidad hasta que se atiendan o cancelen.',
            ]);
        }

        DB::transaction(function () use ($medico, $datos) {
            $medico->update(['especialidad_id' => $datos['especialidad_id']]);
            if (array_key_exists('telefono', $datos)) {
                $medico->user->update(['telefono' => $datos['telefono']]);
            }
        });

        return response()->json(['message' => 'Médico actualizado.', 'data' => self::datos($medico->fresh(['user', 'especialidad', 'centroMedico']))]);
    }

    public function cambiarEstado(Request $request, Medico $medico): JsonResponse
    {
        $estado = filter_var($request->validate(['estado' => ['required', 'boolean']])['estado'], FILTER_VALIDATE_BOOLEAN);
        $medico->update(['estado' => $estado]);

        $pendientes = $estado ? 0 : Cita::confirmadasFuturas()->where('medico_id', $medico->id)->count();

        return response()->json([
            'message' => $estado ? 'Médico activado.' : 'Médico desactivado: ya no se ofrece para nuevas reservas.',
            'citas_confirmadas_futuras' => $pendientes,
            'data' => self::datos($medico->load(['user', 'especialidad', 'centroMedico'])),
        ]);
    }

    public static function datos(Medico $m): array
    {
        return [
            'id' => $m->id,
            'user_id' => $m->user_id,
            'nombres' => $m->user?->nombres,
            'apellidos' => $m->user?->apellidos,
            'nombre_completo' => $m->nombreCompleto(),
            'username' => $m->user?->username,
            'telefono' => $m->user?->telefono,
            'especialidad_id' => $m->especialidad_id,
            'especialidad' => $m->especialidad?->nombre,
            'centro_medico_id' => $m->centro_medico_id,
            'centro_medico' => $m->centroMedico?->nombre,
            'estado' => $m->estado,
        ];
    }
}
