<?php
function chemin_courant(): string
{
    // parse_url ici est une fonction native PHP qui sait deja decouper l'url par path et query
    // en utilise PHP_URL_PATH ici pour dire a parse_url de ne retourner que la section 'path' 
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    // rtrim permet d'enlever le '/' a droite. on utilise par trim car trim va egalement enlever celui de gauche
    // la condition ici nous permet de renvoyer tout de suite '/' si le chemin est '/' pour eviter le path vide
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
