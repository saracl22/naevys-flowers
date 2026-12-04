window.NF = window.NF || {};

NF.almacenamiento = (function () {
  const PREFIJO = 'nf_';

  function leer(clave, porDefecto) {
    try {
      const raw = localStorage.getItem(PREFIJO + clave);
      return raw === null ? porDefecto : JSON.parse(raw);
    } catch (e) { return porDefecto; }
  }

  function escribir(clave, valor) {
    try { localStorage.setItem(PREFIJO + clave, JSON.stringify(valor)); return true; }
    catch (e) { return false; }
  }

  function eliminar(clave) { try { localStorage.removeItem(PREFIJO + clave); } catch (e) {} }

  function leerSesion(clave, porDefecto) {
    try {
      const raw = sessionStorage.getItem(PREFIJO + clave);
      return raw === null ? porDefecto : JSON.parse(raw);
    } catch (e) { return porDefecto; }
  }

  function escribirSesion(clave, valor) {
    try { sessionStorage.setItem(PREFIJO + clave, JSON.stringify(valor)); return true; }
    catch (e) { return false; }
  }

  function eliminarSesion(clave) { try { sessionStorage.removeItem(PREFIJO + clave); } catch (e) {} }

  return { leer, escribir, eliminar, leerSesion, escribirSesion, eliminarSesion };
})();
