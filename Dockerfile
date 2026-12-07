FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html
# Le code de l'application se trouve dans le sous-dossier « Biovie Project ».
COPY ["Biovie Project/", "./"]

EXPOSE 80
CMD ["apache2-foreground"]
