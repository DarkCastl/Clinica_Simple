-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-01-2026 a las 21:13:00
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
-- Base de datos: `clinica_simple`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agenda`
--

CREATE TABLE `agenda` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `duracion` int(11) DEFAULT 30 COMMENT 'Minutos',
  `tipo` varchar(50) DEFAULT 'consulta',
  `motivo` text DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'pendiente' COMMENT 'pendiente, confirmada, cancelada, completada',
  `notas` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `consulta_realizada` tinyint(1) DEFAULT 0,
  `historial_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `agenda`
--

INSERT INTO `agenda` (`id`, `paciente_id`, `fecha`, `hora`, `duracion`, `tipo`, `motivo`, `estado`, `notas`, `fecha_creacion`, `consulta_realizada`, `historial_id`) VALUES
(3, 2, '2026-01-14', '12:00:00', 45, '0', 'urgente', 'completada', '', '2026-01-14 19:53:02', 0, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `clave` varchar(50) NOT NULL,
  `valor` text DEFAULT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `clave`, `valor`, `descripcion`, `fecha_actualizacion`) VALUES
(1, 'nombre_clinica', 'Clínica Simple', 'Nombre de la clínica', '2026-01-14 18:45:41'),
(2, 'duracion_cita_default', '45', 'Duración predeterminada de citas (minutos)', '2026-01-14 18:45:41'),
(3, 'hora_apertura', '08:00', 'Hora de apertura de la clínica', '2026-01-14 18:45:41'),
(4, 'hora_cierre', '18:00', 'Hora de cierre de la clínica', '2026-01-14 18:45:41'),
(5, 'recordatorio_citas', '24', 'Horas de anticipación para recordatorios', '2026-01-14 18:45:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial`
--

CREATE TABLE `historial` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `motivo` text DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `tratamiento` text DEFAULT NULL,
  `tratamiento_indicado` text DEFAULT NULL,
  `medicamentos` text DEFAULT NULL,
  `indicaciones` text DEFAULT NULL,
  `observaciones_adicionales` text DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `agenda_id` int(11) DEFAULT NULL,
  `fecha_hora_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial`
--

INSERT INTO `historial` (`id`, `paciente_id`, `fecha`, `motivo`, `diagnostico`, `tratamiento`, `tratamiento_indicado`, `medicamentos`, `indicaciones`, `observaciones_adicionales`, `usuario_id`, `observaciones`, `agenda_id`, `fecha_hora_creacion`) VALUES
(1, 1, '2026-01-14', 'Gripe cronica ', 'Gripe', 'acetaminofen', NULL, NULL, NULL, NULL, NULL, 'cada 8 horas ', NULL, '2026-01-14 19:59:06'),
(2, 1, '2026-01-16', 'gripe ', 'Consulta realizada desde agenda', 'Tratamiento indicado', NULL, NULL, NULL, NULL, NULL, 'Convertido desde cita programada', NULL, '2026-01-14 19:59:06'),
(3, 1, '2026-01-16', '                                        gripe                                     ', 'GRIPE', 'PARACETAMOL', NULL, NULL, NULL, NULL, NULL, '', NULL, '2026-01-14 19:59:06'),
(4, 2, '2026-01-14', 'control de bebe', 'Consulta realizada desde agenda', 'Tratamiento por definir', NULL, NULL, NULL, NULL, NULL, 'Convertido desde cita programada', NULL, '2026-01-14 19:59:06'),
(6, 2, '2026-01-14', 'urgente', 'diarrea', 'acetaminofen', NULL, 'acetaminofen', 'reposo', NULL, NULL, '', NULL, '2026-01-14 20:06:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `dui` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `nombre`, `dui`, `telefono`, `email`, `fecha_nacimiento`, `direccion`, `observaciones`, `fecha_registro`) VALUES
(1, 'ERICK FERNANDO MAYEN', '06533150-5', '79593221', 'fernando0707castillo@gmail.com', '2003-07-07', 'GOTERA', NULL, '2026-01-14 17:16:48'),
(2, 'MATHIAS ALEJANDRO PORTILLO', '12345678-9', '79593221', 'admin@admin.com', '2024-11-05', 'San Francisco Gotera', 'Alergico a la lactosa', '2026-01-14 19:27:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recordatorios`
--

CREATE TABLE `recordatorios` (
  `id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `fecha_recordatorio` datetime NOT NULL,
  `metodo` varchar(20) DEFAULT 'sistema' COMMENT 'sistema, email, sms',
  `enviado` tinyint(1) DEFAULT 0,
  `fecha_envio` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `rol` varchar(20) DEFAULT 'medico',
  `activo` tinyint(1) DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `nombre`, `rol`, `activo`, `fecha_registro`) VALUES
(1, 'admin', '$2y$10$YT2Ppbiel.RcGpxi11ImS.tO4gHdSEc4Xp6hed.qi1aupl2UcDE6u', 'Administrador', 'admin', 1, '2026-01-14 18:12:27');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `idx_estado` (`estado`),
  ADD KEY `idx_paciente_fecha` (`paciente_id`,`fecha`),
  ADD KEY `idx_consulta_realizada` (`consulta_realizada`),
  ADD KEY `fk_agenda_historial` (`historial_id`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`),
  ADD KEY `idx_clave` (`clave`);

--
-- Indices de la tabla `historial`
--
ALTER TABLE `historial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `fk_historial_agenda` (`agenda_id`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cita_id` (`cita_id`),
  ADD KEY `idx_fecha_recordatorio` (`fecha_recordatorio`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `agenda`
--
ALTER TABLE `agenda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=706;

--
-- AUTO_INCREMENT de la tabla `historial`
--
ALTER TABLE `historial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `agenda`
--
ALTER TABLE `agenda`
  ADD CONSTRAINT `agenda_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_agenda_historial` FOREIGN KEY (`historial_id`) REFERENCES `historial` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `historial`
--
ALTER TABLE `historial`
  ADD CONSTRAINT `fk_historial_agenda` FOREIGN KEY (`agenda_id`) REFERENCES `agenda` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `historial_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `recordatorios`
--
ALTER TABLE `recordatorios`
  ADD CONSTRAINT `recordatorios_ibfk_1` FOREIGN KEY (`cita_id`) REFERENCES `agenda` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
