<main class="container my-4">
    <div class="container my-4">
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