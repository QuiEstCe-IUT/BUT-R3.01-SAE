# Base de données & Pattern Active Record

## 1. Schéma des tables (Mermaid)

```mermaid
erDiagram
    USERS {
        int user_id PK
        varchar login
        varchar first_name
        varchar last_name
        varchar email
        varchar hash_password
        varchar phone_number
        varchar adress
    }

    PASSWORD_RESETS {
        varchar token PK
        varchar email
        timestamp created_at
    }

    BOARD {
        int id PK
        int player1_id FK
        int player2_id FK
        int player1_character FK
        int player2_character FK
        jsonb player1_grid
        jsonb player2_grid
        int turn FK
        int winner_id FK
        varchar status
        text data
        varchar room_name
        timestamp started_at
    }

    CHARACTERS {
        int id PK
        varchar name
        varchar image_path
        varchar category
    }

    USERS ||--o{ PASSWORD_RESETS : "demande (email)"
    USERS ||--o{ BOARD : "cree (player1_id)"
    USERS |o--o{ BOARD : "rejoint (player2_id)"
    USERS |o--o{ BOARD : "joue le tour (turn)"
    USERS |o--o{ BOARD : "remporte (winner_id)"
    CHARACTERS |o--o{ BOARD : "secret J1 (player1_character)"
    CHARACTERS |o--o{ BOARD : "secret J2 (player2_character)"
```

---

## 2. Fonctionnement du pattern Active Record

Dans ce projet, les modèles (`BoardModel`, `CharacterModel`) suivent le pattern **Active Record** : **une instance de classe représente une ligne en base de données** et porte à la fois les données (attributs) et la logique d'accès à la BDD (requêtes SQL).

### Cycle de vie d'un objet

```mermaid
flowchart LR
    A["Tableau SQL (snake_case)"] -->|"hydrate($row)"| B["Objet PHP (camelCase)"]
    B -->|"getters / setters"| B
    B -->|"save() sans id"| C["INSERT ... RETURNING id"]
    B -->|"save() avec id"| D["UPDATE ... WHERE id = :id"]
    C -->|"met à jour $this->id"| B
```

### Correspondance dans le code
* **Connexion** : tous les modèles héritent de `core\Model` et utilisent le singleton PDO via `self::getPdo()`.
* **Création (`save()`)** : si l'identifiant (`$id`) est `null`, `save()` exécute un `INSERT ... RETURNING id` et affecte l'id retourné à l'instance.
* **Mise à jour (`save()` / `update()`)** : si l'identifiant est déjà défini, `save()` appelle `update()` qui exécute un `UPDATE ... WHERE id = :id`.
* **Lecture** :
  * `get*ById()` / `getAll*()` retournent des **tableaux associatifs** (`PDO::FETCH_ASSOC`).
  * `findById()` / `findAll()` passent par **`hydrate(array $row)`** pour retourner des **instances PHP**.
* **Sécurité** : toutes les requêtes utilisent des **requêtes préparées PDO** avec paramètres nommés (`:id`, `:name`, etc.).

### Exemples rapides d'utilisation

#### `CharacterModel`

```php
use src\models\CharacterModel;

// Récupérer tous les personnages (ex. pour afficher la grille)
$characters = CharacterModel::getAllCharacters(); // tableau associatif
// ou en objets : $characters = CharacterModel::findAll();

// Filtrer par catégorie ('enseignant', 'etudiant', ...)
$profs = CharacterModel::getCharactersByCategory('enseignant');

// Charger un personnage précis
$perso = CharacterModel::findById(1);

// Créer / modifier via Active Record
$nouveau = new CharacterModel('Prost', '/assets/img/prost.png', 'enseignant');
$nouveau->save(); // INSERT ... RETURNING id
```

#### `BoardModel`

```php
use src\models\BoardModel;

// 1. Créer un salon (status = 'waiting' par défaut)
$boardId = BoardModel::createBoard($userId, 'Mon salon');

// 2. Lister les salons en attente dans le lobby
$rooms = BoardModel::getLobbyBoards();

// 3. Rejoindre un salon (transaction + verrou FOR UPDATE, passe status à 'picking')
$joined = BoardModel::joinBoard($boardId, $userId2);

// 4. Charger une partie et la mettre à jour via Active Record
$board = BoardModel::findById($boardId);
if ($board !== null) {
    $board->setPlayer1Character($characterId)
          ->setData('A-t-il des lunettes ?')
          ->setTurn($userId2)
          ->save(); // UPDATE board SET ... WHERE id = $boardId
}
```

