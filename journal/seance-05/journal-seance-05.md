# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU3097 |
| **Nom et prénom** | ANDRIANIAINA Diay Nathan |
| **Date** | 30/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | `https://github.com/nathan77777/m1-pret-materiel.git` | |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
  1. le routeur (Router.php)
  2. le chargeur automatique (autoload.php)
  3. Les tests (la fonction verifier())
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10h25 | 1 | modification composer.jon | | |
| 10h38 | 2 | écriture des routes avec `Flight::route()` dans `config/routes.php` : `/`, `/equipements`, `/equipements/@id:[0-9]+` | avec `@id:int`, `/equipements/1` renvoie 404 : le texte après `:` est une expression régulière | `@id:[0-9]+` (aide de l'IA, échange n° 1) |
| 10h45 | | point d'entrée `public/index.php` : chemin des vues, inclusion des routes, `Flight::start()` | | |
| 10h52 | | ajustement des contrôleurs : `accueil()` renommée `index()`, recherche lue avec `Flight::request()->query`, constructeur supprimé de `Controller`, `$id` reçu en `string` puis converti dans `detail()` | erreur 500 sur les trois routes | contrôleurs adaptés à la façon dont Flight les appelle (aide de l'IA, voir section 6) |
| 11h16 | 3 | contrôleurs transformés en classes simples sans héritage ; `vue()`, `rediriger()` et `erreur()` déplacées de la classe `Controller` (supprimée) vers `app/helpers.php` ; ajout de `champ()` pour lire les champs POST | `PretController` utilisait encore `$this->requete`, qui n'existe plus | lecture avec `Flight::request()->data` dans `champ()` (aide de l'IA) |
| 11h18 | | `vue()` remplacée par `afficher($gabarit, $donnees, $titre)` : deux rendus avec `Flight::render()`, la vue de contenu étant stockée dans `$contenu` puis insérée dans `layout.php` | | |
| 11h18 | | redirection avec `Flight::redirect()` après un prêt ou un retour, suppression de `rediriger()` | `Flight::redirect()` n'arrête pas le script | `return` après la redirection dans `enregistrer()` (aide de l'IA) |
| 11h51 | | page introuvable avec `Flight::map('notFound', ...)` ; ajout des routes `/prets` (formulaire, enregistrement, retards, retour) | | |
| 12h | 4 | completion tableau de comparaison | | |
| 14h42 | 5 | lecture de router, route et engine dans vendor, reponse a la question | | |
| 15h | 6 | Défi A - API JSON : contrôleur `ApiEquipementController`, routes `GET /api/equipements` et `GET /api/equipements/@id` avec `Flight::json()`, test avec `curl.exe -i` | avec la contrainte `[0-9]+`, `/api/equipements/abc` aurait renvoyé la page 404 en HTML | route sans contrainte, identifiant vérifié avec `ctype_digit()` dans le contrôleur |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient les versions exactes des dependance installees. On versionne ce fichier car la commande `composer install` a besoin de ce fichier pour connaitre quelle version de dependance installer lors de son activation.  `composer install` installe les dependances dans l'application, donc elles n'existent pas encore, mais `composer update` mets a jour les dependances deja existante.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : c'est l'engine de Flight qui cree l'objet controller. Le serveur retourne une erreur 500 quand on declare une methode avec un paramètre `int $id` dqns le controleur: "Argument #1 ($id) must be of type int, string given, called in ...\vendor\flightphp\core\flight\core\Dispatcher.php on line 344`" -> explication: Flight charge automatiquement les parametre des requete sous format string vers les methodes du controlleur, donc mettre un type int dans le parametre retourne une erreur; il faut plutot caster en int dans le code.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : 
> Tableau de comparaison:
> | Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
> |---|---|---|---|
> | Lecture de la méthode et du chemin | la logique se fait dans Router.php qui parse le chemin, cherche la ligne de route correspondante et appelle la methode en convertissant le parametre en (int) | Flight gere la liaison entre les routes et les controlleurs nativement grace a Flight::route() mais il n'ajoute que le format string comme parametre vers les methodes du controlleur | 60 lignes (le contenu Router entier) |
> | Correspondance des routes | [methode, motif, [controlleur, methode]] | [endpoint combine (methode + motif), [controlleur, methode]] | aucune |
> | Paramètres d'URL | charge en int dans les methodes du controlleur | charge en string dans le param du controlleur | aucune |
> | Lecture de GET et POST | charge par les fonctions requete->get() et requete->post() | charge par Flight::request()->query et Flight::request()->data | aucune |
> | Rendu des vues | utilise ob_stat() et ob_get_clean() pour stocker temporairement en memoire la vue | utilise Flight::render() | 2 a 4 lignes |
> | Réponses 404 et 405 | Erreurs gerees par Router.php | Erreurs directement geres par Flight dans routes | 10 lignes |
> | Redirection | fonction rediriger() | directement avec Flight redirect | environ 5 lignes |
> | Chargement des classes | se faisait par autoload.php ecrit manuellement | se fait par autoload de vendor | environ 10 lignes (fichier autoload) |
>
> -> conclusion: Flight facilite l'integration entre couches metiers comme l'integration et la liaison entre routages et logique metier. Les elementes restant a faire etant la creation des vues, l'ecriture des requetes le les logique metiers elles-memes.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : les deux routeurs repondent 405 quand l'adresse existe mais pas avec cette methode et 404 quand l'adresse n'existe pas. Les differences sont :
> - la casse : Flight l'ignore par défaut (`/EQUIPEMENTS/2` répond 200), alors que l'expression de mon routeur en tenait compte (404) ;
> - les paramètres d'URL : mon routeur les convertissait en `int` avec `intval`, Flight les transmet en `string` ;
> - les contraintes : mon routeur imposait toujours des chiffres (`{id}` devenait `\d+`), Flight permet de choisir l'expression (`@id:[0-9]+`) et accepte n'importe quel segment sans contrainte.
>
> La lecture du code source montre ce que fait réellement la version installe : l'expression reguliere construite, les comportements par defaut (casse ignorée, `/` final accepte) et l'endroit exact ou le choix entre 404 et 405 est fait. Elle permet de verifier la documentation au lieu de la croire.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 -> page d'accueil | oui |
| `GET /equipements/2` | 200 -> page de detail de l'equipement 2 | oui |
| `GET /equipements/abc` | 404 -> page introuvable | oui |
| `GET /equipements/999` | 404 -> page d'equipement introuvable | oui |
| `POST /prets/nouveau` avec des données invalides | 200 -> redirection sur le formulaire avec liste d'erreurs | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) |  | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 200 -> pret enregistre et redireation vers la liste d'equipements | oui |
| `php tests/modeles.php` | toutes les fonctions de test marchent comme avant | oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, lignes 151 à 162 (methode `matchUrl()`). `@id:[0-9]+` devient `(?P<id>[0-9]+)` ; l'expression complete est teste ligne 167.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. La decision est dans `vendor/flightphp/core/flight/Engine.php`, lignes 698 à 705 : l'adresse correspond mais pas la methode, donc Flight appelle `methodNotFound()` (remplace par la notre dans `config/routes.php`). La route concerne est reperee dans `net/Router.php`, lignes 285 a 290.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 (`Engine.php`, ligne 928, `_redirect()`), le meme que dans `rediriger()` de la seance 4.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie 2 / niveau 1** :
- **Essai seul avant le prompt (durée, résultat)** : 10minutes, code complete avec quelques erreurs
- **Prompt envoyé** : « Tu pourrais relire @seance-05/config/routes.php et @seance-05/app/Controllers/EquipementController.php pour verifier si c'est correct ? »
- **Réponse retenue (résumé)** : quatre problèmes signalés :
  1. Flight passe un objet `flight\Engine` au constructeur des contrôleurs, alors que `Controller` attend un `App\Core\Request` (`TypeError`).
  2. Dans `@id:int`, le texte après `:` est une expression régulière : `/equipements/1` renvoie 404. Il faut écrire `@id:[0-9]+`.
  3. La route `/` appelle `index`, mais la méthode de la séance 5 s'appelle encore `accueil` (le renommage a été fait dans `seance-04`).
  4. La recherche lit le paramètre `q`, alors que le champ du formulaire s'appelle `reference`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : l'IA a simulé des requêtes (`TypeError` et 404 sur `/equipements/1` reproduits) et lu `Dispatcher.php` de Flight.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : Partie 5
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** (résumé) : « Comment tester `GET /prets/3/retour` alors que curl ne marche pas, et où Flight décide-t-il du code de réponse ? »
- **Réponse retenue (résumé)** :
  1. Sous PowerShell, `curl` est un alias de `Invoke-WebRequest` : il faut écrire `curl.exe -i`.
  2. `GET /prets/3/retour` répond 405. Le routeur (`net/Router.php`, lignes 285 à 290) retient la route dont l'adresse correspond mais pas la méthode, puis `Engine.php` (lignes 698 à 705) appelle `methodNotFound()` au lieu de `notFound()`.
  3. `@id:[0-9]+` devient `(?P<id>[0-9]+)` dans `net/Route.php` (lignes 151 à 162).
  4. Réponses rédigées pour la question de la partie 5 et la section 4 (différences avec le routeur de la séance 4, redirection 303).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : Flight a son propre version de Router, un peu similaire a celui qu'on a ecrit avant.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Erreur 500 sur `GET /`, `GET /equipements` et `GET /equipements/1`. `TypeError: App\Core\Controller::__construct(): Argument #1 ($request) must be of type App\Core\Request, flight\Engine given, called in ...\vendor\flightphp\core\flight\core\Dispatcher.php on line 341` (`app/Core/Controller.php`, ligne 8) | Flight crée lui-même le contrôleur et passe son objet `flight\Engine` au constructeur, alors que celui-ci attendait le `Request` que fournissait notre ancien routeur | suppression du constructeur et de la propriété `$requete` ; la requête est lue avec `Flight::request()` | vérifier qui instancie les contrôleurs quand on remplace le routeur. Pour voir le message derrière un 500 : `Flight::set('flight.handle_errors', false);` avant `Flight::start()` |
