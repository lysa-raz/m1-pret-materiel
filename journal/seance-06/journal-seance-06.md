# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 30/12/2026 - 01/01/2027 |
| **Durée réelle** | environ 3 h 30 (hors pauses et pannes de Docker) |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | SEANCE 06 Fin de seance : auto-evaluation, bilan, liste de controle |
| **Système et version de Docker** | Windows 11 Home, version 10.0.26200, Docker 27.5.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

- `docker --version` : `Docker version 27.5.1, build 9f9e405`
- `docker run hello-world` :
  Hello from Docker!
  This message shows that your installation appears to be working correctly.

  To generate this message, Docker took the following steps:
   1. The Docker client contacted the Docker daemon.
   2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
      (amd64)
   3. The Docker daemon created a new container from that image which runs the
      executable that produces the output you are currently reading.
   4. The Docker daemon streamed that output to the Docker client, which sent it
      to your terminal.

  To try something more ambitious, you can run an Ubuntu container with:
   $ docker run -it ubuntu bash

  Share images, automate workflows, and more with a free Docker ID:
   https://hub.docker.com/

  For more examples and ideas, visit:
   https://docs.docker.com/get-started/

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:50 | 1 | `hello-world`, `php -v` (8.3.38), `php -m` (`pdo_sqlite` et `sqlite3` presents), `docker images` (`php:8.3-cli` 743MB, `composer:2` 317MB), `docker ps -a`. Dans `seance-06/` avec `${PWD}` : `composer:2 install` installe `flightphp/core` v3.19.6, `php tests/modeles.php` : 10 `OK`, code 0 | Docker Desktop bloque la veille et en debut de seance (section 6), telechargement des images tres lent la veille. Constat : les conteneurs lances avec `--rm` ne sont pas dans `docker ps -a`, un ancien `hello-world` lance sans `--rm` y est encore | WSL et Docker redemarres, Resource Saver desactive (echange IA n° 1), images telechargees une par une |
| 22:05 | 2 | `docker/apache.conf` et `docker/entrypoint.sh` crees sans modification, `Dockerfile` complete (`php`, `public`, `application`, `install`, `80`, `entrypoint.sh`), `.dockerignore` avec `.git`, `vendor`, `data/*.sqlite`, `Dockerfile` et `docker-compose*.yml`. `docker build -t pret-materiel .` : 38 s, image de 775MB. `docker run --rm -p 8080:80 pret-materiel` : "Première exécution : création de la base" puis "Base créée : 4 équipements" dans les logs, `/`, `/equipements/2`, `/prets/nouveau` 200, `/equipements/999` 404 | Constat : sous Apache, `/n-importe-quoi` et `/equipements/abc` affichent "Page introuvable." avec le code 200 (404 avec `php -S`). Constat : avec `core.autocrlf=true`, Git peut passer `entrypoint.sh` en CRLF | `http_response_code($code);` au debut de `erreur()` dans `app/helpers.php` (section 6). `*.sh text eol=lf` dans `.gitattributes` (echange IA n° 2) |
| 22:40 | 3 | `docker-compose.yml` : service `web` (`build: .`, `"8080:80"`, `DB_FILE: /var/www/html/data/pret.sqlite`), volume nomme `donnees` monte sur `/var/www/html/data`. `config/config.php` : `getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite'`, dans le `if (!defined('DB_FILE'))` garde pour `tests/modeles.php`. `docker compose up --build` : volume `seance-06_donnees` cree, base creee, pret "Test Docker" sur l'equipement 1 (303 vers `/equipements/1`). `docker compose down` puis `docker compose up` : pret toujours present. `php -S localhost:8000 -t public` et `php tests/modeles.php` OK sur la machine | Constat : sans Docker, l'application utilise `seance-06/data/pret.sqlite` de la machine, le pret "Test Docker" n'y est pas, les deux bases sont separees | `DB_FILE` non definie sur la machine, `getenv()` renvoie `false` et la valeur par defaut de la seance 5 est utilisee |
| 23:25 | 4 | Experience A. Avec le volume : pret "Essai A1" cree, `docker compose down`, `docker compose up -d` : "Essai A1" et "Test Docker" presents, pas de creation dans les logs. `docker compose down -v` : "Volume seance-06_donnees Removed", au `up -d` le volume est recree, "Première exécution : création de la base", plus aucun pret. Sans volume (lignes `volumes` en commentaire) : pret "Essai A3" cree, disparu apres `down` et `up -d`, base recreee. Volume retabli, `docker volume inspect seance-06_donnees` | Constat : avec les lignes en commentaire, le volume `seance-06_donnees` existe encore mais n'est plus monte (`docker inspect` : `"Mounts": []`), la base est dans le conteneur et part avec lui | Volume retabli, au `up -d` suivant la base du volume est reprise sans recreation |
| 00:05 | 5 | Experience B : 2 `docker build -t pret-materiel .` de suite sans modification (8 s puis 4 s, 13 couches `CACHED`). `<h1>` de `app/Views/accueil.php` modifie : couches 10 a 13 refaites, 8 s. `"description"` ajoute dans `composer.json` : couches 8 a 13 refaites, `composer install` retelecharge `flightphp/core`, 14 s. `docker history pret-materiel` et `docker images` : 775MB. `accueil.php` et `composer.json` remis comme avant apres les mesures | Constat : `COPY docker/entrypoint.sh` et `chmod` sont refaits a chaque changement de code alors que le script ne change pas, ils sont apres `COPY . .` | Laisse tel quel, ces 2 couches prennent moins d'une seconde |
| 00:18 | 6 | Defi B : bloc `healthcheck` dans le service `web` de `docker-compose.yml` (`curl -f http://localhost/`, toutes les 10 s, 3 s maximum, 3 essais). `docker compose up -d` puis `docker compose ps` : `(health: starting)` puis `(healthy)`. Panne simulee en renommant `public/index.php` dans le conteneur : `(unhealthy)` apres 3 echecs, `(healthy)` des que le fichier est remis. Capture de l'application sur le port 8080 | Constat : sans `index.php`, `/` renvoie 403 et non 404 (plus de fichier pour `FallbackResource`, Apache refuse de lister le dossier) | `curl -f` echoue sur tout code 400 ou plus, le 403 suffit pour passer en `unhealthy` |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : `--rm` supprime le conteneur des qu'il se termine, l'image reste. `-v "${PWD}:/app"` monte le dossier courant de la machine dans `/app` du conteneur : le conteneur lit les fichiers du projet et ce qu'il ecrit (`vendor/`) reste sur la machine. `-w /app` fait de ce dossier le dossier de travail. Le conteneur utilise le php de son image avec ses propres extensions, isole de celui de la machine : ici 8.3.38 dans le conteneur et 8.2.12 (XAMPP) en premier dans le PATH de Windows, sans conflit. Il faut seulement que la version de l'image convienne a l'application.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : `composer install` ne depend que de `composer.json` et `composer.lock`. Copies avant le code, la couche de `composer install` reste en cache tant qu'ils ne changent pas, meme quand le code change. A la 2eme construction sans modification, toutes les etapes sont `CACHED` : 2 s au lieu de 38 s. Apache sert `public/` car seuls `index.php`, `css/` et `js/` doivent etre accessibles depuis le navigateur. Avec la racine, on pourrait demander `config/`, `data/pret.sqlite`, `composer.json` ou `init.php`.
>
> `docker/apache.conf` : `<Directory /var/www/html/public>` applique les regles au dossier `public/` du conteneur. `AllowOverride None` ignore les fichiers `.htaccess`. `Require all granted` autorise l'acces a tout le monde. `FallbackResource /index.php` envoie a `index.php` toute adresse qui ne correspond a aucun fichier, c'est ce qui fait passer `/equipements/2` par Flight. `</Directory>` ferme le bloc.
>
> `docker/entrypoint.sh` : `#!/bin/sh` fait executer le script par `sh`. `set -e` arrete le script a la premiere commande en erreur. `cd /var/www/html` se place dans le projet. `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]` teste si la base n'existe pas, avec `data/pret.sqlite` si `DB_FILE` n'est pas definie. `echo` ecrit le message dans les logs du conteneur. `runuser -u www-data -- php init.php` cree la base avec l'utilisateur d'Apache, pour qu'Apache puisse ensuite ecrire dedans (`pret.sqlite` appartient bien a `www-data`). `fi` ferme le `if`. `exec "$@"` remplace le script par la commande recue en `CMD` (`apache2-foreground`), Apache devient le processus principal du conteneur.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : le meme code tourne sur la machine et dans le conteneur, seul l'environnement change : `DB_FILE` vaut `/var/www/html/data/pret.sqlite` dans `docker-compose.yml`, et sans la variable on garde `data/pret.sqlite`. On change la configuration sans toucher au code ni reconstruire l'image, et rien de propre a une machine (chemin, mot de passe) n'est ecrit dans les fichiers versionnes. `docker compose down` arrete et supprime le conteneur et le reseau `seance-06_default` mais garde le volume `seance-06_donnees` (toujours dans `docker volume ls`), donc le pret reste. `docker compose down -v` supprime aussi les volumes nommes : la base est perdue et recreee au demarrage suivant.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : `docker volume inspect seance-06_donnees` donne `"Mountpoint": "/var/lib/docker/volumes/seance-06_donnees/_data"`. Ce chemin est dans la machine Linux de Docker Desktop (WSL), pas sur `E:`. Sous Windows il est visible dans `\\wsl.localhost\docker-desktop\mnt\docker-desktop-disk\data\docker\volumes\seance-06_donnees\_data`, avec `pret.sqlite` dedans. Meritent un volume les donnees creees en utilisant l'application : la base `data/pret.sqlite` avec les equipements et les prets. Le code, `vendor/` et la configuration n'en ont pas besoin, ils sont dans l'image ou dans `docker-compose.yml`.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : chaque modification de code change la couche `COPY . .`, et toutes les couches qui suivent sont refaites. `composer install` serait donc relance a chaque changement d'une vue, avec le telechargement de `flightphp/core` depuis Internet : environ 14 s au lieu de 8 s ici, comme apres la modification de `composer.json`, et un echec de construction si le reseau coupe. En copiant d'abord `composer.json` et `composer.lock`, `composer install` n'est refait que quand les dependances changent.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | `/`, `/equipements`, `/equipements/2` 200, `/n-importe-quoi` 404 | Oui |
| Logs du premier démarrage : création de la base | "Première exécution : création de la base" puis "Base créée : 4 équipements" | Oui |
| Logs d'un second démarrage : pas de recréation | seulement les lignes d'Apache (`AH00163`, `AH00094`), pas de "Première exécution" | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | pret "Test Docker" toujours affiche sur `/equipements/1` | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | volume supprime puis recree vide, "Première exécution : création de la base", 4 equipements et aucun pret | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | `/` et `/equipements/1` 200, `/n-importe-quoi` 404, avec la base `data/pret.sqlite` de la machine | Oui |
| `php tests/modeles.php` sur la machine hôte | 10 `OK`, "Toutes les verifications sont reussies." | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : avec volume, les prets "Test Docker" et "Essai A1" sont toujours la apres `down` et `up -d`, pas de creation dans les logs. Avec `down -v`, le volume est supprime puis recree vide au `up -d`, l'entree affiche "Première exécution : création de la base" et "Base créée : 4 équipements", plus aucun pret. Sans volume, "Essai A3" disparait apres `down` et `up -d`, la base est recreee a chaque nouveau conteneur.

