# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU3097 |
| **Nom et prénom** | ANDRIANIAINA Diay Nathan |
| **Date** | 31/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | `https://github.com/nathan77777/m1-pret-materiel.git` | |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | 11h05 |
| **Système et version de Docker** | Windows / Docker 29.10.2 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.
> - docker --version
> Docker version 29.10.2, build 57d3ebd
> ---
> - docker run hello-world
> Hello from Docker!
> This message shows that your installation appears to be working correctly.
> 
> To generate this message, Docker took the following steps:
>  1. The Docker client contacted the Docker daemon.
>  2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
>     (amd64)
>  3. The Docker daemon created a new container from that image which runs the
>     executable that produces the output you are currently reading.
>  4. The Docker daemon streamed that output to the Docker client, which sent it
>     to your terminal.
> 
> To try something more ambitious, you can run an Ubuntu container with:
>  $ docker run -it ubuntu bash
> 
> Share images, automate workflows, and more with a free Docker ID:
>  https://hub.docker.com/
> 
> For more examples and ideas, visit:
>  https://docs.docker.com/get-started/

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10h04 | 1 | lancement des commades docker + interpretation | | |
| 10h32 | 2 | creation des fichier et completion de codes + ecriture d'explications dans le journal | | |
| 11h00 | 3 | creation de `docker-compose.yml` (service `web`, port 8080:80, variable `DB_FILE`, volume `donnees`) + adaptation de `config/config.php` avec `getenv()` + tests de `up --build`, `down` et `down -v` (aide de l'IA, voir section 5) | garder l'application utilisable sans Docker et les tests sur leur base temporaire | `getenv('DB_FILE') ?:` suivi du chemin local par defaut, en gardant `defined('DB_FILE')` devant |
| 11h23 | 4 | experience A | | |
| 11h29 | 5 | experience B : constructions repetees de l'image, modification d'une vue puis de `composer.json`, lecture de `docker history` et `docker images` (mesures faites par l'IA) | | |
| 11h46 | 6 |  défi B, ajout du healthcheck, vérification avec docker compose ps et test d'une panne | le service restait healthy alors que l'application était cassée, car PHP répond 200 même après une erreur fatale. | vérifier aussi le contenu de la page avec grep -q '</html>'. |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : l'option --rm simgnifie supprimerle contenenur s'il s'arrete, ce qui evite d'accumuler des conteneurs inutilises.
> L'option -v monte le dossier courant de la machine sur /app dans le conteneur et  le conteneur lit et modifie directement mes fichiers.
> La version de PHP peut differer sans problème car le code s'execute dans le conteneur avec le PHP de l'image. Tous ceux qui utilisent cette image ont donc la même version, quel que soit le PHP installé sur leur machine, à condition que le code soit compatible avec elle.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse :
> - **Copier `composer.json` et `composer.lock` avant le code** : Docker construit l'image couche par couche et réutilise une couche tant que ses entrées n'ont pas changé. Ces deux fichiers changent rarement, alors que le code change souvent. Ainsi, quand on modifie une vue, la couche `composer install` reste en cache et les dependances ne sont pas retelecharges.
> - **Deuxième construction sans modification** : rien n'est recalculé, les étapes sont marquées `CACHED` et la construction prend quelques secondes (environ 5 s observées).
> - **Pourquoi Apache sert `public/`** : seuls `index.php` et les fichiers publics (CSS) doivent être accessibles depuis le navigateur. Si Apache servait la racine du projet, on pourrait demander directement `composer.json`, `schema.sql` ou même télécharger la base `data/pret.sqlite`.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : La configuration vient de l'environnement plutot que le code car l'environnement peut varier d'une machine a une autre ce qui veut dire qu'on devrait modifier le code lors de chaque migration.
> la difference entre `docker compose down` et `docker compose down -v` c'est que `docker compose down -v` supprime les conteneurs et les volumes tandis que `docker compose down` et `docker compose down` supprime les conteneurs seulement. 

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :
> - **Emplacement du volume** : c'est stocke dans la partition Linux wsl dans `/var/www/html/data` par Docker Desktop.
> - **Données qui méritent un volume** : la base SQLite `data/pret.sqlite` (équipements et prêts), car elle est modifiée pendant l'utilisation et ne peut pas être reconstruite. Le code, `vendor/` et `schema.sql` n'en ont pas besoin : ils sont dans l'image et peuvent être recréés avec `docker compose build`.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : `COPY . .` change dès qu'un fichier du projet est modifié, et toutes les couches placées après une couche modifiée sont recalculées. `composer install` serait donc relancé à chaque modification de code, même pour une simple vue, et les dépendances seraient réinstallées pour rien. Dans mes mesures, cette étape prend 5,3 s sur une construction de 11 s, et elle serait plus longue avec davantage de dépendances.

### Explication fichiers Docker

```bash
cd seance-06
docker build -t pret-materiel .
docker run --rm -p 8080:80 pret-materiel
```

#### `seance-06/Dockerfile`

| Ligne | Instruction | Explication |
|---|---|---|
| 1 | `FROM php:8.3-apache` | Image de départ : PHP 8.3 avec le serveur Apache déjà installé. |
| 3 | `ENV APACHE_DOCUMENT_ROOT=/var/www/html/public` | Variable d'environnement qui indique le dossier à servir. |
| 4 | `RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' .../*.conf` | Remplace `/var/www/html` par le dossier `public/` dans la configuration des sites Apache. `-i` modifie les fichiers sur place, `!` sert de séparateur car les chemins contiennent des `/`. |
| 5 | `COPY docker/apache.conf .../conf-available/application.conf` | Copie ma configuration Apache dans l'image, sous le nom `application.conf`. |
| 6 | `RUN a2enconf application` | Active cette configuration (`a2enconf` = *Apache 2 enable configuration*). |
| 8 | `RUN apt-get update \` | Met à jour la liste des paquets Debian. |
| 9 | `&& apt-get install -y --no-install-recommends git unzip \` | Installe `git` et `unzip`, dont Composer a besoin pour récupérer les dépendances. `-y` répond oui automatiquement, `--no-install-recommends` évite les paquets facultatifs. |
| 10 | `&& rm -rf /var/lib/apt/lists/*` | Supprime la liste des paquets pour alléger l'image. |
| 11 | `COPY --from=composer:2 /usr/bin/composer /usr/bin/composer` | Récupère le programme Composer depuis l'image officielle `composer:2`. |
| 13 | `WORKDIR /var/www/html` | Dossier de travail pour les instructions suivantes et pour le conteneur. |
| 15 | `COPY composer.json composer.lock ./` | Copie seulement la liste des dépendances, pour profiter du cache. |
| 16 | `RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist` | Installe les versions exactes du `composer.lock`, sans les outils de développement, sans exécuter de scripts et sans générer l'autoloader (le code n'est pas encore là). `--prefer-dist` télécharge des archives. |
| 18 | `COPY . .` | Copie le reste du projet, sauf ce qui est listé dans `.dockerignore` (dont `vendor/` et la base SQLite). |
| 19 | `RUN composer dump-autoload --optimize \` | Génère l'autoloader, maintenant que les classes de `app/` sont présentes. |
| 20 | `&& mkdir -p data \` | Crée le dossier de la base s'il n'existe pas. |
| 21 | `&& chown -R www-data:www-data data` | Donne ce dossier à l'utilisateur d'Apache, pour qu'il puisse écrire dans la base. |
| 23 | `COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh` | Copie le script de démarrage dans un dossier du `PATH`. |
| 24 | `RUN chmod +x /usr/local/bin/entrypoint.sh` | Rend le script exécutable. |
| 26 | `EXPOSE 80` | Documente le port écouté par Apache. La publication se fait avec `-p 8080:80`. |
| 27 | `ENTRYPOINT ["entrypoint.sh"]` | Programme lancé à chaque démarrage du conteneur. |
| 28 | `CMD ["apache2-foreground"]` | Argument passé à l'entrypoint : lancer Apache au premier plan, pour que le conteneur reste actif. |

#### `docker/apache.conf`

| Ligne | Instruction | Explication |
|---|---|---|
| 1 | `<Directory /var/www/html/public>` | Début des règles qui s'appliquent au dossier `public/`. |
| 2 | `AllowOverride None` | Apache ignore les fichiers `.htaccess` ; toute la configuration est ici. |
| 3 | `Require all granted` | Tous les visiteurs ont le droit d'accéder à ce dossier. |
| 4 | `FallbackResource /index.php` | Si l'URL ne correspond à aucun fichier (ex. `/equipements`), la requête est donnée à `index.php`, où Flight choisit la route. |
| 5 | `</Directory>` | Fin du bloc. |

#### `docker/entrypoint.sh`

| Ligne | Instruction | Explication |
|---|---|---|
| 1 | `#!/bin/sh` | Le script est exécuté par le shell `sh`. |
| 2 | `set -e` | Arrête le script dès qu'une commande échoue. |
| 4 | `cd /var/www/html` | Se place dans le dossier de l'application. |
| 6 | `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` | Teste si le fichier de la base est absent. `${DB_FILE:-...}` prend la variable `DB_FILE` si elle est définie, sinon `data/pret.sqlite`. |
| 7 | `echo "Première exécution : création de la base"` | Affiche un message dans les logs. |
| 8 | `runuser -u www-data -- php init.php` | Crée la base avec l'utilisateur `www-data`, pour qu'Apache puisse ensuite la modifier. |
| 9 | `fi` | Fin du `if`. |
| 11 | `exec "$@"` | Remplace le script par la commande reçue (`apache2-foreground`). Apache devient le processus principal et reçoit les signaux d'arrêt de `docker stop`. |

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | | |
| Logs du premier démarrage : création de la base | | |
| Logs d'un second démarrage : pas de recréation | | |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | | |
| `docker compose down -v` puis `docker compose up` : état de la base | | |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | | |
| `php tests/modeles.php` sur la machine hôte | | |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
> résultat avec volume: le pret est enregistre quand on relance `docker compose up -d`
> résultat avec `down -v`: le volume est supprime, re-creation de la base de donnes et re-lancement du script init lors de l'execution de `docker compose up -d`. Message de l'entree : `Première exécution : création de la base`, puis `Base cree : 4 équipements`
> résultat sans volume : le prêt a disparu apres `docker compose down` puis `docker compose up -d`, et la base est recree avec le meme message. La base etait dans le conteneur, donc elle est supprimee avec lui.
- **Expérience B : durée de la 2e construction sans modification** : 4,1 s, toutes les étapes sont `CACHED`
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
> vue (`app/Views/accueil.php`), 5,4 s : `COPY . .` et les étapes suivantes (`composer dump-autoload`, `COPY docker/entrypoint.sh`, `chmod`). `composer install` reste en cache.
> `composer.json` (ajout d'une description), 11 s : `COPY composer.json composer.lock` et toutes les étapes suivantes, dont `composer install` (5,3 s). Les étapes précédentes (Apache, `apt-get`, copie de Composer) restent en cache.
- **Expérience B : taille de l'image et couche la plus lourde** :
> taille de `pret-materiel` : 775 Mo sur le disque (196 Mo compressée, colonne `CONTENT SIZE`)
> couche la plus lourde : 365 Mo, un `RUN apt-get ...` de l'image de base `php:8.3-apache` (installation des paquets système). Dans mon `Dockerfile`, la plus lourde est l'installation de `git` et `unzip` : 38 Mo.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : (10 min) réponse rédigée seul aux trois questions, avec des erreurs sur `--rm` et `-v` et une explication imprécise sur la version de PHP.
- **Prompt envoyé** : « tu pourrais verifier ma reponse sur la partie 1 ici et de me corriger s'il y a erreur ? »
- **Réponse retenue (résumé)** : `--rm` supprime automatiquement le conteneur à son arrêt ; `-v "$(pwd)":/app` monte le dossier courant de la machine sur `/app` dans le conteneur ; le code s'exécute avec le PHP de l'image et non avec celui de la machine. La formulation proposée par l'IA a été reprise presque telle quelle.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : les vrais roles de --rm et -v 

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1 
- **Essai seul avant le prompt (durée, résultat)** : explications sur les parties que je comprends
- **Prompt envoyé** : « Donnes une explication precise pour chaque lignes manquates des fichiers apache, entrypoint et Dockerfile »
- **Réponse retenue (résumé)** : trois tableaux (ligne, instruction, explication) rédigés par l'IA pour `Dockerfile`, `docker/apache.conf` et `docker/entrypoint.sh`, repris dans la section 2 « Explication fichiers Docker ».
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : construction de l'image et lancement du conteneur testés par l'IA : base créée au démarrage, `/` et `/equipements` répondent 200, `/composer.json` répond 404.
- **Apprentissage (une phrase, avec vos mots)** : sur entrypoint.sh: c'est la partie qui initialise la base, lance par dockerfile

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « donnes-moi l'instruction pour premettre de de creer un docker-compose qui orchestre les services suivants: service web construit par le dockerfile, configuration par environnement et stockage de volumes »
- **Réponse retenue (résumé)** : `docker-compose.yml` : service `web` construit avec `build: .`, port `8080:80`, variable `DB_FILE` dans `environment`, volume nommé `donnees` monté sur `/var/www/html/data`. L'IA a modifié `config/config.php` pour lire `DB_FILE` avec `getenv()`, avec le chemin local par défaut + explication en commentaire.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `/` et `/equipements` répondent 200 sur le port 8080 ; un prêt créé est conservé après `down` puis `up`, et supprimé après `down -v` ; la base est créée au premier démarrage seulement ; sans Docker, `/equipements` répond 200 et `php tests/modeles.php` donne 23 / 23.
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B. Controle de sante
- **Démarche suivie** (réalisée avec l'aide de l'IA) :
  1. Ajout d'un bloc `healthcheck` au service `web` dans `docker-compose.yml` : test de `http://localhost/` avec `curl` depuis le conteneur, toutes les 10 s (`interval`), 3 s maximum par test (`timeout`), 3 échecs avant l'état `unhealthy` (`retries`), 10 s de démarrage tolérées (`start_period`).
  2. Première version : seul le code HTTP était vérifié. En renommant `vendor/` dans le conteneur pour provoquer une panne, le service restait `healthy`, car PHP affiche l'erreur fatale (`display_errors=1`) et répond quand même 200.
  3. Correction : `curl -fsS http://localhost/ | grep -q '</html>'` vérifie aussi que la page est complète, puis nouveau test de la panne.
- **Résultat** (captures dans `journal/seance-06/captures/`) : `docker compose ps` affiche `health: starting` au démarrage, puis `healthy` quand l'application fonctionne, et `unhealthy` quand `vendor/` est absent. L'état redevient `healthy` après réparation.
- **Limites constatées** :
  - Docker signale l'état `unhealthy` mais ne redémarre pas le conteneur tout seul.
  - Seule la page `/` est testée : une panne sur une autre page (ex. l'enregistrement d'un prêt) n'est pas détectée.
  - La panne n'est pas signalée tout de suite : il faut 3 échecs de suite, soit environ 20 à 30 s.
  - Chaque test ajoute une ligne `GET /` dans les logs d'Apache.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> une image c'est une reference (une recette), mais un conteneur c'est l'instance utilisable issue de l'image

**2. Rôle d'un volume et exemple de donnée à y placer**

> le volume sert a stocker des donnes qui ne sont pas principalement reproduisable par l'execution de la creation des conteneurs. On y stocke principalement des donnes metiers ou donnees de transactions.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Parce que Dockerfile s'execute ligne par ligne.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour eviter de toucher aux codes , mais aussi pour la securite si on ajoute des mot de passes.

**5. À quoi sert un fichier `.dockerignore` ?**

> `.dockerignore` sert a ignorer les fichiers inclus lors de la construction et copie vers l'environnement docker.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> pour un projet etudiant, docker permet d'executer une application facilement en chargeant seulement les images utilisees. Cependant Docker peut compliquer ou allourdir l'app si on ne sait pas ou, quand et comment l'utiliser.

---

## 9. Bilan

- **Une notion maintenant claire** : Distinction entre Dockerfile et docker compose
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : (dans docker-compose.yml, ligne 12) test: ["CMD-SHELL", "curl -fsS http://localhost/ | grep -q '</html>'"]
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un simple fichier lu directement par PHP ; un serveur (MySQL, PostgreSQL) est un programme séparé, donc un deuxième service dans `docker-compose.yml`, joint par le réseau.
  2. SQLite n'a ni utilisateur ni mot de passe ; un serveur demande un hôte, un port, un utilisateur et un mot de passe, à fournir par variables d'environnement.
  3. SQLite n'accepte qu'une écriture à la fois sur toute la base ; un serveur est conçu pour gérer plusieurs écritures en même temps.
- **Question à poser en début de séance 7** : si la base est dans un autre conteneur, comment faire attendre l'application jusqu'à ce que la base soit prête ? Le `healthcheck` peut-il servir à cela ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☒ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
