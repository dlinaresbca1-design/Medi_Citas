<?php

namespace App\Http\Controllers;

use App\Http\Requests\CuentaPacienteRequest;
use App\Http\Requests\PacienteRequest;
use App\Models\Paciente;
use App\Services\PacienteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Registro, búsqueda y edición asistidos de pacientes por el Personal
 * administrativo (FR-005, HU-005). Solo datos personales y de contacto
 * (BR-006). No hay eliminación ni desactivación (BR-008, H-20).
 */
class PacienteController extends Controller
{
    public function __construct(private PacienteService $servicio) {}

    public function index(Request $request): JsonResponse
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'por_pagina' => ['nullable', 'integer', 'min:5', 'max:100'],
            'pagina' => ['nullable', 'integer', 'min:1'],
        ]);

        $pacientes = Paciente::query()
            ->with('user')
            ->buscar($filtros['buscar'] ?? null)
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate($filtros['por_pagina'] ?? 10, ['*'], 'pagina', $filtros['pagina'] ?? 1);

        return response()->json([
            'data' => $pacientes->getCollection()->map(fn (Paciente $p) => PacienteService::datos($p))->values(),
            'total' => $pacientes->total(),
            'pagina' => $pacientes->currentPage(),
            'por_pagina' => $pacientes->perPage(),
        ]);
    }

    public function show(Paciente $paciente): JsonResponse
    {
        return response()->json(['data' => PacienteService::datos($paciente->load('user'))]);
    }

    public function store(PacienteRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $cuenta = ($datos['crear_cuenta'] ?? false)
            ? ['username' => $datos['username'], 'password' => $datos['password']]
            : null;

        $paciente = $this->servicio->registrar($datos, $cuenta);

        return response()->json([
            'message' => $cuenta ? 'Paciente registrado con su cuenta.' : 'Paciente registrado.',
            'data' => PacienteService::datos($paciente),
        ], 201);
    }

    public function update(PacienteRequest $request, Paciente $paciente): JsonResponse
    {
        $paciente = $this->servicio->actualizar($paciente->load('user'), $request->validated());

        return response()->json([
            'message' => 'Datos del paciente actualizados.',
            'data' => PacienteService::datos($paciente),
        ]);
    }

    /** Crea la cuenta de un paciente registrado sin cuenta (resuelve H-06). */
    public function crearCuenta(CuentaPacienteRequest $request, Paciente $paciente): JsonResponse
    {
        if ($paciente->tieneCuenta()) {
            throw ValidationException::withMessages(['username' => 'Este paciente ya tiene una cuenta.']);
        }

        $paciente = $this->servicio->crearCuentaPara($paciente, $request->validated());

        return response()->json([
            'message' => 'Cuenta creada. El paciente ya puede iniciar sesión.',
            'data' => PacienteService::datos($paciente),
        ], 201);
    }
}