- **Expérience B : durée de la 2e construction sans modification** : 8 s pour la 1ere (deja tout en cache depuis `docker compose up --build`), 4 s pour la 2eme, les 13 couches `CACHED`. 38 s pour la toute premiere construction en partie 2.
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : apres le `<h1>` de `accueil.php` : couches 1 a 9 `CACHED`, refaites a partir de `COPY . .` (10 a 13 : `COPY . .`, `composer dump-autoload`, `COPY docker/entrypoint.sh`, `chmod`), 8 s. Apres `composer.json` : refaites a partir de `COPY composer.json composer.lock ./` (8 a 13), `composer install` 5.5 s avec "Downloading flightphp/core (v3.19.6)", 14 s.
- **Expérience B : taille de l'image et couche la plus lourde** : `pret-materiel` 775MB, dont 713MB pour `php:8.3-apache`. Couche la plus lourde : 365MB, le `apt-get install` de l'image `php` (bibliotheques pour compiler php). Plus lourde de mes couches : 38MB, `apt-get install git unzip`, puis Composer 3.86MB et `composer install` 492kB.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : ~5 min. Toutes les commandes `docker` renvoient `Internal Server Error`, Docker Desktop relance deux fois, la fenetre "Unexpected WSL error" s'affiche les deux fois.
- **Prompt envoyé** : « Docker desktop affiche "Unexpected WSL error : running WSL command wsl.exe -l -v --all: context deadline exceeded", ca a fait ca 2 fois, que faire ? » avec la capture de la fenetre
- **Réponse retenue (résumé)** : la lecture de `com.docker.backend.exe.log` montre que la mise en pause automatique (Resource Saver) echoue et fige le moteur. Il faut redemarrer WSL ou le PC, puis desactiver Resource Saver.
- **Réponse rejetée ou modifiée, avec la raison** : la premiere proposition, redemarrer seulement Docker Desktop, n'a pas suffi : la panne est revenue le lendemain. `wsl --shutdown` est reste bloque aussi, d'ou le redemarrage du PC.
- **Vérification effectuée (documentation, test, relecture du code)** : `wsl -l -v` et `docker version` repondent, `docker run --rm hello-world` OK, `"UseResourceSaver": false` dans `settings-store.json`.
- **Apprentissage (une phrase, avec vos mots)** : Docker Desktop fait tourner son moteur dans WSL, donc si WSL est bloque aucune commande `docker` ne marche, meme si la fenetre est ouverte.

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : ~3 min. Au commit de la mise en place, Git affiche "Git is configured to convert them to 'CRLF' the next time the file is checked out", `git config core.autocrlf` donne `true`.
- **Prompt envoyé** : « Git dit "Git is configured to convert them to 'CRLF' the next time the file is checked out", est-ce que c'est un probleme pour entrypoint.sh, et c'est quoi la solution long terme ? »
- **Réponse retenue (résumé)** : pas genant pour les fichiers php, css ou md, mais `entrypoint.sh` est execute par Linux : en CRLF la 1ere ligne devient `#!/bin/sh\r` et le conteneur ne demarre pas. Solution long terme : `*.sh text eol=lf` dans `.gitattributes`, versionne, donc valable pour tout clone quel que soit `core.autocrlf`.
- **Réponse rejetée ou modifiée, avec la raison** : enregistrer seulement le fichier en LF dans l'editeur, pas garde : Git peut le remettre en CRLF au prochain clone. Changer `core.autocrlf`, pas garde : reglage propre a la machine.
- **Vérification effectuée (documentation, test, relecture du code)** : `git check-attr text eol -- seance-06/docker/entrypoint.sh` donne `eol: lf`, `file docker/entrypoint.sh` sans "CRLF", et le conteneur demarre avec "Première exécution : création de la base".
- **Apprentissage (une phrase, avec vos mots)** : un script lance dans un conteneur Linux doit rester en LF, et c'est `.gitattributes` qui le garantit pour tout le monde.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `docker: request returned Internal Server Error for API route and version http://%2F%2F.%2Fpipe%2FdockerDesktopLinuxEngine/_ping, check if the server supports the requested API version.` | Partie 1 : Docker Desktop se met en pause apres quelques minutes sans activite (Resource Saver) et la pause echoue, le moteur ne repond plus. Dans `com.docker.backend.exe.log` : `pausing VM: Post "http://ipc/pause": context deadline exceeded` | PC et Docker Desktop redemarres, Resource Saver desactive dans Settings > Resources | Laisser Resource Saver desactive, lancer `docker run --rm hello-world` avant de commencer |
| `running WSL command wsl.exe C:\WINDOWS\System32\wsl.exe -l -v --all: context deadline exceeded` | Partie 1 : au redemarrage de Docker Desktop, WSL ne repond plus non plus, `wsl --shutdown` reste bloque | Redemarrage du PC, puis `wsl -l -v` repond | Verifier `wsl -l -v` avant de relancer Docker Desktop |
| `GET /n-importe-quoi` : page "Erreur 404" avec "Page introuvable." mais code `200` (`curl -s -o /dev/null -w '%{http_code}'`), meme chose pour `/equipements/abc` | Partie 2 : sous Apache, la page de `notFound` est affichee avant que Flight envoie son code (`Flight::response()->status()` n'est envoye qu'a `Flight::stop()`), php a deja envoye l'en-tete 200. Avec `php -S` le code etait bien 404 | `http_response_code($code);` au debut de `erreur()` dans `app/helpers.php` : 404 sur `/n-importe-quoi` et `/equipements/abc`, `/equipements/999` toujours 404 | Verifier les codes avec `curl` sur chaque serveur utilise, pas seulement l'affichage de la page |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, controle de sante
- **Démarche suivie** : `curl` est deja dans l'image `php:8.3-apache` (`/usr/bin/curl`), donc rien a ajouter dans le `Dockerfile`. Dans `docker-compose.yml`, `test: ["CMD", "curl", "-f", "http://localhost/"]` : la commande est lancee dans le conteneur, `localhost` est donc l'Apache du conteneur sur le port 80, et `-f` rend `curl` en erreur si le code est 400 ou plus. `interval: 10s`, `timeout: 3s`, `retries: 3` : le conteneur est `unhealthy` apres 3 echecs de suite. Panne simulee avec `docker compose exec web mv public/index.php public/index.bak`, sans toucher aux fichiers du projet.
- **Résultat** (captures dans `journal/seance-06/captures/`) : `docker compose ps` : `Up 23 seconds (healthy)`, puis `Up About a minute (unhealthy)` environ 30 s apres le renommage (`curl: (22) The requested URL returned error: 403`, `FailingStreak` a 3 dans `docker inspect`), et de nouveau `(healthy)` au controle suivant apres `mv public/index.bak public/index.php`. Capture `accueil-docker-8080.png` : page d'accueil servie par le conteneur.
- **Limites constatées** : Docker Compose affiche seulement l'etat, il ne redemarre pas un conteneur `unhealthy`. Le test ne verifie que la page `/` : il ne voit pas si la base est absente ou en lecture seule. Le journal du controle (`docker inspect`) garde toute la page HTML renvoyee par `curl`.

