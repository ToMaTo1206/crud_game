<?php

namespace Html;

class WebPage
{
    use StringEscaper;
    public $escapeString;

    private string $head = '';

    private string $title = '';

    private string $body = '';

    /**
     * Constructeur.
     *
     * @param string $title Titre de la page
     */
    public function __construct(string $title = '')
    {
        $this->setTitle($title);
    }

    /**
     * Retourner le contenu de $this->head.
     */
    public function getHead(): string
    {
        return $this->head;
    }

    /**
     * Retourner le contenu de $this->title.
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Affecter le titre de la page.
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /**
     * Retourner le contenu de $this->body.
     */
    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * Ajouter un contenu dans $this->head.
     *
     * @param string $content
     */
    public function appendToHead(string $content): void
    {
        $this->head .= $content;
    }

    /**
     * Ajouter un contenu CSS dans $this->head.
     *
     * @param string $css
     */
    public function appendCss(string $css): void
    {
        $this->appendToHead(
            <<<HTML
    <style>
    {$css}
    </style>

HTML
        );
    }

    /**
     * Ajouter l'URL d'un script CSS dans $this->head.
     *
     * @param string $url
     */
    public function appendCssUrl(string $url): void
    {
        $this->appendToHead(
            <<<HTML
    <link rel="stylesheet" href="{$url}">

HTML
        );
    }

    /**
     * Ajouter un contenu JavaScript dans $this->head.
     *
     * @param string $js
     */
    public function appendJs(string $js): void
    {
        $this->appendToHead(
            <<<HTML
    <script>
    {$js}
    </script>

HTML
        );
    }

    /**
     * Ajouter l'URL d'un script JavaScript dans $this->head.
     *
     * @param string $url
     */
    public function appendJsUrl(string $url): void
    {
        $this->appendToHead(
            <<<HTML
    <script src="{$url}"></script>

HTML
        );
    }

    /**
     * Ajouter un contenu dans $this->body.
     *
     * @param string $content
     */
    public function appendContent(string $content): void
    {
        $this->body .= $content;
    }

    /**
     * Produire la page Web complète.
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
        <title>{$this->getTitle()}</title>
{$this->getHead()}
    </head>
    <body>
{$this->getBody()}
        <div id="lastmodified">Dernière modification : {$lastModification}</div>
    </body>
</html>
HTML;
    }



    /**
     *  Donner la date et l'heure de la dernière modification du script principal.
     *
     * @return string
     */
    public static function getLastModification(): string
    {
        $date = new \DateTime();
        $date->setTimestamp(getlastmod());

        return $date->format('d/m/Y - H:i:s');
    }
}
