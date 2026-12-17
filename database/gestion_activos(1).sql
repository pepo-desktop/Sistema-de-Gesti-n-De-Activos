-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-09-2025 a las 18:33:38
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `gestion_activos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `activos`
--

CREATE TABLE `activos` (
  `id` int(11) UNSIGNED NOT NULL,
  `usuario_id` int(11) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `valor` decimal(12,2) DEFAULT NULL,
  `fecha_adquisicion` date DEFAULT NULL,
  `estado` enum('activo','inactivo','dañado') DEFAULT 'activo',
  `ubicacion` varchar(50) DEFAULT NULL,
  `responsable` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `activos`
--

INSERT INTO `activos` (`id`, `usuario_id`, `nombre`, `marca`, `descripcion`, `valor`, `fecha_adquisicion`, `estado`, `ubicacion`, `responsable`) VALUES
(1, 1, 'Laptop', 'Dell', 'Portátil empresarial con procesador Intel i7, 16GB RAM, SSD 512GB', 4200000.00, '2025-09-17', 'activo', 'Oficina de gerencia', 1),
(2, 1, 'Servidor ProLiant', 'HP', 'Servidor rack con 2 procesadores Xeon y 64GB RAM para base de datos', 18000000.00, '2025-09-15', 'inactivo', 'Sala de servidores', 1),
(3, 1, 'Impresora multifuncional', 'HP', 'Servidor rack con 2 procesadores Xeon y 64GB RAM para base de datos', 2000000.00, '2025-09-22', 'activo', 'Area de contabilidad', 1),
(4, 1, 'Parlantes', 'HP', 'Parlante Hp Bluetooth Barra De Sonido Dhs-4200 Speaker Pc Color Negro.', 200000.00, '2025-09-17', 'inactivo', 'Bodega', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestaciones`
--

CREATE TABLE `prestaciones` (
  `id` int(11) UNSIGNED NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `usuario_id` int(11) UNSIGNED NOT NULL,
  `destinatario_nombre` varchar(100) DEFAULT NULL,
  `destinatario_contacto` varchar(150) DEFAULT NULL,
  `activo_id` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prestaciones`
--

INSERT INTO `prestaciones` (`id`, `descripcion`, `fecha`, `estado`, `usuario_id`, `destinatario_nombre`, `destinatario_contacto`, `activo_id`) VALUES
(1, 'Uso de servidor para base de datos ', '2025-09-25', 'activo', 1, 'Juan David G.', '3195942162', 2),
(2, 'Reparacion de laptop', '2025-09-25', '', 1, 'Ing. Santiago Munera', '3138571209', 1),
(3, 'Reparacion de parlantes HP', '2025-09-26', 'inactivo', 1, 'Pedro', '3105742198', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) UNSIGNED NOT NULL,
  `titulo` varchar(100) DEFAULT NULL,
  `contenido` text DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) UNSIGNED NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `correo` varchar(45) NOT NULL,
  `contraseña` varchar(100) NOT NULL,
  `rol` varchar(20) DEFAULT 'usuario',
  `otp` varchar(6) DEFAULT NULL,
  `otp_expiracion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `correo`, `contraseña`, `rol`, `otp`, `otp_expiracion`) VALUES
(1, 'Technological', 'Assets', 'diegoalejandro.bustamantemadrid@gmail.com', '$2y$10$B/uUEXgH5Vtvmecny2ETm.NzhhWrq5TFKcCKzv.WwxKBVo/6Tcxiq', 'usuario', NULL, NULL),
(2, 'Pepito', 'Perez', 'juegospepe1236@gmail.com', '$2y$10$AZAXgh3tQ2uG67gbR55XqOD67ml64Pw90P5mAGzEcPM5j9mFwmYKu', 'usuario', NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `activos`
--
ALTER TABLE `activos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_activos_usuario` (`usuario_id`),
  ADD KEY `fk_activos_responsable` (`responsable`);

--
-- Indices de la tabla `prestaciones`
--
ALTER TABLE `prestaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_prestaciones_usuario` (`usuario_id`),
  ADD KEY `fk_prestaciones_activo` (`activo_id`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reportes_usuario` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `activos`
--
ALTER TABLE `activos`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `prestaciones`
--
ALTER TABLE `prestaciones`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `activos`
--
ALTER TABLE `activos`
  ADD CONSTRAINT `fk_activos_responsable` FOREIGN KEY (`responsable`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_activos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `prestaciones`
--
ALTER TABLE `prestaciones`
  ADD CONSTRAINT `fk_prestaciones_activo` FOREIGN KEY (`activo_id`) REFERENCES `activos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_prestaciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD CONSTRAINT `fk_reportes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
