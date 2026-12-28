<div class="container my-4">
    <div class="alert alert-danger">
        <h2>Erreur <?= (int) $code ?></h2>
        <p class="mb-0"><?= e($message) ?></p>
    </div>
    <a href="<?= url('/') ?>" class="btn btn-outline-primary">Retour à l'accueil</a>
</div>