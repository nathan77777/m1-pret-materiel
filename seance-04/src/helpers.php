<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// classe Bootstrap de la pastille selon l'etat d'un equipement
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

// construit une adresse de l'application : url('/equipements', ['q' => 'VP-001']) donne /equipements?q=VP-001
// dans le HTML, on l'echappe avec e() : e(url('/equipements'))
function url(string $chemin = '/', array $parametres = []): string
{
    $adresse = '/' . ltrim($chemin, '/');
    // http_build_query encode les valeurs (espaces, accents, &...)
    return $parametres === [] ? $adresse : $adresse . '?' . http_build_query($parametres);
}

// vue('liste', ['equipements' => $equipements], 'Équipements') affiche templates/liste.php dans layout.php
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    // chaque cle du tableau devient une variable : ['equipements' => ...] donne $equipements
    // EXTR_SKIP empeche d'ecraser $gabarit, $donnees et $titre
    extract($donnees, EXTR_SKIP);

    // a partir d'ici, ce qui est affiche est garde en memoire au lieu d'etre envoye au navigateur
    ob_start();
    // ob_start() dit à PHP : au lieu d'envoyer l'affichage du gabarit, garde-le en mémoire, jusqu'à ce que ob_get_clean() me le rende pour le placer dans le layout.
    require RACINE . '/templates/' . $gabarit . '.php';
    // recupere le texte garde en memoire et arrete la capture
    $contenu = ob_get_clean();

    // layout.php utilise $titre et $contenu
    require RACINE . '/templates/layout.php';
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

function chemin_courant(): string
{
    // parse_url ici est une fonction native PHP qui sait deja decouper l'url par path et query
    // en utilise PHP_URL_PATH ici pour dire a parse_url de ne retourner que la section 'path' 
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    // rtrim permet d'enlever le '/' a droite. on utilise par trim car trim va egalement enlever celui de gauche
    // la condition ici nous permet de renvoyer tout de suite '/' si le chemin est '/' pour eviter le path vide
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
