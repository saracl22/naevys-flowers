document.addEventListener('DOMContentLoaded', render);
    function render() {
      renderCart(); renderFavs();
    }
    function renderCart() {
      var c = document.querySelector('#cart-content'); var lineas = NF.carrito.detalle();
      if (!lineas.length) { c.innerHTML = '<p class="empty">Tu carrito está vacío.</p><p><a class="btn btn-primary" href="catalogo.html">Continuar comprando</a></p>'; return; }
      var html = '<div class="cart-layout"><div class="cart-items">';
      lineas.forEach(function (l) {
        html += '<article class="cart-item"><div class="cart-thumb">' + (l.imagen ? '<img src="' + NF.app.esc(NF.app.url(l.imagen)) + '" alt="">' : '') + '</div>' +
          '<div class="cart-info"><h3>' + NF.app.esc(l.nombre || '') + '</h3><p class="cart-unit">Precio: ' + NF.app.money(l.precioUnitario) + '</p><p class="cart-line">Subtotal: ' + NF.app.money(l.subtotal) + '</p>' + (!l.existe ? '<span class="stock out">Producto no disponible</span>' : '') + '</div>' +
          '<div class="qty-form"><button class="qty-btn" data-down="' + NF.app.esc(l.id) + '" aria-label="Disminuir">−</button><span class="qty">' + l.cantidad + '</span><button class="qty-btn" data-up="' + NF.app.esc(l.id) + '" aria-label="Aumentar">+</button></div>' +
          '<button class="btn btn-ghost btn-sm" data-remove="' + NF.app.esc(l.id) + '">Eliminar</button></article>';
      });
      html += '</div><aside class="cart-summary"><h3 class="form-title">Resumen</h3><p>Artículos: <strong>' + NF.carrito.totalUnidades() + '</strong></p><p class="cart-total">Total: <strong>' + NF.app.money(NF.carrito.total()) + '</strong></p>' +
        '<button class="btn btn-ghost btn-block" id="vaciar">Vaciar carrito</button><a class="btn btn-secondary btn-block" href="catalogo.html">Continuar comprando</a><a class="btn btn-primary btn-block" href="checkout.html">Proceder al pago</a></aside></div>';
      c.innerHTML = html;
      c.querySelectorAll('[data-up]').forEach(function (b) { b.addEventListener('click', function () { NF.carrito.aumentar(b.getAttribute('data-up')); renderCart(); }); });
      c.querySelectorAll('[data-down]').forEach(function (b) { b.addEventListener('click', function () { NF.carrito.disminuir(b.getAttribute('data-down')); renderCart(); }); });
      c.querySelectorAll('[data-remove]').forEach(function (b) { b.addEventListener('click', function () { NF.carrito.eliminar(b.getAttribute('data-remove')); renderCart(); }); });
      c.querySelector('#vaciar').addEventListener('click', function () { NF.carrito.vaciar(); renderCart(); });
    }
    function renderFavs() {
      var c = document.querySelector('#fav-content'); var lista = NF.favoritos.productos();
      if (!lista.length) { c.innerHTML = '<p class="empty">No tienes favoritos.</p>'; return; }
      c.innerHTML = '<div class="products-grid">' + lista.map(function (p) {
        return '<article class="product-card"><div class="product-media">' + (p.imagen ? '<img src="' + NF.app.esc(NF.app.url(p.imagen)) + '" alt="' + NF.app.esc(p.nombre) + '">' : '') + '</div><div class="product-body"><h3 class="product-name">' + NF.app.esc(p.nombre) + '</h3><p class="product-price">' + NF.app.money(p.precio) + '</p><div class="product-actions"><button class="btn btn-primary btn-sm" data-fav-add="' + NF.app.esc(p.id) + '">Agregar al carrito</button><button class="btn btn-ghost btn-sm" data-fav-remove="' + NF.app.esc(p.id) + '">Quitar de favoritos</button></div></div></article>';
      }).join('') + '</div>';
      c.querySelectorAll('[data-fav-add]').forEach(function (b) { b.addEventListener('click', function () { var r = NF.carrito.agregar(b.getAttribute('data-fav-add'), 1); NF.app.toast(r.mensaje, r.ok ? 'ok' : 'error'); renderCart(); }); });
      c.querySelectorAll('[data-fav-remove]').forEach(function (b) { b.addEventListener('click', function () { NF.favoritos.eliminar(b.getAttribute('data-fav-remove')); renderFavs(); }); });
    }
  