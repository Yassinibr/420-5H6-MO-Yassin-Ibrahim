# Biovie Coiffure & Soins

Application web d'un salon de coiffure :
* réservation de rendez-vous avec photo d'inspiration;
* boutique de produits capillaires filtrable par type de cheveux (page Vue);
* gestion du stock par le gérant;
* API JSON protégée par jeton pour l'application mobile.

## Remise du projet final

| Élément | Valeur |
|---|---|
| Dépôt Git | https://github.com/Yassinibr/420-5H6-MO-Yassin-Ibrahim |
| Application publiée (HTTPS) | **https://biovie.onrender.com** (plan gratuit de Render : la première visite après 15 minutes sans activité prend environ 1 minute) |
| Branche de travail | `projet-final` |
| Version remise | étiquette `projet-final` |
| Collection Postman | `testpostman/` |
| Tests et CI | `tests/Feature/`, `.github/workflows/ci.yml` |

L'application PHP du chapitre 4 reste accessible avec l'étiquette `projet-chapitre-04`. Chaque chapitre a son étiquette `projet-chapitre-XX`.

## Environnement

| Élément | Développement (Docker) | Production (Render) |
|---|---|---|
| Laravel | 12 | 12 |
| PHP | 8.2 (image `php:8.2-apache`) | même image |
| Base de données | MySQL 8.4 (`mysql:8.4`) | PostgreSQL (Supabase) |
| Photos | `storage/app/private` | Supabase Storage (S3, privé) |
| Frontend | Vue 3 + Vite 7, compilé avec Node 22 | compilé dans l'image |
| Adresse | http://localhost:8080 | HTTPS fourni par Render |
| MySQL depuis le poste (Workbench) | `127.0.0.1`, port `3307` | — |

