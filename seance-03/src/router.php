<?php

function erreur(int $code, string $message): never
{
    http_response_code($code);
    echo $message;
    // affichage de la page d'erreur
    exit;
}

function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        // preg_match: verifie si le patter du route en regex correspond avec le chemin fourni
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        // array_map applique une fonction à chaque élément du tableau. 
        // Ici, il faut convertir les textes capturés en entiers
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
