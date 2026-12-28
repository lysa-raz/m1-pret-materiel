<?php
namespace App\Models;

use App\Core\Database;
use PDOException;

class Pret
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation
             FROM prets JOIN equipements ON equipements.id = prets.equipement_id
             WHERE prets.date_retour_effective IS NULL AND prets.date_retour_prevue < :aujourdhui
             ORDER BY prets.date_retour_prevue'
        );
        $stmt->execute([':aujourdhui' => date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }
        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'La date de sortie et la date de retour prevue sont obligatoires.';
        } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'La date de retour prevue ne peut pas etre avant la date de sortie.';
        } elseif ($valeurs['date_retour'] > date('Y-m-d', strtotime($valeurs['date_sortie'] . ' +14 days'))) {
            $erreurs[] = 'Un pret ne peut pas depasser 14 jours.';
        }
        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = "L'equipement choisi n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
            );
            $stmt->execute([
                ':equipement'  => $valeurs['equipement'],
                ':emprunteur'  => $valeurs['emprunteur'],
                ':email'       => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour' => $valeurs['date_retour'],
                ':remarques'   => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
            ]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $stmt->execute([':id' => $valeurs['equipement']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    public static function rendre(int $id): void
    {
        $pdo = Database::connexion();

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id');
            $stmt->execute([':date' => date('Y-m-d'), ':id' => $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = (SELECT equipement_id FROM prets WHERE id = :id)");
            $stmt->execute([':id' => $id]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }
}
