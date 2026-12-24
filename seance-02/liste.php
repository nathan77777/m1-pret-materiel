<?php 
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  // référence recherchée (paramètre q de l'URL), vide = on affiche tout
  $recherche = trim($_GET['q'] ?? '');
  if ($recherche === '') {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
  } else {
    // (experience A, injection SQL)
    // la saisie est collee dans le SQL, donc ' OR '1'='1 renvoie tous les equipements
    // $sql = "SELECT * FROM equipements WHERE reference = '" . $recherche . "' ORDER BY reference";
    // $equipements = $pdo->query($sql)->fetchAll();

    // requete preparee : la valeur saisie est envoyee a part, elle ne peut pas modifier le SQL
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE reference = ? ORDER BY reference');
    $stmt->execute([$recherche]);
    $equipements = $stmt->fetchAll();
  }


  // classe Bootstrap de la pastille selon l'etat d'un equipement
  function classe_etat(string $etat): string
  {
      // match c'est l'equivalent de switch case
      return match ($etat) {
          'Disponible' => 'text-bg-success',
          'Prêté'      => 'text-bg-warning',
          'En panne'   => 'text-bg-danger',
          default      => 'text-bg-secondary',
      };
  }

  $titre = 'Équipements';
  $pageActive = 'liste';
  include __DIR__ . '/inc/header.php';
?>

<main class="container my-4">
        <h2>Équipements</h2>
        <form action="liste.php" method="get" class="d-flex gap-2 my-3">
          <label for="q" class="visually-hidden">Référence</label>
          <input type="search" id="q" name="q" class="form-control" placeholder="Référence (ex : VP-001)" value="<?= e($recherche) ?>">
          <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>
        <?php if ($equipements === []): ?>
          <p>Aucun équipement trouvé.</p>
        <?php endif; ?>
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
              <?php foreach ($equipements as $eq): ?>
                <tr>
                  <td><?= e($eq['reference']) ?></td>
                  <td><?= e($eq['designation']) ?></td>
                  <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                  <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                </tr>
              <?php endforeach; ?>
          </tbody>
        </table>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
