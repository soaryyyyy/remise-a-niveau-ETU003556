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
                <a href="<?= url('/') ?>" class="navbar-brand">Prêt de matériel</a>

                <div class="collapse navbar-collapse" id="menu">
                    <div class="navbar-nav">
                        <a href="<?= url('/equipements') ?>"
                            class="nav-link <?= str_starts_with(chemin_courant(), '/equipements') ? 'active' : '' ?>">Équipements</a>
                        <a href="<?= url('/prets/nouveau') ?>"
                            class="nav-link <?= chemin_courant() === '/prets/nouveau' ? 'active' : '' ?>">Nouveau
                            prêt</a>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm ms-auto" id="theme">Changer
                        thème</button>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <?php if (!empty($_SESSION['message'])): ?>
            <div class="container mt-3">
                <div class="alert alert-success"><?= e($_SESSION['message']) ?></div>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        <?= $contenu ?>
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