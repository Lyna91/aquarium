<?php 


class BacController extends Controller

{
    public function accueil(): void
    {
        $bacManager = new BacManager();
        $bacs = $bacManager->trouverTous();

        $this->afficher('accueil', ['bacs' => $bacs]);
    }

    public function detail(): void
{
    $id = (int) ($_GET['id'] ?? 0);

    $bacManager = new BacManager();
    $bac = $bacManager->trouverParId($id);

    if ($bac === null) {
        http_response_code(404);
        echo 'Bac introuvable';
        return;
    }

    $this->afficher('detail', [
        'bac'        => $bac,
        'photos'     => $bacManager->trouverPhotos($id),
        'population' => $bacManager->trouverPopulation($id),
    ]);
}
}