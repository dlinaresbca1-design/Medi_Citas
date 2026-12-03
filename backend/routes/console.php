<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * FR-025 / HU-025: archivado diario de citas con más de 1 año, de madrugada
 * (hora de la aplicación, America/La_Paz). Requiere que el servidor ejecute
 * `php artisan schedule:run` cada minuto (cron o Programador de tareas).
 */
Schedule::command('citas:archivar')->dailyAt('02:00')->withoutOverlapping();
