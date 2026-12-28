# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 28/12/2026 |
| **Durée réelle** | environ 3 h (hors pauses) |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | SEANCE 04 Fin de seance : auto-evaluation, bilan, liste de controle |
| **Système et version de PHP** | Windows 11 Home, PHP 8.3.38 (`pdo_sqlite` active) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☒ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☒ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

1. Actions en fonctions globales dans `actions.php`, appelees par leur nom en chaine : traitee en partie 3 (`Controllers/`, routes avec `[Classe::class, 'methode']`).
2. Requetes SQL au milieu de la logique dans les actions : traitee en parties 1 et 3 (`Models/Equipement.php`, `Models/Pret.php`).
3. Validation melangee au traitement et bloc de transaction repete : traitee en partie 3 pour la validation (`Pret::valider()`). Les transactions passent dans `Pret::enregistrer()` et `Pret::rendre()`, mais il en reste une par methode.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19:47 | 1 | `app/Core/Database.php` complete (`connexion()`, `self::$pdo`), `app/Models/Equipement.php` : trous de `trouver()` (`Models`, `static`, `fetch`), puis `tous()`, `disponibles()`, `estDisponible()` et `decompte()`. Essai rapide avec `require` des 2 fichiers (pas encore de chargeur) : `tous()` 4, `tous('cam')` 1, `trouver(999)` `false`, `estDisponible(2)` `false` | Constat : avec `FETCH_ASSOC` par defaut, `decompte()` donnait une liste de lignes `['etat' => ..., 'COUNT(*)' => ...]` et pas un tableau etat => nombre | `fetchAll(PDO::FETCH_KEY_PAIR)` : 1ere colonne en cle, 2eme en valeur, d'ou `use PDO;` dans le modele |
| 20:15 | 2 | `app/autoload.php` complete (`App\\`, `'/'`), `public/index.php` remplace par la version avec `Router` et `Request`, `config.php` deplace de `src/` vers `config/` (`init.php` adapte). `essai.php` a la racine : `php init.php` puis `php essai.php` affiche les 4 equipements sans aucun `require` du modele, puis script supprime | Constat : le site ne repond plus, `public/index.php` charge deja `app/helpers.php`, `Router`, `Request` et `config/routes.php` qui n'existent pas encore | Normal a ce stade, ces fichiers sont ecrits en partie 3. Le chargeur se teste seul avec `essai.php` |
| 20:40 | 3 | `Request` (`methode()`, `chemin()`, `get()`, `post()`), `Controller` (`vue()`, `rediriger()`, `erreur()` publique), `Router` (cree le controleur avec la requete, 404 et 405 via `new Controller`), `config/routes.php` avec `[Classe::class, 'methode']`, `Pret` (`trouver()`, `deEquipement()`, `valider()`, `enregistrer()`, `rendre()`), les 3 controleurs, gabarits deplaces dans `app/Views/` sans changement, `helpers.php` reduit a `e()`, `classe_etat()`, `url()`, `init.php` sur `Database::connexion()`. Routes testees une par une avec `curl`, puis `src/` et `templates/` supprimes | Constat : le modele ne peut pas renvoyer 404 ou 409, il ne connait pas le HTTP, alors que `retour()` doit distinguer pret inexistant et pret deja rendu | `Pret::trouver()` ajoute : le controleur teste le pret, choisit 404 ou 409, puis appelle `Pret::rendre()` |
| 21:35 | 4 | `tests/modeles.php` : `DB_FILE` vers `sys_get_temp_dir()` avant `config/config.php`, base creee avec `schema.sql`, fonction `verifier()`, 10 verifications (`tous` avec et sans recherche, `trouver` 3 et 999, `disponibles`, `valider` correct, e-mail invalide, equipement deja prete, `enregistrer` puis etat, `rendre` puis Disponible), base supprimee, `exit(1)` si echec. Echec force (4 remplace par 5) : `ÉCHEC` affiche et code de sortie 1 | Constat : `config.php` redefinissait `DB_FILE` (`Warning: Constant DB_FILE already defined`), puis `unlink()` refusait de supprimer la base encore ouverte | `DB_FILE` defini dans `config.php` seulement si `!defined('DB_FILE')`, et `Database::fermer()` avant `unlink()` |
| 21:59 | 5 | Experience A : regle des 14 jours ajoutee dans `Pret::valider()` (2 lignes), testee par POST : retour au 12/01 refuse avec "Un pret ne peut pas depasser 14 jours." (200), retour au 11/01 accepte (302), `tests/modeles.php` toujours OK. Experience B : les 3 `grep` lances dans `seance-04/`, aucune ligne affichee | Constat : la 3eme commande ne peut rien trouver, dans `"..."` bash transforme `\$` en `$`, et grep lit `$` comme fin de ligne (0 sur une ligne contenant `$_GET`) | Relancee avec des apostrophes `'\$_GET|\$_POST'` : 1 sur la ligne d'essai, rien dans `app/Models` et `app/Views`, seulement dans `app/Core/Request.php` |
| 22:13 | 6 | Defi B : `Pret::enRetard()` (jointure avec `equipements`, prets non rendus dont `date_retour_prevue` est avant aujourd'hui), route GET `/prets/retards`, `PretController::retards()`, vue `retards.php`. Tests : 200 avec le pret de Hery (prevu le 20/12), POST 405, puis retour du pret et page vide "Aucun pret en retard". Audit `grep` et `tests/modeles.php` toujours OK | Constat : une seule methode de modele, une ligne de route, une methode de controleur et une vue suffisent pour une nouvelle page | Le SQL reste dans `Pret`, le controleur ne fait que passer `Pret::enRetard()` a la vue |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` : la methode appartient a la classe, pas a un objet, on l'appelle directement avec `Equipement::trouver(3)` sans `new`. Propriete statique : elle est partagee par toute la classe pendant la requete, donc la connexion est creee au 1er appel puis reutilisee (`Database::connexion() === Database::connexion()` donne `true`), comme le `static $pdo` de `connecter()` en seance 3. `self::` vise la classe (proprietes et methodes statiques), `$this->` vise l'objet courant et n'existe pas dans une methode statique.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : quand le code utilise une classe qui n'est pas encore chargee (`Equipement::tous()`, `new Router(...)`). PHP lui passe le nom complet `App\Models\Equipement`, elle retire `App\` et transforme `\` en `/` pour trouver `app/Models/Equipement.php`. Si le fichier n'a pas le bon nom, `is_file()` est faux, rien n'est charge et PHP s'arrete sur `Class "App\Models\Equipement" not found` (teste en renommant le fichier en `equipements.php`). Sous Windows la casse ne compte pas (`equipement.php` marcherait), sous Linux si.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : le `Router` n'est pas un controleur, il appelle `erreur()` depuis l'exterieur pour les 404 et 405 (`$controleur->erreur(404, ...)`). En `protected`, seuls `Controller` et ses classes filles pourraient l'appeler. Validation dans le modele : les regles sont ecrites une seule fois et suivent les donnees, quel que soit l'appelant (formulaire, futur test, future API). Elles se testent sans navigateur (partie 4) et `PretController::enregistrer()` reste court : lire, valider, enregistrer, rediriger.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : les controleurs, le routeur et les vues. Ils lisent `$_SERVER`, `$_GET` et `$_POST` (via `Request`), envoient des en-tetes (`header()`, `http_response_code()`), affichent du HTML et finissent par `exit` dans `rediriger()` et `erreur()`, ce qui arreterait le script de test. Les codes HTTP et les pages se testent donc avec le serveur et `curl`, et l'affichage (Bootstrap, theme) seulement dans le navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : un seul fichier, `app/Models/Pret.php`, 2 lignes dans `valider()`. Aucun controleur ni vue touche, le message s'affiche deja grace a la liste `$erreurs`. En seance 2 c'etait aussi un seul fichier, `formulaire.php`, mais il fallait retrouver la validation au milieu du SQL et du HTML de la page, et rien ne permettait de la tester sans navigateur.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 10 ecrites, 10 `OK`, "Toutes les verifications sont reussies.", code de sortie 0. Avec un echec force : 1 `ÉCHEC`, code 1 | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucune ligne | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucune ligne, mais la commande ne trouve rien meme sur un vrai `$_GET`. Avec `'\$_GET|\$_POST'` : aucune ligne dans `app/Models` et `app/Views` (seulement `app/Core/Request.php`, hors audit) | Oui, verifie avec la commande corrigee |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | `GET /` et `/equipements` 200, `/equipements/999` 404, `POST /equipements` 405, `POST /prets/3/retour` 302 puis 409, pret valide 302 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : dans `Pret::valider()`, apres le test des dates : `$valeurs['date_retour'] > date('Y-m-d', strtotime($valeurs['date_sortie'] . ' +14 days'))` ajoute "Un pret ne peut pas depasser 14 jours.". Un seul fichier modifie : `app/Models/Pret.php`.
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php` seulement, ou la validation est entre le traitement du POST, la requete SQL et le HTML du formulaire.
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est le meme, mais la regle se trouve tout de suite (le modele `Pret`), la modification ne touche ni HTML ni HTTP, et elle est verifiable avec `php tests/modeles.php` sans ouvrir le navigateur.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : ~10 min. `repartir()` garde comme en seance 3 avec `$action(...array_map('intval', $trouve))`, mais `$action` est maintenant `[EquipementController::class, 'liste']` : `Non-static method App\Controllers\EquipementController::liste() cannot be called statically`.
- **Prompt envoyé** : « mon routeur recoit [EquipementController::class, 'liste'] et je fais $action(...$parametres) comme en seance 3, mais php dit que la methode ne peut pas etre appelee statiquement. Comment creer le controleur avec la requete puis appeler la methode ? »
- **Réponse retenue (résumé)** : un tableau `[classe, methode]` appele directement est un appel statique. Il faut decomposer la route (`[$methode, $motif, [$classe, $action]]`), creer l'objet avec `new $classe($requete)` puis appeler `$controleur->$action(...)`.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA passait par `call_user_func_array([new $classe($requete), $action], $parametres)` et declarait `Controller` en `abstract`. Pas retenu : `$controleur->$action(...)` est plus lisible, et `Controller` doit pouvoir etre cree par le routeur pour afficher les 404 et 405.
- **Vérification effectuée (documentation, test, relecture du code)** : doc php sur `new` avec un nom de classe dans une variable, puis `curl` sur les 6 routes, `/equipements/abc` (404) et POST `/equipements` (405).
- **Apprentissage (une phrase, avec vos mots)** : une methode d'instance a besoin d'un objet, donc le routeur doit d'abord faire `new` avec le nom de classe de la route avant d'appeler la methode.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error:  Uncaught Error: Class "App\Models\Equipement" not found in E:\itu\M1\projet\m1-pret-materiel\seance-04\essai.php:7` | Partie 2 : essai volontaire, `Equipement.php` renomme en `equipements.php`, le chargeur cherche `app/Models/Equipement.php` qui n'existe plus | Fichier renomme en `Equipement.php` | Un fichier par classe, avec exactement le nom de la classe et dans le dossier de son espace de noms |
| `PHP Fatal error:  Uncaught Error: Non-static method App\Controllers\EquipementController::liste() cannot be called statically in E:\itu\M1\projet\m1-pret-materiel\seance-04\app\Core\Router.php:28` | Partie 3 : `$action(...)` garde de la seance 3, le tableau `[Classe::class, 'methode']` est appele comme une methode statique | `$controleur = new $classe($requete);` puis `$controleur->$action(...)` | Une methode sans `static` s'appelle sur un objet : creer l'objet avant (voir echange IA n° 1) |
| `PHP Warning:  unlink(C:\Users\HP\AppData\Local\Temp/pret-test.sqlite): Resource temporarily unavailable in E:\itu\M1\projet\m1-pret-materiel\seance-04\tests\modeles.php on line 52` | Partie 4 : sous Windows un fichier ouvert ne peut pas etre supprime, et la connexion reste dans `Database::$pdo` (privee) | `Database::fermer()` remet `self::$pdo` a `null`, appelee juste avant `unlink(DB_FILE)` | Fermer la connexion avant de supprimer le fichier de la base |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, prets en retard
- **Démarche suivie** : en suivant les couches. Modele : `Pret::enRetard()` avec `JOIN equipements` pour avoir reference et designation, `date_retour_effective IS NULL` et `date_retour_prevue < :aujourdhui` (date du jour passee en parametre, comparaison possible car les dates sont au format `AAAA-MM-JJ`), tri par date prevue. Route `['GET', '#^/prets/retards$#', [PretController::class, 'retards']]`, controleur en une ligne, vue `app/Views/retards.php` sur le modele de `liste.php` avec un bouton vers la fiche pour enregistrer le retour.
- **Résultat** (captures dans `journal/seance-04/captures/`) : `/prets/retards` affiche PC-014, Ordinateur portable, Hery, retour prevu le 20/12/2026 (`retards.png`). Apres `POST /prets/3/retour`, la page affiche "Aucun pret en retard" (`retards-vide.png`). POST `/prets/retards` : 405.
- **Limites constatées** : pas de lien dans le menu, la page n'est accessible que par son adresse. Le nombre de jours de retard n'est pas affiche. Pas de verification dans `tests/modeles.php` pour `enRetard()`, et le resultat depend de la date du jour.

---

## 8. Auto-évaluation finale

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modele : lit et ecrit les donnees et applique les regles (`Equipement`, `Pret::valider()`), sans HTML ni HTTP. Vue : affiche des donnees deja pretes (`app/Views/liste.php`), sans acces a la base. Controleur : recoit la requete, appelle le modele et choisit une vue ou une redirection (`PretController::enregistrer()`).

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Les controleurs et les vues n'appellent jamais `Database` et ne contiennent pas de SQL. Les modeles ne lisent ni `$_GET` ni `$_POST`, n'affichent rien et ne redirigent pas. Verifie avec les `grep` de la partie 5.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> `spl_autoload_register()` enregistre une fonction que PHP appelle quand une classe est utilisee sans etre chargee, plus besoin de `require` pour chaque classe. `App\Models\Pret` : on retire `App\`, `\` devient `/`, on ajoute `.php`, donc `app/Models/Pret.php`.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> C'est rapide et refait a chaque modification en une commande (`php tests/modeles.php`), sans serveur ni formulaire a remplir. Les regles sont testees directement (e-mail invalide, equipement deja prete, 14 jours), sur une base temporaire, et le code de sortie dit tout de suite si quelque chose a casse.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> `static` : appartient a la classe et s'appelle sans objet, par exemple `Equipement::tous()` ou `Database::connexion()`. Instance : a besoin d'un objet et utilise ses proprietes avec `$this`, par exemple `EquipementController::liste()` qui lit `$this->requete->get('q')`, d'ou le `new $classe($requete)` dans le routeur.

**6. Deux limites de ce MVC fait maison**

> Tout est a maintenir a la main : routeur avec expressions regulieres, `Request`, chargeur, rendu des vues, sans fonctions courantes (protection CSRF, sessions et messages flash, page d'erreur 500). Les modeles sont tous statiques et appellent `Database` directement, donc difficiles a remplacer pour les tests (il a fallu `DB_FILE` conditionnel et `Database::fermer()` en partie 4).

---

## 9. Bilan

- **Une notion maintenant claire** : la separation modele, vue, controleur : chaque couche a sa place, et une regle de gestion (14 jours) se change dans un seul fichier.
- **Une notion encore floue** : quand preferer des methodes d'instance a des methodes statiques dans les modeles, et comment le defi D (interface de depot) changerait les tests.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `app/autoload.php`, ligne 3, `$prefixe = 'App\\';` : pourquoi il faut 2 barres obliques inversees meme entre apostrophes.
- **Part du travail assistée par l'IA** (estimation en %) : 15 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le chargeur automatique `app/autoload.php` (Composer et sa regle PSR-4).
  2. Le routeur avec ses expressions regulieres et la gestion des 404 et 405 (`app/Core/Router.php`).
  3. Le rendu des vues avec `extract()`, `ob_start()` et `e()` pour l'echappement (`Controller::vue()`).
- **Question à poser en début de séance 5** : avec Composer, est-ce que `app/autoload.php` disparait completement, et comment garder l'espace de noms `App\` ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
