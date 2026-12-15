FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libsqlite3-dev \
    && docker-php-ext-install pdo_mysql pdo_sqlite zip gd \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-dev

COPY . .

RUN rm -f bootstrap/cache/*.php \
    && php -r "file_exists('.env') || copy('.env.example', '.env');" \
    && php artisan package:discover --ansi \
    && php artisan storage:link || true

EXPOSE 8000

CMD ["sh", "docker/entrypoint.sh"]
