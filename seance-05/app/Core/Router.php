<?php

namespace app\Core;

use App\Core\Controller;


class Router
{

    public function __construct(private array $routes)
    {
    }

    private function construire_motif(string $route): string
    {
        $motif = preg_replace('#\{(\w+)\}#', '(?<$1>\d+)', $route);
        return '#^' . $motif . '$#';
    }


    // Renvoie null si le chemin ne correspond pas, sinon les paramètres : ['id' => 12]
    private function extraire_parametres(string $route, string $chemin): ?array
    {
        if (preg_match($this->construire_motif($route), $chemin, $trouve) !== 1) {
            return null;
        }
        // preg_match renvoie [0 => '/equipements/12', 'id' => '12', 1 => '12'] :
        // on ne garde que les clés textuelles
        $parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);
        return array_map('intval', $parametres);
    }

    public function repartir(Request $requete): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode, $motif, [$classe, $action]]) {
            $parametres = $this->extraire_parametres($motif, $requete->chemin());
            if ($parametres === null) {
                continue;
            }
            $chemin_connu = true;
            if ($methode !== $requete->methode()) {
                continue;
            }

            // declare un objet de type du controlleur et execute l'action appellee
            (new $classe($requete))->$action(...$parametres);
            return;
        }

        $controller = new Controller($requete);
        if ($chemin_connu) {
            $controller->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controller->erreur(404, 'Page introuvable.');
    }
}
