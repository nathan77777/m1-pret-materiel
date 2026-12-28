<?php

namespace App\Core;

class Request
{

    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    // fonction chemin_courant migre
    public function chemin(): string
    {
        // parse_url ici est une fonction native PHP qui sait deja decouper l'url par path et query
        // en utilise PHP_URL_PATH ici pour dire a parse_url de ne retourner que la section 'path' 
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        // rtrim permet d'enlever le '/' a droite. on utilise par trim car trim va egalement enlever celui de gauche
        // la condition ici nous permet de renvoyer tout de suite '/' si le chemin est '/' pour eviter le path vide
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        return trim($_GET[$cle] ?? '');
    }

    public function post(string $cle): string
    {
        return trim($_POST[$cle] ?? '');
    }


}

