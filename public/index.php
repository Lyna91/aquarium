<?php

date_default_timezone_set('Europe/Paris');


require __DIR__ . '/../configuration/database.php';
require __DIR__ . '/../src/Controller/Controller.php';
require __DIR__ . '/../src/Controller/BacController.php';
require __DIR__ . '/../src/Manager/BacManager.php';
require __DIR__ . '/../src/Manager/ReleveManager.php';
require __DIR__ . '/../src/Controller/ReleveController.php';


$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($chemin === '/') {
    $controller = new BacController();
    $controller->accueil();
} elseif ($chemin === '/detail') {
    $controller = new BacController();
    $controller->detail();
} elseif ($chemin === '/releves' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller = new ReleveController();
    $controller->liste();
} elseif ($chemin === '/releves' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new ReleveController();
    $controller->ajouter();
} else {
    http_response_code(404);
    echo 'Page introuvable';
}
