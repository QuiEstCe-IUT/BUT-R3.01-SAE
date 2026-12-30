# Conception & Architecture du projet — Qui sont-ils ?

Ce document présente l'architecture applicative du projet **SAÉ R3.01 (Qui sont-ils ?)**, le rôle de chaque dossier/fichier, les pages disponibles, les conventions et les règles de sécurité.

> Pour le schéma de la base de données et le pattern Active Record, voir [`docs/database.md`](./database.md).
> Pour les pipelines GitHub Actions, voir [`docs/workflow_ci_cd.md`](./workflow_ci_cd.md).
> Pour les prérequis et les commandes utiles, voir [`docs/command.md`](./command.md).

---

## 1. Présentation du projet

Application web multijoueur en **PHP 8.4** + **PostgreSQL** reproduisant le jeu de plateau **« Qui est-ce ? »** :
* Gestion des comptes utilisateurs (inscription, connexion, déconnexion, mot de passe oublié par token, suppression de compte).
* Création et jonction de salons multijoueurs (`waiting` → `picking` → `playing` → `finished`).
* Sélection d'un personnage secret, questions/réponses à tour de rôle, élimination des cartes sur sa grille (`JSONB`) et tentative de deviner le personnage adverse.

---

## 2. Architecture MVC & cycle d'une requête

Le projet suit une architecture **MVC maison** sans framework externe, avec un **point d'entrée unique** (`public/index.php`) :

```mermaid
flowchart LR
    U["Navigateur"] -->|"Requête HTTP"| R["public/index.php (Routeur)"]
    R -->|"core/autoloader.php"| C["src/controllers/* (Contrôleur)"]
    C -->|"Requêtes PDO"| M["src/models/* (Modèle)"]
    M <-->|"PostgreSQL"| DB[("Base de données")]
    C -->|"Données"| V["src/views/* (Vue + _Layout)"]
    V -->|"HTML"| U
```

### Fonctionnement du routeur (`public/index.php`)
* Démarre la session (`session_start()`) et charge `core/autoloader.php`.
* Découpe l'URL sur `/` :
  * `/home` → `src\controllers\HomeController::execute()`
  * `/user/login` → `src\controllers\user\LoginController::execute()`
  * `/board/lobby` → `src\controllers\board\LobbyController::execute()`
  * URL vide `/` → redirigée par défaut vers `home`.
  * Route inconnue → renvoie une erreur `404`.

### Cycle de vie d'une partie (`board.status`)

```mermaid
stateDiagram-v2
    [*] --> waiting : Joueur 1 crée un salon (LobbyController)
    waiting --> picking : Joueur 2 rejoint (BoardModel::joinBoard)
    picking --> playing : Les 2 joueurs choisissent leur perso (PickController)
    playing --> playing : Tours askQuestion → answerQuestion → choose
    playing --> finished : Personnage deviné (winner_id défini)
    finished --> [*] : Écran de victoire (PlayerWinController)
```

---

## 3. Organisation des dossiers et fichiers

```text
.
├── .github/workflows/       # Pipelines CI/CD GitHub Actions (pr, dev, main, ci, cd)
├── config/
│   ├── database.example.php # Modèle de configuration PostgreSQL (versionné)
│   └── database.php         # Identifiants réels en local (ignoré par Git)
├── core/
│   ├── autoloader.php       # Autoloader PSR-4 maison (namespaces src\ et core\)
│   └── model.php            # Classe abstraite core\Model (singleton PDO PostgreSQL)
├── database/
│   ├── 01_users.sql                    # Table users + séquences et droits
│   ├── 02_password_resets.sql          # Table password_resets
│   ├── 03_characters.sql               # Table characters
│   └── 04_board.sql                    # Table board + clés étrangères + index
├── docs/
│   ├── conception.md        # Ce document (architecture & rôle des fichiers)
│   ├── command.md           # Prérequis et commandes utiles
│   ├── database.md          # Schéma BDD (Mermaid) et pattern Active Record
│   ├── workflow_ci_cd.md    # Fonctionnement de la CI/CD
│   ├── assets/              # Bannières et badges du README
│   └── rapports/            # Rapports SAÉ et notes de suivi
├── public/                  # Document root (seul dossier exposé publiquement)
│   ├── index.php            # Routeur frontal
│   ├── .htaccess            # Réécriture d'URL vers index.php
│   ├── favicon.ico
│   ├── sitemap.xml          # Plan du site pour les moteurs de recherche
│   └── assets/styles/       # Feuilles de styles CSS / minifiées
├── src/
│   ├── controllers/
│   │   ├── homeController.php          # Page d'accueil
│   │   ├── mapController.php           # Plan du site (/map)
│   │   ├── legalNoticeController.php   # Mentions légales (/legalNotice)
│   │   ├── user/                       # Login, SignUp, Logout, Forgotten_password, Deletion
│   │   └── board/                      # Lobby, Pick, AskQuestion, AnswerQuestion, Choose, PlayerWin
│   ├── models/
│   │   ├── userModel.php               # Comptes utilisateurs & tokens de reset
│   │   ├── boardModel.php              # Parties, salons, grilles JSONB, joinBoard transactionnel
│   │   └── characterModel.php          # Catalogue des personnages (nom, image, catégorie)
│   └── views/
│       ├── _layout.php                 # Gabarit commun (head, meta, navigation, footer)
│       ├── homeView.php                # Vue accueil
│       ├── mapView.php                 # Vue plan du site
│       ├── legalNoticeView.php         # Vue mentions légales
│       ├── user/                       # Vues authentification / compte
│       └── board/                      # Vues du jeu (lobby, pick, board, victoire)
├── tests/
│   ├── phpunit/             # Tests unitaires automatisés (bootstrap + *Test.php)
│   └── manual/              # Scripts de test manuels (connexion BDD, mail)
├── composer.json            # Dépendances dev (PHPUnit, PHPStan, PHPCS) et scripts
├── phpcs.xml                # Configuration PHP_CodeSniffer (PSR-12)
├── phpstan.neon             # Configuration PHPStan (analyse statique)
├── phpunit.xml              # Configuration PHPUnit
├── phpdoc.dist.xml          # Configuration phpDocumentor
└── sonar-project.properties # Configuration SonarQube Cloud
```

