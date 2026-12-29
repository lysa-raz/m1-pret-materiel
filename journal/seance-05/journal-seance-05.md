# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 29/12/2026 |
| **Durée réelle** | environ 2 h 45 (hors pauses) |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | SEANCE 05 Fin de seance : auto-evaluation, bilan, liste de controle |
| **Système et version de Composer et PHP** | Windows 11 Home, Composer 2.10.3, PHP 8.3.38 (`openssl`, `zip` et `pdo_sqlite` actives) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☒ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Le chargeur automatique `app/autoload.php` (Composer et sa regle PSR-4).
2. Le routeur avec ses expressions regulieres et la gestion des 404 et 405 (`app/Core/Router.php`).
3. Le rendu des vues avec `extract()`, `ob_start()` et `e()` pour l'echappement (`Controller::vue()`).

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:57 | 1 | `composer.json` : `"psr-4": {"App\\": "app/"}`, puis `composer dump-autoload` (`App\\` ajoute dans `vendor/composer/autoload_psr4.php` a cote de `flight\\`). `app/autoload.php` supprime, `vendor/autoload.php` inclus dans `public/index.php`, `init.php` et `tests/modeles.php`. `php init.php` OK, `php tests/modeles.php` : 10 `OK`, code 0. Site : `/` 200, `/equipements/999` 404 | Constat : `init.php` est a la racine de `seance-05/`, le chemin `/../vendor/autoload.php` du TP sortirait du projet | `require __DIR__ . '/vendor/autoload.php';` dans `init.php`, `/../` garde dans `public/` et `tests/` |
| 15:05 | 2 | `Flight::start()` dans `public/index.php`, 3 routes Flight dans `config/routes.php` (`@id:[0-9]+`), `afficher()` (2 `Flight::render()`, contenu stocke dans `contenu`) et `erreur()` dans `app/helpers.php`. `AccueilController` et `EquipementController` sans heritage, recherche lue avec `Flight::request()->query->q`. `Router.php`, `Request.php` et `Controller.php` supprimes (`PretController` migre en partie 3, ses routes ne sont pas encore declarees). `/` et `/equipements/2` 200, `/equipements/abc` 404, tests OK | Constat : avec `detail(int $id)`, `/equipements/2` donnait une page 500 sans message, Flight passe `'2'` en chaine et `Dispatcher.php` est en `strict_types=1` | Message lu avec `flight.debug` le temps de l'essai (echange IA n° 1), puis `detail(string $id)` et `(int) $id` dans la methode |
| 15:34 | 3 | `PretController` sans heritage : `query->equipement` dans `formulaire()`, `Flight::request()->data` dans `enregistrer()` (champs avec `trim()`), `retour(string $id)` avec `(int) $id`, `erreur()` pour 404 et 409, `Flight::redirect()` apres enregistrement et retour. 7 routes dans `config/routes.php` (les 6 de la seance 4 et `/prets/retards` du defi B), `Flight::map('notFound', ...)` qui appelle `erreur(404, ...)`. Chaque route testee avec `curl` apres `php init.php`, navigation active verifiee sur `/equipements` et `/prets/nouveau`, aucun `$_GET`, `$_POST`, `$_SERVER` dans `app/Controllers` | Constat : redirection en 303 avec Flight, 302 en seance 4. 405 garde, mais avec la page texte de Flight ("Method Not Allowed. Allowed Methods are: GET, HEAD, OPTIONS") | Codes conformes, les pages 404, 409 passent par `erreur()` dans la mise en page. `exit` garde apres `Flight::stop()` dans `erreur()` (echange IA n° 2) |
| 18:55 | 4 | Tableau de comparaison rempli a partir des fichiers supprimes (`git show` sur `seance-04/`) : `Router.php` 32 lignes, `Request.php` 22, `Controller.php` 30, `autoload.php` 11, environ 95 lignes en moins, contre une quinzaine ajoutees (`afficher()`, `erreur()`, section `autoload`). Conclusion ecrite | Constat : des lignes reviennent dans les controleurs, `trim()` et `(int)` sur chaque champ et chaque parametre d'URL, que `Request` et le routeur faisaient avant | Gain compte en net dans le tableau, la conversion reste a la charge de l'application |
| 19:35 | 5 | Lecture de `Route::matchUrl()` (`@id:[0-9]+` en `(?P<id>[0-9]+)`), de `Router::route()` et de `Engine::_start()`, `_methodNotFound()`, `_redirect()`. `curl -i` : `GET /prets/3/retour` 405 avec `Allow: POST, OPTIONS`, redirection 303. Memes requetes sur le serveur de la seance 4 (port 8001) pour comparer : `/EQUIPEMENTS/2`, `/equipements/2/`, `HEAD`, `OPTIONS` | Constat : la regex est construite avec le drapeau `i` et un `/?` final, `/EQUIPEMENTS/2` repond 200 avec Flight et 404 en seance 4. `HEAD` et `OPTIONS` sont acceptes sans etre declares | Comportements notes dans la section 4 et la question de la partie 5, routes laissees sans changement |
| 19:55 | 6 | Defi A : `app/Controllers/ApiController.php` avec `liste()` (`Flight::json(Equipement::tous())`) et `detail(string $id)` (404 et `{"erreur": ...}` si inconnu), 2 routes `GET /api/equipements` et `GET /api/equipements/@id:[0-9]+`. Tests `curl -i` : 200 et 404 en `application/json`, POST 405, captures prises, `tests/modeles.php` OK | Constat : `Flight::json()` ne s'arrete pas tout seul (il ecrit seulement dans la reponse, `Engine.php` lignes 991 a 994), et les accents sortent en `\u00e9` | `return;` apres le `Flight::json(..., 404)`. `\u00e9` laisse tel quel, c'est du JSON valide |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : la version exacte de chaque paquet installe (`flightphp/core` en `v3.19.6`, avec son commit `4af51d8...` et l'adresse de l'archive), plus un `content-hash` de `composer.json`. `composer.json` dit seulement `^3.19`. On le versionne pour que tout le monde (et une autre machine) reinstalle exactement les memes versions. `composer install` lit `composer.lock` et installe ces versions sans rien changer. `composer update` relit `composer.json`, cherche les versions les plus recentes autorisees par `^3.19`, puis reecrit `composer.lock`.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : Flight. Mon code donne seulement `[EquipementController::class, 'detail']`, c'est `Dispatcher::execute()` qui fait `new $class($this->engine)` (`vendor/flightphp/core/flight/core/Dispatcher.php`, ligne 341), puis appelle la methode avec les parametres de l'URL. Avec `int $id` : page 500, et avec `flight.debug` le message `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in E:\itu\M1\projet\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344`. Le parametre capture dans l'URL est la chaine `'2'`, et `Dispatcher.php` commence par `declare(strict_types=1);`, donc php ne convertit pas `'2'` en entier et leve une `TypeError`. En seance 4 mon routeur faisait `array_map('intval', ...)` avant l'appel.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` avec `$_SERVER`, `parse_url()` et `rtrim()` | `Flight::request()->method` et `->url`, chemin pour le menu avec `parse_url()` dans `afficher()` | 8 |
| Correspondance des routes | Tableau d'expressions regulieres `#^/equipements/(\d+)$#` et boucle `preg_match()` dans `Router::repartir()` | `Flight::route('GET /equipements/@id:[0-9]+', ...)`, la boucle est dans `flight/net/Router.php` | 20 |
| Paramètres d'URL | Groupes captures, `array_shift()` et `array_map('intval', ...)` | `@id:[0-9]+`, valeur passee en chaine, `(int) $id` dans chaque methode | 1 (2 retirees, `(int)` ajoute dans 2 methodes) |
| Lecture de GET et POST | `Request::get()` et `Request::post()` avec `trim()` | `Flight::request()->query->q` et `->data->email`, `trim()` dans le controleur | 2 (8 retirees, `trim()` ajoute dans `enregistrer()`) |
| Rendu des vues | `Controller::vue()` : `extract()`, `ob_start()`, `require`, `ob_get_clean()` puis `layout.php` | `afficher()` avec 2 `Flight::render()`, contenu stocke dans `contenu` | 6 |
| Réponses 404 et 405 | `$chemin_connu` dans `Router`, `new Controller()` puis `erreur(404)` ou `erreur(405)` | 405 automatique (page texte de Flight), 404 avec `Flight::map('notFound', ...)` | 5 |
| Redirection | `Controller::rediriger()` : `header('Location: ...')` et `exit`, code 302 | `Flight::redirect()`, code 303 par defaut | 4 |
| Chargement des classes | `app/autoload.php` avec `spl_autoload_register()` | `vendor/autoload.php` genere par Composer, regle `psr-4` dans `composer.json` | 11 (5 lignes ajoutees dans `composer.json`, non PHP) |

