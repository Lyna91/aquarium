<h1>MyAquaGestion</h1>

<?php foreach ($bacs as $bac) : ?>
    <p>
        <?= htmlspecialchars($bac['nom']) ?>
        — <?= htmlspecialchars($bac['volume_litres']) ?> litres
        — photo : <?= htmlspecialchars($bac['photo'] ?? 'aucune') ?><br>
        <a href="/detail?id=<?= (int) $bac['id_bac'] ?>">Accéder aux détails</a>
    </p>
<?php endforeach; ?>