document.addEventListener('DOMContentLoaded', function () {
      var catSel = document.querySelector('#ap-categoria');
      NF.CATEGORIAS.forEach(function (c) { var o = document.createElement('option'); o.value = c.id; o.textContent = c.nombre; catSel.appendChild(o); });
      renderProductos(); renderPedidos(); renderComentarios();

      document.querySelector('#admin-producto-form').addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.querySelector('#ap-id').value;
        var datos = { nombre: document.querySelector('#ap-nombre').value.trim(), precio: parseFloat(document.querySelector('#ap-precio').value) || 0, categoria: catSel.value, stock: parseInt(document.querySelector('#ap-stock').value, 10) || 0, descripcion: document.querySelector('#ap-desc').value.trim(), imagen: document.querySelector('#ap-imagen').value.trim() || 'img/logo.png', disponible: true, demo: true };
        if (!datos.nombre) return;
        if (id) NF.productos.actualizar(id, datos); else NF.productos.agregar(Object.assign({ id: 'prod-' + Date.now().toString(36) }, datos));
        this.reset(); document.querySelector('#ap-id').value = ''; renderProductos();
      });
      document.querySelector('#ap-cancelar').addEventListener('click', function () { document.querySelector('#admin-producto-form').reset(); document.querySelector('#ap-id').value = ''; });
    });

    function renderProductos() {
      var tb = document.querySelector('#ap-tbody');
      tb.innerHTML = NF.productos.todos().map(function (p) {
        return '<tr><td>' + (p.imagen ? '<img class="thumb" src="' + NF.app.esc(NF.app.url(p.imagen)) + '" alt="">' : '') + '</td><td>' + NF.app.esc(p.nombre) + '</td><td>' + NF.app.esc(NF.productos.nombreCategoria(p.categoria)) + '</td><td>' + NF.app.money(p.precio) + '</td><td>' + (p.stock == null ? '—' : p.stock) + '</td><td><button class="btn btn-ghost btn-sm" data-edit="' + NF.app.esc(p.id) + '">Editar</button> <button class="btn btn-ghost btn-sm" data-del="' + NF.app.esc(p.id) + '">Eliminar</button></td></tr>';
      }).join('');
      tb.querySelectorAll('[data-edit]').forEach(function (b) { b.addEventListener('click', function () { var p = NF.productos.obtener(b.getAttribute('data-edit')); document.querySelector('#ap-id').value = p.id; document.querySelector('#ap-nombre').value = p.nombre; document.querySelector('#ap-precio').value = p.precio; document.querySelector('#ap-categoria').value = p.categoria; document.querySelector('#ap-stock').value = p.stock == null ? 0 : p.stock; document.querySelector('#ap-desc').value = p.descripcion || ''; document.querySelector('#ap-imagen').value = p.imagen || ''; }); });
      tb.querySelectorAll('[data-del]').forEach(function (b) { b.addEventListener('click', function () { if (confirm('¿Eliminar producto?')) { NF.productos.eliminar(b.getAttribute('data-del')); renderProductos(); } }); });
    }

    function renderPedidos() {
      var tb = document.querySelector('#pedidos-tbody'); var estados = NF.pedidos.ESTADOS;
      tb.innerHTML = NF.pedidos.lista().map(function (p) {
        var opts = estados.map(function (s) { return '<option ' + (s === p.estado ? 'selected' : '') + '>' + s + '</option>'; }).join('');
        return '<tr><td>' + NF.app.esc(p.numero) + '</td><td>' + NF.app.esc(p.cliente || '') + '</td><td>' + NF.app.money(p.total) + '</td><td><select data-estado="' + NF.app.esc(p.numero) + '">' + opts + '</select></td><td></td></tr>';
      }).join('');
      tb.querySelectorAll('[data-estado]').forEach(function (sel) { sel.addEventListener('change', function () { NF.pedidos.actualizarEstado(sel.getAttribute('data-estado'), sel.value); renderPedidos(); }); });
    }

    function renderComentarios() {
      document.querySelector('#comentarios-list').innerHTML = NF.comentarios.lista().map(function (c) { return '<li>' + NF.app.esc(c.nombre) + ' · ' + c.calificacion + '★ · ' + NF.app.esc(c.texto) + (c.demo ? ' <em>(ejemplo)</em>' : '') + '</li>'; }).join('');
    }
  