> Réponse : Flight prend en charge toute la partie HTTP : lecture de la requete, correspondance des routes avec contraintes, appel du controleur, rendu des gabarits, redirection, 404 et 405, et Composer charge les classes. 57 lignes dans le tableau, environ 80 en net avec les `namespace`, `class` et constructeurs des 4 fichiers supprimes, et `app/Core/` ne contient plus que `Database.php`. Restent a ma charge : les modeles et le SQL (`Equipement`, `Pret`, `Database`), la validation (`Pret::valider()`), les gabarits et l'echappement avec `e()`, les regles de gestion (pret deja rendu en 409, 14 jours), la conversion des parametres en entiers et la mise en page des erreurs avec `erreur()`.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : le 405 est le meme (en seance 4 avec `$chemin_connu` dans `Router`), mais Flight ajoute l'en-tete `Allow: POST, OPTIONS` et une page texte sans mise en page. Differences : la correspondance ignore la casse (`/EQUIPEMENTS/2` 200, 404 en seance 4), une route GET accepte aussi `HEAD` (200, 405 en seance 4) et `OPTIONS` repond 204 au lieu de 405, et la redirection est en 303 au lieu de 302. Le code source montre ce qui n'est pas dans les exemples de la documentation : le drapeau `i` et le `/?` ajoutes a la regex, le parametre laisse en chaine (`urldecode()`, d'ou l'erreur `int $id` de la partie 2), la valeur par defaut `$code = 303`, et le fait que `Flight::stop()` ne fait pas `exit` (partie 3).

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil dans `layout.php` | Oui |
| `GET /equipements/2` | 200, fiche du PC-014 avec ses prets (apres le passage en `string $id`, 500 avant) | Oui |
| `GET /equipements/abc` | 404, page par defaut de Flight "404 Not Found" hors mise en page, puis "Page introuvable." dans la mise en page avec `Flight::map('notFound', ...)` en partie 3 | Oui |
| `GET /equipements/999` | 404, "Equipement introuvable." dans la mise en page via `erreur()` | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire reaffiche avec les valeurs saisies et 3 messages (e-mail invalide, date de retour avant la sortie, equipement non disponible) | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303, `Location: /equipements/3`, en seance 4 c'etait 302 (`header('Location: ...')`) | Oui, code different de la seance 4 |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, `Allow: POST, OPTIONS`, texte "Method Not Allowed. Allowed Methods are: POST, OPTIONS" hors mise en page | Oui pour le code, meme code qu'en seance 4 |
| `php tests/modeles.php` | 10 `OK`, "Toutes les verifications sont reussies.", modeles non modifies | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, `matchUrl()`, lignes 151 a 162 : `preg_replace_callback('#@([\w]+)(:([^/\(\)]*))?#', ...)` remplace `@id:[0-9]+` par `(?P<id>[0-9]+)` (ligne 156, `[^/\?]+` sans motif, ligne 159). Ligne 164 ajoute `/?`, ligne 167 teste `'#^' . $regex . '(?:\?[\s\S]*)?$#i'`, et ligne 172 range la valeur avec `urldecode()`, donc en chaine.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. `flight/net/Router.php`, `route()`, lignes 283 a 290 : aucune route GET ne correspond, la boucle garde dans `executedRoute` une route dont l'URL correspond mais pas la methode. `flight/Engine.php`, `_start()`, lignes 701 et 702 : `methodNotFound()` si `executedRoute` a la bonne URL et une autre methode, sinon `notFound()`. `_methodNotFound()`, lignes 912 a 921 : en-tete `Allow` puis `halt(405, ...)`.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 See Other, `flight/Engine.php` ligne 928 : `public function _redirect(string $url, int $code = 303): void`. En seance 4 c'etait 302, le code mis par php avec `header('Location: ...')`. 303 demande au navigateur de suivre en GET, ce qui convient apres un POST.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : ~5 min. `/equipements/2` renvoie seulement `<h1>500 Internal Server Error</h1>`, et la console de `php -S` affiche juste `[500]: GET /equipements/2`, aucun message php.
- **Prompt envoyé** : « avec Flight, /equipements/2 renvoie seulement "500 Internal Server Error" sans message, et la console du serveur affiche juste [500]. Comment voir l'erreur php qui est derriere ? »
- **Réponse retenue (résumé)** : Flight attrape les exceptions dans `Engine::_error()` et n'affiche le message et la pile d'appels que si `flight.debug` vaut `true` (`Flight::set('flight.debug', true);`). Sinon `flight.log_errors` ecrit le message dans le journal d'erreurs de php.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait de laisser `flight.debug` a `true` dans `public/index.php`. Pas garde : la page affiche les chemins des fichiers et la pile d'appels, donc active seulement le temps de l'essai puis retire.
- **Vérification effectuée (documentation, test, relecture du code)** : lecture de `_error()` dans `vendor/flightphp/core/flight/Engine.php` (ligne 718, test de `flight.debug`), puis rechargement de `/equipements/2` : `Argument #1 ($id) must be of type int, string given` affiche.
- **Apprentissage (une phrase, avec vos mots)** : par defaut Flight cache le detail des erreurs, il faut activer `flight.debug` pour chercher une erreur et le couper ensuite.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : ~10 min. `exit` retire de `erreur()` pour voir si `Flight::stop()` suffit : `POST /prets/999/retour` donne 500 au lieu de 404, avec `flight.log_errors` : `Trying to access array offset on false` dans `PretController.php` ligne 55.
- **Prompt envoyé** : « dans une fonction erreur() j'appelle Flight::stop() apres avoir affiche la page d'erreur, mais la methode du controleur continue apres l'appel et plante plus bas car $pret vaut false. Flight::stop() n'arrete pas le script ? »
- **Réponse retenue (résumé)** : `Flight::stop()` envoie seulement la reponse (`$response->send()`), il ne fait pas `exit`, donc la suite de `retour()` s'execute. Il faut `exit` apres, ou `Flight::halt()` qui fait `exit()` par defaut.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait `Flight::halt($code, $message)`. Pas garde : `halt()` envoie le message en texte brut, sans `layout.php` comme le demande le cahier des charges. Garde `Flight::stop();` puis `exit;` avec le type de retour `never`, comme `erreur()` en seance 4.
- **Vérification effectuée (documentation, test, relecture du code)** : lecture de `_stop()` et `_halt()` dans `vendor/flightphp/core/flight/Engine.php` (lignes 758 et 877, seul `_halt()` contient `exit()`), puis `POST /prets/999/retour` : 404 "Pret introuvable." dans la mise en page.
- **Apprentissage (une phrase, avec vos mots)** : envoyer la reponse ne termine pas le script, apres `Flight::stop()` il faut encore `exit` pour que la methode du controleur ne continue pas.

