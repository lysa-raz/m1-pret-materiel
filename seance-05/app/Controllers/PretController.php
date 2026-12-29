<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) (Flight::request()->query->equipement ?? 0),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ];

        $this->afficherFormulaire($valeurs, []);
    }

    public function enregistrer(): void
    {
        $donnees = Flight::request()->data;

        $valeurs = [
            'emprunteur'  => trim((string) ($donnees->emprunteur ?? '')),
            'email'       => trim((string) ($donnees->email ?? '')),
            'equipement'  => (int) ($donnees->equipement ?? 0),
            'date_sortie' => trim((string) ($donnees->date_sortie ?? '')),
            'date_retour' => trim((string) ($donnees->date_retour ?? '')),
            'remarques'   => trim((string) ($donnees->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);
        if (!empty($erreurs)) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        Flight::redirect('/equipements/' . $valeurs['equipement']);
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);

        if (!$pret) {
            erreur(404, 'Pret introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            erreur(409, 'Ce pret est deja rendu.');
        }

        Pret::rendre($id);
        Flight::redirect('/equipements/' . $pret['equipement_id']);
    }

    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prets en retard');
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        afficher('formulaire', ['valeurs' => $valeurs, 'erreurs' => $erreurs, 'disponibles' => Equipement::disponibles()], 'Nouveau pret');
    }
}
