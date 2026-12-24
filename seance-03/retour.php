<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo 'Methode non autorisee.';
    exit;
}

$pdo = connecter();

$pretId = filter_var($_POST['pret_id'] ?? '', FILTER_VALIDATE_INT);
$pret = false;

if ($pretId !== false) {
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ? AND date_retour_effective IS NULL');
    $stmt->execute([$pretId]);
    $pret = $stmt->fetch();
}

if (!$pret) {
    http_response_code(404);
    echo 'Pret introuvable ou deja rendu.';
    exit;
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

header('Location: detail.php?id=' . $pret['equipement_id']);
exit;
