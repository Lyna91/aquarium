<?php

/** @var array $bac */
/** @var array $photos */
/** @var array $population */
?>

<p><a href="/">← Retour à mes bacs</a></p>

<h1><?= htmlspecialchars($bac['nom']) ?></h1>

<section class="mb-5">
    <ul class="list-inline text-muted">
        <li class="list-inline-item"><?= (int) $bac['volume_litres'] ?> litres</li>
        <li class="list-inline-item">· en eau depuis <?= (int) $bac['jours_en_eau'] ?> jours</li>
        <li class="list-inline-item">· mis en eau le <?= date('d/m/Y', strtotime($bac['date_mise_en_eau'])) ?></li>
    </ul>

    <div class="row g-3">
        <?php foreach ($photos as $photo) : ?>
            <div class="col-12 col-md-6">
                <img src="/<?= htmlspecialchars($photo['chemin']) ?>"
                    class="img-fluid rounded"
                    alt="<?= htmlspecialchars($photo['texte_alternatif']) ?>">
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="population" class="mb-5">
    <h2>Population</h2>
    <ul class="list-group">
        <?php foreach ($population as $espece) : ?>
            <li class="list-group-item d-flex align-items-center gap-3">
                <?php if ($espece['photo'] !== null) : ?>
                    <img src="/<?= htmlspecialchars($espece['photo']) ?>"
                        width="64" height="64"
                        class="rounded object-fit-cover"
                        alt="<?= htmlspecialchars($espece['nom_commun']) ?>">
                <?php endif; ?>
                <div>
                    <strong><?= htmlspecialchars($espece['nom_commun']) ?></strong>
                    <em class="d-block text-muted"><?= htmlspecialchars($espece['nom_scientifique']) ?></em>
                </div>
                <span class="badge bg-secondary ms-auto"><?= (int) $espece['nombre_individus'] ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section id="releves" data-bac="<?= (int) $bac['id_bac'] ?>">
    <form id="formulaire-releve" class="row g-3 mb-4" novalidate>
        <div class="col-12 col-md-4">
            <label for="date_releve" class="form-label">Date et heure</label>
            <input type="datetime-local" id="date_releve" name="date_releve" class="form-control">
            <div class="invalid-feedback"></div>
        </div>
        <div class="col-6 col-md-2">
            <label for="temperature" class="form-label">Température (°C)</label>
            <input type="number" id="temperature" name="temperature" step="0.1" min="0" max="40" class="form-control">
            <div class="invalid-feedback"></div>
        </div>
        <div class="col-6 col-md-2">
            <label for="ph" class="form-label">pH</label>
            <input type="number" id="ph" name="ph" step="0.1" min="0" max="14" class="form-control">
            <div class="invalid-feedback"></div>
        </div>
        <div class="col-6 col-md-2">
            <label for="nitrites" class="form-label">Nitrites (mg/L)</label>
            <input type="number" id="nitrites" name="nitrites" step="0.01" min="0" class="form-control">
            <div class="invalid-feedback"></div>
        </div>
        <div class="col-6 col-md-2">
            <label for="nitrates" class="form-label">Nitrates (mg/L)</label>
            <input type="number" id="nitrates" name="nitrates" step="0.1" min="0" class="form-control">
            <div class="invalid-feedback"></div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Enregistrer le relevé</button>
        </div>
    </form>

    <div id="message-releve" class="mb-3" role="status"></div>

    <h3 class="h5">Derniers relevés</h3>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Température</th>
                    <th>pH</th>
                    <th>Nitrites</th>
                    <th>Nitrates</th>
                </tr>
            </thead>
            <tbody id="liste-releves"></tbody>
        </table>
    </div>
</section>

<script src="/js/releves.js" defer></script>