---

## 8. Auto-évaluation finale

**1. Différence entre une image et un conteneur**

> Image : modele en lecture seule fait de couches (`pret-materiel`, 775MB), construit avec `docker build`. Conteneur : une instance lancee depuis l'image avec `docker run` ou `docker compose up`, avec sa propre couche en ecriture. Plusieurs conteneurs peuvent partir de la meme image, et `docker compose down` supprime le conteneur mais pas l'image.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Garder des donnees quand le conteneur est supprime. Le volume nomme `donnees` est monte sur `/var/www/html/data` pour `pret.sqlite` : les prets restent apres `docker compose down` et partent avec `docker compose down -v` (experience A).

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Chaque instruction cree une couche en cache, et des qu'une couche change toutes les suivantes sont refaites. Les instructions stables (`apt-get`, `composer install`) sont avant `COPY . .` : changer une vue refait 4 couches (8 s), changer `composer.json` refait aussi `composer install` (14 s).

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Le meme code et la meme image servent partout, seule la valeur change : `DB_FILE` dans `docker-compose.yml`, valeur par defaut sans Docker. Pas de chemin ni de mot de passe d'une machine dans les fichiers versionnes, et pas besoin de reconstruire l'image pour changer la configuration.

**5. À quoi sert un fichier `.dockerignore` ?**

