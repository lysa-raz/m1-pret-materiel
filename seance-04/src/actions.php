<?php
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');

    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);

    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Equipement introuvable.');
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);

    vue('detail', ['equipement' => $equipement, 'prets' => $stmt->fetchAll()], 'Detail');
}

function afficher_formulaire(array $valeurs, array $erreurs): void
{
    $disponibles = connecter()->query("SELECT id, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation")->fetchAll();

    vue('formulaire', ['valeurs' => $valeurs, 'erreurs' => $erreurs, 'disponibles' => $disponibles], 'Nouveau pret');
}

function action_formulaire(): void
{
    $valeurs = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];

    afficher_formulaire($valeurs, []);
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => trim($_POST['date_sortie'] ?? ''),
        'date_retour' => trim($_POST['date_retour'] ?? ''),
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];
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
    }

    $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $stmt->execute([$valeurs['equipement']]);
    if ($stmt->fetchColumn() !== 'Disponible') {
        $erreurs[] = "L'equipement choisi n'est pas disponible.";
    }

    if (!empty($erreurs)) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $valeurs['equipement'],
            $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour'],
            $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
        ]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$valeurs['equipement']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $valeurs['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Pret introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce pret est deja rendu.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d'), $pret['id']]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([$pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}
