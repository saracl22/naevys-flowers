document.addEventListener('DOMContentLoaded', render);
    function render() {
      var lista = NF.pedidos.lista(); var c = document.querySelector('#pedidos-list');
      if (!lista.length) { c.innerHTML = '<p class="empty">No tienes pedidos.</p><p><a class="btn btn-primary" href="catalogo.html">Ver catálogo</a></p>'; return; }
      var estados = NF.pedidos.ESTADOS;
      c.innerHTML = lista.map(function (p) {
        var idx = estados.indexOf(p.estado); if (idx < 0) idx = 0;
        var tl = '<ol class="timeline">' + estados.map(function (s, i) { return '<li class="' + (i < idx ? 'done' : (i === idx ? 'current' : 'pending')) + '"><span class="dot"></span><span class="t-label">' + NF.app.esc(s) + '</span></li>'; }).join('') + '</ol>';
        var prods = (p.productos || []).map(function (l) { return '<li>' + NF.app.esc(l.nombre || '') + ' ×' + l.cantidad + ' — ' + NF.app.money(l.subtotal) + '</li>'; }).join('');
        var evid = p.comprobanteEntrega ? '<figure><img src="' + p.comprobanteEntrega + '" alt="Comprobante de entrega" style="max-width:240px"><figcaption>Comprobante/firma</figcaption></figure>' : '';
        return '<article class="order-card"><div class="order-head"><h2>' + NF.app.esc(p.numero) + '</h2><span class="badge">' + NF.app.esc(p.estado) + '</span></div>' +
          '<p>Fecha: ' + new Date(p.fecha).toLocaleString('es-CO') + ' · Total: ' + NF.app.money(p.total) + ' · Método: ' + NF.app.esc(p.metodoPago) + '</p>' +
          '<p>Dirección: ' + NF.app.esc(p.direccion) + ' · Teléfono: ' + NF.app.esc(p.telefono) + '</p>' +
          tl + '<ul class="track-list">' + prods + '</ul>' +
          (p.estado === 'Entregado' ? '<div class="evidence"><h4 class="form-title">Evidencia</h4>' + (evid || '<p>Sin comprobante.</p>') +
            '<div class="form-field"><label>Adjuntar foto firma/comprobante (local)</label><input type="file" accept="image/*" data-adjuntar="' + NF.app.esc(p.numero) + '"></div></div>' : '') +
          '</article>';
      }).join('');
      c.querySelectorAll('[data-adjuntar]').forEach(function (inp) { inp.addEventListener('change', function () { var f = inp.files[0]; if (!f) return; var r = new FileReader(); r.onload = function () { NF.pedidos.adjuntarComprobante(inp.getAttribute('data-adjuntar'), r.result); render(); }; r.readAsDataURL(f); }); });
    }
  