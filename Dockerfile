# Stage 1: Build Vue 3 + Tailwind frontend assets
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json* vite.config.js tailwind.config.js postcss.config.js ./
RUN npm ci --no-audit --no-fund || npm install --no-audit --no-fund
COPY resources ./resources
RUN npm run build

# Stage 2: PHP 8.2 + Laravel 11 runtime
FROM php:8.2-cli-alpine
WORKDIR /var/www/html

RUN apk add --no-cache \
    sqlite \
    sqlite-dev \
    icu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    bash \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_sqlite mbstring intl zip gd bcmath opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .
COPY --from=frontend /app/public/build ./public/build
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh

RUN chmod +x /usr/local/bin/docker-entrypoint.sh \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database \
    && php artisan package:discover --ansi

EXPOSE 8080
ENTRYPOINT ["docker-entrypoint.sh"]
