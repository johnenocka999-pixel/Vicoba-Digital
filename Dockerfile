# Stage 1: Dependencies & build
FROM php:8.2-fpm-alpine AS builder
RUN apk add --no-cache \
    curl \
    libzip-dev \
    unzip \
    nginx \
    supervisor \
    mysql-client \
    && docker-php-ext-install pdo_mysql zip bcmath

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Stage 2: Runtime
FROM php:8.2-fpm-alpine
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libzip-dev \
    mysql-client \
    && docker-php-ext-install pdo_mysql zip bcmath

COPY --from=builder /app /app
COPY --from=builder /usr/bin/composer /usr/bin/composer

# Nginx config
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisord.conf

WORKDIR /app
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

EXPOSE 80
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
