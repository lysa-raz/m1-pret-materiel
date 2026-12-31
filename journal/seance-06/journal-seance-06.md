# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 30/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | |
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
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : `--rm` supprime le conteneur des qu'il se termine, l'image reste. `-v "${PWD}:/app"` monte le dossier courant de la machine dans `/app` du conteneur : le conteneur lit les fichiers du projet et ce qu'il ecrit (`vendor/`) reste sur la machine. `-w /app` fait de ce dossier le dossier de travail. Le conteneur utilise le php de son image avec ses propres extensions, isole de celui de la machine : ici 8.3.38 dans le conteneur et 8.2.12 (XAMPP) en premier dans le PATH de Windows, sans conflit. Il faut seulement que la version de l'image convienne a l'application.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse :

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse :

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse :

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse :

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
- **Expérience B : durée de la 2e construction sans modification** :
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
- **Expérience B : taille de l'image et couche la plus lourde** :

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

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `docker: request returned Internal Server Error for API route and version http://%2F%2F.%2Fpipe%2FdockerDesktopLinuxEngine/_ping, check if the server supports the requested API version.` | Partie 1 : Docker Desktop se met en pause apres quelques minutes sans activite (Resource Saver) et la pause echoue, le moteur ne repond plus. Dans `com.docker.backend.exe.log` : `pausing VM: Post "http://ipc/pause": context deadline exceeded` | PC et Docker Desktop redemarres, Resource Saver desactive dans Settings > Resources | Laisser Resource Saver desactive, lancer `docker run --rm hello-world` avant de commencer |
| `running WSL command wsl.exe C:\WINDOWS\System32\wsl.exe -l -v --all: context deadline exceeded` | Partie 1 : au redemarrage de Docker Desktop, WSL ne repond plus non plus, `wsl --shutdown` reste bloque | Redemarrage du PC, puis `wsl -l -v` repond | Verifier `wsl -l -v` avant de relancer Docker Desktop |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale

**1. Différence entre une image et un conteneur**

> 

**2. Rôle d'un volume et exemple de donnée à y placer**

> 

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> 

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> 

**5. À quoi sert un fichier `.dockerignore` ?**

> 

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1.
  2.
  3.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
