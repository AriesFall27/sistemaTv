-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 11, 2026 at 10:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sis_tv`
--

-- --------------------------------------------------------

--
-- Table structure for table `contenido_television`
--

CREATE TABLE `contenido_television` (
  `id` int(11) NOT NULL,
  `television_id` int(11) NOT NULL,
  `tipo` enum('imagen','video') NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta_archivo` varchar(500) NOT NULL,
  `tamaño` int(11) NOT NULL COMMENT 'Tamaño en bytes',
  `orden` int(11) DEFAULT 0,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `usuario_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `contenido_television`
--

INSERT INTO `contenido_television` (`id`, `television_id`, `tipo`, `nombre_archivo`, `ruta_archivo`, `tamaño`, `orden`, `estado`, `usuario_id`, `created_at`, `updated_at`) VALUES
(1, 5, 'imagen', 'image.png', 'uploads/contenido/television_5/tv_5_1775745001.png', 598295, 2, 'inactivo', 85, '2026-04-09 14:30:01', '2026-04-27 14:57:53'),
(2, 5, 'imagen', '1423.png', 'uploads/contenido/television_5/tv_5_1777301863.png', 24747, 1, 'activo', 85, '2026-04-27 14:57:43', '2026-04-27 14:57:47');

-- --------------------------------------------------------

--
-- Table structure for table `logs_contenido`
--

CREATE TABLE `logs_contenido` (
  `id` int(11) NOT NULL,
  `contenido_id` int(11) DEFAULT NULL,
  `television_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `logs_contenido`
--

INSERT INTO `logs_contenido` (`id`, `contenido_id`, `television_id`, `usuario_id`, `accion`, `descripcion`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 5, 85, 'CREAR', 'Contenido creado: image.png (Tipo: imagen, Tamaño: 0.57 MB)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 14:30:01'),
(3, 2, 5, 85, 'CREAR', 'Contenido creado: 1423.png (Tipo: imagen, Tamaño: 0.02 MB)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-27 14:57:43'),
(5, 1, 5, 85, 'ELIMINAR', 'Contenido eliminado: image.png (Tipo: imagen)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-27 14:57:53');

-- --------------------------------------------------------

--
-- Table structure for table `logs_televisiones`
--

