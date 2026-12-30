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

// afficher('liste', ['equipements' => $equipements], 'Équipements') affiche app/Views/liste.php dans layout.php
function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    // 1er rendu : la vue de contenu n'est pas envoyée, elle est stockée dans la variable $contenu
    Flight::render($gabarit, $donnees, 'contenu');
    // 2e rendu : layout.php insère $contenu ($donnees reste disponible, dont $pageActive)
    Flight::render('layout', ['titre' => $titre]);
}

// never : la fonction ne rend jamais la main, elle se termine toujours par exit
function erreur(int $code, string $message): never
{
    http_response_code($code);
    // affichage de la page d'erreur dans le layout, sans lien actif dans le menu
    afficher('erreur', ['pageActive' => '', 'code' => $code, 'message' => $message], "Erreur $code");
    exit;
}

// valeur d'un champ envoyé en POST, sans les espaces autour
function champ(string $cle): string
{
    return trim((string) (Flight::request()->data->$cle ?? ''));
}
