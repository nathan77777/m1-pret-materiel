<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  // une seule requete : GROUP BY regroupe les equipements par etat et COUNT(*) compte chaque groupe
  // FETCH_KEY_PAIR donne un tableau [etat => nombre]
  $nbParEtat = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);

  $titre = 'Équipements';
  $pageActive = 'index';
  include __DIR__ . '/inc/header.php';
?>

  <main class="main">
    <div class="container my-4">
      <h1>Prêt de matériel</h1>
      <h2>Équipements par état</h2>
      <div class="row">
        <?php foreach ($nbParEtat as $etat => $nb): ?>
          <div class="col-md-4 mb-3">
            <div class="card text-center">
              <div class="card-body">
                <p class="fs-1 mb-0"><?= (int) $nb ?></p>
                <p class="mb-0"><?= e($etat) ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
