# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Nom et prénom** | RAZAKAMBOLY Manjaka Lysa |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/lysa-raz/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 10:42 | 1 | Squelette `liste.html` complete (9 trous), 4 equipements saisis (dont un « Prete » et un « En panne »), page ouverte dans le navigateur, validateur W3C passe | Hesitation entre `<div>` et balises semantiques pour les trous de structure, et lien « Voir » vers une page encore vide | Relu le role de chaque balise (`header`, `nav`, `main`, `footer`), lien « Voir » vers `detail.html` qui sera faite en partie 5 |
| 11:05 | 2 | `formulaire.html` cree avec le meme squelette que la liste, 4 trous completes (`name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`), `select` complete avec les 4 equipements, validation native testee (champ vide, e-mail sans @), clic sur les `label` | Au debut j'avais mis `type="text"` pour la date de sortie : aucun calendrier et on pouvait taper n'importe quoi | Remplace par `type="date"` comme pour le retour prevu, le navigateur affiche un selecteur et refuse une date invalide |
| 11:20 | 3 | Bootstrap 5.3 ajoute (CDN) sur `index.html`, `liste.html` et `formulaire.html` : navbar `navbar-expand-lg` avec marque + 2 liens + bouton de repli, lien courant en `active` + `aria-current`, contenu dans `container my-4`, tableau `table-striped table-hover`, etats en `badge`, boutons « Voir » en `btn-sm btn-outline-primary`, champs en `form-control`/`form-select`, dates en `row` + `col-md-6`, bouton `btn-primary`, footer `border-top text-center text-body-secondary`. `index.html` rempli (page d'accueil simple) | Pastille « Prete » en `bg-warning` illisible (texte blanc sur jaune), et pas de classe orange dans Bootstrap | `text-bg-warning` (voir echange IA n° 1). Aucune regle ecrite dans `style.css`, Bootstrap a suffi |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. `thead` contient la ligne des titres de colonnes et `tbody` les donnees : le navigateur et les lecteurs d'ecran savent quelles cellules sont des en-tetes, et on peut styliser les deux parties separement (par exemple `table-striped` de Bootstrap ne raye que le `tbody`).

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie l'element dans la page, il doit etre unique : il sert au `for` du `label`, au CSS et au JavaScript. `name` est le nom de la donnee envoyee avec le formulaire (paire `name=valeur`). C'est `name` qui servira a PHP : on recuperera par exemple `$_POST['emprunteur']`. Un champ sans `name` n'est pas envoye du tout.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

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

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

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

## 6. Auto-évaluation finale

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
