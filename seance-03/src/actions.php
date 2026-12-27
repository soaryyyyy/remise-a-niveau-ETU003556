<?php
function action_accueil(): void
{
    $pdo = connecter();
    $stats = $pdo->query('SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat')->fetchAll();

    vue('accueil', ['stats' => $stats], 'Accueil');
}
function action_liste(): void
{
    $q = $_GET['q'] ?? '';
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);
    $equipements = $stmt->fetchAll();
    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();
    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }
    $r = $pdo->prepare('SELECT * from prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $r->execute([$id]);
    $prets = $r->fetchAll();
    $est_dispo = false;
    if ($equipement && $equipement['etat'] === 'Disponible') {
        $est_dispo = true;
    }
    vue('detail', ['equipement' => $equipement, 'prets' => $prets, 'est_dispo' => $est_dispo], 'Détails');

}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    $param_eq = (int) ($_GET['equipement'] ?? 0);

    vue('formulaire', [
        'equipements' => $equipements,
        'param_eq' => $param_eq,
        'nom' => '',
        'email' => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
        'erreurs' => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $nom = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');
    $erreurs = [];

    $r = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $r->execute([$equipement]);
    $etat = $r->fetchColumn();

    if ($nom === '' || $email === '' || $date_sortie === '' || $date_retour === '') {
        $erreurs[] = 'Veuillez completer les infos';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Veuillez entrer un email valide';
    }
    if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
        $erreurs[] = 'La date de retour doit être ulterieure à la date de sortie';
    }
    if ($etat !== 'Disponible') {
        $erreurs[] = "L'équipement n'est pas disponible";
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();
            $insert = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->execute([$nom, $email, $equipement, $date_sortie, $date_retour, $remarques]);
            $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $update->execute([$equipement]);
            $pdo->commit();
            $_SESSION['message'] = 'Prêt enregistré';
            rediriger('/equipements/' . $equipement);
        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement.";
        }
    }

    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    vue('formulaire', [
        'equipements' => $equipements,
        'param_eq' => $equipement,
        'nom' => $nom,
        'email' => $email,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques,
        'erreurs' => $erreurs,
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective']) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    try {
        $pdo->beginTransaction();
        $retour = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $retour->execute([date('Y-m-d'), $id]);
        $etat = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $etat->execute([$pret['equipement_id']]);
        $pdo->commit();
        $_SESSION['message'] = 'Prêt rendu';


    } catch (Exception $e) {
        $pdo->rollBack();
        erreur(500, "Erreur lors de l'enregistrement du retour.");
    }

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}