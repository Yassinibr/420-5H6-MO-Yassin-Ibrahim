<?php

class Routeur
{
    private $controleur;
    private $controleurUtilisateur;

    public function __construct($controleur, $controleurUtilisateur)
    {
        $this->controleur = $controleur;
        $this->controleurUtilisateur = $controleurUtilisateur;
    }

    public function router()
    {
        $url = $_GET['url'] ?? '';

        $url = trim($url, '/');

        if ($url === '') {
            echo '<h1>Biovie Coiffure & Soins</h1>';
            echo '<p>Bienvenue sur notre application.</p>';
            return;
        }

        $parties = explode('/', $url);

        switch ($parties[0]) {

            case 'rendezvous':
                if (isset($parties[1]) && is_numeric($parties[1])) {
                    $this->controleur->afficherDetail((int) $parties[1]);
                } elseif (count($parties) === 1) {
                    $this->controleur->afficherListe();
                } else {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                }
                break;

            case 'rendezvous-nouveau':
                if (count($parties) !== 1) {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                    break;
                }

                $this->controleur->afficherFormulaire();
                break;

            case 'rendezvous-ajouter':
                if (count($parties) !== 1) {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                    break;
                }

                $this->controleur->ajouter();
                break;

            case 'rendezvous-modifier':
                if (!isset($parties[1]) || !is_numeric($parties[1]) || count($parties) !== 2) {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                    break;
                }

                $this->controleur->modifier((int) $parties[1]);
                break;

            case 'rendezvous-supprimer':
                if (!isset($parties[1]) || !is_numeric($parties[1]) || count($parties) !== 2) {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                    break;
                }

                $this->controleur->supprimer((int) $parties[1]);
                break;

            case 'inscription':
                if (count($parties) !== 1) {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                    break;
                }

                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    $this->controleurUtilisateur->afficherInscription();
                } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->controleurUtilisateur->inscrire();
                } else {
                    http_response_code(405);
                    require __DIR__ . '/../views/erreurs/405.php';
                }
                break;
            
            case 'connexion':
                if (count($parties) !== 1) {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                    break;
                }

                if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                    $this->controleurUtilisateur->afficherConnexion();
                } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->controleurUtilisateur->connecter();
                } else {
                    http_response_code(405);
                    require __DIR__ . '/../views/erreurs/405.php';
                }
                break;

            case 'deconnexion':
                if (count($parties) !== 1) {
                    http_response_code(400);
                    require __DIR__ . '/../views/erreurs/400.php';
                    break;
                }

                $this->controleurUtilisateur->deconnecter();
                break;
                
            default:
                http_response_code(404);
                require __DIR__ . '/../views/erreurs/404.php';
                break;
        }
    }
}