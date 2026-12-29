<div class="container my-4">
    <h2>Prêts en retard</h2>

    <?php if (!$prets): ?>
        <div class="alert alert-success">
            Aucun prêt en retard.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Emprunteur</th>
                        <th>Email</th>
                        <th>Équipement</th>
                        <th>Date de sortie</th>
                        <th>Date de retour prévue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prets as $pret): ?>
                        <tr>
                            <td><?= e($pret['emprunteur']) ?></td>
                            <td><?= e($pret['email']) ?></td>
                            <td>
                                <?= e($pret['reference']) ?> -
                                <?= e($pret['designation']) ?>
                            </td>
                            <td><?= e($pret['date_sortie']) ?></td>
                            <td>
                                <span class="badge text-bg-danger">
                                    <?= e($pret['date_retour_prevue']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>