<?php

require __DIR__ . '/../configuration/database.php';
require __DIR__ . '/../src/Controller/Controller.php';
require __DIR__ . '/../src/Controller/BacController.php';
require __DIR__ . '/../src/Manager/BacManager.php';

$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($chemin === '/') {
    $controller = new BacController();
    $controller->accueil();
} elseif ($chemin === '/detail') {
    $controller = new BacController();
    $controller->detail();
} else {
    http_response_code(404);
    echo 'Page introuvable';
}
