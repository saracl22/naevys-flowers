document.addEventListener('DOMContentLoaded', function () {
      var id = new URLSearchParams(location.search).get('id');
      var p = NF.productos.obtener(id);
      var c = document.querySelector('#producto-detalle');
      if (!p) { c.innerHTML = '<h1>Producto no encontrado</h1><p><a href="catalogo.html">Volver al catálogo</a></p>'; return; }
      var disp = NF.productos.esDisponible(p); var fav = NF.favoritos.contiene(p.id); var cal = NF.calificaciones.obtener(p.id);
      c.innerHTML =
        '<a class="back-link" href="catalogo.html">← Volver</a>' +
        '<div class="product-detail"><div class="product-detail-media"><img src="' + NF.app.esc(NF.app.url(p.imagen)) + '" alt="' + NF.app.esc(p.nombre) + '" data-full="' + NF.app.esc(NF.app.url(p.imagen)) + '"></div>' +
        '<div class="product-detail-info"><span class="product-tag">' + NF.app.esc(NF.productos.nombreCategoria(p.categoria)) + '</span>' +
        '<h1 class="section-title">' + NF.app.esc(p.nombre) + '</h1>' +
        '<div class="rating rating-lg">' + NF.app.stars(cal) + '<small>tu calificación</small></div>' +
        '<div class="star-picker" data-star-picker="' + NF.app.esc(p.id) + '">' + NF.app.stars(0) + '</div>' +
        '<p class="product-price-lg">' + NF.app.money(p.precio) + '</p>' +
        '<p><span class="stock ' + (disp ? 'in' : 'out') + '">' + (disp ? 'Disponible' : 'Agotado') + '</span> · Stock: ' + (p.stock == null ? '—' : p.stock) + '</p>' +
        '<p class="product-desc-full">' + NF.app.esc(p.descripcion) + '</p>' +
        (p.demo ? '<p class="demo-flag">Demo · datos editables · no verificado visualmente</p>' : '') +
        '<div class="add-cart-detail"><label for="cantidad">Cantidad</label><input type="number" id="cantidad" value="1" min="1" max="' + (p.stock || 1) + '"><button class="btn btn-primary" type="button" id="add-detalle" ' + (disp ? '' : 'disabled') + '>Agregar al carrito</button></div>' +
        '<button class="btn btn-ghost" type="button" id="fav-detalle">♥ ' + (fav ? 'Quitar de favoritos' : 'Agregar a favoritos') + '</button></div></div>';
      document.querySelector('#add-detalle').addEventListener('click', function () { var r = NF.carrito.agregar(p.id, parseInt(document.querySelector('#cantidad').value, 10) || 1); NF.app.toast(r.mensaje, r.ok ? 'ok' : 'error'); });
      document.querySelector('#fav-detalle').addEventListener('click', function () { NF.favoritos.alternar(p.id); location.reload(); });
      NF.app.wireProductButtons();
    });
  