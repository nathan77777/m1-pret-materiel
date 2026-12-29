# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU3097 |
| **Nom et prénom** | ANDRIANIAINA Diay Nathan |
| **Date** | 28/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | | **Dépôt public** | `https://github.com/nathan77777/m1-pret-materiel.git` | |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 9h31 |
| **Système et version de PHP** | Windows / PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
> 1. toute la logique metier dans actions.php 
> 2. les requetes SQL repetitives
> 3. la recherche par reference de la seance 2 n'est pas encore migree dans `action_liste()`
> -> la seance 4 va permettre de resoudre le probleme de 1 et 2 en separant les responsabilites.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 8h13 | 1 | mise en place de l'arborescence de `seance-04/` (`app/Controllers`, `app/Core`, `app/Models`, `config`, `tests`), puis commit | | |
| 8h24 | | creation de la classe `Database` : connexion PDO unique dans `connexion()` | | propriete statique `$pdo`, creee au premier appel puis reutilisee |
| 8h51 | | creation du modele `Equipement` : `trouver()`, `tous()`, `disponibles()`, `estDisponible()`, `decompte()` | `tous('VP')` : `near "%": syntax error` ; `decompte()` renvoie un format different de celui attendu par la vue `accueil.php` | `%` places dans la valeur passee a `execute()` ; `fetchAll(PDO::FETCH_KEY_PAIR)` (aide de l'IA, echange n° 1) |
| 9h16 | 2 | deplacement de la configuration de `src/config.php` vers `config/config.php` (`RACINE`, `DB_FILE`) | | |
| 9h18 | | completion du point d'entree `public/index.php` : `$routeur->repartir(new Request())` | `Class "App\Core\Router" not found` au test | normal a ce stade : `Router.php` et `Request.php` sont encore vides |
| 9h21 | | completion du chargeur automatique `app/autoload.php` | aucune classe trouvee : chemins de dossiers (`app/Models/`) utilises a la place de l'espace de noms | prefixe `'App\\'` et remplacement de `\` par `/` (aide de l'IA, echange n° 2) |
| 9h28 | | test du chargeur avec `php essai.php` : `Equipement::tous()` affiche les 4 equipements | `Class "App\Core\Database" not found` : `autoload.php` n'etait pas inclus dans `essai.php` | inclusion de `config.php` et `autoload.php` (aide de l'IA, voir section 6) |
| 10h23 | 3 | implementation de Request | | |
| 10h55 | | implementation de Controller et Router | | |
| 11h22 | | implementation AccueilController | | |
| 11h55 | | implementation EquipementController, PretController | | |
| 7h40 | 4 | implementation script test | | |
| 7h50 | 5 | experiences A et B | | |
| 8h10 | 6 | defi B. retards | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse :
> - `static` signifie que la méthode n'est pas reliée à une instance de la classe : elle peut être appelée directement, sans créer d'objet de cette classe (`Equipement::trouver(1)`).
> - La connexion est conservée dans une propriété statique pour ne pas la recréer à chaque appel : `connexion()` vérifie si elle existe déjà et si oui, la réutilise. Elle est conservée jusqu'à la fin de la requête HTTP.
> - `self::` sert pour les méthodes et propriétés statiques, `$this->` pour celles qui ont besoin qu'une instance soit créée.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :
> - Inclure `autoload.php` (`require`) enregistre seulement la fonction du chargeur. PHP l'appelle ensuite, au moment où une classe pas encore chargée est utilisée, par exemple à la ligne `Equipement::tous()`. Il faut donc inclure `autoload.php` avant cette ligne.
> - Si le nom du fichier ne correspond pas au nom de la classe, le chargeur ne trouve pas le fichier (`is_file()` renvoie `false`) : il n'exécute pas le `require`, et la classe n'est pas trouvée (`Class "..." not found`).

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :  la méthode `erreur()` du contrôleur de base est publique car elle est appelée depuis l'extérieur de la classe. Quand on regroupe la validation, on n'a qu'une seule surce de verite et on peut egalement reutiliser cette validation dans une autre controlleur plus tard.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :
> - Les contrôleurs : ils dépendent de la requête HTTP (`$_GET`, `$_POST`), et `rediriger()` et `erreur()` se terminent par `exit`, ce qui arrêterait le script de test.
> - Les vues : elles produisent du HTML, il faut un navigateur pour vérifier l'affichage.
> - Le routeur et les codes HTTP (200, 303, 404, 405) : il faut un serveur et de vraies requêtes.
> - Le script teste seulement les modèles, car ils ne dépendent que de la base de données.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :
> - Un seul fichier de l'application : `app/Models/Pret.php` (méthode `valider()`). `tests/modeles.php` pour verification (14 jours accepté, 15 jours refusé), donc 2 fichiers au total.
> - Dans la séance 2, il aurait aussi fallu modifier un seul fichier, `formulaire.php`. L'effort d'écriture est donc presque le même, mais ce fichier mélange la validation, le SQL et le HTML, et la règle se teste seulement à la main dans le navigateur. De plus, si une deuxième page créait des prêts, il faudrait y recopier la règle.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | | |
| `grep -rn "Database" app/Controllers app/Views` | | |
| `grep -rnE "echo|<html|<div" app/Models` | | |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | | |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | | |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : `valider()` refuse un retour prévu plus de 14 jours après la sortie. 2 fichiers : `app/Models/Pret.php` (la règle) et `tests/modeles.php` (2 vérifications).
- **Même modification dans la séance 2 : fichiers concernés** : 1 fichier, `formulaire.php` (fonction `validate_form()`), sans test automatisé possible facilement.
- **Conclusion sur la séparation des responsabilités** : pour cette petite règle, le nombre de fichiers ne baisse pas. Le gain est on sait tout de suite où modifier, on ne risque pas de casser l'affichage, la règle est testée automatiquement et elle sert à tous les contrôleurs.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie 1 / niveau 1** : méthodes `tous()` et `decompte()` du modèle (`app/Models/Equipement.php`)
- **Essai seul avant le prompt (durée à compléter)** : première version des cinq méthodes, avec `LIKE %?%` dans `tous()` et un simple `fetchAll()` dans `decompte()`.
- **Prompt envoyé** : Tu pourrais me donner des instructions sur les methodes suivantes et sur d'eventuelles erreurs ?
- **Réponse retenue (résumé)** :
  - `tous()` : `tous('VP')` donne `SQLSTATE[HY000]: General error: 1 near "%": syntax error`. Un `?` remplace une valeur entière, donc les `%` vont dans la valeur : `LIKE ?` et `execute(['%' . $reference . '%'])`. Il faut aussi une valeur par défaut (`$reference = ''`) et le test `!== ''`, car `"0"` vaut `false` en PHP.
  - `decompte()` : pas de message d'erreur, mais un mauvais format. La vue `accueil.php` attend `['Disponible' => 2, ...]` et non une liste de lignes, d'où `PDO::FETCH_KEY_PAIR`.
  - `estDisponible()` : version raccourcie, avec `self::trouver($id)`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test par l'IA sur une base en mémoire, avant et après correction : `tous('VP')` renvoie seulement `VP-001`, `tous()` renvoie les 4 équipements, `decompte()` renvoie `Disponible => 2, En panne => 1, Prêté => 1`.
