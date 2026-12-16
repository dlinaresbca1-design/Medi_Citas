<?php

// Router para `php -S`: atiende cada petición con el reloj de prueba.
define('LARAVEL_START', microtime(true));

$app = require __DIR__.'/arranque.php';
$app->handleRequest(Illuminate\Http\Request::capture());
