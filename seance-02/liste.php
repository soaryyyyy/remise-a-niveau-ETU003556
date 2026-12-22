<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference ')->fetchAll();
$couleurs = [
    'Disponible' => 'success',
    'Prêté' => 'warning',
    'En panne' => 'danger',
];

$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
<div class="container my-4">
    <h2>Équipements</h2>
    <?php
    if (!$equipements) { ?>
        <div>Aucun équipement enregistré</div>
    <?php } ?>
    <?php
    if ($equipements) { ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td><span class="badge text-bg-<?= $couleurs[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
