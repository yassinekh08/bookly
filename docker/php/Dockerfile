FROM php:8.3-fpm-alpine

# Install system dependencies and build libraries
RUN apk add --no-cache \
        git \
        unzip \
        icu-dev \
        libpq-dev \
        libzip-dev \
        linux-headers \
    && docker-php-ext-configure intl \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        intl \
        opcache \
        pdo_pgsql \
        zip

# Install Composer from official image
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Copy PHP configuration
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-bookly.ini

WORKDIR /var/www/html

# Run PHP-FPM as non-root matching common host UID/GID
ARG UID=1000
ARG GID=1000
RUN addgroup -g "${GID}" app && adduser -D -u "${UID}" -G app app \
    && mkdir -p /var/www/html/var \
    && chown -R app:app /var/www/html

USER app

EXPOSE 9000
CMD ["php-fpm"]
