# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 22/12/2026 |
| **Durée réelle** | environ 3 h (hors pauses) |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | SEANCE 02 Captures et liste de controle |
| **Système et version de PHP** | Windows 11 Home, PHP 8.2.12 (XAMPP, `pdo_sqlite` active) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11:05 | 1 | Trous de `schema.sql`, `inc/db.php` et `init.php` completes, `php init.php` lance 2 fois (4 equipements), `data/pret.sqlite` absent de `git status` | Au 2e lancement, la base est recreee : les prets ajoutes seraient perdus | `init.php` = remise a zero, a ne relancer que volontairement. `DROP` de `prets` avant `equipements` (cle etrangere) |
| 11:35 | 2 | `liste.php` : tableau statique remplace par `query(...)->fetchAll()` + `foreach`, valeurs passees par `e()`, pastille selon l'etat (tableau `$pastilles` etat => classe), ligne "Aucun équipement" si liste vide, lien `detail.php?id=` | Constat : l'etat lu en base doit correspondre exactement aux cles du tableau (`Prêté` avec accents) | Cles reprises telles quelles du `CHECK` de `schema.sql`. Cas vide teste sur une base videe |
| 22:00 | 3 | `formulaire.php` : meme page en GET (affichage) et POST (traitement), liste des equipements disponibles lue en base, preselection avec `?equipement=`, validation serveur, alerte avec toutes les erreurs, saisie conservee, `INSERT` + `UPDATE` en transaction, requetes preparees, `e()` partout, redirection vers `liste.php` | Constat : les `required` du navigateur bloquent l'envoi avant que le PHP ne valide quoi que ce soit | Validation serveur testee en retirant `required` dans les outils de dev : elle reste indispensable car le navigateur se contourne |
| 23:20 | 4 | `detail.php?id=` : equipement et historique lus par requetes preparees (plus recent en premier, "rendu le" si retour effectif), 404 + message si id invalide ou inexistant, "Emprunter" seulement si disponible vers `formulaire.php?equipement=`. Redirection du formulaire vers `detail.php?id=` | Constat : la ligne salle / annee d'achat de la seance 1 n'existe pas en base | Ligne retiree, seules les colonnes de `equipements` sont affichees. `FILTER_VALIDATE_INT` pour rejeter `?id=abc` |
| 23:38 | 5 | ~35 lignes identiques comptees par page (en-tete + navigation + pied), `inc/header.php` (jusqu'a `<main>`) et `inc/footer.php` (de `</main>` a la fin) crees, chaque page definit `$titre` et `$page` puis fait `require` des deux fichiers. Rendu HTML compare avant / apres : identique | Constat : `header.php` utilise `e()`, donc `index.php` doit aussi charger `inc/db.php`. Les titres de la seance 1 avaient des suffixes differents | `require __DIR__ . '/inc/db.php'` ajoute dans `index.php`. Suffixe unique "Prêt de matériel" dans `header.php` |
| 23:56 | 6 | Recherche GET `?q=` ajoutee a `liste.php`, d'abord par concatenation (injection `' OR '1'='1` reussie), puis requete preparee. XSS : `e()` retire dans `detail.php`, pret enregistre avec `<script>`, `e()` remis | Constat : avec la requete preparee, `LIKE '%?%'` ne marche pas, le `?` doit remplacer toute la valeur | `%` ajoutes cote PHP : `execute(['%' . $q . '%'])` (voir echange IA n° 2) |
| 00:17 | 7 | Defi A : bouton "Enregistrer le retour" (formulaire POST, `pret_id` cache) sur les prets en cours dans `detail.php`, `retour.php` : POST seulement (405 sinon), pret en cours verifie, date de retour + etat "Disponible" en transaction, redirection vers la page de l'equipement | Constat : un simple lien `retour.php?id=` aurait suffi a modifier la base, mais une requete GET ne doit rien modifier | Petit formulaire POST par pret, et 405 pour toute autre methode (voir echange IA n° 3) |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : la 1re fois, `init.php` cree le dossier `data/` et le fichier `pret.sqlite`, puis les tables et les donnees. La 2e fois, le resultat est le meme ("4 equipements", et toujours 3 prets) : grace aux `DROP TABLE IF EXISTS` au debut de `schema.sql`, les tables sont supprimees puis recreees, donc la base repart de zero et les donnees ne sont pas doublees. Sans les `DROP`, le 2e lancement planterait ("table already exists"). `PDO::ERRMODE_EXCEPTION` fait lancer une exception a PDO des qu'une requete SQL echoue : le script s'arrete avec le message d'erreur au lieu de continuer en silence avec un resultat faux. Le fichier `.sqlite` n'est pas versionne car c'est une donnee generee, pas du code : on le recree avec `php init.php` a partir de `schema.sql`, il change a chaque ajout de pret (conflits git) et il pourrait contenir des donnees personnelles (noms, e-mails).

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : aucune difference de resultat, `<?= ... ?>` est le raccourci de `<?php echo ... ?>`. `(int)` force l'id en entier : on est sur qu'il ne contient que des chiffres, pas besoin de `e()` dans l'URL.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : F5 recharge `liste.php` en GET, rien n'est renvoye. Sans redirection, le navigateur proposerait de renvoyer le formulaire : 2e POST, donc risque de pret en double (ici refuse car l'equipement est deja "Prêté").

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : environ 35 lignes par page, sur 4 pages (~140 lignes). Si le fichier manque, `include` affiche un avertissement et la page continue, `require` arrete tout. Fragile : `header.php` utilise `$titre` et `$page` sans savoir d'ou elles viennent. Si une page oublie de les definir ou se trompe de nom, rien ne le signale avant l'execution (avertissement "Undefined variable" ou lien actif faux).

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non. La requete preparee protege la base (injection SQL) mais enregistre `<script>` tel quel : l'experience B le montre. L'echappement protege l'affichage (XSS). Pas interchangeables : requete preparee a l'entree dans la base, `e()` a la sortie dans le HTML, il faut les deux.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Bloque par `required`. Sans `required` : alerte avec 3 erreurs (nom, e-mail, dates), aucun pret enregistre | Oui |
| E-mail invalide | `koto@` : alerte "L'adresse e-mail n'est pas valide.", les autres champs gardent leur valeur | Oui |
| Retour antérieur à la sortie | Sortie 28/12, retour 23/12 : alerte "La date de retour prevue ne peut pas etre avant la date de sortie." | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Raspberry Pi 4 : redirection vers `liste.php`, pastille passee a "Prêté", nouveau pret dans la table `prets`, l'equipement n'est plus dans la liste deroulante | Oui |
| Actualisation (F5) après enregistrement | La liste se recharge, aucun pret en double | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | `value` change en `2` (ordinateur portable, deja prete) : alerte "L'equipement choisi n'est pas disponible.", rien enregistre | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `port` : seule la ligne PC-014 (Ordinateur portable) s'affiche.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Les 4 equipements s'affichent alors qu'aucun ne contient ce texte. Le `'` saisi ferme la chaine SQL : la suite (`OR ...`) n'est plus du texte cherche mais du SQL execute. Avec un `'` seul, la requete est cassee et la page plante (voir section 6).
- **Correction appliquée** (copiez la ligne de code) : `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$stmt->execute(['%' . $q . '%']);`
- **Résultat après correction** : `port` donne toujours PC-014. `' OR '1'='1` affiche "Aucun équipement" : le texte est cherche tel quel dans les designations, ce n'est plus du SQL. `'` seul ne plante plus.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>` dans `detail.php` (au lieu de `<?= e($pret['emprunteur']) ?>`)
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur, sur le Raspberry Pi 4
- **Comportement observé dans la page** : en ouvrant `detail.php?id=3`, une fenetre "XSS" s'affiche, et le nom n'apparait pas dans l'historique.
- **Explication** : le nom est envoye tel quel dans le HTML, donc le navigateur lit `<script>` comme une vraie balise et execute le code. N'importe quel visiteur de la page l'execute : un vrai script pourrait voler des cookies ou modifier la page.
- **Correction appliquée et résultat** : `e()` remis. Le HTML contient `&lt;script&gt;...`, le navigateur affiche le texte `<script>alert('XSS')</script>` dans l'historique sans l'executer.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : ~10 min. `INSERT` puis `UPDATE` l'un apres l'autre : ca marchait, mais si l'`UPDATE` echoue, le pret reste enregistre et l'equipement reste "Disponible".
- **Prompt envoyé** : « un INSERT dans prets puis un UPDATE de l'etat de l'equipement. Comment faire les deux en une seule transaction, et que faire si la 2eme requete echoue ? »
- **Réponse retenue** (résumé) : `beginTransaction()`, les deux `execute()`, puis `commit()`, le tout dans un `try`. Dans le `catch` : `rollBack()`.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA faisait `echo $e->getMessage()` dans le `catch` et la page continuait. Remplace par `throw $ex` apres le `rollBack()` pour ne pas continuer comme si tout allait bien, et `$e` renomme en `$ex` pour ne pas confondre avec la fonction `e()`.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : doc PHP `PDO::beginTransaction`. Test avec une faute volontaire dans l'`UPDATE` (`etatt`) : erreur "no such column" et toujours 3 prets dans la table, l'`INSERT` a bien ete annule.
- **Apprentissage** (une phrase, avec vos mots) : une transaction fait "tout ou rien" : entre `beginTransaction()` et `commit()`, l'`INSERT` dans `prets` et l'`UPDATE` de `equipements` sont en attente : rien n'est vraiment ecrit dans la base avant le `commit()`. Si l'une echoue, `rollBack()` annule aussi l'autre, donc on n'a jamais un pret enregistre avec un equipement encore "Disponible".

### Échange n° 2

- **Partie / niveau** : partie 6, niveau 2
- **Essai seul avant le prompt** : ~5 min. Correction ecrite avec `LIKE '%?%'` et `execute([$q])` : la recherche `port` ne renvoyait plus rien.
- **Prompt envoyé** : « PDO : requete preparee avec LIKE pour chercher un mot dans une colonne. LIKE '%?%' ne renvoie rien, comment placer les % ? »
- **Réponse retenue** : entre apostrophes, `?` est un simple caractere et plus un marqueur. Mettre `LIKE ?` dans le SQL et ajouter les `%` a la valeur : `execute(['%' . $q . '%'])`.
- **Réponse rejetée ou modifiée** : l'IA proposait aussi `LIKE '%' || ? || '%'` en SQL. Pas retenu : ca marche, mais la version PHP est plus simple a relire.
- **Vérification effectuée** : doc PHP `PDOStatement::execute`, puis tests `port` (PC-014) et `' OR '1'='1` (Aucun équipement).
- **Apprentissage** : un `?` remplace toute une valeur, jamais un morceau de chaine : les `%` de `LIKE` font partie de la valeur passee a `execute()`.

### Échange n° 3

- **Partie / niveau** : partie 7, niveau 3 (defi A)
- **Essai seul avant le prompt** : ~5 min. Premiere idee : un lien `<a href="retour.php?id=3">` dans l'historique, simple et ca marchait.
- **Prompt envoyé** : « PHP : bouton pour enregistrer le retour d'un pret dans une liste. Le TP dit que retour.php n'accepte que POST. Pourquoi pas un lien en GET, et comment refuser le GET proprement ? »
- **Réponse retenue** : GET sert a lire, il peut etre rejoue sans le vouloir (lien partage, prechargement, historique). Une action qui modifie la base passe par un `<form method="post">` avec l'id en champ cache. Refus : `http_response_code(405)` + en-tete `Allow: POST`.
- **Réponse rejetée ou modifiée** : l'IA faisait une redirection vers la liste si ce n'est pas un POST. Remplace par le code 405 : la requete est refusee, pas redirigee en silence.
- **Vérification effectuée** : `retour.php` ouvert dans le navigateur (405, "Methode non autorisee."), onglet Reseau des outils de dev pour voir le code et l'en-tete `Allow`, puis test du bouton.
- **Apprentissage** : un lien (GET) ne doit jamais modifier la base : `retour.php` verifie `$_SERVER['REQUEST_METHOD'] !== 'POST'` et repond 405, et le bouton est un petit `form method="post"`.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference" in ...\seance-02\liste.php:7` | Recherche `'` avec la requete concatenee : l'apostrophe ouvre une chaine SQL jamais fermee | Requete preparee (experience A) | Ne jamais concatener une valeur saisie dans du SQL |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, retour de pret
- **Démarche suivie** : meme logique que le formulaire de pret mais en sens inverse. Dans `detail.php`, un formulaire POST avec `pret_id` cache pour chaque pret sans date de retour effective. `retour.php` refuse tout sauf POST, verifie que le pret existe et n'est pas deja rendu (`date_retour_effective IS NULL`), puis fait les 2 `UPDATE` en transaction et redirige vers `detail.php?id=`.
- **Résultat** (captures dans `journal/seance-02/captures/`) : sur l'ordinateur portable, le pret de Hery passe a "rendu le ...", la pastille repasse a "Disponible", le bouton "Emprunter" revient et l'equipement est de nouveau propose dans le formulaire (`detail.png` avant, `retour.png` apres). `retour.php` ouvert dans le navigateur : 405. Pret deja rendu ou `pret_id=abc` : 404.
- **Limites constatées** : pas de confirmation avant l'enregistrement du retour. La date de retour est forcement celle du jour. Les messages d'erreur de `retour.php` sont du texte brut, sans la mise en page du site.

---

## 8. Auto-évaluation finale

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET sert a lire, les donnees sont dans l'URL : `liste.php?q=port`, `detail.php?id=1`. POST sert a modifier, les donnees sont dans le corps de la requete : envoi de `formulaire.php`, bouton de `retour.php`.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Avec une requete preparee, la valeur est envoyee a part du SQL et n'est jamais lue comme du SQL. Avec une concatenation, une apostrophe saisie peut changer la requete (`' OR '1'='1`) ou la casser.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` transforme `< > " ' &` en entites HTML (`&lt;` ...) : le navigateur affiche le texte au lieu de l'interpreter. Il evite la faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour que F5 recharge la page de destination en GET au lieu de renvoyer le formulaire : pas de pret enregistre deux fois.

**5. Différence entre `include` et `require`**

> Si le fichier manque, `include` donne un avertissement et la page continue, `require` donne une erreur fatale et tout s'arrete.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le SQL est au milieu du HTML dans chaque page. Le tableau `$pastilles` est copie a l'identique dans `liste.php` et `detail.php`.

---

## 9. Bilan

- **Une notion maintenant claire** : requete preparee et echappement ne protegent pas la meme chose : l'une protege la base, l'autre l'affichage.
- **Une notion encore floue** : les exceptions PDO, quand faire `try` / `catch` et quand laisser l'erreur remonter.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `formulaire.php`, ligne 27, `filter_var(..., FILTER_VALIDATE_EMAIL)` : les regles exactes qu'il verifie.
- **Part du travail assistée par l'IA** (estimation en %) : 20 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. SQL au milieu du HTML dans `liste.php`, `detail.php` et `formulaire.php`.
  2. Tableau `$pastilles` duplique dans `liste.php` et `detail.php`.
  3. Bloc de transaction (`beginTransaction` / `try` / `rollBack`) repete dans `formulaire.php` et `retour.php`.
- **Question à poser en début de séance 3** : comment separer le SQL du HTML sans perdre la simplicite d'une page = un fichier ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
