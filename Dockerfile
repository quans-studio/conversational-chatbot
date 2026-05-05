FROM php:8.4-fpm-alpine

WORKDIR /var/www

RUN apk add --no-cache \
    bash \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    postgresql-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql intl mbstring zip \
    && rm -rf /var/cache/apk/*

# Optional: opcache for better performance in demos
RUN docker-php-ext-install -j"$(nproc)" opcache

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

CMD ["php-fpm"]

