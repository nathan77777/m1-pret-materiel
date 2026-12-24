<?php 
  require __DIR__ . '/inc/db.php';

  // le ?? ici veut dire une valeur 'falsy' c-a-d si cest null ou autre qu'une valeur
  $idSelected = (int) ($_GET['idEquipement'] ?? 0);

  $pdo = connecter();

  // retourne la liste des erreurs (tableau vide si tout est valide)
  function validate_form(PDO $pdo, array $data): array {
    $erreurs = [];
    // trim() = manala espace aloha sy aorian'ny string
    $emprunteur = trim($data['emprunteur'] ?? '');
    $email = trim($data['email'] ?? '');
    $dateSortie = $data['date_sortie'] ?? '';
    $dateRetour = $data['date_retour'] ?? '';
    $idEquipement = (int) ($data['equipement'] ?? 0);

    if ($emprunteur === '') {
      $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($dateSortie === '' || $dateRetour === '') {
      $erreurs[] = "Les deux dates sont obligatoires.";
    } elseif ($dateRetour < $dateSortie) {
      // Les dates sont au format AAAA-MM-JJ : on peut les comparer comme du texte
      $erreurs[] = "Le retour prévu ne peut pas être antérieur à la date de sortie.";
    }

    // On revérifie en base : la liste affichée a pu changer ou être modifiée
    $stmt = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$idEquipement]);
    if (!$stmt->fetch()) {
      $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    return $erreurs;
  }

  function enregistrer_pret(PDO $pdo, array $data): bool {
    $pdo->beginTransaction();
    try {
      $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
      $stmt->execute([(int) $data['equipement']]);

      // si rowcount est 0, cela signifie que rien n'a ete modifie et que le status est autre que dispo
      if ($stmt->rowCount() === 0) {
        $pdo->rollBack();
        return false;
      }

      $stmt = $pdo->prepare(
        "INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
         VALUES (?, ?, ?, ?, ?, ?)"
      );
      $remarques = trim($data['remarques'] ?? '');
      $stmt->execute([
        (int) $data['equipement'],
        trim($data['emprunteur']),
        trim($data['email']),
        $data['date_sortie'],
        $data['date_retour'],
        $remarques === '' ? null : $remarques,
      ]);

      $pdo->commit();
      return true;
    } catch (Throwable $ex) {
      // requete failed donc on annule tout
      $pdo->rollBack();
      throw $ex;
    }
  }

  $erreurs = [];
  // ceci permet de connaitre avec quelle methode on a appele ce fichier (par un get ou post ou autres)
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // En cas d'erreur, on garde l'équipement choisi dans la liste
    $idSelected = (int) ($_POST['equipement'] ?? 0);

    $erreurs = validate_form($pdo, $_POST);
    if ($erreurs === []) {
      if (enregistrer_pret($pdo, $_POST)) {
        header('Location: detail.php');
        exit;
      }
      $erreurs[] = "Cet équipement n'est plus disponible.";
    }
  }

  $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

?>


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
          <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>
    <?php if ($erreurs !== []): ?>
      <div>
        <ul>
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <form action="formulaire.php" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($_POST['emprunteur'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
          <?php foreach ($equipements as $eq): ?>
              <option value="<?= (int) $eq['id'] ?>" <?= $idSelected === (int) $eq['id'] ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($_POST['date_sortie'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($_POST['date_retour'] ?? '') ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" class="form-control"><?= e($_POST['remarques'] ?? '') ?></textarea>
      </div>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

<footer class="container text-center text-body-tertiary border-top py-3">
  <p>© 2026 ITUniversity</p>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
