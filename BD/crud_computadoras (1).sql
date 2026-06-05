-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-11-2024 a las 08:03:57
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
-- Base de datos: `crud_computadoras`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo`
--

CREATE TABLE `cargo` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cargo`
--

INSERT INTO `cargo` (`id`, `descripcion`) VALUES
(1, 'Administrador'),
(2, 'Usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `computadoras`
--

CREATE TABLE `computadoras` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `denominacion` varchar(255) NOT NULL,
  `marca` varchar(255) NOT NULL,
  `modelo` varchar(255) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `serie` varchar(255) NOT NULL,
  `dimensiones` varchar(255) NOT NULL,
  `situacion` varchar(255) NOT NULL,
  `estado` varchar(50) NOT NULL,
  `observacion` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `computadoras`
--

INSERT INTO `computadoras` (`id`, `codigo`, `denominacion`, `marca`, `modelo`, `tipo`, `color`, `serie`, `dimensiones`, `situacion`, `estado`, `observacion`, `imagen`, `created_at`) VALUES
(2, 'U', 'CASE', 'DATAONE', 'S/M', 'DDDDDDDDDDDDD', 'ju86u', 'S/S', '44*36*17', 'DONADO', 'ACTIVO', 'GGGGGGGGGGGGGGGGG', '1732591281_Diseño sin título.jpg', '2024-11-26 03:21:21'),
(4, 'U', 'fe', 'feee', 'fe', 'fefe', 'fef', 'fe', 'effe', 'fe', 'ACTIVO', 'feeffff', '1732596587_WhatsApp Image 2024-08-19 at 4.39.11 PM (1).jpeg', '2024-11-26 04:49:47'),
(7, 'bbbbbb', 'bbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbbbbbbb', 'bbbbbbbbbbbbb', 'bbbbbbbbbbbbbb', 'bbbbbbbbbbbbb', 'bbbbbbbbbbb', 'ACTIVO', 'bbbbbbbbbbbbbbbbb', '1732597685_WhatsApp Image 2024-05-19 at 1.08.44 PM.jpeg', '2024-11-26 05:08:05'),
(8, 'gyyyyyy', 'nnnnnnnnnnnnnnnnnnnnnnnnnnn', 'yyyyyyyyyyyyyyyyyy', 'nnnnnnnnnnnn', 'yyyyyyyjh', 'nnnnnnnnnnnnn', 'jjffy', 'nnnnnnnnnnn', 'urn6u', 'ACTIVO', 'uuuuuuuuuuuuuuuuu', '1732597716_WhatsApp Image 2023-07-11 at 6.27.54 PM (2).jpeg', '2024-11-26 05:08:36'),
(10, 'ykkk', 'kkkkkkkkkkkkk', 'kkkkkkkkkkkkkkkkkk', 'kkkkkkkkkkkkkkkkkkkkkk', 'yyyyyyyjh', 'kkkkkkkkkkkkky', 'jjffy', 'nnnnnnnnnnn', 'urn6u', 'ACTIVO', 'kkkyuuu', '1732597808_encuestaa007.jpg', '2024-11-26 05:09:37'),
(11, 'gggggggg', 'ggggggggggggggggggggggggggggggg', 'ggggggggggggggggggggggggggg', 'gggggggggg', 'ggggggggggfdgv', 'gggggggggggggg', 'gggggggggggg', 'gggggggggggggg', 'ggggggggggggg', 'ACTIVO', 'ggggggggggggggggggg', '1732665262_logo.jpg', '2024-11-26 23:54:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `computadoras2`
--

CREATE TABLE `computadoras2` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `denominacion` varchar(255) NOT NULL,
  `marca` varchar(255) NOT NULL,
  `modelo` varchar(255) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `serie` varchar(255) NOT NULL,
  `dimensiones` varchar(255) NOT NULL,
  `situacion` varchar(255) NOT NULL,
  `estado` varchar(50) NOT NULL,
  `observacion` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `computadoras2`
--

INSERT INTO `computadoras2` (`id`, `codigo`, `denominacion`, `marca`, `modelo`, `tipo`, `color`, `serie`, `dimensiones`, `situacion`, `estado`, `observacion`, `imagen`, `created_at`) VALUES
(1, 'fewww', 'fr', 'feffr', 'ff', 'ffffffffffff', 'ff', 'ff', 'ff', 'ff', 'ACTIVO', 'fffffffggggggggggg', '1732599751_HOSTAL MIRADOR PISCO - Google Chrome 17_11_2024 22_39_01 (2).png', '2024-11-26 05:42:31'),
(2, 'jjjjjjjjjjjj', 'j', 'ffffffff', 'jjjjjjjjjjjj', 'jjjjjjjjjjjj', 'jjjjjjjjjjjjjjj', 'jjjjjjjjjjjjj', 'jjjjjjjjjjjjjjjj', 'jjjjjjjjjjj', 'ACTIVO', 'jjjjjjjjjjjjjjjjjjjjjjj', '1732599781_Ruta más Corta by Roberto Cárcamo Nuñez on Prezi - Google Chrome 25_10_2024 01_53_25.png', '2024-11-26 05:43:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `computadoras3`
--

CREATE TABLE `computadoras3` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `denominacion` varchar(255) NOT NULL,
  `marca` varchar(255) NOT NULL,
  `modelo` varchar(255) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `serie` varchar(255) NOT NULL,
  `dimensiones` varchar(255) NOT NULL,
  `situacion` varchar(255) NOT NULL,
  `estado` varchar(50) NOT NULL,
  `observacion` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `computadoras3`
--

INSERT INTO `computadoras3` (`id`, `codigo`, `denominacion`, `marca`, `modelo`, `tipo`, `color`, `serie`, `dimensiones`, `situacion`, `estado`, `observacion`, `imagen`, `created_at`) VALUES
(1, 'ewf', 'efwa', 'fffffffffffffffffffeed', 'ef cf', 'w cawevfd ', 'wadwe ', 'feed', 'ewd c cfe', 'ed', 'ACTIVO', 'wegffw', '1732599982_HOSTAL MIRADOR PISCO - Google Chrome 25_09_2024 09_19_42.png', '2024-11-26 05:46:22'),
(2, 'jjjjjjjjjjjjj', 'jjjjjjjjjjjj', 'jjjjjjjjjjjjjjjjjj', 'jjjjjjjjjjjjjjj', 'jjjjjjjjjjjjjjjjjjjjj', 'jjjjjjjjjjjjjjjj', 'jjjjjjjjjjj', 'jjjjjjjjjjjjjj', 'jjjjjjjjjjjjjj', 'ACTIVO', 'jjjjjjjjjjjjjjjjjjjjjjjj', '1732600010_Adobe XD 8_10_2024 15_23_53.png', '2024-11-26 05:46:50'),
(3, 'gt', 'CAeeeeeee', 'gt', 'S/M', 'DDDDDDDDDDDDD', 'DDDDDDDDDDDD', 'FFFFFFFFFFFFFFFF', 'ujnnnnnnlo', 'DDDDDDDDDDDDDDD', 'ACTIVO', 'tg', '1732672450_logo.jpg', '2024-11-26 23:36:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `computadoras4`
--

CREATE TABLE `computadoras4` (
  `id` int(11) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `denominacion` varchar(255) NOT NULL,
  `marca` varchar(255) NOT NULL,
  `modelo` varchar(255) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `serie` varchar(255) NOT NULL,
  `dimensiones` varchar(255) NOT NULL,
  `situacion` varchar(255) NOT NULL,
  `estado` varchar(50) NOT NULL,
  `observacion` text NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `computadoras4`
--

INSERT INTO `computadoras4` (`id`, `codigo`, `denominacion`, `marca`, `modelo`, `tipo`, `color`, `serie`, `dimensiones`, `situacion`, `estado`, `observacion`, `imagen`, `created_at`) VALUES
(1, 'yyyyyy', 'yyyyyyyyyyyyyyyyy', 'yyyyyyyyyyyyyyyyyyy', 'yyyyyyyyyyyyyyy', 'yyyyyyyyyyy', 'yyyyyyyyyyyyy', 'yyyyyyyyyyyyyyyy', 'yyyyyyyyyyyyyyyyyy', 'yyyyyyyyyyyyy', 'ACTIVO', 'yyyyyyyyyyyyyyyyyyyyy', '1732600191_Rational Rose - EXAMEN MODELAMIENTO2.mdl - [Use Case Diagram_ Use Case View _ EXAMEN 2 - EJECUTAR] 26_10_2023 10_49_16.png', '2024-11-26 05:49:51'),
(2, 'gggggggggg', 'gggggggggggggggggg', 'ggggggggggggggg', 'gggggggggggggggg', 'gggggggggggg', 'gggggggggggg', 'gggggggggggggg', 'gggggggggggg', 'gggggggggggg', 'ACTIVO', 'gggggggggggggggggggg', '1732602749_AdminLTE 3 _ ChartJS - Google Chrome 29_09_2024 16_50_00 (3).png', '2024-11-26 06:32:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `usuario` varchar(250) NOT NULL,
  `contraseña` varchar(250) NOT NULL,
  `id_cargo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `contraseña`, `id_cargo`) VALUES
(1, 'ANTHONY', 'ANTHONY', '12345', 1),
(2, 'ANDREA RAMÍREZ', 'ANDREA', '12345', 2),
(3, 'angelo', 'angelo', '12345', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `computadoras`
--
ALTER TABLE `computadoras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `computadoras2`
--
ALTER TABLE `computadoras2`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `computadoras3`
--
ALTER TABLE `computadoras3`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `computadoras4`
--
ALTER TABLE `computadoras4`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cargo` (`id_cargo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `computadoras`
--
ALTER TABLE `computadoras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `computadoras2`
--
ALTER TABLE `computadoras2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `computadoras3`
--
ALTER TABLE `computadoras3`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `computadoras4`
--
ALTER TABLE `computadoras4`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_cargo`) REFERENCES `cargo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
