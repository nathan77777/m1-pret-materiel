# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU3097 |
| **Nom et prénom** | ANDRIANIAINA Diay Nathan |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 22/12/2026 16h43 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14h10 | 1 | Remplissage des trous dans liste.html + ajout de trois nouveaux equipements |  | |
| 14h39 | 2 | Copie de squelette HTML + Remplissage des trous sur les champs dans formulaire.html  | différence réelle entre id et name | explication avec l'IA |
| 15h30 | 3 | Identification des composants Boostraps correspondants + copie de code bootstrap et intérgation pour les pages html  | trouver les composants nécessaires | recherche avec l'aide de l'IA |
| 16h01 | 4 | Capture des images + réponse à la question sur le remplissage  || |
| 16h09 | 5 | Création fiche de details: Copie du squelette + ré-utilisation des composants boutton et badges  || |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport indique au navigateur comment adapter la largeur d'une page à l'écran d'un appareil. On sépare thead et tbody principalement pour bien distinguer les entêtes et les lignes de données dans un tableau dans le but d'avoir une structure html claire.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :  la différence c'est que id sert à identifier un élément html, mais un name sert à identifier la valeur d'un champs dans un formulaire. On utilise name dans PHP pour récupérer les valeurs des champs par POST ou GET.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie à la largeur 992px ici car on utilise lg dans le navbar, or la valeur de lg c'est >= 992px dans Boostrap.

---

## 3. Journal IA


### Échange n° 1

- **Partie 2 / niveau** :
- **Essai seul avant le prompt** (durée, résultat) : 5 min
- **Prompt envoyé** : corriges-moi si je me trompes: en html, la différence entre name et id c'est que id est unique pour chaque champs sémantique, mais on peut avoit plusieurs names. id est aussi plutot utilisé coté css on utilise name dans php, mais on peut utiliser id aussi si besoin.
- **Réponse retenue** (résumé) : id identifie un élément, name identifie une donnée dans le formulaire.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : id designe le composant html lui même (balise + contenu), mais name récupère la valeur.


### Échange n° 2

- **Partie 3 / niveau 1** :
- **Essai seul avant le prompt**: 20 min
- **Prompt envoyé** : Donnes-moi les mots clés des composants Bootstraps pour réaliser les consignes 1 à 7 dans la partie 3 ici. 
- **Réponse retenue** (résumé) : chercher une classe avec le mot clé "navbar-expand-md", "navbar-toggler", "navbar-collapse" pour la navigation, "badge" pour les pastille couleurs, etc.  
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : vérification des noms de classes dans le doc officiel Bootstrap.
- **Apprentissage** : dans bootstrap, il existe déjà des composants qui gère à la fois le style sur mobile et écran plus large en pc (cas du boutton de repli sur mobile pour le nav ici).


---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
