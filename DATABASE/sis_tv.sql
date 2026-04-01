-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 01, 2026 at 10:13 PM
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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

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
  ADD UNIQUE KEY `nombre_pc` (`nombre_pc`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs_contenido`
--
ALTER TABLE `logs_contenido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs_televisiones`
--
ALTER TABLE `logs_televisiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `televisiones`
--
ALTER TABLE `televisiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