Apache sert uniquement le dossier `public/` de Laravel (`docker/apache-vhost.conf`). Les données MySQL locales sont conservées dans le volume Docker `laravel_mysql_data`.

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
docker compose run --rm node npm ci
docker compose run --rm node npm run build
```

* `Copy-Item` crée le fichier local `.env` à partir du modèle. Ne le refaites pas sur un `.env` déjà configuré.
* `composer install` crée `vendor/` dans le dossier du projet, qui est monté dans le conteneur.
* `key:generate` écrit la clé `APP_KEY` dans `.env`.
* `migrate:fresh --seed` supprime toutes les tables, les recrée avec les migrations, puis ajoute le catalogue et les données de démonstration. Utilisez-la seulement sur la base locale jetable.
* `npm ci` puis `npm run build` compilent la page Vue dans `public/build`. Ils passent par le service `node` de `compose.yaml` (Node 22), sans installer Node sur le poste. Ce service ne démarre pas avec `docker compose up`.

### Compiler le frontend

```powershell
docker compose run --rm node npm run build
```

Après une modification d'un fichier de `resources/js/`, relancez cette commande, puis actualisez la page. En production et dans le CI, le frontend est compilé automatiquement par l'étape Node du `Dockerfile`.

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

## API JSON (chapitre 11)

L'API expose les **rendez-vous** avec un CRUD complet. Elle est destinée à l'application mobile du cours 420-5J6. Laravel ajoute le préfixe `/api` aux routes de `routes/api.php`.

### Authentification par jeton (Sanctum)

1. Le client envoie son courriel et son mot de passe à `POST /api/login`. Il reçoit un jeton Bearer, valide 24 heures.
2. Il envoie ce jeton à chaque requête dans l'en-tête `Authorization: Bearer <jeton>`, avec `Accept: application/json`.
3. `POST /api/logout` révoque le jeton. Réutilisé ensuite, il donne 401.

**Toutes les routes des rendez-vous exigent le jeton, même les lectures.** Un rendez-vous contient des données personnelles (client, horaire), il n'est donc pas public. Un client reçoit seulement ses rendez-vous; le gérant reçoit l'agenda complet.

Le propriétaire d'un rendez-vous créé est **toujours le compte du jeton**. Un champ `user_id` envoyé par le client est ignoré.

### Contrat

| Méthode et chemin | Paramètres | Accès | Réponses |
|---|---|---|---|
| `POST /api/login` | `email`, `password` | public, **6 essais/minute** | 200 (`token`, `expires_at`, `user`), 422, 429 |
| `POST /api/logout` | — | jeton | 204, 401 |
| `GET /api/rendez-vous` | `page` (facultatif) | jeton : ses rendez-vous (client) ou tous (gérant) | 200 avec `data`, `links`, `meta` (10 par page), 401 |
| `GET /api/rendez-vous/{id}` | identifiant dans l'URL | jeton + policy `view` (propriétaire ou gérant) | 200, 401, 403, 404 (absent ou annulé) |
| `POST /api/rendez-vous` | `date` (AAAA-MM-JJ), `heure` (HH:MM), `coiffeuse_id`, `service_id` | jeton + policy `create` | 201, 401, 422 (dont créneau déjà pris), 429 |
| `PUT /api/rendez-vous/{id}` | les 4 champs (tous requis) | jeton + policy `update` (**propriétaire seulement**) | 200, 401, 403, 404, 422 |
| `PATCH /api/rendez-vous/{id}` | seulement les champs à changer | jeton + policy `update` | 200, 401, 403, 404, 422 |
| `DELETE /api/rendez-vous/{id}` | — | jeton + policy `delete` (propriétaire ou gérant) | 204, 401, 403, 404 |

* **Limites** : 6 connexions par minute (`throttle:6,1`) et 60 requêtes par minute sur les routes protégées (`throttle:60,1`). Au-delà, l'API répond 429.
* **Ordre des contrôles d'une écriture** : `auth:sanctum` (401), puis la policy dans `RendezVousApiRequest::authorize()` (403), puis la validation (422).
* **Erreurs** : elles sont toujours en JSON sous `/api`, même sans en-tête `Accept`. Les messages 403 et 404 sont courts (« Cette action n'est pas autorisée pour ce compte. », « Ressource introuvable. ») et ne montrent jamais de trace interne.
* **Champs renvoyés** (`RendezVousResource`) : seulement les champs utiles. Il n'y a ni courriel, ni mot de passe, ni chemin de fichier interne. `with()` charge le client, la coiffeuse et le service sans requête par ligne (problème N+1).

### Exemple réel de réponse

`POST /api/rendez-vous` avec le jeton de `client1@biovie.test`, et un `user_id` de 3 envoyé volontairement (il est ignoré) : réponse **201 Created**.

```json
{
  "data": {
    "id": 27,
    "date": "2027-02-05",
    "heure": "10:00",
    "statut": "Confirmé",
    "a_une_photo": false,
    "client": { "id": 2, "nom": "Sophie Tremblay" },
    "coiffeuse": { "id": 1, "nom": "Julie Côté", "specialite": "Coloration" },
    "service": { "id": 2, "nom": "Coupe homme", "prix": 35, "duree_minutes": 30 }
  }
}
```

### Postman

Le dossier `testpostman/` contient :

* `Biovie-API.postman_collection.json` : 12 requêtes avec leurs vérifications. La connexion, les cinq requêtes CRUD (lister, détail, créer, modifier avec `PUT`, supprimer) et l'écriture **sans jeton** (401) sont obligatoires. Les autres essais montrent les autres refus : détail absent (404), création invalide (422), modification d'un rendez-vous d'un autre client (403), déconnexion (204) et écriture avec le jeton révoqué (401).
* `Biovie-local.postman_environment.json` : l'environnement « Biovie local » (`host` = `http://localhost:8080`).

Utilisation :

1. Dans Postman, faites **Import** des fichiers de `testpostman/`, puis choisissez l'environnement **Biovie local** (ou **Biovie production**, pour le site en ligne https://biovie.onrender.com).
2. Dans l'environnement, entrez le mot de passe du compte de démonstration dans `mot_de_passe` (valeur actuelle seulement). Le fichier n'en contient aucun.
3. Lancez les requêtes dans l'ordre, ou toute la collection avec le **Collection Runner**. La requête de connexion enregistre le jeton dans `{{jeton_postman}}`; les écritures l'utilisent avec **Bearer Token**. La dernière requête vide la variable.

