# MediCita: SPA compilada + API Laravel en una sola imagen, bajo el mismo dominio.

# 1. Frontend
FROM node:22-alpine AS frontend
WORKDIR /app
COPY src/frontend/ ./
RUN npm ci --no-audit --no-fund && npm run build

# 2. Dependencias de PHP, sin las de desarrollo
FROM composer:2 AS dependencias
WORKDIR /app
COPY src/backend/ ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-reqs --no-scripts

# 3. Imagen final
FROM php:8.4-apache
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libzip-dev curl \
    && docker-php-ext-install pdo_pgsql zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/* \
    && sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo 'expose_php = Off' > "$PHP_INI_DIR/conf.d/medicita.ini"

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/arranque.sh /usr/local/bin/arranque

WORKDIR /var/www/html
COPY --from=dependencias /app ./
COPY --from=frontend /app/dist/spa/ ./public/
RUN rm -rf public/.htaccess tests && php artisan package:discover --ansi \
    && chown -R www-data:www-data storage bootstrap/cache

# Sin privilegios: por eso Apache escucha en el 8080.
USER www-data
EXPOSE 8080
HEALTHCHECK --interval=15s --timeout=5s --start-period=40s CMD curl -fsS http://127.0.0.1:8080/up || exit 1
ENTRYPOINT ["arranque"]
CMD ["apache2-foreground"]
