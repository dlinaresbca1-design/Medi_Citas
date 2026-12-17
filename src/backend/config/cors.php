<?php

/*
 * El frontend se sirve desde el mismo origen que la API, así que no se permite
 * ningún otro. Sin este archivo, Laravel responde "Access-Control-Allow-Origin: *"
 * en api/*.
 */
return [

    'paths' => [],

    'allowed_origins' => [],

];
