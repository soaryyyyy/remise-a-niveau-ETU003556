<div class="container my-4">
    <h2>Équipements</h2>
    <form method="get" action="<?= url('/equipements') ?>" class="d-flex gap-2 mb-3">
        <input type="text" name="q" class="form-control" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>
    <?php
    if (!$equipements) { ?>
        <div>Aucun équipement enregistré</div>
    <?php } ?>
    <?php
    if ($equipements) { ?>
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
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td><span class="badge text-bg-<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-primary"
                                    href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>