Ne partagez jamais un environnement exporté qui contient un jeton ou un mot de passe.

### Tests de l'API

`tests/Feature/RendezVousApiTest.php` (21 tests) vérifie :

* la connexion : vrai jeton utilisable, 422, et 429 à la 7e tentative;
* la révocation à la déconnexion;
* le 401 sans jeton (lectures et écritures);
* la liste paginée, limitée aux rendez-vous du client;
* le 200, le 403 et le 404 du détail;
* la création au nom du compte du jeton (201);
* le 422 et le créneau déjà pris;
* le `PUT` complet, et le `PATCH` partiel qui vérifie aussi le créneau;
* le 403 pour un autre compte et pour le gérant, avec des données inchangées;
* le 204 à la suppression;
* le 429 après 60 requêtes par minute.

`Sanctum::actingAs()` simule le compte : le CI n'a besoin d'aucun vrai jeton.

## Tests automatisés

### Lancer les tests

```powershell
docker compose exec app php artisan test
```

Pour lancer un seul fichier ou un seul test :

```powershell
docker compose exec app php artisan test tests/Feature/AutorisationTest.php
docker compose exec app php artisan test --filter=un_autre_client_recoit_403
```

Sous Windows, le dossier monté rend le premier test lent (environ 20 secondes, le temps de créer les tables). Dans le CI, les 95 tests prennent quelques secondes.

### Base de données de test isolée

