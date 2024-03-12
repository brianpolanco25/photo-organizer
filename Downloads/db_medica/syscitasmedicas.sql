-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-02-2024 a las 01:48:58
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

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

--
-- Volcado de datos para la tabla `cate_medica`
--

INSERT INTO `cate_medica` (`idcatmedia`, `nomedicam`, `estado`, `fere`) VALUES
(1, 'Jabon', '1', '2023-11-09 20:06:50'),
(2, 'FILTROS', '1', '2023-11-09 20:38:51'),
(3, 'SERVICIOS', '1', '2023-11-10 19:40:24'),
(4, 'LASER', '1', '2024-02-16 19:51:20'),
(5, 'MESOTERAPIA DE ACNE', '1', '2024-02-02 22:24:59'),
(6, 'MASAJES RELAJANTES', '1', '2024-02-02 23:36:36'),
(7, 'FILTRO ANUBIS', '1', '2024-02-05 22:04:09'),
(8, 'SEBOSEDIL', '1', '2024-02-05 22:11:07'),
(9, 'TANIT', '1', '2024-02-05 22:11:24'),
(10, 'HECCUS', '1', '2024-02-05 22:16:52'),
(11, 'DEPILACION CON CERA', '1', '2024-02-06 20:41:13'),
(12, 'LABORATORIO ANACEL', '1', '2024-02-09 21:32:23'),
(13, 'LAB. GV', '1', '2024-02-16 19:27:44'),
(14, 'RETINOICO', '1', '2024-02-16 19:47:50');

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

--
-- Volcado de datos para la tabla `consultorio`
--

INSERT INTO `consultorio` (`idconsul`, `nomconsul`, `descr`, `estado`, `fere`) VALUES
(1, 'Estetica', '----', '1', '2023-11-09 19:56:30');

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

--
-- Volcado de datos para la tabla `events`
--

