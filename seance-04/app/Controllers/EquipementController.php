<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');

        $this->vue('liste', ['equipements' => Equipement::tous($q), 'q' => $q], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404, 'Equipement introuvable.');
        }

        $this->vue('detail', ['equipement' => $equipement, 'prets' => Pret::deEquipement($id)], 'Detail');
    }
}
