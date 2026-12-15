FROM php:8.2-apache

# On installe SEULEMENT ce que Laravel + SQLite ont besoin
RUN apt-get update && apt-get install -y \
    git unzip zip libzip-dev libpng-dev libonig-dev libxml2-dev libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite zip

# On installe Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# On copie ton projet
COPY . /var/www/html/
WORKDIR /var/www/html/

# On crée le fichier SQLite et on donne les droits
RUN touch /var/www/html/database/database.sqlite
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
RUN a2enmod rewrite

# On installe les dépendances
RUN composer install --no-dev --optimize-autoloader

# On crée les tables
RUN php artisan migrate --force

# On lance le serveur
CMD ["apache2-foreground"]