---

## 4. Conventions du projet

* **Séparation des responsabilités (MVC)** :
  * **Models** (`src/models/`) : uniquement l'accès aux données (PDO, requêtes préparées) et la logique métier de persistance. Aucun HTML, aucune redirection HTTP.
  * **Controllers** (`src/controllers/`) : validation des entrées, gestion de `$_SESSION`, appels aux modèles, redirections (`header('Location: ...')`) et appel de la vue.
  * **Views** (`src/views/`) : affichage HTML uniquement, échappement systématique avec `htmlspecialchars()`.
* **Nommage** :
  * SQL (PostgreSQL) : `snake_case` en minuscules (`player1_id`, `image_path`).
  * Classes PHP : `PascalCase` (`BoardModel`, `CharacterModel`, `LobbyController`).
  * Méthodes / variables PHP : `camelCase` (`getPlayer1Id()`, `$imagePath`).
  * Fichiers PHP : `camelCase` (`nameController.php`, `nameView.php`, `nameModel.php`, `nameStyle.css` — ex. `loginController.php`, `loginView.php`, `loginStyle.css`).
* **Navigation & redirections** :
  * Changement de page côté contrôleur : `header('Location: /route');` suivi de `exit;`.
  * Liens côté vue : `<a href="/route">...</a>` (interprétés par le routeur `public/index.php`).

---

## 5. Pages et routes disponibles

| Route | Rôle |
|---|---|
| `/home` | Page d'accueil |
| `/user/login` | Authentification (connexion) |
| `/user/signup` | Inscription |
| `/user/logout` | Déconnexion |
| `/user/forgotten_password` | Mot de passe oublié |
| `/user/deletion` | Suppression de compte |
| `/board/lobby` | Création et liste des salons |
| `/board/pick` | Choix du personnage secret |
| `/board/askQuestion` | Poser une question |
| `/board/answerQuestion` | Répondre à une question |
| `/board/choose` | Éliminer des cartes / deviner |
| `/board/playerWin` | Écran de victoire |
| `/legalNotice` | Mentions légales |
| `/map` | Plan du site |

> Les noms de pages ont été harmonisés en anglais au cours du projet (`accueil` → `home`, `authentification` → `login`, `inscription` → `signUp`).

---

## 6. Sécurité, déploiement & secrets GitHub

### Bonnes pratiques appliquées
* **Identifiants externalisés** : `config/database.php` est ignoré par Git (jamais commité, jamais écrasé en production par le déploiement `rsync`).
* **Isolation du document root** : `public/` est l'unique répertoire exposé sur le Web ; `core/`, `src/`, `database/`, `tests/`, `vendor/` sont hors du document root.
* **Journalisation sécurisée** : les erreurs de connexion PDO sont journalisées côté serveur (`error_log`), jamais affichées à l'utilisateur.
* **Clé SSH dédiée** : le déploiement vers AlwaysData utilise une clé SSH dédiée (principe du moindre privilège).
* **Protection des branches** : révision obligatoire (1 approbation) et CI verte requises avant tout merge vers `dev` ou `main`.

### Secrets GitHub Actions (*Settings > Secrets and variables > Actions*)

| Secret | Usage |
|---|---|
| `SONAR_TOKEN` | Authentification SonarQube Cloud |
| `ALWAYSDATA_SSH_KEY` | Clé privée SSH dédiée au déploiement |
| `ALWAYSDATA_KNOWN_HOSTS` | Empreinte du serveur AlwaysData |
| `ALWAYSDATA_USER` | Utilisateur SSH dédié au déploiement |
| `ALWAYSDATA_HOST` | Hôte SSH AlwaysData (`ssh-mathiasm.alwaysdata.net`) |
