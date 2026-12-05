<?php
require_once __DIR__ . '/../includes/auth.php';

require_login('login.php');

$user = current_user();
$idUsuario = (int)$user['id_usuario'];
$pageTitle = 'Favoritos';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $accion = $_POST['accion'] ?? '';
    $idProducto = (int)($_POST['id_producto'] ?? 0);
    $back = $_POST['back'] ?? base_url('favoritos.php');

    if ($idProducto > 0 && $accion === 'toggle') {
        $chk = db_prepare('SELECT id_favorito FROM favoritos WHERE id_usuario = ? AND id_producto = ? LIMIT 1');
        $chk->bind_param('ii', $idUsuario, $idProducto);
        $chk->execute();
        $row = $chk->get_result()->fetch_assoc();
        if ($row) {
            $del = db_prepare('DELETE FROM favoritos WHERE id_favorito = ?');
            $fid = (int)$row['id_favorito']; $del->bind_param('i', $fid); $del->execute();
            flash('success', 'Quitado de favoritos.');
        } else {
            $ins = db_prepare('INSERT INTO favoritos (id_usuario, id_producto) VALUES (?, ?)');
            $ins->bind_param('ii', $idUsuario, $idProducto); $ins->execute();
            flash('success', 'Agregado a favoritos.');
        }
    }
    $dest = str_starts_with($back, '/') ? $back : base_url(ltrim($back, '/'));
    redirect($dest ?: base_url('favoritos.php'));
}

$stmt = db_prepare('SELECT p.*, c.nombre AS categoria_nombre,
        COALESCE((SELECT AVG(calificacion) FROM reseñas WHERE id_producto=p.id_producto AND estado_moderacion=\'publicada\'),0) AS calificacion_promedio,
        COALESCE((SELECT COUNT(*) FROM reseñas WHERE id_producto=p.id_producto AND estado_moderacion=\'publicada\'),0) AS total_resenas
        FROM favoritos f JOIN productos p ON p.id_producto = f.id_producto JOIN categorias c ON c.id_categoria = p.id_categoria
        WHERE f.id_usuario = ? ORDER BY f.fecha_agregado DESC');
$stmt->bind_param('i', $idUsuario);
$stmt->execute();
$productos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow">Mi cuenta</p><h1 class="section-title">Mis favoritos</h1></header>
    <?php if (!$productos): ?>
      <p class="empty">No tienes favoritos todavía. Marca el corazón en los productos.</p>
      <p><a class="btn btn-primary" href="catalogo.php">Ver catálogo</a></p>
    <?php else: ?>
      <div class="products-grid"><?php foreach ($productos as $product): include __DIR__ . '/../includes/producto-card.php'; endforeach; ?></div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
