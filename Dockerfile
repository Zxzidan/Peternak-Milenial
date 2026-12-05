# syntax=docker/dockerfile:1

# 1. Stage PHP 8.4 + Apache + Ekstensi Laravel + Composer Dependencies
FROM php:8.4-apache AS php_deps

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
        curl \
        git \
        unzip \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libsqlite3-dev \
        libwebp-dev \
        libxml2-dev \
        libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        gd \
        intl \
        mbstring \
        opcache \
        pdo_mysql \
        pdo_sqlite \
        xml \
        zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts


# 2. Stage Frontend Vite + Tailwind CSS v4 Build
FROM node:22-alpine AS frontend_build

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts

COPY vite.config.js ./
COPY app ./app
COPY resources ./resources
COPY --from=php_deps /var/www/html/vendor/laravel/framework/src/Illuminate/Pagination ./vendor/laravel/framework/src/Illuminate/Pagination

RUN npm run build


# 3. Stage Runtime Final
FROM php_deps AS app

RUN a2enmod rewrite headers

COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini

COPY . .
COPY --from=frontend_build /app/public/build ./public/build

# Siapkan snapshot database SQLite & storage awal tanpa mengubah file sumber asli
RUN mkdir -p /opt/seed/storage_public /opt/seed/storage_private \
    && if [ -f /var/www/html/database/database.sqlite ]; then cp /var/www/html/database/database.sqlite /opt/seed/database.sqlite; fi \
    && if [ -d /var/www/html/storage/app/public ]; then cp -a /var/www/html/storage/app/public/. /opt/seed/storage_public/; fi \
    && if [ -d /var/www/html/storage/app/private ]; then cp -a /var/www/html/storage/app/private/. /opt/seed/storage_private/; fi \
    && rm -rf /var/www/html/docker /var/www/html/bootstrap/cache/*.php \
    && composer dump-autoload --optimize --no-dev --no-scripts \
    && APP_KEY="base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=" php artisan package:discover --ansi

COPY docker/entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=15s --retries=3 \
    CMD curl -fsS http://127.0.0.1/up || exit 1

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["apache2-foreground"]
