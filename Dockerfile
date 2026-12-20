# Tahap 1: Build aset frontend Vite (CSS & JS)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# Tahap 2: Image aplikasi Laravel 12 production (PHP 8.3 + Apache)
FROM php:8.3-apache AS app

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libwebp-dev \
        libfreetype6-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install pdo_mysql bcmath zip gd \
    && rm -rf /var/lib/apt/lists/*

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && { \
        echo 'upload_max_filesize=5M'; \
        echo 'post_max_size=50M'; \
        echo 'memory_limit=256M'; \
    } > "$PHP_INI_DIR/conf.d/uploads.ini" \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

# Arahkan DocumentRoot Apache langsung ke folder public/ agar .env dan source code tidak bisa diakses publik
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize \
    && mkdir -p storage/app/public/projects/thumbnails storage/app/public/projects/gallery storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /var/www/.config/psysh \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache /var/www/.config

# Tahap 3 (opsional): Image pengujian PHPUnit di dalam container Docker
FROM app AS testing
RUN apt-get update \
    && apt-get install -y --no-install-recommends libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/* \
    && composer install --no-interaction --prefer-dist
