FROM php:8.4-fpm-alpine

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

RUN apk add --no-cache bash coreutils git unzip postgresql-client \
    freetype-dev libjpeg-turbo-dev libpng-dev

RUN install-php-extensions \
    https://github.com/xdebug/xdebug/archive/refs/tags/3.4.0.tar.gz \
    https://github.com/krakjoe/apcu/archive/refs/tags/v5.1.24.tar.gz \
    https://github.com/php-amqp/php-amqp/archive/refs/heads/master.tar.gz \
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
