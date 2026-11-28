#!/bin/sh
# Dijalankan setiap container start: siapkan folder, migrate database, cache config, lalu jalankan web server
set -e
cd /app

if [ ! -f .env ]; then
    echo "ERROR: file .env tidak ditemukan. Mount .env ke /app/.env (lihat docker-compose.yml)."
    exit 1
fi

# Folder yang wajib ada & bisa ditulis
mkdir -p database/data \
    storage/logs \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    bootstrap/cache

# Buat file SQLite kosong kalau belum ada (deploy pertama)
DB_FILE="${DB_DATABASE:-/app/database/data/database.sqlite}"
if [ ! -f "$DB_FILE" ]; then
    echo "Membuat database SQLite baru: $DB_FILE"
    touch "$DB_FILE"
fi

# Jalankan migration (aman diulang, hanya menambah tabel yang belum ada). TIDAK menjalankan seeder.
php artisan migrate --force --no-interaction

# Cache config/route/view supaya cepat. .env dibaca ulang setiap container restart.
php artisan optimize:clear > /dev/null
php artisan optimize

echo "Aplikasi siap. Menjalankan FrankenPHP..."
exec frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile
