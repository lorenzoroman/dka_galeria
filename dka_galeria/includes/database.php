<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'sqlite:' . DB_FILE,
                null,
                null,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );

            $pdo->exec("PRAGMA journal_mode = WAL;");
            $pdo->exec("PRAGMA synchronous = NORMAL;");
            
        } catch (PDOException $e) {
            // Si hay un error, lo mostramos en la pantalla y detenemos la ejecución
            echo "<h1>Error en la Base de Datos</h1>";
            echo "<p>No se pudo conectar o crear la base de datos SQLite.</p>";
            echo "<p><strong>Detalles del error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<p><strong>Ruta intentada:</strong> " . htmlspecialchars(DB_FILE) . "</p>";
            exit;
        }
    }

    return $pdo;
}