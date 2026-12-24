<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();

$pastilles = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="h2 mb-4">Équipements</h1>
    <form action="liste.php" method="get" class="mb-3">
      <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Rechercher une designation" aria-label="Rechercher une designation" value="<?= e($q) ?>">
        <button type="submit" class="btn btn-outline-primary">Rechercher</button>
      </div>
    </form>
    <div class="table-responsive">
      <table class="table table-sm table-striped table-hover align-middle small">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4" class="text-center text-body-secondary">Aucun équipement</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge <?= $pastilles[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
