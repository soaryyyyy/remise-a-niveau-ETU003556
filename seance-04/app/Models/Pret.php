<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];
        if ($valeurs['emprunteur'] === '' || $valeurs['email'] === '' || $valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'Veuillez completer les infos';
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Veuillez entrer un email valide';
        }
        if ($valeurs['date_sortie'] !== '' && $valeurs['date_retour'] !== '' && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'La date de retour doit être ulterieure à la date de sortie';
        }

        if (strtotime($valeurs['date_retour']) > strtotime($valeurs['date_sortie'] . ' +14 days')) {
            $erreurs[] = 'Le prêt ne peut pas dépasser 14 jours';
        }
        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = "L'équipement n'est pas disponible";
        }
        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $insert = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->execute([$valeurs['emprunteur'], $valeurs['email'], $valeurs['equipement'], $valeurs['date_sortie'], $valeurs['date_retour'], $valeurs['remarques']]);
            $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $update->execute([$valeurs['equipement']]);
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function rendre(int $id): void
    {
        $pret = self::trouver($id);
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        try {
            $retour = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
            $retour->execute([date('Y-m-d'), $id]);
            $etat = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $etat->execute([$pret['equipement_id']]);
            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    public static function retards(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation
         FROM prets
         JOIN equipements ON prets.equipement_id = equipements.id
         WHERE prets.date_retour_effective IS NULL
         AND prets.date_retour_prevue < :date
         ORDER BY prets.date_retour_prevue ASC'
        );

        $stmt->execute([':date' => date('Y-m-d')]);

        return $stmt->fetchAll();
    }
}
