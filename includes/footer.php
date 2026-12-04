</main>
<?php $user = current_user(); ?>
<footer class="site-footer" id="footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <a class="brand" href="<?= e(base_url('index.php')) ?>"><img class="brand-logo" src="<?= e(asset('img/logo.png')) ?>" alt="Logotipo de Naevy's Flowers"><span class="brand-name">Naevy's Flowers</span></a>
      <p class="footer-tagline">Detalles que florecen, emociones que perduran</p>
    </div>
    <nav class="footer-nav" aria-label="Enlaces de pie de página"><h4 class="footer-title">Navegación</h4><ul>
      <li><a href="<?= e(base_url('index.php')) ?>">Inicio</a></li><li><a href="<?= e(base_url('index.php#nosotros')) ?>">Nosotros</a></li><li><a href="<?= e(base_url('catalogo.php')) ?>">Catálogo</a></li><li><a href="<?= e(base_url('index.php#galeria')) ?>">Galería</a></li><li><a href="<?= e(base_url('resenas.php')) ?>">Comentarios y reseñas</a></li><li><a href="<?= e(base_url('contacto.php')) ?>">Contacto</a></li>
    </ul></nav>
    <div class="footer-contact"><h4 class="footer-title">Contacto</h4><ul>
      <li><?= e(CONTACT_TELEFONO !== '' ? CONTACT_TELEFONO : 'Teléfono (configurable)') ?></li><li><?= e(CONTACT_CORREO !== '' ? CONTACT_CORREO : 'Correo (configurable)') ?></li><li><?= e(CONTACT_CIUDAD !== '' ? CONTACT_CIUDAD : 'Ciudad (configurable)') ?></li>
    </ul></div>
    <div class="footer-social"><h4 class="footer-title">Síguenos</h4><ul class="social-list">
      <li><a class="social-link" href="<?= e(CONTACT_INSTAGRAM !== '' ? CONTACT_INSTAGRAM : '#') ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a></li>
      <li><a class="social-link" href="<?= e(CONTACT_FACEBOOK !== '' ? CONTACT_FACEBOOK : '#') ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a></li>
    </ul></div>
  </div>
  <div class="container footer-bottom"><p>&copy; <span id="year"><?= (int)date('Y') ?></span> Naevy's Flowers. Todos los derechos reservados.</p></div>
</footer>
<script src="<?= e(asset('js/script.js')) ?>"></script>
<script src="<?= e(asset('js/shop.js')) ?>"></script>
<?= isset($extraScripts) ? $extraScripts : '' ?>
</body>
</html>
