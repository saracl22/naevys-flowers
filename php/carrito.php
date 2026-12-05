<?php
require_once __DIR__ . '/../includes/auth.php';

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    if (!$user) { flash('warning','Necesitas registrarte o iniciar sesión para usar el carrito.'); redirect(base_url('login.php')); }

    $idUsuario = (int)$user['id_usuario'];
    $accion = $_POST['accion'] ?? '';
    $idProducto = (int)($_POST['id_producto'] ?? 0);
    $back = $_POST['back'] ?? base_url('carrito.php');

    if ($accion === 'add' && $idProducto > 0) {
        $pstmt = db_prepare('SELECT stock, estado FROM productos WHERE id_producto = ? LIMIT 1');
        $pstmt->bind_param('i', $idProducto); $pstmt->execute();
        $prod = $pstmt->get_result()->fetch_assoc();
        $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));
        if (!$prod || $prod['estado'] !== 'disponible' || (int)$prod['stock'] < 1) {
            flash('error','Producto no disponible.');
        } else {
            $idCarrito = cart_id_for_user($idUsuario);
            $cur = db_prepare('SELECT cantidad FROM detalle_carrito WHERE id_carrito = ? AND id_producto = ? LIMIT 1');
            $cur->bind_param('ii', $idCarrito, $idProducto); $cur->execute();
            $row = $cur->get_result()->fetch_assoc();
            $nueva = ($row ? (int)$row['cantidad'] : 0) + $cantidad;
            $nueva = min($nueva, (int)$prod['stock']);
            if ($nueva < 1) { flash('error','Sin stock disponible.'); }
            else {
                $up = db_prepare('INSERT INTO detalle_carrito (id_carrito, id_producto, cantidad) VALUES (?,?,?) ON DUPLICATE KEY UPDATE cantidad = ?');
                $up->bind_param('iiii', $idCarrito, $idProducto, $nueva, $nueva); $up->execute();
                flash('success','Producto agregado al carrito.');
            }
        }
        $dest = str_starts_with($back, '/') ? $back : base_url(ltrim($back, '/'));
        redirect($dest ?: base_url('carrito.php'));
    }

    $idCarrito = cart_id_for_user($idUsuario);

    if ($accion === 'remove' && $idProducto > 0) {
        $del = db_prepare('DELETE FROM detalle_carrito WHERE id_carrito = ? AND id_producto = ?');
        $del->bind_param('ii', $idCarrito, $idProducto); $del->execute();
        flash('success','Producto eliminado.');
        redirect(base_url('carrito.php'));
    }

    if (($accion === 'up' || $accion === 'down' || $accion === 'set') && $idProducto > 0) {
        $cur = db_prepare('SELECT cantidad FROM detalle_carrito WHERE id_carrito = ? AND id_producto = ? LIMIT 1');
        $cur->bind_param('ii', $idCarrito, $idProducto); $cur->execute();
        $row = $cur->get_result()->fetch_assoc();
        $cantidad = $row ? (int)$row['cantidad'] : 0;
        if ($accion === 'up') $nueva = $cantidad + 1;
        elseif ($accion === 'down') $nueva = $cantidad - 1;
        else $nueva = max(1, (int)($_POST['cantidad'] ?? $cantidad));

        $sstmt = db_prepare('SELECT stock FROM productos WHERE id_producto = ? LIMIT 1');
        $sstmt->bind_param('i', $idProducto); $sstmt->execute();
        $stock = (int)$sstmt->get_result()->fetch_assoc()['stock'];
        $nueva = max(1, min($nueva, max(1, $stock)));

        if ($nueva < 1) {
            $del = db_prepare('DELETE FROM detalle_carrito WHERE id_carrito = ? AND id_producto = ?');
            $del->bind_param('ii', $idCarrito, $idProducto); $del->execute();
        } else {
            $up = db_prepare('UPDATE detalle_carrito SET cantidad = ? WHERE id_carrito = ? AND id_producto = ?');
            $up->bind_param('iii', $nueva, $idCarrito, $idProducto); $up->execute();
        }
        redirect(base_url('carrito.php'));
    }

    if ($accion === 'clear') {
        $del = db_prepare('DELETE FROM detalle_carrito WHERE id_carrito = ?');
        $del->bind_param('i', $idCarrito); $del->execute();
        flash('success','Carrito vaciado.');
        redirect(base_url('carrito.php'));
    }

    redirect(base_url('carrito.php'));
}

