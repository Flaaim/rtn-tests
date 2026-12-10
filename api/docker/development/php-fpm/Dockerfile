FROM php:8.4-fpm-alpine

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

RUN apk add --no-cache bash coreutils git unzip postgresql-client \
    freetype-dev libjpeg-turbo-dev libpng-dev

RUN install-php-extensions \
    xdebug \
    apcu \
    amqp  \
    intl \
    pdo_pgsql \
    opcache \
    zip \
    gd

RUN mv $PHP_INI_DIR/php.ini-development $PHP_INI_DIR/php.ini

COPY ./common/php/conf.d /usr/local/etc/php/conf.d

WORKDIR /app

COPY ./development/php-fpm/entrypoint.sh /usr/local/bin/docker-php-entrypoint
RUN chmod +x /usr/local/bin/docker-php-entrypoint
