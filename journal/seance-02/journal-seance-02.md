# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU3097 |
| **Nom et prénom** | ANDRIANIAINA Diay Nathan |
| **Date** | 23/12/2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | `https://github.com/nathan77777/m1-pret-materiel.git` |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 24/12/2026 à 19h15 |
| **Système et version de PHP** | Windows / PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11h | 1 | remplissage des codes et requêtes sql vides | difficultés à comprendre les roles de chaque codes dans init et db | demande d'explication par l'IA |
| 19h19 | 2 | ajoute les codes manquants + ajout fonction pour verifier la classe css pour la pastille + repondre au question journal | | |
| 14h57 | 3 | integration base de donnees avec la liste deroulante + creation fonction de validation formulaire + creation fonction enregistrer_pret | comment distinguer que le fichier a ete appele par POST ou GET ? | chercher la reponse sur le web |
| 16h20 | 4 | affichage de l'equipement et de l'historique de ses prets dans detail.php + erreur 404 si l'id est invalide + bouton Emprunter si disponible + redirection de formulaire.php vers detail.php | comment verifier que l'id dans l'url est valide ? | utilisation de is_numeric |
| 18h27 | 5 | creation header.php et footer.php + inclusion des headers et footer dans les autres pages | | |
| 19h03 | 6 | ajout d'une recherche par reference dans liste.php + experience A (injection SQL) + experience B (faille XSS) dans detail.php + reponse a la question du journal | l'application n'avait pas encore de recherche pour tester l'injection SQL ; dans l'experience B, le nom de l'emprunteur etait vide apres l'alerte | ajout du formulaire de recherche avec l'aide de l'IA, puis requete preparee ; explication de l'IA : le navigateur execute le contenu de `<script>` mais ne l'affiche pas, puis echappement remis avec e() |
| 19h50 | 7 | defi D (tableau de bord) : affichage du nombre d'equipements par etat dans index.php avec une seule requete GROUP BY | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : lors de la premère fois, php init crée le dossier data (entre dans la condition if(!is_dir(...))), crée la connexion PDO mais la seconde fois on ouvre la connexion déjà existante et re utilise le dossier data. Sqlite n'est pas versionné car il est listé dans .gitignore donc il est ignoré.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : les balises php `<?= ... ?>` et `<?php echo ... ?>` font exactement la meme chose: ils affichent les valeurs d'une variable php. On fait `(int)` devant `$eq['id']` car on veut passer la valeur en format int sur le lien, et donc un cast explicite sur id est necessaire.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : après un enregistrement, on est redirigé vers `liste.php`, donc F5 recharge juste la liste et rien n'est enregistré en plus. Sans redirection, F5 renverrait le formulaire (POST) une deuxième fois, donc le résultat ne serait pas le même.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : environ 35 lignes etaient identiaues entre mes pages avant la refactorisation. la difference entre include et require c'est que `include` inclus le code dans l'autre fichier dans ce fichier, mais `require` dit plutot que ce fichier depend de l'autre pour fonctionner. nir : si on en oublie une, on a un warning. En plus, le fichier inclus partage les mêmes variables que la page, donc il peut en écraser une par erreur.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, mais cela pourrait deja etre suffisant pour se projeter d'injection sql par manipulation de requete. Par contre, elle ne protège pas contre la faille XSS : dans l'expérience B, le pret a ete enregistre avec une requête préparé, et pourtant le script s'est exécuté à l'affichage. Les deux ne sont donc pas interchangeables car la requête préparée protège la base de données au moment d'exécuter le SQL, alors que l'échappement HTML (`htmlspecialchars`, via `e()`) protège la page au moment de l'affichage.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :

  ```php
  $sql = "SELECT * FROM equipements WHERE reference = '" . $recherche . "' ORDER BY reference";
  $equipements = $pdo->query($sql)->fetchAll();
  ```

- **Recherche normale** (valeur saisie et résultat) : `VP-001` : une seule ligne affichée, VP-001 Vidéoprojecteur.
- **Recherche `' OR '1'='1`** : requête obtenue, resultat affiche, explication :
  - Requête obtenue : `SELECT * FROM equipements WHERE reference = '' OR '1'='1' ORDER BY reference`
  - Résultat affiche : les 4 équipements (CA-007, PC-014, RP-003, VP-001).
  - Explication : la premiere apostrophe saisie ferme le texte SQL, donc la suite est lue comme du code SQL. `'1'='1'` est toujours vrai, donc toutes les lignes sont renvoyées.
- **Correction appliquée** (copiez la ligne de code) :

  ```php
  $stmt = $pdo->prepare('SELECT * FROM equipements WHERE reference = ? ORDER BY reference');
  $stmt->execute([$recherche]);
  $equipements = $stmt->fetchAll();
  ```

