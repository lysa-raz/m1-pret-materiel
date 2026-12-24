# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 24/12/2026 |
| **Durée réelle** | environ 3 h 30 (hors pauses) |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | SEANCE 03 Fin de seance : auto-evaluation, bilan, liste de controle |
| **Système et version de PHP** | Windows 11 Home, PHP 8.3.38 (`pdo_sqlite` active) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☒ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☒ | ☐ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. SQL au milieu du HTML dans `liste.php`, `detail.php` et `formulaire.php` : toujours present, `seance-03/` est pour l'instant une simple copie de `seance-02/`.
2. Tableau `$pastilles` duplique dans `liste.php` et `detail.php` : toujours present.
3. Bloc de transaction (`beginTransaction` / `try` / `rollBack`) repete dans `formulaire.php` et `retour.php` : toujours present.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11:15 | 1 | `public/index.php` d'observation, serveur lance avec `-t public`, visites de `/`, `/equipements`, `/equipements/3?q=cam`, `/n-importe-quoi` et POST `/equipements` (`curl -X POST`) : la methode change seulement avec le POST, l'URI, le chemin et la requete changent selon l'adresse, c'est toujours `index.php` qui repond. `chemin_courant()` complete (`parse_url` + `rtrim`), `src/config.php` (`RACINE`, `DB_FILE`, `NOM_APPLICATION`), `connecter()` deplacee dans `src/db.php` | Constat : `/n-importe-quoi` repond aussi, le serveur ne renvoie plus de 404 tout seul | La 404 sera geree par le routeur (partie 2). `static $pdo` dans `connecter()` : 2 appels donnent le meme objet (`spl_object_id` identique) |
| 12:20 | 2 | Motifs `(\d+)` dans `src/routes.php`, trous de `repartir()` completes (`preg_match`, `intval`, 405, 404), `public/index.php` qui inclut `src/`, charge les routes et appelle `repartir()`, actions provisoires qui affichent leur nom et l'id, `erreur()` provisoire. Tests : `/`, `/equipements`, `/equipements/3` (3), `/equipements/abc` (404), `/prets/nouveau`, POST `/equipements` (405) | Constat : avec `erreur()` sans `exit`, le POST `/equipements` affichait les 2 messages et finissait en 404 | `exit` a la fin de `erreur()`, type de retour `never` (voir echange IA n° 1) |
| 12:45 | 3 | `src/helpers.php` (`e()`, `classe_etat()` a la place du tableau `$pastilles`, `url()`, `vue()`, `rediriger()`, `erreur()` avec `templates/erreur.php`), `layout.php` (ancien header + footer, `$contenu`, lien actif selon `chemin_courant()`), un gabarit par page sans acces a la base, vraies actions, retour en POST `/prets/{id}/retour`, `init.php` sur `src/`, anciennes pages et `inc/` supprimes. Chaque route testee : liste, recherche, fiche, `/equipements/999` (404), formulaire avec erreurs et saisie conservee, pret enregistre puis redirection vers `/equipements/3`, retour | Constat : `css/` et `js/` a la racine de `seance-03/` ne sont plus servis, le serveur ne voit que `public/` | Dossiers deplaces dans `public/`, liens `url('/css/style.css')` et `url('/js/theme.js')` : 200 |
| 13:35 | 4 | 9 requetes du tableau testees avec `curl -i`, codes notes en section 3. `action_retour()` : pret inexistant (404) separe du pret deja rendu (409) | Constat : `POST /prets/3/retour` sur un pret deja rendu repondait 404 alors que le pret existe | Requete sans `date_retour_effective IS NULL`, puis test de la date dans le code : 409 "Ce pret est deja rendu." |
| 13:55 | 5 | `data/pret.sqlite` deplace dans `public/` et `DB_FILE` adapte : l'application marche toujours et `/pret.sqlite` se telecharge (200). Base remise dans `data/`, `DB_FILE` retabli, puis `/src/db.php`, `/templates/layout.php` et `/data/pret.sqlite` testes : 404 | Constat : ces 404 sont la page "Not Found" du serveur php, pas la page d'erreur de l'application | Les adresses avec extension (`.php`, `.sqlite`) absentes de `public/` recoivent directement la 404 du serveur, sans passer par `index.php` |
| 14:15 | 6 | Defi C : dans `public/index.php`, une ligne (date, methode, chemin, code) ajoutee a `data/acces.log` pour chaque requete, `data/*.log` ajoute au `.gitignore`. Tests : 200, 302, 404, 405 et 409 bien journalises | Constat : avec la ligne ecrite apres `repartir()`, seules les reponses 200 apparaissaient, car `erreur()` et `rediriger()` finissent par `exit` | Ecriture placee dans `register_shutdown_function()`, executee meme apres un `exit` |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : sans `rtrim`, `/equipements` et `/equipements/` donnent deux chemins differents : une route `#^/equipements$#` ne reconnaitrait pas le 2e. Avec `rtrim`, les deux donnent `/equipements`, donc la meme page. `/` est garde tel quel, sinon il deviendrait une chaine vide. `public/` en racine : le serveur ne sert que ce qui est dans `public/`. `src/`, `templates/`, `data/` (la base) et `init.php` ne sont plus accessibles depuis le navigateur.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` decompose le tableau en arguments separes : `$action(...[3])` revient a `action_detail(3)`, et un tableau vide donne un appel sans argument. 404 : l'adresse n'existe pas. 405 : l'adresse existe mais pas avec cette methode (GET `/prets/3/retour`), donc c'est la methode qu'il faut changer, pas l'adresse. Conversion dans le routeur : faite une seule fois pour toutes les routes, chaque action recoit directement un `int` (`int $id`) sans rien reverifier.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul, `public/index.php` (le reste de `public/` est du CSS et du JS). `/liste.php` repond maintenant 404 par le routeur. Ecrit une seule fois : le `require` de `inc/db.php`, `$titre` / `$page` + `require` du header et du footer (maintenant `vue()` et `layout.php`), le tableau `$pastilles` (`classe_etat()`), `http_response_code()` + message d'erreur (`erreur()`) et `header('Location: ...')` + `exit` (`rediriger()`).

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : tout ce qui est dans `public/` peut etre recupere par n'importe qui. Configuration, mots de passe et base de donnees vont hors de `public/`, lus seulement par le php. Dans `public/` : uniquement `index.php` et les fichiers faits pour le navigateur (CSS, JS, images).

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, liste des equipements : `rtrim` retire la barre finale | Oui |
| `GET /equipements/3?q=x` | 200, fiche du Raspberry Pi 4, `?q=x` ignore (seul le chemin compte) | Oui |
| `GET /equipements/999` | 404, page "Erreur 404" dans la mise en page avec "Equipement introuvable." | Oui |
| `GET /equipements/abc` | 404 "Page introuvable." : `(\d+)` ne correspond pas, aucune route | Oui |
| `POST /equipements` | 405 : chemin connu, mais seulement en GET | Oui |
| `GET /prets/3/retour` | 405 : chemin connu, mais seulement en POST | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 1er essai : 302 vers `/equipements/2` (pret de Hery en cours, donc rendu). 2eme essai : 404 "Pret introuvable ou deja rendu.", corrige en 409 "Ce pret est deja rendu." | Oui apres correction : le pret existe, c'est son etat qui bloque, donc 409 plutot que 404 |
| `GET /index.php` | 404 "Page introuvable." : le serveur execute bien `public/index.php`, mais le chemin `/index.php` n'est dans aucune route | Oui, aucune adresse en `.php` dans l'application |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` : 200, le navigateur telecharge `pret.sqlite` (20 Ko). Le fichier commence par `SQLite format 3` et s'ouvre avec PDO : les 3 prets avec noms et e-mails (Rakoto, Rasoa, Hery).
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois (page "Not Found" du serveur php). `/pret.sqlite` repasse aussi a 404.
- **Explication du risque** : un fichier de `public/` est envoye tel quel a qui connait l'adresse, sans passer par l'application ni ses controles. Toute la base part d'un coup : donnees personnelles des emprunteurs, et plus tard des mots de passe s'il y en a.
- **Règle d'architecture retenue** : `public/` ne contient que le point d'entree et les fichiers publics (CSS, JS). Configuration, mots de passe, base de donnees et code source restent en dehors, lus seulement par le php.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : ~5 min. `erreur()` provisoire avec `http_response_code()` + `echo` : `curl -X POST localhost:8000/equipements` affichait "Méthode non autorisée pour cette adresse.Page introuvable." avec un code 404.
- **Prompt envoyé** : « au niveau du router, apres erreur(405, ...) dans repartir(), le message 404 s'affiche aussi et le code final est 404. Pourquoi, et comment arreter proprement ? »
- **Réponse retenue (résumé)** : `erreur()` rend la main, donc `repartir()` continue a la ligne suivante : le 2e `http_response_code(404)` remplace le 405 car rien n'est encore envoye. Mettre `exit` a la fin de `erreur()` et la declarer `never` (PHP 8.1).
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait aussi un `return` apres `erreur(405, ...)` dans le routeur. Pas retenu : chaque appel a `erreur()` (fiche inexistante en partie 3...) devrait penser au `return`, avec `exit` c'est regle une seule fois.
- **Vérification effectuée (documentation, test, relecture du code)** : doc PHP du type `never` et de `exit`, puis POST `/equipements` et GET `/prets/3/retour` : 405 et un seul message.
- **Apprentissage (une phrase, avec vos mots)** : une fonction d'erreur doit arreter le script, sinon la suite du code continue et peut ecraser le code HTTP, et `never` l'indique dans la signature.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : ~10 min. `vue()` avec `extract()` puis `require` du gabarit et de `layout.php` : le tableau de la liste s'affichait tout en haut, avant le `<!DOCTYPE html>`, et le `<main>` restait vide.
- **Prompt envoyé** : « dans ma fonction vue() en php le gabarit s'affiche avant le doctype au lieu d'aller dans le main du layout, comment je recupere ce que le require affiche dans une variable $contenu ? »
- **Réponse retenue (résumé)** : `ob_start()` avant le `require` du gabarit : ce qu'il affiche est garde en memoire au lieu d'etre envoye. `$contenu = ob_get_clean()` recupere ce texte et vide le tampon, puis `layout.php` fait `<?= $contenu ?>` dans le `<main>`.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA utilisait `ob_get_contents()` puis `ob_end_clean()`. Remplace par `ob_get_clean()` qui fait les deux en un appel, comme demande par le TP.
- **Vérification effectuée (documentation, test, relecture du code)** : doc php `ob_get_clean` et `extract`, code source de `/equipements` (Ctrl+U) : `<!DOCTYPE html>` en premier et le tableau dans le `<main>`.
- **Apprentissage (une phrase, avec vos mots)** : `require` affiche directement le HTML, `ob_start()` permet de le mettre de cote pour l'inserer ensuite au bon endroit du layout.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 26 file is not a database in Command line code:1` | Partie 5 : `pret.sqlite` telecharge avec `curl -i ... -o`, les en-tetes HTTP ont ete ecrits au debut du fichier | Telechargement refait sans `-i`, le fichier commence bien par `SQLite format 3` | `-i` seulement pour lire le code de reponse, pas pour enregistrer un fichier |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, journal d'acces
- **Démarche suivie** : ecriture dans `public/index.php`, car toutes les requetes y passent. 1er essai : ligne ecrite apres `repartir()`, mais les 302, 404, 405 et 409 manquaient (`exit` dans `erreur()` et `rediriger()`). La fonction est donc enregistree avec `register_shutdown_function()` avant `repartir()` : elle s'execute a la fin du script, meme apres un `exit`, et `http_response_code()` donne alors le code final. `FILE_APPEND` pour ajouter a la fin du fichier, `LOCK_EX` pour que 2 requetes n'ecrivent pas en meme temps. Fichier dans `data/`, hors de `public/` (partie 5), et ignore par git comme la base.
- **Résultat** (captures dans `journal/seance-03/captures/`) : une ligne par requete, par exemple `2026-12-24 15:17:14 POST /prets/nouveau 302`, `2026-12-24 15:17:40 POST /prets/4/retour 409`, `2026-12-24 15:18:52 POST /equipements 405` (`acces-log.png`).
- **Limites constatées** : les fichiers servis directement par le serveur (`/css/style.css`) et ses 404 (`/src/db.php`) ne passent pas par `index.php`, donc ne sont pas journalises. Pas d'adresse IP ni de parametres (`?q=`). Le fichier grossit sans limite.

