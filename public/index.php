<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Database\MyPdo;
use Entity\Collection\CategoryCollection;
use Entity\Collection\GameCollection;
use Entity\Collection\GenreCollection;
use Html\AppWebPage;
use Html\Form\GameForm;

$webPage = new AppWebPage();

$nom = "Jeux Vidéos";
$titre = $webPage->escapeString("{$nom}");
$webPage->setTitle($titre);
$webPage->appendToHead("<h1>$titre</h1>");

$webPage->appendCssUrl("css/style.css");

$webPage->appendMenu("<a href='newGame.php?tri=name' class='button'>Nouveaux Jeux</a>");
$webPage->appendMenu(
    <<<HTML
 <a href='admin/game-form.php'>Ajouter</a>

 HTML
);

$webPage->appendContent("<div class='list'>");
$webPage->appendContent("<div class='genre'>");
$webPage->appendContent("<h2>Genres</h2>");
foreach (GenreCollection::findAll() as $genre) {
    $webPage->appendContent("<p></p><a href= 'genre.php?genreId={$genre->getId()}&tri=name'>{$webPage->escapeString($genre->getDescription())}</a>");
}
$webPage->appendContent("</div>");

$webPage->appendContent("<div class='category'>");
$webPage->appendContent("<h2>Categories</h2>");
foreach (CategoryCollection::findAll() as $category) {
    $webPage->appendContent("<p></p><a href= 'category.php?categoryId={$category->getId()}&tri=name'>{$webPage->escapeString($category->getDescription())}</a>");
}


$webPage->appendContent("</div></div>");


echo $webPage->toHTML();



