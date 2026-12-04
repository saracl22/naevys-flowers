# Naevy's Flowers — Tienda virtual (PHP + MySQL + WampServer)

Ampliación de la web estática original conservando identidad visual, CSS, JS, logo, fuentes y **fotografías originales**. Backend **PHP 8 + MySQL**. **No se reconstruyó desde cero**: la página estática original `index.html` se conserva intacta; se añade `index.php` con el mismo diseño + secciones.

> **Entorno:** no se pudo ejecutar aquí (no hay PHP/MySQL/WampServer en este entorno). El código está escrito para funcionar en WampServer; **ejecuta las pruebas abajo en tu equipo**. No se afirma que las pruebas se hayan corrido aquí. **No se inventa información comercial**; productos/reseñas de demostración claramente marcados y editables. **Pago simulado**, sin cobros reales ni datos bancarios.

---

## 1. Requisitos
- **WampServer 3.3+** (PHP **8.1+**, MySQL 5.7/8.0, Apache). Activa `mysqli`, `mbstring`, `fileinfo`, `gd`.
- Carpeta del proyecto: **`C:\wamp64\www\naevys-flowers\`**.

## 2. Instalación en WampServer
1. Copia **todo** `naevys-flowers/` en `C:\wamp64\www\naevys-flowers\`.
2. Arranca WampServer (icono verde). `config/config.php` ya trae valores WampServer por defecto: `DB_HOST=127.0.0.1`, `DB_NAME=naevys_flowers`, `DB_USER=root`, `DB_PASS=''`. Ajusta `DB_PASS` si tu MySQL tiene contraseña.
   - `BASE_URL` se **autodetecta**. No edites salvo reescrituras especiales.
   - Contacto/redes/WhatsApp en `config.php` quedan **vacíos/configurables** (no se inventa).
3. **`uploads/`** debe ser escribible por Apache.

## 3. Crear e importar la base de datos
1. `http://localhost/phpmyadmin`
2. Crea DB `naevys_flowers` (utf8mb4) o usa la sentencia `CREATE DATABASE` del SQL.
3. Selecciona `naevys_flowers` → **Importar** → `database/naevys_flowers.sql` → Continuar.
   - El SQL crea **todas** las tablas + FKs + `CHECK`, seeds **8 categorías**, **productos de demostración** (`es_demostracion=1`, fotos originales, precios demo editables) y **reseñas de demostración**.
   - CLI: `mysql -u root naevys_flowers < database/naevys_flowers.sql`.
4. **Admin inicial:** el seed crea `admin@example.com`. Su `contraseña_hash` es `CAMBIAR_HASH_CON_password_hash` (NO sirve). Genera un hash real y actualiza:
   ```
   php -r "echo password_hash('TU_CONTRASEÑA_SEGURA', PASSWORD_DEFAULT);"
   ```
   ```sql
   UPDATE usuarios SET contraseña_hash='<hash_generado>' WHERE correo='admin@example.com';
   ```
   Luego inicia sesión como admin. **Cambia la contraseña después.** No se guarda contraseña en claro.

## 4. Abrir en el navegador
- Tienda: **`http://localhost/naevys-flowers/`** (o `index.php`). Web estática original: `index.html`.
- Registro `registro.php`, login `login.php`, perfil `perfil.php`, catálogo `catalogo.php`, favoritos `favoritos.php`, carrito `carrito.php`, pago `pago.php`, confirmación `confirmacion.php`, seguimiento `seguimiento.php`, reseñas `resenas.php`, contacto `contacto.php`, **admin `admin/`** (solo `rol='admin'`, `require_admin()` en servidor).
- **GitHub Pages NO ejecuta PHP.** Para publicar el sistema completo usa un servidor con **PHP + MySQL**.

