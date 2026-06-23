<?php

declare(strict_types=1);

// 1. FORZAR A PHP A MOSTRAR EL ERROR OCULTO
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/gallery.php';

try {
    $gallery = new Gallery();

    $page = max(1, (int)($_GET['page'] ?? 1));
    $search = trim($_GET['search'] ?? '');
    $folder = trim($_GET['folder'] ?? '');

    $total = $gallery->getTotal($search, $folder);
    $itemsPerPage = defined('ITEMS_PER_PAGE') ? ITEMS_PER_PAGE : 100;   
    $pages = max(1, (int)ceil($total / $itemsPerPage));
	
	$images = $gallery->getImages($page, $search, $folder);
  
    $folders = $gallery->getFolders();

} catch (\Throwable $e) {
    // 2. CAPTURAR EL ERROR ANTES DE QUE DEJE LA PANTALLA EN BLANCO
    echo "<div style='background:#fee; color:#b11; padding:20px; border:1px solid #baa; font-family:sans-serif; margin:20px; border-radius:5px;'>";
    echo "<h2>❌ Error Crítico Detectado en la Galería</h2>";
    echo "<p><strong>Mensaje:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Archivo:</strong> " . htmlspecialchars($e->getFile()) . " (Línea " . $e->getLine() . ")</p>";
    echo "<h3>Rastro del problema:</h3>";
    echo "<pre style='background:#fff; padding:10px; border:1px solid #ddd; overflow-x:auto;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
    exit; // Detenemos la carga para que analices el error
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= APP_NAME ?></title>
    <!-- El CSS se queda en el head de forma correcta y con Cache Busting activo -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>

<div class="container">
    
    <!-- 🏢 SECCIÓN DEL LOGOTIPO CORRECTAMENTE POSICIONADA DENTRO DEL BODY -->
    <header class="header-brand">
        <a href="index.php" class="logo-link">
            <!-- Asegúrate de colocar tu logo real en assets/img/logo.png -->
            <img src="assets/img/logo-dreams.svg" alt="Logotipo <?= APP_NAME ?>" class="brand-logo">
            <span class="brand-name"><?= APP_NAME ?></span>
        </a>
    </header>

    <form method="get" class="search-form">
        <input type="text" name="search" placeholder="Buscar imagen..." value="<?= htmlspecialchars($search) ?>">
        
        <select name="folder">
            <option value="">Todas las carpetas</option>
            <?php foreach ($folders as $f): ?>
                <option value="<?= htmlspecialchars($f['folder']) ?>" <?= $folder === $f['folder'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($f['folder']) ?> (<?= $f['total'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit">Buscar</button>
    </form>

    <div class="gallery">
        <?php if (empty($images)): ?>
            <p style="grid-column: 1/-1; text-align: center; padding: 40px; color: #666;">
                No se encontraron imágenes en la base de datos.<br>
                Asegúrate de ejecutar el archivo <strong>indexer.php</strong> en tu navegador para escanear la carpeta.
            </p>
        <?php else: ?>
            <?php foreach ($images as $img): ?>
                <div class="card">
                    <a href="image.php?id=<?= $img['id'] ?>" target="_blank">
                        <img loading="lazy" src="thumb.php?id=<?= $img['id'] ?>" alt="">
                    </a>
                    <div class="filename">
                        <?= htmlspecialchars($img['filename']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="pagination">
        <?php if ($page > 1): ?>
			<!-- Para el botón Anterior -->
			<a href="?<?= http_build_query(['page' => $page - 1, 'search' => $search, 'folder' => $folder]) ?>">Anterior</a>
        <?php endif; ?> 

        <span>Página <?= $page ?> de <?= $pages ?></span>

        <?php if ($page < $pages): ?>
            <!-- Para el botón Siguiente -->
			<a href="?<?= http_build_query(['page' => $page + 1, 'search' => $search, 'folder' => $folder]) ?>">Siguiente</a>
        <?php endif; ?>
    </div>

    <div class="footer">
        Imágenes encontradas: <?= $total ?>
    </div>
</div>

<script src="assets/js/gallery.js?v=<?= filemtime(__DIR__ . '/assets/js/gallery.js') ?>" defer></script>
</body>
</html>