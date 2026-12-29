<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
            <div class="container">
                <a class="navbar-brand" href="/">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Afficher la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a
                                class="nav-link<?= $pageActive === 'accueil' ? ' active" aria-current="page' : '' ?>"
                                href="/">Accueil</a></li>
                        <li class="nav-item"><a
                                class="nav-link<?= $pageActive === 'liste' ? ' active" aria-current="page' : '' ?>"
                                href="/equipements">Équipements</a></li>
                        <li class="nav-item"><a
                                class="nav-link<?= $pageActive === 'formulaire' ? ' active" aria-current="page' : '' ?>"
                                href="/prets/nouveau">Nouveau prêt</a></li>
                        <li class="nav-item"><a
                                class="nav-link<?= $pageActive === 'retards' ? ' active" aria-current="page' : '' ?>"
                                href="/prets/retards">Retards</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <?= $contenu ?>

    <footer class="container text-center text-body-tertiary border-top py-3">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>