<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;


class EquipementController extends Controller
{
    public function liste(): void
    {
        $reference = $this->requete->get('reference');
        $equipements = Equipement::tous($reference);
        $this->vue('liste', ["pageActive" => "liste", "equipements" => $equipements, "reference" => $reference], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, "Equipement introuvable");
        }

        $prets = Pret::getPrets($id);
        $this->vue('detail', ["pageActive" => "liste", "equipement" => $equipement, "prets" => $prets], 'Détail');
    }
}
