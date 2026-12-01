FROM php:8.4-cli-alpine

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

RUN addgroup -g 1000 app && adduser -u 1000 -G app -s /bin/bash -D app

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

COPY ./common/wait-for-it.sh /usr/local/bin/wait-for-it
COPY ./common/php/conf.d /usr/local/etc/php/conf.d
RUN chmod 555 /usr/local/bin/wait-for-it

WORKDIR /app

USER app

