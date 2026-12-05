window.NF = window.NF || {};
var CONFIG_WA = 'https://wa.me/';
var CONFIG_TIKTOK = '#';
var CONFIG_FACEBOOK = '#';
var CONFIG_INSTAGRAM = 'https://www.instagram.com/naevys_flowers?cnvx=MWxnYjBqcXBtNmhlZg==';
var SVG_WHATSAPP = '<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2zm0 18.15h-.01a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.4c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.82 2.42a8.2 8.2 0 0 1 2.42 5.83c0 4.54-3.7 8.24-8.25 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.16.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.16 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.14-1.18-.06-.11-.22-.17-.47-.29z"/></svg>';
var SVG_TIKTOK = '<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M16.5 3c.4 2 1.7 3.6 3.5 4v2.6c-1.3.1-2.5-.2-3.5-.8v5.4a5.5 5.5 0 1 1-5.5-5.5c.3 0 .6 0 .9.1v2.7a2.8 2.8 0 1 0 1.9 2.6V3h2.7z"/></svg>';
var SVG_FACEBOOK = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>';
var SVG_INSTAGRAM = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>';

NF.app = (function () {

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function money(n) { return (Number(n) || 0).toLocaleString('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

  function base() { return document.body.getAttribute('data-base') || ''; }

  function url(path) { return base() + path; }

  function toast(msg, tipo) {
    let cont = document.querySelector('.nf-toasts');
    if (!cont) { cont = document.createElement('div'); cont.className = 'nf-toasts'; document.body.appendChild(cont); }
    const t = document.createElement('div');
    t.className = 'nf-toast ' + (tipo || 'ok');
    t.textContent = msg;
    cont.appendChild(t);
    setTimeout(function () { t.classList.add('show'); }, 10);
    setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 300); }, 2600);
  }

  function header() {
    const u = NF.autenticacion.actual();
    const nav = base();
    return `
<header class="site-header" id="inicio">
  <div class="container header-inner">
    <a class="brand" href="${url('index.html')}" aria-label="Naevy's Flowers - Inicio">
      <span class="logo-circulo" aria-hidden="false"><img src="${url('img/logo.png')}" alt="Símbolo de Naevy Flowers"></span>
      <span class="brand-name">Naevy's Flowers</span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="nav-menu"><span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span></button>
    <nav class="nav" id="nav-menu" aria-label="Menú principal">
      <ul class="nav-list">
        <li><a class="nav-link" href="${url('index.html')}">Inicio</a></li>
        <li><a class="nav-link" href="${url('index.html#nosotros')}">Nosotros</a></li>
        <li><a class="nav-link" href="${url('HTML/catalogo.html')}">Catálogo</a></li>
        <li><a class="nav-link" href="${url('index.html#galeria')}">Galería</a></li>
        <li><a class="nav-link" href="${url('HTML/resenas.html')}">Comentarios y reseñas</a></li>
        <li><a class="nav-link" href="${url('HTML/contacto.html')}">Contacto</a></li>
      </ul>
      <div class="nav-actions">
        <a class="icon-btn" href="${url('HTML/catalogo.html')}" aria-label="Buscar"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></a>
        
        <a class="icon-btn cart-btn" href="${url('HTML/carrito.html')}" aria-label="Carrito de compras"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.7a1 1 0 0 0 1-.8L20 7H6"/></svg><span class="cart-count" data-cart-count>0</span></a>
      </div>
      <div class="header-end">
        <a class="icon-btn profile-link" href="${url(u ? 'HTML/perfil.html' : 'HTML/login.html')}" aria-label="Mi cuenta" title="Mi cuenta"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></a>
        ${u ? `<span class="user-name">${u.foto ? `<img class="user-avatar" src="${esc(u.foto)}" alt="">` : ''}${esc(u.nombre)}</span>` : ''}
        <a class="btn btn-primary nav-cta" href="${url('HTML/catalogo.html')}">Realizar pedido</a>
      </div>
    </nav>
  </div>
</header>`;
  }

  function footer() {
    return `
<footer class="site-footer" id="footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <span class="logo-circulo" aria-hidden="false"><img src="${url('img/logo.png')}" alt="Símbolo de Naevy Flowers"></span>
      <h3 class="footer-brand-name">Naevy Flowers</h3>
      <p class="footer-tagline">Detalles que florecen, emociones que perduran</p>
      <p class="footer-desc">Creamos arreglos florales y detalles especiales para acompañar los momentos más importantes de tu vida</p>
    </div>
    <nav class="footer-nav" aria-label="Enlaces rápidos"><h4 class="footer-title">Enlaces rápidos</h4><ul>
      <li><a href="${url('index.html')}">Inicio</a></li>
      <li><a href="${url('index.html#nosotros')}">Nosotros</a></li>
      <li><a href="${url('HTML/catalogo.html')}">Catálogo</a></li>
      <li><a href="${url('HTML/contacto.html')}">Contacto</a></li>
      <li><a href="${url('HTML/carrito.html')}">Mi carrito</a></li>
      <li><a href="${url('HTML/pedidos.html')}">Mis pedidos</a></li></ul></nav>
    <div class="footer-social"><h4 class="footer-title">Síguenos en nuestras redes</h4><ul class="social-list">
      <li><a class="social-link" data-red="whatsapp" href="${CONFIG_WA}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">${SVG_WHATSAPP}</a></li>
      <li><a class="social-link" data-red="tiktok" href="${CONFIG_TIKTOK}" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok">${SVG_TIKTOK}</a></li>
      <li><a class="social-link" data-red="facebook" href="${CONFIG_FACEBOOK}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">${SVG_FACEBOOK}</a></li>
      <li><a class="social-link" data-red="instagram" href="${CONFIG_INSTAGRAM}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">${SVG_INSTAGRAM}</a></li>
    </ul></div>
    <div class="footer-info"><h4 class="footer-title">Información</h4><ul>
      <li><strong>Horarios:</strong> <span data-config="horarios">(horarios pendientes)</span></li>
      <li><strong>Contacto:</strong> <span data-config="telefono">(teléfono pendiente)</span> · <span data-config="correo">(correo pendiente)</span></li>
      <li><strong>Ubicación:</strong> <span data-config="ubicacion">(ubicación pendiente)</span></li></ul></div>
  </div>
  <div class="container footer-bottom"><p>&copy; 2026 Naevy Flowers. Todos los derechos reservados</p></div>
</footer>`;
  }
  function montarChrome() {
    const headerMount = document.querySelector('[data-header]');
    const footerMount = document.querySelector('[data-footer]');
    if (headerMount) headerMount.outerHTML = header();
    if (footerMount) footerMount.outerHTML = footer();
  }

  function iniciarMenu() {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('#nav-menu');
    if (!toggle || !nav) return;
    const cerrar = function () { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); };
    toggle.addEventListener('click', function () { const abierto = nav.classList.toggle('is-open'); toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false'); });
    nav.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', cerrar); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') cerrar(); });
    document.addEventListener('click', function (e) { if (!nav.classList.contains('is-open')) return; if (nav.contains(e.target) || toggle.contains(e.target)) return; cerrar(); });
    window.addEventListener('resize', function () { if (window.innerWidth > 820) cerrar(); });
  }

  function iniciarTema() {
    NF.tema.iniciar();
    document.addEventListener('click', function (e) { const b = e.target.closest('[data-theme-toggle]'); if (b) NF.tema.alternar(); });
  }


  function iniciarScrollSpy() {
    var links = Array.from(document.querySelectorAll('.nav-link'));
    if (!links.length) return;
    function clearActive() { links.forEach(function (a) { a.classList.remove('is-active'); a.removeAttribute('aria-current'); }); }
    function mark(pred) { clearActive(); links.forEach(function (a) { if (pred(a)) { a.classList.add('is-active'); a.setAttribute('aria-current', 'page'); } }); }

    var pagina = document.body.getAttribute('data-page') || '';
    var pageMap = {
      'catalogo': 'catalogo.html', 'contacto': 'contacto.html', 'resenas': 'resenas.html',
      'perfil': 'perfil.html', 'carrito': 'carrito.html', 'favoritos': 'carrito.html', 'checkout': 'carrito.html',
      'login': 'login.html', 'registro': 'registro.html', 'pedidos': 'pedidos.html', 'admin': 'admin.html',
      'producto': 'catalogo.html', 'confirmacion': 'carrito.html'
    };
    if (pagina && pageMap[pagina]) {
      var target = pageMap[pagina];
      mark(function (a) { return (a.getAttribute('href') || '').split('#')[0].endsWith(target); });
    } else {
      mark(function (a) { return (a.getAttribute('href') || '').endsWith('index.html'); });
    }

    var secciones = Array.from(document.querySelectorAll('section[id]'));
    if (!('IntersectionObserver' in window) || !secciones.length) return;
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        var id = e.target.id;
        var hash = '#' + id;
        if (id === 'inicio' || id === 'hero') { mark(function (a) { return (a.getAttribute('href') || '').endsWith('index.html'); }); return; }
        mark(function (a) { return (a.getAttribute('href') || '').endsWith(hash); });
      });
    }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });
    secciones.forEach(function (s) { obs.observe(s); });
    var header = document.querySelector('header[id]');
    if (header) obs.observe(header);
  }
  function iniciarModal() {
    const modal = document.querySelector('#modal');
    if (!modal) return;
    document.addEventListener('click', function (e) {
      const t = e.target.closest('[data-full]');
      if (t) { const img = modal.querySelector('.modal-body'); img.innerHTML = `<img src="${esc(t.getAttribute('data-full'))}" alt="">`; modal.querySelector('#modal-title').textContent = t.querySelector('img') ? (t.querySelector('img').alt || 'Fotografía') : 'Fotografía'; modal.hidden = false; document.body.classList.add('modal-open'); return; }
      if (e.target.closest('[data-modal-close]')) { modal.hidden = true; document.body.classList.remove('modal-open'); }
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) { modal.hidden = true; document.body.classList.remove('modal-open'); } });
  }

  function stars(n, clase) { let s = ''; for (let i = 1; i <= 5; i++) s += `<span class="star ${i <= n ? 'on' : ''}">★</span>`; return s; }

  function matchCat(p, cat) {
    if (cat && Array.isArray(p.excluirCategorias) && p.excluirCategorias.indexOf(cat) >= 0) return false;
    if (!cat) return true;
    if (p.apareceEnTodas) return true;
    if (p.categoria === cat) return true;
    if (Array.isArray(p.categorias) && p.categorias.indexOf(cat) >= 0) return true;
    return false;
  }

  function renderProductoCard(p) {
    const fav = NF.favoritos.contiene(p.id);
    const cal = (p.calificacion != null) ? p.calificacion : NF.calificaciones.obtener(p.id);
    const disp = NF.productos.esDisponible(p);
    return `
<article class="product-card" data-id="${esc(p.id)}" data-category="${esc(p.categoria)}">
  <div class="product-media">
    <img src="${esc(url(p.imagen))}" alt="${esc(p.nombre)}" loading="lazy">
    <button class="fav-btn ${fav ? 'is-fav' : ''}" type="button" data-fav="${esc(p.id)}" aria-pressed="${fav}" aria-label="Favorito"><svg viewBox="0 0 24 24" width="20" height="20" fill="${fav ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.5S3.5 15 3.5 9.2A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 8.5 3.2c0 5.8-8.5 11.3-8.5 11.3z"/></svg></button>
  </div>
  <div class="product-body">
    <span class="product-tag">${esc(NF.productos.nombreCategoria(p.categoria))}</span>
    <h3 class="product-name">${esc(p.nombre)}</h3>
    <p class="product-desc">${esc(p.descripcion)}</p>
    <div class="product-meta"><span class="product-price">${money(p.precio)}</span><span class="stock ${disp ? 'in' : 'out'}">${disp ? 'Disponible' : 'Agotado'}</span></div>
    <div class="rating" data-stars-for="${esc(p.id)}">${stars(cal)}<small>tu calificación</small></div>
    <div class="star-picker" data-star-picker="${esc(p.id)}">${stars(0)}</div>
    <div class="product-actions">
      <a class="btn btn-ghost btn-sm" href="${url('HTML/producto.html')}?id=${encodeURIComponent(p.id)}">Ver detalles</a>
      <button class="btn btn-primary btn-sm" type="button" data-add-cart="${esc(p.id)}" ${disp ? '' : 'disabled'}>Agregar al carrito</button>
    </div>
    ${p.demo ? '<span class="demo-flag">Demo</span>' : ''}
  </div>
</article>`;
  }

  function ordenar(lista, orden) {
    const l = lista.slice();
    const precios = l.map(function (p) { return Number(p.precio) || 0; }).sort(function (a, b) { return a - b; });
    const t1 = precios.length ? precios[Math.floor(precios.length / 3)] : 0;
    const t2 = precios.length ? precios[Math.floor((2 * precios.length) / 3)] : 0;
    function bucket(p) { const v = Number(p.precio) || 0; return v <= t1 ? 0 : (v <= t2 ? 1 : 2); }
    if (orden === 'menor-mayor') l.sort(function (a, b) { return (Number(a.precio) || 0) - (Number(b.precio) || 0); });
    else if (orden === 'mayor-menor') l.sort(function (a, b) { return (Number(b.precio) || 0) - (Number(a.precio) || 0); });
    else if (orden === 'economico') l.sort(function (a, b) { return bucket(a) - bucket(b) || (Number(a.precio) || 0) - (Number(b.precio) || 0); });
    else if (orden === 'intermedio') l.sort(function (a, b) { return Math.abs(bucket(a) - 1) - Math.abs(bucket(b) - 1) || (Number(a.precio) || 0) - (Number(b.precio) || 0); });
    else if (orden === 'premium') l.sort(function (a, b) { return bucket(b) - bucket(a) || (Number(b.precio) || 0) - (Number(a.precio) || 0); });
    return l;
  }

  function iniciarCatalogo() {
    const grid = document.querySelector('#products-grid');
    if (!grid) return;
    const buscador = document.querySelector('#buscador');
    const filtroCat = document.querySelector('#filtro-categoria');
    const ordenSel = document.querySelector('#orden-precio');
    const limpiar = document.querySelector('#limpiar-busqueda');
    const msg = document.querySelector('#sin-resultados');

    NF.CATEGORIAS.forEach(function (c) { const o = document.createElement('option'); o.value = c.id; o.textContent = c.nombre; if (filtroCat) filtroCat.appendChild(o); });

    function render() {
      const q = (buscador ? buscador.value : '').trim().toLowerCase();
      const cat = filtroCat ? filtroCat.value : '';
      const orden = ordenSel ? ordenSel.value : 'mayor-menor';
      let lista = NF.productos.todos();
      if (q) lista = lista.filter(function (p) { return (p.nombre + ' ' + p.descripcion + ' ' + NF.productos.nombreCategoria(p.categoria)).toLowerCase().includes(q); });
      if (cat) lista = lista.filter(function (p) { return matchCat(p, cat); });
      lista = ordenar(lista, orden);
      grid.innerHTML = lista.map(renderProductoCard).join('');
      if (!lista.length) {
        var catImg = (cat && NF.productos.imagenCategoria) ? NF.productos.imagenCategoria(cat) : null;
        grid.innerHTML = catImg ? ('<article class="product-card cat-card"><div class="product-media"><img src="' + NF.app.url(catImg) + '" alt="' + NF.productos.nombreCategoria(cat) + '"></div><div class="product-body"><span class="product-tag">' + NF.productos.nombreCategoria(cat) + '</span><h3 class="product-name">' + NF.productos.nombreCategoria(cat) + '</h3><p class="product-desc">Arreglos florales de la categoría ' + NF.productos.nombreCategoria(cat) + '.</p></div></article>') : '';
      }
      if (msg) { msg.hidden = true; msg.textContent = ''; }
      wireProductButtons();
    }

    if (buscador) buscador.addEventListener('input', render);
    if (filtroCat) filtroCat.addEventListener('change', render);
    if (ordenSel) ordenSel.addEventListener('change', render);
    if (limpiar) limpiar.addEventListener('click', function () { if (buscador) buscador.value = ''; if (filtroCat) filtroCat.value = ''; render(); });

    render();
  }

  function wireProductButtons() {
    document.querySelectorAll('[data-add-cart]').forEach(function (b) {
      if (b._wired) return; b._wired = true;
      b.addEventListener('click', function () {
        const r = NF.carrito.agregar(b.getAttribute('data-add-cart'), 1);
        toast(r.mensaje, r.ok ? 'ok' : 'error');
      });
    });
    document.querySelectorAll('[data-fav]').forEach(function (b) {
      if (b._wired) return; b._wired = true;
      b.addEventListener('click', function () {
        const r = NF.favoritos.alternar(b.getAttribute('data-fav'));
        b.classList.add('pop'); setTimeout(function () { b.classList.remove('pop'); }, 300);
        render_active_page();
      });
    });
    document.querySelectorAll('[data-star-picker]').forEach(function (picker) {
      if (picker._wired) return; picker._wired = true;
      const id = picker.getAttribute('data-star-picker');
      const btns = picker.querySelectorAll('.star');
      btns.forEach(function (star, idx) {
        star.style.cursor = 'pointer';
        star.addEventListener('mouseenter', function () { pintar(btns, idx + 1); });
        star.addEventListener('mouseleave', function () { pintar(btns, NF.calificaciones.obtener(id)); });
        star.addEventListener('click', function () { NF.calificaciones.calificar(id, idx + 1); pintar(btns, idx + 1); render_active_page(); });
      });
    });
  }

  function pintar(btns, n) { btns.forEach(function (s, i) { s.classList.toggle('on', i < n); }); }

  function render_active_page() {
    const pagina = document.body.getAttribute('data-page');
    if (pagina === 'catalogo') iniciarCatalogo();
    if (pagina === 'favoritos') renderFavoritos();
  }

  function renderFavoritos() { const c = document.querySelector('#favoritos-grid'); if (c) { const l = NF.favoritos.productos(); c.innerHTML = l.length ? l.map(renderProductoCard).join('') : '<p class="empty">No tienes favoritos.</p>'; wireProductButtons(); } }

  function init() {
    montarChrome();
    iniciarMenu();
    iniciarScrollSpy();
    iniciarTema();
    iniciarModal();
    NF.carrito.actualizarContador();
    document.addEventListener('nf:carrito', NF.carrito.actualizarContador);

    const pagina = document.body.getAttribute('data-page') || '';
    if (pagina === 'catalogo') iniciarCatalogo();
    if (pagina === 'favoritos') renderFavoritos();
    wireProductButtons();
  }

  return { esc, money, url, toast, stars, renderProductoCard, ordenar, renderFavoritos, wireProductButtons, init };
})();

document.addEventListener('DOMContentLoaded', NF.app.init);
