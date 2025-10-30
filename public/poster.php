<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;
use Entity\Poster;

try {
    if (!isset($_GET["posterId"]) or !is_numeric($_GET["posterId"]) or ($_GET["posterId"] < 0)) {
        throw new ParameterException("");
    }

    header("Content-Type: image/jpeg");

    $coverId = intval($_GET["posterId"]);
    $cover = Poster::findById($coverId);


    echo $cover->getJpeg();







} catch (ParameterException) {
    http_response_code(400);
} catch (EntityNotFoundException) {
    http_response_code(404);
} catch (Exception) {
    http_response_code(500);
}
