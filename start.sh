#!/bin/sh
set -e

php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan migrasi otomatis jika diperlukan (aman untuk DB yang sudah ter-seed, hanya menjalankan migrasi baru)
# php artisan migrate --force

# Gunakan port dinamis dari Render ($PORT, default 80)
sed -i "s/80/${PORT:-80}/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

exec apache2-foreground
