FROM php:8.4-apache
RUN apt-get update && apt-get install -y git unzip libzip-dev libpng-dev libonig-dev libxml2-dev && docker-php-ext-install pdo_mysql zip mbstring
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader
RUN php artisan key:generate --force || true
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=$PORT