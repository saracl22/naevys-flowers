document.addEventListener('DOMContentLoaded', renderResumen);
    function renderResumen() {
      var lineas = NF.carrito.detalle(); var c = document.querySelector('#checkout-summary');
      if (!lineas.length) { c.innerHTML = '<p class="empty">Tu carrito está vacío.</p><p><a class="btn btn-primary" href="catalogo.html">Ir al catálogo</a></p>'; document.querySelector('#checkout-form').style.display = 'none'; return; }
      var html = '<div class="form-card"><h3 class="form-title">Resumen de productos</h3><ul class="checkout-summary">';
      lineas.forEach(function (l) { html += '<li>' + (l.imagen ? '<img src="' + NF.app.esc(NF.app.url(l.imagen)) + '" alt="">' : '') + '<span>' + NF.app.esc(l.nombre) + '</span><span>×' + l.cantidad + '</span><span>' + NF.app.money(l.precioUnitario) + '</span><strong>' + NF.app.money(l.subtotal) + '</strong></li>'; });
      html += '</ul><p>Subtotal: <strong>' + NF.app.money(NF.carrito.subtotal()) + '</strong></p><p class="cart-total">Total: <strong>' + NF.app.money(NF.carrito.total()) + '</strong></p></div>';
      c.innerHTML = html;
    }
    document.querySelector('#checkout-form').addEventListener('submit', function (e) {
      e.preventDefault();
      var lineas = NF.carrito.detalle(); var status = document.querySelector('#checkout-status');
      if (!lineas.length) { status.className = 'form-status is-error'; status.textContent = 'Tu carrito está vacío.'; return; }
      var nombre = document.querySelector('#nombre').value.trim(); var direccion = document.querySelector('#direccion').value.trim(); var telefono = document.querySelector('#telefono').value.trim();
      if (!nombre || !direccion || !telefono) { status.className = 'form-status is-error'; status.textContent = 'Completa nombre, dirección y teléfono.'; return; }
      var metodo = document.querySelector('input[name=metodo_pago]:checked').value;
      var pedido = NF.pedidos.crear({ productos: lineas, subtotal: NF.carrito.subtotal(), total: NF.carrito.total(), cliente: nombre, correo: document.querySelector('#correo').value.trim(), direccion: direccion + (document.querySelector('#indicaciones').value.trim() ? ' · ' + document.querySelector('#indicaciones').value.trim() : ''), telefono: telefono, metodoPago: metodo });
      NF.carrito.vaciar();
      location.href = 'confirmacion.html?num=' + encodeURIComponent(pedido.numero);
    });
  