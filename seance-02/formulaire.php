<!DOCTYPE html>
<html lang="fr"  data-bs-theme="light">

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
                    <input type="text" id="emprunteur" name="emprunteur" required class="form-control">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email" required class="form-control">
                </div>
                <div class="mb-3">
                    <label for="equipement" class="form-label">Équipement</label>
                    <select id="equipement" name="equipement" class="form-select" required>
                        <option value="VP-001">Vidéoprojecteur</option>
                        <option value="CAM-002">Caméra HD</option>
                        <option value="TV-002">Télé</option>
                        <option value="PC-002">Ordinateur</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="date_sortie" class="form-label">Date de sortie</label>
                        <input type="date" id="date_sortie" name="date_sortie" required class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date_retour" class="form-label">Retour prévu</label>
                        <input type="date" id="date_retour" name="date_retour" required class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="remarques" class="form-label">Remarques</label>
                    <textarea id="remarques" name="remarques" rows="3" class="form-control"></textarea>
                </div>

                <button type="submit" class="form-control btn btn-primary">Enregistrer le prêt</button>
            </form>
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