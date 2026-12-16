<?php

/*
 * Proxies cuya cabecera X-Forwarded-For se acepta para conocer la IP del
 * visitante (de ella dependen los límites de HU-001). TRUSTED_PROXIES es una
 * lista de IP o redes CIDR separadas por comas; vacía = ninguno.
 *
 * La lista vacía se guarda como [] y no como null: con null, Laravel confía en
 * cualquiera si el Host termina en .on-forge.com o .on-vapor.com.
 */
$proxies = array_values(array_filter(array_map('trim', explode(',', (string) env('TRUSTED_PROXIES', ''))), 'strlen'));

foreach ($proxies as $proxy) {
    [$ip, $prefijo] = explode('/', $proxy, 2) + [1 => null];
    $maximo = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? 32 : 128;

    // Rechaza "*", "0.0.0.0/0" y similares: cualquiera podría elegir su IP.
    if (! filter_var($ip, FILTER_VALIDATE_IP)
        || ($prefijo !== null && ! filter_var($prefijo, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => $maximo]]))) {
        throw new InvalidArgumentException('TRUSTED_PROXIES solo admite IP o redes CIDR concretas, separadas por comas; "*" no está permitido.');
    }
}

return [

    'proxies' => $proxies,

];
