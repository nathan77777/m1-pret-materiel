<?php

namespace App\Controllers;

use App\Models\Equipement;


class AccueilController
{
    public function index(): void
    {
        $nbParEtat = Equipement::decompte();
        vue('accueil', ["pageActive" => "accueil", "nbParEtat" => $nbParEtat], "Pret Materiel");
    }
}
