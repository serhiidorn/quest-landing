FROM php:8.4-fpm-alpine

ARG UID=1000
ARG GID=1000

RUN docker-php-ext-install opcache \
    && { getent group ${GID} >/dev/null || addgroup -g ${GID} app; } \
    && adduser -D -u ${UID} -G "$(getent group ${GID} | cut -d: -f1)" app \
    && sed -i "s/^user = .*/user = app/; s/^group = .*/group = $(id -gn app)/" /usr/local/etc/php-fpm.d/www.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY php.ini /usr/local/etc/php/conf.d/app.ini

WORKDIR /srv/app
