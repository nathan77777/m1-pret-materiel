<?php

function action_accueil(): void
{
    $pdo = connecter();
    $nbParEtat = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);

    vue('accueil', ["nbParEtat" => $nbParEtat], 'Équipements');
}

// Actions provisoires : elles seront reliees a la base et aux templates en partie 3

function action_liste(): void
{
    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    vue('liste', ["equipements" => $equipements], 'Équipements');
}

// $id vient du (\d+) de la route, deja converti en entier par repartir()
function action_detail(int $id): void
{
    echo "Action detail, equipement $id";
}

function action_formulaire(): void
{
    echo "Action formulaire";
}

function action_enregistrer(): void
{
    echo "Action enregistrer";
}

// $id vient aussi de l'URL : /prets/3/retour donne 3
function action_retour(int $id): void
{
    echo "Action retour, pret $id";
}
