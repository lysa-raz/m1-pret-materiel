<?php
define('DB_FILE', sys_get_temp_dir() . '/pret-test.sqlite');
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition) {
        echo "OK     $message\n";
    } else {
        echo "ÉCHEC  $message\n";
        $echecs++;
    }
}

$valide = [
    'emprunteur'  => 'Lysa',
    'email'       => 'lysa@example.com',
    'equipement'  => 3,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
    'remarques'   => '',
];

verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie les 4 equipements');
$resultat = Equipement::tous('cam');
verifier(count($resultat) === 1 && $resultat[0]['reference'] === 'CA-007', "tous('cam') renvoie seulement CA-007");
verifier(Equipement::trouver(3)['reference'] === 'RP-003', 'trouver(3) renvoie RP-003');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');
verifier(count(Equipement::disponibles()) === 2, 'disponibles() renvoie 2 equipements');
verifier(Pret::valider($valide) === [], 'valider() sans erreur pour un pret correct');
verifier(Pret::valider(['email' => 'lysa'] + $valide) === ["L'adresse e-mail n'est pas valide."], 'valider() refuse un e-mail invalide');
verifier(Pret::valider(['equipement' => 2] + $valide) === ["L'equipement choisi n'est pas disponible."], 'valider() refuse un equipement deja prete');

Pret::enregistrer($valide);
$prets = Pret::deEquipement(3);
verifier(count($prets) === 1 && !Equipement::estDisponible(3), "enregistrer() ajoute le pret et l'equipement n'est plus disponible");

Pret::rendre($prets[0]['id']);
verifier(Equipement::estDisponible(3) && Pret::trouver($prets[0]['id'])['date_retour_effective'] === date('Y-m-d'), "rendre() remet l'equipement a Disponible");

Database::fermer();
unlink(DB_FILE);

echo $echecs === 0 ? "\nToutes les verifications sont reussies.\n" : "\n$echecs verification(s) en echec.\n";
exit($echecs === 0 ? 0 : 1);
