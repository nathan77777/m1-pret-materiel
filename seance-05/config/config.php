<?php

const RACINE = __DIR__ . '/..'; // DIR part sur 'src' ici, donc on retourne d'un pas.
// les tests définissent DB_FILE avant d'inclure ce fichier, pour utiliser une base temporaire
defined('DB_FILE') || define('DB_FILE', RACINE . '/data/pret.sqlite');
const NOM_APPLICATION = "";