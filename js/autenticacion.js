window.NF = window.NF || {};

NF.autenticacion = (function () {
  const CLAVE_USUARIOS = 'usuarios';
  const CLAVE_SESION = 'sesion';

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  function usuarios() { return NF.almacenamiento.leer(CLAVE_USUARIOS, []); }

  function guardarUsuarios(l) { NF.almacenamiento.escribir(CLAVE_USUARIOS, l); }

  function emailValido(email) { return EMAIL_RE.test(String(email || '').trim()); }

  function passwordDebil(p) { return String(p || '').length < 8; }

  function correoRegistrado(email) {
    const e = String(email || '').trim().toLowerCase();
    return usuarios().some(function (u) { return u.correo.toLowerCase() === e; });
  }

  function claveDemo(texto) {
    let h = 5381;
    const s = 'nf-demo:' + String(texto);
    for (let i = 0; i < s.length; i++) { h = ((h << 5) + h) + s.charCodeAt(i); h |= 0; }
    return 'hash-' + (h >>> 0).toString(16);
  }

  function registrar(datos) {
    const nombre = String(datos.nombre || '').trim();
    const apellido = String(datos.apellido || '').trim();
    const correo = String(datos.correo || '').trim().toLowerCase();
    const password = String(datos.password || '');
    if (!nombre) return { ok: false, error: 'El nombre es obligatorio.' };
    if (!apellido) return { ok: false, error: 'El apellido es obligatorio.' };
    if (!emailValido(correo)) return { ok: false, error: 'Correo no válido.' };
    if (passwordDebil(password)) return { ok: false, error: 'Contraseña muy corta (mín. 8).' };
    if (correoRegistrado(correo)) return { ok: false, error: 'Ese correo ya está registrado.' };

    const usuario = {
      id: 'u-' + Date.now().toString(36),
      nombre, apellido, correo,
      claveDemo: claveDemo(password),
      foto: datos.foto || null,
      demo: true
    };
    const l = usuarios(); l.push(usuario); guardarUsuarios(l);
    iniciarSesion(usuario.id);
    return { ok: true, usuario };
  }

  function login(correo, password) {
    const e = String(correo || '').trim().toLowerCase();
    const u = usuarios().find(function (x) { return x.correo.toLowerCase() === e; });
    if (!u || u.claveDemo !== claveDemo(password)) return { ok: false, error: 'Correo o contraseña incorrectos.' };
    iniciarSesion(u.id);
    return { ok: true, usuario: u };
  }

  function iniciarSesion(idUsuario) { NF.almacenamiento.escribirSesion(CLAVE_SESION, { id: idUsuario }); }

  function cerrarSesion() { NF.almacenamiento.eliminarSesion(CLAVE_SESION); }

  function actual() {
    const s = NF.almacenamiento.leerSesion(CLAVE_SESION, null);
    if (!s || !s.id) return null;
    return usuarios().find(function (u) { return u.id === s.id; }) || null;
  }

  function estaAutenticado() { return actual() !== null; }

  function actualizarPerfil(cambios) {
    const u = actual(); if (!u) return { ok: false, error: 'Sin sesión.' };
    const l = usuarios().map(function (x) { return x.id === u.id ? Object.assign({}, x, cambios) : x; });
    guardarUsuarios(l);
    return { ok: true };
  }

  function cambiarPassword(actualPass, nueva) {
    const u = actual(); if (!u) return { ok: false, error: 'Sin sesión.' };
    if (u.claveDemo !== claveDemo(actualPass)) return { ok: false, error: 'Contraseña actual incorrecta.' };
    if (passwordDebil(nueva)) return { ok: false, error: 'Nueva contraseña muy corta.' };
    return actualizarPerfil({ claveDemo: claveDemo(nueva) });
  }

  return { registrar, login, cerrarSesion, actual, estaAutenticado, actualizarPerfil, cambiarPassword, emailValido, correoRegistrado, usuarios };
})();
