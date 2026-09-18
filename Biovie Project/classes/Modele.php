<?php

class Modele
{
    protected static $pdo;

    public function __construct($pdo)
    {
        self::$pdo = $pdo;
    }

    protected function getPDO()
    {
        return self::$pdo;
    }
}