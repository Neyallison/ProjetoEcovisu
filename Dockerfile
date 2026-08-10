FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    unzip \
    git \
    openssl

RUN docker-php-ext-install pdo pdo_pgsql

RUN a2enmod ssl
RUN a2enmod rewrite
RUN a2enmod headers

COPY apache/sites/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY apache/sites/default-ssl.conf /etc/apache2/sites-available/default-ssl.conf

RUN a2ensite 000-default.conf
RUN a2ensite default-ssl.conf

EXPOSE 80
EXPOSE 443

CMD ["apache2-foreground"]