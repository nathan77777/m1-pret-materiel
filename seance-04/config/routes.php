<?php

use App\Controllers\AccueilController;

return [
    ['GET', '/', [AccueilController::class, 'accueil']]
];
