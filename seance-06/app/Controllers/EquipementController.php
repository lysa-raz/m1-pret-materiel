<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        afficher('liste', ['equipements' => Equipement::tous($recherche), 'q' => $recherche], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            erreur(404, 'Equipement introuvable.');
        }

        afficher('detail', ['equipement' => $equipement, 'prets' => Pret::deEquipement($id)], 'Detail');
    }
}
