<?php
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$pageTitle = 'Producto';

$stmt = db_prepare('SELECT p.*, c.nombre AS categoria_nombre,
        COALESCE((SELECT AVG(calificacion) FROM reseñas WHERE id_producto = p.id_producto AND estado_moderacion = \'publicada\'),0) AS calificacion_promedio,
        COALESCE((SELECT COUNT(*) FROM reseñas WHERE id_producto = p.id_producto AND estado_moderacion = \'publicada\'),0) AS total_resenas
        FROM productos p JOIN categorias c ON c.id_categoria = p.id_categoria WHERE p.id_producto = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) { http_response_code(404); require __DIR__ . '/../includes/header.php'; echo '<section class="section"><div class="container"><h1>Producto no encontrado</h1><p><a href="catalogo.php">Volver al catálogo</a></p></div></section>'; require __DIR__ . '/../includes/footer.php'; exit; }

$pageTitle = $product['nombre'];
$user = current_user();
$idUsuario = $user ? (int)$user['id_usuario'] : 0;
$esFav = false;
if ($idUsuario) {
    $fq = db_prepare('SELECT COUNT(*) AS c FROM favoritos WHERE id_usuario = ? AND id_producto = ?');
    $fq->bind_param('ii', $idUsuario, $id);
    $fq->execute();
    $esFav = ((int)$fq->get_result()->fetch_assoc()['c']) > 0;
}

$disponible = $product['estado'] === 'disponible' && (int)$product['stock'] > 0;
$rating = (float)$product['calificacion_promedio'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'resena') {
    require_csrf();
    if (!$user) { flash('warning','Necesitas iniciar sesión para publicar una reseña.'); redirect(base_url('login.php')); }
    $cal = (int)($_POST['calificacion'] ?? 0);
    $comentario = trim($_POST['comentario'] ?? '');
    if ($cal < 1 || $cal > 5) { flash('error','Selecciona de 1 a 5 estrellas.'); }
    elseif ($comentario === '') { flash('error','El comentario no puede estar vacío.'); }
    else {
        $sql = 'INSERT INTO reseñas (id_usuario, id_producto, calificacion, comentario, estado_moderacion) VALUES (?,?,?,?,\'publicada\')
                ON DUPLICATE KEY UPDATE calificacion = VALUES(calificacion), comentario = VALUES(comentario), estado_moderacion = \'publicada\', fecha = NOW()';
        $ins = db_prepare($sql);
        $ins->bind_param('iiis', $idUsuario, $id, $cal, $comentario);
        $ins->execute();
        flash('success','Gracias por tu reseña.');
    }
    redirect(base_url('producto.php?id=' . $id . '#resenas'));
}

$rStmt = db_prepare('SELECT r.*, u.nombre, u.apellido, u.foto_perfil FROM reseñas r JOIN usuarios u ON u.id_usuario = r.id_usuario WHERE r.id_producto = ? AND r.estado_moderacion = \'publicada\' ORDER BY r.fecha DESC');
$rStmt->bind_param('i', $id);
$rStmt->execute();
$resenas = $rStmt->get_result()->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <a class="back-link" href="catalogo.php">← Volver al catálogo</a>
    <div class="product-detail">
      <div class="product-detail-media">
        <?php if (!empty($product['imagen'])): ?><img src="<?= e(asset($product['imagen'])) ?>" alt="<?= e($product['nombre']) ?>"><?php endif; ?>
      </div>
      <div class="product-detail-info">
        <span class="product-tag"><?= e($product['categoria_nombre']) ?></span>
        <h1 class="section-title"><?= e($product['nombre']) ?></h1>
        <div class="rating rating-lg">
          <?php $stars=(int)round($rating); for($i=1;$i<=5;$i++): ?><span class="star <?= $i<=$stars?'on':'' ?>">★</span><?php endfor; ?>
          <small><?= number_format($rating,1) ?> · <?= (int)$product['total_resenas'] ?> reseñas</small>
        </div>
        <p class="product-price-lg"><?= e(money((float)$product['precio'])) ?></p>
        <p><span class="stock <?= $disponible?'in':'out' ?>"><?= $disponible ? 'Disponible' : 'Agotado' ?></span> · Stock: <?= (int)$product['stock'] ?></p>
        <p class="product-desc-full"><?= e($product['descripcion']) ?></p>
        <?php if (!empty($product['es_demostracion'])): ?><p class="demo-flag">Registro de demostración · datos editables</p><?php endif; ?>

        <form method="post" action="carrito.php" class="add-cart-detail">
          <?= csrf_field() ?>
          <input type="hidden" name="accion" value="add">
          <input type="hidden" name="id_producto" value="<?= $id ?>">
          <input type="hidden" name="back" value="producto.php?id=<?= $id ?>">
          <label for="cantidad">Cantidad</label>
          <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="<?= max(1,(int)$product['stock']) ?>">
          <button class="btn btn-primary" type="submit" <?= $disponible?'':'disabled' ?>>Agregar al carrito</button>
        </form>

        <form class="fav-form-inline" method="post" action="favoritos.php">
          <?= csrf_field() ?><input type="hidden" name="id_producto" value="<?= $id ?>"><input type="hidden" name="accion" value="toggle"><input type="hidden" name="back" value="producto.php?id=<?= $id ?>">
          <button class="btn btn-ghost" type="submit">♥ <?= $esFav ? 'Quitar de favoritos' : 'Agregar a favoritos' ?></button>
        </form>
      </div>
    </div>

    <section id="resenas" class="reviews">
      <h2 class="form-title">Reseñas</h2>
      <?php if (!$resenas): ?><p>Aún no hay reseñas publicadas. ¡Sé el primero!</p><?php endif; ?>
      <?php foreach ($resenas as $r): ?>
        <article class="review-card">
          <div class="review-head">
            <span class="review-user"><?= e($r['nombre']) ?> <?= e($r['apellido']) ?></span>
            <span class="review-date"><?= e($r['fecha']) ?></span>
          </div>
          <div class="rating"><?php for($i=1;$i<=5;$i++): ?><span class="star <?= $i<=(int)$r['calificacion']?'on':'' ?>">★</span><?php endfor; ?></div>
          <p><?= e($r['comentario']) ?></p>
        </article>
      <?php endforeach; ?>

      <h3 class="form-title">Deja tu reseña</h3>
      <?php if ($user): ?>
      <form method="post" action="producto.php?id=<?= $id ?>#resenas">
        <?= csrf_field() ?><input type="hidden" name="accion" value="resena">
        <div class="form-field"><label>Calificación</label>
          <div class="star-picker" data-star-picker>
            <?php for($i=1;$i<=5;$i++): ?><button type="button" class="star-pick" data-value="<?= $i ?>" aria-label="<?= $i ?> estrellas">★</button><?php endfor; ?>
            <input type="hidden" name="calificacion" id="calificacion-input" value="0" required>
          </div>
        </div>
        <div class="form-field"><label for="comentario">Comentario</label><textarea id="comentario" name="comentario" rows="3" required></textarea></div>
        <button class="btn btn-primary btn-sm" type="submit">Publicar reseña</button>
      </form>
      <?php else: ?><p><a href="login.php">Inicia sesión</a> para publicar tu reseña.</p><?php endif; ?>
    </section>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
