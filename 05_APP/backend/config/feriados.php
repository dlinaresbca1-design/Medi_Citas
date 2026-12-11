<?php

/*
 * Calendario de feriados de Bolivia (RF-29, HU-029). En un feriado no se
 * reservan ni reprograman citas: el centro está cerrado (BR-014).
 *
 * Los feriados nacionales del DS 2750 y su traslado al lunes (DS 5483) se
 * calculan en App\Services\FeriadoService. Los cambios que el Gobierno
 * decreta cada año (feriados adicionales o traslados) los registra el
 * Administrador en la pantalla "Feriados" (tabla feriados).
 */
return [

    // Departamento de los centros médicos: agrega su efeméride departamental.
    // null = solo feriados nacionales.
    'departamento' => env('FERIADOS_DEPARTAMENTO', 'La Paz'),

    // Efemérides departamentales (mes, día). Se trasladan al lunes si caen en
    // domingo (DS 5483, artículo 3).
    'efemerides' => [
        'Chuquisaca' => [5, 25],
        'La Paz' => [7, 16],
        'Cochabamba' => [9, 14],
        'Oruro' => [2, 10],
        'Potosí' => [11, 10],
        'Tarija' => [4, 15],
        'Santa Cruz' => [9, 24],
        'Beni' => [11, 18],
        'Pando' => [9, 24],
    ],
];
