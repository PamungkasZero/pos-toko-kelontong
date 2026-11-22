#!/usr/bin/env bash
set -e

echo "=== Memulai Deployment Toko Kelontong Mandiri ==="

cd /var/www/html || exit 1

# Pastikan direktori framework storage & cache tersedia dan writable
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Jalankan migrasi database di Dokploy
echo "Menjalankan migrasi database..."
php artisan migrate --force

# Optimalisasi performa untuk container Dokploy (RAM 3 GB)
echo "Mengoptimalkan cache konfigurasi, route, dan view..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Seeding opsional (aman & idempotent via Product::updateOrCreate)
# Aktifkan di environment variable Dokploy dengan RUN_SEEDER=true pada release awal
if [ "${RUN_SEEDER:-false}" = "true" ]; then
    echo "RUN_SEEDER=true: Menjalankan database seeder (idempotent)..."
    php artisan db:seed --force
else
    echo "RUN_SEEDER tidak aktif. Lewati database seeding."
fi

echo "=== Deployment Selesai dan Siap Melayani Traffic ==="
