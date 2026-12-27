<?php
// \d correspond a 'un chiffre' et + corresponde a 'une ou plusieurs', donc \d+ = une ou plusieurs chiffres
return [
    ['GET', '/', 'action_accueil'],
    ['GET', '/equipements', 'action_liste'],
    ['GET', '/equipements/{id}', 'action_detail'],
    ['GET', '/prets/nouveau', 'action_formulaire'],
    ['POST', '/prets/nouveau', 'action_enregistrer'],
    ['POST', '/prets/{id}/retour', 'action_retour'],
];