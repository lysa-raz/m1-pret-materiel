# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 22/12/2026 |
| **Durée réelle** | environ 2 h 30 (hors pause) |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Auto-évaluation finale, Bilan, Niveau perçu après la séance, Liste de contrôle avant rendu |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:42 | 1 | Squelette `liste.html` complete (9 trous), 4 equipements saisis (dont un « Prete » et un « En panne »), page ouverte dans le navigateur, validateur W3C passe | Hesitation entre `<div>` et balises semantiques pour les trous de structure, et lien « Voir » vers une page encore vide | Relu le role de chaque balise (`header`, `nav`, `main`, `footer`), lien « Voir » vers `detail.html` qui sera faite en partie 5 |
| 11:05 | 2 | `formulaire.html` cree avec le meme squelette que la liste, 4 trous completes (`name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`), `select` complete avec les 4 equipements, validation native testee (champ vide, e-mail sans @), clic sur les `label` | Au debut j'avais mis `type="text"` pour la date de sortie : aucun calendrier et on pouvait taper n'importe quoi | Remplace par `type="date"` comme pour le retour prevu, le navigateur affiche un selecteur et refuse une date invalide |
| 11:20 | 3 | Bootstrap 5.3 ajoute (CDN) sur `index.html`, `liste.html` et `formulaire.html` : navbar `navbar-expand-lg` avec marque + 2 liens + bouton de repli, lien courant en `active` + `aria-current`, contenu dans `container my-4`, tableau `table-striped table-hover`, etats en `badge`, boutons « Voir » en `btn-sm btn-outline-primary`, champs en `form-control`/`form-select`, dates en `row` + `col-md-6`, bouton `btn-primary`, footer `border-top text-center text-body-secondary`. `index.html` rempli (page d'accueil simple) | Pastille « Prete » en `bg-warning` illisible (texte blanc sur jaune), et pas de classe orange dans Bootstrap | `text-bg-warning` (voir echange IA n° 1). Aucune regle ecrite dans `style.css`, Bootstrap a suffi |
| 11:53 | 4 | Test en mode appareil (F12, Ctrl+Shift+M) a 360, 768 et 1280 px, 6 captures dans `captures/` (`liste` et `formulaire` x 3 largeurs), tableau entoure d'un `div.table-responsive`, puis `table-sm` + `small` sur la `table` | A 360 px le tableau depassait de l'ecran : la colonne « Action » etait coupee et toute la page defilait sur le cote. Avec `table-responsive` seul, la page ne debordait plus mais il fallait faire defiler le tableau pour voir « Action » | `table-responsive` (doc *Tables*, section « Responsive tables ») pour que seul le tableau defile, puis `table-sm` (cellules moins espacees) et `small` (texte plus petit, voir echange IA n° 2) : les 4 colonnes rentrent en entier a 360 px |
| 16:30 | 5 | `detail.html` construite a partir de la maquette : meme navigation et pied de page que les autres pages, lien « Retour a la liste », `card` avec reference + designation + pastille `text-bg-success`, salle et annee d'achat, bouton « Emprunter » (`btn-primary`) vers `formulaire.html`, titre « Historique des prets » et liste `ul` des 2 prets. Le lien « Voir » de la liste mene deja a cette page | Composant `card` (doc *Card*) avec `card-body`, `card-title` et `card-text` : ce qui ressemble le plus au cadre de la maquette |
| 16:55 | 6 | Defi A : bouton « Theme sombre » ajoute dans la navbar des 4 pages, script `js/theme.js` (12 lignes) qui bascule `data-bs-theme` entre `dark` et `light` sur la balise `<html>`, teste sur les 4 pages | Je ne savais pas sur quel element mettre `data-bs-theme` ni comment lire l'etat actuel en JS | `document.documentElement` (la balise `<html>`) avec `getAttribute` / `setAttribute` (voir echange IA n° 3), un seul fichier JS partage par les 4 pages |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. `thead` contient la ligne des titres de colonnes et `tbody` les donnees : le navigateur et les lecteurs d'ecran savent quelles cellules sont des en-tetes, et on peut styliser les deux parties separement (par exemple `table-striped` de Bootstrap ne raye que le `tbody`).

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie l'element dans la page, il doit etre unique : il sert au `for` du `label`, au CSS et au JavaScript. `name` est le nom de la donnee envoyee avec le formulaire (paire `name=valeur`). C'est `name` qui servira a PHP : on recuperera par exemple `$_POST['emprunteur']`. Un champ sans `name` n'est pas envoye du tout.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie a partir de 991 px (breakpoint `lg`). C'est la classe `navbar-expand-lg` sur la `nav` qui fixe ce seuil : a 768 px on a deja le bouton de repli, a 1280 px les liens sont en ligne. Avec `navbar-expand-md` le repli se ferait sous 768 px.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : ~8 min. J'avais mis `badge bg-success`, `bg-warning` et `bg-danger`. Le vert et le rouge passaient bien, mais « Prete » etait en blanc sur jaune, presque illisible. J'ai essaye d'ajouter `text-dark` : ca marchait mais ca faisait deux classes pour une seule pastille.
- **Prompt envoyé** : « Bootstrap 5.3 : badge bg-warning a un texte blanc peu lisible. Quelle est la facon prevue par Bootstrap pour avoir un texte contraste, sans CSS perso ? Et existe-t-il une classe orange ? »
- **Réponse retenue** (résumé) : `text-bg-warning` (pareil pour `text-bg-success` et `text-bg-danger`) met le fond et une couleur de texte contrastee en une seule classe. Il n'y a pas de classe orange, `warning` est la plus proche.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA proposait une regle `.badge-orange { background: #fd7e14; }` dans `style.css`. Rejetee : la partie 3 interdit le CSS perso, et `warning` se lit deja comme « orange » pour l'utilisateur.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : pages *Badges* et *Color & background* de la doc 5.3, puis test dans le navigateur sur `liste.html`.
- **Apprentissage** (une phrase, avec vos mots) : `bg-*` change seulement le fond, `text-bg-*` gere le fond et le texte ensemble pour garder un bon contraste.

### Échange n° 2

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt** : ~7 min. Avec `table-responsive` la page ne debordait plus, mais il fallait faire defiler le tableau pour voir « Action ». J'ai trouve `table-sm` sur la meme page de la doc (*Tables*), ca a reduit l'espacement mais il manquait encore quelques pixels : l'en-tete « Action » restait coupe a 360 px. J'avais deja utilise `small` sur le footer, mais seulement pour un petit texte, je ne savais pas que ca pouvait servir a reduire tout un tableau.
- **Prompt envoyé** : « mon tableau de 4 colonnes en table-sm deborde encore un peu a 360 px. Comment le faire rentrer entierement toujours avec bootstrap 5.3 sans CSS perso et sans cacher de colonne ? »
- **Réponse retenue** : ajouter la classe utilitaire `small` sur la `table`, qui reduit la taille du texte (`font-size: .875em`) pour tout le tableau. Avec `table-sm` en plus, les 4 colonnes rentrent.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : page *Typography* de la doc 5.3 (classe `.small`), puis test en mode appareil a 360, 768 et 1280 px : plus aucune colonne coupee.
- **Apprentissage** : une classe de texte comme `small` ne sert pas qu'a un paragraphe : posee sur la `table`, elle s'applique a toutes les cellules.

### Échange n° 3

- **Partie / niveau** : partie 6, niveau 3 (defi A)
- **Essai seul avant le prompt** : ~10 min. J'ai lu la page *Color modes* de la doc : en ajoutant a la main `data-bs-theme="dark"` sur `<html>` toute la page passait en sombre. Mais pour le bouton, j'avais mis l'attribut sur le `body` avec `document.body.dataset` et je ne savais pas comment tester l'etat actuel pour revenir en clair.
- **Prompt envoyé** : « ecris un brouillon de script JS (une dizaine de lignes) pour un bouton qui bascule data-bs-theme entre dark et light sur la balise html, et change le texte du bouton. Pas de librairie. Explique moi chaque ligne et le role des elements »
- **Réponse retenue** : `document.documentElement` pour viser `<html>`, `getAttribute('data-bs-theme')` pour lire l'etat, `setAttribute` pour le changer, et `textContent` pour le texte du bouton, le tout dans un `addEventListener('click', ...)`.
- **Réponse rejetée ou modifiée** : l'IA ajoutait une sauvegarde du choix dans `localStorage` et la detection du theme du systeme (`prefers-color-scheme`). Rejete : pas demande par le defi et ca doublait la taille du script, je prefere garder seulement ce que j'ai vraiment compris.
- **Vérification effectuée** : page *Color modes* de la doc 5.3, puis clic sur le bouton sur les 4 pages : tableau, pastilles, carte, formulaire et navbar passent bien en sombre puis reviennent en clair.
- **Apprentissage** : avec Bootstrap 5.3 le theme sombre est deja pret, il suffit de passer l'attribut `data-bs-theme` de `<html>` de `light` a `dark` et toutes les couleurs des composants (fond, texte, tableau, cartes, champs) suivent.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| A 360 px la page defilait horizontalement sur `liste.html`, colonne « Action » coupee | Un tableau de 4 colonnes ne peut pas tenir sous ~400 px, et `table` seul ne gere pas le debordement | Tableau entoure de `<div class="table-responsive">`, et `table-sm` + `small` sur la `table` pour que tout rentre | Tester chaque page a 360 px des qu'on ajoute un tableau |
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, theme sombre
- **Démarche suivie** : lecture de la page *Color modes* de la doc, test a la main de `data-bs-theme="dark"` sur `<html>`, puis bouton dans la navbar et script `js/theme.js` (brouillon IA simplifie, voir echange n° 3) inclus sur les 4 pages apres le script Bootstrap.
- **Résultat** (captures dans `journal/seance-01/captures/`) : la page bascule entre clair et sombre a chaque clic, le texte du bouton change (« Theme sombre » / « Theme clair »).
- **Limites constatées** : le choix n'est pas garde, en changeant de page on revient en clair. Sur mobile le bouton est dans le menu replie, il faut l'ouvrir pour le voir.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` : en-tête de la page ou d'une section (titre, navigation). `nav` : bloc des liens de navigation. `main` : contenu principal de la page, un seul par page. `footer` : pied de page (copyright, infos).

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Le `for` du `label` doit etre egal a l'`id` du champ pour les relier. Comme ca, un clic sur le texte du label place le focus dans le champ, et un lecteur d'ecran (logiciel qui lit la page a voix haute pour les malvoyants) annonce le nom du champ, par exemple « E-mail ».

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Dans `col-md-6`, `md` veut dire « a partir de 768 px de large » et `6` veut dire 6 colonnes sur 12, donc la moitie. A 500 px on est en dessous de 768 px : la regle ne s'applique pas, la colonne prend toute la largeur et les champs sont l'un sous l'autre. A 900 px on est au-dessus : la colonne prend la moitie et les champs sont cote a cote.

**4. Différence entre `container` et `container-fluid`**

> `container` a une largeur max qui change selon la largeur de l'ecran et il est centre avec des marges. `container-fluid` prend toujours 100 % de la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> C'est `style.css` qui gagne, parce qu'il est charge apres Bootstrap dans le `<head>` : quand deux regles changent la meme chose, c'est la derniere lue (le plus bas) qui s'applique. Sauf si la regle de Bootstrap vise l'element de facon plus precise ou utilise `!important`.

**6. Intérêt et coût d'un framework CSS**

> Interet : grille responsive et composants deja prets, on va plus vite et le rendu est coherent. Cout : beaucoup de classes dans le HTML, des sites qui se ressemblent, et il faut apprendre trop de classes.

---

## 7. Bilan

- **Une notion maintenant claire** : la difference entre `bg-*` et `text-bg-*` pour garder un texte lisible sur une couleur de fond.
- **Une notion encore floue** : la specificite des selecteurs CSS.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `liste.html`, ligne 15, les attributs `aria-controls` et `aria-expanded` du bouton de repli.
- **Part du travail assistée par l'IA** (estimation en %) : 20 %
- **Question à poser en début de séance 2** : comment PHP recupere les donnees du formulaire envoye en `post` ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
