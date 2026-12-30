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