INSERT INTO `events` (`id`, `title`, `color`, `idpat`, `idmedic`, `idconsul`, `estado`, `ourtim`, `tiemp`, `cost`, `indic`, `start`, `end`, `fere`, `stu`, `sttt`) VALUES
(1, 'test', '#40E0D0', 1, 2, 1, '1', '15:30:00', '30', '1000', '', '2023-11-09 00:00:00', '0000-00-00 00:00:00', '2023-11-09 20:34:08', '', ''),
(2, 'CHEQUEO BOTOX', '#40E0D0', 5, 2, 1, '2', '09:00:00', '15', '0.00', '', '2023-12-05 00:00:00', '0000-00-00 00:00:00', '2023-11-22 17:18:47', '', ''),
(3, 'CHEQUEO BOTOX', '#40E0D0', 6, 2, 1, '2', '10:00:00', '30', '0000', '', '2023-12-07 00:00:00', '0000-00-00 00:00:00', '2023-11-24 16:49:01', '', ''),
(4, 'CHEQUEO BOTOX', '#40E0D0', 4, 2, 1, '2', '11:00:00', '30', '', '', '2023-12-07 00:00:00', '0000-00-00 00:00:00', '2023-11-24 17:33:38', '', ''),
(5, 'chequeo', '#40E0D0', 2, 2, 1, '2', '10:00:00', '30', '1500', '', '2023-12-02 00:00:00', '0000-00-00 00:00:00', '2023-11-28 16:25:52', '', ''),
(6, 'botox', '#40E0D0', 6, 2, 1, '2', '11:11:00', '30', '', '', '2023-12-06 00:00:00', '0000-00-00 00:00:00', '2023-12-05 21:11:05', '', ''),
(7, 'CHEQUEO BOTOX', '#40E0D0', 12, 2, 1, '2', '11:00:00', '30', '0.00', 'OBSERVAR SURCOS Y OJERAS', '2024-01-18 00:00:00', '0000-00-00 00:00:00', '2024-01-03 22:40:34', '', ''),
(8, 'LACER AXCILAS', '#40E0D0', 15, 2, 1, '2', '13:30:00', '15', '', 'LACER', '2024-01-26 00:00:00', '0000-00-00 00:00:00', '2024-01-05 19:38:26', '', ''),
(9, 'CHQUEO BOTOX', '#40E0D0', 16, 2, 1, '2', '11:00:00', '30', '0.00', '', '2024-01-10 00:00:00', '0000-00-00 00:00:00', '2024-01-08 22:51:10', '', ''),
(10, 'PACIENTE DE LACER', '#40E0D0', 17, 2, 1, '2', '17:00:00', '15', '700', '', '2024-02-08 00:00:00', '0000-00-00 00:00:00', '2024-01-08 23:22:55', '', ''),
(11, 'MESOTERAPIA REDUCTORA (LIPOLYTICS)', '#40E0D0', 19, 2, 1, '2', '10:00:00', '15', '4500-1500', '', '2024-01-15 00:00:00', '0000-00-00 00:00:00', '2024-01-09 21:56:38', '', ''),
(12, 'CHEQUEO BOTOX', '#40E0D0', 21, 2, 1, '2', '11:00:00', '30', '0.00', 'OBSERVAR HILOS', '2024-01-27 00:00:00', '0000-00-00 00:00:00', '2024-01-16 22:00:33', '', ''),
(13, 'CHEQUEO BOTOX', '#40E0D0', 23, 2, 1, '2', '14:30:00', '30', '', 'CHEQUEO BOTOX', '2024-01-30 00:00:00', '0000-00-00 00:00:00', '2024-01-17 22:08:42', '', ''),
(14, 'CHEQUEO BOTOX Y OJERAS', '#40E0D0', 24, 2, 1, '2', '11:00:00', '15', '0.00', '', '2024-02-03 00:00:00', '0000-00-00 00:00:00', '2024-01-22 20:49:17', '', ''),
(15, 'MESOTERAPIA ACNE', '#40E0D0', 27, 2, 1, '2', '15:00:00', '30', '1500', '', '2024-02-16 00:00:00', '0000-00-00 00:00:00', '2024-02-10 16:52:35', '', ''),
(16, 'CHEQUEO BOTOX', '#40E0D0', 28, 2, 1, '2', '15:00:00', '30', '0.00', '', '2024-02-15 00:00:00', '0000-00-00 00:00:00', '2024-02-10 17:00:21', '', ''),
(17, 'CHEQUEO BOTOX', '#40E0D0', 29, 2, 1, '2', '16:00:00', '30', '0.00', '', '2024-02-19 00:00:00', '0000-00-00 00:00:00', '2024-02-10 17:02:21', '', '');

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
(1, '---', 'Vicorva Jabon', 1, '0', 100.00, '2023-11-30', '0', '2023-11-10 16:45:18'),
(2, '1', 'DEP. CON CERA CORPORAL COMPL.', 11, '198', 3500.00, '2025-02-20', '1', '2024-02-06 21:50:38'),
(3, '8470001674227', 'FOTOULTRA100 ISDIN COLOR', 2, '1', 2270.00, '2026-01-01', '1', '2023-11-10 16:45:18'),
(4, '8470001710529', 'FOTOULTRA100ISDIN SIN COLOR', 2, '1', 2270.00, '2025-12-12', '1', '2023-11-22 17:12:52'),
(5, '01', 'LIMPIEZA FACIAL PROFUNDA', 3, '99', 2500.00, '2026-12-26', '1', '2024-02-09 21:40:29'),
(6, '02', 'DERMAPENG', 3, '99', 3500.00, '2026-12-26', '1', '2023-12-27 22:23:59'),
(7, '03', 'DERMAPLANING', 3, '100', 3500.00, '2026-12-26', '1', '2023-11-10 20:49:58'),
(8, '00002', 'LASER BARBILLA', 4, '99', 700.00, '2525-02-20', '1', '2024-02-16 19:47:11'),
(9, '21734', 'JABON ARCILLA', 1, '4', 600.00, '2026-02-01', '1', '2024-02-09 21:40:29'),
(10, '0102', 'MESOTERPIA ACNE', 5, '99', 1500.00, '2026-02-02', '1', '2024-02-02 22:26:36'),
(11, '0002', 'ANUBIS PL PROTECTOR', 7, '14', 1930.00, '2027-04-29', '1', '2024-02-05 22:10:44'),
(12, '003', 'SEBOSEDIL ESP.', 8, '2', 1530.00, '2025-04-04', '1', '2024-02-05 22:12:49'),
(13, '004', 'SEBOSEDIL GEL', 8, '3', 900.00, '2026-01-01', '1', '2024-02-05 22:13:49'),
(14, '005', 'DEPIGMENTING FLUI', 9, '4', 1450.00, '2025-12-12', '1', '2024-02-05 22:16:06'),
(15, '006', 'HECCUS', 10, '998', 1500.00, '2030-02-20', '1', '2024-02-05 22:38:02'),
(16, '007', 'MASAJE RELAJANTE', 6, '198', 1500.00, '2027-02-25', '1', '2024-02-06 21:52:13'),
(17, '0007', 'FILTRO GEL PLUS GV', 2, '5', 1400.00, '2028-02-20', '1', '2024-02-16 19:44:57'),
(18, '009', 'RETINOICO GV', 14, '5', 500.00, '2555-02-20', '1', '2024-02-16 19:50:59');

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
(1, 'ejemploooo', '7711111111', '99890000', 'mmmmmm', 'masculino', 1, 'ejemplitoo009@gmail.com', 'b0baee9d279d34fa1dfd71aadb908c3f', 3, '1', '1', '', '2023-11-28 17:29:49'),
(2, 'Yahaira Baez', '----', '8094259281', 'San cristobal', 'femenino', 1, 'yabaezm@gmail.com', 'c98787163bf5c1c62d1bc330a863e5a8', 3, '1', '1', '', '2023-11-09 19:59:01');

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

