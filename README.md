Base de datos para que funcione el programa[ajedrez_online.sql](https://github.com/user-attachments/files/35706408/ajedrez_online.sql)
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 25-11-2026 a las 04:46:10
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
-- Base de datos: `ajedrez_online`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos`
--

CREATE TABLE `movimientos` (
  `id` int(11) NOT NULL,
  `partida_id` int(11) NOT NULL,
  `jugador_id` int(11) NOT NULL,
  `numero_movimiento` int(11) NOT NULL,
  `origen` varchar(5) NOT NULL,
  `destino` varchar(5) NOT NULL,
  `pieza` varchar(20) DEFAULT NULL,
  `notacion` varchar(20) DEFAULT NULL,
  `fen_resultante` text NOT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos`
--

INSERT INTO `movimientos` (`id`, `partida_id`, `jugador_id`, `numero_movimiento`, `origen`, `destino`, `pieza`, `notacion`, `fen_resultante`, `fecha_movimiento`) VALUES
(1, 6, 1, 1, 'e2', 'e4', 'p', 'e4', 'rnbqkbnr/pppppppp/8/8/4P3/8/PPPP1PPP/RNBQKBNR b KQkq - 0 1', '2026-11-23 00:21:33'),
(2, 6, 2, 2, 'c7', 'c5', 'p', 'c5', 'rnbqkbnr/pp1ppppp/8/2p5/4P3/8/PPPP1PPP/RNBQKBNR w KQkq - 0 2', '2026-11-23 00:21:37'),
(3, 6, 1, 3, 'b1', 'a3', 'n', 'Na3', 'rnbqkbnr/pp1ppppp/8/2p5/4P3/N7/PPPP1PPP/R1BQKBNR b KQkq - 1 2', '2026-11-23 00:21:41'),
(4, 6, 2, 4, 'g7', 'g5', 'p', 'g5', 'rnbqkbnr/pp1ppp1p/8/2p3p1/4P3/N7/PPPP1PPP/R1BQKBNR w KQkq - 0 3', '2026-11-23 00:21:47'),
(5, 6, 1, 5, 'f1', 'b5', 'b', 'Bb5', 'rnbqkbnr/pp1ppp1p/8/1Bp3p1/4P3/N7/PPPP1PPP/R1BQK1NR b KQkq - 1 3', '2026-11-23 00:22:01'),
(6, 6, 2, 6, 'e7', 'e5', 'p', 'e5', 'rnbqkbnr/pp1p1p1p/8/1Bp1p1p1/4P3/N7/PPPP1PPP/R1BQK1NR w KQkq - 0 4', '2026-11-23 00:22:48'),
(7, 6, 1, 7, 'd1', 'f3', 'q', 'Qf3', 'rnbqkbnr/pp1p1p1p/8/1Bp1p1p1/4P3/N4Q2/PPPP1PPP/R1B1K1NR b KQkq - 1 4', '2026-11-23 00:23:03'),
(8, 6, 2, 8, 'h7', 'h5', 'p', 'h5', 'rnbqkbnr/pp1p1p2/8/1Bp1p1pp/4P3/N4Q2/PPPP1PPP/R1B1K1NR w KQkq - 0 5', '2026-11-23 00:23:10'),
(9, 6, 1, 9, 'd2', 'd3', 'p', 'd3', 'rnbqkbnr/pp1p1p2/8/1Bp1p1pp/4P3/N2P1Q2/PPP2PPP/R1B1K1NR b KQkq - 0 5', '2026-11-23 00:23:18'),
(10, 6, 2, 10, 'g5', 'g4', 'p', 'g4', 'rnbqkbnr/pp1p1p2/8/1Bp1p2p/4P1p1/N2P1Q2/PPP2PPP/R1B1K1NR w KQkq - 0 6', '2026-11-23 00:23:21'),
(11, 6, 1, 11, 'f3', 'e3', 'q', 'Qe3', 'rnbqkbnr/pp1p1p2/8/1Bp1p2p/4P1p1/N2PQ3/PPP2PPP/R1B1K1NR b KQkq - 1 6', '2026-11-23 00:23:30'),
(12, 6, 2, 12, 'h8', 'h7', 'r', 'Rh7', 'rnbqkbn1/pp1p1p1r/8/1Bp1p2p/4P1p1/N2PQ3/PPP2PPP/R1B1K1NR w KQq - 2 7', '2026-11-23 00:23:43'),
(13, 6, 1, 13, 'c1', 'd2', 'b', 'Bd2', 'rnbqkbn1/pp1p1p1r/8/1Bp1p2p/4P1p1/N2PQ3/PPPB1PPP/R3K1NR b KQq - 3 7', '2026-11-23 00:24:01'),
(14, 6, 2, 14, 'f7', 'f5', 'p', 'f5', 'rnbqkbn1/pp1p3r/8/1Bp1pp1p/4P1p1/N2PQ3/PPPB1PPP/R3K1NR w KQq - 0 8', '2026-11-23 00:24:10'),
(15, 6, 1, 15, 'e4', 'f5', 'p', 'exf5', 'rnbqkbn1/pp1p3r/8/1Bp1pP1p/6p1/N2PQ3/PPPB1PPP/R3K1NR b KQq - 0 8', '2026-11-23 00:24:13'),
(16, 6, 2, 16, 'h7', 'f7', 'r', 'Rf7', 'rnbqkbn1/pp1p1r2/8/1Bp1pP1p/6p1/N2PQ3/PPPB1PPP/R3K1NR w KQq - 1 9', '2026-11-23 00:24:26'),
(17, 6, 1, 17, 'f5', 'f6', 'p', 'f6', 'rnbqkbn1/pp1p1r2/5P2/1Bp1p2p/6p1/N2PQ3/PPPB1PPP/R3K1NR b KQq - 0 9', '2026-11-23 00:24:34'),
(18, 6, 2, 18, 'f7', 'f6', 'r', 'Rxf6', 'rnbqkbn1/pp1p4/5r2/1Bp1p2p/6p1/N2PQ3/PPPB1PPP/R3K1NR w KQq - 0 10', '2026-11-23 00:24:45'),
(19, 6, 1, 19, 'e3', 'g5', 'q', 'Qg5', 'rnbqkbn1/pp1p4/5r2/1Bp1p1Qp/6p1/N2P4/PPPB1PPP/R3K1NR b KQq - 1 10', '2026-11-23 00:24:52'),
(20, 6, 2, 20, 'g8', 'e7', 'n', 'Ne7', 'rnbqkb2/pp1pn3/5r2/1Bp1p1Qp/6p1/N2P4/PPPB1PPP/R3K1NR w KQq - 2 11', '2026-11-23 00:24:57'),
(21, 6, 1, 21, 'g5', 'f6', 'q', 'Qxf6', 'rnbqkb2/pp1pn3/5Q2/1Bp1p2p/6p1/N2P4/PPPB1PPP/R3K1NR b KQq - 0 11', '2026-11-23 00:25:10'),
(22, 6, 2, 22, 'd8', 'b6', 'q', 'Qb6', 'rnb1kb2/pp1pn3/1q3Q2/1Bp1p2p/6p1/N2P4/PPPB1PPP/R3K1NR w KQq - 1 12', '2026-11-23 00:25:32'),
(23, 6, 1, 23, 'c2', 'c4', 'p', 'c4', 'rnb1kb2/pp1pn3/1q3Q2/1Bp1p2p/2P3p1/N2P4/PP1B1PPP/R3K1NR b KQq - 0 12', '2026-11-23 00:25:39'),
(24, 6, 2, 24, 'b6', 'f6', 'q', 'Qxf6', 'rnb1kb2/pp1pn3/5q2/1Bp1p2p/2P3p1/N2P4/PP1B1PPP/R3K1NR w KQq - 0 13', '2026-11-23 00:25:49'),
(25, 6, 1, 25, 'f2', 'f3', 'p', 'f3', 'rnb1kb2/pp1pn3/5q2/1Bp1p2p/2P3p1/N2P1P2/PP1B2PP/R3K1NR b KQq - 0 13', '2026-11-23 00:26:03'),
(26, 6, 2, 26, 'b8', 'c6', 'n', 'Nbc6', 'r1b1kb2/pp1pn3/2n2q2/1Bp1p2p/2P3p1/N2P1P2/PP1B2PP/R3K1NR w KQq - 1 14', '2026-11-23 00:26:14'),
(27, 6, 1, 27, 'f3', 'g4', 'p', 'fxg4', 'r1b1kb2/pp1pn3/2n2q2/1Bp1p2p/2P3P1/N2P4/PP1B2PP/R3K1NR b KQq - 0 14', '2026-11-23 00:26:23'),
(28, 6, 2, 28, 'h5', 'g4', 'p', 'hxg4', 'r1b1kb2/pp1pn3/2n2q2/1Bp1p3/2P3p1/N2P4/PP1B2PP/R3K1NR w KQq - 0 15', '2026-11-23 00:26:31'),
(29, 6, 1, 29, 'e1', 'c1', 'k', 'O-O-O', 'r1b1kb2/pp1pn3/2n2q2/1Bp1p3/2P3p1/N2P4/PP1B2PP/2KR2NR b q - 1 15', '2026-11-23 00:26:42'),
(30, 6, 2, 30, 'f6', 'f1', 'q', 'Qf1', 'r1b1kb2/pp1pn3/2n5/1Bp1p3/2P3p1/N2P4/PP1B2PP/2KR1qNR w q - 2 16', '2026-11-23 00:26:50'),
(31, 6, 1, 31, 'd1', 'f1', 'r', 'Rxf1', 'r1b1kb2/pp1pn3/2n5/1Bp1p3/2P3p1/N2P4/PP1B2PP/2K2RNR b q - 0 16', '2026-11-23 00:26:53'),
(32, 6, 2, 32, 'f8', 'h6', 'b', 'Bh6', 'r1b1k3/pp1pn3/2n4b/1Bp1p3/2P3p1/N2P4/PP1B2PP/2K2RNR w q - 1 17', '2026-11-23 00:26:58'),
(33, 6, 1, 33, 'd2', 'h6', 'b', 'Bxh6', 'r1b1k3/pp1pn3/2n4B/1Bp1p3/2P3p1/N2P4/PP4PP/2K2RNR b q - 0 17', '2026-11-23 00:27:08'),
(34, 6, 2, 34, 'a7', 'a6', 'p', 'a6', 'r1b1k3/1p1pn3/p1n4B/1Bp1p3/2P3p1/N2P4/PP4PP/2K2RNR w q - 0 18', '2026-11-23 00:27:16'),
(35, 6, 1, 35, 'h2', 'h3', 'p', 'h3', 'r1b1k3/1p1pn3/p1n4B/1Bp1p3/2P3p1/N2P3P/PP4P1/2K2RNR b q - 0 18', '2026-11-23 00:27:51'),
(36, 6, 2, 36, 'a6', 'b5', 'p', 'axb5', 'r1b1k3/1p1pn3/2n4B/1pp1p3/2P3p1/N2P3P/PP4P1/2K2RNR w q - 0 19', '2026-11-23 00:27:56'),
(37, 6, 1, 37, 'h3', 'g4', 'p', 'hxg4', 'r1b1k3/1p1pn3/2n4B/1pp1p3/2P3P1/N2P4/PP4P1/2K2RNR b q - 0 19', '2026-11-23 00:28:11'),
(38, 6, 2, 38, 'b5', 'c4', 'p', 'bxc4', 'r1b1k3/1p1pn3/2n4B/2p1p3/2p3P1/N2P4/PP4P1/2K2RNR w q - 0 20', '2026-11-23 00:28:25'),
(39, 6, 1, 39, 'd3', 'c4', 'p', 'dxc4', 'r1b1k3/1p1pn3/2n4B/2p1p3/2P3P1/N7/PP4P1/2K2RNR b q - 0 20', '2026-11-23 00:28:30'),
(40, 6, 2, 40, 'b7', 'b5', 'p', 'b5', 'r1b1k3/3pn3/2n4B/1pp1p3/2P3P1/N7/PP4P1/2K2RNR w q - 0 21', '2026-11-23 00:28:48'),
(41, 6, 1, 41, 'g4', 'g5', 'p', 'g5', 'r1b1k3/3pn3/2n4B/1pp1p1P1/2P5/N7/PP4P1/2K2RNR b q - 0 21', '2026-11-23 00:28:57'),
(42, 6, 2, 42, 'c6', 'a5', 'n', 'Na5', 'r1b1k3/3pn3/7B/npp1p1P1/2P5/N7/PP4P1/2K2RNR w q - 1 22', '2026-11-23 00:29:06'),
(43, 6, 1, 43, 'c4', 'b5', 'p', 'cxb5', 'r1b1k3/3pn3/7B/nPp1p1P1/8/N7/PP4P1/2K2RNR b q - 0 22', '2026-11-23 00:29:10'),
(44, 6, 2, 44, 'c5', 'c4', 'p', 'c4', 'r1b1k3/3pn3/7B/nP2p1P1/2p5/N7/PP4P1/2K2RNR w q - 0 23', '2026-11-23 00:29:18'),
(45, 6, 1, 45, 'g2', 'g4', 'p', 'g4', 'r1b1k3/3pn3/7B/nP2p1P1/2p3P1/N7/PP6/2K2RNR b q - 0 23', '2026-11-23 00:29:25'),
(46, 6, 2, 46, 'a8', 'b8', 'r', 'Rb8', '1rb1k3/3pn3/7B/nP2p1P1/2p3P1/N7/PP6/2K2RNR w - - 1 24', '2026-11-23 00:29:33'),
(47, 6, 1, 47, 'g1', 'e2', 'n', 'Ne2', '1rb1k3/3pn3/7B/nP2p1P1/2p3P1/N7/PP2N3/2K2R1R b - - 2 24', '2026-11-23 00:29:38'),
(48, 6, 2, 48, 'b8', 'b5', 'r', 'Rxb5', '2b1k3/3pn3/7B/nr2p1P1/2p3P1/N7/PP2N3/2K2R1R w - - 0 25', '2026-11-23 00:29:40'),
(49, 6, 1, 49, 'f1', 'f8', 'r', 'Rf8#', '2b1kR2/3pn3/7B/nr2p1P1/2p3P1/N7/PP2N3/2K4R b - - 1 25', '2026-11-23 00:30:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partidas`
--

CREATE TABLE `partidas` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `jugador_blancas` int(11) NOT NULL,
  `jugador_negras` int(11) DEFAULT NULL,
  `turno` enum('blancas','negras') DEFAULT 'blancas',
  `estado` enum('esperando','en_juego','finalizada') DEFAULT 'esperando',
  `resultado` varchar(50) DEFAULT NULL,
  `fen` text NOT NULL,
  `fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_fin` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `partidas`
--

INSERT INTO `partidas` (`id`, `codigo`, `jugador_blancas`, `jugador_negras`, `turno`, `estado`, `resultado`, `fen`, `fecha_inicio`, `fecha_fin`) VALUES
(1, '3289F6CC', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-22 22:43:11', NULL),
(2, '2C4E89D6', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-22 22:47:00', NULL),
(3, '68BC8A71', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-22 22:47:04', NULL),
(4, '5978CA54', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-22 23:22:36', NULL),
(5, 'C1422CC9', 1, 2, 'blancas', 'en_juego', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-22 23:56:45', NULL),
(6, 'A6CA8B3E', 1, 2, 'negras', 'en_juego', NULL, '2b1kR2/3pn3/7B/nr2p1P1/2p3P1/N7/PP2N3/2K4R b - - 1 25', '2026-11-23 00:20:14', NULL),
(7, '883D1D99', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-23 04:06:13', NULL),
(8, '8FAF4497', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-25 03:12:19', NULL),
(9, 'D53C9105', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-25 03:27:55', NULL),
(10, '30528DF9', 1, NULL, 'blancas', 'esperando', NULL, 'rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1', '2026-11-25 03:36:37', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `password`, `fecha_registro`) VALUES
(1, 'isaac', 'isaactrevino744@gmail.com', '$2y$10$OMI85QRFtcshJatTuUIo8.uqsIAbCf8IyVHXqXpreuh8w7PMQi4Ay', '2026-11-22 20:51:29'),
(2, 'Damian Treviño Sánchez', 'damiantrevino911@gmail.com', '$2y$10$VlEQOwacO0vwf5Q1.NThsupbgzi8dy8sGuTHUmUIO/Lzrz5bXCED6', '2026-11-22 23:56:32');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partida_id` (`partida_id`,`numero_movimiento`),
  ADD KEY `jugador_id` (`jugador_id`);

--
-- Indices de la tabla `partidas`
--
ALTER TABLE `partidas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `jugador_blancas` (`jugador_blancas`),
  ADD KEY `jugador_negras` (`jugador_negras`);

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
-- AUTO_INCREMENT de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT de la tabla `partidas`
--
ALTER TABLE `partidas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD CONSTRAINT `movimientos_ibfk_1` FOREIGN KEY (`partida_id`) REFERENCES `partidas` (`id`),
  ADD CONSTRAINT `movimientos_ibfk_2` FOREIGN KEY (`jugador_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `partidas`
--
ALTER TABLE `partidas`
  ADD CONSTRAINT `partidas_ibfk_1` FOREIGN KEY (`jugador_blancas`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `partidas_ibfk_2` FOREIGN KEY (`jugador_negras`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
