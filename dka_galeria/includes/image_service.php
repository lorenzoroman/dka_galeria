<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';

class ImageService
{
    public static function getImageById(
        int $id
    ): ?array {

        $db = getDB();

        $stmt = $db->prepare(
            "
            SELECT *
            FROM images
            WHERE id = ?
            "
        );

        $stmt->execute([$id]);

        $image = $stmt->fetch();

        return $image ?: null;
    }
}