--
-- Volcado de datos para la tabla `orders`
--

INSERT INTO `orders` (`idord`, `user_id`, `nomcl`, `method`, `total_products`, `total_price`, `placed_on`, `payment_status`, `tipc`) VALUES
(1, 2, 'Ejemplo', 'Efectivo', ', sdsd ( 1 )', 100.00, '2023-11-09', 'Aceptado', 'Ticket'),
(2, 2, 'ejemplo', 'Efectivo', ', Vicorva Jabon ( 1 ), FOTOULTRA100 ISDIN COLOR ( 1 )', 2370.00, '2023-11-10', 'Aceptado', 'Ticket'),
(3, 2, 'MARIA ', 'Efectivo', ', FOTOULTRA100ISDIN SIN COLOR ( 1 )', 2270.00, '2023-11-22', 'Aceptado', 'Ticket'),
(4, 2, '', 'Efectivo', ', DERMAPENG ( 1 )', 3500.00, '2023-12-27', 'Aceptado', 'Ticket'),
(5, 2, 'ROSMERY JAVIER', 'Tarjeta de debito y credito', ', LACER BARBILLA ( 1 )', 700.00, '2024-01-08', 'Aceptado', 'Ticket'),
(6, 2, 'LILIAN PEÑA', 'Tarjeta de debito y credito', ', JABON ARCILLA ( 1 ), MESOTERPIA ACNE ( 1 )', 2100.00, '2024-02-02', 'Aceptado', 'Ticket'),
(7, 2, 'JUANA DE ORBE', 'Efectivo', ', HECCUS ( 1 )', 1500.00, '2024-02-05', 'Aceptado', 'Ticket'),
(8, 2, 'PASCUAL', 'Efectivo', ', CORPORAL COMPLETO ( 1 )', 3500.00, '2024-02-06', 'Aceptado', 'Ticket'),
(9, 2, 'MANUEL', 'Efectivo', ', MASAJE RELAJANTE ( 1 )', 1500.00, '2024-02-06', 'Aceptado', 'Ticket'),
(10, 2, 'NICOLAS BENZANT ', 'Efectivo', ', JABON ARCILLA ( 1 ), LIMPIEZA FACIAL PROFUNDA ( 1 )', 3100.00, '2024-02-09', 'Aceptado', 'Ticket');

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

