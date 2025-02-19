-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 19 feb 2025 om 14:39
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
-- Database: `cijfers`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `cijfers`
--

CREATE TABLE `cijfers` (
  `id` int(9) NOT NULL,
  `leerling` varchar(255) NOT NULL,
  `cijfer` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `cijfers`
--

INSERT INTO `cijfers` (`id`, `leerling`, `cijfer`) VALUES
(1, 'Jarvis Bartow', 7.4),
(2, 'Lance Swinger', 6.2),
(3, 'Vernice Oxner', 3.5),
(4, 'Adelina Kress', 9.3),
(5, 'Chaya Tokar', 2.9),
(6, 'Barbera Parkison', 5.8),
(7, 'Randall Clapp', 8.7),
(8, 'Rudy Madison', 6.5),
(9, 'Neta Mix', 7.2),
(10, 'Lyle Halberg', 5.4),
(11, 'Yun Searles', 6.7),
(12, 'Kayleen Dinatale', 7.5),
(13, 'Maurine Rodes', 4.3),
(14, 'Van Breeden', 6.1),
(15, 'Elene Strate', 8.4),
(16, 'Rhiannon Pautz', 9.7),
(17, 'Wilhelmina Kays', 5.9),
(18, 'Palma Bays', 3.2),
(19, 'Reed Mcdaniels', 7.7),
(20, 'Omega Sais', 7.8);

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `cijfers`
--
ALTER TABLE `cijfers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `cijfers`
--
ALTER TABLE `cijfers`
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
