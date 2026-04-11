FROM php:8.2-cli

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    unzip zip curl git libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . .

# install dependencies FIRST
RUN composer install --no-dev --optimize-autoloader --no-interaction

# permissions
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 10000

# IMPORTANT: run ONLY server (no artisan during startup)
CMD php artisan serve --host=0.0.0.0 --port=10000
