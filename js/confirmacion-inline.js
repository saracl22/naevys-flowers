document.addEventListener('DOMContentLoaded', function () {
      var num = new URLSearchParams(location.search).get('num'); var p = NF.pedidos.obtener(num);
      var c = document.querySelector('#confirm');
      if (!p) { c.innerHTML = '<h1>Pedido no encontrado</h1><p><a href="pedidos.html">Mis pedidos</a></p>'; return; }
      c.innerHTML = '<p class="eyebrow">Confirmación</p><h1 class="section-title">¡Compra simulada exitosa!</h1><p>No se realizó ningún cobro real.</p><p class="order-number">Número de pedido: <strong>' + NF.app.esc(p.numero) + '</strong></p><p>Estado: <strong>' + NF.app.esc(p.estado) + '</strong> · Total: <strong>' + NF.app.money(p.total) + '</strong></p><p class="demo-flag">Pedido de demostración local</p><p><a class="btn btn-primary" href="pedidos.html">Mis pedidos</a> <a class="btn btn-secondary" href="catalogo.html">Seguir comprando</a></p>';
    });
  