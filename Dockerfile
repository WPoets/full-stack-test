# PHP + Apache image with the MySQL PDO driver enabled.
FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
 && a2enmod rewrite

# App lives at the web root.
COPY . /var/www/html/

EXPOSE 80
