<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("HTTP/1.0 404 Not Found");
    echo "ID de imagen inválido.";
    exit;
}

try {
    $db = getDB();
    $stmt = $db->prepare("SELECT relative_path FROM images WHERE id = ?");
    $stmt->execute([$id]);
    $image = $stmt->fetch();

    if (!$image) {
        header("HTTP/1.0 404 Not Found");
        echo "La imagen con ID $id no existe en la base de datos.";
        exit;
    }

    $sourcePath = str_replace('\\', '/', realpath(IMAGE_ROOT) . '/' . $image['relative_path']);
    
    if (!file_exists($sourcePath)) {
        header("HTTP/1.0 404 Not Found");
        echo "El archivo físico no existe en la ruta calculada: " . htmlspecialchars($sourcePath);
        exit;
    }

    // ⚠️ DETECCIÓN INTELIGENTE: Si el motor gráfico GD está desactivado en el servidor Windows,
    // enviamos la imagen original directamente para saltarnos el error y que la web funcione.
    if (!function_exists('imagecreatefromjpeg')) {
        $info = @getimagesize($sourcePath);
        $mime = $info['mime'] ?? 'image/jpeg';
        header("Content-Type: $mime");
        readfile($sourcePath);
        exit;
    }

    // --- Si GD está activo, el servidor procesará las miniaturas normalmente ---
    $cacheName = md5($image['relative_path']) . '.jpg';
    $cachePath = str_replace('\\', '/', THUMB_DIR . '/' . $cacheName);

    if (file_exists($cachePath)) {
        header('Content-Type: image/jpeg');
        readfile($cachePath);
        exit;
    }

    if (!is_dir(THUMB_DIR)) {
        mkdir(THUMB_DIR, 0755, true);
    }

    $info = getimagesize($sourcePath);
    $mime = $info['mime'] ?? '';

    switch ($mime) {
        case 'image/jpeg': $srcImg = imagecreatefromjpeg($sourcePath); break;
        case 'image/png':  $srcImg = imagecreatefrompng($sourcePath); break;
        case 'image/gif':  $srcImg = imagecreatefromgif($sourcePath); break;
        case 'image/webp': $srcImg = imagecreatefromwebp($sourcePath); break;
        default: 
            header("HTTP/1.0 415 Unsupported Media Type");
            echo "Formato no soportado.";
            exit;
    }

    $oldW = imagesx($srcImg);
    $oldH = imagesy($srcImg);
    
    if ($oldW > $oldH) {
        $newW = THUMB_SIZE;
        $newH = (int)floor($oldH * (THUMB_SIZE / $oldW));
    } else {
        $newH = THUMB_SIZE;
        $newW = (int)floor($oldW * (THUMB_SIZE / $oldH));
    }

    $thumbImg = imagecreatetruecolor($newW, $newH);
    imagecopyresampled($thumbImg, $srcImg, 0, 0, 0, 0, $newW, $newH, $oldW, $oldH);

    header('Content-Type: image/jpeg');
    imagejpeg($thumbImg, $cachePath, THUMB_QUALITY);
    imagejpeg($thumbImg, null, THUMB_QUALITY);

    imagedestroy($srcImg);
    imagedestroy($thumbImg);

} catch (Throwable $e) {
    header("HTTP/1.0 500 Internal Server Error");
    echo "Error en thumb.php: " . htmlspecialchars($e->getMessage());
}
?>