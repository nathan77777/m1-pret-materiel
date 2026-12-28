<?php

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

return [
    ['GET', '/', [AccueilController::class, 'accueil']],
    ['GET', '/equipements', [EquipementController::class, 'liste']],
    ['GET', '/equipements/{id}', [EquipementController::class, 'detail']]
];
