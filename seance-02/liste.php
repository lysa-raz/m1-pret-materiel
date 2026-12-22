<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
          <button class="btn btn-sm btn-outline-secondary ms-lg-3" id="theme-toggle" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h1 class="h2 mb-4">Équipements</h1>
    <div class="table-responsive">
      <table class="table table-sm table-striped table-hover align-middle small">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>VP-001</td><td>Vidéoprojecteur</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td>PC-002</td><td>Ordinateur portable</td>
            <td><span class="badge text-bg-warning">Prete</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td>EN-003</td><td>Enceinte Bluetooth</td>
            <td><span class="badge text-bg-danger">En panne</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
          <tr>
            <td>RL-004</td><td>Rallonge electrique</td>
            <td><span class="badge text-bg-success">Disponible</span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
