# Indonesia SEZ Business Forum 2026 - image production
# FrankenPHP = web server + PHP dalam 1 container (tidak perlu nginx/php-fpm terpisah)
FROM dunglas/frankenphp:1-php8.4-bookworm

# Ekstensi PHP: sqlite (database), gd + zip (export Excel PhpSpreadsheet), intl, opcache (performa)
RUN install-php-extensions pdo_sqlite gd zip intl opcache bcmath \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-app.ini"
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install dependency dulu (layer ini di-cache selama composer.lock tidak berubah)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Salin source code
COPY . .

RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && sed -i 's/\r$//' docker/entrypoint.sh \
    && chmod +x docker/entrypoint.sh

COPY docker/Caddyfile /etc/caddy/Caddyfile

EXPOSE 80 443

ENTRYPOINT ["/app/docker/entrypoint.sh"]
