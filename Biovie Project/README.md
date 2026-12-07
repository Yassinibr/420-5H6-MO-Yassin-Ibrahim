## Version du projet

Version : Chapitre 5 – Docker et intégration continue

Branche de développement : `chapitre-05-docker`

## Exécuter le projet avec Docker

L'application fonctionne avec PHP 8.2, Apache et MySQL 8.4 dans des conteneurs Docker. Les fichiers Docker se trouvent à la racine du dépôt; le code de l'application reste dans `Biovie Project/`.

Prérequis : Git, Docker Desktop (avec WSL 2) et un éditeur.

Depuis la racine du dépôt, au premier démarrage seulement :

```powershell
Copy-Item .env.example .env
```

Adaptez ensuite `.env` à votre poste. Ce fichier n'entre ni dans Git ni dans l'image.

Démarrer :

```powershell
docker compose config --quiet
docker compose up --build -d
docker compose ps
```

* Application : http://localhost:8080/rendezvous
* MySQL (Workbench) : `127.0.0.1`, port `3307`, avec `DB_USERNAME` et `DB_PASSWORD` de `.env`

L'application joint MySQL par le nom de service `db`, sur le port 3306 du réseau Docker.

Arrêter et redémarrer :

```powershell
docker compose stop
docker compose start
docker compose down
docker compose up -d
```

`docker compose down` conserve le volume `mysql_data` et donc les données.

### Reconstruire la base de données

Les scripts de `database/init` créent les tables et les données de démonstration seulement quand le volume `mysql_data` est vide. Pour repartir volontairement d'une base vide (toutes les données ajoutées seront perdues) :

```powershell
docker compose down -v
docker compose up -d
```

### Intégration continue

Le workflow `.github/workflows/ci.yml` construit l'image Docker et vérifie la syntaxe de `index.php` à chaque push et pull request.

## Fonctionnalités du chapitre 4

L'application permet actuellement :

* d'afficher la liste des rendez-vous;
* d'afficher le détail d'un rendez-vous;
* de créer un rendez-vous;
* de modifier un rendez-vous;
* de supprimer un rendez-vous après confirmation;
* de vérifier la disponibilité d'un créneau pour une coiffeuse;
* de gérer les erreurs HTTP 400, 403, 404, 405 et 500;
* de protéger les formulaires avec un jeton CSRF;
* d'utiliser des modèles et contrôleurs orientés objet;
* de partager une connexion PDO entre les modèles;
* d'utiliser une classe Vue pour centraliser l'affichage;
* d'utiliser un routeur avec des URLs lisibles;
* de créer un compte avec un mot de passe haché;
* de se connecter et de se déconnecter;
* d'utiliser les sessions PHP;
* d'afficher le nom de l'utilisateur connecté dans le template;
* d'utiliser Xdebug avec VS Code pour le débogage.

## Récits utilisateurs

### US-01 – Réserver un rendez-vous

**En tant que** client du salon,
**je veux** réserver un créneau de coiffure en choisissant le coiffeur et le type de soin,
**afin de** planifier mon rendez-vous rapidement sans avoir à téléphoner au salon.

**Statut : En cours**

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

Le chapitre 4 est fonctionnel pour la gestion des rendez-vous, la modification des rendez-vous et l'authentification des utilisateurs.

Les fonctionnalités non réalisées sont identifiées dans les récits utilisateurs et ne sont pas présentées comme complétées.