FROM php:8.4-apache

RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite headers

ENV TZ=America/Guayaquil
RUN echo "date.timezone=America/Guayaquil" > /usr/local/etc/php/conf.d/zona.ini

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
