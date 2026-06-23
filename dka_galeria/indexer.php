<?php
declare(strict_types=1);

set_time_limit(0);
ini_set('memory_limit', '512M');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';

try {
    $db = getDB();

    $db->exec("CREATE TABLE IF NOT EXISTS images (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        filename TEXT NOT NULL,
        folder TEXT NOT NULL,
        relative_path TEXT NOT NULL UNIQUE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    if (!is_dir(IMAGE_ROOT)) {
        throw new Exception("La carpeta de origen '" . IMAGE_ROOT . "' no existe. Verifica la ruta en config.php.");
    }

    // Forzamos a obtener la ruta absoluta real del servidor Windows con barras unificadas '/'
    $absoluteRoot = str_replace('\\', '/', realpath(IMAGE_ROOT));

    $directory = new RecursiveDirectoryIterator($absoluteRoot, RecursiveDirectoryIterator::SKIP_DOTS);
    $iterator = new RecursiveIteratorIterator($directory);
    
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'ogg', 'mov'];
    $discoveredImages = [];

    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $ext = strtolower($file->getExtension());
            if (in_array($ext, $allowedExtensions)) {
                
                $fullPathClean = str_replace('\\', '/', $file->getRealPath());
                
                // Extraemos la ruta relativa restando de forma exacta la raíz absoluta
                $relativePath = ltrim(str_replace($absoluteRoot, '', $fullPathClean), '/');
                
                // Detectamos la subcarpeta inmediata
                $pathParts = explode('/', $relativePath);
                $folderName = (count($pathParts) > 1) ? $pathParts[0] : 'Raíz';

                $discoveredImages[] = [
                    'filename' => $file->getFilename(),
                    'folder' => $folderName,
                    'relative_path' => $relativePath
                ];
            }
        }
    }

    $db->beginTransaction();
    $db->exec("DELETE FROM images");

    $stmt = $db->prepare("INSERT OR IGNORE INTO images (filename, folder, relative_path) VALUES (?, ?, ?)");

    foreach ($discoveredImages as $img) {
        $stmt->execute([$img['filename'], $img['folder'], $img['relative_path']]);
    }

    $db->commit();

    echo "<h1>Indexación Completada con Éxito</h1>";
    echo "<p>Se han guardado <strong>" . count($discoveredImages) . "</strong> imágenes con rutas relativas correctas.</p>";
    echo "<a href='index.php'>Volver a la Galería</a>";

} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    echo "<h1>Error en la Indexación</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
}