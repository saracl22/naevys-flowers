# Naevy's Flowers — Sitio web

Página web comercial, **estática, responsiva y sin dependencias** para la marca
**Naevy's Flowers** (arreglos florales, ramos personalizados y regalos especiales).
HTML5 + CSS3 + JavaScript puro. No requiere servidor, build ni base de datos.

> Frase de identidad: *"Detalles que florecen, emociones que perduran"*

---

## 1. Estructura de archivos

```
naevys-flowers/
├── index.html                 ← Página principal (estructura semántica, 7 secciones)
├── css/
│   └── style.css              ← Todo el diseño (variables, @font-face, responsive)
├── js/
│   └── script.js              ← Toda la interactividad + CONFIGURACIÓN editable
├── img/
│   ├── logo.png               ← Logotipo oficial (convertido a PNG desde el original)
│   ├── productos/             ← Fotos originales de producto (img/productos/producto-*.jpeg)
│   └── galeria/               ← Fotos originales para la galería (img/galeria/gal-*.jpeg)
└── fonts/
    ├── CaviarDreams.ttf       ← Tipografía de texto
    ├── CaviarDreams_Bold.ttf  ← Caviar Dreams en negrita
    ├── CaviarDreams_Italic.ttf        ← (extra, no obligatorio)
    ├── CaviarDreams_BoldItalic.ttf    ← (extra, no obligatorio)
    └── Sinera.otf             ← Tipografía de títulos
```

**No se elimina ni se reemplaza ningún recurso original.** Las fotos originales se
copiaron conservando su contenido; los originales siguen intactos en su carpeta de
origen. Las tipografías se extrajeron de `caviar_dreams.zip` y `sinera.zip`
(provistos por la marca) y el logotipo se generó a partir del original sin
sustituirlo por imágenes externas.

---

## 2. Qué hace cada archivo

### `index.html`
Estructura semántica (`header`, `nav`, `main`, `section`, `article`, `footer`,
`form`, `button`, `label`, etc.). Contiene las **7 secciones** obligatorias:

1. **Encabezado / navegación** (`#inicio`): logotipo + nombre, menú (Inicio,
   Nosotros, Catálogo, Galería, Contacto), botón **Realizar pedido**, menú
   hamburguesa móvil.
2. **Portada / Hero** (`#hero`): foto destacada, título *Naevy's Flowers*, frase
   *Detalles que florecen, emociones que perduran*, descripción, botones
   **Explorar catálogo** y **Realizar pedido**.
3. **Nosotros** (`#nosotros`): texto sugerido, foto, tres valores
   (Creatividad, Dedicación, Personalización).
4. **Catálogo** (`#catalogo`): 12 productos con foto, nombre, descripción,
   precio editable (**Consultar precio** por defecto), **Ver detalles**,
   **Solicitar pedido**; filtros por categoría. Categorías:
   Ramos florales · Arreglos personalizados · Flores de rosas ·
   Ramos con chocolates y dulces · Arreglos con peluches · Regalos especiales.
5. **Galería** (`#galeria`): CSS Grid, hover suave, **modal** para ampliar.
6. **Contacto y pedidos** (`#contacto`): formulario + **Enviar solicitud** +
   **WhatsApp** + datos de contacto editables.
7. **Pie de página** (`#footer`): logotipo, marca, frase, enlaces, contacto
   editable, redes sociales configurables, copyright.

### `css/style.css`
- **Paleta** (variables CSS): `--morado #8C68C5`, `--lila #A98AE0`,
  `--lavanda #F1EAFB`, `--blanco #FFFFFF`, `--gris #39343F`
  (+ `--morado-oscuro #7552A8` accesible para botones/texto).
- **Tipografías** con `@font-face` (`Caviar Dreams` texto/subtítulos; `Sinera`
  títulos/detalles).
- **Flexbox + CSS Grid**; transiciones suaves; tarjetas con bordes redondeados;
  botones elegantes con `hover`; `prefers-reduced-motion`.
- **Responsive** con `@media` para escritorio / laptop / tablet / móvil
  (breakpoints 1024 / 820 / 560 px), menú desplegable móvil, imágenes y
  tipografías fluidas (`clamp`).

### `js/script.js`
JavaScript puro, comentado, en español. **Sin dependencias ni backend.**
Bloque editable **`CONFIG`** (ver sección 3).

Funcionalidades implementadas (todas reales, ningún botón decorativo):

1. **Menú responsivo** — `iniciarMenu()`: abrir/cerrar hamburguesa, cierre con
   enlace, `Esc`, clic fuera y `resize`.
2. **Filtro de productos** — `iniciarFiltros()`: filtra `.product-card` por
   `data-category`; botón **Todos** restaura.
3. **Galería con modal** — `iniciarModal()` + `abrirModal()`/`cerrarModal()`:
   ampliar foto, cerrar con botón, `Esc`, overlay; gestión de foco.
4. **Ver detalles** — `verDetalles()`: modal con foto, categoría, descripción,
   precio y botón **Solicitar pedido**.
5. **Formulario validado** — `iniciarFormulario()`, `validarCampo()`:
   campos obligatorios, **formato de correo**, teléfono, mensajes de
   error/confirmación, `aria-invalid`, validación en vivo.
