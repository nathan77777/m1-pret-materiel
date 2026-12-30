<?php
use App\Controllers\AccueilController;
use App\Controllers\ApiEquipementController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('GET /prets/retards', [PretController::class, 'retards']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

// API JSON
Flight::route('GET /api/equipements', [ApiEquipementController::class, 'liste']);
Flight::route('GET /api/equipements/@id', [ApiEquipementController::class, 'detail']);

// appele par Flight quand aucune route ne correspond a l'adresse
Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

Flight::map('methodNotFound', function (): void {
    erreur(405, 'Méthode non autorisée pour cette adresse.');
});
