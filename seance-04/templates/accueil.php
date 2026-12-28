<div class="container my-4">
    <h2>Tableau de bord</h2>
    <div class="row">
        <?php foreach ($stats as $ligne): ?>
            <div class="col-md-4 mb-3">
                <div class="card text-bg-<?= classe_etat($ligne['etat']) ?>">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= e($ligne['etat']) ?></h3>
                        <p class="display-4 mb-0"><?= (int) $ligne['nb'] ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="<?= url('/equipements') ?>" class="btn btn-outline-primary">Voir tous les équipements</a>
</div>
