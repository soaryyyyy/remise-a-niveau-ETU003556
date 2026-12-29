<?php
namespace App\Models;

use App\Core\Database;


class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public static function tous(string $recherche = ''): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
        $stmt->execute([':recherche' => "%$recherche%"]);
        return $stmt->fetchAll();
    }
    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT 1 FROM equipements WHERE id = :id AND etat = 'Disponible'");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() !== false;
    }
    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
        $resultat = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $resultat[$ligne['etat']] = (int) $ligne['nombre'];
        }
        return $resultat;
    }
}