### Échange n° 3

- **Partie / niveau** : partie 5, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : ~8 min. `matchUrl()` trouve dans `Route.php`, mais le motif `#@([\w]+)(:([^/\(\)]*))?#` du `preg_replace_callback()` reste difficile a lire, en particulier les 3 groupes et `$matches[3]`.
- **Prompt envoyé** : « dans Route.php de Flight, que fait preg_replace_callback('#@([\w]+)(:([^/\(\)]*))?#', ...) sur le motif /equipements/@id:[0-9]+ ? Que contiennent $matches[1] et $matches[3] ? »
- **Réponse retenue (résumé)** : groupe 1 : le nom apres `@` (`id`), groupe 2 : `:` suivi du motif (optionnel), groupe 3 : le motif seul (`[0-9]+`), sans `/` ni parentheses. Le callback renvoie un groupe nomme `(?P<id>[0-9]+)`, ou `(?P<id>[^/\?]+)` sans motif.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA ajoutait que Flight convertit le parametre en entier quand le motif est numerique. Faux : ligne 172 la valeur passe seulement par `urldecode()`, et la partie 2 a montre `string given` pour `int $id`.
- **Vérification effectuée (documentation, test, relecture du code)** : relecture des lignes 151 a 172 de `Route.php`, puis `curl` sur `/equipements/02` (200, le motif accepte le zero) et `/EQUIPEMENTS/2` (200 a cause du drapeau `i`).
- **Apprentissage (une phrase, avec vos mots)** : Flight transforme chaque `@nom:motif` en groupe nomme d'une seule regex, et les valeurs capturees restent des chaines.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `In Factory.php line 656: The openssl extension is required for SSL/TLS protection but is not available. If you can not enable the openssl extension, you can disable this error, at your own risk, by setting the 'disable-tls' option to true.` | Mise en place : `composer require flightphp/core`, la ligne `;extension=openssl` est commentee dans `C:\php\php.ini`, Composer ne peut pas telecharger depuis packagist en HTTPS | `extension=openssl` et `extension=zip` decommentees dans `php.ini`, verifie avec `php -m` | Verifier `php -m` avant d'installer Composer, ne pas utiliser `disable-tls` |
| `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in E:\itu\M1\projet\m1-pret-materiel\seance-05\vendor\flightphp\core\flight\core\Dispatcher.php on line 344` | Partie 2 : `detail(int $id)` garde de la seance 4, Flight passe le parametre d'URL en chaine et `Dispatcher.php` est en `strict_types=1` (message visible seulement avec `flight.debug`) | `detail(string $id)` puis `$id = (int) $id;` | Parametres d'URL declares en `string` et convertis dans la methode du controleur |
| `Trying to access array offset on false` (journal d'erreurs avec `flight.log_errors`, `E:\itu\M1\projet\m1-pret-materiel\seance-05\app\Controllers\PretController.php(55)`) | Partie 3 : essai de `erreur()` sans `exit`, `Flight::stop()` envoie la page 404 mais `retour()` continue et lit `$pret['date_retour_effective']` alors que `$pret` vaut `false` | `exit;` remis apres `Flight::stop();` dans `erreur()` | Une fonction qui arrete le traitement finit par `exit` et se declare `never` (voir echange IA n° 2) |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, API JSON
- **Démarche suivie** : un controleur a part, `ApiController`, pour ne pas melanger HTML et JSON dans `EquipementController`. Memes appels au modele que les pages (`Equipement::tous()`, `Equipement::trouver()`), meme contrainte `@id:[0-9]+` et conversion `(int) $id` dans la methode. `Flight::json($donnees, $code)` encode, met `Content-Type: application/json` et le code. Lecture de `_json()` dans `Engine.php` : la reponse n'est pas arretee, d'ou le `return;` apres la reponse 404.
- **Résultat** (captures dans `journal/seance-05/captures/`) : `/api/equipements` renvoie les 4 equipements en JSON, 200 (`api-equipements.png`). `/api/equipements/3` : `{"id":3,"reference":"RP-003","designation":"Raspberry Pi 4","etat":"Disponible"}`. `/api/equipements/999` : 404 et `{"erreur":"Equipement introuvable."}` (`api-equipement-999.png`). POST `/api/equipements` : 405.
- **Limites constatées** : `/api/equipements/abc` renvoie la page 404 HTML de `notFound` et pas du JSON. Pas de recherche `?q=` dans l'API, pas d'API pour les prets. Accents encodes en `\u00e9` (`JSON_UNESCAPED_UNICODE` non utilise).

---

## 8. Auto-évaluation finale

**1. Apport de Composer à un projet PHP**

> Il installe les bibliotheques avec leurs versions (`composer require flightphp/core`), les note dans `composer.json` et `composer.lock`, et genere `vendor/autoload.php` qui charge aussi mes classes avec la regle PSR-4 (`App\` vers `app/`). Plus de chargeur maison ni de `require` a la main.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> `vendor/` se reconstruit avec `composer install`, c'est du code tiers lourd qui n'a pas a etre dans le depot. `composer.lock` garde les versions exactes (`v3.19.6`), donc `composer install` remet les memes sur une autre machine (verifie sur un clone du depot).

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> `Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail'])` enregistre la methode HTTP, le motif et le callback. A la requete, `Route::matchUrl()` transforme le motif en regex, puis le `Dispatcher` fait `new EquipementController(...)` et appelle `detail()` avec les parametres captures, en chaines.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> La redirection est en 303 au lieu de 302. Aussi : `/EQUIPEMENTS/2` repond 200 (regex avec le drapeau `i`, 404 en seance 4), et `HEAD` est accepte sur les routes GET.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modeles avec le SQL et la validation (`Equipement`, `Pret::valider()`), et les gabarits avec l'echappement `e()`. Aussi la conversion des parametres d'URL en entiers.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Pour : routeur, requete, reponse, redirection, 404 et 405 deja faits et testes, environ 80 lignes en moins dans ce projet. Contre : des comportements caches (`Flight::stop()` sans `exit`, parametres en chaine, casse ignoree) qu'il faut decouvrir en lisant le code source, et une dependance de plus a maintenir.

---

## 9. Bilan

- **Une notion maintenant claire** : Composer et PSR-4 : `composer.json` decrit, `composer.lock` fige les versions, `vendor/autoload.php` charge tout, y compris `App\`.
- **Une notion encore floue** : le conteneur d'injection du defi D (`Flight::registerContainerHandler`) et la difference entre `Flight::map()` et `Flight::register()`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `vendor/flightphp/core/flight/net/Route.php`, ligne 149, `str_replace([')', '/*'], [')?', '(/?|/.*?)'], $pattern_utf_chars_encoded);` : a quoi servent les `)?` pour les parties optionnelles d'une route.
- **Part du travail assistée par l'IA** (estimation en %) : 15 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. `docker --version` : `Docker version 27.5.1, build 9f9e405`
  2. `docker run hello-world` :
  Unable to find image 'hello-world:latest' locally
  latest: Pulling from library/hello-world
  4f55086f7dd0: Download complete
  Digest: sha256:8c1bdbe92e92a6c632bd8ece95b3547a40c7607df1e44fd91f649a030a4abdd1
  Status: Downloaded newer image for hello-world:latest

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
     
  3. Systeme : Windows 11 Home, version 10.0.26200
- **Question à poser en début de séance 6** : faut-il lancer `composer install` dans le conteneur ou sur la machine, et comment garder `data/pret.sqlite` entre deux lancements du conteneur ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