6. **Pedidos por WhatsApp** — `pedirPorWhatsApp()`, `construirWhatsApp()`,
   `abrirWhatsApp()`: genera `https://wa.me/NUMERO?text=...` con producto y
   datos; per producto y general.
7. **Selector "Producto de interés"** auto-llenado (`poblarSelectProductos`),
   preselección al pulsar **Solicitar pedido**.
8. **Configuración dinámica** (`aplicarConfiguracion`): inyecta contacto y redes
   en `data-config` / `data-social`; año del copyright; **scroll-spy**; botón
   **volver arriba**.

---

## 3. Configuración (sin inventar datos)

Edita el objeto **`CONFIG`** al inicio de `js/script.js`:

```js
const CONFIG = {
  whatsapp: "",                 // NÚMERO REAL de WhatsApp, solo dígitos,
                                // formato internacional, sin +, espacios ni guiones.
                                // Ej. Colombia: "573001234567"
  whatsappSaludo: "¡Hola! Quiero hacer un pedido en Naevy's Flowers.",
  contacto: {                   // Información de contacto EDITABLE
    telefono: "+00 000 000 0000",
    correo: "correo@ejemplo.com",
    ciudad: "Tu ciudad",
  },
  redes: {                      // Enlaces de redes EDITABLES ("#" = sin configurar)
    instagram: "#",
    facebook: "#",
    whatsapp: "#",
  },
  marca: "Naevy's Flowers",
};
```

### Precios
Cada tarjeta tiene `<p class="product-price" data-price>Consultar precio</p>`.
Cámbialo por tu precio real. **No se inventan precios.**

### Formulario sin base de datos
El formulario **no envía datos a ningún servidor ni base de datos**. Tras validar,
abre **WhatsApp** con un mensaje prellenado (`https://wa.me/...?text=...`) para
completar el pedido. Si `CONFIG.whatsapp` está vacío, WhatsApp abrirá el selector
de contacto. Para un backend real, añade `fetch(...)` en el `submit`; está
indicado con comentario en el código. **No se simula un envío.**

---

## 4. Cómo verlo localmente

No necesita instalación. Opciones:

- Abre `index.html` con tu navegador, o
- Servidor estático simple:
  ```bash
  # Con Node:
  npx serve naevys-flowers
  # Con Python:
  python -m http.server -d naevys-flowers
  ```
  y visita `http://localhost:3000` (o el puerto indicado).

Las rutas de imágenes/tipografías son **relativas**, funcionan en cualquier host.

---

## 5. Publicar en GitHub Pages

1. **Crear repositorio** público en GitHub (ej. `naevys-flowers`).
2. **Subir** la carpeta `naevys-flowers/` completa (`index.html`, `css/`, `js/`,
   `img/`, `fonts/`, `README.md`). Verifica que `img/logo.png`, `img/productos/`,
   `img/galeria/` y los `.ttf`/`.otf` estén incluidos.
   ```bash
   cd naevys-flowers
   git init
   git add .
   git commit -m "Sitio web Naevy's Flowers"
   git branch -M main
   git remote add origin https://github.com/TU_USUARIO/naevys-flowers.git
   git push -u origin main
   ```
3. **Configurar el número de WhatsApp** y los datos de contacto en `CONFIG`
   (`js/script.js`) antes de publicar.
4. **Activar GitHub Pages**: repo → **Settings** → **Pages** →
   *Build and deployment* → **Source: Deploy from a branch** →
   **Branch: `main`** + carpeta **`/ (root)`** → **Save**.
5. **Esperar** el despliegue y abrir `https://TU_USUARIO.github.io/naevys-flowers/`.

> Si usas un repo llamado `TU_USUARIO.github.io`, la página queda en
> `https://TU_USUARIO.github.io/`. Con nombre `naevys-flowers`, la ruta incluye
> `/naevys-flowers/`. Todo es relativo, así que funciona en ambos casos.

---

## 6. Verificaciones realizadas

- `node --check js/script.js` → sin errores de sintaxis.
- Sin errores en consola ni peticiones 404 (recursos 100 % locales).
- Todas las imágenes cargan (sin `naturalWidth === 0`); rutas verificadas.
- Tipografías `Caviar Dreams` + `Sinera` cargadas vía `@font-face`.
- Pruebas interactivas reales en navegador: menú, filtros, modales,
  validación de formulario (vacío / email inválido / válido) y apertura de
  WhatsApp con datos.
- **Lighthouse**: Accesibilidad 100 · Best Practices 100 · SEO 100.
- Sin desbordamiento horizontal; `@media` responsive; sin elementos de ejemplo.

### Nota sobre logo y categorías
En este entorno no puedo **ver** las imágenes. `img/logo.png` se generó a partir
del original provisto (`Sin título-1-05.jpg`, que contiene la marca *Naevy's*),
sin borrar el original. Se recomienda **verificar** que sea el logotipo oficial
exacto y revisar la asignación fotográfica por categoría. Los nombres de producto
son **neutros** a propósito: no se afirma nada que no se pueda verificar en la
fotografía. **No se inventan precios ni características.**
