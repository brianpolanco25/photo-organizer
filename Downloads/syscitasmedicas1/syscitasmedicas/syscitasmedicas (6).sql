-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-11-2023 a las 21:48:08
-- Versión del servidor: 10.4.27-MariaDB
-- Versión de PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `syscitasmedicas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cart`
--

CREATE TABLE `cart` (
  `idv` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `idmedicam` int(11) NOT NULL,
  `name` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cate_medica`
--

CREATE TABLE `cate_medica` (
  `idcatmedia` int(11) NOT NULL,
  `nomedicam` text NOT NULL,
  `estado` char(1) NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultorio`
--

CREATE TABLE `consultorio` (
  `idconsul` int(11) NOT NULL,
  `nomconsul` text NOT NULL,
  `descr` text NOT NULL,
  `estado` char(1) NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `color` text NOT NULL,
  `idpat` int(11) NOT NULL,
  `idmedic` int(11) NOT NULL,
  `idconsul` int(11) NOT NULL,
  `estado` char(1) NOT NULL,
  `ourtim` time NOT NULL,
  `tiemp` text NOT NULL,
  `cost` text NOT NULL,
  `indic` text NOT NULL,
  `start` datetime NOT NULL,
  `end` datetime DEFAULT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `stu` char(1) NOT NULL,
  `sttt` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicamento`
--

CREATE TABLE `medicamento` (
  `idmedicam` int(11) NOT NULL,
  `codmedi` text NOT NULL,
  `nommedic` text NOT NULL,
  `idcatmedia` int(11) NOT NULL,
  `stock` char(3) NOT NULL,
  `prec` decimal(10,2) NOT NULL,
  `feexpira` date NOT NULL,
  `estado` char(1) NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `medicamento`
--

INSERT INTO `medicamento` (`idmedicam`, `codmedi`, `nommedic`, `idcatmedia`, `stock`, `prec`, `feexpira`, `estado`, `fere`) VALUES
(1, 'JUfEtM4G47i5bC', 'medicamento001', 1, '98', '197.00', '2027-07-16', '1', '2023-11-07 20:25:39'),
(2, 'ONd3KKgLZnT6LI', 'medicamento002', 1, '100', '180.00', '2028-07-05', '1', '2023-11-05 17:40:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicos`
--

CREATE TABLE `medicos` (
  `idmedic` int(11) NOT NULL,
  `nommedic` text NOT NULL,
  `nummedc` text NOT NULL,
  `telemed` text NOT NULL,
  `direccmed` text NOT NULL,
  `genero` text NOT NULL,
  `idconsul` int(11) NOT NULL,
  `correo` text NOT NULL,
  `clave` text NOT NULL,
  `rol` int(11) NOT NULL,
  `state` char(1) NOT NULL,
  `st` char(1) NOT NULL,
  `foto` text NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `medicos`
--

INSERT INTO `medicos` (`idmedic`, `nommedic`, `nummedc`, `telemed`, `direccmed`, `genero`, `idconsul`, `correo`, `clave`, `rol`, `state`, `st`, `foto`, `fere`) VALUES
(1, 'kimberly lorena montero roque', '8877777', '998888', 'mmmm', 'masculino', 1, 'medicc009@gmail.com', 'b0baee9d279d34fa1dfd71aadb908c3f', 3, '1', '1', '', '2023-11-08 20:12:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `idord` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nomcl` text NOT NULL,
  `method` text NOT NULL,
  `total_products` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `placed_on` text NOT NULL,
  `payment_status` text NOT NULL,
  `tipc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente`
--

CREATE TABLE `paciente` (
  `idpat` int(11) NOT NULL,
  `nompa` text NOT NULL,
  `numpat` text NOT NULL,
  `telepat` text NOT NULL,
  `correo` text NOT NULL,
  `clave` text NOT NULL,
  `rol` char(1) NOT NULL,
  `nacipat` date NOT NULL,
  `sexpat` text NOT NULL,
  `direcpat` text NOT NULL,
  `estado` char(1) NOT NULL,
  `foto` text NOT NULL,
  `st` char(1) NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacie_archi`
--

CREATE TABLE `pacie_archi` (
  `idparc` int(11) NOT NULL,
  `tituu` text NOT NULL,
  `descrip` text NOT NULL,
  `foto` text NOT NULL,
  `idpat` int(11) NOT NULL,
  `idmedic` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacie_histo`
--

CREATE TABLE `pacie_histo` (
  `idhispa` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `idmedic` int(11) NOT NULL,
  `idpat` int(11) NOT NULL,
  `diagn` text NOT NULL,
  `exafisi` text NOT NULL,
  `trata` text NOT NULL,
  `recet` text NOT NULL,
  `stt` char(1) NOT NULL,
  `firma` text NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacie_tria`
--

CREATE TABLE `pacie_tria` (
  `idpactri` int(11) NOT NULL,
  `idpat` int(11) NOT NULL,
  `idmedic` int(11) NOT NULL,
  `id` int(11) NOT NULL,
  `preart` text NOT NULL,
  `tempp` text NOT NULL,
  `frecc` text NOT NULL,
  `pess` text NOT NULL,
  `tall` text NOT NULL,
  `estadd` text NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil`
--

CREATE TABLE `perfil` (
  `idperf` int(11) NOT NULL,
  `nomper` text NOT NULL,
  `drec` text NOT NULL,
  `apert` text NOT NULL,
  `cierr` text NOT NULL,
  `ruc` text NOT NULL,
  `foto` text NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `perfil`
--

INSERT INTO `perfil` (`idperf`, `nomper`, `drec`, `apert`, `cierr`, `ruc`, `foto`, `fere`) VALUES
(1, 'HOSPITAL REGIONAL UNIVESITARIO', 'av luis prado 908', 'lunes', 'viernes', '77777777777777', '428290.png', '2023-11-08 17:01:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `idrol` int(11) NOT NULL,
  `nomrol` text NOT NULL,
  `estado` char(1) NOT NULL,
  `fere` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`idrol`, `nomrol`, `estado`, `fere`) VALUES
(1, 'administrador', '1', '2023-10-31 23:00:44'),
(2, 'secretaria', '1', '2023-10-31 23:00:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `usuario` text NOT NULL,
  `correo` text NOT NULL,
  `clave` text NOT NULL,
  `rol` int(11) NOT NULL,
  `state` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `correo`, `clave`, `rol`, `state`) VALUES
(1, 'administrador00', 'admin98', 'admin01@gmail.com', 'b0baee9d279d34fa1dfd71aadb908c3f', 1, '1'),
(2, 'secretaria', 'secretari998m', 'secrertt@gmail.com', 'b0baee9d279d34fa1dfd71aadb908c3f', 2, '0');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`idv`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idmedicam` (`idmedicam`);

--
-- Indices de la tabla `cate_medica`
--
ALTER TABLE `cate_medica`
  ADD PRIMARY KEY (`idcatmedia`);

--
-- Indices de la tabla `consultorio`
--
ALTER TABLE `consultorio`
  ADD PRIMARY KEY (`idconsul`);

--
-- Indices de la tabla `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idconsul` (`idconsul`),
  ADD KEY `idmedic` (`idmedic`),
  ADD KEY `idpat` (`idpat`);

--
-- Indices de la tabla `medicamento`
--
ALTER TABLE `medicamento`
  ADD PRIMARY KEY (`idmedicam`),
  ADD KEY `idcatmedia` (`idcatmedia`);

--
-- Indices de la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD PRIMARY KEY (`idmedic`),
  ADD KEY `idconsul` (`idconsul`);

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`idord`);

--
-- Indices de la tabla `paciente`
--
ALTER TABLE `paciente`
  ADD PRIMARY KEY (`idpat`);

--
-- Indices de la tabla `pacie_archi`
--
ALTER TABLE `pacie_archi`
  ADD PRIMARY KEY (`idparc`),
  ADD KEY `idpat` (`idpat`),
  ADD KEY `idmedic` (`idmedic`),
  ADD KEY `id` (`id`);

--
-- Indices de la tabla `pacie_histo`
--
ALTER TABLE `pacie_histo`
  ADD PRIMARY KEY (`idhispa`),
  ADD KEY `id` (`id`),
  ADD KEY `idmedic` (`idmedic`),
  ADD KEY `idpat` (`idpat`);

--
-- Indices de la tabla `pacie_tria`
--
ALTER TABLE `pacie_tria`
  ADD PRIMARY KEY (`idpactri`),
  ADD KEY `idpat` (`idpat`),
  ADD KEY `idmedic` (`idmedic`),
  ADD KEY `id` (`id`);

--
-- Indices de la tabla `perfil`
--
ALTER TABLE `perfil`
  ADD PRIMARY KEY (`idperf`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`idrol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rol` (`rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cart`
--
ALTER TABLE `cart`
  MODIFY `idv` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cate_medica`
--
ALTER TABLE `cate_medica`
  MODIFY `idcatmedia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `consultorio`
--
ALTER TABLE `consultorio`
  MODIFY `idconsul` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `medicamento`
--
ALTER TABLE `medicamento`
  MODIFY `idmedicam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `medicos`
--
ALTER TABLE `medicos`
  MODIFY `idmedic` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `idord` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `paciente`
--
ALTER TABLE `paciente`
  MODIFY `idpat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pacie_archi`
--
ALTER TABLE `pacie_archi`
  MODIFY `idparc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pacie_histo`
--
ALTER TABLE `pacie_histo`
  MODIFY `idhispa` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pacie_tria`
--
ALTER TABLE `pacie_tria`
  MODIFY `idpactri` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `perfil`
--
ALTER TABLE `perfil`
  MODIFY `idperf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `idrol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`idmedicam`) REFERENCES `medicamento` (`idmedicam`);

--
-- Filtros para la tabla `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`idconsul`) REFERENCES `consultorio` (`idconsul`),
  ADD CONSTRAINT `events_ibfk_2` FOREIGN KEY (`idmedic`) REFERENCES `medicos` (`idmedic`),
  ADD CONSTRAINT `events_ibfk_3` FOREIGN KEY (`idpat`) REFERENCES `paciente` (`idpat`);

--
-- Filtros para la tabla `medicamento`
--
ALTER TABLE `medicamento`
  ADD CONSTRAINT `medicamento_ibfk_1` FOREIGN KEY (`idcatmedia`) REFERENCES `cate_medica` (`idcatmedia`);

--
-- Filtros para la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD CONSTRAINT `medicos_ibfk_1` FOREIGN KEY (`idconsul`) REFERENCES `consultorio` (`idconsul`);

--
-- Filtros para la tabla `pacie_archi`
--
ALTER TABLE `pacie_archi`
  ADD CONSTRAINT `pacie_archi_ibfk_1` FOREIGN KEY (`idpat`) REFERENCES `paciente` (`idpat`),
  ADD CONSTRAINT `pacie_archi_ibfk_2` FOREIGN KEY (`idmedic`) REFERENCES `medicos` (`idmedic`),
  ADD CONSTRAINT `pacie_archi_ibfk_3` FOREIGN KEY (`id`) REFERENCES `events` (`id`);

--
-- Filtros para la tabla `pacie_histo`
--
ALTER TABLE `pacie_histo`
  ADD CONSTRAINT `pacie_histo_ibfk_1` FOREIGN KEY (`id`) REFERENCES `events` (`id`),
  ADD CONSTRAINT `pacie_histo_ibfk_2` FOREIGN KEY (`idmedic`) REFERENCES `medicos` (`idmedic`),
  ADD CONSTRAINT `pacie_histo_ibfk_3` FOREIGN KEY (`idpat`) REFERENCES `paciente` (`idpat`);

--
-- Filtros para la tabla `pacie_tria`
--
ALTER TABLE `pacie_tria`
  ADD CONSTRAINT `pacie_tria_ibfk_1` FOREIGN KEY (`idpat`) REFERENCES `paciente` (`idpat`),
  ADD CONSTRAINT `pacie_tria_ibfk_2` FOREIGN KEY (`idmedic`) REFERENCES `medicos` (`idmedic`),
  ADD CONSTRAINT `pacie_tria_ibfk_3` FOREIGN KEY (`id`) REFERENCES `events` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol`) REFERENCES `rol` (`idrol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
