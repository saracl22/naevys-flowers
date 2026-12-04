window.NF = window.NF || {};

NF.favoritos = (function () {
  const CLAVE = 'favoritos';

  function lista() { return NF.almacenamiento.leer(CLAVE, []); }

  function guardar(l) { NF.almacenamiento.escribir(CLAVE, l); document.dispatchEvent(new CustomEvent('nf:favoritos')); }

  function contiene(idProducto) { return lista().some(function (id) { return String(id) === String(idProducto); }); }

  function alternar(idProducto) {
    if (!NF.productos.existe(idProducto)) return { ok: false };
    const l = lista();
    const i = l.findIndex(function (id) { return String(id) === String(idProducto); });
    let activo;
    if (i >= 0) { l.splice(i, 1); activo = false; } else { l.push(String(idProducto)); activo = true; }
    guardar(l);
    return { ok: true, activo };
  }

  function eliminar(idProducto) { guardar(lista().filter(function (id) { return String(id) !== String(idProducto); })); }

  function productos() { return lista().map(function (id) { return NF.productos.obtener(id); }).filter(Boolean); }

  return { lista, contiene, alternar, eliminar, productos };
})();
