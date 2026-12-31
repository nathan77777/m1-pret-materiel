<?php
// Tests des modèles, à lancer avec : php tests/modeles.php

// DB_FILE est défini avant d'inclure la configuration : la vraie base n'est jamais touchée
define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret_test_'));

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$nbTests = 0;
$nbEchecs = 0;

function verifier(bool $condition, string $message): void
{
    global $nbTests, $nbEchecs;
    $nbTests++;
    if (!$condition) {
        $nbEchecs++;
    }
    echo ($condition ? 'OK    ' : 'ÉCHEC ') . $message . "\n";
}

try {
    Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

    // --- Equipement : lecture ---
    verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie les 4 équipements');
    verifier(array_column(Equipement::tous('VP'), 'reference') === ['VP-001'], "tous('VP') renvoie seulement VP-001");
    verifier(Equipement::tous('ZZZ') === [], "tous('ZZZ') renvoie un tableau vide");

    $equipement = Equipement::trouver(1);
    verifier($equipement !== false && $equipement['reference'] === 'VP-001', 'trouver(1) renvoie VP-001');
    verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');

    verifier(
        array_column(Equipement::disponibles(), 'reference') === ['RP-003', 'VP-001'],
        'disponibles() renvoie seulement les équipements disponibles'
    );

    // --- Pret : validation ---
    $pret = [
        'equipement_id' => 1,
        'emprunteur' => 'Test',
        'email' => 'test@example.com',
        'date_sortie' => '2026-12-10',
        'date_retour' => '2026-12-12',
        'remarques' => '',
    ];
    verifier(Pret::valider($pret) === [], 'valider() accepte un prêt valide');
    // array_merge remplace seulement la clé indiquée : une seule erreur est attendue
    verifier(
        Pret::valider(array_merge($pret, ['email' => 'pas-un-email'])) === ["L'adresse e-mail n'est pas valide."],
        'valider() refuse un e-mail invalide'
    );
    verifier(
        Pret::valider(array_merge($pret, ['equipement_id' => 2])) === ["Cet équipement n'est pas disponible."],
        'valider() refuse un équipement déjà prêté'
    );
    verifier(
        Pret::valider(array_merge($pret, ['date_retour' => '2026-12-09']))
            === ["Le retour prévu ne peut pas être antérieur à la date de sortie."],
        'valider() refuse un retour antérieur à la sortie'
    );
    verifier(
        Pret::valider(array_merge($pret, ['date_retour' => '2026-12-24'])) === [],
        'valider() accepte un prêt de 14 jours exactement'
    );
    verifier(
        Pret::valider(array_merge($pret, ['date_retour' => '2026-12-25'])) === ['Un prêt ne peut pas dépasser 14 jours.'],
        'valider() refuse un prêt de 15 jours'
    );

    // --- Pret : retards (le prêt de Hery est prévu jusqu'au 2026-12-20) ---
    verifier(Pret::enRetard('2026-12-20') === [], "enRetard() ignore un prêt à rendre le jour même");
    $retards = Pret::enRetard('2026-12-23');
    verifier(
        array_column($retards, 'emprunteur') === ['Hery'] && $retards[0]['jours_retard'] === 3,
        'enRetard() renvoie seulement le prêt non rendu, avec 3 jours de retard'
    );
    Pret::rendre($retards[0]);
    verifier(Pret::enRetard('2026-12-23') === [], "enRetard() ne renvoie plus un prêt rendu");

    // --- Pret : enregistrement ---
    verifier(Pret::enregistrer($pret) === true, 'enregistrer() accepte un équipement disponible');
    verifier(Equipement::trouver(1)['etat'] === 'Prêté', "après enregistrer(), l'équipement est « Prêté »");
    verifier(Pret::enregistrer($pret) === false, 'enregistrer() refuse un équipement déjà prêté');
    verifier(count(Pret::getPrets(1)) === 3, "l'historique contient un seul prêt de plus (3 au total)");

    // --- Pret : retour ---
    $enCours = Pret::getPrets(1)[0]; // le plus récent, donc celui qu'on vient d'enregistrer
    verifier(Pret::rendre($enCours) === true, 'rendre() accepte un prêt en cours');
    verifier(Equipement::trouver(1)['etat'] === 'Disponible', "après rendre(), l'équipement est « Disponible »");
    verifier(Pret::trouver($enCours['id'])['date_retour_effective'] !== null, 'rendre() enregistre la date de retour');
    verifier(Pret::rendre($enCours) === false, 'rendre() refuse un prêt déjà rendu');
} catch (Throwable $ex) {
    verifier(false, 'exception inattendue : ' . $ex->getMessage());
} finally {
    // Windows refuse de supprimer un fichier encore ouvert : on ferme la connexion d'abord
    Database::fermer();
    unlink(DB_FILE);
}

echo "\n" . ($nbTests - $nbEchecs) . " / $nbTests vérifications réussies\n";
exit($nbEchecs === 0 ? 0 : 1);
