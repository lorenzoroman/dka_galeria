<?php

declare(strict_types=1);

$id = (int)($_GET['id'] ?? 0);

require_once __DIR__ .
'/includes/image_service.php';

$image =
    ImageService::getImageById(
        $id
    );

if (!$image) {

    http_response_code(404);

    exit;
}

$file =
    __DIR__
    . '/cache/thumbs/'
    . $image['thumb'];

if (!file_exists($file)) {

    http_response_code(404);

    exit;
}

header('Content-Type: image/webp');

readfile($file);