| Erreur 500 sur `GET /equipements/1`, apparue après la première correction. `TypeError: App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in ...\vendor\flightphp\core\flight\core\Dispatcher.php on line 344` (`app/Controllers/EquipementController.php`, ligne 21) | Flight transmet les paramètres d'URL sous forme de chaînes ; notre routeur les convertissait avec `intval` | `detail(string $id)` puis `$id = (int) $id;` | recevoir les paramètres d'URL en `string` et les convertir dans le contrôleur |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, API JSON.
- **Démarche suivie** :
  1. création du contrôleur `app/Controllers/ApiEquipementController.php` avec `liste()` et `detail()`, qui réutilisent le modèle `Equipement` et répondent avec `Flight::json()` ;
  2. ajout des routes `GET /api/equipements` et `GET /api/equipements/@id` dans `config/routes.php` ;
  3. pour un identifiant inconnu, réponse 404 avec `{"erreur":"Équipement introuvable"}`. La route n'a pas de contrainte `[0-9]+` : le contrôleur vérifie l'identifiant avec `ctype_digit()`, pour que `/api/equipements/abc` reçoive aussi une erreur en JSON et non la page HTML.
- **Résultat** (captures dans `journal/seance-05/captures/`) : `/api/equipements/3` répond 200 avec l'équipement en JSON, `/api/equipements/999` répond 404 avec le message JSON.

  ![Test de l'API JSON avec curl.exe](captures/test_json_defiA.png)
- **Limites constatées** :
  - l'API est en lecture seule
  - une adresse inexistante renvoie encore une page HTML

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer permet d'utiliser des dependances deja existante afin de faciliter le developpement des fonctionnalites.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> composer.lock doit etre versionner car c'est celui qui gere les versions des dependances, cependant vendor peut etre genere automatiquement par composer install si on en a besoin.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> a l'aide de son propre Router integre dans router.php.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> dans notre routeur fait maison, une difference de comportement c'est le cast du parametre vers la methode du controlleur (en int) qui est en string pour Flight. 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 1- les requetes SQL et la gestion des modeles, 2- les vues affichage html

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> utiliser le micro-framework si on veut developper rapidement une application moyenne avec une structure MVC. A eviter si c'est une application tres simple ou tres complexe. 

---

## 9. Bilan

- **Une notion maintenant claire** : le routage: comment Flight recupere la requete, le faire correspondre a un controlleur et executer la methode.
- **Une notion encore floue** : les autres facons de gestion de chemin
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : la fonction `route()` dans `flight\net\Router.php`
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
