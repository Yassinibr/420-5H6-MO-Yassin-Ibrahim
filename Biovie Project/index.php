<?php

session_start();

require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/classes/Routeur.php';
require_once __DIR__ . '/controllers/RendezVousController.php';

$controleur = new ControleurRendezVous($pdo);

$routeur = new Routeur($controleur);

$routeur->router();