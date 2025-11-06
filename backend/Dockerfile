FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    unzip \
    curl

RUN docker-php-ext-install pdo_mysql mbstring gd

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN a2enmod rewrite

WORKDIR /var/www/html

COPY apache-site.conf /etc/apache2/sites-available/000-default.conf

COPY . .

RUN composer install --no-dev --no-scripts

RUN mkdir -p bootstrap/cache storage/logs storage/framework/cache storage/framework/sessions storage/framework/views

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

CMD sh -c "php artisan migrate --force && (php artisan db:seed --force || true) && apache2-foreground"