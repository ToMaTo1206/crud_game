<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Entity\Developer;
use Entity\Game;
use Html\AppWebPage;

if (!isset($_GET["gameId"]) or !is_numeric($_GET["gameId"]) or ($_GET["gameId"] < 0)) {
    header('Location: index.php', true, 302);
    exit();
}


$gameId = ((int) $_GET["gameId"]);


try {

    $game = Game::findById($gameId);
    $webpage = new AppWebPage();
    $webpage->appendCssUrl("public/css/style.css");

    $name = $game->getName();
    $titre = $webpage->escapeString("{$name}");
    $webpage->appendToHead("<h1>Jeux Vidéo - $titre</h1>");

    $devId = $game->getDeveloperId();
    $dev = Developer::findDevById($devId);

    $categoryList = $game->getCategories();
    $genreList = $game->getGenres();

    $webpage->appendMenu(
        <<<HTML
<a href='admin/game-update.php?gameId={$gameId}'>Modifier</a>
<a href='admin/game-delete.php?gameId={$gameId}'>Supprimer</a>
<a href="index.php">
    <button type="button">Accueil</button>
</a>

HTML
    );


    if (!$game->getPosterId()) {
        $poster = <<<HTML
<img class="game__poster" src='image/default.png'>
HTML;
    } else {
        $poster = <<<HTML
<img class="game__poster" src="poster.php?posterId={$game->getPosterId()}">
HTML;


    }

    $webpage->appendContent(
        "
<div class='game__all'>
    <section class='top'>
    <section class='left'>
        {$poster}
    <div class='game__os__annee'>
        <div class='game__os'>
"
    );

    if ($game->getWindows() == 1) {
        $webpage->appendContent("<img src='image/windows.png' alt=windows height=50 width=50>");
    }
    if ($game->getLinux() == 1) {
        $webpage->appendContent("<img src='image/linux.png' alt=linux height=50 width=50>");
    }
    if ($game->getMac() == 1) {
        $webpage->appendContent("<img src='image/mac.png' alt=mac height=50 width=50>");

    }

    $nameDev = '';
    if ($devId === null) {
        $nameDev = "Aucun Dev";
    } else {
        $nameDev = "Developpé par : " . $dev->getName();
    }


    $webpage->appendContent(<<<HTML
        </div>
        <span class='game__annee'>{$game->getReleaseYear()}</span>
        </div><span class='game__dev'>{$nameDev}</span>
       </section>
HTML);

    $meta = $game->getMetacritic();

    if ($meta === null) {
        $metacritic = "Pas encore noté";
    } else {
        $metacritic = $game->getMetacritic() . "/100";
    }

    $price = $game->getPrice();
    if ($price == null){
        $gamePrice= "Gratuit";
    } else {
        $gamePrice = $game->getPrice()/100 . "€";
    }

    $webpage->appendContent("
    <section class='right'>
    <div class='game_desc'>
        <div class='game__price__note'>
            <span class='game__note'>Note : {$metacritic}</span>
            <span class='game__price'>{$gamePrice}</span>
        </div>
        <span class='shortDescription'><p>Description :</p>{$webpage->escapeString($game->getShortDescription())}</span>
    </div>
    </section>
    </section>");


    $webpage->appendContent(
        "<section class='liens'>
                    <div class='listGenres'>
                    <p>Genres :</p>"
);




    foreach ($genreList as $genre) {
        $webpage->appendContent(
            <<<HTML
        <a class="genre__name" href="genre.php?genreId={$genre->getId()}&tri=name">{$webpage->escapeString($genre->getDescription())}</a>
HTML
        );

    }
    $webpage->appendContent("</div>
                                     <div class='listCategories'>
                                        <p>Catégories :</p>");

    foreach ($categoryList as $cat) {
        $webpage->appendContent(
            <<<HTML
        <a class="category__name" href="category.php?categoryId={$cat->getId()}&tri=name">{$webpage->escapeString($cat->getDescription())}</a>
HTML
        );


    }
    $webpage->appendContent(
        "</section></div>"
    );



    echo $webpage->toHTML();

} catch (\Entity\Exception\EntityNotFoundException $e) {
    http_response_code(404);

}
