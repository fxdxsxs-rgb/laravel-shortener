# Стадия 1: сборка фронтенд-ассетов
FROM node:22-alpine AS assets

WORKDIR /app
COPY src/package*.json ./
RUN npm ci
COPY src/resources ./resources
COPY src/vite.config.js src/postcss.config.js src/tailwind.config.js ./
RUN npm run build

# Стадия 2: финальный образ PHP-FPM
FROM php:8.3-fpm

# Устанавливаем системные зависимости
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpq-dev \
        libsqlite3-dev \
        libzip-dev \
        libonig-dev \
        libicu-dev \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
        libxml2-dev \
        libcurl4-openssl-dev \
        libssl-dev \
    && docker-php-ext-install \
        pdo_pgsql \
        pdo_sqlite \
        mbstring \
        zip \
        intl \
        gd \
        bcmath \
        pcntl \
        exif \
        opcache \
        dom \
        xml \
        curl \
        fileinfo \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && rm -rf /var/lib/apt/lists/*

# Копируем Composer из официального образа
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Копируем исходный код
COPY src ./

# Копируем собранные ассеты
COPY --from=assets /app/public/build ./public/build

# Создаём директории и права
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Устанавливаем зависимости Composer
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

EXPOSE 9000

CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php-fpm"]