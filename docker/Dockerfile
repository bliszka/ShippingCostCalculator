FROM php:8.5-cli AS dev

ARG UID
ARG GID

RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libzip-dev \
        unzip \
        git
RUN docker-php-ext-install \
       bcmath \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY docker/xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN mkdir -p /.composer && chown ${UID}:${GID} /.composer

WORKDIR /app
