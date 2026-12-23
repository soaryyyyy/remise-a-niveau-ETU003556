<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$param_eq = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$param_eq]);
$equipement = $stmt->fetch();
if (!$equipement) {
    http_response_code(404);
}
$couleurs = [
    'Disponible' => 'success',
    'Prêté' => 'warning',
    'En panne' => 'danger',
];
$r = $pdo->prepare('SELECT * from prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$r->execute([$param_eq]);
$prets = $r->fetchAll();
$est_dispo = false;
if ($equipement && $equipement['etat'] === 'Disponible') {
    $est_dispo = true;
}

$titre = 'Détail';
$page = '';
require __DIR__ . '/inc/header.php';
?>
<div class="container my-4">
    <a href="liste.php">← Retour à la liste</a>
    <?php if (!$equipement): ?>
        <div class="alert alert-danger mt-3">Équipement introuvable.</div>
    <?php else: ?>
        <div class="card my-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                    </h2>
                    <span class="badge text-bg-<?= $couleurs[$equipement['etat']] ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <p>Salle B12 · acheté en 2023 </p>
                <?php if ($est_dispo): ?>
                    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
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
                            <span>encore en cours</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
