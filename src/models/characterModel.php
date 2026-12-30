<?php

namespace src\models;

use core\Model;

/**
 * Modèle pour la gestion des personnages du jeu "Qui est-ce ?".
 */
class CharacterModel extends Model
{
    /**
     * Nom de la table en base de données.
     */
    protected static string $table = 'characters';

    /**
     * Identifiant unique du personnage.
     */
    private ?int $id = null;

    /**
     * Nom du personnage.
     */
    private string $name = '';

    /**
     * Chemin relatif vers l'image du personnage.
     */
    private string $imagePath = '';

    /**
     * Catégorie du personnage (ex. 'enseignant', 'etudiant').
     */
    private string $category = '';

    /**
     * Constructeur de CharacterModel.
     *
     * @param string $name Nom du personnage
     * @param string $imagePath Chemin vers l'image du personnage
     * @param string $category Catégorie du personnage
     * @param int|null $id Identifiant du personnage (null pour un nouveau personnage)
     */
    public function __construct(
        string $name = '',
        string $imagePath = '',
        string $category = '',
        ?int $id = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->imagePath = $imagePath;
        $this->category = $category;
    }

    // ==========================================
    // GETTERS & SETTERS
    // ==========================================

    /**
     * Retourne l'identifiant du personnage.
     * Note : Aucun setter car id est auto-généré par la base de données.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getImagePath(): string
    {
        return $this->imagePath;
    }

    public function setImagePath(string $imagePath): self
    {
        $this->imagePath = $imagePath;
        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): self
    {
        $this->category = $category;
        return $this;
    }

    // ==========================================
    // MÉTHODES DE PERSISTANCE (BDD)
    // ==========================================

    /**
     * Crée un nouveau personnage en base de données.
     *
     * @param string $name Nom du personnage
     * @param string $imagePath Chemin vers l'image
     * @param string $category Catégorie du personnage
     * @return int|false L'identifiant (id) du personnage créé, ou false en cas d'échec
     */
    public static function createCharacter(string $name, string $imagePath, string $category): int|false
    {
        $sql = "INSERT INTO " . self::$table . " (name, image_path, category)
                VALUES (:name, :image_path, :category)
                RETURNING id";

        $stmt = self::getPdo()->prepare($sql);
        $success = $stmt->execute([
            ':name'       => $name,
            ':image_path' => $imagePath,
            ':category'   => $category,
        ]);

        if ($success) {
            $insertedId = $stmt->fetchColumn();
            return $insertedId !== false ? (int) $insertedId : false;
        }

        return false;
    }

    /**
     * Enregistre l'instance courante en base de données.
     * Si le personnage n'a pas encore d'id, il est inséré. Sinon, il est mis à jour.
     *
     * @return bool True en cas de succès, False sinon
     */
    public function save(): bool
    {
        if ($this->id === null) {
            if ($this->name === '' || $this->imagePath === '' || $this->category === '') {
                return false;
            }

            $id = self::createCharacter($this->name, $this->imagePath, $this->category);

            if ($id !== false) {
                $this->id = $id;
                return true;
            }

            return false;
        }

        return $this->update();
    }

    /**
     * Met à jour le personnage courant en base de données avec les attributs de l'instance.
     *
     * @return bool True si la mise à jour a réussi
     */
    public function update(): bool
    {
        if ($this->id === null) {
            return false;
        }

        $sql = "UPDATE " . self::$table . "
                SET name = :name,
                    image_path = :image_path,
                    category = :category
                WHERE id = :id";

        $stmt = self::getPdo()->prepare($sql);
        return $stmt->execute([
            ':name'       => $this->name,
            ':image_path' => $this->imagePath,
            ':category'   => $this->category,
            ':id'         => $this->id,
        ]);
    }

    /**
     * Recherche un personnage par son id et retourne une instance CharacterModel.
     *
     * @param int $id L'identifiant du personnage
     * @return CharacterModel|null L'objet CharacterModel correspondant ou null si introuvable
     */
    public static function findById(int $id): ?self
    {
        $data = self::getCharacterById($id);
        if (!$data) {
            return null;
        }

        return self::hydrate($data);
    }

    /**
     * Récupère un personnage par son id sous forme de tableau associatif.
     *
     * @param int $id L'identifiant du personnage
     * @return array<string, mixed>|false Tableau associatif de la ligne ou false
     */
    public static function getCharacterById(int $id): array|false
    {
        $sql = "SELECT id, name, image_path, category
                FROM " . self::$table . "
                WHERE id = :id";

        $stmt = self::getPdo()->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Récupère tous les personnages sous forme de tableaux associatifs.
     *
     * @return array<int, array<string, mixed>> Liste des personnages
     */
    public static function getAllCharacters(): array
    {
        $sql = "SELECT id, name, image_path, category
                FROM " . self::$table . "
                ORDER BY id ASC";

        $stmt = self::getPdo()->query($sql);
        return $stmt ? $stmt->fetchAll() : [];
    }

    /**
     * Récupère les personnages d'une catégorie donnée sous forme de tableaux associatifs.
     *
     * @param string $category La catégorie recherchée
     * @return array<int, array<string, mixed>> Liste des personnages correspondants
     */
    public static function getCharactersByCategory(string $category): array
    {
        $sql = "SELECT id, name, image_path, category
                FROM " . self::$table . "
                WHERE category = :category
                ORDER BY id ASC";

        $stmt = self::getPdo()->prepare($sql);
        $stmt->execute([':category' => $category]);
        return $stmt->fetchAll();
    }

    /**
     * Récupère tous les personnages sous forme d'instances CharacterModel.
     *
     * @return array<int, self> Liste d'objets CharacterModel
     */
    public static function findAll(): array
    {
        $rows = self::getAllCharacters();
        return array_map(static fn (array $row): self => self::hydrate($row), $rows);
    }

    /**
     * Supprime un personnage par son identifiant.
     *
     * @param int $id L'identifiant du personnage
     * @return bool True si supprimé, False sinon
     */
    public static function deleteById(int $id): bool
    {
        $sql = "DELETE FROM " . self::$table . " WHERE id = :id";
        $stmt = self::getPdo()->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Crée une instance de CharacterModel à partir d'un tableau associatif de données SQL.
     *
     * @param array<string, mixed> $row Données issues de la BDD
     * @return self
     */
    public static function hydrate(array $row): self
    {
        return new self(
            (string) ($row['name'] ?? ''),
            (string) ($row['image_path'] ?? ''),
            (string) ($row['category'] ?? ''),
            isset($row['id']) ? (int) $row['id'] : null
        );
    }
}
