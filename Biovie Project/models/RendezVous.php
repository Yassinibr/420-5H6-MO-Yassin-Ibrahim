<?php

require_once __DIR__ . '/../classes/Modele.php';

class RendezVous extends Modele
{
    public function getAll()
    {
        $sql = "
            SELECT 
                rv.id_rendez_vous,
                rv.date,
                rv.heure,
                rv.statut,
                c.prenom_client,
                c.nom__client,
                co.prenom_coiffeuse,
                co.nom_coiffeuse,
                s.nom_service,
                s.prix_service
            FROM rendez_vous rv
            INNER JOIN client c ON rv.id_client = c.id_client
            INNER JOIN coiffeuse co ON rv.id_coiffeuse = co.id_coiffeuse
            INNER JOIN service s ON rv.id_service = s.id_service
            ORDER BY rv.date, rv.heure
        ";

        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $sql = "
            SELECT 
                rv.id_rendez_vous,
                rv.date,
                rv.heure,
                rv.statut,
                rv.id_coiffeuse,
                rv.id_service,
                c.prenom_client,
                c.nom__client,
                c.email_client,
                co.prenom_coiffeuse,
                co.nom_coiffeuse,
                co.specialite,
                s.nom_service,
                s.description_service,
                s.prix_service,
                s.duree
            FROM rendez_vous rv
            INNER JOIN client c ON rv.id_client = c.id_client
            INNER JOIN coiffeuse co ON rv.id_coiffeuse = co.id_coiffeuse
            INNER JOIN service s ON rv.id_service = s.id_service
            WHERE rv.id_rendez_vous = :id
        ";

        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    public function existe($date, $heure, $idCoiffeuse)
    {
        $sql = "
            SELECT COUNT(*)
            FROM rendez_vous
            WHERE `date` = :date
            AND heure = :heure
            AND id_coiffeuse = :id_coiffeuse
        ";

        $stmt = $this->getPDO()->prepare($sql);

        $stmt->execute([
            'date' => $date,
            'heure' => $heure,
            'id_coiffeuse' => $idCoiffeuse
        ]);

        return $stmt->fetchColumn() > 0;
    }

    public function ajouter($date, $heure, $statut, $idClient, $idCoiffeuse, $idService)
    {
        $sql = "
            INSERT INTO rendez_vous
            (`date`, heure, statut, id_client, id_coiffeuse, id_service)
            VALUES
            (:date, :heure, :statut, :id_client, :id_coiffeuse, :id_service)
        ";

        $stmt = $this->getPDO()->prepare($sql);

        $stmt->execute([
            'date' => $date,
            'heure' => $heure,
            'statut' => $statut,
            'id_client' => $idClient,
            'id_coiffeuse' => $idCoiffeuse,
            'id_service' => $idService
        ]);

        return $this->getPDO()->lastInsertId();
    }

    public function supprimer($id)
    {
        $sql = "
            DELETE FROM rendez_vous
            WHERE id_rendez_vous = :id
        ";

        $stmt = $this->getPDO()->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);
    }
    public function modifier($id, $date, $heure, $idCoiffeuse, $idService)
    {
        $sql = "
            UPDATE rendez_vous
            SET
                `date` = :date,
                heure = :heure,
                id_coiffeuse = :id_coiffeuse,
                id_service = :id_service
            WHERE id_rendez_vous = :id
        ";

        $stmt = $this->getPDO()->prepare($sql);

        $stmt->execute([
            'date' => $date,
            'heure' => $heure,
            'id_coiffeuse' => $idCoiffeuse,
            'id_service' => $idService,
            'id' => $id
        ]);
    }

    public function existeAutre($date, $heure, $idCoiffeuse, $id)
    {
        $sql = "
            SELECT COUNT(*)
            FROM rendez_vous
            WHERE `date` = :date
            AND heure = :heure
            AND id_coiffeuse = :id_coiffeuse
            AND id_rendez_vous != :id
        ";

        $stmt = $this->getPDO()->prepare($sql);

        $stmt->execute([
            'date' => $date,
            'heure' => $heure,
            'id_coiffeuse' => $idCoiffeuse,
            'id' => $id
        ]);

        return $stmt->fetchColumn() > 0;
    }
}