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

$titre = 'Detail';
$page = 'detail';
require __DIR__ . '/inc/header.php';
?>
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
            <?php else: ?>
              <form action="retour.php" method="post" class="d-inline">
                <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
              </form>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
