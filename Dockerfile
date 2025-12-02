FROM php:8.3-fpm-alpine

WORKDIR /var/www/html

RUN apk add --no-cache --virtual .build-deps \
        build-base autoconf pkgconfig bash git curl \
        postgresql-dev libpng-dev jpeg-dev freetype-dev libzip-dev icu-dev mariadb-dev sqlite-dev oniguruma-dev \
    && apk add --no-cache \
        postgresql-libs libpng jpeg freetype libzip icu mariadb-client sqlite-libs oniguruma \
    \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo pdo_pgsql pdo_mysql gd intl zip mbstring opcache \
    \
    && apk del .build-deps

COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

COPY . .

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
