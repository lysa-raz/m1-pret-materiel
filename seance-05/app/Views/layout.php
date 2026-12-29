<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"<?= $chemin === '/' ? ' aria-current="page"' : '' ?>><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link<?= $chemin === '/equipements' ? ' active' : '' ?>"<?= $chemin === '/equipements' ? ' aria-current="page"' : '' ?> href="<?= url('/equipements') ?>">Équipements</a></li>
            <li class="nav-item"><a class="nav-link<?= $chemin === '/prets/nouveau' ? ' active' : '' ?>"<?= $chemin === '/prets/nouveau' ? ' aria-current="page"' : '' ?> href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a></li>
          </ul>
          <button class="btn btn-sm btn-outline-secondary ms-lg-3" id="theme-toggle" type="button">Theme sombre</button>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
<?= $contenu ?>
  </main>

  <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= url('/js/theme.js') ?>"></script>
</body>
</html>
