#!/bin/sh
# Dijalankan setiap container start, sebelum Apache.
# Environment variable dari Dokploy baru tersedia di sini (bukan saat build),
# jadi migrasi & cache konfigurasi dilakukan di tahap ini.
set -e

cd /var/www/html

# Folder penyimpanan. Volume yang baru dipasang di storage/app bisa masih kosong.
mkdir -p storage/app/public storage/app/private \
    storage/framework/cache/data storage/framework/sessions storage/framework/views \
    storage/logs bootstrap/cache

# Migrasi database. Diulang beberapa kali karena database bisa belum siap saat app start.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    attempt=1
    until php artisan migrate --force; do
        if [ "$attempt" -ge 10 ]; then
            echo "Migrasi gagal setelah $attempt percobaan. Cek DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD."
            exit 1
        fi
        echo "Database belum bisa dihubungi, coba lagi ($attempt/10)..."
        attempt=$((attempt + 1))
        sleep 3
    done
fi

# Data demo: hanya diisi kalau tabel users masih kosong, jadi aman walau container restart/redeploy.
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    users=$(php artisan tinker --execute='echo "USERS=".\App\Models\User::count();' 2>/dev/null \
        | grep -o 'USERS=[0-9]*' | cut -d= -f2 || true)
    if [ "$users" = "0" ]; then
        echo "Tabel users kosong, mengisi data demo..."
        php artisan db:seed --force || echo "Seeder gagal, app tetap dijalankan. Cek log di atas."
    else
        echo "Data demo dilewati (jumlah user: ${users:-tidak terbaca})."
    fi
fi

# Cache config, route, event, dan view supaya lebih cepat.
php artisan optimize

# Perintah artisan di atas jalan sebagai root; kembalikan kepemilikan ke user Apache.
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
