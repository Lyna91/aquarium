<?php

class BacManager
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPdo();
    }

    public function trouverTous(): array
    {
        $sql = 'SELECT bac.id_bac, bac.nom, bac.volume_litres,
                       (SELECT photo.chemin FROM photo 
                        WHERE photo.id_bac = bac.id_bac
                        ORDER BY photo.id_photo
                        LIMIT 1) AS photo
                FROM bac 
                ORDER BY bac.nom';

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}