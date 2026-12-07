# Biovie Coiffure & Soins

## Version du projet

Version : Chapitre 6 – Laravel 12 dans Docker

Branche de développement : `chapitre-06-laravel`

L'application PHP du chapitre 4 reste accessible avec l'étiquette `projet-chapitre-04`. Ce dépôt contient maintenant seulement la solution Laravel.

## Environnement

| Élément | Version / valeur |
|---|---|
| Laravel | 12 |
| PHP | 8.2 (image `php:8.2-apache`) |
| MySQL | 8.4 (image `mysql:8.4`) |
| Application | http://localhost:8080 |
| MySQL depuis le poste (Workbench) | `127.0.0.1`, port `3307` |

Apache sert uniquement le dossier `public/` de Laravel (`docker/apache-vhost.conf`). Les données MySQL sont conservées dans le volume Docker `laravel_mysql_data`.

## Reconstruire le projet sur un autre poste

Prérequis : Git, Docker Desktop (avec WSL 2) et un éditeur. PHP et Composer n'ont pas besoin d'être installés sur le poste : ils s'exécutent dans le conteneur.

Depuis la racine du dépôt cloné, dans PowerShell :

```powershell
Copy-Item .env.example .env
docker compose config --quiet
docker compose up --build -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

* `Copy-Item` crée le fichier local `.env` à partir du modèle. Ne le refaites pas sur un `.env` déjà configuré.
* `composer install` crée `vendor/` dans le dossier du projet, qui est monté dans le conteneur.
* `key:generate` écrit la clé `APP_KEY` dans `.env`.
* `migrate` crée toutes les tables dans la base MySQL neuve.

Si `migrate` affiche une erreur de connexion au premier démarrage, MySQL n'a pas fini son initialisation : attendez quelques secondes (`docker compose logs db`) et recommencez.

Ouvrez ensuite http://localhost:8080.

## Démarrer, arrêter et vérifier

```powershell
docker compose up -d
docker compose down
docker ps
docker compose exec app php artisan migrate:status
docker compose exec app php --version
```

`docker compose down` conserve le volume et donc les données. `docker compose down -v` supprime aussi le volume : toutes les données sont perdues et il faut relancer `php artisan migrate`.

## Schéma de la base de données

Les migrations de `database/migrations` recréent toutes les tables du diagramme du chapitre 1 (`SQL/MySQLWorkbench.mwb`). Les anciens scripts SQL ne sont plus utilisés.

| Diagramme du chapitre 1 | Table Laravel | Remarque |
|---|---|---|
| `client` (+ `compte` du chapitre 4) | `users` | Migration `users` de Laravel adaptée : `nom`, `prenom`, `email`, `password` haché |
| `coiffeuse` | `coiffeuses` | |
| `service` | `services` | `duree` en minutes |
| `rendez_vous` | `rendez_vous` | Créneau unique par coiffeuse (`coiffeuse_id`, `date`, `heure`) |
| `produit` | `produits` | |
| `commande` | `commandes` | |
| `ligne_commande` | `lignes_commande` | Table de liaison commandes ↔ produits |

Règles de suppression des clés étrangères :

| Table | Clé étrangère | Règle | Raison |
|---|---|---|---|
| `rendez_vous` | `user_id` → `users` | CASCADE | Les rendez-vous d'un client supprimé disparaissent avec lui. |
| `rendez_vous` | `coiffeuse_id` → `coiffeuses` | RESTRICT | Une coiffeuse qui a des rendez-vous ne peut pas être supprimée. |
| `rendez_vous` | `service_id` → `services` | RESTRICT | Un service utilisé ne peut pas être supprimé. |
| `commandes` | `user_id` → `users` | RESTRICT | On conserve l'historique des commandes. |
| `lignes_commande` | `commande_id` → `commandes` | CASCADE | Supprimer une commande supprime ses lignes. |
| `lignes_commande` | `produit_id` → `produits` | RESTRICT | Un produit déjà commandé ne peut pas être supprimé. |

Les autres tables (`cache`, `jobs`, `sessions`, `password_reset_tokens`, etc.) sont fournies par Laravel.

## Intégration continue

Le workflow `.github/workflows/ci.yml` construit l'image Docker de Laravel et vérifie la syntaxe de `public/index.php` à chaque push et pull request.

## Récits utilisateurs

Les fonctionnalités du chapitre 4 seront reconstruites dans Laravel lors des prochains chapitres. La page des récits sera ajoutée au chapitre 7.

### US-01 – Réserver un rendez-vous

**En tant que** client du salon,
**je veux** réserver un créneau de coiffure en choisissant le coiffeur et le type de soin,
**afin de** planifier mon rendez-vous rapidement sans avoir à téléphoner au salon.

**Statut : Non commencé dans Laravel** (le schéma est prêt)

Critères d'acceptation :

* Le système vérifie qu'un créneau avec une même coiffeuse n'est pas déjà réservé.
* L'utilisateur reçoit les informations de sa réservation, incluant la date et le tarif du service.
* Un formulaire permet de créer un rendez-vous.

### US-02 – Filtrer les produits

**En tant que** acheteur en ligne,
**je veux** filtrer la boutique de produits par type de cheveux,
**afin de** trouver rapidement un produit adapté à mes besoins.

**Statut : Non commencé**

### US-03 – Mettre à jour le stock

**En tant que** gestionnaire du salon,
**je veux** mettre à jour la quantité en stock d'un produit capillaire,
**afin de** éviter de vendre des articles qui sont en rupture de stock.

**Statut : Non commencé**

## État de la remise

Laravel 12 fonctionne dans Docker avec MySQL, et les migrations recréent tout le schéma du chapitre 1. Aucune fonctionnalité des récits n'est encore reconstruite dans Laravel.
