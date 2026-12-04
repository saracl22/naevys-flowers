<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$inAdmin = true;
$pageTitle = 'Administración';

$productos = (int)db()->query('SELECT COUNT(*) FROM productos')->fetch_row()[0];
$pedidos = (int)db()->query('SELECT COUNT(*) FROM pedidos')->fetch_row()[0];
$usuarios = (int)db()->query('SELECT COUNT(*) FROM usuarios')->fetch_row()[0];
$resenas = (int)db()->query('SELECT COUNT(*) FROM reseñas')->fetch_row()[0];
$pendientes = (int)db()->query("SELECT COUNT(*) FROM pedidos WHERE estado_pedido <> 'Entregado'")->fetch_row()[0];

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow">Panel protegido</p><h1 class="section-title">Administración</h1></header>
    <div class="stat-grid">
      <a class="stat-card" href="productos.php"><strong><?= $productos ?></strong><span>Productos</span></a>
      <a class="stat-card" href="pedidos.php"><strong><?= $pedidos ?></strong><span>Pedidos</span></a>
      <a class="stat-card" href="pedidos.php"><strong><?= $pendientes ?></strong><span>Pedidos activos</span></a>
      <a class="stat-card" href="usuarios.php"><strong><?= $usuarios ?></strong><span>Usuarios</span></a>
      <a class="stat-card" href="resenas.php"><strong><?= $resenas ?></strong><span>Reseñas</span></a>
      <a class="stat-card" href="categorias.php"><strong>8</strong><span>Categorías</span></a>
    </div>
    <div class="admin-menu">
      <a class="btn btn-primary" href="productos.php">Administrar productos</a>
      <a class="btn btn-primary" href="categorias.php">Administrar categorías</a>
      <a class="btn btn-primary" href="pedidos.php">Administrar pedidos</a>
      <a class="btn btn-primary" href="usuarios.php">Administrar usuarios</a>
      <a class="btn btn-primary" href="resenas.php">Moderar reseñas</a>
      <a class="btn btn-secondary" href="../index.php">Ver tienda</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
