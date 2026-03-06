FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_pgsql

COPY html/ /var/www/html/

EXPOSE 80