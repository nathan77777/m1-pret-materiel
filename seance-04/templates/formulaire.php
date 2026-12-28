<main class="container my-4">
  <h2>Nouveau prêt</h2>
  <?php if ($erreurs !== []): ?>
    <div>
      <ul>
        <?php foreach ($erreurs as $erreur): ?>
          <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <form action="/prets/nouveau" method="post">

    <div class="mb-3">
      <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
      <input type="text" id="emprunteur" name="emprunteur" class="form-control"
        value="<?= e($_POST['emprunteur'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">E-mail</label>
      <input type="email" id="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label for="equipement">Équipement</label>
      <select id="equipement" name="equipement" class="form-select">
        <?php foreach ($equipements as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>">
            <?= e($eq['designation']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" class="form-control"
          value="<?= e($_POST['date_sortie'] ?? '') ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" class="form-control"
          value="<?= e($_POST['date_retour'] ?? '') ?>">
      </div>
    </div>

    <div class="mb-3">
      <label for="remarques" class="form-label">Remarques</label>
      <textarea id="remarques" name="remarques" class="form-control"><?= e($_POST['remarques'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
  </form>
</main>
