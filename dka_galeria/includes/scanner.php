<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/thumbnail.php';

class Scanner
{
    private PDO $db;

    private array $allowed = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp'
    ];

    public function __construct()
    {
        $this->db = getDB();
    }

    public function run(): void
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(
                IMAGE_ROOT,
                FilesystemIterator::SKIP_DOTS
            )
        );

        $total = 0;

        foreach ($iterator as $file) {

            if (!$file->isFile()) {
                continue;
            }

            $extension = strtolower(
                $file->getExtension()
            );

            if (!in_array(
                $extension,
                $this->allowed
            )) {
                continue;
            }

            $this->processImage(
                $file->getPathname()
            );

            $total++;
        }

        echo "Imágenes procesadas: {$total}";
    }

    private function processImage(
        string $imagePath
    ): void {

        $filename = basename(
            $imagePath
        );

        $folder = str_replace(
            IMAGE_ROOT,
            '',
            dirname($imagePath)
        );

        $modified = filemtime(
            $imagePath
        );

        $filesize = filesize(
            $imagePath
        );

        [$width, $height] =
            getimagesize($imagePath);

        $thumbName =
            Thumbnail::getHash(
                $imagePath
            ) . '.webp';

        $thumbPath =
            THUMB_DIR . '/' . $thumbName;

        $stmt = $this->db->prepare(
            "SELECT modified
             FROM images
             WHERE path = ?"
        );

        $stmt->execute([
            $imagePath
        ]);

        $existing =
            $stmt->fetch();

        if (
            !$existing ||
            (int)$existing['modified']
            !== $modified
        ) {

            if (
                !file_exists($thumbPath)
            ) {

                Thumbnail::create(
                    $imagePath,
                    $thumbPath
                );
            }

            $insert =
                $this->db->prepare(
                "
                INSERT OR REPLACE INTO images
                (
                    path,
                    thumb,
                    filename,
                    folder,
                    filesize,
                    modified,
                    width,
                    height
                )
                VALUES
                (
                    ?,?,?,?,?,?,?,?
                )
                "
            );

            $insert->execute([
                $imagePath,
                $thumbName,
                $filename,
                $folder,
                $filesize,
                $modified,
                $width,
                $height
            ]);
        }
    }
}