<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$page = 'index';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="h2 mb-3">Bienvenue</h1>
    <p class="lead">Application de pret de materiel de l'ITU : consultez les equipements disponibles ou enregistrez un nouveau pret.</p>
    <a class="btn btn-primary" href="liste.php">Voir les equipements</a>
    <a class="btn btn-outline-secondary" href="formulaire.php">Nouveau pret</a>
<?php require __DIR__ . '/inc/footer.php'; ?>
