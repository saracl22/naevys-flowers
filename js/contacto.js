window.NF = window.NF || {};

NF.contacto = (function () {
  const CLAVE = 'contactos';

  function iniciar(formSel, statusSel) {
    const form = document.querySelector(formSel);
    const status = document.querySelector(statusSel);
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const nombre = (form.elements['nombre'].value || '').trim();
      const correo = (form.elements['correo'].value || '').trim();
      const telefono = (form.elements['telefono'] ? form.elements['telefono'].value : '').trim();
      const asunto = (form.elements['asunto'] ? form.elements['asunto'].value : '').trim();
      const mensaje = (form.elements['mensaje'].value || '').trim();
      if (!nombre || !correo || !asunto || !mensaje) { set(status, 'error', 'Completa los campos obligatorios.'); return; }
      if (!NF.autenticacion.emailValido(correo)) { set(status, 'error', 'Correo no válido.'); return; }
      const l = NF.almacenamiento.leer(CLAVE, []);
      l.push({ nombre, correo, telefono, asunto, mensaje, fecha: new Date().toISOString() });
      NF.almacenamiento.escribir(CLAVE, l);
      set(status, 'success', 'Mensaje enviado correctamente.');
      form.reset();
    });
  }

  function set(el, clase, msg) { if (el) { el.className = 'form-status is-' + clase; el.textContent = msg; } }

  return { iniciar };
})();
