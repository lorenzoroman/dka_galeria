<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/image_service.php';

$id = (int)($_GET['id'] ?? 0);

$image =
    ImageService::getImageById(
        $id
    );

if (!$image) {

    http_response_code(404);

    exit('Imagen no encontrada');
}

$file = $image['path'];

if (!file_exists($file)) {

    http_response_code(404);

    exit('Archivo no encontrado');
}

$finfo =
    finfo_open(
        FILEINFO_MIME_TYPE
    );

$mime =
    finfo_file(
        $finfo,
        $file
    );

header(
    'Content-Type: ' . $mime
);

header(
    'Content-Length: ' .
    filesize($file)
);

readfile($file);