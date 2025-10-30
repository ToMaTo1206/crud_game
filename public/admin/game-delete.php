<?php
declare(strict_types=1);


use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;
use Entity\Game;

try {
    if (empty($_GET['gameId']) || !ctype_digit($_GET['gameId'])) {
        throw new ParameterException("Non");
    } else {
        $game = Game::findById((int)$_GET['gameId']);
        $game->delete();

        header('Location: /index.php');
    }


} catch (ParameterException) {
    http_response_code(400);
} catch (EntityNotFoundException) {
    http_response_code(404);
} catch (Exception) {
    http_response_code(500);
}

