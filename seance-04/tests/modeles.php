<?php

define('DB_FILE', __DIR__ . '/../data/test.sqlite');

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/autoload.php';
use App\Models\Equipement;
use App\Models\Pret;

use App\Core\Database;

$pdo = Database::connexion();

$pdo->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition) {
        echo "OK - $message\n";
    } else {
        echo "ÉCHEC - $message\n";
        $echecs++;
    }
}

verifier(count(Equipement::tous()) === 4, 'tous() renvoie 4 équipements');
verifier(count(Equipement::tous('ordinateur')) === 1, 'tous() avec recherche');
verifier(Equipement::trouver(1) !== false, 'trouver() avec un identifiant existant');
verifier(Equipement::trouver(9999) === false, 'trouver() avec un identifiant inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 équipements');

$valeurs = [
    'emprunteur' => 'Jean Dupont',
    'email' => 'jean@gmail.com',
    'equipement' => 1,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2027-01-05',
    'remarques' => 'Test automatique'
];

verifier(empty(Pret::valider($valeurs)), 'valider() accepte un prêt valide');

$valeursInvalides = $valeurs;
$valeursInvalides['email'] = 'email-invalide';
verifier(!empty(Pret::valider($valeursInvalides)), 'valider() refuse un email invalide');

$valeursPrete = $valeurs;
$valeursPrete['equipement'] = 2;
verifier(!empty(Pret::valider($valeursPrete)), 'valider() refuse un équipement déjà prêté');

$plus14 = $valeurs;
$plus14['date_retour'] = '2027-01-15';
verifier(!empty(Pret::valider($plus14)), 'valider() refuse un prêt qui dépasse 14 jours');

Pret::enregistrer($valeurs);
verifier(Equipement::trouver(1)['etat'] === 'Prêté', 'enregistrer() change l’état en Prêté');

$idPret = (int) $pdo->lastInsertId();

Pret::rendre($idPret);
verifier(Equipement::trouver(1)['etat'] === 'Disponible', 'rendre() remet l’équipement à Disponible');

unlink(DB_FILE);

if ($echecs > 0) {
    exit(1);
}