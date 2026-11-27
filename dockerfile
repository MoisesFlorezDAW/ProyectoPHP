FROM php:8.2-apache

RUN a2enmod rewrite
RUN docker-php-ext-install mysqli pdo_mysql

# Copiar todos los archivos de la carpeta actual al contenedor
COPY src/ /var/www/html/
