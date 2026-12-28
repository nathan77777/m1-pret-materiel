<main class="container my-4">
  <a href="/equipements">&lt;-- Retour à la liste</a>

  <?php if (!$equipement): ?>
    <div class="alert alert-danger my-3" role="alert">Équipement introuvable.</div>
  <?php else: ?>
    <div class="card my-3">
      <div class="card-body">
        <h1 class="card-title">
          <?= e($equipement['reference']) ?> . <?= e($equipement['designation']) ?>
          <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </h1>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a href="/prets/nouveau" class="btn btn-primary">Emprunter</a>
        <?php endif; ?>
      </div>
    </div>

    <h2>Historique des prêts</h2>
    <?php if ($prets === []): ?>
      <p>Aucun prêt pour cet équipement.</p>
    <?php else: ?>
      <ul>
        <?php foreach ($prets as $pret): ?>
          <li>
            <?= e($pret['emprunteur']) ?> . <?= e($pret['date_sortie']) ?> -> <?= e($pret['date_retour_prevue']) ?>
            <?php if ($pret['date_retour_effective'] !== null): ?>
              (rendu le <?= e($pret['date_retour_effective']) ?>)
            <?php else: ?>
              <form action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="post" class="d-inline">
                <button type="submit" class="btn btn-sm btn-outline-primary">Enregistrer le retour</button>
              </form>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  <?php endif; ?>
</main>
