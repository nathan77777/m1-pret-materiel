<main class="container my-4">
  <h2>Prêts en retard</h2>

  <?php if ($prets === []): ?>
    <p>Aucun prêt en retard.</p>
  <?php else: ?>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Équipement</th>
          <th>Emprunteur</th>
          <th>E-mail</th>
          <th>Date de sortie</th>
          <th>Retour prévu</th>
          <th>Retard</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($prets as $pret): ?>
          <tr>
            <td>
              <a href="<?= e(url('/equipements/' . (int) $pret['equipement_id'])) ?>"><?= e($pret['reference']) ?></a>
              <?= e($pret['designation']) ?>
            </td>
            <td><?= e($pret['emprunteur']) ?></td>
            <td><?= e($pret['email']) ?></td>
            <td><?= e($pret['date_sortie']) ?></td>
            <td><?= e($pret['date_retour_prevue']) ?></td>
            <td><span class="badge text-bg-danger"><?= (int) $pret['jours_retard'] ?> jour(s)</span></td>
            <td>
              <form action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="post">
                <button type="submit" class="btn btn-sm btn-outline-primary">Enregistrer le retour</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>