---

## 8. Auto-évaluation finale

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un seul fichier php, `public/index.php`, recoit toutes les requetes et choisit l'action a executer grace a la table des routes. Il resout la repetition de la seance 2 : chaque page refaisait le `require` de `inc/db.php`, du header, du footer et ses propres controles (404, 405, redirection).

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Tout fichier du dossier racine du serveur peut etre demande par le navigateur et lui est envoye tel quel. Avec seulement `public/` expose, `src/`, `templates/` et `data/` (la base) restent inaccessibles : en partie 5, `pret.sqlite` se telechargeait quand il etait dans `public/`.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> L'adresse demandee apres le nom de domaine, parametres compris : `/equipements/3?q=cam`. `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` garde seulement le chemin (`/equipements/3`), puis `rtrim($chemin, '/')` retire la barre finale, sauf pour `/`.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : aucune route pour ce chemin (`/equipements/abc`). 405 : le chemin existe, mais pas pour cette methode (GET `/prets/3/retour`).

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` garde en memoire ce que le gabarit affiche au lieu de l'envoyer. `ob_get_clean()` recupere ce texte dans `$contenu` et vide le tampon, puis `layout.php` l'affiche dans le `<main>`.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les actions et les helpers sont des fonctions globales, et le nom de l'action n'est qu'une chaine dans `routes.php` (une faute de frappe ne se voit qu'a l'execution). Le SQL est ecrit directement dans les actions : `action_enregistrer()` melange validation, SQL et transaction.

---

## 9. Bilan

- **Une notion maintenant claire** : le point d'entree unique : toute adresse arrive dans `index.php`, et la table des routes choisit l'action selon la methode et le chemin.
- **Une notion encore floue** : `register_shutdown_function()` : a quel moment exact elle s'execute par rapport a l'envoi de la page, et ce qu'elle voit si le script plante.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `src/helpers.php`, ligne 25, `extract($donnees);` : ce qui se passe si une cle du tableau a le meme nom qu'une variable deja presente (`$gabarit`, `$titre`).
- **Part du travail assistée par l'IA** (estimation en %) : 15 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Actions ecrites comme fonctions globales dans un seul `actions.php`, appelees par leur nom en chaine.
  2. Requetes SQL au milieu de la logique dans `action_detail()`, `action_enregistrer()` et `action_retour()`.
  3. Validation du formulaire melangee au traitement dans `action_enregistrer()`, et bloc de transaction toujours repete dans `action_enregistrer()` et `action_retour()`.
- **Question à poser en début de séance 4** : comment regrouper le SQL et les actions par objet (equipement, pret) sans tout reecrire ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
