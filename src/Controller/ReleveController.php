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
}