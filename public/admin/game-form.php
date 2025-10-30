<?php
declare(strict_types=1);

use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;
use Entity\Game;
use Html\AppWebPage;
use Html\Form\GameForm;

try {
    $webPage = new AppWebPage();
    $game = null;

    if (isset($_GET['gameId'])) {
        $gameId = (int) $_GET['gameId'];
        if (!is_numeric($_GET['gameId']) || $gameId < 0) {
            throw new ParameterException("ID invalide");
        }
        $game = Game::findById($gameId);
    }

    $h1 = "<h1>Formulaire</h1>";

    $webPage->appendToHead($h1);
    $webPage->appendMenu(
        <<<HTML
<a href="/index.php">
    <button type="button">Accueil</button>
</a>
HTML
    );

    $form = new GameForm($game);
    $webPage->appendContent($form->getHtmlForm("game-save.php"));
    echo $webPage->ToHTML();

} catch (ParameterException $e) {
    http_response_code(400);
} catch (EntityNotFoundException $e) {
    http_response_code(404);
} catch (Exception $e) {
    http_response_code(500);
}

