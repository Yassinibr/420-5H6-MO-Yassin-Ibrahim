<?php

class Vue
{
    public static function afficher($vue, $donnees = [])
    {
        extract($donnees);

        ob_start();

        require __DIR__ . '/../views/' . $vue . '.php';

        $contenu = ob_get_clean();

        require __DIR__ . '/../views/template.php';
    }
}