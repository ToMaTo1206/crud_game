<?php
declare(strict_types=1);
namespace Entity\Collection;

use Entity\Category;
use PDO;
use Database\MyPdo;

class CategoryCollection {

    /**
     * Méthode renvoie la liste de toutes les catégories existantes, trié par description.
     * @return Category[]
     */
    public static function findAll(): array
    {
        $stmt = MyPdo::getInstance()->prepare(<<<'SQL'
    SELECT id, description
    FROM category
    ORDER BY description
SQL);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, Category::class);
    }

}