<?php

class ReleveManager
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPdo();
    }

    public function trouverDerniersReleves(int $idBac): array
    {
        $sql = 'SELECT releve.date_releve, releve.temperature, releve.ph,
                       releve.nitrites, releve.nitrates
                FROM releve
                WHERE releve.id_bac = :id
                ORDER BY releve.date_releve DESC
                LIMIT 10';

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $idBac]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}