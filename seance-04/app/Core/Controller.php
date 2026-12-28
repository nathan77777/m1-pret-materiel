<?php
namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(private Request $request)
    {
        $this->requete = $request;
    }


    // vue('liste', ['equipements' => $equipements], 'Équipements') affiche templates/liste.php dans layout.php
    public function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        extract($donnees, EXTR_SKIP);
        ob_start();
        // ob_start() dit à PHP : au lieu d'envoyer l'affichage du gabarit, garde-le en mémoire, jusqu'à ce que ob_get_clean() me le rende pour le placer dans le layout.
        require RACINE . '/app/Views/' . $gabarit . '.php';
        // recupere le texte garde en memoire et arrete la capture
        $contenu = ob_get_clean();

        // layout.php utilise $titre et $contenu
        require RACINE . '/app/Views/layout.php';
    }

    private static function url(string $chemin = '/', array $parametres = []): string
    {
        $adresse = '/' . ltrim($chemin, '/');
        // http_build_query encode les valeurs (espaces, accents, &...)
        return $parametres === [] ? $adresse : $adresse . '?' . http_build_query($parametres);
    }

    // never : la fonction ne rend jamais la main, elle se termine toujours par exit
    public function rediriger(string $chemin): never
    {
        // 303 : apres un POST, le navigateur doit charger la nouvelle adresse en GET
        header('Location: ' . self::url($chemin), true, 303);
        exit;
    }

    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        // affichage de la page d'erreur dans le layout, sans lien actif dans le menu
        $this->vue('erreur', ['pageActive' => '', 'code' => $code, 'message' => $message], "Erreur $code");
        exit;
    }


}

