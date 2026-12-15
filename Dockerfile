FROM php:8.2-apache

# On installe ce que Laravel a besoin
RUN apt-get update && apt-get install -y \
    git unzip zip libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql zip

# On installe Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# On copie ton projet dans le serveur
COPY . /var/www/html/
WORKDIR /var/www/html/

# On donne les droits à Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN a2enmod rewrite

# On installe les dépendances
RUN composer install --no-dev --optimize-autoloader

# On lance le serveur
CMD ["apache2-foreground"]