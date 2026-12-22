<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements WHERE etat = \'Disponible\' ORDER BY reference ')->fetchAll();
$param_eq = (int) ($_GET['equipement'] ?? 0);
$nom = trim($_POST['emprunteur'] ?? '');
$email = trim($_POST['email'] ?? '');
$equipement = (int) ($_POST['equipement'] ?? 0);
$date_sortie = $_POST['date_sortie'] ?? '';
$date_retour = $_POST['date_retour'] ?? '';
$remarques = ($_POST['remarques'] ?? '');
$erreurs = [];
$r = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
$r->execute([$equipement]);
$etat = $r->fetchColumn();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nom === '' || $email === '' || $date_sortie === '' || $date_retour === '') {
        $erreurs[] = 'Veuillez completer les infos';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Veuillez entrer un email valide';
    }
    if ($date_retour < $date_sortie) {
        $erreurs[] = 'La date de retour doit être ulterieure à la date de sortie';
    }
    if ($etat !== 'Disponible') {
        $erreurs[] = 'L\'équipement n\'est pas disponible';
    }
    if (!$erreurs) {
        try {
            $pdo->beginTransaction();
            $insert = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $update = $pdo->prepare('UPDATE equipements SET etat = \'Prêté\' WHERE id = ?');
            $insert->execute([$nom, $email, $equipement, $date_sortie, $date_retour, $remarques]);
            $update->execute([$equipement]);
            $pdo->commit();
            header('Location: detail.php?id=' . $equipement);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement." . $e->getMessage();
        }

    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Prêt de matériel</title>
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
            <h2>Nouveau prêt</h2>
            <form action="#" method="post">
                <div class="mb-3">
                    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                    <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($nom) ?>">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>">
                </div>
                <div class="mb-3">
                    <label for="equipement" class="form-label">Équipement</label>
                    <select id="equipement" name="equipement" class="form-select">
                        <?php foreach ($equipements as $eq): ?>
                            <?php if ($eq['id'] == $param_eq): ?>
                                <option value="<?= (int) $eq['id'] ?>" selected><?= e($eq['designation']) ?></option>
                            <?php else: ?>
                                <option value="<?= (int) $eq['id'] ?>"><?= e($eq['designation']) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="date_sortie" class="form-label">Date de sortie</label>
                        <input type="date" id="date_sortie" name="date_sortie" class="form-control"
                            value="<?= e($date_sortie) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date_retour" class="form-label">Retour prévu</label>
                        <input type="date" id="date_retour" name="date_retour" class="form-control"
                            value="<?= e($date_retour) ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="remarques" class="form-label">Remarques</label>
                    <textarea id="remarques" name="remarques" rows="3"
                        class="form-control"><?= e($remarques) ?></textarea>
                </div>

                <button type="submit" class="form-control btn btn-primary">Enregistrer le prêt</button>
            </form>
            <?php if ($erreurs): ?>
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        <?php foreach ($erreurs as $err): ?>
                            <li><?= e($err) ?></li>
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