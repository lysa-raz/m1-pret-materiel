# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003222 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 Famille (10.0.26200) |
| **Méthode d'installation** | Archive officielle (option A) : zip PHP 8.3 x64 Non Thread Safe extrait dans `C:\php`, `php.ini` cree a partir de `php.ini-development` avec `mbstring`, `pdo_sqlite` et `sqlite3` actives, `C:\php` ajoute au PATH systeme |
| **Durée de l'installation** | ~25 min |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.3.38 (cli) (built: Dec 15 2026 23:47:13) (NTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.3.38, Copyright (c) Zend Technologies
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.3.38 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui, `php -S localhost:8000` puis `http://localhost:8000` affiche « Bonjour depuis PHP 8.3.38 ».

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucune | | |

## Usage de l'IA (si utilisée)

Aucun usage.
