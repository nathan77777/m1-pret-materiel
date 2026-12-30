<?php

namespace App\Controllers;

use Flight;

use App\Models\Equipement;
use App\Models\Pret;


class PretController
{
    public function formulaire(): void
    {
        $this->afficherFormulaire();
    }

    public function enregistrer(): void
    {
        // champ() applique deja trim()
        $pret = [
            'equipement_id' => (int) champ('equipement'),
            'emprunteur' => champ('emprunteur'),
            'email' => champ('email'),
            'date_sortie' => champ('date_sortie'),
            'date_retour' => champ('date_retour'),
            'remarques' => champ('remarques'),
        ];

        $erreurs = Pret::valider($pret);
        if ($erreurs === []) {
            if (Pret::enregistrer($pret)) {
                Flight::redirect('/equipements');
                // redirect() n'arrête pas le script
                return;
            }
            $erreurs[] = "Cet équipement n'est plus disponible.";
        }

        $this->afficherFormulaire($erreurs);
    }

    public function retards(): void
    {
        $prets = Pret::enRetard();
        afficher('retards', ["pageActive" => "retards", "prets" => $prets], 'Prêts en retard');
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if (!$pret) {
            erreur(404, 'Prêt introuvable.');
        }

        if (!Pret::rendre($pret)) {
            // 409 : la demande est correcte, mais elle contredit l'état actuel du prêt
            erreur(409, 'Ce prêt est déjà rendu.');
        }
        Flight::redirect('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $erreurs = []): void
    {
        $equipements = Equipement::disponibles();
        afficher('formulaire', ["pageActive" => "formulaire", "erreurs" => $erreurs, "equipements" => $equipements], 'Nouveau prêt');
    }
}
