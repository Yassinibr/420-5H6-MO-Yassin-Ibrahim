<?php

require_once __DIR__ . '/../models/Compte.php';
require_once __DIR__ . '/../classes/Vue.php';
require_once __DIR__ . '/../classes/Authentification.php';
require_once __DIR__ . '/../config/securite.php';

class ControleurUtilisateur
{
    private $modele;

    public function __construct($pdo)
    {
        $this->modele = new Compte($pdo);
    }

    public function afficherInscription()
    {
        if (Authentification::estConnecte()) {
            header('Location: /');
            exit;
        }

        Vue::afficher('utilisateur/inscription');
    }

    public function inscrire()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            require __DIR__ . '/../views/erreurs/405.php';
            return;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (!verifierTokenCSRF($token)) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $identifiant = trim($_POST['identifiant'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        if (
            $nom === '' ||
            $identifiant === '' ||
            $motDePasse === '' ||
            $confirmation === ''
        ) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        if ($motDePasse !== $confirmation) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        if ($this->modele->trouverParIdentifiant($identifiant)) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        $motDePasseHash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $this->modele->creer(
            $nom,
            $identifiant,
            $motDePasseHash
        );

        header('Location: /connexion');
        exit;
    }

    public function afficherConnexion()
    {
        if (Authentification::estConnecte()) {
            header('Location: /');
            exit;
        }

        Vue::afficher('utilisateur/connexion');
    }

    public function connecter()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            require __DIR__ . '/../views/erreurs/405.php';
            return;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (!verifierTokenCSRF($token)) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        $identifiant = trim($_POST['identifiant'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        $compte = $this->modele->trouverParIdentifiant($identifiant);

        if (!$compte || !password_verify($motDePasse, $compte['mot_de_passe'])) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        Authentification::connecter($compte);

        header('Location: /');
        exit;
    }
    
    public function deconnecter()
    {
        Authentification::deconnecter();

        header('Location: /');
        exit;
    }
}