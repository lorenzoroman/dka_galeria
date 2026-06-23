<?php

declare(strict_types=1);

define('APP_NAME', 'Dreams Kitchens y Reddy Cocinas');

// ⚠️ ATENCIÓN: Si tus carpetas están directamente dentro de 'blogdka', quita '/contratos' de la línea de abajo.
define('IMAGE_ROOT', str_replace('\\', '/','../blogdka/contratos/'));

define('THUMB_DIR', str_replace('\\', '/', __DIR__ . '/cache/thumbs'));
define('DB_FILE', str_replace('\\', '/', __DIR__ . '/db/gallery.sqlite'));

define('THUMB_SIZE', 300);
define('ITEMS_PER_PAGE', 100);
define('THUMB_QUALITY', 80);

date_default_timezone_set('Europe/Madrid');