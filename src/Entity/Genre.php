<?php
declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Collection\GameCollection;
use Entity\Exception\EntityNotFoundException;

class Genre
{
    private ?int $id = null;

    private string $description = "";

    /**
     * Renvoie l'id du genre
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Renvoie la description d'un genre
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Méthode static qui renvoie les genres qui sont du meme id que celui en paramètre.
     * @param int|null $genreId
     * @return Genre|object|\stdClass|null
     */
    public static function findByGenreId(?int $genreId)
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    SELECT id,description
    FROM genre
    WHERE id = :genreId
SQL);
        $stmt->execute(['genreId' => $genreId]);
        $genre = $stmt->fetchObject(Genre::class);
        if (false === $genre) {
            throw new EntityNotFoundException();
        }
        return $genre;
    }

    /**
     * Méthode qui renvoie tous les jeux qui sont du genre choisie.
     * @param $tri
     * @return Genre|false
     */
    public function getGenres($tri)
    {
        return GameCollection::findByGenreId($this->id,$tri);
    }


}