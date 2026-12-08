# Biovie Coiffure & Soins

## Version du projet

Version : Chapitre 9 – Authentification et autorisation

Branche de développement : `chapitre-09-authentification`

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
docker compose exec app php artisan migrate:fresh --seed
```

* `Copy-Item` crée le fichier local `.env` à partir du modèle. Ne le refaites pas sur un `.env` déjà configuré.
* `composer install` crée `vendor/` dans le dossier du projet, qui est monté dans le conteneur.
* `key:generate` écrit la clé `APP_KEY` dans `.env`.
* `migrate:fresh --seed` supprime toutes les tables, les recrée avec les migrations, puis ajoute les données de démonstration. Utilisez-la seulement sur la base locale jetable.

### Configurer reCAPTCHA (inscription)

L'inscription exige reCAPTCHA v2 (case « Je ne suis pas un robot »). `.env.example` contient seulement les noms des clés, sans valeur :

```
RECAPTCHA_SITE_KEY=
RECAPTCHA_SECRET_KEY=
```

1. Sur https://www.google.com/recaptcha/admin, créez un site de type **reCAPTCHA v2 – case à cocher**, avec le domaine `localhost`.
2. Copiez la clé du site et la clé secrète dans votre `.env` local. Ce fichier n'est jamais versionné, et la clé secrète n'apparaît jamais dans le HTML.

Pour essayer rapidement, Google publie des [clés de test](https://developers.google.com/recaptcha/docs/faq#id-like-to-run-automated-tests-with-recaptcha.-what-should-i-do) qui acceptent toujours la case cochée. Le widget affiche alors un avertissement rouge.

### Comptes de démonstration

Le seeder crée ces comptes, seulement dans la base locale jetable. Leur mot de passe est `password`, celui de la factory de Laravel.

| Courriel | Rôle |
|---|---|
| `gerant@biovie.test` | gérant (responsable) |
| `client1@biovie.test` | client |
| `client2@biovie.test` | client |

Si la migration affiche une erreur de connexion au premier démarrage, MySQL n'a pas fini son initialisation : attendez quelques secondes (`docker compose logs db`) et recommencez.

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

## Routes principales

| Méthode | Adresse | Action | Accès |
|---|---|---|---|
| GET | `/` | Accueil : services et coiffeuses | public |
| GET | `/recits` | Page des récits utilisateurs | public |
| POST | `/langue` | Change la langue (français ou anglais) | public |
| GET, POST | `/connexion` | Formulaire et connexion | visiteur (`guest`) |
| GET, POST | `/inscription` | Formulaire et création d'un compte client | visiteur (`guest`) |
| POST | `/deconnexion` | Déconnexion | connecté (`auth`) |
| GET | `/mon-compte` | Mes informations et mes rendez-vous | connecté |
| GET | `/rendez-vous/create` | Formulaire de réservation | connecté |
| POST | `/rendez-vous` | Enregistre un rendez-vous pour la personne connectée | connecté |
| GET | `/rendez-vous/{id}` | Détail | propriétaire ou gérant (policy `view`) |
| GET | `/rendez-vous/{id}/edit` | Formulaire de modification prérempli | propriétaire seulement (policy `update`) |
| PUT | `/rendez-vous/{id}` | Enregistre la modification | propriétaire seulement (policy `update`) |
| DELETE | `/rendez-vous/{id}` | Supprime le rendez-vous | propriétaire ou gérant (policy `delete`) |
| GET | `/rendez-vous/{id}/photo` | Affiche la photo d'inspiration (fichier privé) | propriétaire ou gérant |
| DELETE | `/rendez-vous/{id}/photo` | Bouton poubelle : supprime seulement la photo | propriétaire seulement |
| GET | `/rendez-vous` | Agenda du salon : tous les rendez-vous, paginés | gérant (`role:gerant`) |
| GET | `/rendez-vous/recherche?q=terme` | Recherche JSON (8 résultats au maximum) | gérant (`role:gerant`) |

Aucune écriture n'utilise `GET` : les formulaires envoient `POST`, avec `@method('PUT')` ou `@method('DELETE')` et le jeton `@csrf`.

## Chapitre 9 : authentification et autorisation

### Pages publiques et pages privées

* **Accueil public** (`AccueilController`) : liste des services (prix, durée) et des coiffeuses, visible sans connexion. Aucune donnée de client n'y est affichée.
* **Mon compte** (`CompteController`, middleware `auth`) : les informations et les rendez-vous de la personne connectée. Les rendez-vous viennent de `$user->rendezVous()`, donc un compte ne voit jamais ceux d'un autre.
* **Navigation adaptée** : un visiteur voit Connexion et Inscription; un client voit Réserver, Mon compte et Déconnexion; le gérant voit en plus « Agenda du salon ».

### Inscription

* **Validation** (`InscriptionRequest`) : prénom, nom, courriel avec sa confirmation (`confirmed`), courriel unique, mot de passe avec sa confirmation (8 caractères au minimum, avec des lettres et des chiffres).
* **Rôle** : le formulaire n'a aucun champ de rôle, et `role` n'est pas dans le `$fillable` du modèle `User`. Même si quelqu'un ajoute `role=gerant` à la requête, le compte reçoit `client`, la valeur par défaut de la colonne.
* **reCAPTCHA v2** : la règle `App\Rules\Recaptcha` envoie la réponse de la case à Google (`siteverify`) avec la clé secrète, côté serveur. Une réponse absente, refusée ou impossible à vérifier fait échouer la validation, et aucun compte n'est créé. La clé secrète est lue dans `config/services.php`, qui la prend dans `.env`.
* **Après l'inscription** : la personne est connectée et arrive dans Mon compte.

### Connexion et déconnexion

* **Connexion** (`ConnexionController`) : `Auth::attempt()`, puis un nouvel identifiant de session (`session()->regenerate()`).
* **Limite de tentatives** : après 5 échecs pour un même courriel et une même adresse IP, les tentatives sont refusées pendant 60 secondes (`RateLimiter`), même avec le bon mot de passe.
* **Déconnexion** : formulaire `POST` avec CSRF. La session est invalidée et le jeton CSRF est régénéré.
* **Pages réservées** : le middleware `guest` renvoie une personne déjà connectée vers Mon compte si elle ouvre la connexion ou l'inscription. Le middleware `auth` envoie un visiteur vers la connexion (réglages dans `bootstrap/app.php`).

### Rôles et section du gérant

* **Deux rôles** (colonne `role` de `users`) : `client` (ordinaire) et `gerant` (responsable du salon).
* **Middleware `VerifierRole`** (alias `role`) : il protège l'agenda de tous les rendez-vous et la recherche avec `role:gerant`. Un client qui saisit directement `/rendez-vous` reçoit 403.

### Policy du propriétaire

* **Lien au propriétaire** : chaque rendez-vous appartient à un client (`user_id`). À la création, `user_id` vient de la session (`$request->user()->id`), jamais du formulaire.
* **`RendezVousPolicy`** :
  * `update` : seul le propriétaire peut ouvrir le formulaire de modification et enregistrer. Tout autre compte, même le gérant, reçoit 403.
  * `view` et `delete` : le propriétaire ou le gérant.
* **Vérifications côté serveur** : `Gate::authorize()` dans le contrôleur, et `authorize()` dans `RendezVousRequest` pour que le 403 arrive avant la validation. Les boutons sont aussi cachés avec `@can`, mais ce n'est pas ce qui protège.

## Chapitre 8 : fichiers, recherche et langues

### Photo d'inspiration

* **Utilité** : le client peut joindre une photo de la coiffure souhaitée à son rendez-vous.
* **Base de données** : la migration `add_photo_inspiration_to_rendez_vous_table` ajoute la colonne facultative `photo_inspiration`. Elle contient le chemin du fichier, pas le fichier lui-même.
* **Validation** (`RendezVousRequest`) : champ facultatif; image JPG, PNG ou WebP de 4 Mo au maximum. `docker/php.ini` permet à PHP de recevoir jusqu'à 6 Mo, pour que ce soit Laravel qui affiche le message d'erreur.
* **Stockage privé** : les photos sont dans `storage/app/private/rendez-vous`, hors du dossier `public/`. On ne peut les voir que par la route `/rendez-vous/{id}/photo`, qui applique la même règle de visibilité que le détail (rendez-vous annulé : 404). Un client n'a pas à voir la photo d'un autre client par une adresse publique.
* **Modification** : sans nouveau fichier, la photo est conservée. Avec un nouveau fichier, l'ancien est supprimé du disque après l'enregistrement.
* **Bouton poubelle** : dans le formulaire de modification, il envoie un formulaire distinct (`DELETE /rendez-vous/{id}/photo`, avec `@csrf`). Il supprime le fichier et met la colonne à `NULL`, sans toucher aux autres données du rendez-vous.
* **Suppression du rendez-vous** : sa photo est aussi supprimée du disque.

### Recherche

* **Route JSON** : `GET /rendez-vous/recherche?q=…` valide un terme de 2 à 50 caractères (sinon, réponse 422 avec un message) et renvoie au plus 8 rendez-vous visibles.
* **Plus qu'une recherche simple** : chaque mot doit correspondre au client, à la coiffeuse ou au service. Par exemple, « julie coloration » trouve les colorations faites par Julie. Les caractères `%` et `_` sont cherchés comme du texte ordinaire.
* **Pas de données privées** : la réponse contient seulement la date, l'heure, le nom du client, la coiffeuse, le service et le lien vers le détail. Le courriel n'est jamais envoyé.
* **Dans la page** (`public/js/recherche.js`) : `fetch` est appelé pendant la saisie, et la page affiche le chargement, l'absence de résultat, les erreurs et des liens vers les détails. Sans JavaScript, la boîte de recherche reste cachée, et la liste paginée et ses liens fonctionnent normalement.

### Langues

* **Traductions** : `lang/fr/app.php` et `lang/en/app.php` ont les mêmes clés. Elles couvrent la navigation, la recherche, les boutons, les confirmations, les messages de réussite et les erreurs de validation. Les contenus saisis (noms, services, descriptions) ne sont pas traduits.
* **Choix de la langue** : une liste dans le gabarit envoie `POST /langue`. Le middleware `DefinirLangue` (ajouté au groupe `web` dans `bootstrap/app.php`) applique la langue de la session à chaque requête. L'attribut `lang` de `<html>` suit la langue choisie.

### Feuille de style

`public/css/app.css` est chargée dans le gabarit avec `asset()`. Elle met en forme les formulaires, la photo, la recherche et ses états. Sur un écran de moins de 640 px, la liste devient une pile de cartes et les champs prennent toute la largeur.

## Réalisation du récit US-01 dans Laravel

* **Modèles et relations** : `RendezVous` appartient à un `User` (client), une `Coiffeuse` et un `Service` (`belongsTo`); chacun d'eux a plusieurs rendez-vous (`hasMany`). La date est convertie en objet date et le prix en décimal à 2 chiffres.
* **Données liées** : `DatabaseSeeder` crée 8 clients, 4 coiffeuses, 4 services et 25 rendez-vous confirmés (3 pages de liste).
* **Cas limites du seeder** : un rendez-vous annulé (présent dans la base, mais caché) et une coiffeuse sans aucun rendez-vous.
* **Affichage efficace** : la liste charge les clients, coiffeuses et services avec `with()`, pour éviter une requête par ligne.
* **Liste vide** : le message « Aucun rendez-vous pour le moment » s'affiche.
* **Adresse invalide** : `/rendez-vous/abc` ou un numéro inexistant répond 404.
* **Visibilité côté serveur** : un rendez-vous annulé n'apparaît pas dans la liste, et son détail, sa modification et sa suppression répondent 404.
* **Validation** : `RendezVousRequest` (Form Request) vérifie la date (pas dans le passé), l'heure, l'existence du client, de la coiffeuse et du service, ainsi que le créneau libre de la coiffeuse. Les erreurs s'affichent en français sans perdre la saisie (`old()`).
* **Réussite** : chaque création, modification ou suppression redirige et affiche un message de confirmation.
* **Transaction** : non nécessaire. Réserver, modifier ou supprimer un rendez-vous fait une seule écriture. La contrainte unique (`coiffeuse_id`, `date`, `heure`) de la base protège aussi le créneau si deux réservations arrivent en même temps.

## Récits utilisateurs

Les récits sont aussi affichés sur la page `/recits` de l'application.

Récits à réaliser : US-01 (chapitre 7), puis US-03 et US-02 dans les prochains chapitres.

### US-01 – Réserver un rendez-vous

**En tant que** client du salon,
**je veux** réserver un créneau de coiffure en choisissant le coiffeur et le type de soin,
**afin de** planifier mon rendez-vous rapidement sans avoir à téléphoner au salon.

**Statut : Complété** (chapitre 7, Laravel)

Critères d'acceptation :

* Le système vérifie qu'un créneau avec une même coiffeuse n'est pas déjà réservé.
* L'utilisateur reçoit les informations de sa réservation, incluant la date et le tarif du service.
* Un formulaire permet de créer un rendez-vous.

Critères ajoutés au chapitre 7 pour compléter le CRUD :

* La liste des rendez-vous est paginée et affiche la date, l'heure, le client, la coiffeuse, le service et le tarif.
* Un formulaire prérempli permet de modifier un rendez-vous, avec la même vérification du créneau.
* Un rendez-vous peut être supprimé après confirmation.
* Un rendez-vous annulé n'est pas affiché.

Critères ajoutés au chapitre 8 :

* Le client peut joindre une photo d'inspiration facultative (JPG, PNG ou WebP, 4 Mo au maximum), visible dans le détail.
* La photo peut être remplacée ou supprimée seule, sans supprimer le rendez-vous.
* Une recherche par client, coiffeuse ou service affiche au plus 8 rendez-vous, avec un lien vers leur détail.
* L'interface est offerte en français et en anglais.

Critères ajoutés au chapitre 9 :

* Il faut être connecté pour réserver; le rendez-vous appartient au compte connecté.
* Le client voit ses rendez-vous dans Mon compte, et seulement les siens.
* Seul le client propriétaire peut modifier son rendez-vous; un autre compte reçoit 403.
* Le gérant consulte l'agenda de tous les rendez-vous et la recherche; un client y reçoit 403.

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

Le récit US-01 est reconstruit dans Laravel avec Eloquent et Blade, et la ressource rendez-vous offre toutes les opérations CRUD. Au chapitre 8, elle a reçu une photo d'inspiration, une recherche JSON asynchrone, une interface en français et en anglais, et une feuille de style adaptée aux petits écrans. Au chapitre 9, l'application a reçu l'inscription avec reCAPTCHA, la connexion avec une limite de tentatives, un accueil public, Mon compte, une section réservée au gérant et une policy qui réserve la modification au propriétaire. US-02 et US-03 ne sont pas encore réalisés.
