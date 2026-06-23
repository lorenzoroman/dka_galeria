<?php

declare(strict_types=1);

// 1. FORZAR A PHP A MOSTRAR ERRORES (Solo para desarrollo)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/image_service.php'; // Asegúrate de que la ruta coincida

try {
    // 2. CAPTURA Y SANITIZACIÓN DEL ID (Si no hay ID o es inválido, forzamos un 0)
    $id = (int)($_GET['id'] ?? 0);

    if ($id <= 0) {
        throw new \InvalidArgumentException("El identificador de imagen proporcionado no es válido.");
    }

    // 3. CONSULTA AL SERVICIO
    $image = ImageService::getImageById($id);

    // 4. CONTROL DE HTTP 404 (Si el ID no existe en la base de datos)
    if ($image === null) {
        http_response_code(404);
        echo "<h1>404 - Imagen no encontrada</h1>";
        echo "<p>Lo sentimos, el recurso solicitado no existe en nuestro catálogo.</p>";
        echo "<a href='index.php'>Volver a la galería</a>";
        exit;
    }

} catch (\Throwable $e) {
    // REUTILIZAMOS TU EXCELENTE BLOQUE DE DEBBUGGING
    echo "<div style='background:#fee; color:#b11; padding:20px; border:1px solid #baa; font-family:sans-serif; margin:20px; border-radius:5px;'>";
    echo "<h2>❌ Error Crítico en Vista de Imagen</h2>";
    echo "<p><strong>Mensaje:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Archivo:</strong> " . htmlspecialchars($e->getFile()) . " (Línea " . $e->getLine() . ")</p>";
    echo "<pre style='background:#fff; padding:10px; border:1px solid #ddd; overflow-x:auto;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Imagen: <?= htmlspecialchars($image['filename']) ?> - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Estilos rápidos específicos para centrar el visor de imagen */
        .image-viewer { max-width: 900px; margin: 40px auto; text-align: center; }
        .image-viewer img { max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.15); }
        .meta-info { margin-top: 20px; color: #555; font-family: sans-serif; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

<div class="container image-viewer">
    <a href="index.php" class="btn-back">&larr; Volver al listado</a>
    
    <h1><?= htmlspecialchars($image['filename']) ?></h1>
    
    <!-- Renderizado de la imagen a tamaño completo -->
    <div class="full-image">
        <!-- Reutilizamos tu script thumb.php o cargas la ruta directa si la tienes -->
        <img src="thumb.php?id=<?= $image['id'] ?>" alt="<?= htmlspecialchars($image['filename']) ?>">
    </div>

    <div class="meta-info">
        <p><strong>Carpeta de origen:</strong> <?= htmlspecialchars($image['folder']) ?></p>
        <p><strong>Fecha de indexación:</strong> <?= htmlspecialchars($image['created_at'] ?? 'No disponible') ?></p>
    </div>
</div>

</body>
</html>
