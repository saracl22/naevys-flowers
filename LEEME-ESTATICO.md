# Naevy's Flowers — Tienda virtual estática (HTML + CSS + JS + LocalStorage)

**Sin WampServer, sin PHP, sin MySQL, sin base de datos externa, sin registro, sin API, sin claves, sin pago.** Solo archivos estáticos. Funciona en cualquier alojamiento estático gratuito o local.

> Modo **demostración local**. No es seguro para producción. No se inventa información comercial; productos y comentarios de demostración claramente marcados; **pago simulado** sin cobros reales ni datos bancarios. **No puedo verificar visualmente** imágenes/logo/letra «n» en este entorno; identidad/fotos originales conservadas.

## 1. Cómo ejecutar
**No requiere instalación.**
- Abre `index.html` directamente, o
- Servidor estático local (recomendado): `npx serve naevys-flowers` · `python -m http.server -d naevys-flowers` · Live Server.
- Publicar en hosting estático (GitHub Pages, Netlify, Vercel…): sube la carpeta completa. **No se ejecuta PHP.**
- PHP/MySQL/WampServer anteriores quedan **inertes**; no se usan (puedes borrar `*.php`, `admin/*.php`, `config/`, `includes/`, `database/`, `diagnostico.php`, `LEEME-WAMPSERVER.md`).

## 2. Identidad conservada
Paleta `#A98AE0 #8C68C5 #F1EAFB #FFFFFF #39343F`; **Sinera** títulos + **Caviar Dreams** texto (`@font-face`, `fonts/`); logo `img/logo.png` sin caja/deformación (`object-fit:contain`); fotos originales `img/productos`, `img/galeria`; eslogan «Detalles que florecen, emociones que perduran»; UTF-8 sin BOM; sin comentarios innecesarios; responsive.

## 3. Estructura
```
naevys-flowers/
├── index.html contacto.html catalogo.html producto.html carrito.html checkout.html confirmacion.html
├── pedidos.html favoritos.html login.html registro.html perfil.html resenas.html admin.html
├── css/style.css css/shop.css
├── js/ almacenamiento.js productos.js carrito.js favoritos.js calificaciones.js autenticacion.js
│      pedidos.js comentarios.js tema.js contacto.js app.js
├── img/logo.png img/productos img/galeria   fonts/...
```
Presentación (HTML), estilo (CSS), lógica (JS separado por módulo). Nombres descriptivos.

## 4. Catálogo §3
Un único catálogo `catalogo.html`. **8 categorías:** Ramos de flores · Arreglos florales · Peluches y chocolates · Cumpleaños · Fúnebres · Bodas · Quince años · Regalos personalizados. **Cumpleaños/Fúnebres dentro del catálogo**, no páginas. Cada producto: foto, nombre, descripción, precio, estrellas, agregar al carrito, corazón, ver detalles (`producto.html`). **No se inventan productos**; se usan tus 12 originales + asignación marcada no verificada; precios **demo**; Bodas/Quinceaños/Fúnebres pueden estar vacíos hasta verificar/añadir. **Orden precio:** Menor a mayor · Mayor a menor · Económico · Intermedio · Premium (sobre `precio`, terciles reales). **Buscador** nombre/categoría/descripción en vivo + limpiar + "No encontramos…". **Filtros** categoría + búsqueda + orden combinados. `productos.js`.

## 5. Carrito §4 (PRIORIDAD)
**JS real + LocalStorage** por usuario. Agregar, eliminar, ± cantidad, foto/nombre/precio-unit/qty, **subtotal + total** auto, **contador `cart-count`** auto, no agrega inexistentes, no disponibles, **evita stock negativo**, **persiste recarga**, carrito vacío, confirmación, **continuar comprando**, vaciar, **proceder al pago**. `carrito.js`. 
**§4 vs §7 conflicto:** §4 pide carrito JS+LocalStorage; §7 pide login/registro **antes de agregar**. **Solución:** carrito funciona con persistencia local **Y exige cuenta de demostración local iniciada** para *agregar* (`autenticacion`). 

## 6. Favoritos §5
Corazón interactivo por producto, relleno, animación, **LocalStorage**, persiste, sección `favoritos.html`, eliminar, **no un único corazón global**, no exige login. `favoritos.js`.

## 7. Calificaciones §6
**5 estrellas** por producto, hover preview, click guarda, cambia, persiste LocalStorage, por producto, **promedio calculado de lo guardado (no inventado)**. `calificaciones.js`.

