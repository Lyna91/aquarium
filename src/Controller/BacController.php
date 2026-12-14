<?php 


class BacController extends Controller

{
    public function accueil(): void
    {
        $bacManager = new BacManager();
        $bacs = $bacManager->trouverTous();

        $this->afficher('accueil', ['bacs' => $bacs]);
    }
}