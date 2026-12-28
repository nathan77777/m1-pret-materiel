<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;


class AccueilController extends Controller
{
    public function accueil(): void
    {
        $nbParEtat = Equipement::decompte();
        $this->vue('accueil', ["pageActive" => "accueil", "nbParEtat" => $nbParEtat], "Pret Materiel");
    }
}
