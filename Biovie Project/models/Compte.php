<?php

require_once __DIR__ . '/../classes/Modele.php';

class Compte extends Modele
{
    public function creer($nom, $identifiant, $motDePasse)
    {
        $sql = "
            INSERT INTO compte (nom, identifiant, mot_de_passe)
            VALUES (:nom, :identifiant, :mot_de_passe)
        ";

        $stmt = $this->getPDO()->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'identifiant' => $identifiant,
            'mot_de_passe' => $motDePasse
        ]);
    }

    public function trouverParIdentifiant($identifiant)
    {
        $sql = "
            SELECT *
            FROM compte
            WHERE identifiant = :identifiant
        ";

        $stmt = $this->getPDO()->prepare($sql);

        $stmt->execute([
            'identifiant' => $identifiant
        ]);

        return $stmt->fetch();
    }
}