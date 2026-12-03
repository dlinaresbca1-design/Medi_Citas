<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Si el Administrador desactiva una cuenta con sesión abierta, la siguiente
 * petición de ese usuario cierra su sesión (HU-003 RN-03, BR-008).
 */
class EnsureUsuarioActivo
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && ! $user->estado) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'message' => 'Su cuenta está desactivada. Contacte al Administrador.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
