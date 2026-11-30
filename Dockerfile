FROM composer:2 AS composer_bin
FROM php:8.4-cli
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libxml2-dev libcurl4-openssl-dev libsqlite3-dev libicu-dev unzip git poppler-utils && docker-php-ext-install pdo_mysql pdo_sqlite mbstring dom curl intl && rm -rf /var/lib/apt/lists/*
COPY --from=composer_bin /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY docker/uploads.ini /usr/local/etc/php/conf.d/uploads.ini
COPY . .
RUN composer install --no-interaction --prefer-dist --optimize-autoloader
EXPOSE 8000
CMD ["sh","docker/start.sh"]

