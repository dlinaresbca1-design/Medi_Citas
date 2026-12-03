<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\JsonResponse;

/** Roles asignables a usuarios internos (HU-003). */
class RolController extends Controller
{
    public function index(): JsonResponse
    {
        $roles = Rol::query()
            ->where('nombre', '!=', Rol::PACIENTE)
            ->orderBy('id')
            ->get(['id', 'nombre', 'descripcion']);

        return response()->json(['data' => $roles]);
    }
}
