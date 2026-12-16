#!/bin/sh
# Arranque del contenedor: espera la base, migra (solo el servicio web) y cachea la configuración.
set -e
: "${APP_KEY:?Falta APP_KEY (genérela con: php artisan key:generate --show)}"
: "${DB_PASSWORD:?Falta DB_PASSWORD}"

if [ "${MIGRAR:-0}" = "1" ]; then
    php artisan migrate --force --seed
fi

# La caché de configuración se genera después de sembrar y sin la contraseña
# inicial del administrador: si no, quedaría en texto plano en ese archivo.
unset ADMIN_PASSWORD
php artisan config:cache
php artisan route:cache

exec "$@"
