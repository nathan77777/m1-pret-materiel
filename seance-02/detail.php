<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  // id reçu dans l'URL, ou 0 s'il est absent
  $id = $_GET['id'] ?? 0;
  // si ce n'est pas un nombre (ex : "abc"), on met 0 : aucun équipement n'a cet id, donc erreur 404
  if (!is_numeric($id)) {
    $id = 0;
  }

  $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
  $stmt->execute([$id]);
  $equipement = $stmt->fetch(); // false si aucun équipement trouvé

  $prets = [];
  if ($equipement) {
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
  } else {
    // fonction qui renvoie le code 404
    http_response_code(404);
  }

  // classe Bootstrap de la pastille selon l'etat d'un equipement (meme fonction que dans liste.php)
  function classe_etat(string $etat): string
  {
      return match ($etat) {
          'Disponible' => 'text-bg-success',
          'Prêté'      => 'text-bg-warning',
          'En panne'   => 'text-bg-danger',
          default      => 'text-bg-secondary',
      };
  }

  $titre = 'Détail';
  $pageActive = 'liste';
  include __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <a href="liste.php">&lt;-- Retour à la liste</a>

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
            <a href="formulaire.php?idEquipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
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
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
