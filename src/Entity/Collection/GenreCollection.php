<?php
declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Genre;
use PDO;

class GenreCollection
{
    /**
     * Méthode renvoie la liste de tous les genres existants, trié par description.
     * @return Genre[]|false
     */
    public static function findAll()
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    SELECT id, description
    FROM genre
    ORDER BY description
SQL
        );

        $stmt->execute();
        $liste = $stmt->fetchAll(PDO::FETCH_CLASS, Genre::class);
        return $liste;
    }

}