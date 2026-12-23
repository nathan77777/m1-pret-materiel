<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<main class="container my-4">
        <h2>Équipements</h2>
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge bg-success">Disponible</span></td>
              <td> <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
            </tr>        <tr>
              <td>VP-002</td><td>Cable</td><td><span class="badge bg-warning">Prêté</span></td>
              <td> <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
            </tr>        <tr>
              <td>VP-003</td><td>Pointeur laser</td><td><span class="badge bg-success">Disponible</span></td>
              <td> <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
            </tr>        <tr>
              <td>VP-004</td><td>Ordinateur</td><td><span class="badge bg-danger">En panne</span></td>
              <td> <a href="detail.php" class="btn btn-sm btn-outline-primary">Voir</a></td>
            </tr>
          </tbody>
        </table>
</main>

<footer class="container text-center text-body-tertiary border-top py-3">
  <p>© 2026 ITUniversity</p>
</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
