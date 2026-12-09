-- Base de datos del Sistema de Ventas (importar desde phpMyAdmin)
-- En hosting gratuito la base ya viene creada: solo importe este archivo dentro de ella.
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `tm_producto` (
  `prod_id` int(11) NOT NULL AUTO_INCREMENT,
  `prod_nombre` varchar(150) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`prod_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Productos de ejemplo (los que tienen fech_elim están eliminados lógicamente: est = 0)
INSERT INTO `tm_producto` (`prod_id`, `prod_nombre`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'Coca Cola', '2026-09-17 10:32:40', NULL, '2026-10-22 10:34:43', 0),
(2, 'Agua en botella', '2026-09-17 10:32:40', NULL, NULL, 1),
(3, 'Pan', '2026-10-22 10:46:45', NULL, '2026-10-22 11:16:17', 0),
(7, 'Leche', '2026-10-22 10:52:46', NULL, NULL, 1),
(8, 'Huevo', '2026-10-22 10:58:04', NULL, NULL, 1),
(10, 'Sal', '2026-10-22 11:02:40', NULL, NULL, 1),
(13, 'Melón', '2026-10-22 11:23:10', NULL, '2026-10-22 11:23:17', 0);
ALTER TABLE `tm_producto` AUTO_INCREMENT = 16;

CREATE TABLE IF NOT EXISTS `tm_usuario` (
  `usu_id` int(11) NOT NULL AUTO_INCREMENT,
  `usu_nom` varchar(150) NOT NULL,
  `usu_sesion` varchar(150) NOT NULL,
  `usu_clave` varchar(255) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`usu_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
-- tm_usuario queda vacía a propósito: los usuarios se registran desde la aplicación.
