<?php
require_once __DIR__ . '/config.php';

function connecter(): PDO
{
    // on ajuste pdo ici comme variable statique: une variable statique conserve sa valeurs d'un appel de la fonction a l'autre
    static $pdo = null;
    if ($pdo === null) {
        // Creation de connexion
        $pdo = new PDO('sqlite:' . DB_FILE);
        // comment reagir quand une requete echoue. Je choisis ERRMODE_EXCEPTION pour lever les exceptions.
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // c'est celui qui decide la forme des lignes renvoyes par fetch() et fetchAll.
        // on a le choix entre fetch_num: les cles sont numériques, fetch_assoc: les cles noms de colonnes, ou fetch_both: les deux
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }
    return $pdo;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}