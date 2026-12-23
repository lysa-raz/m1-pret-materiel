<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$equipement = false;
$prets = [];

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();
}

if ($equipement) {
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
} else {
    http_response_code(404);
}

$pastilles = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail | Pret de materiel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
          <button class="btn btn-sm btn-outline-secondary ms-lg-3" id="theme-toggle" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.php">← Retour à la liste</a>

    <?php if (!$equipement): ?>
      <div class="alert alert-danger my-3">Equipement introuvable.</div>
    <?php else: ?>
      <div class="card my-3">
        <div class="card-body">
          <h1 class="h4 card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?> <span class="badge <?= $pastilles[$equipement['etat']] ?>"><?= e($equipement['etat']) ?></span></h1>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="h5">Historique des prêts</h2>
      <ul>
        <?php foreach ($prets as $pret): ?>
          <li>
            <?= e($pret['emprunteur']) ?> · <?= date('d/m', strtotime($pret['date_sortie'])) ?> → <?= date('d/m', strtotime($pret['date_retour_prevue'])) ?>
            <?php if ($pret['date_retour_effective'] !== null): ?>
              · rendu le <?= date('d/m', strtotime($pret['date_retour_effective'])) ?>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
