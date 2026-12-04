window.NF = window.NF || {};

NF.tema = (function () {
  const CLAVE = 'tema';

  function aplicar(tema) {
    document.documentElement.setAttribute('data-theme', tema);
    NF.almacenamiento.escribir(CLAVE, tema);
    document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
      b.setAttribute('aria-pressed', tema === 'dark' ? 'true' : 'false');
    });
  }

  function iniciar() {
    const guardado = NF.almacenamiento.leer(CLAVE, null);
    const preferido = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    aplicar(guardado || preferido);
  }

  function alternar() { aplicar(actual() === 'dark' ? 'light' : 'dark'); }

  function actual() { return document.documentElement.getAttribute('data-theme') || 'light'; }

  return { iniciar, alternar, aplicar, actual };
})();

(function () {
  try {
    const t = JSON.parse(localStorage.getItem('nf_tema'));
    if (t === 'dark' || t === 'light') document.documentElement.setAttribute('data-theme', t);
  } catch (e) {}
})();
