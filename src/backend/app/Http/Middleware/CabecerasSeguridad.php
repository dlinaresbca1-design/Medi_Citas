<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeceras de seguridad de todas las respuestas, también las de error (HU-001).
 * Las de /api no se guardan en ninguna caché: pueden llevar datos personales o
 * clínicos de quien tiene la sesión.
 */
class CabecerasSeguridad
{
    public function handle(Request $request, Closure $next): Response
    {
        $respuesta = $next($request);

        $respuesta->headers->set('X-Content-Type-Options', 'nosniff');
        $respuesta->headers->set('X-Frame-Options', 'DENY');
        $respuesta->headers->set('Referrer-Policy', 'no-referrer');

        if ($request->is('api/*')) {
            $respuesta->headers->set('Cache-Control', 'no-store, private');
        }

        // La agrega PHP (expose_php), no Laravel: no está en $respuesta.
        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }

        return $respuesta;
    }
}
