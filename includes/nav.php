<?php
$user = current_user();
$cartCount = $user ? cart_count((int)$user['id_usuario']) : 0;
?>
<header class="site-header" id="inicio">
  <div class="container header-inner">
    <a class="brand" href="<?= e(base_url('index.php')) ?>" aria-label="Naevy's Flowers - Inicio">
      <img class="brand-logo" src="<?= e(asset('img/logo.png')) ?>" alt="Logotipo de Naevy's Flowers">
      <span class="brand-name">Naevy's Flowers</span>
    </a>

    <button class="nav-toggle" type="button" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="nav-menu">
      <span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span>
    </button>

    <nav class="nav" id="nav-menu" aria-label="Menú principal">
      <ul class="nav-list">
        <li><a class="nav-link" href="<?= e(base_url('index.php')) ?>">Inicio</a></li>
        <li><a class="nav-link" href="<?= e(base_url('index.php#nosotros')) ?>">Nosotros</a></li>
        <li><a class="nav-link" href="<?= e(base_url('catalogo.php')) ?>">Catálogo</a></li>
        <li><a class="nav-link" href="<?= e(base_url('index.php#galeria')) ?>">Galería</a></li>
        <li><a class="nav-link" href="<?= e(base_url('resenas.php')) ?>">Comentarios y reseñas</a></li>
        <li><a class="nav-link" href="<?= e(base_url('contacto.php')) ?>">Contacto</a></li>
      </ul>

      <div class="nav-actions">
        <a class="icon-btn" href="<?= e(base_url('catalogo.php')) ?>" aria-label="Buscar" title="Buscar"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></a>
        <a class="icon-btn" href="<?= e(base_url('favoritos.php')) ?>" aria-label="Favoritos" title="Favoritos"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.5S3.5 15 3.5 9.2A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 8.5 3.2c0 5.8-8.5 11.3-8.5 11.3z"/></svg></a>
        <a class="icon-btn" href="<?= e(base_url($user ? 'perfil.php' : 'login.php')) ?>" aria-label="Mi perfil" title="Mi perfil"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></a>
        <a class="icon-btn cart-btn" href="<?= e(base_url('carrito.php')) ?>" aria-label="Carrito de compras" title="Carrito"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.7a1 1 0 0 0 1-.8L20 7H6"/></svg><span class="cart-count" data-cart-count><?= (int)$cartCount ?></span></a>
        <button class="icon-btn" type="button" id="theme-toggle" aria-label="Cambiar entre modo claro y oscuro" title="Modo claro/oscuro"><svg class="icon-moon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/></svg><svg class="icon-sun" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg></button>
        <?php if ($user): ?><span class="user-name" title="<?= e($user['correo']) ?>"><?php if (!empty($user['foto_perfil'])): ?><img class="user-avatar" src="<?= e(asset($user['foto_perfil'])) ?>" alt=""><?php endif; ?><?= e($user['nombre']) ?></span><?php endif; ?>
      </div>
      <a class="btn btn-primary nav-cta" href="<?= e(base_url('catalogo.php')) ?>">Realizar pedido</a>
    </nav>
  </div>
</header>