- **Résultat après correction** : `' OR '1'='1` affiche « Aucun equipement trouve. » car la saisie est traite comme une simple ref. `VP-001` affiche toujours une seule ligne

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` (dans `detail.php`)
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom de l'emprunteur
- **Comportement observé dans la page** : une petite alerte contenant le texte « XSS » s'affiche à l'ouverture de `detail.php`, et le nom de l'emprunteur est vide dans l'historique.
- **Explication** : sans échappement, le navigateur lit le nom comme une vraie balise `<script>` et exécute son code. Le nom paraît vide car le contenu d'une balise `<script>` n'est pas affiché.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`. La fonction `e()` utilise `htmlspecialchars`, qui transforme par exemple `<` en `&lt;`. Il n'y a plus d'alerte : la balise `<script>alert('XSS')</script>` s'affiche comme un simple texte à la place du nom.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie 1 / niveau 1** :
- **Essai seul avant le prompt** (15 minutes, erreur) : j'ai essayé d'utiliser prepare() et execute() dans init.php.
- **Prompt envoyé** : Explique le fonctionnement de init.php ici et expliques pourquoi mon code est incorrect.
- **Réponse retenue**  : prepare() et execute() sont mal utilisées ici.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** : exec execute des requêtes sql bruts avec de nombreuses requêtes, query et fetch permettent principalement d'executer une requête à la fois. 


### Échange n° 2

- **Partie 5** : header et footer partagés
- **Essai seul avant le prompt** : création des fichiers `header.php` et `footer.php` dans `inc/`.
- **Prompt envoyé** : J'aimerais que tu migres le code header et footer des autres pages dedans et qu'elles partagent cela à l'aide de include.
- **Réponse retenue** : migration faite par l'IA. Chaque page définit `$titre` et `$pageActive` avant l'include, car le titre et le lien actif changent d'une page à l'autre.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** : lancement de l'application
- **Apprentissage** : on peut pre-utiliser des variables en php, utiliser des variables qui ne sont pas encore declare et les declarer au moment ou on utiliser la logique par include.

### Échange n° 3

- **Partie 6** : injection SQL et faille XSS
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : C'est quoi l'utilite de cette fonction e()? Pourqoui ne pas afficher directement les valeurs ?
- **Réponse retenue** : La requête préparée protège le SQL, `e()` protège l'affichage : il faut les deux.
- **Réponse rejetée ou modifiée**, avec la raison : une modification de `detail.php` refaite, car le fichier s'était retrouvé abîmé.
- **Vérification effectuée** : expérience B testée dans le navigateur : alerte « XSS » sans `e()`, simple texte avec `e()`.
- **Apprentissage** : deux points peuvent etre des entrees pour des attaques: le point pas SQL ou pas XSS. On peut securiser l'app par le formattage sur l'affichage et le formattage SQL. 

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `SQLSTATE[HY000]: General error: 1 near "eau": syntax error` (`liste.php`, ligne 12), en recherchant `l'eau` | la saisie etait concatenee dans la requete, donc l'apostrophe fermait le texte SQL | requete preparee avec `?` et `execute([$recherche])` | ne jamais concatener une saisie dans une requete SQL |
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D = Tableau de bord
- **Démarche suivie** :
  - Objectif : afficher sur `index.php` le nombre d'équipements par état avec une seule requête de regroupement. Style de page écrit avec l'aide de l'IA.
  - Requête : `SELECT etat, COUNT(*) FROM equipements GROUP BY etat`. `GROUP BY` regroupe les équipements par état et `COUNT(*)` compte chaque groupe.
  - `PDO::FETCH_KEY_PAIR` donne directement un tableau `état => nombre`.
- **Résultat** (captures dans `journal/seance-02/captures/`) : trois cartes sur l'accueil : 1 disponible, 2 prêtés, 1 en panne, soit les 4 équipements de la base.
- **Limites constatées** : un état sans aucun équipement n'est pas affiché, car `GROUP BY` ne crée pas de groupe vide. La requête SQL est aussi écrite directement dans la page.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET permet d'afficher les valeurs des champs sur l'url mais POST ne le permet pas, donc on utilise GET pour des valeurs qu'on veut changer rapidemenet et POST pour des valeurs plus 'secret' (ex: mdp). Dans l'app, on utilise GET ici pour la recherche par reference et POST pour le traitement de formulaire de pret.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requete prepare est plus rebouste en terme de securite car il permet d'eviter les injection par SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars ici permet de regler l'affichage des valeurs en vrai texte et pas comme des contenus html. Cela a permit d'eviter des failles comme injecter des contenus non desires.

**4. Pourquoi rediriger après un POST réussi ?**

> la redirection apres un POST reussi permet de recharger la page pour eviter le re-envoi de formulaire qui peut impliquer l'envoi de la meme formulaire plusieurs fois.

**5. Différence entre `include` et `require`**

> include permet d'injecter le code au moment ou on l'appele, souvent cela ne nuit pas vraiment le fonctionnement de la page. Mais require nous dit que cette page depend de l'autre fichier pour fonctionner causant une erreur au fonctionnement.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> defaut observe 1: la logique de traitement en php et incluse dans le meme fichier que l'affichage. defaut observe 2: la connexion a la base est repetitive a chaque fois qu'on veut faire une requete et les requetes sont egalement incluses dans le fichier d'affichage.

---

## 9. Bilan

- **Une notion maintenant claire** : le terme 'injection SQL'
- **Une notion encore floue** : faille XSS: quelles sont les autres methodes d'injections qu'on devrait prendre en compte quand on code une application?
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : a aide a concevoir les code de traitement PHP. estimation ~60%.
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. repetition: connextion a la base
  2. defaut: logique de traitement integre dans la partie affichage 
  3. les requetes SQL exposees dans l'affichage
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
