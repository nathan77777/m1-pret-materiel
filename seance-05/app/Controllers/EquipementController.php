<?php

namespace App\Controllers;

use Flight;

use App\Models\Equipement;
use App\Models\Pret;


class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->reference ?? ''));
        $equipements = Equipement::tous($recherche);
        vue('liste', ["pageActive" => "liste", "equipements" => $equipements, "reference" => $recherche], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, "Equipement introuvable");
        }

        $prets = Pret::getPrets($id);
        vue('detail', ["pageActive" => "liste", "equipement" => $equipement, "prets" => $prets], 'Détail');
    }
}