* `phpunit.xml` impose SQLite en mémoire (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`) avec `force="true"`. Ces valeurs l'emportent même si une variable `DB_CONNECTION` existe déjà.
* `RefreshDatabase` recrée les tables pour chaque test. Les factories créent seulement les données dont le scénario a besoin.
* **Garde-fou** : `tests/TestCase.php` arrête les tests si la connexion n'est pas SQLite en mémoire, *avant* que `RefreshDatabase` n'efface quoi que ce soit. La base MySQL de développement n'est jamais touchée (vérifié : même nombre de rendez-vous avant et après les tests).
* `phpunit.xml` contient aussi une `APP_KEY` et des clés reCAPTCHA réservées aux tests. Ce ne sont pas des secrets : le CI n'a pas de fichier `.env`.

### Services externes simulés

* **reCAPTCHA** : `Http::fake()` simule la réponse de Google (succès, refus ou service injoignable). `Http::preventStrayRequests()` (dans `TestCase`) fait échouer tout test qui tenterait un vrai appel réseau.
* **Fichiers** : `Storage::fake('local')` remplace le disque. Les photos des tests ne sont jamais écrites dans `storage/`.

### Ce qui est testé

Pour chaque fonctionnalité, les tests vérifient le cas qui doit réussir et les refus pertinents. Pour chaque écriture refusée, ils vérifient aussi que la base n'a pas changé (nombre de lignes ou valeurs identiques avant et après).

| Fichier | Fonctionnalité | Cas vérifiés |
|---|---|---|
| `ConsultationTest` | Accueil, Mon compte, détail, agenda | accueil public sans données de clients; Mon compte exige une connexion et n'affiche que ses propres rendez-vous; détail avec date et tarif (US-01); 404 inexistant, `/abc` et annulé; 403 pour un autre client; agenda paginé (10 + 2) sans annulés; liste vide |
| `EcritureRendezVousTest` | US-01 : réserver, modifier, supprimer | réservation au nom de la personne connectée même si `user_id` est injecté; visiteur refusé; **créneau déjà pris refusé**; même créneau avec une autre coiffeuse accepté; données invalides refusées; formulaire prérempli et modification; garder son propre créneau; modification invalide sans changement; suppression; pas de suppression par `GET` |
| `PhotoInspirationTest` | Photo d'inspiration | chemin en base et fichier sur le disque; PDF refusé; image de plus de 4 Mo refusée; modification sans fichier qui garde la photo; remplacement qui supprime l'ancien fichier; poubelle qui retire seulement la photo; 403 pour un autre client; suppression du rendez-vous qui supprime la photo |
| `RechercheEtLangueTest` | Recherche JSON et langues | 8 résultats au maximum, sans courriel; chaque mot doit correspondre; annulés exclus; liste vide; 422 si moins de 2 ou plus de 50 caractères; `%` cherché comme du texte; 403 pour un client; langue conservée en session et `lang="en"`; langue non offerte refusée; contenus saisis non traduits |
| `InscriptionTest` | Inscription et reCAPTCHA | compte client créé, mot de passe haché, connecté; Google appelé côté serveur avec la clé secrète; rôle impossible à choisir; clé secrète absente du HTML; confirmations différentes refusées; courriel déjà utilisé; reCAPTCHA absent (Google non appelé), refusé ou Google injoignable : **aucun compte créé** |
| `ConnexionTest` | Connexion et déconnexion | connexion valide; mauvais mot de passe; **après 5 échecs, même le bon mot de passe est refusé**; blocage levé après 61 secondes (`travel()`); `guest` renvoie vers Mon compte; déconnexion; pas de déconnexion par `GET` |
| `AutorisationTest` | Rôle et policy | agenda : visiteur redirigé, client 403, gérant 200; menu adapté au rôle; **un autre client et le gérant reçoivent 403** sur le formulaire et l'enregistrement, et les données restent intactes; le 403 arrive avant la validation; suppression refusée à un autre client; bouton Modifier affiché seulement au propriétaire |

### Les tests détectent vraiment les erreurs

Pour trois tests importants, on a volontairement introduit une erreur dans l'application, vérifié que le test échouait, puis remis le code d'origine :

* retrait du filtre des rendez-vous annulés dans Mon compte → `mon_compte_affiche_seulement_les_rendez_vous_de_la_personne_connectee` échoue;
* retrait de la règle du créneau unique → `un_creneau_deja_reserve_pour_la_meme_coiffeuse_est_refuse` échoue (erreur SQL au lieu du message);
* policy `update` qui renvoie toujours `true` → 4 tests d'`AutorisationTest` échouent.

## Intégration continue

Le workflow `.github/workflows/ci.yml` s'exécute à chaque push et pull request :

1. il construit l'image Docker de Laravel à partir d'un clone neuf;
2. il vérifie la syntaxe de `public/index.php`;
3. dans un conteneur jetable créé à partir de cette image, il installe les dépendances de développement (PHPUnit) et lance `php artisan test`.

Le CI n'utilise aucun secret : la base de test est SQLite en mémoire, et reCAPTCHA est simulé.

## Travail avec un agent IA

* **Agent** : Claude Code (modèle Claude Opus 5.5), dans l'application de bureau Claude.
* **Critère visé** : US-01 / chapitre 9, « Seul le client propriétaire peut modifier son rendez-vous; un autre compte reçoit 403 ».
* **Test** : `tests/Feature/AutorisationTest.php`, `test_un_autre_client_recoit_403_sur_le_formulaire_et_l_enregistrement` (avec `test_le_gerant_ne_peut_pas_modifier_le_rendez_vous_d_un_client`).
* **Commit** : `8768cef` (« Tests d'autorisation : section du gérant et policy du propriétaire »).
* **Exemple de prompt** :

  > Pour le critère « seul le propriétaire peut modifier son rendez-vous », écris des tests Laravel qui réutilisent la policy existante (`RendezVousPolicy`). Vérifie qu'un autre client et le gérant reçoivent 403 sur `GET /rendez-vous/{id}/edit` et sur `PUT /rendez-vous/{id}`, même sans passer par le bouton, et que les données du rendez-vous restent identiques après la tentative. Utilise la base SQLite en mémoire et les factories. Ne modifie pas le code de l'application.

* **Vérifications** :
  * relecture des assertions;
  * exécution des tests (réussis);
  * policy `update` modifiée volontairement pour renvoyer `true` : le test échoue, ce qui prouve qu'il détecte une permission manquante;
  * même parcours vérifié sur l'application en marche, par des requêtes HTTP de client2 sur le rendez-vous de client1 (403 pour le formulaire et l'enregistrement, données inchangées).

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
| GET | `/boutique?type=secs&page=1` | Boutique (page Vue) : produits filtrés par type de cheveux | public |
| GET | `/api/produits?type=secs&page=1` | API JSON des produits (lue par la page Vue) | public, 60 requêtes/minute |
| GET | `/gestion/stock` | Liste des produits et de leur stock | gérant (`role:gerant`) |
| PUT | `/gestion/stock/{produit}` | Met à jour la quantité en stock | gérant (`role:gerant`) |

Aucune écriture n'utilise `GET` : les formulaires envoient `POST`, avec `@method('PUT')` ou `@method('DELETE')` et le jeton `@csrf`.

## Projet final : boutique Vue (US-02) et gestion du stock (US-03)

### Page Boutique en Vue (chapitre 12)

* **Fonctionnement** : `resources/views/boutique.blade.php` fournit le point de montage `#boutique`, l'adresse de l'API et les textes traduits. `resources/js/components/Boutique.vue` lit `GET /api/produits` avec axios.
* **États gérés** : chargement (indicateur animé), liste de produits, aucun produit pour ce type, erreur (message et bouton « Réessayer »), et pagination (Précédent / Suivant).
* **Actualisation** : le filtre et la page sont dans l'adresse (`/boutique?type=secs&page=2`). La page s'affiche donc pareil après une actualisation, et les boutons Précédent / Suivant du navigateur fonctionnent.
* **Affichage sûr** : tout le contenu reçu passe par `{{ }}`, que Vue échappe. Aucun `v-html`.
* **Aucun secret dans le navigateur** : la page lit seulement une API publique, et la quantité exacte en stock n'est jamais envoyée (seulement `en_stock`).

### US-02 – Filtrer les produits

* **Données** : la migration `add_type_cheveux_to_produits_table` ajoute `type_cheveux` (`secs`, `gras`, `normaux`, `boucles`, `colores`; `NULL` = convient à tous).
* **Filtre** : il garde le type choisi et les produits pour tous les types. Un type inconnu donne 422.
* **Ordre** : les produits disponibles sont affichés d'abord, et un produit à 0 porte « Rupture de stock ».

### US-03 – Mettre à jour le stock

* **Accès** : `/gestion/stock` est réservée au gérant (`auth` + `role:gerant`). Un client reçoit 403.
* **Validation** : entier de 0 à 9999. Chaque produit a son propre sac d'erreurs, donc le message s'affiche sous la bonne ligne.
* **Protection** : `stock` n'est pas dans le `$fillable` de `Produit`. Seul `GestionStockController` peut le modifier.
* **Effet** : un stock mis à 0 s'affiche aussitôt « Rupture de stock » dans la boutique.

## Déploiement (chapitre 13)

### Architecture

| Rôle | Service |
|---|---|
| Application (HTTPS) | **Render**, service web Docker décrit par `render.yaml` |
| Base de données persistante | **Supabase PostgreSQL** (pooler de session, IPv4) |
| Photos persistantes | **Supabase Storage**, compartiment **privé** `photos`, par l'API compatible S3 |

Le disque de Render est éphémère : il est effacé à chaque redéploiement. Les photos sont donc stockées dans Supabase Storage (`PHOTOS_DISK=s3`) et restent accessibles après un redémarrage ou un redéploiement. Elles passent toujours par la route autorisée `/rendez-vous/{id}/photo`.

### Déploiement continu

* `render.yaml` fixe `autoDeployTrigger: checksPass`. Render déploie un commit de `main` **seulement après la réussite du CI** GitHub (tests et compilation).
* L'image est construite à partir du `Dockerfile`. Son étape Node compile Vue, puis l'image PHP inclut `public/build`.
* Au démarrage, `docker/demarrer.sh` :
  1. écoute sur le port `$PORT` de Render;
  2. met en cache la configuration, les routes et les vues;
  3. lance `php artisan migrate --force` (sans effacer de données);
  4. lance `ProductionSeeder` (catalogue et compte gérant, idempotent).

### Sécurité de la production

* `APP_DEBUG=false` : les pages d'erreur ne montrent ni trace, ni requête SQL, ni chemin interne. Les erreurs de l'API sont des messages JSON courts.
* Le cookie de session est sécurisé : `SESSION_SECURE_COOKIE=true` (HTTPS seulement), `httponly`, `SameSite=Lax`, et `SESSION_ENCRYPT=true`.
* `trustProxies` (dans `bootstrap/app.php`) : Laravel sait que la requête d'origine est en HTTPS derrière le proxy de Render.
* Les journaux vont sur `stderr` (console de Render), au niveau `warning`.
* **Tous les secrets** (clé `APP_KEY`, URL de la base, clés Supabase et reCAPTCHA, mot de passe du gérant) sont saisis **seulement dans Render**. Ils n'apparaissent ni dans Git, ni dans l'image, ni dans le HTML.

### Variables configurées chez Render

| Variable | Valeur |
|---|---|
| `APP_KEY` | secret : `docker compose exec app php artisan key:generate --show` |
| `APP_URL` | adresse HTTPS donnée par Render |
| `APP_ENV`, `APP_DEBUG` | `production`, `false` (dans `render.yaml`) |
| `DB_CONNECTION`, `DB_URL` | `pgsql`, et l'URL secrète du *session pooler* Supabase avec `?sslmode=require` |
| `PHOTOS_DISK`, `AWS_BUCKET` | `s3`, `photos` |
| `AWS_ENDPOINT`, `AWS_DEFAULT_REGION` | `https://<projet>.storage.supabase.co/storage/v1/s3`, région du projet |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` | secret : clés S3 créées dans Supabase |
| `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY` | secret : clés reCAPTCHA v2 pour le domaine `onrender.com` |
| `GERANT_EMAIL`, `GERANT_PASSWORD` | secret : compte gérant créé au premier déploiement |
| `SESSION_SECURE_COOKIE`, `SESSION_ENCRYPT`, `LOG_CHANNEL` | `true`, `true`, `stderr` (dans `render.yaml`) |

### Vérification avant le déploiement

L'image finale a été lancée en local en mode production :
* avec `APP_DEBUG=false`, PostgreSQL 16 et un émulateur S3 (adobe/s3mock);
* pages publiques et page Vue (script compilé servi);
* connexion du gérant créé par `ProductionSeeder`, stock, agenda, réservation;
* recherche insensible à la casse sur PostgreSQL;
* API avec jeton;
* page 404 sans détail interne;
* photo enregistrée dans S3, **toujours accessible après le redémarrage du conteneur**, remplacée puis supprimée;
* stock modifié conservé au redéploiement.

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

**Statut : Complété** (projet final, page Vue)

Critères d'acceptation :

* La boutique est publique et affiche le nom, la description, le type de cheveux, le prix et la disponibilité de chaque produit.
* Un filtre permet de choisir un type de cheveux; il affiche les produits de ce type et ceux qui conviennent à tous.
* Le filtre choisi reste après une actualisation de la page.
* La page indique clairement le chargement, l'absence de produit et une erreur de chargement.

### US-03 – Mettre à jour le stock

**En tant que** gestionnaire du salon,
**je veux** mettre à jour la quantité en stock d'un produit capillaire,
**afin de** éviter de vendre des articles qui sont en rupture de stock.

**Statut : Complété** (projet final)

Critères d'acceptation :

* Seul le gérant peut ouvrir la gestion du stock et enregistrer une quantité; un client reçoit 403.
* La quantité doit être un entier de 0 à 9999; une valeur invalide est refusée et le stock reste inchangé.
* Un produit dont le stock est à 0 s'affiche « Rupture de stock » dans la boutique.

## État de la remise

Les trois récits sont complétés :

* **US-01** : rendez-vous avec CRUD complet, photo d'inspiration, recherche, policy du propriétaire et API JSON.
* **US-02** : boutique Vue filtrable par type de cheveux.
* **US-03** : gestion du stock réservée au gérant.

L'application est aussi offerte en français et en anglais, avec l'inscription protégée par reCAPTCHA et la connexion limitée en tentatives. Le CI compile le frontend et exécute les tests. Le déploiement continu sur Render a lieu après la réussite du CI.
