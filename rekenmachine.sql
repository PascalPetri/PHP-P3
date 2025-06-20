-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 20 jun 2025 om 10:29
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
-- Database: `rekenmachine`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `berekeningen`
--

CREATE TABLE `berekeningen` (
  `id` int(11) NOT NULL,
  `invoer` text NOT NULL,
  `resultaat` varchar(255) NOT NULL,
  `afgerond_op` int(11) DEFAULT NULL,
  `datum` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `berekeningen`
--

INSERT INTO `berekeningen` (`id`, `invoer`, `resultaat`, `afgerond_op`, `datum`) VALUES
(1, '7+7', '14', NULL, '2025-06-11 18:25:27'),
(2, '10+10', '20', NULL, '2025-06-11 18:26:18'),
(3, '20/2', '10', NULL, '2025-06-11 18:26:28'),
(4, '10', '10', NULL, '2025-06-11 18:26:47'),
(5, '10+10', '20', NULL, '2025-06-11 18:27:02'),
(6, '100*100', '10000', NULL, '2025-06-11 18:27:56'),
(7, '5+3', '8', NULL, '2025-06-11 18:32:34'),
(8, 'pow(2,3)', '8', NULL, '2025-06-11 18:32:51'),
(9, 'fmod(10,3)', '1', NULL, '2025-06-11 18:33:16'),
(10, '1', '1', NULL, '2025-06-11 18:34:51'),
(11, '100*100', '10000', NULL, '2025-06-11 18:35:04'),
(12, '10-10', '0', NULL, '2025-06-11 18:35:16'),
(13, '4/2', '2', NULL, '2025-06-11 18:35:29'),
(14, '5', '5', NULL, '2025-06-11 18:35:47'),
(15, '9', '9', NULL, '2025-06-11 18:36:04'),
(16, 'sqrt(9)', '3', NULL, '2025-06-11 18:36:15'),
(17, '4+sqrt(16)', '8', NULL, '2025-06-11 18:36:32'),
(18, '5+5-3', '7', NULL, '2025-06-11 18:36:49'),
(19, '9+9-1', '17', NULL, '2025-06-19 09:18:39'),
(20, '17', '17', NULL, '2025-06-19 09:18:43'),
(21, '7+8*3', '31', NULL, '2025-06-19 09:18:57'),
(22, '3', '3', NULL, '2025-06-19 09:19:45'),
(23, '3', '3', NULL, '2025-06-19 09:19:46'),
(24, '9', '9', NULL, '2025-06-19 09:19:55'),
(25, 'pow(9,9)', '387420489', NULL, '2025-06-19 09:20:18'),
(26, '30%-70', '30', NULL, '2025-06-19 09:20:38'),
(27, '3+3', '6', NULL, '2025-06-19 09:25:51'),
(28, '33', '33', NULL, '2025-06-19 09:25:57'),
(29, '33', '33', NULL, '2025-06-19 09:25:58'),
(30, '9+6', '15', NULL, '2025-06-19 09:26:23'),
(31, '6/1', '6', NULL, '2025-06-19 09:26:31'),
(32, '10%-700', '10', NULL, '2025-06-20 07:51:58'),
(33, '10', '10', NULL, '2025-06-20 07:51:59'),
(34, '32%-10', '2', NULL, '2025-06-20 07:53:38'),
(35, '82%-80', '2', NULL, '2025-06-20 07:54:10'),
(36, '70%-10', '0', NULL, '2025-06-20 07:54:58'),
(37, '23+17', '40', NULL, '2025-06-20 08:02:26'),
(38, '100-45', '55', NULL, '2025-06-20 08:02:43'),
(39, '12*7', '84', NULL, '2025-06-20 08:03:05'),
(40, '144/12', '12', NULL, '2025-06-20 08:03:47'),
(41, '4+5*2', '14', NULL, '2025-06-20 08:04:48'),
(42, '49', '49', NULL, '2025-06-20 08:07:46'),
(43, '49', '49', NULL, '2025-06-20 08:08:26'),
(44, '49', '49', NULL, '2025-06-20 08:08:36'),
(45, 'sqrt(49)', '7', NULL, '2025-06-20 08:08:44'),
(46, 'pow(3,4)', '81', NULL, '2025-06-20 08:09:15'),
(47, 'fmod(25,4)', '1', NULL, '2025-06-20 08:09:50'),
(48, '15+15', '30', NULL, '2025-06-20 08:11:23'),
(49, '10-3', '7', NULL, '2025-06-20 08:11:33'),
(50, '50/10', '5', NULL, '2025-06-20 08:11:43'),
(51, '5*5', '25', NULL, '2025-06-20 08:11:56'),
(52, 'sqrt(49)', '7', NULL, '2025-06-20 08:12:11'),
(53, 'fmod(25,4)', '1', NULL, '2025-06-20 08:12:26'),
(54, 'pow(3,4)', '81', NULL, '2025-06-20 08:12:43'),
(55, '10+10', '20', NULL, '2025-06-20 08:16:35'),
(56, '5-2', '3', NULL, '2025-06-20 08:16:46'),
(57, '50/8', '6.25', NULL, '2025-06-20 08:16:59'),
(58, '5*5', '25', NULL, '2025-06-20 08:17:19'),
(59, 'sqrt(49)', '7', NULL, '2025-06-20 08:17:34'),
(60, '10+10', '20', NULL, '2025-06-20 08:19:07'),
(61, '50-10', '40', NULL, '2025-06-20 08:19:15'),
(62, '5/2', '2.5', NULL, '2025-06-20 08:19:26'),
(63, '5*5', '25', NULL, '2025-06-20 08:19:36'),
(64, 'pow(3,4)', '81', NULL, '2025-06-20 08:19:48'),
(65, 'fmod(25,4)', '1', NULL, '2025-06-20 08:19:57'),
(66, 'sqrt(49)', '7', NULL, '2025-06-20 08:20:05');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `berekeningen`
--
ALTER TABLE `berekeningen`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `berekeningen`
--
ALTER TABLE `berekeningen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
