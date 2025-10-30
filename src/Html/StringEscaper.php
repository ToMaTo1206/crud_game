<?php

declare(strict_types=1);

namespace Html;

use Html\WebPage;

trait StringEscaper
{
    /**
     * Méthode qui permet d'éviter l'injection de code en supprimant les balises.
     * @param string $string
     * @return string
     */
    public function escapeString(?string $text): string
    {
        if ($text === null) {
            return "";
        }
        return htmlspecialchars($text);
    }

    /**
     * Méthode qui enlève les caractères spéciaux et les espaces au début et à la fin.
     * @param string|null $text
     * @return string
     */
    public function stripTagsAndTrim(?string $text): string
    {
        if ($text === null) {
            return "";
        }

        return trim(strip_tags($text));
    }

}