> Il exclut des fichiers du contexte envoye a `docker build`, donc de `COPY . .` : `.git`, `vendor` (refait par `composer install` dans l'image), les bases `data/*.sqlite` (sinon la base de la machine partirait dans l'image), `Dockerfile` et `docker-compose*.yml`. Image plus legere et construction plus rapide.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : l'application tourne pareil sur toutes les machines, avec la meme version de php et ses extensions, sans installer php ni Composer (le php 8.2 de XAMPP sur la machine ne gene pas). Limite : Docker Desktop est lourd (WSL, images de plus de 700MB) et peut bloquer, 2 pannes pendant cette seance, et le premier telechargement des images demande un bon reseau.

---

## 9. Bilan

- **Une notion maintenant claire** : les volumes : le conteneur peut etre supprime, la base reste dans `seance-06_donnees` tant qu'on ne fait pas `down -v`.
- **Une notion encore floue** : la construction en deux etapes (multi-stage, defi A) et comment ne garder que `vendor/` dans l'image finale sans Composer ni Git.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-06/Dockerfile`, ligne 4, `RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf` : les options `-ri` et les `!` a la place des `/`.
- **Part du travail assistée par l'IA** (estimation en %) : 25 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un simple fichier lu directement par php avec PDO, un serveur (PostgreSQL) est un programme a part auquel on se connecte avec une adresse, un port, un utilisateur et un mot de passe.
  2. Un serveur gere mieux plusieurs utilisateurs qui ecrivent en meme temps, SQLite bloque tout le fichier pendant une ecriture.
  3. Avec Docker, le serveur serait un 2eme service dans `docker-compose.yml` avec son propre volume, alors que la base SQLite est dans le volume de l'application.
- **Question à poser en début de séance 7** : comment le service `web` trouve-t-il le serveur de base de donnees dans Docker Compose (le nom du service sert-il d'adresse ?), et comment passer son mot de passe sans l'ecrire dans les fichiers versionnes ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☒ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
