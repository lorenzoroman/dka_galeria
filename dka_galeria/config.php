<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Configuración General
|--------------------------------------------------------------------------
*/

define('APP_NAME', 'DKA Galería');

define('IMAGE_ROOT', 'blogdka/contratos');

define('THUMB_DIR', __DIR__ . '/cache/thumbs');

define('DB_FILE', __DIR__ . '/db/gallery.sqlite');

define('THUMB_SIZE', 300);

define('ITEMS_PER_PAGE', 100);

define('THUMB_QUALITY', 80);

date_default_timezone_set('Europe/Madrid');