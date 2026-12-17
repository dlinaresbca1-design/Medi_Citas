<?php

/*
 * Administrador inicial (SRS 6.2, HU-003, RNF-03). Solo lo usa
 * AdministradorSeeder cuando el sistema todavía no tiene ningún
 * Administrador. Sin valores por defecto: se definen en el .env.
 */
return [
    'username' => env('ADMIN_USERNAME'),
    'nombres' => env('ADMIN_NOMBRES'),
    'apellidos' => env('ADMIN_APELLIDOS'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
