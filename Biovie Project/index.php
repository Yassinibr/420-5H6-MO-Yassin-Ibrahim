<?php

session_start();

require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/classes/Routeur.php';
require_once __DIR__ . '/controllers/RendezVousController.php';
require_once __DIR__ . '/controllers/UtilisateurController.php';
require_once __DIR__ . '/classes/Authentification.php';

$controleur = new ControleurRendezVous($pdo);

$controleurUtilisateur = new ControleurUtilisateur($pdo);

$routeur = new Routeur($controleur, $controleurUtilisateur);

$routeur->router();