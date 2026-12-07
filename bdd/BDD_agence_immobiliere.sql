-- phpMyAdmin SQL Dump
-- version 4.6.6deb5
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 20, 2017 at 12:18 AM
-- Server version: 5.7.20-0ubuntu0.17.10.1
-- PHP Version: 7.1.8-1ubuntu1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `agence_immobiliere`
--

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `identifiant` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `motdepasse` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `identifiant`, `motdepasse`, `role`) VALUES
(1, 'Administrateur', '$2y$10$7oLohPhTGMBbS5gVEQF/GuGn2lKNp22daX9u/WksuDJtiSYn0UYzi', 'admin'),
(2, 'marie.dupont', '$2y$10$ffbkfUGpKvdvQmn2Y.MXHuYvOxxnLqLBl5pm2meesqAlObZOstrbG', 'user'),
(3, 'julien.martin', '$2y$10$yUJ9VHHotsfQqcc8STRrm.Inc25souytsb2rrnt05g/ic9agirkD6', 'user'),
(4, 'sophie.bernard', '$2y$10$WQ6d6kPaja/eXSaymoT6D.bp0f/h8WsnnCHpAh2ps9hDQTYwo0uN2', 'user'),
(5, 'thomas.petit', '$2y$10$wY3Oak.xc.euk2k0DDKfKun9YXa/i/DbFwcmWr1/ydpRskxHmMtrq', 'user'),
(6, 'camille.durand', '$2y$10$r3U9lVIgQ8Q8gAjNzhTkA.nco0x.Lfygu7m0rEwdXAwaG44HCDeqq', 'user'),
(7, 'lucas.leroy', '$2y$10$Kr1i5oUaa3yozDa6lGrFhe9aWSkKMagfuzscNA2jW13NFBg5I8l7a', 'user'),
(8, 'emma.moreau', '$2y$10$tqvi8aoZVNjlmoG1C0VB9um1pPLHCc95UedjegE.hEVZf31u7XGwK', 'user'),
(9, 'hugo.simon', '$2y$10$25V3/KCfN.iMU5sFbx7a1O2mY/JR0XRs7w4KJk/qQcH9DjbG57Fx6', 'user'),
(10, 'chloe.laurent', '$2y$10$uKjP7TSxZvpAb3kzYOd4IuJMo9jJQmHfLFZIW/mXAyljahgWRj/.C', 'user'),
(11, 'nathan.lefebvre', '$2y$10$oj9ov.IPqXInPA0AA.DwtufUxgsXmOMhqG594PqckIBMJt9yNaHZ2', 'user'),
(12, 'lea.michel', '$2y$10$XTUEBZL6PeH4Ci4WA0r.HOIwf9LP7hUI4XwebNy7x9Wr6b/t0Wfqi', 'user'),
(13, 'antoine.garcia', '$2y$10$Orys3rG/sclLaaS8aUtepuNEGQZU/yLP1nBdAbkkrC1cRq6N3BcQO', 'user'),
(14, 'manon.david', '$2y$10$gGhl5n3B0w/hl8Hqm8B3OegZ3hGq9OJ/U4ViJA27fJBT21V9EGKmq', 'user'),
(15, 'louis.bertrand', '$2y$10$XUDPGyan1aDdaXG6az/raOE1Wcw7Ih90MMS3ePrOZF5HT0AVWaCWu', 'user'),
(16, 'ines.roux', '$2y$10$Nyv82ySHwk0Sm55g0UncrOqM1DT/iLLC.sJJH93o3x3M9/Z5rPkwW', 'user'),
(17, 'paul.vincent', '$2y$10$GxOItBDgN4fsJ8D/AWfI3uUlwumTguPDUzF3X/YJ5nzzMNljnG9eO', 'user'),
(18, 'clara.fournier', '$2y$10$k/ymTlDNAmi7Gf0QZCp8JOD2NYM1b.6DEmskB6mR8L8YldlO5dgGq', 'user'),
(19, 'maxime.morel', '$2y$10$NFr/5YV4bl4aGJrMe77t1.FA/FCjB.2iMjGsQ2Kl3ygngJ4wpMtu6', 'user'),
(20, 'sarah.girard', '$2y$10$2Vxepx6YBBqq1iNztw0asO4FP60M05jnaSgQj71K7t7mU0PbpT1b2', 'user'),
(21, 'adrien.andre', '$2y$10$XOVqerT8ASHu0cyKbNqqtuYQ/tJsOM6ik.dSoAcJ01hnjFe0AeuJ2', 'user'),
(22, 'julie.mercier', '$2y$10$P6jM7bAvsvDbUnWVURq0oOtTd.g8YAJLwlyqUCOOPPDmjnZrR4FPO', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `logements`
--

CREATE TABLE `logements` (
  `id` int(11) NOT NULL,
  `adresse` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `surface` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `logements`
--

INSERT INTO `logements` (`id`, `adresse`, `type`, `surface`) VALUES
(1, '12 avenue Albert Thomas, 87000 Limoges', 'appartement', 67),
(2, '3 avenue de Landouge, 87100 Limoges', 'maison', 137),
(3, '25 rue Jean Jaurès, 87000 Limoges', 'appartement', 54),
(4, '8 boulevard Gambetta, 87000 Limoges', 'studio', 22),
(5, '41 avenue du Général Leclerc, 87100 Limoges', 'appartement', 78),
(6, '17 rue de la Boucherie, 87000 Limoges', 'duplex', 95),
(7, '56 avenue Émile Labussière, 87100 Limoges', 'maison', 112),
(8, '4 place de la République, 87000 Limoges', 'appartement', 88),
(9, '29 rue François Chénieux, 87000 Limoges', 'studio', 19),
(10, '102 avenue Baudin, 87000 Limoges', 'appartement', 63),
(11, '13 rue Montmailler, 87000 Limoges', 'studio', 27),
(12, '7 boulevard Victor Hugo, 87000 Limoges', 'loft', 120),
(13, '38 rue des Combes, 87100 Limoges', 'maison', 96),
(14, '9 avenue de la Libération, 87000 Limoges', 'appartement', 45),
(15, '21 rue Aristide Briand, 87100 Limoges', 'maison', 158),
(16, '64 rue de Nexon, 87000 Limoges', 'maison', 124),
(17, '5 avenue Georges Dumas, 87000 Limoges', 'appartement', 72),
(18, '33 rue Armand Dutreix, 87000 Limoges', 'duplex', 104),
(19, '15 rue Théodore Bac, 87000 Limoges', 'studio', 31),
(20, '48 avenue Garibaldi, 87000 Limoges', 'appartement', 59),
(21, '2 rue dIsly, 87000 Limoges', 'appartement', 81),
(22, '11 rue Ferrerie, 87000 Limoges', 'loft', 135),
(23, '76 avenue Adrien Tarrade, 87100 Limoges', 'maison', 182),
(24, '19 rue de Feytiat, 87000 Limoges', 'maison', 105),
(25, '6 rue du Clocher, 87000 Limoges', 'studio', 24);


--
-- Table structure for table `favoris`
--

CREATE TABLE `favoris` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_client` int(11) NOT NULL,
  `id_logement` int(11) NOT NULL,

  FOREIGN KEY (id_client) REFERENCES clients(id),
  FOREIGN KEY (id_logement) REFERENCES logements(id),

  UNIQUE (id_client, id_logement)
);
--
-- Indexes for dumped tables
--
--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifiant` (`identifiant`);

--
-- Indexes for table `logements`
--
ALTER TABLE `logements`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
--
-- AUTO_INCREMENT for table `logements`
--
ALTER TABLE `logements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
