<?php

function action_accueil(): void
{
    $pdo = connecter();
    $nbParEtat = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);

    vue('accueil', ["pageActive" => "accueil", "nbParEtat" => $nbParEtat], 'Équipements');
}

// Actions provisoires : elles seront reliees a la base et aux templates en partie 3

function action_liste(): void
{
    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    vue('liste', ["pageActive" => "liste", "equipements" => $equipements], 'Équipements');
}

// $id vient du (\d+) de la route, deja converti en entier par repartir()
function action_detail(int $id): void
{
    $pdo = connecter();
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
        erreur(404, 'Aucun Equipement ne correspond a cet id.');
    }
    vue('detail', ["pageActive" => "liste", "equipement" => $equipement, "prets" => $prets], 'Détail');
}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    vue('formulaire', ["pageActive" => "formulaire", "erreurs" => [], "equipements" => $equipements], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    // retourne la liste des erreurs (tableau vide si tout est valide)
    function validate_form(PDO $pdo, array $data): array
    {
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

    function enregistrer_pret(PDO $pdo, array $data): bool
    {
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


    $erreurs = validate_form($pdo, $_POST);
    if ($erreurs === []) {
        if (enregistrer_pret($pdo, $_POST)) {
            rediriger('/equipements');
        }
        $erreurs[] = "Cet équipement n'est plus disponible.";
    }

    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    vue('formulaire', ["erreurs" => $erreurs, "equipements" => $equipements], 'Nouveau prêt');

}

// $id vient aussi de l'URL : /prets/3/retour donne 3
function action_retour(int $id): void
{
    echo "Action retour, pret $id";
}
