<?php

session_start();

require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/controllers/RendezVousController.php';

$controleur = new ControleurRendezVous($pdo);

$action = $_GET['action'] ?? 'accueil';

switch ($action) {

    case 'rendezvous':
        if (isset($_GET['id'])) {
            $controleur->afficherDetail((int) $_GET['id']);
        } else {
            $controleur->afficherListe();
        }
        break;

    case 'nouveau-rendezvous':
        $controleur->afficherFormulaire();
        break;

    case 'ajouter-rendez-vous':
        $controleur->ajouter();
        break;

    case 'supprimer-rendezvous':
        if (!isset($_GET['id'])) {
            http_response_code(400);
            require __DIR__ . '/views/erreurs/400.php';
            break;
        }

        $controleur->supprimer((int) $_GET['id']);
        break;

    case 'modifier-rendezvous':
    if (!isset($_GET['id'])) {
        http_response_code(400);
        require __DIR__ . '/views/erreurs/400.php';
        break;
    }

    $controleur->modifier((int) $_GET['id']);
    break;

    case 'accueil':
        echo '<h1>Biovie Coiffure & Soins</h1>';
        echo '<p>Bienvenue sur notre application.</p>';
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/views/erreurs/404.php';
        break;
}