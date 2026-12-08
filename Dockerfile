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

RUN php -r "file_exists('.env') || copy('.env.example', '.env');" \
    && php artisan storage:link || true

EXPOSE 8000

CMD sh -c ' \
    if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then \
        mkdir -p database && touch "${DB_DATABASE:-database/database.sqlite}"; \
    fi && \
    if [ -z "$APP_KEY" ]; then php artisan key:generate --force; fi && \
    php artisan migrate --force --seed && \
    php artisan serve --host=0.0.0.0 --port="${PORT:-8000}" \
'
