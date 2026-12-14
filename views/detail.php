<h1><?= htmlspecialchars($bac['nom']) ?></h1>
<p><?= htmlspecialchars($bac['volume_litres']) ?> litres —
   en eau depuis <?= htmlspecialchars($bac['jours_en_eau']) ?> jours</p>

<h2>Photos</h2>
<?php foreach ($photos as $photo) : ?>
    <p><?= htmlspecialchars($photo['chemin']) ?> (<?= htmlspecialchars($photo['texte_alternatif']) ?>)</p>
<?php endforeach; ?>

<h2>Population</h2>
<?php foreach ($population as $espece) : ?>
    <p><?= htmlspecialchars($espece['nombre_individus']) ?> × <?= htmlspecialchars($espece['nom_commun']) ?>
       (<em><?= htmlspecialchars($espece['nom_scientifique']) ?></em>)</p>
<?php endforeach; ?>

<p><a href="/">Retour à la liste</a></p>