$pageTitle = 'Carrito';

if (!$user) {
    require __DIR__ . '/../includes/header.php';
    echo '<section class="section"><div class="container narrow"><header class="section-header"><h1 class="section-title">Carrito de compras</h1></header>';
    echo '<p class="empty">Necesitas registrarte o iniciar sesión para ver tu carrito.</p>';
    echo '<p><a class="btn btn-primary" href="login.php">Iniciar sesión</a> <a class="btn btn-secondary" href="registro.php">Registrarse</a> <a class="btn btn-ghost" href="catalogo.php">Continuar explorando</a></p>';
    echo '</div></section>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$idUsuario = (int)$user['id_usuario'];
$idCarrito = cart_id_for_user($idUsuario);

$stmt = db_prepare('SELECT d.cantidad, p.id_producto, p.nombre, p.precio, p.imagen, p.stock, p.estado
        FROM detalle_carrito d JOIN productos p ON p.id_producto = d.id_producto
        WHERE d.id_carrito = ? ORDER BY p.nombre');
$stmt->bind_param('i', $idCarrito); $stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$subtotal = 0.0; $units = 0;
foreach ($items as $it) { $subtotal += (float)$it['precio'] * (int)$it['cantidad']; $units += (int)$it['cantidad']; }
$total = $subtotal;

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow">Carrito</p><h1 class="section-title">Carrito de compras</h1></header>

    <?php if (!$items): ?>
      <p class="empty">Tu carrito está vacío.</p>
      <p><a class="btn btn-primary" href="catalogo.php">Continuar comprando</a></p>
    <?php else: ?>
      <div class="cart-layout">
        <div class="cart-items">
          <?php foreach ($items as $it): $line = (float)$it['precio'] * (int)$it['cantidad']; ?>
          <article class="cart-item">
            <div class="cart-thumb"><?php if (!empty($it['imagen'])): ?><img src="<?= e(asset($it['imagen'])) ?>" alt="<?= e($it['nombre']) ?>"><?php endif; ?></div>
            <div class="cart-info">
              <h3><?= e($it['nombre']) ?></h3>
              <p class="cart-unit">Precio unitario: <?= e(money((float)$it['precio'])) ?></p>
              <p class="cart-line">Subtotal: <?= e(money($line)) ?></p>
            </div>
            <form class="qty-form" method="post" action="carrito.php">
              <?= csrf_field() ?><input type="hidden" name="id_producto" value="<?= (int)$it['id_producto'] ?>">
              <button class="qty-btn" type="submit" name="accion" value="down" aria-label="Disminuir">−</button>
              <span class="qty" aria-label="Cantidad"><?= (int)$it['cantidad'] ?></span>
              <button class="qty-btn" type="submit" name="accion" value="up" aria-label="Aumentar">+</button>
            </form>
            <form method="post" action="carrito.php">
              <?= csrf_field() ?><input type="hidden" name="accion" value="remove"><input type="hidden" name="id_producto" value="<?= (int)$it['id_producto'] ?>">
              <button class="btn btn-ghost btn-sm" type="submit">Eliminar</button>
            </form>
          </article>
          <?php endforeach; ?>
        </div>

        <aside class="cart-summary">
          <h3 class="form-title">Resumen</h3>
          <p>Artículos: <strong><?= $units ?></strong></p>
          <p>Subtotal: <strong><?= e(money($subtotal)) ?></strong></p>
          <p class="cart-total">Total: <strong><?= e(money($total)) ?></strong></p>
          <form method="post" action="carrito.php"><?= csrf_field() ?><input type="hidden" name="accion" value="clear"><button class="btn btn-ghost btn-block" type="submit">Vaciar carrito</button></form>
          <a class="btn btn-secondary btn-block" href="catalogo.php">Continuar comprando</a>
          <a class="btn btn-primary btn-block" href="pago.php">Proceder al pago</a>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