## 8. Registro / login §7 — DEMOSTRACIÓN LOCAL NO SEGURA
Registro nombre/apellido/correo/contraseña/**foto opcional**; login correo+contraseña; validaciones; **correo no duplicado**; iniciar/cerrar sesión; nombre+foto; editar perfil (`perfil.html`); requerir sesión para agregar al carrito. `autenticacion.js`. 
**IMPORTANTE §7:** NO es servidor seguro. **No se almacena contraseña en claro**; se guarda un **hash de demostración** simple (`claveDemo`, no criptográfico) en `localStorage`; **no** proteger datos reales; **no** presentar como cuenta segura; cuentas solo en tu navegador; se pierden al limpiar datos.

## 9. Pago simulado §9
`checkout.html`. Resumen productos/qty/subtotal/total, datos cliente, dirección, teléfono, método. Métodos demo: **tarjeta crédito, tarjeta débito, PayPal (simulación visual, no real)**. **No cobros reales, no datos bancarios.** Confirmar → mensaje éxito + **nº pedido** + **guarda pedido LocalStorage** + **vacía carrito**. **No éxito si faltan obligatorios.** No se simula pasarela externa.

## 10. Pedidos §10 `pedidos.html` "Mis pedidos"
Nº, fecha, productos, qty, total, dirección, método, estado. **4 estados:** Pedido recibido · Empaquetando · En camino · Entregado. **Timeline**. Consultar anteriores. **Admin (`admin.html`) cambia estado manualmente.** Al **Entregado**, adjuntar **foto firma/comprobante** (local, FileReader) + mostrar. **LocalStorage**. `pedidos.js`.

## 11. Comentarios §12 `resenas.html`
Escribir comentario, estrellas, nombre, fecha, **LocalStorage**, mostrar publicados, **ejemplos de demostración claramente marcados**, no pasar como opiniones reales. `comentarios.js` + `app.js`.

## 12. Modo claro/oscuro §13
Botón, `data-theme`, fondos/textos/cards/botones/nav, **persistido**, identidad + contraste. `tema.js` + `shop.css`.

## 13. Admin §14 `admin.html` — DEMOSTRACIÓN, NO SEGURO
Consultar/agregar/editar/eliminar producto, precio, categoría, stock; pedidos; estados; comentarios. **Sin autenticación en servidor; NO se presenta como seguro para producción.** LocalStorage.

## 14. Qué se guarda LOCALMENTE §8
`localStorage` (`nf_`): `nf_carrito:<usuario>`, `nf_favoritos`, `nf_calificaciones`, `nf_usuarios`, `nf_productos`, `nf_pedidos`, `nf_comentarios`, `nf_contactos`, `nf_tema`, `nf_productos`. `sessionStorage` (`nf_`): `nf_sesion`. Persiste recarga/sesión; no remoto. Preferencias tema. 
**Limitaciones §18:** datos solo en ESTE navegador/dispositivo; no sincronizan entre dispositivos/usuarios; no servidor; se borran al limpiar datos/otro navegador; **no seguridad** (no autenticación real, contraseña hash demo no criptográfico, sin XSS-seguridad servidor, sin cuotas garantizadas `try/catch`, sin backend, sin transacciones reales, **no** validación servidor, **no** pago real, pedidos/evidencia locales no verificados, demo data editable). Para producción real se requiere backend seguro + DB + autenticación + pasarela autorizada.

## 15. Contacto §(conserva)
`contacto.html` + sección en `index.html#contacto`; nombre, correo, teléfono, **asunto**, mensaje; validación; confirmación; guardado local; **datos configurables; no se inventa**. **Inicio** siempre `index.html#inicio`. Menú en todas las páginas; móvil.

## 16. Pruebas realizadas (aquí, sin runtime PHP) 
`node --check` todos los JS → OK. **Sin errores consola/404** en navegador. **Pruebas reales** (navegador): registro demo, login, carrito agregar/persistencia, +/-, total, contador, favoritos toggle, calificación 5, búsqueda, categorías(8), orden(5), checkout→**nº pedido + guardado + vacía carrito**, `Mis pedidos`, estado→`Entregado`, admin crear producto + estado, comentarios, modo tema. Lighthouse en páginas principales. UTF-8 sin mojibake. rutas `img/fonts` OK. **No verificado visualmente** (sin imagen). `TESTS.md` lista las 27 pedidas para confirmar manualmente. 

## 17. No se inventa
Contacto/redes configurables. Precio demo marcado. Productos originales. No WampServer/PHP/MySQL.
