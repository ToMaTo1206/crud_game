<?php
declare(strict_types=1);

namespace Entity;


use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;
use PDO;
use PDOException;

class Game
{
    private ?int $id = null;

    private string $name;

    private int $releaseYear;

    private string $shortDescription;

    private ?int $price = 0;

    private ?int $windows = 0;

    private ?int $linux = 0;

    private ?int $mac = 0;

    private ?int $metacritic = null;

    private ?int $developerId = null;

    private ?int $posterId = null;

    /**
     * Méthode qui renvoie l'id du jeu.
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Méthode qui renvoie le nom du jeu.
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Méthode qui renvoie la date de sortie du jeu.
     * @return int
     */
    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }

    /**
     * Méthode qui renvoie la description du jeu.
     * @return string
     */
    public function getShortDescription(): string
    {
        return $this->shortDescription;
    }

    /**
     * Méthode qui renvoie si le jeu est supporté par windows.
     * @return int|null
     */
    public function getWindows(): ?int
    {
        return $this->windows;
    }

    /**
     * Méthode qui renvoie le prix du jeu en centimes.
     * @return int|null
     */
    public function getPrice(): ?int
    {
        return $this->price;
    }

    /**
     * Méthode qui renvoie si le jeu est supporté par linux.
     * @return int|null
     */
    public function getLinux(): ?int
    {
        return $this->linux;
    }

    /**
     * Méthode qui renvoie si le jeu est supporté par MacOs.
     * @return int|null
     */
    public function getMac(): ?int
    {
        return $this->mac;
    }

    /**
     * Méthode qui renvoie la note métacritic du jeu.
     * @return int|null
     */
    public function getMetacritic(): ?int
    {
        return $this->metacritic;
    }

    /**
     * Méthode qui renvoie l'id du développeur du jeu.
     * @return int|null
     */
    public function getDeveloperId(): ?int
    {
        return $this->developerId;
    }

    /**
     * Méthode qui renvoie l'id du poster du jeu.
     * @return int|null
     */
    public function getPosterId(): ?int
    {
        return $this->posterId;
    }

    /**
     * Méthode qui remplace l'id du jeu par l'id en paramètre.
     * @param int|null $id
     * @return $this
     */
    public function setId(?int $id): Game
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Méthode qui remplace l'id du poster du jeu par l'id du poster en paramètre.
     * @param int|null $posterId
     * @return $this
     */
    public function setPosterId(?int $posterId): Game
    {
        $this->posterId = $posterId;
        return $this;
    }

    /**
     * Méthode qui remplace l'id du développeur du jeu par l'id du développeur en paramètre.
     * @param int|null $developerId
     * @return $this
     */
    public function setDeveloperId(?int $developerId): Game
    {
        $this->developerId = $developerId;
        return $this;
    }

    /**
     * Méthode qui remplace la métacritique du jeu par celle en paramètre.
     * @param int|null $metacritic
     * @return $this
     */
    public function setMetacritic(?int $metacritic): Game
    {
        $this->metacritic = $metacritic;
        return $this;
    }

    public function setMac(?int $mac): Game
    {
        $this->mac = $mac;
        return $this;
    }

    public function setLinux(?int $linux): Game
    {
        $this->linux = $linux;
        return $this;
    }

    public function setWindows(?int $windows): Game
    {
        $this->windows = $windows;
        return $this;
    }

    /**
     * Méthode qui remplace la description du jeu par celle en paramètre.
     * @param string $shortDescription
     * @return $this
     */
    public function setShortDescription(string $shortDescription): Game
    {
        $this->shortDescription = $shortDescription;
        return $this;
    }

    /**
     * Méthode qui remplace le nom du jeu par celui en paramètre.
     * @param string $name
     * @return $this
     */
    public function setName(string $name): Game
    {
        $this->name = $name;
        return $this;
    }

    /**
     * Méthode qui remplace l'année de sortie du jeu par l'année en paramètre.
     * @param int $releaseYear
     * @return $this
     */
    public function setReleaseYear(int $releaseYear): Game
    {
        $this->releaseYear = $releaseYear;
        return $this;
    }

    /**
     * Méthode qui remplace le prix du jeu par celui en paramètre.
     * @param int|null $price
     * @return $this
     */
    public function setPrice(?int $price): Game
    {
        $this->price = $price;
        return $this;
    }



    /**
     * Permet de trouver le genre d'un jeu.
     * @param int|null $id
     * @return Genre
     */
    public static function findByGenreId(?int $id): Genre
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    SELECT *
    FROM genre
    WHERE id = :id
SQL
        );

        $stmt->execute(['id' => $id]);
        $genre = $stmt->fetchObject(Genre::class);
        if (false === $genre) {
            throw new EntityNotFoundException();
        }
        return $genre;
    }

    /**
     * Permet de d'afficher la Catégorie d'un jeu.
     * @param int|null $id
     * @return Category
     */
    public static function findByCategoryId(?int $id): Category
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    SELECT *
    FROM category
    WHERE id = :id
