window.NF = window.NF || {};

NF.comentarios = (function () {
  const CLAVE = 'comentarios';

  const DEMO = [
    { id: 'demo-1', nombre: 'Cliente demostración', texto: 'Arreglos hermosos y bien presentados. (Ejemplo de demostración, no es una opinión real.)', calificacion: 5, fecha: '2026-01-01T10:00:00.000Z', demo: true },
    { id: 'demo-2', nombre: 'Cliente demostración', texto: 'Muy elegante. (Ejemplo de demostración, no es una opinión real.)', calificacion: 4, fecha: '2026-01-02T10:00:00.000Z', demo: true }
  ];

  function lista() {
    const guardado = NF.almacenamiento.leer(CLAVE, null);
    return (guardado && guardado.length ? guardado : []).concat(DEMO);
  }

  function publicar(texto, calificacion, nombre) {
    texto = String(texto || '').trim();
    calificacion = parseInt(calificacion, 10);
    if (!texto) return { ok: false, error: 'El comentario no puede estar vacío.' };
    if (isNaN(calificacion) || calificacion < 1 || calificacion > 5) return { ok: false, error: 'Selecciona de 1 a 5 estrellas.' };
    const u = NF.autenticacion.actual();
    const c = {
      id: 'c-' + Date.now().toString(36),
      nombre: nombre || (u ? (u.nombre + ' ' + u.apellido).trim() : 'Cliente'),
      texto, calificacion, fecha: new Date().toISOString(), demo: false
    };
    const guardados = NF.almacenamiento.leer(CLAVE, []);
    guardados.unshift(c); NF.almacenamiento.escribir(CLAVE, guardados);
    document.dispatchEvent(new CustomEvent('nf:comentarios'));
    return { ok: true };
  }

  return { lista, publicar };
})();
