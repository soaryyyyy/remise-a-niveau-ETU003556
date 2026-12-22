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
if($equipement && $equipement['etat'] === 'Disponible'){
    $est_dispo = true;
}

?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Détail | Prêt de matériel</title>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a href="index.php" class="navbar-brand">Prêt de matériel</a>

                <div class="collapse navbar-collapse" id="menu">
                    <div class="navbar-nav">
                        <button class="btn btn-outline-secondary ms-auto" id="theme">Changer theme</button>
                        <a href="liste.php" class="nav-link active" aria-current="page">Équipements</a>
                        <a href="formulaire.php" class="nav-link">Nouveau prêt</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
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
                            <span
                                class="badge text-bg-<?= $couleurs[$equipement['etat']] ?>"><?= e($equipement['etat']) ?></span>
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
    </main>

    <footer>
        <div class="container text-center text-body-secondary border-top mt-5 py-3">
            <p>© 2026 ITUniversity</p>
        </div>

    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const html = document.documentElement;
        const btn = document.getElementById('theme');
        btn.addEventListener('click', function () {
            if (html.getAttribute('data-bs-theme') === 'light') {
                html.setAttribute('data-bs-theme', 'dark');
            } else {
                html.setAttribute('data-bs-theme', 'light');
            }
        });
    </script>
</body>

</html>