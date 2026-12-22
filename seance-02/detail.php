<!DOCTYPE html>
<html lang="fr"  data-bs-theme="light">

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
            <div class="card my-4">
                <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                        <h2 class="card-title">VP-001 · Vidéoprojecteur</h2>
                        <span class="badge text-bg-success">Disponible</span>
                    </div>
                    <p>Salle B12 · acheté en 2023  </p>
                    <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
                </div>
            </div>
            <div>
                <h3> Historique des prêts</h3>
                <ul>
                    <li>Rakoto · 12/11 → 14/11 </li>
                    <li>Rasoa  · 03/11 → 05/11 </li>
                </ul>
            </div>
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