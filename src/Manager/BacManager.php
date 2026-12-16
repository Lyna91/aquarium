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

    public function trouverParId(int $id): ?array
    {
        $sql = 'SELECT bac.id_bac, bac.nom, bac.volume_litres, bac.date_mise_en_eau,
                   DATEDIFF(CURDATE(), bac.date_mise_en_eau) AS jours_en_eau
            FROM bac
            WHERE bac.id_bac = :id';

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $id]);
        $bac = $requete->fetch(PDO::FETCH_ASSOC);

        return $bac ?: null;
    }

    public function trouverPhotos(int $id): array
    {
        $sql = 'SELECT photo.chemin, photo.texte_alternatif
            FROM photo
            WHERE photo.id_bac = :id
            ORDER BY photo.id_photo';

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouverPopulation(int $id): array
    {
        $sql = 'SELECT espece.nom_commun, espece.nom_scientifique, heberge.nombre_individus, espece.photo
            FROM heberge
            INNER JOIN espece ON espece.id_espece = heberge.id_espece
            WHERE heberge.id_bac = :id
            ORDER BY espece.nom_commun';

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}
