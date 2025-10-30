<?php
declare(strict_types=1);
namespace Entity;

use Database\MyPdo;
use Entity\Collection\GameCollection;
use PDO;

class Category {
    private ?int $id = null;

    private string $description = "";

    /**
     * Méthode qui renvoie l'ID de la catégorie.
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Méthode qui renvoie la description de la catégorie.
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Méthode qui renvoie tous les jeux qui sont de la catégorie choisie.
     * @param string|null $tri
     * @return Genre|false
     */
    public function getCategories(?string $tri)
    {
        return GameCollection::findByCategoryId($this->id,$tri);
    }

    /**
     * Méthode static qui renvoie les catégories qui sont du meme id que celui en paramètre.
     * @param $id
     * @return Category|false|object|\stdClass|null
     */
    public static function findCategoryById($id)
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
    SELECT id, description
    FROM category
    WHERE id = :id
SQL);

        $stmt->execute(['id' => $id]);
        return $stmt->fetchObject(Category::class);
    }


}