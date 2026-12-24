<?php 
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();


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
