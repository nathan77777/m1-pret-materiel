<?php

const RACINE = __DIR__ . '/..'; // DIR part sur 'src' ici, donc on retourne d'un pas.
// les tests définissent DB_FILE avant d'inclure ce fichier, pour utiliser une base temporaire
// sinon : variable d'environnement DB_FILE (Docker), ou à défaut le chemin local
defined('DB_FILE') || define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
const NOM_APPLICATION = "";