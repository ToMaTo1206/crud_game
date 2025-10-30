<?php
declare(strict_types=1);

use Entity\Exception\ParameterException;
use Html\Form\GameForm;

try {
    if (empty($_POST['name']) || !isset($_POST['releaseYear']) || !is_numeric($_POST['releaseYear']) || empty($_POST['shortDescription'])) {
        throw new ParameterException("Champs requis manquants ou invalides.");
    } else {
        $form = new GameForm();

        $form->setEntityFromQueryString();

        $form->getGame()->save();



        header('Location: /index.php');
        exit;
    }


} catch (ParameterException) {
    http_response_code(400);
} catch (Exception) {
    http_response_code(500);
}