CREATE TABLE `logs_televisiones` (
  `id` int(11) NOT NULL,
  `television_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `logs_televisiones`
--

INSERT INTO `logs_televisiones` (`id`, `television_id`, `usuario_id`, `accion`, `descripcion`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 5, 85, 'CREAR', 'Television creada: Cafeteria', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 14:27:15'),
(2, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 2 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 14:27:56'),
(3, 5, 85, 'EDITAR', 'Television actualizada: Cafeteria', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 14:29:45'),
(4, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 1 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 15:20:35'),
(6, 5, 85, 'EDITAR', 'Television actualizada: Cafeteria', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 18:02:48'),
(7, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 1 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 18:28:24'),
(8, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 1 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 18:28:39'),
(9, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 0 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 18:28:42'),
(10, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 0 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 18:28:45'),
(20, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 1 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 18:57:22'),
(21, 5, 85, 'ASIGNAR_USUARIOS', 'Asignados 0 usuarios a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-09 18:57:23'),
(22, 5, 85, 'AGREGAR_ACCESO', 'Usuario 86 agregado a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-10 18:27:50'),
(23, 5, 85, 'AGREGAR_ACCESO', 'Usuario 85 agregado a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-10 19:54:56'),
(24, 5, 85, 'QUITAR_ACCESO', 'Usuario 86 removido de la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-10 19:55:02'),
(25, 5, 85, 'QUITAR_ACCESO', 'Usuario 85 removido de la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-10 19:55:09'),
(26, 5, 85, 'AGREGAR_ACCESO', 'Usuario 85 agregado a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-10 19:55:12'),
(27, 5, 85, 'QUITAR_ACCESO', 'Usuario 85 removido de la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-10 19:55:22'),
(28, 5, 85, 'AGREGAR_ACCESO', 'Usuario 86 agregado a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-13 18:46:20'),
(29, 5, 85, 'EDITAR', 'Television actualizada: Cafeteria', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-13 18:49:03'),
(30, 5, 85, 'EDITAR', 'Television actualizada: Cafeteria', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-13 18:50:10'),
(33, 5, 85, 'AGREGAR_ACCESO', 'Usuario 87 agregado a la television', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-13 18:50:58'),
(34, NULL, 85, 'ELIMINAR', 'Televisión eliminada: EHS', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-11 12:17:57'),
(35, 5, 85, 'AGREGAR_ACCESO', 'Usuario 85 agregado a la televisión', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-11 15:46:40'),
(36, 5, 85, 'QUITAR_ACCESO', 'Usuario 85 removido de la televisión', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-11 15:46:45');

-- --------------------------------------------------------

--
-- Table structure for table `televisiones`
--

CREATE TABLE `televisiones` (
  `id` int(11) NOT NULL,
  `nombre_pc` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('activo','inactivo') DEFAULT 'activo',
  `ultima_conexion` datetime DEFAULT NULL,
  `ip_ultima_conexion` varchar(45) DEFAULT NULL,
  `creado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `televisiones`
--

INSERT INTO `televisiones` (`id`, `nombre_pc`, `contrasena`, `descripcion`, `estado`, `ultima_conexion`, `ip_ultima_conexion`, `creado_por`, `created_at`, `updated_at`) VALUES
(5, 'Cafeteria', '123', 'Hola', 'activo', NULL, NULL, 85, '2026-04-09 14:27:15', '2026-04-13 18:50:10');

-- --------------------------------------------------------

--
-- Table structure for table `tv_usuarios`
--

CREATE TABLE `tv_usuarios` (
  `id` int(11) NOT NULL,
  `television_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `asignado_por` int(11) DEFAULT NULL,
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `tv_usuarios`
--

INSERT INTO `tv_usuarios` (`id`, `television_id`, `usuario_id`, `asignado_por`, `fecha_asignacion`) VALUES
(14, 5, 86, 85, '2026-04-13 18:46:20'),
(17, 5, 87, 85, '2026-04-13 18:50:58');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `usuario` text NOT NULL,
  `password` text NOT NULL,
  `perfil` text NOT NULL,
  `foto` text NOT NULL,
  `estado` int(11) NOT NULL,
  `ultimo_login` datetime NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tv` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `password`, `perfil`, `foto`, `estado`, `ultimo_login`, `fecha`, `tv`) VALUES
(85, 'Administrador', 'admin', '$2y$12$UUPH4TD0yhJsWfbgaDTAxOx2.9Ut8lx7/12qNf6ZHFwdUhEmKPmWa', 'Administrador', 'vistas/img/usuarios/admin/24ae1dbd273823590e93d54db74016ba.png', 1, '2026-05-11 06:35:12', '2026-05-11 11:35:12', '[1, 2]'),
(86, 'Humberto Misael Araguz Cruz', 'NMC127Y', '$2y$12$/WScUKUkCgMO5GYP95rKSuBsd6KPAYgVw8p6d15G9f4aijqRe9y4.', 'Usuario', 'vistas/img/usuarios/NMC127Y/b2156e7fbbce470a31c2d877e522991f.png', 1, '2026-04-13 13:51:17', '2026-04-13 18:51:17', ''),
(87, 'Felipe Mireles', 'NMC12VQ', '$2y$12$64hf7vHYWzlCR0exTaV.yuo2CB0rOl19Gr10JhtH5z6IG9rAJiEJa', 'Usuario', 'vistas/img/usuarios/default/anonymous.png', 1, '2026-04-13 13:51:45', '2026-04-13 18:51:45', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contenido_television`
--
ALTER TABLE `contenido_television`
  ADD PRIMARY KEY (`id`),
  ADD KEY `television_id` (`television_id`),
  ADD KEY `orden` (`orden`),
  ADD KEY `estado` (`estado`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `logs_contenido`
--
ALTER TABLE `logs_contenido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contenido_id` (`contenido_id`),
  ADD KEY `television_id` (`television_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `logs_televisiones`
--
ALTER TABLE `logs_televisiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `television_id` (`television_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `televisiones`
--
ALTER TABLE `televisiones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre_pc` (`nombre_pc`),
  ADD KEY `idx_creado_por` (`creado_por`);

--
-- Indexes for table `tv_usuarios`
--
ALTER TABLE `tv_usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tv_usuario` (`television_id`,`usuario_id`),
  ADD KEY `idx_television_id` (`television_id`),
  ADD KEY `idx_usuario_id` (`usuario_id`),
  ADD KEY `idx_asignado_por` (`asignado_por`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contenido_television`
--
ALTER TABLE `contenido_television`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `logs_contenido`
--
ALTER TABLE `logs_contenido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `logs_televisiones`
--
ALTER TABLE `logs_televisiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `televisiones`
--
ALTER TABLE `televisiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tv_usuarios`
--
ALTER TABLE `tv_usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contenido_television`
--
ALTER TABLE `contenido_television`
  ADD CONSTRAINT `contenido_television_ibfk_1` FOREIGN KEY (`television_id`) REFERENCES `televisiones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contenido_television_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `logs_contenido`
--
ALTER TABLE `logs_contenido`
  ADD CONSTRAINT `logs_contenido_ibfk_1` FOREIGN KEY (`contenido_id`) REFERENCES `contenido_television` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `logs_contenido_ibfk_2` FOREIGN KEY (`television_id`) REFERENCES `televisiones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `logs_contenido_ibfk_3` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `logs_televisiones`
--
ALTER TABLE `logs_televisiones`
  ADD CONSTRAINT `logs_televisiones_ibfk_1` FOREIGN KEY (`television_id`) REFERENCES `televisiones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `logs_televisiones_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `televisiones`
--
ALTER TABLE `televisiones`
  ADD CONSTRAINT `fk_televisiones_creado_por` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tv_usuarios`
--
ALTER TABLE `tv_usuarios`
  ADD CONSTRAINT `fk_tv_usuarios_asignado_por` FOREIGN KEY (`asignado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_tv_usuarios_television` FOREIGN KEY (`television_id`) REFERENCES `televisiones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tv_usuarios_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
