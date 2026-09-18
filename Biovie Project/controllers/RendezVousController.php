<?php

require_once 'models/RendezVous.php';

function afficherRendezVous($pdo)
{
    $rendezVous = getAllRendezVous($pdo);

    require 'views/rendezvous/liste.php';
}

function afficherDetailRendezVous($pdo, $id)
{
    $rendezVous = getRendezVousById($pdo, $id);

    if (!$rendezVous) {
        http_response_code(404);
        echo '<h1>404 - Rendez-vous introuvable</h1>';
        return;
    }

    require 'views/rendezvous/detail.php';
}

function afficherFormulaireRendezVous()
{
    require 'views/rendezvous/formulaire.php';
}

function ajouterRendezVousAction($pdo)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo '<h1>405 - Méthode non autorisée</h1>';
        return;
    }

    $token = $_POST['csrf_token'] ?? '';

    if (!verifierTokenCSRF($token)) {
        http_response_code(400);
        echo '<h1>400 - Requête invalide</h1>';
        return;
    }

    $date = $_POST['date'] ?? '';
    $heure = $_POST['heure'] ?? '';
    $idClient = $_POST['id_client'] ?? '';
    $idCoiffeuse = $_POST['id_coiffeuse'] ?? '';
    $idService = $_POST['id_service'] ?? '';


    if (
        empty($date) ||
        empty($heure) ||
        !filter_var($idClient, FILTER_VALIDATE_INT) ||
        !filter_var($idCoiffeuse, FILTER_VALIDATE_INT) ||
        !filter_var($idService, FILTER_VALIDATE_INT)
    ) {
        http_response_code(400);
        echo '<h1>400 - Données invalides</h1>';
        return;
    }

    if (rendezVousExiste($pdo, $date, $heure, $idCoiffeuse)) {
        http_response_code(400);
        echo '<h1>400 - Créneau indisponible</h1>';
        echo '<p>Cette coiffeuse a déjà un rendez-vous à cette date et cette heure.</p>';
        echo '<a href="index.php?action=nouveau-rendezvous">Retour au formulaire</a>';
        exit;
    }

    ajouterRendezVous(
        $pdo,
        $date,
        $heure,
        'Confirmé',
        $idClient,
        $idCoiffeuse,
        $idService
    );

    header('Location: index.php?action=rendezvous');
    exit;
}

function supprimerRendezVousAction($pdo, $id)
{
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $rendezVous = getRendezVousById($pdo, $id);

        if (!$rendezVous) {
            http_response_code(404);
            echo '<h1>404 - Rendez-vous introuvable</h1>';
            return;
        }

        require 'views/rendezvous/confirmation-suppression.php';
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo '<h1>405 - Méthode non autorisée</h1>';
        return;
    }

    $token = $_POST['csrf_token'] ?? '';

    if (!verifierTokenCSRF($token)) {
        http_response_code(400);
        echo '<h1>400 - Requête invalide</h1>';
        return;
    }

    supprimerRendezVous($pdo, $id);

    header('Location: index.php?action=rendezvous');
    exit;
}