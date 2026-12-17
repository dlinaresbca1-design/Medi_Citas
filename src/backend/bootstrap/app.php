<?php

use App\Http\Middleware\CabecerasSeguridad;
use App\Http\Middleware\EnsureRol;
use App\Http\Middleware\EnsureUsuarioActivo;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(CabecerasSeguridad::class);

        // Los proxies de confianza están en config/trustedproxy.php. De ellos solo se
        // acepta la IP del visitante y si llegó por HTTPS, no el nombre del servidor.
        $middleware->trustProxies(headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO);

        $middleware->alias([
            'rol' => EnsureRol::class,
            'activo' => EnsureUsuarioActivo::class,
        ]);

        // La API no redirige: el frontend recibe 401 y muestra su propio login.
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('api/*') ? null : '/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Errores de /api siempre en JSON (401, 403, 404, 419, 422, 429...).
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson()
        );

        // Límite de peticiones (throttle): aviso en español con los minutos de espera.
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $minutos = max(1, (int) ceil(($e->getHeaders()['Retry-After'] ?? 60) / 60));

            return response()->json([
                'message' => "Demasiados intentos. Espere {$minutos} minuto(s) antes de volver a intentar.",
            ], 429, $e->getHeaders());
        });
    })->create();
