FROM php:8.2-fpm


RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    ca-certificates \
    && update-ca-certificates


RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd


WORKDIR /var/www


COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


COPY . /var/www

RUN mkdir -p /var/www/storage /var/www/bootstrap/cache \
    && chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

COPY ./docker/certs/ca.pem /var/www/docker/certs/ca.pem

EXPOSE 9000
CMD ["php-fpm"]