<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;


class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire();
    }

    public function enregistrer(): void
    {
        // post() applique deja trim()
        $pret = [
            'equipement_id' => (int) $this->requete->post('equipement'),
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($pret);
        if ($erreurs === []) {
            if (Pret::enregistrer($pret)) {
                $this->rediriger('/equipements');
            }
            $erreurs[] = "Cet équipement n'est plus disponible.";
        }

        $this->afficherFormulaire($erreurs);
    }

    public function retards(): void
    {
        $prets = Pret::enRetard();
        $this->vue('retards', ["pageActive" => "retards", "prets" => $prets], 'Prêts en retard');
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable.');
        }

        if (!Pret::rendre($pret)) {
            // 409 : la demande est correcte, mais elle contredit l'état actuel du prêt
            $this->erreur(409, 'Ce prêt est déjà rendu.');
        }
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $erreurs = []): void
    {
        $equipements = Equipement::disponibles();
        $this->vue('formulaire', ["pageActive" => "formulaire", "erreurs" => $erreurs, "equipements" => $equipements], 'Nouveau prêt');
    }
}
