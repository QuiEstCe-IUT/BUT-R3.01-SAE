<?php

namespace src\models;

use core\Model;

/**
 * Modèle pour la gestion du plateau et des parties du jeu "Qui est-ce ?".
 */
class BoardModel extends Model
{
    public const STATUS_WAITING = 'waiting';
    public const STATUS_PICKING = 'picking';
    public const STATUS_PLAYING = 'playing';
    public const STATUS_FINISHED = 'finished';

    /**
     * État par défaut de la grille d'un joueur.
     *
     * @var array{flipped_cards: array<int, int>, remaining_count: int}
     */
    public const DEFAULT_GRID = [
        'flipped_cards'   => [],
        'remaining_count' => 24,
    ];

    /**
     * Nom de la table en base de données.
     */
    protected static string $table = 'board';

    /**
     * Identifiant unique de la partie / du plateau.
     */
    private ?int $id = null;

    /**
     * Clé étrangère de l'utilisateur Joueur 1 (créateur).
     */
    private ?int $player1Id = null;

    /**
     * Clé étrangère de l'utilisateur Joueur 2 (adversaire).
     */
    private ?int $player2Id = null;

    /**
     * Clé étrangère du personnage secret choisi par le Joueur 1.
     */
    private ?int $player1Character = null;

    /**
     * Clé étrangère du personnage secret choisi par le Joueur 2.
     */
    private ?int $player2Character = null;

    /**
     * État de la grille du Joueur 1 (cartes abaissées et restantes).
     *
     * @var array<string, mixed>
     */
    private array $player1Grid = self::DEFAULT_GRID;

    /**
     * État de la grille du Joueur 2 (cartes abaissées et restantes).
     *
     * @var array<string, mixed>
     */
    private array $player2Grid = self::DEFAULT_GRID;

    /**
     * Clé étrangère (user_id) du joueur dont c'est le tour.
     */
    private ?int $turn = null;

    /**
     * Clé étrangère (user_id) du joueur vainqueur.
     */
    private ?int $winnerId = null;

    /**
     * Statut actuel de la partie ('waiting', 'picking', 'playing', 'finished', ...).
     */
    private string $status = self::STATUS_WAITING;

    /**
     * Données textuelles du tour courant (question/réponse écrasée à chaque tour).
     */
    private ?string $data = null;

    /**
     * Nom du salon dans le lobby.
     */
    private ?string $roomName = null;

    /**
     * Date/heure de début de la partie.
     */
    private ?string $startedAt = null;

    /**
     * Constructeur de BoardModel.
     *
     * @param int|null $player1Id Id du compte du Joueur 1
     * @param int|null $player2Id Id du compte du Joueur 2
     * @param string $status Statut de la partie
     * @param int|null $turn Id du joueur dont c'est le tour
     * @param string|null $data Données du tour courant
     * @param int|null $winnerId Id du compte du vainqueur
     * @param int|null $player1Character Id du personnage secret du Joueur 1
     * @param int|null $player2Character Id du personnage secret du Joueur 2
     * @param array<string, mixed>|null $player1Grid Grille du Joueur 1
     * @param array<string, mixed>|null $player2Grid Grille du Joueur 2
     * @param string|null $roomName Nom du salon
     * @param string|null $startedAt Heure de début de la partie
     * @param int|null $id Id de la partie (null pour une nouvelle partie)
     */
    public function __construct(
        ?int $player1Id = null,
        ?int $player2Id = null,
        string $status = self::STATUS_WAITING,
        ?int $turn = null,
        ?string $data = null,
        ?int $winnerId = null,
        ?int $player1Character = null,
        ?int $player2Character = null,
        ?array $player1Grid = null,
        ?array $player2Grid = null,
        ?string $roomName = null,
        ?string $startedAt = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->player1Id = $player1Id;
        $this->player2Id = $player2Id;
        $this->status = $status;
        $this->turn = $turn;
        $this->data = $data;
        $this->winnerId = $winnerId;
        $this->player1Character = $player1Character;
        $this->player2Character = $player2Character;
        $this->player1Grid = $player1Grid ?? self::DEFAULT_GRID;
        $this->player2Grid = $player2Grid ?? self::DEFAULT_GRID;
        $this->roomName = $roomName;
        $this->startedAt = $startedAt;
    }

