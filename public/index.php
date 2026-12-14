<?php

require __DIR__ . '/../configuration/database.php';

$pdo = getPdo();

$requete = $pdo->query('SELECT nom FROM bac');
$bacs = $requete->fetchAll(PDO::FETCH_ASSOC);

foreach ($bacs as $bac) {
    echo '<p>' . htmlspecialchars($bac['nom']) . '</p>';
}
