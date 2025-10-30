<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Entity\Game;
use Entity\Genre;
use Html\AppWebPage;
use Entity\Exception\EntityNotFoundException;

if (!isset($_GET['genreId']) or !is_numeric($_GET['genreId']) or $_GET['genreId'] < 0 and ($_GET['tri'] != "name" or $_GET['tri'] != "releaseYear" or !isset($_GET['tri']))) {
    header('location: index.php', true, 302);
    exit();
}


if ($_GET['tri'] != 'name' and $_GET['tri'] != 'releaseYear')  {
    header('Location: index.php', true, 302);
    exit();
}



$genreId = intval($_GET['genreId']);
$tri = ((string) $_GET['tri']);


try {
    $genre = Genre::findByGenreId($genreId);


    $AppWebPage = new AppWebPage();
    $AppWebPage->appendCssUrl("/css/style.css");


    $triListe = (<<<HTML
        <form action="genre.php" method="get">
        <input type="text" hidden name="genreId" value="{$genre->getId()}" checked>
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
HTML);
    $AppWebPage->appendMenu(
        <<<HTML
<a href="index.php">
    <button type="button">Accueil</button>
</a>
$triListe
HTML);
    $desc = $genre->getDescription();

    if (!$desc){
        http_response_code($response_code = 404);
    }

    $titre = $AppWebPage->escapeString($desc);
    $AppWebPage->setTitle("Jeux vidéos : {$titre}");
    $AppWebPage->appendToHead("<h1>Jeux vidéos : {$titre}</h1>");

    $listeGame = $genre->getGenres($tri);


    $AppWebPage->appendContent("<div class='list gamelist'>"."\n");

    foreach ($listeGame as $game) {
        $AppWebPage->appendContent(
            <<<HTML
<a class="game" href="game.php?gameId={$game->getId()}">
    <span class="game__poster"> <img src="poster.php?posterId={$game->getPosterId()}"></span>
    <div class="game_genre">
        <span class="game__name">{$AppWebPage->escapeString($game->getName())} ({$game->getReleaseYear()})</span>
        <span class="game__shortDescription">{$AppWebPage->escapeString($game->getShortDescription())}</span>
    </div>
</a>
HTML
        );

    }
    $AppWebPage->appendContent("</div>");

    echo $AppWebPage->toHTML();

} catch (EntityNotFoundException $e){
    http_response_code(404);
}