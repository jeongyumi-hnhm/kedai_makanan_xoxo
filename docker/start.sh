#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Sesuaikan port Apache dengan variabel PORT dari Render
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Pastikan direktori writable & symlink storage tersedia
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache
php artisan storage:link || true

# Cache konfigurasi, route, dan view memakai env production dari Render
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan migrasi & seed awal otomatis (bisa dimatikan lewat env)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_SEED:-true}" = "true" ]; then
    php artisan db:seed --force
fi

exec apache2-foreground
