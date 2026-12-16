<?php

/*
 * Arranque de MediCita SOLO para pruebas (BDD, E2E, carga y DAST).
 *
 * Permite fijar el reloj de la aplicación sin tocar su código: el valor llega
 * en la cabecera X-Reloj-Prueba (servidor) o en la variable RELOJ_PRUEBA
 * (consola). Está fuera de src: la imagen de producción no lo contiene, y
 * además se niega a funcionar si APP_ENV no es "testing".
 */

use Carbon\Carbon;

$raiz = dirname(__DIR__, 2).'/src/backend';

if (getenv('APP_ENV') !== 'testing') {
    fwrite(fopen('php://stderr', 'w'), "arranque.php solo funciona con APP_ENV=testing\n");
    exit(1);
}

require $raiz.'/vendor/autoload.php';

$app = require $raiz.'/bootstrap/app.php';

$reloj = $_SERVER['HTTP_X_RELOJ_PRUEBA'] ?? (getenv('RELOJ_PRUEBA') ?: null);
if ($reloj) {
    Carbon::setTestNow(Carbon::parse($reloj, 'America/La_Paz'));
}

return $app;
