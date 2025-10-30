<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Entity\Category;
use Entity\Collection\GameCollection;
use Html\AppWebPage;

if (!isset($_GET["categoryId"]) or !is_numeric($_GET["categoryId"]) or ($_GET["categoryId"] < 0) and ($_GET['tri'] != "name" or $_GET['tri'] != "releaseYear"))  {
    header('Location: index.php', true, 302);
    exit();
}

if ($_GET['tri'] != 'name' and $_GET['tri'] != 'releaseYear')  {
    header('Location: index.php', true, 302);
    exit();
}


$categoryId = ((int) $_GET["categoryId"]);
$tri = ((string) $_GET['tri']);

try {



    $cat = Category::findCategoryById($categoryId);

    $webpage = new AppWebPage();
    $webpage->appendCssUrl("public/css/style.css");


    $name = $cat->getDescription();

    $titre = $webpage->escapeString("{$name}");

    $triListe = <<<HTML
        <form action="category.php" method="get">
        <input type="text" hidden name="categoryId" value="{$cat->getId()}" checked>
        <label>
        <input type="radio" name="tri" value="name" checked>
        Nom
</label>
<label>
<input type="radio" name="tri"  value="releaseYear">
Date de sortie
</label>
<button type="submit" value="name">Choisir tri</button>
</form>
HTML;

    $webpage->appendMenu(
        <<<HTML
<a href="index.php">
    <button type="button">Accueil</button>
</a>
$triListe
HTML);

    $webpage->appendToHead("<h1>Jeux Vidéo : $titre</h1>");

    $gameList = $cat->getCategories($tri);

    $webpage->appendContent("<div class='list gamelist'>");
    $lig = '';
    foreach ($gameList as $game) {
        $webpage->appendContent(
            <<<HTML
<a class="game" href="game.php?gameId={$game->getId()}">
    <span class="game__poster"> <img src="poster.php?posterId={$game->getPosterId()}"></span>
    <div class="game_category">
        <span class="album__name">{$webpage->escapeString($game->getName())}</span>
        <span class="album__shortDescription">{$webpage->escapeString($game->getShortDescription())}</span>
    </div>
</a>
HTML
        );


    }
    $webpage -> appendContent($lig);
    $webpage->appendContent("</div>");

    echo $webpage->toHTML();

} catch (\Entity\Exception\EntityNotFoundException $e) {
    http_response_code(404);

}










