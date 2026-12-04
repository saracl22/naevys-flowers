window.NF = window.NF || {};

NF.carrito = (function () {
  const CLAVE = 'carrito';

  function claveUsuario() {
    const u = NF.autenticacion.actual();
    return u ? u.id : 'anon';
  }

  function claveCarrito() { return CLAVE + ':' + claveUsuario(); }

  function items() { return NF.almacenamiento.leer(claveCarrito(), []); }

  function guardar(l) { NF.almacenamiento.escribir(claveCarrito(), l); emitir(); }

  function emitir() {
    const evento = new CustomEvent('nf:carrito', { detail: { items: items(), total: totalUnidades() } });
    document.dispatchEvent(evento);
    actualizarContador();
  }

  function totalUnidades() { return items().reduce(function (a, it) { return a + (it.cantidad || 0); }, 0); }

  function agregar(idProducto, cantidad) {
    if (!NF.autenticacion.estaAutenticado()) return { ok: false, error: 'auth', mensaje: 'Necesitas registrarte o iniciar sesión antes de agregar al carrito.' };
    const producto = NF.productos.obtener(idProducto);
    if (!producto || !NF.productos.existe(idProducto)) return { ok: false, error: 'inexistente', mensaje: 'Producto no existe.' };
    if (!NF.productos.esDisponible(producto)) return { ok: false, error: 'no-disponible', mensaje: 'Producto no disponible.' };

    cantidad = Math.max(1, parseInt(cantidad, 10) || 1);
    const l = items();
    const existente = l.find(function (it) { return String(it.id) === String(producto.id); });
    if (existente) { existente.cantidad += cantidad; }
    else { l.push({ id: String(producto.id), cantidad: cantidad }); }

    const stockMax = typeof producto.stock === 'number' ? producto.stock : Infinity;
    const it = l.find(function (x) { return String(x.id) === String(producto.id); });
    if (isFinite(stockMax)) it.cantidad = Math.min(it.cantidad, stockMax);

    guardar(l);
    return { ok: true, mensaje: 'Producto agregado al carrito.' };
  }

  function eliminar(idProducto) { guardar(items().filter(function (it) { return String(it.id) !== String(idProducto); })); }

  function cambiarCantidad(idProducto, cantidad) {
    cantidad = parseInt(cantidad, 10);
    if (isNaN(cantidad) || cantidad < 1) { eliminar(idProducto); return; }
    const l = items();
    const it = l.find(function (x) { return String(x.id) === String(idProducto); });
    if (!it) return;
    const p = NF.productos.obtener(idProducto);
    const max = p && typeof p.stock === 'number' ? p.stock : Infinity;
    it.cantidad = Math.max(1, Math.min(cantidad, isFinite(max) ? max : cantidad));
    guardar(l);
  }

  function aumentar(idProducto) { const it = items().find(function (x) { return String(x.id) === String(idProducto); }); if (it) cambiarCantidad(idProducto, it.cantidad + 1); }

  function disminuir(idProducto) { const it = items().find(function (x) { return String(x.id) === String(idProducto); }); if (it) cambiarCantidad(idProducto, it.cantidad - 1); }

  function vaciar() { guardar([]); }

  function detalle() {
    return items().map(function (it) {
      const p = NF.productos.obtener(it.id);
      const precio = p ? Number(p.precio) || 0 : 0;
      return Object.assign({}, p || {}, { id: it.id, cantidad: it.cantidad, precioUnitario: precio, subtotal: precio * it.cantidad, existe: !!p });
    });
  }

  function subtotal() { return detalle().reduce(function (a, l) { return a + l.subtotal; }, 0); }

  function total() { return subtotal(); }

  function actualizarContador() {
    document.querySelectorAll('[data-cart-count]').forEach(function (el) { el.textContent = String(totalUnidades()); });
  }

  return { items, totalUnidades, agregar, eliminar, cambiarCantidad, aumentar, disminuir, vaciar, detalle, subtotal, total, actualizarContador };
})();
