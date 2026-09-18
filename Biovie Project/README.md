## Version du projet

Version : Chapitre 4 – MVC orienté objet, routage et authentification

Branche de développement : `chapitre-04-poo-authentification`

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