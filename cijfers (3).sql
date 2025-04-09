-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 10 apr 2025 om 00:47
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
  `cijfer` float NOT NULL,
  `vakken` varchar(50) NOT NULL,
  `docenten` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `cijfers`
--

INSERT INTO `cijfers` (`id`, `leerling`, `cijfer`, `vakken`, `docenten`) VALUES
(1, 'Jarvis Bartow', 7.4, 'Wiskunde', 'Dr. Pieter van Dijk'),
(2, 'Lance Swinger', 6.2, 'Natuurkunde', 'Mevrouw Anja de Vries'),
(3, 'Vernice Oxner', 3.5, 'Scheikunde', 'Meneer Bram Janssen'),
(4, 'Adelina Kress', 9.3, 'Geschiedenis', 'Mevrouw Sophie de Boer'),
(5, 'Chaya Tokar', 2.9, 'Aardrijkskunde', 'Meneer Tom Peters'),
(6, 'Barbera Parkison', 5.8, 'Engels', 'Mevrouw Laura Meijer'),
(7, 'Randall Clapp', 8.7, 'Nederlands', 'Dr. Mark van Leeuwen'),
(8, 'Rudy Madison', 6.5, 'Informatica', 'Meneer Vincent Veldkamp'),
(9, 'Neta Mix', 7.2, 'Biologie', 'Mevrouw Yvonne Smits'),
(10, 'Lyle Halberg', 5.4, 'Economie', 'Dr. Hans de Wit'),
(11, 'Yun Searles', 6.7, 'Filosofie', 'Mevrouw Emma Koster'),
(12, 'Kayleen Dinatale', 7.5, 'Muziek', 'Meneer David Kools'),
(13, 'Maurine Rodes', 4.3, 'Lichamelijke Opvoeding', 'Mevrouw Irene Jansen'),
(14, 'Van Breeden', 6.1, 'Maatschappijleer', 'Dr. Max Jacobs'),
(15, 'Elene Strate', 8.4, 'Kunst', 'Mevrouw Julia Linders'),
(16, 'Rhiannon Pautz', 9.7, 'Wiskunde', 'Dr. Pieter van Dijk'),
(17, 'Wilhelmina Kays', 5.9, 'Natuurkunde', 'Mevrouw Anja de Vries'),
(18, 'Palma Bays', 3.2, 'Scheikunde', 'Meneer Bram Janssen'),
(19, 'Reed Mcdaniels', 7.7, 'Geschiedenis', 'Mevrouw Sophie de Boer'),
(20, 'Omega Sais', 7.8, 'Aardrijkskunde', 'Meneer Tom Peters');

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
  MODIFY `id` int(9) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
