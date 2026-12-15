#!/bin/sh
set -e

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch "${DB_DATABASE:-database/database.sqlite}"
fi

if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

php artisan migrate --force

# Chỉ seed dữ liệu mẫu khi database còn trống (tránh nhân đôi dữ liệu mỗi lần khởi động lại)
USERS=$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tr -dc '0-9')
if [ -z "$USERS" ] || [ "$USERS" = "0" ]; then
    php artisan db:seed --force
fi

(php artisan ai:sync-products >/dev/null 2>&1 || true) &

cd public
exec php -S 0.0.0.0:"${PORT:-8000}" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
