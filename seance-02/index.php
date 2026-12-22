<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$stats = $pdo->query('SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat')->fetchAll();

$titre = 'Accueil';
$page = '';
require __DIR__ . '/inc/header.php';
?>
<div class="container my-4">
    <h2>Tableau de bord</h2>
    <div class="row">
        <?php foreach ($stats as $ligne): ?>
            <?php
            if ($ligne['etat'] === 'Disponible') {
                $couleur = 'success';
            } elseif ($ligne['etat'] === 'Prêté') {
                $couleur = 'warning';
            } elseif ($ligne['etat'] === 'En panne') {
                $couleur = 'danger';
            } else {
                $couleur = 'secondary';
            }
            ?>
            <div class="col-md-4 mb-3">
                <div class="card text-bg-<?= $couleur ?>">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= e($ligne['etat']) ?></h3>
                        <p class="display-4 mb-0"><?= (int) $ligne['nb'] ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="liste.php" class="btn btn-outline-primary">Voir tous les équipements</a>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>