window.NF = window.NF || {};

NF.calificaciones = (function () {
  const CLAVE = 'calificaciones';

  function mapa() { return NF.almacenamiento.leer(CLAVE, {}); }

  function guardarMapa(m) { NF.almacenamiento.escribir(CLAVE, m); }

  function obtener(idProducto) { const m = mapa(); return m[String(idProducto)] || 0; }

  function calificar(idProducto, valor) {
    valor = parseInt(valor, 10);
    if (isNaN(valor) || valor < 1 || valor > 5) return { ok: false };
    if (!NF.productos.existe(idProducto)) return { ok: false };
    const m = mapa(); m[String(idProducto)] = valor; guardarMapa(m);
    document.dispatchEvent(new CustomEvent('nf:calificacion'));
    return { ok: true, valor };
  }

  function promedio(idProducto) {
    const m = mapa(); const v = m[String(idProducto)];
    return v ? v : 0;
  }

  return { obtener, calificar, promedio };
})();
