<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    // match c'est l'equivalent de switch case
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}

function url(string $chemin = '/', array $parametres = []): string
{
    $adresse = '/' . ltrim($chemin, '/');
    // http_build_query encode les valeurs (espaces, accents, &...)
    return $parametres === [] ? $adresse : $adresse . '?' . http_build_query($parametres);
}

// vue('liste', ['equipements' => $equipements], 'Équipements') affiche app/Views/liste.php dans layout.php
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);
    // ob_start() dit à PHP : au lieu d'envoyer l'affichage du gabarit, garde-le en mémoire, jusqu'à ce que ob_get_clean() me le rende pour le placer dans le layout.
    ob_start();
    require RACINE . '/app/Views/' . $gabarit . '.php';
    // recupere le texte garde en memoire et arrete la capture
    $contenu = ob_get_clean();

    // layout.php utilise $titre et $contenu
    require RACINE . '/app/Views/layout.php';
}

// never : la fonction ne rend jamais la main, elle se termine toujours par exit
function rediriger(string $chemin): never
{
    // 303 : apres un POST, le navigateur doit charger la nouvelle adresse en GET
    header('Location: ' . url($chemin), true, 303);
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    // affichage de la page d'erreur dans le layout, sans lien actif dans le menu
    vue('erreur', ['pageActive' => '', 'code' => $code, 'message' => $message], "Erreur $code");
    exit;
}

// valeur d'un champ envoyé en POST, sans les espaces autour
function champ(string $cle): string
{
    return trim((string) (Flight::request()->data->$cle ?? ''));
}
