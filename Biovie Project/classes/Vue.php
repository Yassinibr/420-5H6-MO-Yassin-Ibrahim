<?php

class Vue
{
    public static function afficher($vue, $donnees = [])
    {
        extract($donnees);

        require __DIR__ . '/../views/' . $vue . '.php';
    }
}