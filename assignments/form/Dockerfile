FROM php:8.3-apache
RUN pecl install mongodb && docker-php-ext-enable mongodb
COPY . /var/www/html/
EXPOSE 80
