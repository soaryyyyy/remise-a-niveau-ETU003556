<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->request->get('q');
        $this->vue('liste', [
            'q' => $q,
            'equipements' => Equipement::tous($q),
        ], 'Équipements');
    }

    public function detail($id): void
    {
        $equipement = Equipement::trouver((int) $id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }
        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement((int) $id),
            'est_dispo' => Equipement::estDisponible((int) $id),
        ], 'Détails');
    }
}
