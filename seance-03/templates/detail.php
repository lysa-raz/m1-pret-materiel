    <a href="<?= url('/equipements') ?>">← Retour à la liste</a>

    <div class="card my-3">
      <div class="card-body">
        <h1 class="h4 card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?> <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span></h1>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a class="btn btn-primary" href="<?= url('/prets/nouveau', ['equipement' => (int) $equipement['id']]) ?>">Emprunter</a>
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
            <form action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post" class="d-inline">
              <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
