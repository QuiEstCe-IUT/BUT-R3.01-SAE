# Prérequis & Commandes utiles

Guide rapide pour installer, lancer, tester et maintenir le projet **Qui sont-ils ?** en local.

---

## 1. Prérequis

* **PHP `>= 8.4`** *(requis par PHPUnit 13 et utilisé en CI/prod)* avec les extensions :
  * `pdo_pgsql` (connexion PostgreSQL)
  * `pdo_sqlite` (tests)
  * `mbstring`
* **Composer v2** ([getcomposer.org](https://getcomposer.org/))
* **PostgreSQL** (local ou accès au serveur AlwaysData)
* **Git**

Vérifier ses versions en local :
```bash
php -v
php -m | grep -E "pdo_pgsql|mbstring"
composer -V
```

---

## 2. Installation initiale

```bash
# 1. Cloner le dépôt
git clone git@github.com:qui-sont-ils-iut/web.git
cd web

# 2. Installer les dépendances de développement
composer install

# 3. Créer le fichier de configuration BDD (ignoré par Git)
cp config/database.example.php config/database.php
# Puis renseigner host, port, dbname, user et password dans config/database.php
```

---

## 3. Base de données (ordre d'exécution SQL)

Exécuter les scripts dans l'ordre sur PostgreSQL (`psql` ou phpPgAdmin) :

```bash
psql -U <user> -d <dbname> -f database/01_users.sql
psql -U <user> -d <dbname> -f database/02_password_resets.sql
psql -U <user> -d <dbname> -f database/03_characters.sql
psql -U <user> -d <dbname> -f database/04_board.sql
```

> `04_board.sql` doit toujours être exécuté **après** `01_users.sql` et `03_characters.sql` (clés étrangères vers `users` et `characters`).

---

## 4. Lancer l'application en local

```bash
php -S localhost:8000 -t public
```
L'application est accessible sur **http://localhost:8000**.

---

## 5. Qualité de code, Tests & Documentation

| Commande | Rôle |
|---|---|
| `composer test` | Exécute la suite de tests unitaires **PHPUnit** |
| `vendor/bin/phpunit -c phpunit.xml` | Exécute PHPUnit avec la config explicite |
| `vendor/bin/phpunit tests/phpunit/BoardModelTest.php` | Lance un seul fichier de test |
| `composer stan` | Analyse statique **PHPStan** (`phpstan.neon`) |
| `composer cs` | Vérifie les standards **PSR-12** (**PHPCS**) |
| `vendor/bin/phpcbf` | Corrige automatiquement les erreurs PSR-12 |
| `composer validate` | Vérifie la validité de `composer.json` |
| `composer audit` | Vérifie les failles de sécurité des dépendances |
| `php -l src/models/boardModel.php` | Vérifie la syntaxe PHP d'un fichier |
| `composer doc` | Génère la doc API PHPDoc dans `docs/api/` |

> `composer test` s'appuie sur `tests/phpunit/bootstrap.php`, qui charge l'autoloader Composer (`vendor/autoload.php`) et l'autoloader maison (`core/autoloader.php`), afin que toutes les classes soient disponibles quel que soit le dossier d'exécution.

---

## 6. Commandes Git (workflow d'équipe)

### Modèle de branches
```text
feat/* (ou fix/*) ──PR + CI──▶ dev ──PR + review + CI + Sonar──▶ main ──déploiement auto──▶ AlwaysData
```

* **`dev`** : branche d'intégration (PR + 1 review + CI obligatoires avant merge).
* **`main`** : branche de production (chaque merge déclenche le déploiement vers AlwaysData et GitHub Pages).

### Étapes de développement
```bash
# 1. Se placer sur dev et récupérer les dernières modifications
git checkout dev
git pull origin dev

# 2. Créer une nouvelle branche de travail
git checkout -b feat/nom-de-la-fonctionnalite   # ou fix/..., docs/..., chore/...

# 3. Avant de commiter, vérifier la qualité en local
composer cs
composer stan
composer test

# 4. Commiter (Conventional Commits) et pousser
git status
git add -A
git commit -m "feat: description courte"
git push -u origin feat/nom-de-la-fonctionnalite
```

5. Ouvrir une **Pull Request vers `dev`** sur GitHub.
6. Attendre que la CI passe au vert et obtenir une **review**, puis merger depuis GitHub.

### Préfixes de commit recommandés
* `feat:` nouvelle fonctionnalité
* `fix:` correction de bug
* `docs:` documentation (`README.md`, `docs/*.md`, PHPDoc)
* `chore:` maintenance, config, `.gitignore`, dépendances
* `refactor:` réorganisation du code sans changement fonctionnel
* `test:` ajout ou mise à jour de tests unitaires
* `ci:` workflows GitHub Actions

### Mettre à jour l'URL du remote si besoin
```bash
git remote set-url origin git@github.com:qui-sont-ils-iut/web.git
```
