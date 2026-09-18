<?php

class Authentification
{
    public static function connecter($compte)
    {
        $_SESSION['id_compte'] = $compte['id_compte'];
        $_SESSION['nom'] = $compte['nom'];
    }

    public static function estConnecte()
    {
        return isset($_SESSION['id_compte']);
    }

    public static function nomUtilisateur()
    {
        return $_SESSION['nom'] ?? '';
    }

    public static function deconnecter()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}