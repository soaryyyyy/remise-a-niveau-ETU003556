<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'param_eq' => (int) $this->request->get('equipement'),
            'nom' => '',
            'email' => '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
            'erreurs' => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement' => (int) $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques' => $this->request->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if (!$erreurs) {
            try {
                Pret::enregistrer($valeurs);
                $_SESSION['message'] = 'Prêt enregistré';
                $this->rediriger('/equipements/' . $valeurs['equipement']);
            } catch (\Exception $e) {
                $erreurs[] = "Erreur lors de l'enregistrement.";
            }
        }

        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'param_eq' => $valeurs['equipement'],
            'nom' => $valeurs['emprunteur'],
            'email' => $valeurs['email'],
            'date_sortie' => $valeurs['date_sortie'],
            'date_retour' => $valeurs['date_retour'],
            'remarques' => $valeurs['remarques'],
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour($id): void
    {
        $pret = Pret::trouver((int) $id);
        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective']) {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
        }

        try {
            Pret::rendre((int) $id);
            $_SESSION['message'] = 'Prêt rendu';
        } catch (\Exception $e) {
            $this->erreur(500, "Erreur lors de l'enregistrement du retour.");
        }

        $this->rediriger('/equipements/' . (int) $pret['equipement_id']);
    }
    public function retards(): void
    {
        $this->vue('retards', [
            'prets' => Pret::retards(),
        ], 'Prêts en retard');
    }
}