SQL
        );

        $stmt->execute(['id' => $id]);
        $category = $stmt->fetchObject(Category::class);
        if (false === $category) {
            throw new EntityNotFoundException();
        }
        return $category;
    }


    /**
     * Méthode static qui renvoie le jeu qui a le meme id que l'id en paramètre.
     * @param int|null $id
     * @return Game
     */
    public static function findById(?int $id): Game
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    SELECT *
    FROM game
    WHERE id = :id
SQL
        );

        $stmt->execute(['id' => $id]);
        $game = $stmt->fetchObject(Game::class);
        if (false === $game) {
            throw new EntityNotFoundException();
        }
        return $game;
    }

    /**
     * Méthode qui renvoie toutes les catégories du jeu.
     * @return array
     */
    public function getCategories(): array
    {
        $stmt = MyPdo::getInstance()->prepare(<<<'SQL'
    SELECT c.id,c.description
    FROM category c
        JOIN game_category gc ON c.id = gc.categoryId
        JOIN game ga ON ga.id = gc.gameId
    WHERE ga.id = :gameId;
SQL);

        $stmt->execute(['gameId' => $this->getId()]);
        $cat = $stmt->fetchAll(PDO::FETCH_CLASS, Category::class);
        return $cat;
    }

    /**
     * Méthode qui renvoie tous les genres du jeu.
     * @return array
     */
    public function getGenres(): array
    {
        $stmt = MyPdo::getInstance()->prepare(<<<'SQL'
    SELECT ge.id,ge.description
    FROM genre ge
        JOIN game_genre gg ON ge.id = gg.genreId
        JOIN game ga ON ga.id = gg.gameId
    WHERE ga.id = :gameId;
SQL);

        $stmt->execute(['gameId' => $this->getId()]);
        $genre = $stmt->fetchAll(PDO::FETCH_CLASS, Genre::class);
        return $genre;
    }




    /**
     * Méthode qui permet de supprimer un jeu.
     * @return $this
     */

    public function delete(): Game
    {

        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    DELETE 
    FROM game
    WHERE id = :id
SQL
        );
        $stmt->execute(['id' => $this->id]);

        $this->setId(null);

        return $this;
    }

    /**
     * Méthode qui modifie le jeu.
     * @return $this
     */
    public function update(): Game
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    UPDATE game
    SET name = :name, releaseYear = :releaseYear, shortDescription = :shortDescription, price = :price, windows = :windows, linux = :linux, mac = :mac, metacritic = :metacritic, developerId = :developerId
    WHERE id = :id
SQL
        );

        $stmt->execute([ 'name' => $this->name,  'releaseYear' => $this->releaseYear,  'shortDescription' => $this->shortDescription,  'price' => $this->price / 100,  'windows' => $this->windows,  'linux' => $this->linux,  'mac' => $this->mac,  'metacritic' => $this->metacritic,  'developerId' => $this->developerId, 'id' => $this->id,]);

        return $this;
    }

    /**
     * Méthode qui permet de creer un jeu.
     * @param int|null $id
     * @param string $name
     * @param int $releaseYear
     * @param string $shortDescription
     * @param int|null $price
     * @param int|null $windows
     * @param int|null $linux
     * @param int|null $mac
     * @param int|null $metacritic
     * @param int|null $developerId
     * @return Game
     */
    public static function create(?int $id = null, string $name, int $releaseYear, string $shortDescription, ?int $price = null, ?int $windows = null, ?int $linux = null, ?int $mac = null,?int $metacritic = null, ?int $developerId = null): Game
    {
        $game = new self();
        $game->setId($id)->setName($name)->setReleaseYear($releaseYear)->setShortDescription($shortDescription)->setPrice($price)->setWindows($windows)->setLinux($linux)->setMac($mac)->setMetacritic($metacritic)->setDeveloperId($developerId);

        return $game;
    }

    /**
     * Méthode qui permet d'insserer un jeu.
     * @return $this
     */
    public function insert(): Game
    {

        $this->setId((int) MyPDO::getInstance()->lastInsertId());

        $stmt = MyPDO::getInstance()->prepare(
            <<<SQL
INSERT INTO game (name, releaseYear, shortDescription, price, windows, linux, mac, metacritic, developerId)
VALUES (:name, :releaseYear, :shortDescription, :price, :windows, :linux, :mac, :metacritic, :developerId)
SQL
        );



        try {
            $stmt->execute(['name' => $this->getName(), 'releaseYear' => $this->getReleaseYear(), 'shortDescription' => $this->getShortDescription(), 'price' => $this->getPrice(), 'windows' => $this->getWindows(), 'linux' => $this->getLinux(), 'mac' => $this->getMac(), 'metacritic' => $this->getMetacritic(), 'developerId' => $this->getDeveloperId()]);
        } catch (PDOException $e) {
            echo "Erreur lors de l'insertion : " . $e->getMessage();
            exit;
        }



        return $this;
    }

    /**
     * Méthode qui permet de sauvegarder un jeu.
     * @return $this
     */
    public function save(): Game
    {
        return is_null($this->id) ? $this->insert() : $this->update();
    }


}