<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';
require_admin();

$inAdmin = true;
$pageTitle = 'Administrar productos';

$cats = db()->query('SELECT id_categoria, nombre FROM categorias ORDER BY nombre')->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'delete') {
        $id = (int)($_POST['id_producto'] ?? 0);
        $stmt = db_prepare('DELETE FROM productos WHERE id_producto = ?'); $stmt->bind_param('i', $id); $stmt->execute();
        flash('success','Producto eliminado.');
        redirect(base_url('admin/productos.php'));
    }

    $id = (int)($_POST['id_producto'] ?? 0);
    $id_categoria = (int)($_POST['id_categoria'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $stock = max(0, (int)($_POST['stock'] ?? 0));
    $estado = $_POST['estado'] ?? 'disponible';
    $estadosValidos = ['disponible','agotado','inactivo'];
    if (!in_array($estado, $estadosValidos, true)) $estado = 'disponible';

    if ($nombre === '' || $id_categoria < 1 || $precio < 0) { flash('error','Nombre, categoría y precio válido son obligatorios.'); redirect(base_url('admin/productos.php')); }

    $imagen = trim($_POST['imagen_actual'] ?? '');
    try {
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE) {
            $up = store_uploaded_image($_FILES['imagen'], 'products');
            if ($up) $imagen = $up;
        }
    } catch (Throwable $ex) { flash('error', $ex->getMessage()); redirect(base_url('admin/productos.php')); }

    if ($accion === 'create') {
        $ins = db_prepare('INSERT INTO productos (id_categoria, nombre, descripcion, precio, imagen, stock, estado, es_demostracion) VALUES (?,?,?,?,?,?,?,0)');
        $ins->bind_param('issdsis', $id_categoria, $nombre, $descripcion, $precio, $imagen, $stock, $estado);
        $ins->execute();
        flash('success','Producto creado.');
    } elseif ($accion === 'update') {
        $up = db_prepare('UPDATE productos SET id_categoria=?, nombre=?, descripcion=?, precio=?, imagen=?, stock=?, estado=? WHERE id_producto=?');
        $up->bind_param('issdsisi', $id_categoria, $nombre, $descripcion, $precio, $imagen, $stock, $estado, $id);
        $up->execute();
        flash('success','Producto actualizado.');
    }
    redirect(base_url('admin/productos.php'));
}

$editar = null;
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $stmt = db_prepare('SELECT * FROM productos WHERE id_producto = ? LIMIT 1'); $stmt->bind_param('i', $id); $stmt->execute();
    $editar = $stmt->get_result()->fetch_assoc();
}

$productos = db()->query('SELECT p.*, c.nombre AS categoria_nombre FROM productos p JOIN categorias c ON c.id_categoria=p.id_categoria ORDER BY p.id_producto DESC')->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow"><a href="index.php">Administración</a></p><h1 class="section-title"><?= $editar ? 'Editar producto' : 'Administrar productos' ?></h1></header>

    <form class="form-card" method="post" action="productos.php" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="accion" value="<?= $editar ? 'update' : 'create' ?>">
      <input type="hidden" name="id_producto" value="<?= (int)($editar['id_producto'] ?? 0) ?>">
      <input type="hidden" name="imagen_actual" value="<?= e($editar['imagen'] ?? '') ?>">
      <div class="form-grid">
        <div class="form-field"><label for="nombre">Nombre</label><input type="text" id="nombre" name="nombre" value="<?= e($editar['nombre'] ?? '') ?>" required></div>
        <div class="form-field"><label for="id_categoria">Categoría</label><select id="id_categoria" name="id_categoria" required>
          <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id_categoria'] ?>" <?= (int)($editar['id_categoria'] ?? 0)===(int)$c['id_categoria']?'selected':'' ?>><?= e($c['nombre']) ?></option><?php endforeach; ?>
        </select></div>
      </div>
      <div class="form-field"><label for="descripcion">Descripción</label><textarea id="descripcion" name="descripcion" rows="3"><?= e($editar['descripcion'] ?? '') ?></textarea></div>
      <div class="form-grid">
        <div class="form-field"><label for="precio">Precio</label><input type="number" id="precio" name="precio" step="0.01" min="0" value="<?= e((string)($editar['precio'] ?? '0')) ?>" required></div>
        <div class="form-field"><label for="stock">Stock</label><input type="number" id="stock" name="stock" min="0" value="<?= (int)($editar['stock'] ?? 0) ?>" required></div>
        <div class="form-field"><label for="estado">Disponibilidad</label><select id="estado" name="estado">
          <?php foreach (['disponible','agotado','inactivo'] as $st): ?><option value="<?= $st ?>" <?= ($editar['estado'] ?? 'disponible')===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?>
        </select></div>
      </div>
      <div class="form-field"><label for="imagen">Fotografía (JPG/PNG/WEBP)</label><input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
        <?php if (!empty($editar['imagen'])): ?><small>Actual: <?= e($editar['imagen']) ?></small><?php endif; ?></div>
      <button class="btn btn-primary" type="submit"><?= $editar ? 'Guardar cambios' : 'Crear producto' ?></button>
      <a class="btn btn-ghost" href="productos.php">Cancelar</a>
    </form>

    <div class="table-wrap"><table class="data-table admin-table">
      <thead><tr><th>Foto</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><?php if (!empty($p['imagen'])): ?><img class="thumb" src="<?= e(asset('../' . ltrim($p['imagen'],'/'))) ?>" alt=""><?php endif; ?></td>
          <td><?= e($p['nombre']) ?></td><td><?= e($p['categoria_nombre']) ?></td><td><?= e(money((float)$p['precio'])) ?></td><td><?= (int)$p['stock'] ?></td><td><?= e($p['estado']) ?></td>
          <td>
            <a class="btn btn-ghost btn-sm" href="productos.php?editar=<?= (int)$p['id_producto'] ?>">Editar</a>
            <form method="post" action="productos.php" style="display:inline" onsubmit="return confirm('¿Eliminar producto?')"><?= csrf_field() ?><input type="hidden" name="accion" value="delete"><input type="hidden" name="id_producto" value="<?= (int)$p['id_producto'] ?>"><button class="btn btn-ghost btn-sm" type="submit">Eliminar</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
