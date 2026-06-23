<?php

declare(strict_types=1);

ini_set('display_errors', '0'); 
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/image_service.php';

const ADMIN_PASSWORD = 'admindka'; // 🔒 Cambia esto por tu contraseña corporativa

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

try {
    $id = (int)($_POST['id'] ?? 0);
    $password = $_POST['password'] ?? '';
    $degrees = (int)($_POST['degrees'] ?? 90); 

    if ($password !== ADMIN_PASSWORD) {
        echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta. Acceso denegado.']);
        exit;
    }

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de imagen inválido.']);
        exit;
    }

    $image = ImageService::getImageById($id);
    if (!$image) {
        echo json_encode(['success' => false, 'message' => 'La imagen no existe en la BD.']);
        exit;
    }

    // 🔍 CONFIGURACIÓN DE RUTA RELATIVA PLANA DIRECTA
    $folderClean = trim($image['folder'], "/\\ ");
    $filenameClean = trim($image['filename']);
    $filenameClean = str_replace(' .', '.', $filenameClean); // Limpieza de espacios en blanco

    // Obtenemos "D:\XVRT\dreamskitchens.es\Html" y entramos directo al blog
    $parentDir = dirname(__DIR__); 
    $imagePath = $parentDir . DIRECTORY_SEPARATOR . 'blogdka' . DIRECTORY_SEPARATOR . 'contratos' . DIRECTORY_SEPARATOR . $folderClean . DIRECTORY_SEPARATOR . $filenameClean;

    if (!file_exists($imagePath)) {
        echo json_encode([
            'success' => false, 
            'message' => "Archivo no encontrado. Ruta generada: " . $imagePath
        ]);
        exit;
    }

    $info = getimagesize($imagePath);
    if (!$info) {
        echo json_encode(['success' => false, 'message' => 'El archivo no es una imagen válida.']);
        exit;
    }

    $mime = $info['mime'];

    switch ($mime) {
        case 'image/jpeg': $source = imagecreatefromjpeg($imagePath); break;
        case 'image/png': $source = imagecreatefrompng($imagePath); break;
        case 'image/webp': $source = imagecreatefromwebp($imagePath); break;
        default:
            echo json_encode(['success' => false, 'message' => 'Formato no soportado (Solo JPG, PNG, WebP).']);
            exit;
    }

    // Rotación matemática de la librería GD
    $phpDegrees = (360 - $degrees) % 360;
    $rotated = imagerotate($source, $phpDegrees, 0);

    // Guardar sobrescribiendo el archivo en el disco
    switch ($mime) {
        case 'image/jpeg': imagejpeg($rotated, $imagePath, 90); break;
        case 'image/png': 
            imagealphablending($rotated, false);
            imagesavealpha($rotated, true);
            imagepng($rotated, $imagePath, 0); 
            break;
        case 'image/webp': imagewebp($rotated, $imagePath, 85); break;
    }

    imagedestroy($source);
    imagedestroy($rotated);

    echo json_encode(['success' => true, 'message' => 'Imagen guardada con éxito en el servidor.']);

} catch (\Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Error crítico: ' . $e->getMessage()]);
}