--
-- Volcado de datos para la tabla `paciente`
--

INSERT INTO `paciente` (`idpat`, `nompa`, `numpat`, `telepat`, `correo`, `clave`, `rol`, `nacipat`, `sexpat`, `direcpat`, `estado`, `foto`, `st`, `fere`) VALUES
(1, 'MARIA CUEVAS', '------', '809-545-1409', '', '', '4', '2023-03-03', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '724457.jpg', '1', '2023-12-19 19:00:06'),
(2, 'KATERIN DE JESUS', '-------', '787/361/9717', '', '', '4', '2010-06-21', 'femenino', 'CENTRO DE SAN CRISTOBAL', '1', '', '1', '2023-11-24 17:52:01'),
(3, 'CARMEN PAREDES', '------', '829/696/5638', '', '', '4', '2012-06-21', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2023-11-24 17:45:06'),
(4, 'CARY VALLEJO', '-------', '849/244/1395', '', '', '4', '1970-07-28', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2023-11-24 17:39:24'),
(5, 'MARIA ESTHER BREA', '-------', '809/419/5299', '', '', '4', '1971-03-27', 'femenino', 'SAN CRISTOBAL', '1', '', '1', '2023-11-24 17:39:12'),
(6, 'GIA FRANCA', '-------', '829/353/1327', '', '', '4', '1978-05-24', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2023-11-24 17:39:01'),
(7, 'Martha Baez', '-----', '849-205-0744', '', '', '4', '1111-11-26', 'femenino', 'Haina San Cristobal', '1', '', '1', '2023-12-11 20:39:45'),
(8, 'Cristi Runce', '....', '829/552/6146', '', '', '4', '0001-01-20', 'masculino', 'CAMBITA', '1', '', '1', '2023-12-27 22:54:19'),
(9, 'Mayra Castillo', '---', '1929/592/6558', '', '', '4', '1960-09-08', 'femenino', 'Stados Unidos', '1', '', '1', '2023-12-27 22:58:02'),
(10, 'BETSAIDA MESA', '----', '809-779-9721', '', '', '4', '1988-01-31', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2023-12-27 23:03:25'),
(11, 'MICHEL MATOS COSMETICENTRO', '--', '829/695/9525', '', '', '4', '0009-06-15', 'femenino', 'CENTRO SAN CRITOBAL', '1', '', '1', '2023-12-27 23:04:39'),
(12, 'ORQUIDEA ARABIA', '.....', '829/942/5316', '', '', '4', '2222-02-22', 'femenino', 'CENTRO DE SAN CRISTOBAL', '1', '', '1', '2024-01-03 22:37:41'),
(13, 'BERNARDA MELENDEZ', '..', '829/466/0265', '', '', '4', '0001-01-01', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2024-01-03 23:04:49'),
(14, 'RAISY DE LA CRUZ', '......', '829/342-8397', '', '', '4', '0000-00-00', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2024-01-03 23:43:08'),
(15, 'DARIANNA DIAZ', '...', '849/750/9082', '', '', '4', '2004-03-20', 'femenino', 'CENTRO DE SAN CRISTOBAL', '1', '', '1', '2024-01-05 19:36:03'),
(16, 'JUANA DEL ORBE', '--------', '809/710/8668', '', '', '4', '0001-10-06', 'femenino', 'SAN CRISTOBAL', '1', '', '1', '2024-01-08 22:50:04'),
(17, 'ROSMERY JAVIER', '----', '809-889-4511', 'JAVIER@ROSMERY', '', '4', '1996-08-07', 'femenino', 'CENTRO', '1', '', '1', '2024-01-08 23:21:53'),
(18, 'ANNY TEJEDA', '-----', '1/609/540/5156', '', '', '4', '1983-06-19', 'femenino', 'SAN  CRISTOBAL', '1', '', '1', '2024-01-09 17:14:11'),
(19, 'JUAN DAVID DOMINGUEZ', '----/', '829/876/9707', '', '', '4', '1111-12-12', 'masculino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2024-01-09 21:54:44'),
(20, 'JOSELIN CUEVAS', '------00', '809/288/1587', '', '', '4', '1965-02-05', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2024-01-09 21:58:28'),
(21, 'MORENA SANCHEZ', '----', '849-361-6821', 'MORENA@GMAIL.COM', '', '4', '0000-00-00', 'femenino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2024-01-16 21:58:25'),
(22, 'MARLEN ZOTO', '........', '8298943537', '', '', '4', '2222-02-07', 'femenino', 'CENTRO', '1', '', '1', '2024-01-16 20:40:09'),
(23, 'MAXIMO JIMENEZ', '0000000', '809/618/8458', 'MAXIMO@GMAIL.COM', '', '4', '1111-11-27', 'masculino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2024-01-17 21:48:00'),
(24, 'BENITO ALCANTARA', '------', '829/705/9157', 'BENITO@GMAIL.COM', '', '4', '0777-07-07', 'masculino', 'CANASTICA', '1', '', '1', '2024-01-22 20:40:16'),
(25, 'Charom Enrriquez', '---', '829/859/2478', '', '', '4', '0025-02-11', 'femenino', '.......', '1', '', '1', '2024-02-02 19:04:04'),
(26, 'GREGORY WRIBE', '----', '829/370/6382', 'GREGORY@GMAIL.COM', '', '4', '1986-12-08', 'masculino', 'CENTRO SAN CRISTOBAL', '1', '', '1', '2024-02-05 22:02:49'),
(27, 'LILIAN PEÑA', '-----', '809/816/4961', 'LILIAN@GMAIL.COM', '', '4', '1229-07-07', 'femenino', 'SAN CRISTOBAL', '1', '', '1', '2024-02-10 16:51:28'),
(28, 'MARIANNY CAMILO', '----', '------', 'CAMILO@GMAIL.COM', '', '4', '0555-05-05', 'femenino', 'SANTO DOMINGO', '1', '', '1', '2024-02-10 16:59:27'),
(29, 'YEISON', '---', '---', 'YEISON@GMAIL.COM', '', '4', '1999-04-04', 'masculino', 'SANTO DOMINGO', '1', '', '1', '2024-02-10 17:01:37'),
(30, 'GREGORY WRIBE', '----', '----', 'GREGORI@GMAIL.COM', '', '4', '0044-04-04', 'masculino', 'PALMERA', '1', '', '1', '2024-02-10 17:05:15');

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

--
-- Volcado de datos para la tabla `pacie_histo`
--

INSERT INTO `pacie_histo` (`idhispa`, `id`, `idmedic`, `idpat`, `diagn`, `exafisi`, `trata`, `recet`, `stt`, `firma`, `fere`) VALUES
(1, 1, 2, 1, 'sdsd', 'sdsd', 'sdsd', 'sdsd', '1', '654d41d9deca3.png', '2023-11-09 20:32:25');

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
(1, 'ESTHETIC HOME & SPA', 'C/ bn, NO.20, URB FAVIDRIO', 'lunes', 'viernes', '112775820', '725237.jpg', '2023-11-09 00:13:14');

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
(2, 'Massiel', 'Massiel1', 'massielbs02@gmail.com', '5eed44febd3fb77bf1d8f530b41e195b', 1, '1'),
(3, 'oooo', 'oooo09', 'secreta98@gmail.com', 'b0baee9d279d34fa1dfd71aadb908c3f', 2, '1');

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
  MODIFY `idv` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `cate_medica`
--
ALTER TABLE `cate_medica`
  MODIFY `idcatmedia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `consultorio`
--
ALTER TABLE `consultorio`
  MODIFY `idconsul` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `medicamento`
--
ALTER TABLE `medicamento`
  MODIFY `idmedicam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `medicos`
--
ALTER TABLE `medicos`
  MODIFY `idmedic` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `idord` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `paciente`
--
ALTER TABLE `paciente`
  MODIFY `idpat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `pacie_archi`
--
ALTER TABLE `pacie_archi`
  MODIFY `idparc` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pacie_histo`
--
ALTER TABLE `pacie_histo`
  MODIFY `idhispa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
