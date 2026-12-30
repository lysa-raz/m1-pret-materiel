    <h1 class="h2 mb-3">Erreur <?= (int) $code ?></h1>
    <div class="alert alert-danger"><?= e($message) ?></div>
    <a href="<?= url('/') ?>">Retour a l'accueil</a>
