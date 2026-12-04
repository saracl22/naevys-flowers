<?php
$u = current_user();
$idu = $u ? (int)$u['id_usuario'] : 0;
$esFav = false;
if ($idu && isset($product['id_producto'])) {
    $fq = db_prepare('SELECT COUNT(*) AS c FROM favoritos WHERE id_usuario = ? AND id_producto = ?');
    $pid = (int)$product['id_producto'];
    $fq->bind_param('ii', $idu, $pid);
    $fq->execute();
    $esFav = ((int)$fq->get_result()->fetch_assoc()['c']) > 0;
}
$rating = (float)($product['calificacion_promedio'] ?? 0);
$disponible = ($product['estado'] ?? '') === 'disponible' && (int)($product['stock'] ?? 0) > 0;
?>
<article class="product-card" data-id="<?= (int)$product['id_producto'] ?>" data-category="<?= e($product['categoria_slug'] ?? '') ?>">
  <div class="product-media">
    <?php if (!empty($product['imagen'])): ?>
      <img src="<?= e(asset($product['imagen'])) ?>" alt="<?= e($product['nombre']) ?>" loading="lazy">
    <?php endif; ?>
    <form class="fav-form" method="post" action="favoritos.php">
      <?= csrf_field() ?>
      <input type="hidden" name="id_producto" value="<?= (int)$product['id_producto'] ?>">
      <input type="hidden" name="accion" value="toggle">
      <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
      <button class="fav-btn <?= $esFav ? 'is-fav' : '' ?>" type="submit" aria-pressed="<?= $esFav ? 'true' : 'false' ?>" aria-label="Favorito">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="<?= $esFav ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.5S3.5 15 3.5 9.2A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 8.5 3.2c0 5.8-8.5 11.3-8.5 11.3z"/></svg>
      </button>
    </form>
  </div>
  <div class="product-body">
    <span class="product-tag"><?= e($product['categoria_nombre'] ?? '') ?></span>
    <h3 class="product-name"><?= e($product['nombre']) ?></h3>
    <p class="product-desc"><?= e($product['descripcion'] ?? '') ?></p>
    <div class="product-meta">
      <span class="product-price"><?= e(money((float)$product['precio'])) ?></span>
      <span class="stock <?= $disponible ? 'in' : 'out' ?>"><?= $disponible ? 'Disponible' : 'Agotado' ?></span>
    </div>
    <div class="rating" aria-label="Calificación <?= number_format($rating,1) ?> de 5">
      <?php $stars = (int)round($rating); for ($i=1;$i<=5;$i++): ?><span class="star <?= $i<=$stars?'on':'' ?>">★</span><?php endfor; ?>
      <small>(<?= (int)($product['total_resenas'] ?? 0) ?>)</small>
    </div>
    <div class="product-actions">
      <a class="btn btn-ghost btn-sm" href="producto.php?id=<?= (int)$product['id_producto'] ?>">Ver detalles</a>
      <form class="add-cart-form" method="post" action="carrito.php">
        <?= csrf_field() ?>
        <input type="hidden" name="accion" value="add">
        <input type="hidden" name="id_producto" value="<?= (int)$product['id_producto'] ?>">
        <input type="hidden" name="cantidad" value="1">
        <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
        <button class="btn btn-primary btn-sm" type="submit" <?= $disponible ? '' : 'disabled' ?>>Agregar al carrito</button>
      </form>
    </div>
  </div>
</article>
