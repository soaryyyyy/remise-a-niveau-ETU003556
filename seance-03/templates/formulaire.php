<div class="container my-4">
    <h2>Nouveau prêt</h2>
    <form action="<?= url('/prets/nouveau') ?>" method="post">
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