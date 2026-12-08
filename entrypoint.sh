#!/bin/sh
set -e

cd /var/www/html

# 1. Install vendor kalau belum ada, atau kalau composer.lock lebih baru (ada paket baru)
if [ ! -f vendor/autoload.php ] || [ composer.lock -nt vendor/composer/installed.json ]; then
    echo ">> menjalankan composer install..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# 2. Siapkan .env
if [ ! -f .env ]; then
    echo ">> membuat .env dari .env.example"
    cp .env.example .env
fi

if ! grep -qE '^APP_KEY=.+' .env; then
    echo ">> generate APP_KEY"
    php artisan key:generate --force
fi

# 3. Database SQLite: seed hanya saat database masih kosong
mkdir -p database
if [ ! -s database/database.sqlite ]; then
    touch database/database.sqlite
    echo ">> database baru, migrate + seed"
    php artisan migrate --seed --force
else
    php artisan migrate --force
fi

# 4. Izin tulis untuk Apache (www-data)
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache database

php artisan config:clear >/dev/null 2>&1 || true

exec "$@"
