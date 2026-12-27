# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU3097 |
| **Nom et prénom** | ANDRIANIAINA Diay Nathan |
| **Date** | 27/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | `https://github.com/nathan77777/m1-pret-materiel.git` |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 14h44 |
| **Système et version de PHP** | Windows / PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
- Defaut 1: connexion a la base repetitive
- Defaut 2: logique metier PHP integre dans la partie affichage html.
- Defaut 3:  requetes SQL dans l'affichage.
-> Etat actuel du code: fichiers refactorises mais le code reste a adapter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 1h30 | 1 | modification index.php + ajout code dans helpers.php | quelles sont les fonctions utilisees pour completer la fonction `chemin_courant()`?  | documentation avec l'IA |
| |  | correction des chemins (`config.php`, `db.php`, `init.php`) + connexion unique dans `connecter()` | comment ouvrir la connexion une seule fois par requete, quel que soit le nombre d'appels a `connecter()` ? | variable `static $pdo` : la connexion est creee au premier appel puis reutilisee (aide de l'IA) |
| 1h | 2 | definition des 6 routes dans `routes.php` | comment capturer un nombre dans l'URL ? (essai avec `(int)` dans le motif) | `(\d+)` : un ou plusieurs chiffres, captures par les parentheses (aide de l'IA) |
| | | ecriture de `repartir()` et `erreur()` dans `router.php` | comment comparer le chemin avec le motif de chaque route ? (essai avec `match`) | `preg_match()` pour comparer, `array_map('intval', ...)` pour convertir en entiers (aide de l'IA) |
| | | appel de `repartir()` dans `index.php` | `Call to undefined function repartir()` : `include('../src')` vise un dossier | un `require_once` par fichier (correction par l'IA, voir section 6) |
| | | creation des actions dans `actions.php` : `action_accueil()` | comment `repartir()` trouve-t-elle les actions ? | `$action(...)` appelle la fonction dont le nom est ecrit dans `routes.php` (explication de l'IA) |
| 1h | 3 | deplacement de `erreur()` de `router.php` vers `helpers.php` | `Cannot redeclare function erreur()` : la fonction etait restee dans les deux fichiers | suppression de la copie dans `router.php` (correction par l'IA) |
| | | deplacement de `e()` de `db.php` vers `helpers.php` | `Cannot redeclare function e()` : meme probleme, trouve pendant les tests | suppression de la copie dans `db.php` (correction par l'IA) |
| | | ajout de `url()`, `vue()` et `rediriger()` dans `helpers.php` | comment ecrire `url()` et `vue()` ? le role de `extract`, `ob_start` et `ob_get_clean` n'est pas encore clair | `url()` et `vue()` ecrites par l'IA, `rediriger()` verifiee et completee par l'IA, puis demande d'explication de `vue()` (voir echange n° 7) |
| 2h | 3 | page accueil (`GET /`) : requete SQL dans `action_accueil()`, HTML dans `accueil.php`, header et footer reunis dans `layout.php`, puis test | page affichee en texte brut, puis CSS non charge | `text/html` au lieu de `text/plain` dans `index.php`, `url()` pour le lien du CSS et deplacement de `css/` dans `public/` (aide de l'IA, voir section 6 pour le CSS) |
| | | page liste (`GET /equipements`) : SQL dans `action_liste()`, HTML seul dans `liste.php`, puis test | recherche par reference pas encore migree | formulaire de recherche mis en commentaire, a reprendre |
| | | page detail (`GET /equipements/3`) : SQL dans `action_detail()`, HTML seul dans `detail.php`, puis test | | `erreur(404, ...)` si l'equipement n'existe pas |
| | | page nouveau pret (`GET` et `POST /prets/nouveau`) : affichage dans `action_formulaire()`, validation et enregistrement dans `action_enregistrer()`, puis test | | le routeur separe GET et POST, donc le test de `REQUEST_METHOD` est supprime ; `rediriger()` apres un pret valide |
| | | suppression de l'ancien code dans les templates : connexion, SQL, `include` du header et du footer, copies de `classe_etat()` | | |
| | | ajustement de `init.php` : inclusion de `config.php` et `db.php`, chemins relatifs | | a lancer depuis `seance-03/` |
| 15mn | 4 | test des routes sur navigateur et Postman | | |
| 15mn | 5 | deplacement de fichiers et observation du comportement du serveur | | |
| | 6 | routes a parametres nommes : `/equipements/{id}` remplace `#^/equipements/(\d+)$#` dans `routes.php` | comment faire comprendre au routeur que `{id}` correspond a `(\d+)` ? (idee de depart : une version etendue de `preg_match()`) | `construire_motif()` traduit la route en motif, et `preg_match()` fait la comparaison comme avant (aide de l'IA, voir echange n° 8) |
| | | ajout de `extraire_parametres()` et adaptation de `repartir()` dans `router.php`, puis test des routes | `preg_match()` renvoie chaque parametre sous deux cles (`'id'` et `1`) | `array_filter()` garde seulement les cles textuelles, puis `$action(...$parametres)` appelle `action_detail(id: 3)` |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : apres `rtrim`, `/equipements` et `/equipements/` sont les memes (`/equipements`) car rtrim n'enleve que le slash a droite. `public` est passe en racine du serveur pour qu'on a qu'un seul point d'entree dans le projet, cela nous permet egalement de ne pas exposer directement les logiques metier et connexion a la base, qui sont dans une autre repertoire. 

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> - L'operateur `...` deballe un tableau : chaque element devient un argument separe de la fonction. Pour `/equipements/3`, `$action(...[3])` revient a ecrire `action_detail(3)`. Pour `/equipements`, le tableau est vide, donc l'action est appelee sans argument. Le meme code marche donc pour toutes les routes.
> - 404 veut dire que l'adresse n'existe pas (`/equipements/abc`). 405 veut dire que l'adresse existe, mais pas avec cette methode (`GET /prets/3/retour`, qui n'accepte que POST). Les distinguer indique au client ce qui est faux, l'adresse ou la methode, et simplifie le debogage.
> - `preg_match` capture toujours du texte (`'3'`). En convertissant dans le routeur, on le fait une seule fois pour toutes les routes : les actions recoivent directement un entier (`int $id`) et n'ont plus a le convertir.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : seul le fichier index.php est maintenant accessible directement depuis le navigateur et c'est ce fichier qui manipule les autres logiques php. Chaque ancienne page contennait le code de header et footerm et maintenant on l'a defini une seule fois dans le layout.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Seul ce que le navigateur doit demander directement (index.php, CSS, images) va dans public/. Tout le reste (configuration, mots de passe, base, code) reste en dehors, et PHP y accède par le chemin du disque.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200: page d'accueil | Oui |
| `GET /equipements/` | 200: page liste d'equipements | Oui |
| `GET /equipements/3?q=x` | 200: page de detail d'un equipement | Oui (car le route est programme pourne pas lire le query apres l'id) |
| `GET /equipements/999` | 404: equipement introuvable | Oui |
| `GET /equipements/abc` | 404: page introuvable | Oui (car le pattern dans le routes exige un id numerique) |
| `POST /equipements` | 405: method not allowed | Oui (car POST pour equipements n'est pas enregistre dans le routes) |
| `GET /prets/3/retour` | 405: method not allowed | Oui (pas enregistre dans routes) |
| `POST /prets/3/retour` (prêt déjà rendu) | 409 (conflict): page avec message "ce pret est deja rendu." | Oui |
| `GET /index.php` | 404: page introuvable | Oui (car la redirection vers les pages sont maintenant geres par routes et '/index.php' n'y est pas present) |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  addresse = http://localhost:8000/pret.sqlite, code 200 -> telechargement automatique du fichier pret.sqlite par le navigateur.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : `/src/db.php` => code 404, `/templates/layout.php` => code 404, `/data/pret.sqlite` avec la base remise dans `data/` => code 404
- **Explication du risque** : mettre le fichier sql dans le meme repertoire que le point d'entre peut exposer ce dernier, ce qui peut causer le risquer de vol.
- **Règle d'architecture retenue** : Seul ce que le navigateur doit demander directement (index.php, CSS, images) va dans public/. Tout le reste (configuration, mots de passe, base, code) reste en dehors, et PHP y accède par le chemin du disque. 

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie 1 / niveau 1** : 
- **Essai seul avant le prompt (10 min, aucun résultat)** : deviner les noms de fonctions (a utilise split(?))
- **Prompt envoyé** : quelles sont les fonctions utilisees pour completer la fonction `chemin_courant()`?
- **Réponse retenue (résumé)** : parse_url(): fonction PHP qui permet deja de separer un url + rtrim(): pour enlever le dernier '/'
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : connaissance de parse_url(), distinction entre trim() et rtrim()

### Échange n° 2

- **Partie 1 / niveau 1** : organisation des fichiers (`src/config.php` et `src/db.php`)
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Tu saurais pourquoi l'inclusion des constantes dans le fichier db.php ici n'est pas coherent avec config.php ? le DB_FILE utilise toujours la constante dans la seance 2
- **Réponse retenue (résumé)** : PHP utilise bien le `DB_FILE` de la séance 3. La confusion viendrait de l'éditeur, qui analyse les deux séances ensemble et trouve deux constantes du même nom. Corrections proposées:
  - `db.php` : `require_once __DIR__ . '/config.php';` au lieu de `require 'config.php';`, pour ne pas dépendre du dossier courant.
  - `config.php` : `RACINE = __DIR__ . '/..'` et `DB_FILE = RACINE . '/data/pret.sqlite'`, car `RACINE` pointe vers `src/` et non vers la racine du projet.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test par l'IA : affichage de `DB_FILE` et de `get_included_files()` après inclusion de `db.php`. Le chemin est bien dans `seance-03`, et seuls `db.php` et `config.php` de la séance 3 sont inclus.
- **Apprentissage (une phrase, avec vos mots)** : require exécute le fichier à chaque appel, require_once vérifie d'abord si le fichier a déjà été inclus. Si oui, il ne fait rien.

### Échange n° 3

- **Partie 1 / niveau 1** : connexion unique à la base (`src/db.php`)
- **Essai seul avant le prompt (10 min, résultat fausse)** : a ajoute require_once pour l'inclusion de db dans toute les pages.
- **Prompt envoyé** : comment faire en sorte que la connexion ne soit ouverte qu'une seule fois par requête, quel que soit le nombre d'appels à connecter() ?
- **Réponse retenue (résumé)** : déclarer `static $pdo = null;` dans `connecter()` et créer la connexion seulement si `$pdo === null`. Les appels suivants renvoient le même objet. À la fin de la requête HTTP, PHP libère la variable, donc chaque requête ouvre sa propre connexion.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `var_dump(connecter() === connecter());` affiche `bool(true)`, donc les deux appels renvoient la même connexion.
- **Apprentissage (une phrase, avec vos mots)** : en faite require_once ne verifie que si le fichier a deja ete inclus ou non, mais cela n'empeche pas a la fonction `connecter()` de creer une nouvelle connexion a chaque fois. La solution a donc ete de convertir $pdo en static, qui conserve sa valeur a chaque appel.

### Échange n° 4

- **Partie 2 / niveau 1** : capture des nombres dans les routes (`src/routes.php`)
- **Essai seul avant le prompt (durée à compléter, résultat faux)** : utilisation de `(int)` dans les motifs : `#^/equipements/(int)$#` et `#^/prets/(int)/retour$#`.
- **Prompt envoyé** : est ce que la definition des deux route GET sur 5 ligne et POST sur 8 ligne est ici correct? Sinon comment capturer les variables numeriques (donc Le chemin /equipements/3 doit capturer 3, le chemin /equipements/abc ne doit correspondre à rien.)
- **Réponse retenue (résumé)** : dans une expression régulière, `(int)` cherche le texte « int » et non un nombre. Il faut `(\d+)` : `\d` est un chiffre, `+` veut dire une ou plusieurs fois, et les parenthèses capturent la valeur. `^` et `$` obligent tout le chemin à correspondre. La valeur capturée est un texte (`'3'`), à convertir ensuite en entier dans le routeur.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test par l'IA avec une copie corrigée du routeur : `/equipements/3` transmet l'entier `3` à `action_detail`, `/equipements/abc` donne 404.
- **Apprentissage (une phrase, avec vos mots)** : methode de capture d'un nombre par l'url

### Échange n° 5

- **Partie 2 / niveau 1** : comparaison du chemin avec les routes (`src/router.php`)
- **Essai seul avant le prompt (durée à compléter, résultat faux)** : utilisation de `match($motif, $chemin, $trouve)` pour la comparaison et de `array_map('redirect:', $trouve)` pour les paramètres.
- **Prompt envoyé** : Comment comparer le pattern dans route avec le chemin fourni ?
- **Réponse retenue (résumé)** :
  - `preg_match($motif, $chemin, $trouve)` compare le chemin au motif : elle renvoie `1` si le chemin correspond et range les valeurs capturées dans `$trouve`. `match` est un mot réservé de PHP, une sorte de `switch`, d'où l'erreur de syntaxe.
  - `array_map('intval', $trouve)` convertit chaque texte capturé en entier (`'3'` devient `3`).
  - `erreur()` devra arrêter le script avec `exit`, sinon une erreur 405 est suivie d'une 404.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test par l'IA sur une copie corrigée du routeur, avec des actions factices : `GET /equipements/3` et `POST /prets/3/retour` transmettent l'entier `3`, `GET /equipements/abc` donne 404, `GET /prets/3/retour` donne 405 (suivi d'une 404 car la fonction `erreur()` factice n'avait pas de `exit`).
- **Apprentissage (une phrase, avec vos mots)** : le fonctionnement de la fonction preg_match (qui compare un un chemin avec le pattern) et array_map (pour une conversion)

### Échange n° 6

- **Partie 2 / niveau 1** : appel des actions par le routeur (`src/router.php` et `src/actions.php`)
- **Essai seul avant le prompt (durée à compléter)** : création de `action_accueil()` dans `actions.php`, sans savoir si `repartir()` pouvait la trouver.
- **Prompt envoyé** : comment les actions sont ils trouves automatiquement par la fonction repartir ?
- **Réponse retenue (résumé)** :
  - `index.php` charge `actions.php` avec `require_once`. Les fonctions PHP étant globales, les actions sont ensuite utilisables dans `router.php`.
  - `routes.php` associe chaque chemin au nom d'une action, écrit comme un simple texte (`'action_accueil'`).
  - `repartir()` met ce texte dans `$action`. Avec `$action(...)`, PHP appelle la fonction qui porte ce nom (« fonction variable »). Le nom doit donc être le même dans `routes.php` et `actions.php`, sinon : `Call to undefined function`.
  - Les autres actions ont été écrites par l'IA, en version provisoire (un simple `echo`).
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test de l'app sur le navigateur
- **Apprentissage (une phrase, avec vos mots)** : index.php relie le tout par les inclusions.

### Échange n° 7

- **Partie 3 / niveau 1** : fonctionnement de la fonction `vue()` (`src/helpers.php`)
- **Essai seul avant le prompt (durée, résultat)** : (10 min) documentation sur les trois fonctions extract(), ob_start() et ob_get_clean()
- **Prompt envoyé** : explique simplement la fonction vue ici et pourquoi utiliser ces fonctions dedans (leur roles) et c'est quoi EXTR_SKIP ? Donnes un scenario d'exemple si possible.
- **Réponse retenue (résumé)** : `vue()` assemble le gabarit (contenu propre à une page) et `layout.php` (cadre commun à toutes les pages).
  - `extract($donnees, EXTR_SKIP)` transforme chaque clé du tableau en variable : `['recherche' => 'VP-001']` donne `$recherche`. `EXTR_SKIP` empêche d'écraser une variable qui existe déjà (`$gabarit`, `$donnees`, `$titre`).
  - `ob_start()` garde l'affichage en mémoire au lieu de l'envoyer au navigateur.
  - `ob_get_clean()` renvoie le texte gardé en mémoire et arrête la capture. Le résultat est mis dans `$contenu`, que `layout.php` affiche au bon endroit. Sans cette capture, le contenu serait envoyé avant le `<head>` et le menu.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test par l'IA avec de petits gabarits de test : le contenu s'affiche bien à l'intérieur du layout, et une clé `titre` dans les données n'écrase pas `$titre`. À refaire avec les vrais gabarits, car `layout.php` est encore vide.
- **Apprentissage (une phrase, avec vos mots)** : ob_start() dit à PHP : au lieu d'envoyer l'affichage du gabarit, garde-le en mémoire, jusqu'à ce que ob_get_clean() me le rende pour le placer dans le layout.

### Échange n° 8

- **Partie 6** : routes à paramètres nommés (`src/routes.php` et `src/router.php`)
- **Essai seul avant le prompt (durée à compléter)** : idée d'une version étendue de `preg_match()`, qui saurait que `/{id}` dans une route équivaut à `/(\d+)`.
- **Prompt envoyé** : J'aimerais implementer la logique de Routes à paramètres nommés (Écrire les routes sous la forme /equipements/{id} et construire le motif régulier automatiquement dans le routeur), aides-moi a brouilloner. L'approche que je suggere serait d'ajouter une fonction similaire a preg_match() ici mais plus flexible: cette fonction saurait comment comparer qu'une variable '/{id}' est la meme que le '/(\d+)' dans routes.php actuel
- **Réponse retenue (résumé)** : pas besoin de réécrire `preg_match()`, il suffit de traduire la route en motif avant la comparaison.
  - `construire_motif()` remplace `{id}` par le groupe nommé `(?<id>\d+)` et ajoute `#^` et `$#` autour : `/equipements/{id}` devient `#^/equipements/(?<id>\d+)$#`.
  - `extraire_parametres()` compare le chemin au motif. Elle renvoie `null` s'il ne correspond pas, sinon les paramètres convertis en entiers (`['id' => 3]`, ou `[]` si la route n'en a pas).
  - `repartir()` teste `=== null` et non `!$parametres`, car un tableau vide est considéré comme faux : les routes sans paramètre donneraient une 404.
  - Le nom dans la route doit être le même que celui du paramètre de l'action (`{id}` et `$id`), sinon PHP lève une erreur.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : reformulation du code à l'IA, qui a corrigé deux points : c'est `repartir()` et non `extraire_parametres()` qui connaît l'action. Puis test de `GET equipements/3` et `POST equipements/3/retour` dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** : `construire_motif()` remplace `{id}` par `(?<id>\d+)`, un pattern que `preg_match` sait comparer avec `35` par exemple, et on ne garde que la partie nom => valeur pour invoquer l'action.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Uncaught Error: Failed opening required '...\seance-03/inc/db.php' (include_path='.;C:\php\pear')` (`init.php`, ligne 2) | `db.php` est passe de `inc/` a `src/`, mais `init.php` garde l'ancien chemin | `require_once __DIR__ . '/src/db.php';` | chercher les anciens chemins dans tout le projet apres un deplacement de fichier |
| `Uncaught Error: Call to undefined function repartir() in D:\ITUniversity\M1\m1-pret-materiel\seance-03\public\index.php:14` (`public/index.php`, ligne 14) | `include('../src')` vise un dossier : PHP n'inclut que des fichiers, donc `router.php`, qui definit `repartir()`, n'etait jamais charge | un `require_once __DIR__ . '/../src/...'` par fichier (`db.php`, `helpers.php`, `router.php`, `actions.php`) | inclure chaque fichier par son nom, et utiliser `require_once` plutot que `include` : le script s'arrete tout de suite sur le fichier manquant au lieu d'un simple avertissement |
| `Not allowed to load local resource: file:///D:/ITUniversity/M1/m1-pret-materiel/seance-03/css/style.css` (console du navigateur, cause dans `templates/layout.php`, ligne 9) | le `href` du CSS utilisait `RACINE`, qui est un chemin du disque : le navigateur refuse de lire un fichier local depuis une page web. De plus, le dossier `css/` etait hors de `public/`, donc non expose par le serveur (404) | `href="<?= e(url('/css/style.css')) ?>"` et deplacement de `css/` dans `public/` (aide de l'IA) | `RACINE` pour les fichiers lus par PHP (`require`, base), `url()` pour les adresses lues par le navigateur (`href`, `src`, `action`) ; mettre les fichiers CSS dans `public/` |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entree unique de l'application c'est `public/` vers `index.php`. Le probleme de la seance 2 qu'il resout c'est tout d'abord la securite car dans la seance 2 on n'a pas de point d'entree, ce qui pourrait causer la fuite de donnes sensibles (comme le fichier db); il y aussi le probleme de repetition de code a chaque fichiers.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> `public/` est le dossier expose par le serveur grace a la commande `-t public` lors du lancement du serveur

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient l'url complet de la requete. On isole le chemin en utilisant `parse_url`.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> erreur 404 signifie que l'url dans la requete n'est pas connue ou que la page est introuvable. Une erreur 405 par contre singifie que la methode exige (GET ou POST) n'est pas conforme a la methode attendue par le serveur.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` demande a PHP de conserver le code en memoire et `ob_get_clean()` dit que le code est maintenant complet et peut etre envoye vers le navigateur.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 1- actions.php peut contenir rapidemnet beaucoup de logique au fil des nouvelles implementations. 2- On a besoin de refaire les memes requetes pour chaque logique avec les memes sens.

---

## 9. Bilan

- **Une notion maintenant claire** : l'utilite de la restriction.
- **Une notion encore floue** : la mise en tampon dans `vue()` : ce que devient exactement le contenu entre `ob_start()` et `ob_get_clean()`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `$contenu = ob_get_clean();` (`src/helpers.php`, ligne 41)
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. toute la logique metier dans actions.php 
  2. les requetes SQL repetitives
  3. la recherche par reference de la seance 2 n'est pas encore migree dans `action_liste()`
- **Question à poser en début de séance 4** : comment refactoriser action.php a ce qu'il ne devient trop lourd ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
