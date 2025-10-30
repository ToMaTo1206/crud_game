<?php

declare(strict_types=1);

namespace Html;

class AppWebPage extends WebPage
{

    private string $menu = '';
    public function __construct(string $title = '')
    {
        parent::__construct($title);
    }


    /**
     * Méthode qui renvoie le menu.
     * @return string
     */
    public function getMenu(): string
    {
        return $this->menu;
    }

    /**
     * Méthode qui ajoute un menu au html.
     * @param string $html
     * @return void
     */
    public function appendMenu(string $html): void
    {
        $this->menu .= $html;
    }

    /**
     * Méthode retourne en html.
     * @return string
     */
    public function toHTML(): string
    {
        $lastModification = self::getLastModification();

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="stylesheet" href="/css/style.css">
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <title>{$this->getTitle()}</title>
    </head>
    <body>
        <div class="header">
           {$this->getHead()}
        </div>
        <div class="menu">
            {$this->getMenu()}
        </div>
        <div class="content contentForm">
            {$this->getBody()}
        </div> 
    </body>
    <footer class="footer">
        <div id="lastmodified">Dernière modification : {$lastModification}</div>
    </footer>
</html>
HTML;
    }

}
