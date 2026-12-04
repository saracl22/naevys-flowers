window.NF = window.NF || {};

NF.pedidos = (function () {
  const CLAVE = 'pedidos';
  const ESTADOS = ['Pedido recibido', 'Empaquetando', 'En camino', 'Entregado'];

  function lista() { return NF.almacenamiento.leer(CLAVE, []); }

  function guardar(l) { NF.almacenamiento.escribir(CLAVE, l); document.dispatchEvent(new CustomEvent('nf:pedidos')); }

  function numeroPedido() {
    const n = lista().length + 1;
    return 'NF-' + String(n).padStart(5, '0');
  }

  function crear(datos) {
    const pedido = {
      numero: numeroPedido(),
      fecha: new Date().toISOString(),
      productos: datos.productos,
      subtotal: datos.subtotal,
      total: datos.total,
      cliente: datos.cliente,
      direccion: datos.direccion,
      telefono: datos.telefono,
      metodoPago: datos.metodoPago,
      estado: 'Pedido recibido',
      comprobanteEntrega: null,
      demo: true
    };
    const l = lista(); l.unshift(pedido); guardar(l);
    return pedido;
  }

  function actualizarEstado(numero, estado) {
    if (!ESTADOS.includes(estado)) return false;
    const l = lista().map(function (p) { return p.numero === numero ? Object.assign({}, p, { estado }) : p; });
    guardar(l); return true;
  }

  function adjuntarComprobante(numero, dataUrl) {
    const l = lista().map(function (p) { return p.numero === numero ? Object.assign({}, p, { comprobanteEntrega: dataUrl }) : p; });
    guardar(l); return true;
  }

  function obtener(numero) { return lista().find(function (p) { return p.numero === numero; }) || null; }

  return { lista, crear, actualizarEstado, adjuntarComprobante, obtener, ESTADOS };
})();
