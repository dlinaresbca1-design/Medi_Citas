<?php

// Equivale a `php artisan ...`, con el reloj de prueba.
define('LARAVEL_START', microtime(true));

$app = require __DIR__.'/arranque.php';
exit($app->handleCommand(new Symfony\Component\Console\Input\ArgvInput));
