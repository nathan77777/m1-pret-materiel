<?php

// include ne charge qu'un fichier a la fois, jamais un dossier entier
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/router.php';
require_once __DIR__ . '/../src/actions.php';

$routes = require __DIR__ . '/../src/routes.php';

header('Content-Type: text/html; charset=UTF-8');

// echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
// echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
// echo 'Chemin   : ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";
// echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);

