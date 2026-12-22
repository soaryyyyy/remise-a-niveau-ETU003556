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

$titre = 'Nouveau prêt';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>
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
            <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($remarques) ?></textarea>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
