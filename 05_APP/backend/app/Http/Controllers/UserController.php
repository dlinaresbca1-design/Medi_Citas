<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarUsuarioRequest;
use App\Models\Medico;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Gestión de usuarios internos por el Administrador (FR-003, HU-003).
 * No existe eliminación: los usuarios se desactivan y reactivan (BR-008).
 */
class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'rol_id' => ['nullable', 'integer'],
            'estado' => ['nullable', Rule::in(['activo', 'inactivo'])],
            'por_pagina' => ['nullable', 'integer', 'min:5', 'max:100'],
            'pagina' => ['nullable', 'integer', 'min:1'],
        ]);

        $usuarios = User::query()
            ->with('rol')
            ->internos()
            ->when($filtros['buscar'] ?? null, function ($q, string $texto) {
                $like = '%'.mb_strtolower($texto).'%';
                $q->where(fn ($w) => $w
                    ->whereRaw('LOWER(nombres) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(apellidos) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(username) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$like]));
            })
            ->when($filtros['rol_id'] ?? null, fn ($q, $rolId) => $q->where('rol_id', $rolId))
            ->when($filtros['estado'] ?? null, fn ($q, $estado) => $q->where('estado', $estado === 'activo'))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate($filtros['por_pagina'] ?? 10, ['*'], 'pagina', $filtros['pagina'] ?? 1);

        return response()->json([
            'data' => $usuarios->getCollection()->map(fn (User $u) => $this->datos($u))->values(),
            'total' => $usuarios->total(),
            'pagina' => $usuarios->currentPage(),
            'por_pagina' => $usuarios->perPage(),
        ]);
    }

    public function show(User $usuario): JsonResponse
    {
        $this->asegurarInterno($usuario);

        return response()->json(['data' => $this->datos($usuario->load('rol'))]);
    }

    public function store(GuardarUsuarioRequest $request): JsonResponse
    {
        $usuario = User::create([...$request->validated(), 'estado' => true]);

        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'data' => $this->datos($usuario->load('rol')),
        ], 201);
    }

    public function update(GuardarUsuarioRequest $request, User $usuario): JsonResponse
    {
        $this->asegurarInterno($usuario);
        $datos = $request->validated();
        $esUnoMismo = $request->user()->is($usuario);
        $cambiaRol = (int) $datos['rol_id'] !== (int) $usuario->rol_id;

        if ($cambiaRol && $esUnoMismo) {
            throw ValidationException::withMessages(['rol_id' => 'No puede cambiar su propio rol.']);
        }
        if ($cambiaRol && Medico::where('user_id', $usuario->id)->exists()) {
            throw ValidationException::withMessages([
                'rol_id' => 'Este usuario está asociado a un médico: no se puede cambiar su rol.',
            ]);
        }
        if ($cambiaRol && $usuario->esUltimoAdministradorActivo()) {
            throw ValidationException::withMessages([
                'rol_id' => 'No se puede quitar el rol al único Administrador activo.',
            ]);
        }

        $cambiaPassword = filled($datos['password'] ?? null);
        if (! $cambiaPassword) {
            unset($datos['password']);
        }

        $usuario->fill($datos)->save();

        // Con un rol o una contraseña nuevos, las sesiones abiertas se cierran.
        if ($cambiaRol || $cambiaPassword) {
            $usuario->cerrarSesiones($esUnoMismo ? $request->session()->getId() : null);
        }

        return response()->json([
            'message' => 'Usuario actualizado correctamente.',
            'data' => $this->datos($usuario->load('rol')),
        ]);
    }

    /** Activar o desactivar (HU-003 CA-06, CA-07). */
    public function cambiarEstado(Request $request, User $usuario): JsonResponse
    {
        $this->asegurarInterno($usuario);
        $estado = $request->validate(['estado' => ['required', 'boolean']])['estado'];
        $estado = filter_var($estado, FILTER_VALIDATE_BOOLEAN);

        if (! $estado) {
            if ($request->user()->is($usuario)) {
                throw ValidationException::withMessages(['estado' => 'No puede desactivar su propia cuenta.']);
            }
            if ($usuario->esUltimoAdministradorActivo()) {
                throw ValidationException::withMessages([
                    'estado' => 'No se puede desactivar al único Administrador activo.',
                ]);
            }
        }

        $usuario->estado = $estado;
        $usuario->save();

        if (! $estado) {
            $usuario->cerrarSesiones();
        }

        return response()->json([
            'message' => $estado ? 'Usuario activado.' : 'Usuario desactivado.',
            'data' => $this->datos($usuario->load('rol')),
        ]);
    }

    private function asegurarInterno(User $usuario): void
    {
        abort_if($usuario->tieneRol(Rol::PACIENTE), 404, 'Usuario no encontrado.');
    }

    private function datos(User $u): array
    {
        return [
            'id' => $u->id,
            'nombres' => $u->nombres,
            'apellidos' => $u->apellidos,
            'email' => $u->email,
            'telefono' => $u->telefono,
            'username' => $u->username,
            'rol_id' => $u->rol_id,
            'rol' => $u->rol?->nombre,
            'estado' => $u->estado,
            'creado' => $u->created_at?->toIso8601String(),
            'actualizado' => $u->updated_at?->toIso8601String(),
        ];
    }
}
