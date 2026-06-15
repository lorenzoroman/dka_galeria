<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/gallery.php';

$gallery = new Gallery();

$page =
    max(
        1,
        (int)($_GET['page'] ?? 1)
    );

$search =
    trim(
        $_GET['search'] ?? ''
    );

$folder =
    trim(
        $_GET['folder'] ?? ''
    );

$images =
    $gallery->getImages(
        $page,
        $search,
        $folder
    );

$total =
    $gallery->getTotal(
        $search,
        $folder
    );

$pages =
    max(
        1,
        ceil(
            $total
            / ITEMS_PER_PAGE
        )
    );

$folders =
    $gallery->getFolders();

?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="utf-8">

<title>
<?= APP_NAME ?>
</title>

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container">

<h1>
<?= APP_NAME ?>
</h1>

<form
method="get"
class="search-form">

<input
type="text"
name="search"
placeholder="Buscar imagen..."
value="<?= htmlspecialchars($search) ?>">

<select name="folder">

<option value="">
Todas las carpetas
</option>

<?php foreach ($folders as $f): ?>

<option
value="<?= htmlspecialchars($f['folder']) ?>"
<?= $folder === $f['folder']
? 'selected'
: '' ?>>

<?= htmlspecialchars($f['folder']) ?>
(
<?= $f['total'] ?>
)

</option>

<?php endforeach; ?>

</select>

<button type="submit">
Buscar
</button>

</form>

<div class="gallery">

<?php foreach ($images as $img): ?>

<div class="card">

<a
href="image.php?id=<?= $img['id'] ?>"
target="_blank">

<img
loading="lazy"
src="thumb.php?id=<?= $img['id'] ?>"
alt="">

</a>

<div class="filename">

<?= htmlspecialchars($img['filename']) ?>

</div>

</div>

<?php endforeach; ?>

</div>

<div class="pagination">

<?php if ($page > 1): ?>

<a
href="?page=<?= $page - 1 ?>
&search=<?= urlencode($search) ?>
&folder=<?= urlencode($folder) ?>">

Anterior

</a>

<?php endif; ?>

<span>

Página
<?= $page ?>
de
<?= $pages ?>

</span>

<?php if ($page < $pages): ?>

<a
href="?page=<?= $page + 1 ?>
&search=<?= urlencode($search) ?>
&folder=<?= urlencode($folder) ?>">

Siguiente

</a>

<?php endif; ?>

</div>

<div class="footer">

Imágenes encontradas:
<?= $total ?>

</div>

</div>

<script src="assets/js/gallery.js"></script>

</body>
</html>