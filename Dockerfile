# ==============================================================================
# Dockerfile Multi-Stage: Web POS Toko Kelontong Mandiri (Dokploy PaaS)
# Tanpa Node.js/npm/bundler - Super Ramping & Efisien untuk RAM 3 GB
# ==============================================================================

# ------------------------------------------------------------------------------
# Stage 1: Vendor Dependencies Builder
# ------------------------------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /app

# Salin definisi paket dependensi Composer terlebih dahulu untuk layer caching
COPY composer.json composer.lock ./

# Pasang hanya dependensi produksi tanpa dev tools & tanpa menjalankan skrip
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# ------------------------------------------------------------------------------
# Stage 2: Production Web Application (PHP 8.3 FPM + Nginx)
# ------------------------------------------------------------------------------
FROM serversideup/php:8.3-fpm-nginx

# Konfigurasi container produksi ringan untuk RAM 3 GB:
# - SSL_MODE=off karena terminasi HTTPS ditangani Traefik reverse proxy di Dokploy
# - PHP_OPCACHE_ENABLE=1 untuk performa tinggi tanpa overhead kompilasi ulang
ENV SSL_MODE=off \
    PHP_OPCACHE_ENABLE=1 \
    PHP_MEMORY_LIMIT=256M \
    PHP_MAX_EXECUTION_TIME=60

USER root

# Salin source code aplikasi dan dependensi vendor dari Stage 1
COPY --chown=www-data:www-data . /var/www/html
COPY --chown=www-data:www-data --from=vendor /app/vendor /var/www/html/vendor

# Siapkan direktori storage & cache yang dikecualikan oleh .dockerignore
RUN mkdir -p \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Integrasikan deploy.sh ke dalam initialization hook serversideup S6-overlay
RUN mkdir -p /etc/entrypoint.d \
    && cp /var/www/html/deploy.sh /etc/entrypoint.d/99-deploy.sh \
    && chmod +x /etc/entrypoint.d/99-deploy.sh /var/www/html/deploy.sh

# Kembalikan user ke non-root untuk keamanan
USER www-data

# Port default HTTP serversideup
EXPOSE 8080
