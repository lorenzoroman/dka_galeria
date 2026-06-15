<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/database.php';

$db = getDB();

$sql = file_get_contents(
    __DIR__ . '/db/schema.sql'
);

$db->exec($sql);

echo "Base de datos creada correctamente.";