## 5. Estructura
```
naevys-flowers/
├── index.html (original intacto) ├── index.php ├── catalogo.php ├── producto.php
├── carrito.php ├── pago.php ├── confirmacion.php ├── registro.php ├── login.php ├── logout.php
├── perfil.php ├── favoritos.php ├── seguimiento.php ├── resenas.php ├── contacto.php
├── admin/ (index, productos, categorias, pedidos, usuarios, resenas)
├── config/ (config.php, config.example.php, database.php, helpers.php)
├── includes/ (auth, header, footer, nav, upload, producto-card)
├── css/ (style.css + shop.css) ├── js/ (script.js + shop.js)
├── img/ ├── fonts/ ├── uploads/ └── database/naevys_flowers.sql
```

## 6. Seguridad implementada
Sesiones PHP (`session_regenerate_id`, HttpOnly, SameSite); `password_hash`/`password_verify`; **prepared statements** (`mysqli`); validación cliente + **servidor**; `htmlspecialchars`; **CSRF**; `require_login`/`require_admin` server-side; **no** acceso a pedidos ajenos (`user_owns_order`); evidencia visible solo cliente dueño + admin; **no** almacena número completo de tarjeta/CVV/contraseña bancaria; subida validada (MIME real `finfo`, extensión, tamaño, `getimagesize`, nombre aleatorio, fuera de ejecución, `.htaccess`); `uploads/.htaccess` + `index.php`; **transacciones** (`db_transaction`) al confirmar pedido + `SELECT ... FOR UPDATE` stock; **idempotencia** (`clave_idempotencia` única + token de sesión); `SIMULATED_PAYMENT`.

## 7. Pago simulado
PayPal / Tarjeta crédito / Tarjeta débito. Datos ficticios. **Resultado simulado aprobado/rechazado** elegible. **No** cobros reales ni PayPal real. Resultado guardado en `pagos` + `pedidos.estado_pago` + `seguimiento`. Número de pedido `NF-…`. Stock reducido + carrito vaciado en transacción solo si aprobado.

## 8. Seguimiento
Estados: **Pedido recibido → Preparando pedido → Empaquetando → Pedido enviado → En camino → Entregado**. Timeline visual + historial (estado/fecha/hora/descripción). **Evidencia de entrega**: foto + firma de recepción (subidas por **admin/repartidor autorizado**, no por cliente) + fecha/hora. Visible solo cliente dueño + admin. Cliente **no** puede modificar estado ni cargar evidencia oficial.

## 9. Modo claro / oscuro
Toggle en encabezado; persistente `localStorage('nf_theme')`; aplica a **todas** las secciones. `data-theme="light|dark"`.

## 10. Pruebas (correr en WampServer — lista de 27; resultados según tu entorno)
1 Registro · 2 Login · 3 Logout · 4 Edición perfil · 5 Cambio foto · 6 Cambio contraseña · 7 Búsqueda (nombre/categoría/tipo/palabras, en vivo + servidor) · 8 Filtros 8 categorías · 9 Orden precio (barato/intermedio/caro con DB) · 10 Favoritos + quitar · 11 Animación corazón · 12 Favoritos requieren login · 13 Carrito agregar · 14 Carrito requiere login · 15 Eliminar · 16 Cantidades ± · 17 Total · 18 Contador carrito · 19 Persistencia logout/login · 20 Vaciar · 21 Continuar comprando · 22 Proceder al pago · 23 Checkout entrega · 24 Método PayPal/tarjeta · 25 Pago simulado aprobado/rechazado · 26 Nº pedido + guardado · 27 Seguimiento + evidencia · +reseñas 5★ + promedio · +modo oscuro · +admin productos · +admin pedidos · +admin usuarios · +admin reseñas · +responsive · +no inyección SQL/CSRF.
Ver `TESTS.md`.

## 11. Conservado
Paleta, Sinera + Caviar Dreams, logo, fotos originales, secciones, galería uniforme + modal, formulario contacto, hero, responsive, accesibilidad. **Cumpleaños y arreglos fúnebres** = **categorías dentro del catálogo** (filtros), **no** menú independiente. **Contacto** = campos configurables, no se inventa.
