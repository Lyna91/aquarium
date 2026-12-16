<?php /** @var array $bacs */ ?>

<h1 class="mb-4">Mes bacs</h1>

<div class="row g-4">
    <?php foreach ($bacs as $bac) : ?>
        <div class="col-12 col-md-6 col-lg-4">
            <article class="card h-100">
                <?php if ($bac['photo'] !== null) : ?>
                    <img src="/<?= htmlspecialchars($bac['photo']) ?>"
                        class="card-img-top"
                        alt="Photo du <?= htmlspecialchars($bac['nom']) ?>">
                <?php endif; ?>
                <div class="card-body">
                    <h2 class="card-title h5"><?= htmlspecialchars($bac['nom']) ?></h2>
                    <p class="card-text"><?= (int) $bac['volume_litres'] ?> litres</p>
                    <a href="/detail?id=<?= (int) $bac['id_bac'] ?>" class="btn btn-primary">
                        Accéder aux détails
                    </a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>