<main class="container my-4">

  <h2>Équipements</h2>
  <form action="<?= e(url('/equipements')) ?>" method="get" class="d-flex gap-2 my-3">
    <input type="search" name="reference" class="form-control" placeholder="Référence" aria-label="Référence"
      value="<?= e($reference) ?>">
    <button type="submit" class="btn btn-primary">Rechercher</button>
  </form>

  <?php if ($equipements === []): ?>
    <p>Aucun équipement trouvé.</p>
  <?php endif; ?>
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th>Référence</th>
        <th>Désignation</th>
        <th>État</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?= url('equipements/' . (int) $eq['id']) ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>