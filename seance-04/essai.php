<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/autoload.php';

use App\Models\Equipement;

$tous = Equipement::tous();
print_r($tous);