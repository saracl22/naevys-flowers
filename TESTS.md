# Pruebas — Naevy's Flowers (tienda virtual)

> No se ejecutó aquí (sin PHP/MySQL/WampServer). **Correr en WampServer.** Marca resultado real.
> No se afirma resultado. Base `naevys_flowers` importada + admin con hash real (ver LEEME-WAMPSERVER.md).

| # | Prueba | Cómo | Esperado | Resultado |
|---|--------|------|----------|-----------|
| 1 | Registro de usuario | registro.php completo | cuenta creada + sesión | ☐ |
| 2 | Correo duplicado | repetir correo | error | ☐ |
| 3 | Campos obligatorios | vacíos | error | ☐ |
| 4 | Correo formato | inválido | error | ☐ |
| 5 | Contraseñas no coinciden | distintas | error | ☐ |
| 6 | Contraseña segura | <8 sin número | error | ☐ |
| 7 | Foto perfil opcional | subir/no subir | guarda | ☐ |
| 8 | Contraseña con hash | inspeccionar DB | no texto plano | ☐ |
| 9 | Inicio sesión OK | login válido | sesión + nombre/foto | ☐ |
| 10 | Inicio sesión mal | datos malos | mensaje claro | ☐ |
| 11 | Cerrar sesión | logout | sesión destruida | ☐ |
| 12 | Mi perfil ver | datos | nombre/apellido/correo/foto | ☐ |
| 13 | Editar perfil | cambiar | guardado | ☐ |
| 14 | Cambiar contraseña | actual+nueva | funciona | ☐ |
| 15 | Cambiar fotografía | subir | guardado + visible | ☐ |
| 16 | Consultar pedidos/favoritos/historial | perfil | listas | ☐ |
| 17 | Búsqueda nombre | q | resultados | ☐ |
| 18 | Búsqueda categoría/tipo/palabras | q | resultados | ☐ |
| 19 | Búsqueda en vivo | escribir | resultados relacionados | ☐ |
| 20 | Sin resultados | q raro | "No encontramos productos relacionados con tu búsqueda" | ☐ |
| 21 | Buscador + filtros combinados | q + categoria + orden | combinado | ☐ |
| 22 | Filtros 8 categorías | botones | filtra | ☐ |
| 23 | Cumpleaños dentro catálogo | filtro | sin menú propio | ☐ |
| 24 | Arreglos fúnebres dentro catálogo | filtro | sin menú propio | ☐ |
| 25 | Orden precio más barato | orden=barato | ASC DB | ☐ |
| 26 | Orden precio intermedio | orden=intermedio | medio primero | ☐ |
| 27 | Orden precio más caro | orden=caro | DESC DB | ☐ |
| 28 | Producto campos completos | card | foto/nombre/desc/precio/categoría/disponibilidad/estrellas/ver detalles/fav/carrito | ☐ |
| 29 | Ver detalles | producto.php | foto + desc + precio + disponibilidad + agregar | ☐ |
| 30 | Favorito sin sesión | corazón | pide registrar/iniciar | ☐ |
| 31 | Favorito toggle | corazón | agrega/quita + animación | ☐ |
| 32 | Favorito persistente | cerrar/abrir | sigue en cuenta | ☐ |
| 33 | Favoritos consultables | favoritos.php | lista | ☐ |
| 34 | Carrito requiere login | agregar sin sesión | mensaje | ☐ |
| 35 | Agregar producto | + carrito | en DB | ☐ |
| 36 | Eliminar producto | quitar | actualiza | ☐ |
| 37 | Aumentar cantidad | + | actualiza | ☐ |
| 38 | Disminuir cantidad | − | actualiza | ☐ |
| 39 | Foto/nombre/precio/qty | carrito | visible | ☐ |
| 40 | Subtotal + total | carrito | correcto | ☐ |
| 41 | Contador carrito | header | número actualiza auto | ☐ |
| 42 | Persistencia carrito | logout/login | se conserva (DB) | ☐ |
| 43 | Vaciar carrito | botón | vacío | ☐ |
| 44 | Continuar comprando | botón | catálogo | ☐ |
| 45 | Proceder al pago | botón | pago.php | ☐ |
| 46 | Resumen pago | pago | productos/fotos/qty/precio/subtotal/total | ☐ |
| 47 | Datos cliente + entrega | form | recibe/tel/dirección/depto-municipio/indicaciones | ☐ |
| 48 | Método PayPal | radio | ok | ☐ |
| 49 | Tarjeta crédito | radio + ficticio | ok | ☐ |
| 50 | Tarjeta débito | radio + ficticio | ok | ☐ |
| 51 | Pago simulado aprobado | selección | mensaje + stock + carrito limpio | ☐ |
| 52 | Pago simulado rechazado | selección | mensaje + no cobro + pago guardado | ☐ |
| 53 | Nº pedido | confirmacion | único NF-… | ☐ |
| 54 | Resultado guardado | DB pagos | ok | ☐ |
| 55 | No datos bancarios | inspeccionar | sin tarjeta/CVV | ☐ |
| 56 | No duplicación pago | doble POST | idempotencia | ☐ |
| 57 | Registro pedidos | DB pedidos + detalle | ok | ☐ |
| 58 | Stock transaccional | confirmar | reduce con FOR UPDATE + rollback | ☐ |
| 59 | Seguimiento consultar | seguimiento.php | pedido propio | ☐ |
| 60 | No ver pedidos ajenos | id ajeno | 403 | ☐ |
| 61 | Timeline 6 estados | seguimiento | visual progreso | ☐ |
| 62 | Cada cambio estado/fecha/hora/desc | seguimiento | ok | ☐ |
| 63 | Evidencia foto | admin sube | visible cliente + admin | ☐ |
| 64 | Firma recepción | admin sube | imagen historial | ☐ |
| 65 | Fecha/hora entrega | Entregado | registrada | ☐ |
| 66 | Cliente no modifica entrega | intento | bloqueado | ☐ |
| 67 | Reseñas destacadas homepage | foto/nombre/com/calif/fecha | tarjetas | ☐ |
| 68 | Publicar reseña (login) | 5★ + comentario | guardada | ☐ |
| 69 | No reseñar sin sesión | intento | bloqueado | ☐ |
| 70 | No suplantar usuario | id_usuario | server-side | ☐ |
| 71 | Calificación 1-5 | picker | ok | ☐ |
| 72 | Promedio por producto | reseñas | calculado DB | ☐ |
| 73 | Modo claro | toggle | tema claro | ☐ |
| 74 | Modo oscuro | toggle | tema oscuro + contraste | ☐ |
| 75 | Persistencia tema | recargar | se mantiene | ☐ |
| 76 | Tema en todas secciones | navegar | aplicado | ☐ |
| 77 | Admin acceso sin sesión | URL directa | redirige/bloquea | ☐ |
| 78 | Admin acceso cliente | URL directa | 403 | ☐ |
| 79 | Admin registrar producto | form | creado | ☐ |
| 80 | Admin editar producto | form | guardado | ☐ |
| 81 | Admin eliminar producto | botón | eliminado | ☐ |
| 82 | Admin precio/foto/desc | editar | guardado | ☐ |
| 83 | Admin categorías | CRUD | ok | ☐ |
| 84 | Admin stock/disponibilidad | editar | ok | ☐ |
| 85 | Admin consultar pedidos | lista + entrega | ok | ☐ |
| 86 | Admin actualizar estado + avance | form | seguimiento | ☐ |
| 87 | Admin subir evidencia + firma | upload | guardado + visible | ☐ |
| 88 | Admin usuarios + permisos | rol | ok | ☐ |
| 89 | Admin reseñas moderar | publicada/oculta/eliminar | ok | ☐ |
| 90 | Permisos server-side | todas acciones | verificado servidor | ☐ |
| 91 | Contacto válido | form | guardado + confirmación | ☐ |
| 92 | Contacto campos | nombre/correo/tel/asunto/mensaje | ok | ☐ |
| 93 | Contacto obligatorios + email | vacío/inválido | error | ☐ |
| 94 | No inventar contacto/redes | config vacío | placeholders | ☐ |
| 95 | CSRF | POST sin token | 403 | ☐ |
| 96 | SQL injection | payloads | prepared, seguro | ☐ |
| 97 | XSS | `<script>` en campos | escapado | ☐ |
| 98 | Subida imagen tipo/tamaño | .php / grande / no-img | rechazado | ☐ |
| 99 | Responsive | móvil/tablet/desktop | sin desborde/superposición; menú móvil | ☐ |
|100 | UTF-8 + logo + fuentes + rutas | revisar | correctos (ver etapa previa) | ☐ |
