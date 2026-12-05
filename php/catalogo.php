<?php
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Catálogo';

$catsStmt = db()->query('SELECT id_categoria, nombre FROM categorias ORDER BY nombre');
$categorias = $catsStmt->fetch_all(MYSQLI_ASSOC);

$q = trim($_GET['q'] ?? '');
$categoria = (int)($_GET['categoria'] ?? 0);
$orden = $_GET['orden'] ?? 'barato';

$where = ["p.estado <> 'inactivo'"];
$types = '';
$params = [];

if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = '(p.nombre LIKE ? OR p.descripcion LIKE ? OR c.nombre LIKE ?)';
    $types .= 'sss';
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($categoria > 0) {
    $where[] = 'p.id_categoria = ?';
    $types .= 'i';
    $params[] = $categoria;
}

$orderSql = match ($orden) {
    'barato' => 'p.precio ASC',
    'menor-mayor' => 'p.precio ASC',
    'mayor-menor' => 'p.precio DESC',
    'caro' => 'p.precio DESC',
    'intermedio' => 'ABS(p.precio - (SELECT AVG(precio) FROM productos)) ASC',
    'nombre' => 'p.nombre ASC',
    default => 'p.precio DESC',
};

$ratingJoin = 'LEFT JOIN (SELECT id_producto, AVG(calificacion) AS calificacion_promedio, COUNT(*) AS total_resenas FROM reseñas WHERE estado_moderacion = \'publicada\' GROUP BY id_producto) r ON r.id_producto = p.id_producto';

$sql = 'SELECT p.*, c.nombre AS categoria_nombre,
        COALESCE(r.calificacion_promedio,0) AS calificacion_promedio,
        COALESCE(r.total_resenas,0) AS total_resenas
        FROM productos p
        JOIN categorias c ON c.id_categoria = p.id_categoria '
    . $ratingJoin
    . ' WHERE ' . implode(' AND ', $where)
    . ' ORDER BY ' . $orderSql;

$stmt = db_prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$productos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section catalog">
  <div class="container">
    <header class="section-header">
      <p class="eyebrow">Catálogo</p>
      <h1 class="section-title">Catálogo general</h1>
      <p class="section-subtitle">Un único catálogo con todas las categorías. Cumpleaños y arreglos fúnebres están incluidos como filtros, no como secciones aparte.</p>
    </header>

    <form class="catalog-toolbar" method="get" action="catalogo.php" role="search">
      <div class="search-box">
        <label class="sr-only" for="q">Buscar productos</label>
        <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, categoría o palabras…" autocomplete="off">
        <button class="btn btn-primary btn-sm" type="submit">Buscar</button>
      </div>
      <div class="filter-group">
        <label for="categoria">Categoría</label>
        <select id="categoria" name="categoria">
          <option value="0">Todas</option>
          <?php foreach ($categorias as $c): ?>
            <option value="<?= (int)$c['id_categoria'] ?>" <?= $categoria === (int)$c['id_categoria'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="filter-group">
        <label for="orden">Ordenar precio</label>
        <select id="orden" name="orden">
          <option value="barato" <?= $orden==='barato'?'selected':'' ?>>Precio más barato</option>
          <option value="intermedio" <?= $orden==='intermedio'?'selected':'' ?>>Precio intermedio</option>
          <option value="caro" <?= $orden==='caro'?'selected':'' ?>>Precio más caro</option>
        </select>
      </div>
      <button class="btn btn-secondary btn-sm" type="submit">Aplicar</button>
    </form>

    <div class="filters" role="group" aria-label="Filtrar por categoría">
      <a class="filter-btn <?= $categoria===0?'is-active':'' ?>" href="catalogo.php?q=<?= urlencode($q) ?>&orden=<?= urlencode($orden) ?>">Todos</a>
      <?php foreach ($categorias as $c): ?>
        <a class="filter-btn <?= $categoria===(int)$c['id_categoria']?'is-active':'' ?>" href="catalogo.php?q=<?= urlencode($q) ?>&orden=<?= urlencode($orden) ?>&categoria=<?= (int)$c['id_categoria'] ?>"><?= e($c['nombre']) ?></a>
      <?php endforeach; ?>
    </div>

    <div id="live-results"></div>

    <?php if (!$productos): ?>
      <p class="empty">No encontramos productos relacionados con tu búsqueda.</p>
    <?php else: ?>
      <div class="products-grid">
        <?php foreach ($productos as $product): include __DIR__ . '/../includes/producto-card.php'; endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
