<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/scanner.php';

set_time_limit(0);

echo '<pre>';

echo "=====================================\n";
echo "      DKA GALERIA - ESCANEO\n";
echo "=====================================\n\n";

/*
|--------------------------------------------------------------------------
| Verificaciones
|--------------------------------------------------------------------------
*/

$requiredFolders = [
    THUMB_DIR,
    __DIR__ . '/logs'
];

foreach ($requiredFolders as $folder) {

    if (!is_dir($folder)) {

        mkdir(
            $folder,
            0777,
            true
        );

        echo "Carpeta creada: {$folder}\n";
    }
}

if (!is_dir(IMAGE_ROOT)) {

    die(
        "ERROR: No existe IMAGE_ROOT:\n" .
        IMAGE_ROOT
    );
}

if (!file_exists(DB_FILE)) {

    die(
        "ERROR: No existe gallery.sqlite"
    );
}

echo "Directorio imágenes:\n";
echo IMAGE_ROOT . "\n\n";

echo "Base de datos:\n";
echo DB_FILE . "\n\n";

/*
|--------------------------------------------------------------------------
| Inicio
|--------------------------------------------------------------------------
*/

$start = microtime(true);

try {

    $scanner = new Scanner();

    $scanner->run();

} catch (Throwable $e) {

    echo "\n\nERROR:\n";
    echo $e->getMessage();

    file_put_contents(
        __DIR__ . '/logs/error.log',
        date('Y-m-d H:i:s')
        . ' - '
        . $e->getMessage()
        . PHP_EOL,
        FILE_APPEND
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| Estadísticas
|--------------------------------------------------------------------------
*/

$db = getDB();

$totalImages = (int)$db
    ->query(
        "SELECT COUNT(*) FROM images"
    )
    ->fetchColumn();

$totalSize = (int)$db
    ->query(
        "SELECT SUM(filesize) FROM images"
    )
    ->fetchColumn();

$elapsed =
    round(
        microtime(true) - $start,
        2
    );

echo "\n\n";
echo "=====================================\n";
echo "ESTADISTICAS\n";
echo "=====================================\n";

echo "Imágenes indexadas : {$totalImages}\n";

echo "Espacio ocupado    : "
    . formatBytes($totalSize)
    . "\n";

echo "Tiempo ejecución   : "
    . $elapsed
    . " segundos\n";

/*
|--------------------------------------------------------------------------
| Log
|--------------------------------------------------------------------------
*/

$log =
    "[" .
    date('Y-m-d H:i:s') .
    "] " .
    "Imágenes={$totalImages} | " .
    "Tiempo={$elapsed}s" .
    PHP_EOL;

file_put_contents(
    __DIR__ . '/logs/scan.log',
    $log,
    FILE_APPEND
);

echo "\nProceso completado.\n";

echo '</pre>';