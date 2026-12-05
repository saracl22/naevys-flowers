<?php
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = "Naevy's Flowers";

$featuredResenas = [];
try {
    $featuredResenas = db()->query("SELECT r.*, u.nombre, u.apellido, u.foto_perfil FROM reseñas r JOIN usuarios u ON u.id_usuario=r.id_usuario WHERE r.estado_moderacion='publicada' ORDER BY r.calificacion DESC, r.fecha DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
} catch (Throwable $e) { $featuredResenas = []; }

require __DIR__ . '/../includes/header.php';
?>

<section class="hero" id="hero" aria-labelledby="hero-title">
  <div class="container hero-inner">
    <div class="hero-text">
      <p class="eyebrow">Arreglos florales &amp; regalos</p>
      <h1 class="hero-title" id="hero-title">Naevy's Flowers</h1>
      <p class="hero-tagline">Detalles que florecen, emociones que perduran</p>
      <p class="hero-description">Creamos arreglos florales y ramos personalizados para convertir tus momentos especiales en recuerdos inolvidables. Cada creación expresa cariño, alegría y sentimientos a través de las flores.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="catalogo.php">Explorar catálogo</a>
        <a class="btn btn-secondary" href="contacto.php">Realizar pedido</a>
      </div>
    </div>
    <div class="hero-media"><img src="<?= e(asset('img/productos/producto-01.jpeg')) ?>" alt="Arreglo floral destacado de Naevy's Flowers" width="1200" height="1600"></div>
  </div>
</section>

<section class="section about" id="nosotros" aria-labelledby="nosotros-title">
  <div class="container about-inner">
    <div class="about-media"><img src="<?= e(asset('img/productos/producto-02.jpeg')) ?>" alt="Arreglo floral de Naevy's Flowers" loading="lazy" width="1200" height="1600"></div>
    <div class="about-text">
      <p class="eyebrow">Nosotros</p>
      <h2 class="section-title" id="nosotros-title">Con cariño, florecemos emociones</h2>
      <p class="about-description">En Naevy's Flowers creemos que cada detalle tiene el poder de transmitir emociones. Creamos arreglos florales y regalos personalizados para convertir momentos especiales en recuerdos inolvidables. Cada creación está pensada para expresar cariño, alegría y sentimientos a través de las flores.</p>
      <ul class="values">
        <li class="value-card"><h3 class="value-title">Creatividad</h3><p class="value-text">Composiciones únicas pensadas para cada ocasión.</p></li>
        <li class="value-card"><h3 class="value-title">Dedicación</h3><p class="value-text">Cuidamos cada detalle con atención y cariño.</p></li>
        <li class="value-card"><h3 class="value-title">Personalización</h3><p class="value-text">Adaptamos el arreglo a tus gustos y mensaje.</p></li>
      </ul>
    </div>
  </div>
</section>

<section class="section catalog" id="catalogo" aria-labelledby="catalogo-title">
  <div class="container">
    <header class="section-header">
      <p class="eyebrow">Catálogo</p>
      <h2 class="section-title" id="catalogo-title">Nuestros arreglos</h2>
      <p class="section-subtitle">Catálogo general con 8 categorías, incluidas cumpleaños y arreglos fúnebres. <a href="catalogo.php">Ver catálogo completo</a>.</p>
    </header>
    <p class="section-subtitle">Fotografías originales. Buscador, filtros por categoría, orden por precio, favoritos y carrito en <a class="btn btn-primary btn-sm" href="catalogo.php">Catálogo</a>.</p>
  </div>
</section>

<section class="section gallery" id="galeria" aria-labelledby="galeria-title">
  <div class="container">
    <header class="section-header">
      <p class="eyebrow">Galería</p>
      <h2 class="section-title" id="galeria-title">Inspiración floral</h2>
      <p class="section-subtitle">Fotografías originales. Toca una imagen para ampliarla.</p>
    </header>
    <div class="gallery-grid">
      <?php for ($i = 1; $i <= 7; $i++): $src = asset('img/galeria/gal-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT) . '.jpeg'); ?>
        <button class="gallery-item" type="button" data-full="<?= e($src) ?>" aria-label="Ampliar fotografía <?= $i ?>">
          <img src="<?= e($src) ?>" alt="Arreglo floral original" loading="lazy" width="1200" height="1600">
        </button>
      <?php endfor; ?>
    </div>
  </div>
</section>

<section class="section reviews-page" aria-labelledby="reseñas-title">
  <div class="container">
    <header class="section-header"><p class="eyebrow">Comentarios</p><h2 class="section-title" id="reseñas-title">Reseñas destacadas</h2></header>
    <div class="reviews-grid">
      <?php foreach ($featuredResenas as $r): ?>
        <article class="review-card">
          <div class="review-head"><span class="review-user"><?= e($r['nombre']) ?> <?= e($r['apellido']) ?></span><span class="review-date"><?= e($r['fecha']) ?></span></div>
          <div class="rating"><?php for($i=1;$i<=5;$i++): ?><span class="star <?= $i<=(int)$r['calificacion']?'on':'' ?>">★</span><?php endfor; ?></div>
          <p><?= e($r['comentario']) ?></p>
        </article>
      <?php endforeach; ?>
      <?php if (!$featuredResenas): ?><p class="empty">Aún no hay reseñas publicadas.</p><?php endif; ?>
    </div>
    <p class="form-note"><small><a class="btn btn-ghost btn-sm" href="resenas.php">Ver todas las reseñas</a></small></p>
  </div>
</section>

<section class="section contact" id="contacto" aria-labelledby="contacto-title">
  <div class="container">
    <header class="section-header"><p class="eyebrow">Contacto</p><h2 class="section-title" id="contacto-title">Realiza tu pedido</h2></header>
    <p class="section-subtitle">Formulario completo en <a class="btn btn-primary btn-sm" href="contacto.php">Contacto</a>. Datos de la tienda configurables; no se inventa información.</p>
  </div>
</section>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
  <div class="modal-overlay" data-modal-close></div>
  <div class="modal-content" role="document">
    <button class="modal-close" type="button" data-modal-close aria-label="Cerrar ventana">&#10005;</button>
    <h3 class="modal-title" id="modal-title"></h3>
    <div class="modal-body"></div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
