<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';

class ImageService
{
    public static function getImageById(int $id): ?array 
    {
        try {
            $db = getDB();

            $stmt = $db->prepare(
                "
                SELECT id, filename, folder, created_at 
                FROM images 
                WHERE id = ?
                "
            ); // Tip de rendimiento: Evita SELECT *; lista solo las columnas que necesitas.

            $stmt->execute([$id]);
            $image = $stmt->fetch();

            return $image ?: null;

        } catch (\PDOException $e) {
            // Relanzamos una excepción más descriptiva para el desarrollador
            throw new \RuntimeException(
                "Error en la base de datos al buscar la imagen ID {$id}: " . $e->getMessage(),
                (int)$e->getCode(),
                $e
            );
        }
    }
}
