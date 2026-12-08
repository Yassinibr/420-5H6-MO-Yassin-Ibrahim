# ---------- Étape 1 : compiler le frontend (Vue + Vite) avec Node ----------
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ---------- Étape 2 : l'application Laravel servie par Apache ----------
FROM php:8.2-apache

# Extensions PHP : MySQL (développement), PostgreSQL (production), mbstring, zip.
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev libonig-dev libpq-dev \
    && docker-php-ext-install pdo_mysql pdo_pgsql mbstring zip \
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

# Le frontend compilé à l'étape 1 est inclus dans l'image (public/build).
COPY --from=frontend /app/public/build ./public/build

RUN composer install --no-interaction --no-dev --prefer-dist --optimize-autoloader \
    && sed -i 's/\r$//' docker/demarrer.sh \
    && chmod +x docker/demarrer.sh \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
# En développement, le script lance seulement Apache. En production (Render), il prépare aussi
# l'application : port, caches, migrations et catalogue.
CMD ["docker/demarrer.sh"]
