<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => (int) ($_GET['equipement'] ?? 0),
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs['emprunteur']  = trim($_POST['emprunteur'] ?? '');
    $valeurs['email']       = trim($_POST['email'] ?? '');
    $valeurs['equipement']  = (int) ($_POST['equipement'] ?? 0);
    $valeurs['date_sortie'] = trim($_POST['date_sortie'] ?? '');
    $valeurs['date_retour'] = trim($_POST['date_retour'] ?? '');
    $valeurs['remarques']   = trim($_POST['remarques'] ?? '');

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

    if (empty($erreurs)) {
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

        header('Location: detail.php?id=' . $valeurs['equipement']);
        exit;
    }
}

$disponibles = $pdo->query("SELECT id, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau pret | Pret de materiel</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
          <button class="btn btn-sm btn-outline-secondary ms-lg-3" id="theme-toggle" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h1 class="h2 mb-4">Nouveau prêt</h1>
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($valeurs['emprunteur']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e($valeurs['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
          <?php foreach ($disponibles as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>"<?= (int) $eq['id'] === $valeurs['equipement'] ? ' selected' : '' ?>><?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($valeurs['remarques']) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
