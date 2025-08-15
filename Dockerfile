# Pakai PHP 8.1 dengan Apache
FROM php:8.1-apache

# Install PostgreSQL extension dan dependencies lain
RUN apt-get update && apt-get install -y \
    libpq-dev \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql

# Enable mod_rewrite untuk Laravel
RUN a2enmod rewrite

# Set working directory di container
WORKDIR /var/www/html

# Copy composer.json dan composer.lock untuk install dependencies
COPY composer.json composer.lock ./

# Install composer
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && composer install --no-interaction --prefer-dist

# Copy seluruh project ke container
COPY . .

# Set permission folder storage dan bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

# Jalankan Apache
CMD ["apache2-foreground"]
