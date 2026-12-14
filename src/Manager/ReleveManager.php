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

    public function ajouter(array $releve): void
    {
        $sql = 'INSERT INTO releve (date_releve, temperature, ph, nitrites, nitrates, id_bac)
            VALUES (:date_releve, :temperature, :ph, :nitrites, :nitrates, :id_bac)';

        $requete = $this->pdo->prepare($sql);
        $requete->execute([
            'date_releve' => $releve['date_releve'],
            'temperature' => $releve['temperature'],
            'ph'          => $releve['ph'],
            'nitrites'    => $releve['nitrites'],
            'nitrates'    => $releve['nitrates'],
            'id_bac'      => $releve['id_bac'],
        ]);
    }
}
