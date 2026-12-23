<div class="container my-4">
    <a href="<?= url('/equipements/') ?>">← Retour à la liste</a>
    <?php if (!$equipement): ?>
        <div class="alert alert-danger mt-3">Équipement introuvable.</div>
    <?php else: ?>
        <div class="card my-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                    </h2>
                    <span class="badge text-bg-<?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <p>Salle B12 · acheté en 2023 </p>
                <?php if ($est_dispo): ?>
                    <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>"
                        class="btn btn-primary">Emprunter</a>
                <?php endif; ?>
            </div>
        </div>
        <div>
            <h3> Historique des prêts</h3>
            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> au
                        <?= e($pret['date_retour_prevue']) ?>
                        <?php if ($pret['date_retour_effective']): ?>
                            (rendu le <?= e($pret['date_retour_effective']) ?>)

                        <?php else: ?>
                            <form method="post" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" class="d-inline">
                                <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>