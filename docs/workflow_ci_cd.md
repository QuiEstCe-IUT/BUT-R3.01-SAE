# Workflow CI/CD GitHub Actions

Documentation de l'architecture CI/CD du projet (`.github/workflows/`).

## Vue d'ensemble

```mermaid
flowchart LR
    PR["Pull Request (dev / main)"] --> PR_WF["pr.yml"] --> CI_PR["ci.yml (Prepare, PHPCS/PHPStan, PHPUnit, PHPDoc, SonarQube)"]

    DEV["Push / Merge sur dev"] --> DEV_WF["dev.yml"] --> CI_DEV["ci.yml (Tests + Coverage Artifact, PHPDoc Artifact, SonarQube)"]

    MAIN["Push / Merge sur main"] --> MAIN_WF["main.yml"] --> CI_MAIN["ci.yml (Tests + Coverage Artifact, PHPDoc Artifact)"] --> CD_MAIN["cd.yml (GitHub Pages + Prod Alwaysdata)"]
```

---

## Les différents cas de déclenchement

| Événement | Workflow d'entrée | Ce qui est exécuté |
| :--- | :--- | :--- |
| **Pull Request vers `dev` ou `main`** | `pr.yml` | Lance `ci.yml` uniquement (qualité, tests, vérification PHPDoc, SonarQube si `SONAR_TOKEN` est disponible). **Aucun artifact ni déploiement.** |
| **Push / Merge sur `dev`** | `dev.yml` | Lance `ci.yml` avec SonarQube et publie les **artifacts** (`coverage-report` et `phpdoc-api`). **Aucun déploiement.** |
| **Push / Merge sur `main`** | `main.yml` | Lance `ci.yml` (`run-sonar: false`, publie les artifacts `coverage-report` et `phpdoc-api`), puis si la CI réussit (et uniquement sur `refs/heads/main`), lance `cd.yml` pour déployer sur **GitHub Pages** et en **production (Alwaysdata)**. |

> `main.yml` dispose également d'un déclencheur manuel `workflow_dispatch`, mais le déploiement (`cd.yml`) reste bloqué si le workflow n'est pas lancé depuis la branche `main`.

---

## Détail des jobs

### `ci.yml` — Intégration Continue (PHP 8.4)
- **`prepare`** : installe les dépendances Composer, valide `composer.json` et exécute `composer audit` (vulnérabilités).
- **`quality`** *(après `prepare`)* : vérifie le style de code avec PHPCS (`composer cs`, non bloquant temporairement) et l'analyse statique avec PHPStan (`composer stan`).
- **`tests`** *(après `prepare`)* : exécute les tests unitaires PHPUnit avec couverture (`coverage/clover.xml`), publie l'artifact `coverage-report` (sur `dev` et `main` uniquement) et lance le scan SonarQube Cloud si `run-sonar` est activé et `SONAR_TOKEN` présent.
- **`docs`** : génère la documentation API PHPDoc (`src,core` → `docs/api`) et publie l'artifact `phpdoc-api` (sur `dev` et `main` uniquement).

### `cd.yml` — Déploiement Continu (`main` uniquement, aucune génération)
- **`deploy-pages`** : télécharge l'artifact `phpdoc-api` produit par `ci.yml` et le déploie sur **GitHub Pages** (`concurrency: pages`, annulation des runs précédents autorisée).
- **`deploy-prod`** : installe les dépendances de production sous PHP 8.4 (`composer install --no-dev --optimize-autoloader`) et déploie l'application sur **Alwaysdata** via `rsync` sur SSH (`concurrency: production`, mise en file d'attente sans annuler un déploiement en cours).

---

## Règles de fiabilité et sécurité

- **Artifacts** : publiés uniquement sur `dev` et `main` (`github.event_name != 'pull_request'`).
- **Concurrence** : isolée par job (`pages` annule les runs précédents ; `production` met en file d'attente sans couper un déploiement en cours).
- **PHP 8.4** : même version utilisée en CI et lors du déploiement en prod.
- **`workflow_dispatch`** : le déploiement (`cd.yml`) est bloqué si le workflow n'est pas lancé sur `refs/heads/main`.
- **SonarQube** : ignoré automatiquement si `SONAR_TOKEN` est absent (ex : PR depuis un fork).
- **PHPCS (`composer cs`)** : temporairement non bloquant (`continue-on-error: true`).
