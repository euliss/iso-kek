#!/bin/sh
# Dijalankan setiap container start.
#   tanpa argumen  -> web   : siapkan folder, migrate database, cache config, jalankan FrankenPHP
#   argumen worker -> worker: proses antrean email (blasting), TIDAK menjalankan migrate
set -e
cd /app

ROLE="${1:-web}"

if [ ! -f .env ]; then
    echo "ERROR: file .env tidak ditemukan. Mount .env ke /app/.env (lihat docker-compose.yml)."
    exit 1
fi

# Folder yang wajib ada & bisa ditulis
mkdir -p database/data \
    storage/logs \
    storage/app/public \
    storage/app/private/blast-attachments \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    bootstrap/cache

if [ "$ROLE" = "web" ]; then
    # Buat file SQLite kosong kalau belum ada (deploy pertama)
    DB_FILE="${DB_DATABASE:-/app/database/data/database.sqlite}"
    if [ ! -f "$DB_FILE" ]; then
        echo "Membuat database SQLite baru: $DB_FILE"
        touch "$DB_FILE"
    fi

    # Link public/storage -> storage/app/public supaya foto upload CMS bisa dibuka browser
    if [ ! -e public/storage ]; then
        php artisan storage:link --no-interaction
    fi

    # Migration aman diulang (hanya menambah tabel yang belum ada). TIDAK menjalankan seeder.
    php artisan migrate --force --no-interaction
fi

# Cache config/route/view. config:cache selalu membaca ulang .env, jadi perubahan .env ikut setelah restart.
php artisan optimize

if [ "$ROLE" = "worker" ]; then
    echo "Worker antrean email siap."
    exec php artisan queue:work --sleep=3 --tries=3 --max-time=3600 --no-interaction
fi

echo "Aplikasi siap. Menjalankan FrankenPHP..."
exec frankenphp run --config /etc/caddy/Caddyfile --adapter caddyfile
