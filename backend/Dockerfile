FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    curl \
    linux-headers \
    mysql-client \
    nginx \
    sqlite-dev \
    supervisor \
    && docker-php-ext-install pdo_mysql pdo_sqlite bcmath

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN ln -s /usr/bin/php83 /usr/local/bin/php 2>/dev/null || true

WORKDIR /var/www/html

COPY . .

RUN mkdir -p bootstrap/cache \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/zz-docker.conf
COPY docker/entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
