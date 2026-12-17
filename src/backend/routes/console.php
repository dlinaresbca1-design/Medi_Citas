<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * RF-25 / HU-025: archivado diario de citas con más de 1 año, de madrugada
 * (hora de la aplicación, America/La_Paz). Requiere que el servidor ejecute
 * `php artisan schedule:run` cada minuto (cron o Programador de tareas).
 */
Schedule::command('citas:archivar')->dailyAt('02:00')->withoutOverlapping();

/*
 * RF-26: recordatorio por correo de las citas confirmadas de mañana. A las
 * 18:00 el paciente todavía puede cancelar con más de 2 horas de anticipación
 * (BR-003) y liberar la franja para la lista de espera (RF-27).
 */
Schedule::command('citas:recordar')->dailyAt('18:00')->withoutOverlapping();

/*
 * HU-001: los contadores de intentos fallidos quedan en la tabla cache.
 */
Schedule::command('cache:limpiar-vencida')->dailyAt('03:00')->withoutOverlapping();
