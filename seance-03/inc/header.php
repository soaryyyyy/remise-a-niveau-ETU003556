<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= e($titre) ?> | Prêt de matériel</title>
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
                        <a href="liste.php" class="nav-link <?= $page === 'liste' ? 'active' : '' ?>">Équipements</a>
                        <a href="formulaire.php" class="nav-link <?= $page === 'formulaire' ? 'active' : '' ?>">Nouveau prêt</a>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm ms-auto" id="theme">Changer thème</button>
                </div>
            </div>
        </nav>
    </header>

    <main>