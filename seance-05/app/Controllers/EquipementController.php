<?php

namespace App\Controllers;

use Flight;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;


class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->reference ?? ''));
        $equipements = Equipement::tous($recherche);
        $this->vue('liste', ["pageActive" => "liste", "equipements" => $equipements, "reference" => $recherche], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, "Equipement introuvable");
        }

        $prets = Pret::getPrets($id);
        $this->vue('detail', ["pageActive" => "liste", "equipement" => $equipement, "prets" => $prets], 'Détail');
    }
}
