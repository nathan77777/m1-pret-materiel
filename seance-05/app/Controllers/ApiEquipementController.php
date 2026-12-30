<?php

namespace App\Controllers;

use Flight;

use App\Models\Equipement;


class ApiEquipementController
{
    public function liste(): void
    {
        Flight::json(Equipement::tous());
    }

    public function detail(string $id): void
    {
        // la route accepte n'importe quel identifiant : "abc" doit aussi recevoir une erreur en JSON
        $equipement = ctype_digit($id) ? Equipement::trouver((int) $id) : false;

        if (!$equipement) {
            Flight::json(['erreur' => 'Équipement introuvable'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
