# ---- 1) Build the React frontend ----
FROM node:22-alpine AS frontend
WORKDIR /app
COPY frontend/package.json frontend/package-lock.json ./
RUN npm ci
COPY frontend/ ./
RUN npm run build

# ---- 2) Install PHP dependencies (composer) ----
FROM composer:2 AS vendor
WORKDIR /app
COPY backend/composer.json backend/composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader --no-scripts

# ---- 3) Runtime: PHP-FPM + Nginx serving Laravel (API) + the built React app ----
FROM php:8.3-fpm-alpine

RUN apk add --no-cache nginx curl oniguruma libpq \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS oniguruma-dev libpq-dev \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_pgsql mbstring bcmath \
    && apk del .build-deps

WORKDIR /var/www/html

COPY backend/ ./
COPY --from=vendor /app/vendor ./vendor
COPY --from=frontend /app/dist ./public/

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY nginx.conf /etc/nginx/http.d/default.conf

EXPOSE 80

# Run migrations (idempotent) then start PHP-FPM + Nginx.
CMD ["sh", "-c", "php artisan migrate --force && php-fpm -D && nginx -g 'daemon off;'"]
