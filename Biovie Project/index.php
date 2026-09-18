<?php

session_start();

require_once 'config/connexion.php';
require_once 'config/securite.php';

function afficherErreur($code)
{
    http_response_code($code);

    $fichier = __DIR__ . '/views/erreurs/' . $code . '.php';

    if (file_exists($fichier)) {
        require $fichier;
    } else {
        echo '<h1>Erreur ' . $code . '</h1>';
    }
}

$action = $_GET['action'] ?? 'accueil';

switch ($action) {
    case 'ajouter-rendez-vous':
        require_once 'controllers/RendezVousController.php';
        ajouterRendezVousAction($pdo);
        break;

    case 'nouveau-rendezvous':
        require_once 'controllers/RendezVousController.php';
        afficherFormulaireRendezVous();
        break;

    case 'supprimer-rendezvous':
        require_once 'controllers/RendezVousController.php';

        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo '<h1>400 - ID manquant</h1>';
            break;
        }

        supprimerRendezVousAction($pdo, (int) $_GET['id']);
        break;

    case 'rendezvous':
        require_once 'controllers/RendezVousController.php';

        if (isset($_GET['id'])) {
            afficherDetailRendezVous($pdo, (int) $_GET['id']);
        } else {
            afficherRendezVous($pdo);
        }

        break;
    
    case 'test-500':
        afficherErreur(500);
        break;

    case 'admin':
        afficherErreur(403);
        break;

    case 'accueil':
        echo '<h1>Biovie Coiffure & Soins</h1>';
        echo '<p>Bienvenue sur notre application.</p>';
        break;

    default:
        afficherErreur(404);
        break;
}