FROM php:8.2-apache

# Extensions PHP de Laravel et de MySQL, outils de Composer, module rewrite d'Apache.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Composer est copié depuis son image officielle.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Limites de téléversement de PHP (photo d'inspiration).
COPY docker/php.ini /usr/local/etc/php/conf.d/televersement.ini

# Apache sert uniquement le dossier public/ de Laravel.
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . .

RUN composer install --no-interaction --no-dev --prefer-dist --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
CMD ["apache2-foreground"]