- **Apprentissage (une phrase, avec vos mots)** : methode de concatenation de variable de recherche, FETCH_KEY_PAIR permet de retourner un map du resultat avec le nom de colonne comme cle

### Échange n° 2

- **Partie 2 / niveau 1** : chargeur automatique (`app/autoload.php`) et point d'entrée (`public/index.php`)
- **Essai seul avant le prompt (10min, résultat faux pour `autoload.php`, correct pour `index.php`)** : `$prefixe = 'app/Models/\\';` et `str_replace('\\', 'app/Models/', ...)` dans `autoload.php`, `$routeur->repartir(new Request());` dans `index.php`.
- **Prompt envoyé** : relis le code suivant et dis-moi si mes changements sont correctes. (avec la contrainte du sujet et les lignes à compléter dans `autoload.php` et `index.php`)
- **Réponse retenue (résumé)** :
  - Le préfixe est `'App\\'` : `$classe` contient le nom complet de la classe (`App\Models\Pret`), et non un chemin de dossier. Avec `App\`, le chargeur trouve aussi les classes de `App\Core` et `App\Controllers`.
  - `str_replace('\\', '/', ...)` remplace chaque `\` par un `/` : `App\Models\Pret` devient `Models/Pret`, puis `app/Models/Pret.php` avec `__DIR__` et `.php`.
  - `new Request()` est correct. L'erreur `Class "App\Core\Router" not found` reste normale tant que `Router.php` est vide.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test par l'IA avec `class_exists()`. Avant correction, aucune classe n'est trouvée. Après correction, `App\Core\Database` et `App\Models\Equipement` sont chargées, et une classe inconnue renvoie `false` sans erreur.
- **Apprentissage (une phrase, avec vos mots)** : comment gerer la normalisation des noms des modeles.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught Error: Class "App\Core\Database" not found in D:\ITUniversity\M1\m1-pret-materiel\seance-04\app\Models\Equipement.php:19` (appel depuis `essai.php`, ligne 7) | `essai.php` chargeait seulement `Equipement.php`, sans `autoload.php`. Or `Equipement::tous()` utilise `Database`, et `use` ne charge pas le fichier : il crée seulement un raccourci vers le nom de la classe. | inclure `config/config.php` (pour `DB_FILE`) et `app/autoload.php` dans `essai.php`, à la place du `require_once` de `Equipement.php` (aide de l'IA) | inclure `config.php` et `autoload.php` au début de chaque script lancé directement (`essai.php`, `init.php`, `tests/modeles.php`) |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B. Prêts en retard
- **Démarche suivie** :
  1. Modèle : ajout de `Pret::enRetard()`, qui cherche les prêts non rendus dont la date de retour prévue est passée.
  2. Contrôleur : ajout de `retards()` dans `PretController`.
  3. Route : ajout de `/prets/retards`.
  4. Vue : création de `retards.php` et ajout d'un lien « Retards » dans le menu.
  5. Tests : ajout de 3 vérifications dans `tests/modeles.php`.
- **Résultat** (captures dans `journal/seance-04/captures/`) : la page affiche les prêts en retard, avec le nombre de jours de retard et un bouton pour enregistrer le retour. Quand le matériel est rendu, le prêt disparaît de la liste. Les 23 vérifications réussissent.
- **Limites constatées** : Il n'y a pas de recherche dans cette liste.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> modele: c'est celui qui parle avec la base, dedients les logiques metiers. vue: c'est celle qui affiche les contenus. le contoleur: celui qui guide vers ou rediriger une requete.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 1- on ne doit pas retouver des balises html dans les modeles;  2- on ne doit pas trouver d'appel direct a la base de donnees dans controller ni les vues. 

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> le chargeur automatique permet de faciliter l'inclusion d'une classe dans une autre en normalisant le nom de la classe par le nom du fichier.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> pour ne pas a devoir implementer le reste de controleurs et vues pour tester le modele.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> une methode static peut etre appellee par la classe, mais une methode d'instance doit imperativement creer une instance de la classe avant de l'appeler. ex: valider() est static et erreur() est une methode d'instance. 

**6. Deux limites de ce MVC fait maison**

> 1: on ne peut pas tester les autres couches controleurs et vues. 2: manipulation directe de requete SQL, on pourrait peut etre utiliser un approche oriente objet.


---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** : l'ecriture d'un script de test
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. le routeur (Router.php)
  2. le chargeur automatique (autoload.php) a l'aide de Composer par exemple
  3. Les tests (la fonction verifier()), que PHPUnit peut remplacer
- **Question à poser en début de séance 5** : Comment tester les contrôleurs et les vues sans ouvrir le navigateur ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
