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

    <div class="card my-3">
      <div class="card-body">
        <h1 class="card-title">VP-001 . Vidéoprojecteur <span class="badge text-bg-success">Disponible</span></h1>
        <p class="card-text">Salle B12 . acheté en 2023</p>
        <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
      </div>
    </div>

    <h2>Historique des prêts</h2>
    <ul>
      <li>Rakoto . 12/11 -> 14/11</li>
      <li>Rasoa . 03/11 -> 05/11</li>
    </ul>
  </main>

<footer class="container text-center text-body-tertiary border-top py-3">
  <p>© 2026 ITUniversity</p>
</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>