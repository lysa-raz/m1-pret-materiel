<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil | Pret de materiel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="index.php" aria-current="page">Prêt de matériel</a>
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
    <h1 class="h2 mb-3">Bienvenue</h1>
    <p class="lead">Application de pret de materiel de l'ITU : consultez les equipements disponibles ou enregistrez un nouveau pret.</p>
    <a class="btn btn-primary" href="liste.php">Voir les equipements</a>
    <a class="btn btn-outline-secondary" href="formulaire.php">Nouveau pret</a>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
