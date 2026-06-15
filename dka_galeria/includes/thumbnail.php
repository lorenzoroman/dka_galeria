<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

class Thumbnail
{
    public static function create(
        string $sourceFile,
        string $thumbFile
    ): bool {

        try {

            if (!extension_loaded('imagick')) {
                throw new Exception(
                    'La extensión Imagick no está instalada.'
                );
            }

            $img = new Imagick($sourceFile);

            $img->setBackgroundColor('white');

            $img->thumbnailImage(
                THUMB_SIZE,
                THUMB_SIZE,
                true,
                true
            );

            $img->setImageFormat('webp');

            $img->setImageCompressionQuality(
                THUMB_QUALITY
            );

            $img->writeImage($thumbFile);

            $img->clear();
            $img->destroy();

            return true;

        } catch (Throwable $e) {

            error_log(
                $e->getMessage()
            );

            return false;
        }
    }

    public static function getHash(
        string $file
    ): string {

        return md5($file);
    }
}