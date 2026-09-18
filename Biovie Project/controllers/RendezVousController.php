<?php

require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../classes/Vue.php';
require_once __DIR__ . '/../config/securite.php';

class ControleurRendezVous
{
    private $modele;

    public function __construct($pdo)
    {
        $this->modele = new RendezVous($pdo);
    }

    public function afficherListe()
    {
        $rendezVous = $this->modele->getAll();

        Vue::afficher('rendezvous/liste', [
            'rendezVous' => $rendezVous
        ]);
    }

    public function afficherDetail($id)
    {
        $rendezVous = $this->modele->getById($id);

        if (!$rendezVous) {
            http_response_code(404);
            require __DIR__ . '/../views/erreurs/404.php';
            return;
        }

        Vue::afficher('rendezvous/detail', [
            'rendezVous' => $rendezVous
        ]);
    }

    public function afficherFormulaire()
    {
        Vue::afficher('rendezvous/formulaire');
    }

    public function ajouter()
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

        $date = $_POST['date'] ?? '';
        $heure = $_POST['heure'] ?? '';
        $idClient = filter_input(INPUT_POST, 'id_client', FILTER_VALIDATE_INT);
        $idCoiffeuse = filter_input(INPUT_POST, 'id_coiffeuse', FILTER_VALIDATE_INT);
        $idService = filter_input(INPUT_POST, 'id_service', FILTER_VALIDATE_INT);

        if (
            empty($date) ||
            empty($heure) ||
            $idClient === false ||
            $idCoiffeuse === false ||
            $idService === false
        ) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        if ($this->modele->existe($date, $heure, $idCoiffeuse)) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        $this->modele->ajouter(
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

    public function supprimer($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {

            $rendezVous = $this->modele->getById($id);

            if (!$rendezVous) {
                http_response_code(404);
                require __DIR__ . '/../views/erreurs/404.php';
                return;
            }

            Vue::afficher('rendezvous/confirmation-suppression', [
                'rendezVous' => $rendezVous
            ]);
            return;
        }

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

        $this->modele->supprimer($id);

        header('Location: index.php?action=rendezvous');
        exit;
    }

    public function modifier($id)
    {
        $rendezVous = $this->modele->getById($id);

        if (!$rendezVous) {
            http_response_code(404);
            require __DIR__ . '/../views/erreurs/404.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            Vue::afficher('rendezvous/formulaire-modification', [
                'rendezVous' => $rendezVous
            ]);
            return;
        }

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

        $date = $_POST['date'] ?? '';
        $heure = $_POST['heure'] ?? '';
        $idCoiffeuse = filter_input(INPUT_POST, 'id_coiffeuse', FILTER_VALIDATE_INT);
        $idService = filter_input(INPUT_POST, 'id_service', FILTER_VALIDATE_INT);

        if (
            empty($date) ||
            empty($heure) ||
            $idCoiffeuse === false ||
            $idService === false
        ) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        if ($this->modele->existeAutre($date, $heure, $idCoiffeuse, $id)) {
            http_response_code(400);
            require __DIR__ . '/../views/erreurs/400.php';
            return;
        }

        $this->modele->modifier(
            $id,
            $date,
            $heure,
            $idCoiffeuse,
            $idService
        );

        header('Location: index.php?action=rendezvous&id=' . $id);
        exit;
    }
}