<?php
declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Game;
use Entity\Genre;
use PDO;

class GameCollection
{

    /**
     * Méthode qui renvoie les jeux qui sont de l'id de la catégorie en paramètre et trié selon la valeur de tri en paramètre, donc soit name soit releaseYear.
     * @return Genre|false
     */
    public static function findByCategoryId(?int $categoryId,string $tri)
    {


            $stmt = MyPDO::getInstance()->prepare(
                <<<SQL
    SELECT g.id, g.name, g.releaseYear, g.shortDescription, 
           g.price, g.windows, g.linux, g.mac,
           g.metacritic, g.developerId, g.posterId
    FROM game g
        JOIN game_category gc ON g.id = gc.gameId
        JOIN category c ON gc.categoryId = c.id
    WHERE c.id = :categoryId
    ORDER BY $tri;
SQL
            );




        $stmt->execute(['categoryId' => $categoryId]);
        $liste = $stmt->fetchAll(PDO::FETCH_CLASS, Game::class);
        return $liste;

    }



    /**
     * Méthode qui renvoie les jeux qui sont de l'id du genre en paramètre et trié selon la valeur de tri en paramètre, donc soit name soit releaseYear.
     * @return Genre|false
     */
    public static function findByGenreId(?int $genreId,string $tri)
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<SQL
    SELECT g.id, g.name, g.releaseYear, g.shortDescription, 
           g.price, g.windows, g.linux, g.mac,
           g.metacritic, g.developerId, g.posterId
    FROM game g
        JOIN game_genre gg ON g.id = gg.gameId
        JOIN genre ge ON gg.genreId = ge.id
    WHERE ge.id = :genreId
    ORDER BY $tri;
SQL);

        $stmt->execute(['genreId' => $genreId]);
        $liste = $stmt->fetchAll(PDO::FETCH_CLASS, Game::class);
        return $liste;

    }

    public static function findNewGame(string $tri)
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<SQL
SELECT g.id, g.name, g.releaseYear, g.shortDescription, 
       g.price, g.windows, g.linux, g.mac,
       g.metacritic, g.developerId, g.posterId
FROM game g
    LEFT JOIN game_genre gg ON g.id = gg.gameId
    LEFT JOIN game_category gc ON g.id = gc.gameId
WHERE gg.gameId IS NULL AND gc.gameId IS NULL
ORDER BY $tri
SQL
        );

        $stmt->execute([]);
        $liste = $stmt->fetchAll(PDO::FETCH_CLASS, Game::class);
        return $liste;

    }



}