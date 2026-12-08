#!/bin/sh
# Démarrage du conteneur. Arrêt immédiat si une étape échoue (le déploiement est alors refusé).
set -e

# Render indique dans $PORT le port sur lequel le service doit écouter.
if [ -n "$PORT" ]; then
    sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

# Seulement chez l'hébergeur (variable définie dans render.yaml), jamais en développement.
if [ "$DEPLOIEMENT_PRODUCTION" = "1" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    # Applique les nouvelles migrations sans effacer les données existantes.
    php artisan migrate --force
    # Catalogue (coiffeuses, services, produits) et compte gérant : idempotent.
    php artisan db:seed --class=ProductionSeeder --force
    chown -R www-data:www-data storage bootstrap/cache
fi

exec apache2-foreground
