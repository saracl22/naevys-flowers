<?php
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Comentarios y reseñas';
$user = current_user();

$featured = db()->query("SELECT r.*, u.nombre, u.apellido, u.foto_perfil, p.nombre AS producto_nombre
        FROM reseñas r JOIN usuarios u ON u.id_usuario = r.id_usuario JOIN productos p ON p.id_producto = r.id_producto
        WHERE r.estado_moderacion = 'publicada' ORDER BY r.calificacion DESC, r.fecha DESC LIMIT 12")->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section reviews-page">
  <div class="container">
    <header class="section-header">
      <p class="eyebrow">Comentarios</p>
      <h1 class="section-title">Reseñas destacadas</h1>
      <p class="section-subtitle">Opiniones reales de nuestros clientes. Los registros de demostración están claramente identificados.</p>
    </header>

    <div class="reviews-grid">
      <?php foreach ($featured as $r): ?>
        <article class="review-card">
          <div class="review-head">
            <span class="review-user">
              <?php if (!empty($r['foto_perfil'])): ?><img class="user-avatar" src="<?= e(asset($r['foto_perfil'])) ?>" alt=""><?php endif; ?>
              <?= e($r['nombre']) ?> <?= e($r['apellido']) ?>
            </span>
            <span class="review-date"><?= e($r['fecha']) ?></span>
          </div>
          <div class="rating"><?php for($i=1;$i<=5;$i++): ?><span class="star <?= $i<=(int)$r['calificacion']?'on':'' ?>">★</span><?php endfor; ?></div>
          <p><?= e($r['comentario']) ?></p>
          <small>Sobre: <a href="producto.php?id=<?= (int)$r['id_producto'] ?>"><?= e($r['producto_nombre']) ?></a></small>
          <?php if (!empty($r['es_demostracion'])): ?><span class="demo-flag">Reseña de demostración</span><?php endif; ?>
        </article>
      <?php endforeach; ?>
      <?php if (!$featured): ?><p class="empty">Aún no hay reseñas publicadas.</p><?php endif; ?>
    </div>

    <p class="form-note"><small>Para calificar un producto con 1-5 estrellas y comentar, <a href="catalogo.php">elige un producto</a><?= $user ? '' : ' e <a href="login.php">inicia sesión</a>' ?>.</small></p>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
