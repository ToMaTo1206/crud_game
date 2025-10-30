<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Html\AppWebPage;

if ($_GET['tri'] != 'name' and $_GET['tri'] != 'releaseYear')  {
    header('Location: index.php', true, 302);
    exit();
}


$tri = ((string) $_GET['tri']);

try {


    $webpage = new AppWebPage();
    $webpage->appendCssUrl("public/css/style.css");


    $name = "<h1>Nouveau Jeu</h1>";

    $titre = $webpage->escapeString("{$name}");

    $webpage->appendMenu(
        <<<HTML
<a href="index.php">
    <button type="button">Accueil</button>
</a>

HTML);
    $webpage->appendMenu(
        <<<HTML
 <a href='admin/game-form.php'>Ajouter</a>

 HTML
    );

    $webpage->appendToHead("<h1>{$name}</h1>");

    $gameList = \Entity\Collection\GameCollection::findNewGame($tri);

    $webpage->appendContent("<div class='list gamelist'>");
    $lig = '';
    foreach ($gameList as $game) {
        $webpage->appendContent(
            <<<HTML
<a class="game" href="game.php?gameId={$game->getId()}">
    <span class="game__poster"><img class="game__poster" src='image/default.png'></span>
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