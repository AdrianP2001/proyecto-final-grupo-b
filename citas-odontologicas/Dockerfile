# =============================================================
# Archivo: Dockerfile
# Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
# Descripcion: Imagen del servicio web php:8.4-apache; instala pdo y pdo_mysql, activa rewrite y headers, fija la zona horaria America/Guayaquil y copia la configuracion de Apache.
# =============================================================

FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    libonig-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring \
    && a2enmod rewrite headers

ENV TZ=America/Guayaquil
RUN echo "date.timezone=America/Guayaquil" > /usr/local/etc/php/conf.d/zona.ini

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
