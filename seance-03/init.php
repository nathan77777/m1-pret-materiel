<?php
require __DIR__ . '/inc/db.php';

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = connecter();
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

// on utilise fetchColumn ici car cette fonction lit la première colonne de la première ligne.
$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
echo "Base créée : $nb équipements\n";
