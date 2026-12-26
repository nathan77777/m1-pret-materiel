<?php
 // \d correspond a 'un chiffre' et + corresponde a 'une ou plusieurs', donc \d+ = une ou plusieurs chiffres
return [
    ['GET',  '#^/$#',                       'action_accueil'],
    ['GET',  '#^/equipements$#',            'action_liste'],
    ['GET',  '#^/equipements/(\d+)$#',      'action_detail'],
    ['GET',  '#^/prets/nouveau$#',          'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',          'action_enregistrer'],
    ['POST', '#^/prets/(\d+)/retour$#',     'action_retour'],
];
