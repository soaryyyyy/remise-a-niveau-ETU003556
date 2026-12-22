<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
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
            <h2>Équipements</h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>État</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>VP-001</td>
                            <td>Vidéoprojecteur</td>
                            <td><span class="badge text-bg-success">Disponible</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                        </tr>
                        <tr>
                            <td>CAM-002</td>
                            <td>Caméra HD</td>
                            <td><span class="badge text-bg-warning">Prêté</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                        </tr>
                        <tr>
                            <td>TV-002</td>
                            <td>Télé</td>
                            <td><span class="badge text-bg-danger">En panne</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                        </tr>
                        <tr>
                            <td>PC-002</td>
                            <td>Ordinateur</td>
                            <td><span class="badge text-bg-success">Disponible</span></td>
                            <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                        </tr>
                    </tbody>
                </table>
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