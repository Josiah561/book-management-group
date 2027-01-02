# PHP 8.2 with Apache for the Book Management System
FROM php:8.2-apache

# Install the MySQL drivers and the mbstring extension (used by mb_strlen in the app)
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install pdo pdo_mysql mysqli mbstring \
    && rm -rf /var/lib/apt/lists/*

# Show PHP errors in the browser while the project is in development
RUN echo "display_errors = On" > /usr/local/etc/php/conf.d/zz-dev.ini \
    && echo "error_reporting = E_ALL" >> /usr/local/etc/php/conf.d/zz-dev.ini

WORKDIR /var/www/html

EXPOSE 80
