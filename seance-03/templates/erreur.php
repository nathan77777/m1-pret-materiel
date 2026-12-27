<main class="container my-4">
  <h1>Erreur <?= (int) $code ?></h1>
  <div class="alert alert-danger my-3" role="alert"><?= e($message) ?></div>
  <a href="<?= e(url('/equipements')) ?>">&lt;-- Retour à la liste</a>
</main>