    // ==========================================
    // GETTERS & SETTERS
    // ==========================================

    /**
     * Retourne l'identifiant de la partie.
     * Note : Aucun setter car id est auto-généré par la base de données.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlayer1Id(): ?int
    {
        return $this->player1Id;
    }

    public function setPlayer1Id(int $player1Id): self
    {
        $this->player1Id = $player1Id;
        return $this;
    }

    public function getPlayer2Id(): ?int
    {
        return $this->player2Id;
    }

    public function setPlayer2Id(?int $player2Id): self
    {
        $this->player2Id = $player2Id;
        return $this;
    }

    public function getPlayer1Character(): ?int
    {
        return $this->player1Character;
    }

    public function setPlayer1Character(?int $player1Character): self
    {
        $this->player1Character = $player1Character;
        return $this;
    }

    public function getPlayer2Character(): ?int
    {
        return $this->player2Character;
    }

    public function setPlayer2Character(?int $player2Character): self
    {
        $this->player2Character = $player2Character;
        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getPlayer1Grid(): array
    {
        return $this->player1Grid;
    }

    /**
     * @param array<string, mixed> $player1Grid
     */
    public function setPlayer1Grid(array $player1Grid): self
    {
        $this->player1Grid = $player1Grid;
        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getPlayer2Grid(): array
    {
        return $this->player2Grid;
    }

    /**
     * @param array<string, mixed> $player2Grid
     */
    public function setPlayer2Grid(array $player2Grid): self
    {
        $this->player2Grid = $player2Grid;
        return $this;
    }

    public function getTurn(): ?int
    {
        return $this->turn;
    }

    public function setTurn(?int $turn): self
    {
        $this->turn = $turn;
        return $this;
    }

    public function getWinnerId(): ?int
    {
        return $this->winnerId;
    }

    public function setWinnerId(?int $winnerId): self
    {
        $this->winnerId = $winnerId;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getData(): ?string
    {
        return $this->data;
    }

    public function setData(?string $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function getRoomName(): ?string
    {
        return $this->roomName;
    }

    public function setRoomName(?string $roomName): self
    {
        $this->roomName = $roomName;
        return $this;
    }

    public function getStartedAt(): ?string
    {
        return $this->startedAt;
    }

    public function setStartedAt(?string $startedAt): self
    {
        $this->startedAt = $startedAt;
        return $this;
    }

    // ==========================================
    // MÉTHODES DE PERSISTANCE (BDD)
    // ==========================================

    /**
     * Crée une nouvelle partie en base de données.
     *
     * @param int $player1Id Identifiant de l'utilisateur créateur (Joueur 1)
     * @param string|null $roomName Nom du salon
     * @param int|null $player2Id Identifiant du Joueur 2 (null par défaut)
     * @param string $status Statut initial ('waiting' par défaut)
     * @param int|null $turn Identifiant du joueur actif (null par défaut)
     * @param string|null $data Données textuelles initiales (null par défaut)
     * @param int|null $winnerId Id du vainqueur si déjà connu (null par défaut)
     * @param int|null $player1Character Id du personnage secret du Joueur 1
     * @param int|null $player2Character Id du personnage secret du Joueur 2
     * @param array<string, mixed>|null $player1Grid Grille du Joueur 1
     * @param array<string, mixed>|null $player2Grid Grille du Joueur 2
     * @param string|null $startedAt Heure de début
     * @return int|false L'identifiant (id) de la partie créée, ou false en cas d'échec
     */
    public static function createBoard(
        int $player1Id,
        ?string $roomName = null,
        ?int $player2Id = null,
        string $status = self::STATUS_WAITING,
        ?int $turn = null,
        ?string $data = null,
        ?int $winnerId = null,
        ?int $player1Character = null,
        ?int $player2Character = null,
        ?array $player1Grid = null,
        ?array $player2Grid = null,
        ?string $startedAt = null
    ): int|false {
        $sql = "INSERT INTO " . self::$table . " (
                    player1_id,
                    player2_id,
                    player1_character,
                    player2_character,
                    player1_grid,
                    player2_grid,
                    turn,
                    winner_id,
                    status,
                    data,
                    room_name,
                    started_at
                )
                VALUES (
                    :player1_id,
                    :player2_id,
                    :player1_character,
                    :player2_character,
                    :player1_grid,
                    :player2_grid,
                    :turn,
                    :winner_id,
                    :status,
                    :data,
                    :room_name,
                    :started_at
                )
                RETURNING id";

        $stmt = self::getPdo()->prepare($sql);
        $success = $stmt->execute([
            ':player1_id'        => $player1Id,
            ':player2_id'        => $player2Id,
            ':player1_character' => $player1Character,
            ':player2_character' => $player2Character,
            ':player1_grid'      => self::encodeGrid($player1Grid ?? self::DEFAULT_GRID),
            ':player2_grid'      => self::encodeGrid($player2Grid ?? self::DEFAULT_GRID),
            ':turn'              => $turn,
            ':winner_id'         => $winnerId,
            ':status'            => $status,
            ':data'              => $data,
            ':room_name'         => $roomName,
            ':started_at'        => $startedAt,
        ]);

        if ($success) {
            $insertedId = $stmt->fetchColumn();
            return $insertedId !== false ? (int) $insertedId : false;
        }

        return false;
    }

    /**
     * Enregistre l'instance courante en base de données.
     * Si la partie n'a pas encore d'id, elle est insérée. Sinon, elle est mise à jour.
     *
     * @return bool True en cas de succès, False sinon
     */
    public function save(): bool
    {
        if ($this->id === null) {
            if ($this->player1Id === null) {
                return false;
            }

            $id = self::createBoard(
                $this->player1Id,
                $this->roomName,
                $this->player2Id,
                $this->status,
                $this->turn,
                $this->data,
                $this->winnerId,
                $this->player1Character,
                $this->player2Character,
                $this->player1Grid,
                $this->player2Grid,
                $this->startedAt
            );

            if ($id !== false) {
                $this->id = $id;
                return true;
            }

            return false;
        }

        return $this->update();
    }

    /**
     * Met à jour la partie courante en base de données avec les attributs de l'instance.
     *
     * @return bool True si la mise à jour a réussi
     */
    public function update(): bool
    {
        if ($this->id === null) {
            return false;
        }

        $sql = "UPDATE " . self::$table . "
                SET player1_id = :player1_id,
                    player2_id = :player2_id,
                    player1_character = :player1_character,
                    player2_character = :player2_character,
                    player1_grid = :player1_grid,
                    player2_grid = :player2_grid,
                    turn = :turn,
                    winner_id = :winner_id,
                    status = :status,
                    data = :data,
                    room_name = :room_name,
                    started_at = :started_at
                WHERE id = :id";

        $stmt = self::getPdo()->prepare($sql);
        return $stmt->execute([
            ':player1_id'        => $this->player1Id,
            ':player2_id'        => $this->player2Id,
            ':player1_character' => $this->player1Character,
            ':player2_character' => $this->player2Character,
            ':player1_grid'      => self::encodeGrid($this->player1Grid),
            ':player2_grid'      => self::encodeGrid($this->player2Grid),
            ':turn'              => $this->turn,
            ':winner_id'         => $this->winnerId,
            ':status'            => $this->status,
            ':data'              => $this->data,
            ':room_name'         => $this->roomName,
            ':started_at'        => $this->startedAt,
            ':id'                => $this->id,
        ]);
    }

    /**
     * Recherche une partie par son id et retourne une instance BoardModel.
     *
     * @param int $id L'identifiant de la partie
     * @return BoardModel|null L'objet BoardModel correspondant ou null si introuvable
     */
    public static function findById(int $id): ?self
    {
        $data = self::getBoardById($id);
        if (!$data) {
            return null;
        }

        return self::hydrate($data);
    }

    /**
     * Récupère une partie par son id sous forme de tableau associatif.
     *
     * @param int $id L'identifiant de la partie
     * @return array<string, mixed>|false Tableau associatif de la ligne ou false
     */
    public static function getBoardById(int $id): array|false
    {
        $sql = "SELECT id, player1_id, player2_id, player1_character, player2_character,
                       player1_grid, player2_grid, turn, winner_id, status, data, room_name, started_at
                FROM " . self::$table . "
                WHERE id = :id";

        $stmt = self::getPdo()->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Récupère la liste des parties en attente dans le lobby (où player2_id est vide).
     *
     * @return array<int, array<string, mixed>> Liste des salons disponibles
     */
    public static function getLobbyBoards(): array
    {
        $sql = "SELECT b.id, b.player1_id, b.player2_id, b.status, b.room_name, b.started_at, u.login AS player1_login
                FROM " . self::$table . " b
                LEFT JOIN users u ON b.player1_id = u.user_id
                WHERE b.status = :status AND b.player2_id IS NULL
                ORDER BY b.id DESC";

        $stmt = self::getPdo()->prepare($sql);
        $stmt->execute([':status' => self::STATUS_WAITING]);
        return $stmt->fetchAll();
    }

    /**
     * Permet à un utilisateur (Joueur 2) de rejoindre une partie en attente.
     * Utilise une transaction avec verrou FOR UPDATE pour éviter les race conditions.
     * Passe automatiquement le statut à 'picking', initialise turn au Joueur 1 et started_at.
     *
     * @param int $id L'identifiant de la partie
     * @param int $player2Id L'identifiant de l'utilisateur qui rejoint
     * @return bool True si la partie a été rejointe avec succès
     */
    public static function joinBoard(int $id, int $player2Id): bool
    {
        $pdo = self::getPdo();

        try {
            $pdo->beginTransaction();

            $selectSql = "SELECT id, player1_id, player2_id, status
                          FROM " . self::$table . "
                          WHERE id = :id
                          FOR UPDATE";
            $selectStmt = $pdo->prepare($selectSql);
            $selectStmt->execute([':id' => $id]);
            $board = $selectStmt->fetch();

            if (
                !$board
                || $board['player2_id'] !== null
                || $board['status'] !== self::STATUS_WAITING
                || (int) $board['player1_id'] === $player2Id
            ) {
                $pdo->rollBack();
                return false;
            }

            $updateSql = "UPDATE " . self::$table . "
                          SET player2_id = :player2_id,
                              status = :picking,
                              turn = :turn,
                              started_at = NOW()
                          WHERE id = :id";
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute([
                ':player2_id' => $player2Id,
                ':picking'    => self::STATUS_PICKING,
                ':turn'       => (int) $board['player1_id'],
                ':id'         => $id,
            ]);

            $pdo->commit();
            return $updateStmt->rowCount() > 0;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Crée une instance de BoardModel à partir d'un tableau associatif de données SQL.
     *
     * @param array<string, mixed> $row Données issues de la BDD
     * @return self
     */
    public static function hydrate(array $row): self
    {
        return new self(
            isset($row['player1_id']) ? (int) $row['player1_id'] : null,
            isset($row['player2_id']) ? (int) $row['player2_id'] : null,
            (string) ($row['status'] ?? self::STATUS_WAITING),
            isset($row['turn']) ? (int) $row['turn'] : null,
            isset($row['data']) ? (string) $row['data'] : null,
            isset($row['winner_id']) ? (int) $row['winner_id'] : null,
            isset($row['player1_character']) ? (int) $row['player1_character'] : null,
            isset($row['player2_character']) ? (int) $row['player2_character'] : null,
            self::decodeGrid($row['player1_grid'] ?? null),
            self::decodeGrid($row['player2_grid'] ?? null),
            isset($row['room_name']) ? (string) $row['room_name'] : null,
            isset($row['started_at']) ? (string) $row['started_at'] : null,
            isset($row['id']) ? (int) $row['id'] : null
        );
    }

    /**
     * Encode une grille PHP en JSON pour PostgreSQL JSONB.
     *
     * @param array<string, mixed> $grid
     */
    private static function encodeGrid(array $grid): string
    {
        $encoded = json_encode($grid);
        return $encoded !== false ? $encoded : '{"flipped_cards":[],"remaining_count":24}';
    }

    /**
     * Décode une colonne JSONB (chaîne JSON ou tableau) en tableau PHP.
     *
     * @param mixed $rawGrid
     * @return array<string, mixed>
     */
    private static function decodeGrid(mixed $rawGrid): array
    {
        if (is_array($rawGrid)) {
            return $rawGrid;
        }

        if (is_string($rawGrid) && $rawGrid !== '') {
            $decoded = json_decode($rawGrid, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return self::DEFAULT_GRID;
    }
}
