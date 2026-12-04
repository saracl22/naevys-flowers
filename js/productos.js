window.NF = window.NF || {};

NF.CATEGORIAS = [
  { id: 'ramos-de-flores', nombre: 'Ramos de flores' },
  { id: 'arreglos-florales', nombre: 'Arreglos florales' },
  { id: 'peluches-y-chocolates', nombre: 'Peluches y chocolates' },
  { id: 'cumpleanos', nombre: 'Cumpleaños' },
  { id: 'funebres', nombre: 'Fúnebres' },
  { id: 'bodas', nombre: 'Bodas' },
  { id: 'quince-anos', nombre: 'Quince años' },
  { id: 'regalos-personalizados', nombre: 'Regalos personalizados' }
];

NF.PRODUCTOS_SEED = (function () {
  const base = 'img/productos/';
  const fotos = [3,4,5,6,7,8,9,10,11,12,13,14];
  const asign = {
    3:'ramos-de-flores', 4:'ramos-de-flores',
    5:'regalos-personalizados', 6:'regalos-personalizados',
    7:'arreglos-florales', 8:'arreglos-florales',
    9:'peluches-y-chocolates', 10:'peluches-y-chocolates',
    11:'peluches-y-chocolates', 12:'peluches-y-chocolates',
    13:'regalos-personalizados', 14:'regalos-personalizados'
  };
  return fotos.map(function (n, i) {
    return {
      id: 'prod-' + n,
      nombre: 'Arreglo original ' + n,
      descripcion: 'Arreglo original de Naevy\'s Flowers. Registro de demostración; datos editables. (No verificado visualmente.)',
      precio: (10 + (i % 5) * 2) * 1000,
      imagen: base + 'producto-' + String(n).padStart(2, '0') + '.jpeg',
      categoria: asign[n],
      stock: 10,
      disponible: true,
      demo: true
    };
  });
})();

NF.productos = (function () {
  const CLAVE = 'productos';

  function todos() {
    const guardado = NF.almacenamiento.leer(CLAVE, null);
    return Array.isArray(guardado) && guardado.length ? guardado : NF.PRODUCTOS_SEED.slice();
  }

  function guardar(lista) { NF.almacenamiento.escribir(CLAVE, lista); }

  function obtener(id) { return todos().find(function (p) { return String(p.id) === String(id); }) || null; }

  function agregar(producto) { const l = todos(); l.push(producto); guardar(l); }

  function actualizar(id, cambios) { const l = todos().map(function (p) { return String(p.id) === String(id) ? Object.assign({}, p, cambios) : p; }); guardar(l); }

  function eliminar(id) { guardar(todos().filter(function (p) { return String(p.id) !== String(id); })); }

  function existe(id) { return obtener(id) !== null; }

  function nombreCategoria(id) { const c = NF.CATEGORIAS.find(function (c) { return c.id === id; }); return c ? c.nombre : id; }

  function esDisponible(p) { return p.disponible !== false && (typeof p.stock !== 'number' || p.stock > 0); }

  return { todos, guardar, obtener, agregar, actualizar, eliminar, existe, nombreCategoria, esDisponible };
})();
