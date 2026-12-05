#!/bin/sh
set -eu

mkdir -p \
    /var/data \
    /var/www/html/storage/app/public \
    /var/www/html/storage/app/private \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/testing \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

# Salin database SQLite awal ke volume persisten bila belum tersedia (data & skema tetap utuh)
if [ ! -f /var/data/database.sqlite ] && [ -f /opt/seed/database.sqlite ]; then
    cp /opt/seed/database.sqlite /var/data/database.sqlite
fi

# Salin file media & dokumen publik/privat awal saat volume storage pertama kali dibuat
if [ ! -f /var/www/html/storage/app/.seeded ]; then
    if [ -n "$(ls -A /opt/seed/storage_public 2>/dev/null)" ]; then
        cp -a /opt/seed/storage_public/. /var/www/html/storage/app/public/
    fi
    if [ -n "$(ls -A /opt/seed/storage_private 2>/dev/null)" ]; then
        cp -a /opt/seed/storage_private/. /var/www/html/storage/app/private/
    fi
    touch /var/www/html/storage/app/.seeded
fi

# Pastikan symlink public/storage di dalam container mengarah ke storage/app/public
if [ ! -L /var/www/html/public/storage ]; then
    rm -rf /var/www/html/public/storage
    ln -s /var/www/html/storage/app/public /var/www/html/public/storage
fi

if [ -z "${APP_KEY:-}" ] && [ ! -f /var/www/html/.env ]; then
    echo "PERINGATAN: APP_KEY belum diset dan file .env tidak ditemukan. Pastikan APP_KEY tersedia agar data terenkripsi tetap terbaca." >&2
fi

chown -R www-data:www-data \
    /var/data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

exec "$@"
