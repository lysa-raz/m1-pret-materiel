    <h1 class="h2 mb-4">Prets en retard</h1>
    <div class="table-responsive">
      <table class="table table-sm table-striped table-hover align-middle small">
        <thead>
          <tr>
            <th>Reference</th><th>Designation</th><th>Emprunteur</th><th>E-mail</th><th>Retour prevu</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($prets)): ?>
            <tr>
              <td colspan="6" class="text-center text-body-secondary">Aucun pret en retard</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($prets as $pret): ?>
            <tr>
              <td><?= e($pret['reference']) ?></td>
              <td><?= e($pret['designation']) ?></td>
              <td><?= e($pret['emprunteur']) ?></td>
              <td><?= e($pret['email']) ?></td>
              <td><?= date('d/m/Y', strtotime($pret['date_retour_prevue'])) ?></td>
              <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $pret['equipement_id']) ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
