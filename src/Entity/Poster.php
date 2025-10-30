<?php
declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;

class Poster
{
    private int $id;

    private string $jpeg;

    /**
     * Méthode qui renvoie l'id du poster.
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Méthode qui renvoie le jpeg du poster.
     * @return string
     */
    public function getJpeg(): string
    {
        return $this->jpeg;
    }

    /**
     * Méthode static qui retrouve le poster correspondant à l'id en paramètre.
     * @param int $id
     * @return Poster|false
     */
    public static function findById(int $id): Poster
    {
    $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
    SELECT id, jpeg
    FROM poster
    WHERE id = :id
SQL
        );

        $stmt->execute(['id' => $id]);
        $res = $stmt->fetchObject(Poster::class);
        if (false === $res) {
            throw new EntityNotFoundException("");
        }
        return $res;
    }


}