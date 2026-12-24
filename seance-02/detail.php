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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>
<header>
  <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">Prêt de matériel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#menu" aria-controls="menu"
              aria-expanded="false" aria-label="Afficher la navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link active" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>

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

<footer class="container text-center text-body-tertiary border-top py-3">
  <p>© 2026 ITUniversity</p>
</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>