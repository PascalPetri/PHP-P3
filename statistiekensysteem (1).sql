-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 12 jun 2025 om 11:13
-- Serverversie: 10.4.32-MariaDB
-- PHP-versie: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `statistiekensysteem`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `bezoekers`
--

CREATE TABLE `bezoekers` (
  `id` int(11) NOT NULL,
  `land` varchar(100) DEFAULT NULL,
  `ip_adres` varchar(45) DEFAULT NULL,
  `provider` varchar(100) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `datum_tijd` datetime DEFAULT NULL,
  `referer` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `bezoekers`
--

INSERT INTO `bezoekers` (`id`, `land`, `ip_adres`, `provider`, `browser`, `datum_tijd`, `referer`) VALUES
(1, 'Duitsland', '192.168.0.1', 'KPN', 'Firefox', '2025-06-04 13:01:00', 'https://google.com'),
(2, 'Duitsland', '192.168.0.2', 'Ziggo', 'Chrome', '2025-06-04 01:25:00', 'https://google.com'),
(3, 'Duitsland', '192.168.0.3', 'KPN', 'Edge', '2025-05-23 11:22:00', 'https://nos.nl'),
(4, 'Nederland', '192.168.0.4', 'Vodafone', 'Safari', '2025-06-03 05:12:00', 'https://yahoo.com'),
(5, 'België', '192.168.0.5', 'Vodafone', 'Safari', '2025-04-26 20:21:00', 'https://nos.nl'),
(6, 'België', '192.168.0.6', 'Telenet', 'Firefox', '2025-04-22 05:35:00', 'https://bing.com'),
(7, 'Duitsland', '192.168.0.7', 'KPN', 'Safari', '2025-04-05 06:49:00', 'https://nos.nl'),
(8, 'België', '192.168.0.8', 'Vodafone', 'Firefox', '2025-05-19 18:30:00', 'https://nos.nl'),
(9, 'Duitsland', '192.168.0.9', 'KPN', 'Safari', '2025-04-15 05:16:00', 'https://duckduckgo.com'),
(10, 'Duitsland', '192.168.0.10', 'KPN', 'Firefox', '2025-05-31 18:51:00', 'https://bing.com'),
(11, 'Duitsland', '192.168.0.11', 'Vodafone', 'Chrome', '2025-04-30 03:06:00', 'https://nos.nl'),
(12, 'Duitsland', '192.168.0.12', 'Ziggo', 'Firefox', '2025-04-13 15:00:00', 'https://bing.com'),
(13, 'Duitsland', '192.168.0.13', 'KPN', 'Firefox', '2025-05-22 19:47:00', 'https://startpagina.nl'),
(14, 'België', '192.168.0.14', 'Telenet', 'Safari', '2025-04-22 06:38:00', 'https://bing.com'),
(15, 'Duitsland', '192.168.0.15', 'Vodafone', 'Edge', '2025-05-19 11:30:00', 'https://nos.nl'),
(16, 'Duitsland', '192.168.0.16', 'Vodafone', 'Chrome', '2025-06-04 20:58:00', 'https://yahoo.com'),
(17, 'Nederland', '192.168.0.17', 'Telenet', 'Chrome', '2025-05-27 09:11:00', 'https://duckduckgo.com'),
(18, 'België', '192.168.0.18', 'Ziggo', 'Chrome', '2025-04-14 11:01:00', 'https://yahoo.com'),
(19, 'België', '192.168.0.19', 'Telenet', 'Chrome', '2025-05-23 03:58:00', 'https://startpagina.nl'),
(20, 'Nederland', '192.168.0.20', 'KPN', 'Chrome', '2025-05-22 18:14:00', 'https://duckduckgo.com'),
(21, 'Nederland', '192.168.0.21', 'Ziggo', 'Edge', '2025-05-26 05:33:00', 'https://bing.com'),
(22, 'Duitsland', '192.168.0.22', 'Vodafone', 'Firefox', '2025-05-12 13:35:00', 'https://google.com'),
(23, 'Duitsland', '192.168.0.23', 'Telenet', 'Chrome', '2025-05-20 17:14:00', 'https://duckduckgo.com'),
(24, 'Duitsland', '192.168.0.24', 'Telenet', 'Edge', '2025-04-04 20:17:00', 'https://google.com'),
(25, 'Nederland', '192.168.0.25', 'KPN', 'Safari', '2025-04-04 01:31:00', 'https://google.com'),
(26, 'Nederland', '192.168.0.26', 'Telenet', 'Edge', '2025-05-21 14:23:00', 'https://yahoo.com'),
(27, 'Duitsland', '192.168.0.27', 'Vodafone', 'Edge', '2025-05-05 17:41:00', 'https://google.com'),
(28, 'België', '192.168.0.28', 'Telenet', 'Edge', '2025-05-11 08:14:00', 'https://bing.com'),
(29, 'België', '192.168.0.29', 'KPN', 'Edge', '2025-04-11 13:58:00', 'https://yahoo.com'),
(30, 'Nederland', '192.168.0.30', 'Ziggo', 'Edge', '2025-05-30 02:44:00', 'https://google.com'),
(31, 'België', '192.168.0.31', 'Telenet', 'Edge', '2025-06-05 17:18:00', 'https://duckduckgo.com'),
(32, 'Duitsland', '192.168.0.32', 'Ziggo', 'Chrome', '2025-05-02 00:57:00', 'https://bing.com'),
(33, 'België', '192.168.0.33', 'Telenet', 'Safari', '2025-05-19 11:10:00', 'https://bing.com'),
(34, 'Nederland', '192.168.0.34', 'Telenet', 'Chrome', '2025-05-07 01:56:00', 'https://google.com'),
(35, 'België', '192.168.0.35', 'Vodafone', 'Edge', '2025-06-02 09:39:00', 'https://yahoo.com'),
(36, 'België', '192.168.0.36', 'Ziggo', 'Safari', '2025-04-17 21:05:00', 'https://duckduckgo.com'),
(37, 'Duitsland', '192.168.0.37', 'Vodafone', 'Chrome', '2025-05-30 01:02:00', 'https://duckduckgo.com'),
(38, 'Nederland', '192.168.0.38', 'Vodafone', 'Chrome', '2025-04-29 00:31:00', 'https://yahoo.com'),
(39, 'Duitsland', '192.168.0.39', 'Telenet', 'Edge', '2025-04-23 12:01:00', 'https://google.com'),
(40, 'België', '192.168.0.40', 'Ziggo', 'Chrome', '2025-05-29 01:44:00', 'https://duckduckgo.com'),
(41, 'Nederland', '192.168.0.41', 'Telenet', 'Edge', '2025-05-11 06:25:00', 'https://google.com'),
(42, 'België', '192.168.0.42', 'Telenet', 'Safari', '2025-05-18 09:46:00', 'https://google.com'),
(43, 'Nederland', '192.168.0.43', 'Telenet', 'Firefox', '2025-04-04 05:07:00', 'https://bing.com'),
(44, 'Nederland', '192.168.0.44', 'Telenet', 'Edge', '2025-04-08 23:04:00', 'https://yahoo.com'),
(45, 'Duitsland', '192.168.0.45', 'KPN', 'Firefox', '2025-04-07 05:44:00', 'https://google.com'),
(46, 'Nederland', '192.168.0.46', 'Vodafone', 'Edge', '2025-05-15 03:56:00', 'https://nos.nl'),
(47, 'Nederland', '192.168.0.47', 'Ziggo', 'Chrome', '2025-05-08 03:17:00', 'https://duckduckgo.com'),
(48, 'België', '192.168.0.48', 'KPN', 'Safari', '2025-04-21 13:46:00', 'https://startpagina.nl'),
(49, 'België', '192.168.0.49', 'Ziggo', 'Firefox', '2025-04-17 12:40:00', 'https://bing.com'),
(50, 'Duitsland', '192.168.0.50', 'Telenet', 'Edge', '2025-04-17 03:38:00', 'https://google.com'),
(51, 'Nederland', '192.168.0.51', 'KPN', 'Safari', '2025-05-03 01:27:00', 'https://duckduckgo.com'),
(52, 'Nederland', '192.168.0.52', 'Ziggo', 'Safari', '2025-04-08 07:29:00', 'https://startpagina.nl'),
(53, 'Nederland', '192.168.0.53', 'Vodafone', 'Edge', '2025-05-20 03:34:00', 'https://duckduckgo.com'),
(54, 'Nederland', '192.168.0.54', 'KPN', 'Edge', '2025-04-18 15:42:00', 'https://yahoo.com'),
(55, 'Nederland', '192.168.0.55', 'Telenet', 'Safari', '2025-05-18 13:00:00', 'https://duckduckgo.com'),
(56, 'Nederland', '192.168.0.56', 'Telenet', 'Chrome', '2025-04-25 20:28:00', 'https://yahoo.com'),
(57, 'Nederland', '192.168.0.57', 'Ziggo', 'Firefox', '2025-04-01 01:21:00', 'https://bing.com'),
(58, 'België', '192.168.0.58', 'Telenet', 'Edge', '2025-05-22 20:49:00', 'https://nos.nl'),
(59, 'Nederland', '192.168.0.59', 'KPN', 'Chrome', '2025-04-21 09:03:00', 'https://google.com'),
(60, 'Nederland', '192.168.0.60', 'Vodafone', 'Chrome', '2025-05-13 03:11:00', 'https://nos.nl'),
(61, 'Nederland', '192.168.0.61', 'Vodafone', 'Chrome', '2025-05-27 03:36:00', 'https://bing.com'),
(62, 'Duitsland', '192.168.0.62', 'KPN', 'Chrome', '2025-05-23 16:22:00', 'https://yahoo.com'),
(63, 'Duitsland', '192.168.0.63', 'Vodafone', 'Safari', '2025-06-05 01:31:00', 'https://duckduckgo.com'),
(64, 'Nederland', '192.168.0.64', 'Telenet', 'Safari', '2025-06-05 22:25:00', 'https://duckduckgo.com'),
(65, 'België', '192.168.0.65', 'Vodafone', 'Chrome', '2025-04-24 18:08:00', 'https://nos.nl'),
(66, 'Duitsland', '192.168.0.66', 'Ziggo', 'Safari', '2025-05-29 11:09:00', 'https://bing.com'),
(67, 'Duitsland', '192.168.0.67', 'KPN', 'Safari', '2025-06-02 01:28:00', 'https://startpagina.nl'),
(68, 'Duitsland', '192.168.0.68', 'Vodafone', 'Safari', '2025-04-18 18:53:00', 'https://startpagina.nl'),
(69, 'Nederland', '192.168.0.69', 'Telenet', 'Chrome', '2025-05-04 17:24:00', 'https://duckduckgo.com'),
(70, 'Nederland', '192.168.0.70', 'KPN', 'Edge', '2025-04-21 04:09:00', 'https://google.com'),
(71, 'Nederland', '192.168.0.71', 'Ziggo', 'Firefox', '2025-04-14 10:53:00', 'https://yahoo.com'),
(72, 'Nederland', '192.168.0.72', 'Ziggo', 'Edge', '2025-04-24 16:11:00', 'https://bing.com'),
(73, 'Duitsland', '192.168.0.73', 'Vodafone', 'Firefox', '2025-05-11 03:29:00', 'https://yahoo.com'),
(74, 'Nederland', '192.168.0.74', 'Vodafone', 'Safari', '2025-05-20 00:49:00', 'https://google.com'),
(75, 'Duitsland', '192.168.0.75', 'Telenet', 'Firefox', '2025-05-03 05:28:00', 'https://google.com'),
(76, 'België', '192.168.0.76', 'Telenet', 'Firefox', '2025-04-07 00:39:00', 'https://startpagina.nl'),
(77, 'België', '192.168.0.77', 'KPN', 'Safari', '2025-05-07 22:26:00', 'https://bing.com'),
(78, 'België', '192.168.0.78', 'Vodafone', 'Edge', '2025-04-29 00:54:00', 'https://google.com'),
(79, 'Duitsland', '192.168.0.79', 'Telenet', 'Edge', '2025-04-02 02:24:00', 'https://yahoo.com'),
(80, 'Nederland', '192.168.0.80', 'Ziggo', 'Firefox', '2025-05-31 13:46:00', 'https://duckduckgo.com'),
(81, 'België', '192.168.0.81', 'KPN', 'Safari', '2025-05-23 18:19:00', 'https://startpagina.nl'),
(82, 'Nederland', '192.168.0.82', 'Vodafone', 'Chrome', '2025-04-30 22:39:00', 'https://startpagina.nl'),
(83, 'Nederland', '192.168.0.83', 'KPN', 'Edge', '2025-04-18 02:15:00', 'https://bing.com'),
(84, 'België', '192.168.0.84', 'Telenet', 'Chrome', '2025-05-10 16:48:00', 'https://yahoo.com'),
(85, 'Duitsland', '192.168.0.85', 'Telenet', 'Chrome', '2025-04-21 13:55:00', 'https://nos.nl'),
(86, 'België', '192.168.0.86', 'KPN', 'Chrome', '2025-04-20 11:04:00', 'https://yahoo.com'),
(87, 'Nederland', '192.168.0.87', 'Ziggo', 'Edge', '2025-04-28 09:13:00', 'https://google.com'),
(88, 'België', '192.168.0.88', 'Vodafone', 'Firefox', '2025-05-11 10:34:00', 'https://google.com'),
(89, 'België', '192.168.0.89', 'Vodafone', 'Edge', '2025-04-28 15:34:00', 'https://bing.com'),
(90, 'België', '192.168.0.90', 'Vodafone', 'Edge', '2025-05-04 12:46:00', 'https://startpagina.nl'),
(91, 'België', '192.168.0.91', 'Ziggo', 'Edge', '2025-05-12 18:11:00', 'https://google.com'),
(92, 'Duitsland', '192.168.0.92', 'Ziggo', 'Chrome', '2025-06-04 14:55:00', 'https://startpagina.nl'),
(93, 'België', '192.168.0.93', 'KPN', 'Edge', '2025-04-05 05:50:00', 'https://nos.nl'),
(94, 'Duitsland', '192.168.0.94', 'Vodafone', 'Chrome', '2025-05-25 03:30:00', 'https://startpagina.nl'),
(95, 'Duitsland', '192.168.0.95', 'Telenet', 'Safari', '2025-05-16 00:40:00', 'https://google.com'),
(96, 'Duitsland', '192.168.0.96', 'Telenet', 'Chrome', '2025-04-16 23:18:00', 'https://google.com'),
(97, 'België', '192.168.0.97', 'Ziggo', 'Chrome', '2025-04-18 06:46:00', 'https://startpagina.nl'),
(98, 'België', '192.168.0.98', 'Vodafone', 'Chrome', '2025-05-09 20:50:00', 'https://yahoo.com'),
(99, 'Nederland', '192.168.0.99', 'KPN', 'Safari', '2025-05-07 11:45:00', 'https://bing.com'),
(100, 'België', '192.168.0.100', 'KPN', 'Safari', '2025-05-16 11:32:00', 'https://nos.nl');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `bezoekers`
--
ALTER TABLE `bezoekers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `bezoekers`
--
ALTER TABLE `bezoekers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
