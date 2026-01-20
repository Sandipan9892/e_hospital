FROM php:8.2-apache

# Install PostgreSQL dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev \
    unzip \
    git \
    curl \
    nano \
 && docker-php-ext-install pdo pdo_pgsql \
 && docker-php-ext-enable pdo_pgsql

# Enable Apache rewrite (Laravel needs this)
RUN a2enmod rewrite

# Install Composer from the official image
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# ... (after your existing RUN commands)

# 1. Point Apache to the /public directory
# ... (rest of your Dockerfile)

# 1. Point Apache to the /public directory
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Delete the problematic RUN chown line. We will do it via CMD.