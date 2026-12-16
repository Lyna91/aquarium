<?php

class ReleveController
{
    public function liste(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $idBac = (int) ($_GET['bac'] ?? 0);

        if ($idBac <= 0) {
            http_response_code(400);
            echo json_encode(['erreur' => 'Bac non précisé'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $releveManager = new ReleveManager();
        $releves = $releveManager->trouverDerniersReleves($idBac);

        echo json_encode($releves, JSON_UNESCAPED_UNICODE);
    }

    public function ajouter(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $donnees = json_decode(file_get_contents('php://input'), true);

        if (!is_array($donnees)) {
            http_response_code(400);
            echo json_encode(['erreur' => 'Données illisibles'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $erreurs = [];

        $idBac = (int) ($donnees['id_bac'] ?? 0);
        $bacManager = new BacManager();
        if ($bacManager->trouverParId($idBac) === null) {
            $erreurs['id_bac'] = 'Bac inconnu';
        }

        $dateSaisie = $donnees['date_releve'] ?? '';
        $date = DateTime::createFromFormat('Y-m-d\TH:i', $dateSaisie);
        if ($date === false || $date->format('Y-m-d\TH:i') !== $dateSaisie) {
            $erreurs['date_releve'] = 'Date invalide';
        } elseif ($date > new DateTime()) {
            $erreurs['date_releve'] = 'La date ne peut pas être dans le futur';
        }

        if (!$this->nombreValide($donnees['temperature'] ?? null, 0, 40)) {
            $erreurs['temperature'] = 'La température doit être comprise entre 0 et 40°C';
        }
        if (!$this->nombreValide($donnees['ph'] ?? null, 0, 14)) {
            $erreurs['ph'] = 'Le ph doit être compris entre 0 et 14';
        }
        if (!$this->nombreValide($donnees['nitrites'] ?? null, 0, null)) {
            $erreurs['nitrites'] = 'Les nitrites doivent être à 0 ou plus';
        }
        if (!$this->nombreValide($donnees['nitrates'] ?? null, 0, null)) {
            $erreurs['nitrates'] = 'Les nitrates doivent être à 0 ou plus';
        }

        if ($erreurs !== []) {
            http_response_code(422);
            echo json_encode(['erreurs' => $erreurs], JSON_UNESCAPED_UNICODE);
            return;
        }

        $releveManager = new ReleveManager();
        $releveManager->ajouter([
            'date_releve' => $date->format('Y-m-d H:i:s'),
            'temperature' => (float) $donnees['temperature'],
            'ph' => (float) $donnees['ph'],
            'nitrites' => (float) $donnees['nitrites'],
            'nitrates' => (float) $donnees['nitrates'],
            'id_bac' => $idBac,
        ]);

        http_response_code(201);
        echo json_encode(['message' => 'Relevé enregistré'], JSON_UNESCAPED_UNICODE);
    }

    private function nombreValide($valeur, float $min, ?float $max): bool
    {
        return is_numeric($valeur)
            && $valeur >= $min
            && ($max === null || $valeur <= $max);
    }
}
