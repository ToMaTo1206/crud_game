<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;

class Developer
{
    private int $id;
    private string $name;

    /**
     * Méthode renvoyant l'id du développeur.
     * @return int
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Méthode renvoyant le nom du développeur.
     * @return string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * Méthode qui permet de retrouver le développeur grace a l'id.
     * @param $id
     * @return Developer|false
     */
    public static function findDevById($id): Developer|false
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<'SQL'
        SELECT id, name
        FROM developer
        WHERE id = :id
SQL
        );
        $stmt->execute(['id' => $id]);
        $res = $stmt->fetchObject(Developer::class);

        return $res;
    }
}
