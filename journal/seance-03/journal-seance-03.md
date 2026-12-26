# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU3097 |
| **Nom et prénom** | ANDRIANIAINA Diay Nathan |
| **Date** | 26/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | `https://github.com/nathan77777/m1-pret-materiel.git` |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 11h56 |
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
| | 1 | correction des chemins (`config.php`, `db.php`, `init.php`) + connexion unique dans `connecter()` | comment ouvrir la connexion une seule fois par requete, quel que soit le nombre d'appels a `connecter()` ? | variable `static $pdo` : la connexion est creee au premier appel puis reutilisee (aide de l'IA) |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : apres `rtrim`, `/equipements` et `/equipements/` sont les memes (`/equipements`) car rtrim n'enleve que le slash a droite. `public` est passe en racine du serveur pour qu'on a qu'un seul point d'entree dans le projet, cela nous permet egalement de ne pas exposer directement les logiques metier et connexion a la base, qui sont dans une autre repertoire. 

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/` | | |
| `GET /equipements/3?q=x` | | |
| `GET /equipements/999` | | |
| `GET /equipements/abc` | | |
| `POST /equipements` | | |
| `GET /prets/3/retour` | | |
| `POST /prets/3/retour` (prêt déjà rendu) | | |
| `GET /index.php` | | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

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

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Uncaught Error: Failed opening required '...\seance-03/inc/db.php' (include_path='.;C:\php\pear')` (`init.php`, ligne 2) | `db.php` est passe de `inc/` a `src/`, mais `init.php` garde l'ancien chemin | `require_once __DIR__ . '/src/db.php';` | chercher les anciens chemins dans tout le projet apres un deplacement de fichier |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
