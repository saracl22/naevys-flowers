SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

CREATE DATABASE IF NOT EXISTS `naevys_flowers`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `naevys_flowers`;

DROP TABLE IF EXISTS `seguimiento`;
DROP TABLE IF EXISTS `reseñas`;
DROP TABLE IF EXISTS `pagos`;
DROP TABLE IF EXISTS `detalle_pedido`;
DROP TABLE IF EXISTS `pedidos`;
DROP TABLE IF EXISTS `detalle_carrito`;
DROP TABLE IF EXISTS `carrito`;
DROP TABLE IF EXISTS `favoritos`;
DROP TABLE IF EXISTS `productos`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `contactos`;
DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE `usuarios` (
  `id_usuario` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(80) NOT NULL,
  `apellido` VARCHAR(80) NOT NULL,
  `correo` VARCHAR(160) NOT NULL,
  `contraseña_hash` VARCHAR(255) NOT NULL,
  `foto_perfil` VARCHAR(255) NULL,
  `fecha_registro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `rol` ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  `activo` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `uq_usuarios_correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categorias` (
  `id_categoria` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `descripcion` TEXT NULL,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `uq_categorias_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `productos` (
  `id_producto` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_categoria` INT UNSIGNED NOT NULL,
  `nombre` VARCHAR(160) NOT NULL,
  `descripcion` TEXT NULL,
  `precio` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `imagen` VARCHAR(255) NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `estado` ENUM('disponible','agotado','inactivo') NOT NULL DEFAULT 'disponible',
  `fecha_registro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `es_demostracion` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_producto`),
  KEY `idx_productos_categoria` (`id_categoria`),
  KEY `idx_productos_estado` (`estado`),
  KEY `idx_productos_precio` (`precio`),
  CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_productos_precio` CHECK (`precio` >= 0),
  CONSTRAINT `chk_productos_stock` CHECK (`stock` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `carrito` (
  `id_carrito` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario` INT UNSIGNED NOT NULL,
  `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_carrito`),
  UNIQUE KEY `uq_carrito_usuario` (`id_usuario`),
  CONSTRAINT `fk_carrito_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `detalle_carrito` (
  `id_detalle` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_carrito` INT UNSIGNED NOT NULL,
  `id_producto` INT UNSIGNED NOT NULL,
  `cantidad` INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_detalle`),
  UNIQUE KEY `uq_detalle_carrito` (`id_carrito`,`id_producto`),
  KEY `idx_detalle_carrito_producto` (`id_producto`),
  CONSTRAINT `fk_detalle_carrito_carrito` FOREIGN KEY (`id_carrito`) REFERENCES `carrito` (`id_carrito`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_detalle_carrito_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `chk_detalle_carrito_cantidad` CHECK (`cantidad` >= 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `favoritos` (
  `id_favorito` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario` INT UNSIGNED NOT NULL,
  `id_producto` INT UNSIGNED NOT NULL,
  `fecha_agregado` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_favorito`),
  UNIQUE KEY `uq_favoritos_usuario_producto` (`id_usuario`,`id_producto`),
  KEY `idx_favoritos_producto` (`id_producto`),
  CONSTRAINT `fk_favoritos_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_favoritos_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pedidos` (
  `id_pedido` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario` INT UNSIGNED NOT NULL,
  `numero_pedido` VARCHAR(32) NOT NULL,
  `fecha_pedido` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `metodo_pago` ENUM('paypal','tarjeta_credito','tarjeta_debito') NOT NULL,
  `estado_pago` ENUM('pendiente','aprobado','rechazado','simulado_aprobado','simulado_rechazado') NOT NULL DEFAULT 'pendiente',
  `estado_pedido` ENUM('Pedido recibido','Preparando pedido','Empaquetando','Pedido enviado','En camino','Entregado') NOT NULL DEFAULT 'Pedido recibido',
  `direccion_entrega` VARCHAR(255) NOT NULL,
  `nombre_recibe` VARCHAR(160) NOT NULL,
  `telefono_contacto` VARCHAR(40) NOT NULL,
  `departamento_municipio` VARCHAR(160) NOT NULL,
  `indicaciones` TEXT NULL,
  `clave_idempotencia` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id_pedido`),
  UNIQUE KEY `uq_pedidos_numero` (`numero_pedido`),
  UNIQUE KEY `uq_pedidos_idempotencia` (`clave_idempotencia`),
  KEY `idx_pedidos_usuario` (`id_usuario`),
  KEY `idx_pedidos_estado` (`estado_pedido`),
  CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_pedidos_total` CHECK (`total` >= 0),
  CONSTRAINT `chk_pedidos_subtotal` CHECK (`subtotal` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `detalle_pedido` (
  `id_detalle` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pedido` INT UNSIGNED NOT NULL,
  `id_producto` INT UNSIGNED NOT NULL,
  `cantidad` INT UNSIGNED NOT NULL DEFAULT 1,
  `precio_unitario` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_detalle`),
  KEY `idx_detalle_pedido_pedido` (`id_pedido`),
  KEY `idx_detalle_pedido_producto` (`id_producto`),
  CONSTRAINT `fk_detalle_pedido_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_detalle_pedido_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_detalle_pedido_cantidad` CHECK (`cantidad` >= 1),
  CONSTRAINT `chk_detalle_pedido_precio` CHECK (`precio_unitario` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pagos` (
  `id_pago` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pedido` INT UNSIGNED NOT NULL,
  `metodo` VARCHAR(32) NOT NULL,
  `referencia` VARCHAR(64) NOT NULL,
  `monto` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `estado` VARCHAR(32) NOT NULL,
  `fecha_pago` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pago`),
  KEY `idx_pagos_pedido` (`id_pedido`),
  CONSTRAINT `fk_pagos_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `chk_pagos_monto` CHECK (`monto` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reseñas` (
  `id_resena` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario` INT UNSIGNED NOT NULL,
  `id_producto` INT UNSIGNED NOT NULL,
  `calificacion` TINYINT UNSIGNED NOT NULL,
  `comentario` TEXT NOT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado_moderacion` ENUM('publicada','oculta','pendiente') NOT NULL DEFAULT 'publicada',
  `es_demostracion` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_resena`),
  UNIQUE KEY `uq_resena_usuario_producto` (`id_usuario`,`id_producto`),
  KEY `idx_resena_producto` (`id_producto`),
  KEY `idx_resena_calificacion` (`calificacion`),
  CONSTRAINT `fk_resena_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_resena_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `chk_resena_calificacion` CHECK (`calificacion` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `seguimiento` (
  `id_seguimiento` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pedido` INT UNSIGNED NOT NULL,
  `estado` ENUM('Pedido recibido','Preparando pedido','Empaquetando','Pedido enviado','En camino','Entregado') NOT NULL,
  `descripcion` TEXT NULL,
  `fecha_actualizacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `evidencia_entrega` VARCHAR(255) NULL,
  `firma_entrega` VARCHAR(255) NULL,
  `fecha_entrega` DATETIME NULL,
  `registrado_por` INT UNSIGNED NULL,
  PRIMARY KEY (`id_seguimiento`),
  KEY `idx_seguimiento_pedido` (`id_pedido`),
  KEY `idx_seguimiento_estado` (`estado`),
  CONSTRAINT `fk_seguimiento_pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_seguimiento_registrado_por` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contactos` (
  `id_contacto` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(160) NOT NULL,
  `correo` VARCHAR(160) NOT NULL,
  `telefono` VARCHAR(40) NULL,
  `asunto` VARCHAR(200) NOT NULL,
  `mensaje` TEXT NOT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `leido` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_contacto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`nombre`,`descripcion`) VALUES
('Ramos florales','Ramos florales originales. Registro de demostración.'),
('Arreglos personalizados','Arreglos a medida. Registro de demostración.'),
('Flores de rosas','Arreglos florales originales. Registro de demostración.'),
('Ramos con chocolates','Combinados originales. Registro de demostración.'),
('Arreglos con peluches','Combinados originales. Registro de demostración.'),
('Regalos especiales','Detalles para ocasiones especiales. Registro de demostración.'),
('Arreglos de cumpleaños','Dentro del catálogo general. Registro de demostración.'),
('Arreglos fúnebres','Dentro del catálogo general. Registro de demostración.');

INSERT INTO `productos` (`id_categoria`,`nombre`,`descripcion`,`precio`,`imagen`,`stock`,`estado`,`es_demostracion`) VALUES
(1,'Arreglo original 3','Arreglo floral original de Naevy\'s Flowers. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',10000.00,'img/productos/producto-03.jpeg',10,'disponible',1),
(1,'Arreglo original 4','Arreglo floral original de Naevy\'s Flowers. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',10000.00,'img/productos/producto-04.jpeg',10,'disponible',1),
(2,'Arreglo original 5','Creación a medida. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',12000.00,'img/productos/producto-05.jpeg',10,'disponible',1),
(2,'Arreglo original 6','Creación a medida. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',12000.00,'img/productos/producto-06.jpeg',10,'disponible',1),
(3,'Arreglo original 7','Arreglo original de la marca. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',13000.00,'img/productos/producto-07.jpeg',10,'disponible',1),
(3,'Arreglo original 8','Arreglo original de la marca. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',13000.00,'img/productos/producto-08.jpeg',10,'disponible',1),
(4,'Arreglo original 9','Arreglo original combinado. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',15000.00,'img/productos/producto-09.jpeg',10,'disponible',1),
(4,'Arreglo original 10','Arreglo original combinado. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',15000.00,'img/productos/producto-10.jpeg',10,'disponible',1),
(5,'Arreglo original 11','Arreglo original combinado. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',16000.00,'img/productos/producto-11.jpeg',10,'disponible',1),
(5,'Arreglo original 12','Arreglo original combinado. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',16000.00,'img/productos/producto-12.jpeg',10,'disponible',1),
(6,'Arreglo original 13','Detalle original para ocasiones especiales. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',14000.00,'img/productos/producto-13.jpeg',10,'disponible',1),
(6,'Arreglo original 14','Detalle original para ocasiones especiales. REGISTRO DE DEMOSTRACIÓN; precio y stock editables.',14000.00,'img/productos/producto-14.jpeg',10,'disponible',1),
(7,'Arreglo de cumpleaños original','Categoría dentro del catálogo. REGISTRO DE DEMOSTRACIÓN; usa una foto original disponible; precio y stock editables.',14000.00,'img/productos/producto-01.jpeg',10,'disponible',1),
(8,'Arreglo fúnebre original','Categoría dentro del catálogo. REGISTRO DE DEMOSTRACIÓN; usa una foto original disponible; precio y stock editables.',14000.00,'img/productos/producto-02.jpeg',10,'disponible',1);

INSERT INTO `usuarios` (`nombre`,`apellido`,`correo`,`contraseña_hash`,`rol`,`activo`) VALUES
('Admin','Naevy','admin@example.com', 'CAMBIAR_HASH_CON_password_hash', 'admin', 1);

SET FOREIGN_KEY_CHECKS = 1;
