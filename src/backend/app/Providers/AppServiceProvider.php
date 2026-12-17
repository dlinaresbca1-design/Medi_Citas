<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Peticiones por minuto y por IP de las rutas públicas (throttle:<nombre>).
     * login y captcha son altos porque todo un centro médico sale por la misma
     * IP; las contraseñas las limita LimiteContrasenas por cuenta.
     */
    public const PETICIONES_POR_MINUTO = [
        'captcha' => 120,
        'login' => 120,
        'registro' => 10,
        'password-solicitar' => 5,
        'password-restablecer' => 10,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        // SESSION_SECURE_COOKIE vacía o "null" no debe desactivar la protección (RNF-04).
        if ($this->app->isProduction() && in_array(config('session.secure'), [null, ''], true)) {
            config(['session.secure' => true]);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Siempre por IP: sin esto, Laravel cuenta por usuario cuando hay sesión
        // y cada sesión abierta tendría su propio límite.
        foreach (self::PETICIONES_POR_MINUTO as $ruta => $maximo) {
            RateLimiter::for($ruta, fn (Request $request) => Limit::perMinute($maximo)->by($request->ip()));
        }
    }
}
