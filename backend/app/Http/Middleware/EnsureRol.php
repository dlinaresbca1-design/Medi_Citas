<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe una ruta a uno o más roles (FR-002, BR-005, BR-010).
 *
 * Uso: ->middleware('rol:Administrador') o 'rol:Administrador,Contabilidad'.
 * El rol se lee de la base de datos en cada petición, así un cambio de rol
 * hecho por el Administrador se aplica de inmediato.
 */
class EnsureRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $rol = $request->user()?->rol?->nombre;

        if ($rol === null || ! in_array($rol, $roles, true)) {
            return response()->json([
                'message' => 'No tiene permiso para acceder a esta función.',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
