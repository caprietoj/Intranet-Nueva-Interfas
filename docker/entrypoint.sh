#!/bin/bash
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

php artisan storage:link >/dev/null 2>&1 || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "Esperando a que la base de datos este disponible..."
    until php -r '
        try {
            new PDO(
                "mysql:host=" . getenv("DB_HOST") . ";port=" . getenv("DB_PORT") . ";dbname=" . getenv("DB_DATABASE"),
                getenv("DB_USERNAME"),
                getenv("DB_PASSWORD")
            );
            exit(0);
        } catch (Throwable $e) {
            exit(1);
        }
    '; do
        sleep 2
    done

    echo "Ejecutando migraciones..."
    php artisan migrate --force

    if [ "${RUN_SEEDERS:-false}" = "true" ]; then
        echo "Ejecutando seeders..."
        php artisan db:seed --force
    fi
fi

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
