<?php

// cette fonction va permettre de remplacer la partie '/equipements/{id}'  →  '#^/equipements/(?<id>\d+)$#'
function construire_motif(string $route): string
{
    $motif = preg_replace('#\{(\w+)\}#', '(?<$1>\d+)', $route);
    return '#^' . $motif . '$#';
}


// Renvoie null si le chemin ne correspond pas, sinon les paramètres : ['id' => 12]
function extraire_parametres(string $route, string $chemin): ?array
{
    if (preg_match(construire_motif($route), $chemin, $trouve) !== 1) {
        return null;
    }
    // preg_match renvoie [0 => '/equipements/12', 'id' => '12', 1 => '12'] :
    // on ne garde que les clés textuelles
    $parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);
    return array_map('intval', $parametres);
}


function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $route, $action]) {
        $parametres = extraire_parametres($route, $chemin);
        if ($parametres === null) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        $action(...$parametres);
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
