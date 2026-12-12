-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 12 déc. 2026 à 15:58
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `agence_immobiliere`
--

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `identifiant` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `motdepasse` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `role` enum('user','admin') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `identifiant` (`identifiant`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `clients`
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
(22, 'julie.mercier', '$2y$10$P6jM7bAvsvDbUnWVURq0oOtTd.g8YAJLwlyqUCOOPPDmjnZrR4FPO', 'user'),
(23, 'elodie.tougne', '$2y$10$cUQu.PEExMZqd6jig7dStueKzZyJ7uYlhnnZoFRRZs.GU8mUfxHba', 'user');

-- --------------------------------------------------------

--
-- Structure de la table `favoris`
--

DROP TABLE IF EXISTS `favoris`;
CREATE TABLE IF NOT EXISTS `favoris` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_client` int NOT NULL,
  `id_logement` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_client` (`id_client`,`id_logement`),
  KEY `id_logement` (`id_logement`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `favoris`
--

INSERT INTO `favoris` (`id`, `id_client`, `id_logement`) VALUES
(1, 2, 1),
(2, 2, 2),
(3, 3, 9),
(4, 4, 1),
(5, 4, 4),
(6, 4, 7),
(7, 23, 1),
(8, 23, 7);

-- --------------------------------------------------------

--
-- Structure de la table `images`
--

DROP TABLE IF EXISTS `images`;
CREATE TABLE IF NOT EXISTS `images` (
  `id` int NOT NULL AUTO_INCREMENT,
  `logement_id` int NOT NULL,
  `nom_fichier` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `position` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `logement_id` (`logement_id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `images`
--

INSERT INTO `images` (`id`, `logement_id`, `nom_fichier`, `position`) VALUES
(10, 1, 'salon.png', 0),
(11, 1, 'cuisine.png', 1),
(12, 1, 'vue.png', 2),
(13, 1, 'salledebain.png', 3),
(14, 2, 'exterieur.webp', 0),
(15, 2, 'salon.webp', 1),
(16, 2, 'cuisine.webp', 2),
(17, 2, 'veranda.webp', 3),
(18, 3, 'salon.webp', 0),
(19, 3, 'cuisine.webp', 1),
(20, 3, 'chambre.webp', 2),
(21, 3, 'salledebain.webp', 3),
(22, 4, 'salon.webp', 0),
(23, 4, 'terrasse.webp', 1),
(24, 4, 'chambre.webp', 2),
(25, 4, 'salledebain.webp', 3),
(26, 5, 'salon.webp', 0),
(27, 5, 'cuisine.webp', 1),
(28, 5, 'salledebain.webp', 3),
(29, 6, 'salon.webp', 0),
(30, 6, 'chambre.webp', 1),
(31, 6, 'salledebain.webp', 3),
(32, 7, 'exterieur.webp', 0),
(33, 7, 'salon.webp', 1),
(34, 7, 'chambre.webp', 2),
(35, 7, 'salledebain.webp', 3),
(36, 8, 'salon.webp', 0),
(37, 8, 'cuisine.webp', 1),
(38, 8, 'salledebain.webp', 3),
(39, 9, 'salon.webp', 0),
(40, 9, 'cuisine.webp', 1),
(41, 9, 'salledebain.webp', 3),
(42, 10, 'salon.webp', 0),
(43, 10, 'cuisine.webp', 1),
(44, 10, 'salledebain.webp', 3),
(45, 11, 'salon.webp', 0),
(46, 11, 'terrasse.webp', 1),
(47, 11, 'salledebain.webp', 3),
(48, 12, 'salon.webp', 0),
(49, 12, 'terrasse.webp', 1),
(50, 12, 'cuisine.webp', 2),
(51, 12, 'salledebain.webp', 3),
(52, 13, 'exterieur.webp', 0),
(53, 13, 'salon.webp', 1),
(54, 13, 'chambre.webp', 2),
(55, 13, 'salledebain.webp', 3),
(56, 14, 'salon.webp', 0),
(57, 14, 'cuisine.webp', 1),
(58, 14, 'chambre.webp', 2),
(59, 14, 'salledebain.webp', 3),
(60, 15, 'exterieur.webp', 0),
(61, 15, 'salon.webp', 1),
(62, 15, 'cuisine.webp', 2),
(63, 15, 'salledebain.webp', 3),
(64, 16, 'salon.webp', 0),
(65, 16, 'cuisine.webp', 1),
(66, 16, 'terrasse.webp', 2),
(67, 16, 'salledebain.webp', 3),
(68, 17, 'salon.webp', 0),
(69, 17, 'terrasse.webp', 1),
(70, 17, 'chambre.webp', 2),
(71, 17, 'salledebain.webp', 3),
(72, 18, 'salon.webp', 0),
(73, 18, 'cuisine.webp', 1),
(74, 18, 'chambre.webp', 2),
(75, 18, 'salledebain.webp', 3),
(76, 19, 'salon.webp', 0),
(77, 19, 'cuisine.webp', 1),
(78, 19, 'salledebain.webp', 3),
(79, 20, 'salon.webp', 0),
(80, 20, 'chambre.webp', 1),
(81, 20, 'salledebain.webp', 3),
(82, 21, 'salon.webp', 0),
(83, 21, 'terrasse.webp', 1),
(84, 21, 'cuisine.webp', 2),
(85, 21, 'salledebain.webp', 3),
(86, 22, 'salon.webp', 0),
(87, 22, 'cuisine.webp', 1),
(88, 22, 'chambre.webp', 2),
(89, 22, 'salledebain.webp', 3),
(90, 23, 'exterieur.webp', 0),
(91, 23, 'salon.webp', 1),
(92, 23, 'cuisine.webp', 2),
(93, 24, 'salon.webp', 0),
(94, 24, 'cuisine.webp', 1),
(95, 24, 'chambre.webp', 2),
(96, 24, 'salledebain.webp', 3),
(97, 25, 'salon.webp', 0),
(98, 25, 'cuisine.webp', 1),
(99, 25, 'salledebain.webp', 3);

-- --------------------------------------------------------

--
-- Structure de la table `logements`
--

DROP TABLE IF EXISTS `logements`;
CREATE TABLE IF NOT EXISTS `logements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `adresse` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `surface` int NOT NULL,
  `prix` int NOT NULL,
  `description` TEXT CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Déchargement des données de la table `logements`
--

INSERT INTO `logements` (`id`, `adresse`, `type`, `surface`, `prix`,`description`) VALUES
(1, '12 avenue Albert Thomas, 87000 Limoges', 'appartement', 67, 102000, 'Lorem ipsum'),
(2, '3 avenue de Landouge, 87100 Limoges', 'maison', 137, 245000, 'Lorem ipsum'),
(3, '25 rue Jean Jaurès, 87000 Limoges', 'appartement', 54, 85000, 'Lorem ipsum'),
(4, '8 boulevard Gambetta, 87000 Limoges', 'studio', 22, 38000, 'Lorem ipsum'),
(5, '41 avenue du Général Leclerc, 87100 Limoges', 'appartement', 78, 112000, 'Lorem ipsum'),
(6, '17 rue de la Boucherie, 87000 Limoges', 'duplex', 95, 155000, 'Lorem ipsum'),
(7, '56 avenue Émile Labussière, 87100 Limoges', 'maison', 112, 195000, 'Lorem ipsum'),
(8, '4 place de la République, 87000 Limoges', 'appartement', 88, 145000, 'Lorem ipsum'),
(9, '29 rue François Chénieux, 87000 Limoges', 'studio', 19, 33000, 'Lorem ipsum'),
(10, '102 avenue Baudin, 87000 Limoges', 'appartement', 63, 94000, 'Lorem ipsum'),
(11, '13 rue Montmailler, 87000 Limoges', 'studio', 27, 45000, 'Lorem ipsum'),
(12, '7 boulevard Victor Hugo, 87000 Limoges', 'loft', 120, 195000, 'Lorem ipsum'),
(13, '38 rue des Combes, 87100 Limoges', 'maison', 96, 170000, 'Lorem ipsum'),
(14, '9 avenue de la Libération, 87000 Limoges', 'appartement', 45, 68000, 'Lorem ipsum'),
(15, '21 rue Aristide Briand, 87100 Limoges', 'maison', 158, 275000, 'Lorem ipsum'),
(16, '64 rue de Nexon, 87000 Limoges', 'maison', 124, 215000, 'Lorem ipsum'),
(17, '5 avenue Georges Dumas, 87000 Limoges', 'appartement', 72, 110000, 'Lorem ipsum'),
(18, '33 rue Armand Dutreix, 87000 Limoges', 'duplex', 104, 170000, 'Lorem ipsum'),
(19, '15 rue Théodore Bac, 87000 Limoges', 'studio', 31, 52000, 'Lorem ipsum'),
(20, '48 avenue Garibaldi, 87000 Limoges', 'appartement', 59, 90000, 'Lorem ipsum'),
(21, '2 rue d Isly, 87000 Limoges', 'appartement', 81, 125000, 'Lorem ipsum'),
(22, '11 rue Ferrerie, 87000 Limoges', 'loft', 135, 220000, 'Lorem ipsum'),
(23, '76 avenue Adrien Tarrade, 87100 Limoges', 'maison', 182, 320000, 'Lorem ipsum'),
(24, '19 rue de Feytiat, 87000 Limoges', 'maison', 105, 185000, 'Lorem ipsum'),
(25, '6 rue du Clocher, 87000 Limoges', 'studio', 24, 41000, 'Lorem ipsum'),
(26, '1 Rue Rochegude, 81000 Albi', 'appartement', 31, 72000, 'Lorem ipsum');

-- --------------------------------------------------------

--
-- Structure de la table `question_formulaire`
--

DROP TABLE IF EXISTS `question_formulaire`;
CREATE TABLE IF NOT EXISTS `question_formulaire` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_client` int NOT NULL,
  `id_logement` int NOT NULL,
  `sujet_questionnaire` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `message_questionnaire` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `date_question` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('non_lu','lu','repondu') COLLATE utf8mb4_unicode_ci DEFAULT 'non_lu',
  PRIMARY KEY (`id`),
  KEY `question_formulaire_ibfk_1` (`id_client`),
  KEY `question_formulaire_ibfk_2` (`id_logement`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `question_formulaire`
--

INSERT INTO `question_formulaire` (`id`, `id_client`, `id_logement`, `sujet_questionnaire`, `message_questionnaire`, `date_question`, `statut`) VALUES
(1, 2, 1, 'Etat de la plomberie', 'Bonjour, je voulais savoir si la plomberie a été refaite. Cordialement, DUPONT Marie', '2026-12-12 11:32:45', 'non_lu'),
(2, 3, 2, 'Etat des lieux', 'Bonjour, notre ami qui est entrée en conctact avec vous pour la vente de la maison nous a prévenus que beaucoup de dalle ont été cassées lors du déménagement. Nous voulons savoir si ces dalles ont été changées. Cordialement, MARTIN Julien', '2026-12-12 11:32:45', 'non_lu'),
(3, 4, 3, 'Etat de la chaudière', 'Bonjour, je voulais savoir si le problème de fuite de la chaudière avait été réglé. Cordialement, BERNART Sophie', '2026-12-12 11:32:45', 'non_lu');

--
-- Contraintes pour les tables déchargées
--
CREATE TABLE reponse_formulaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_question INT NOT NULL,
    message_reponse TEXT NOT NULL,
    date_reponse DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_question_reponse
    FOREIGN KEY (id_question)
    REFERENCES question_formulaire(id)
    ON DELETE CASCADE
);
--
-- Contraintes pour la table `favoris`
--
ALTER TABLE `favoris`
  ADD CONSTRAINT `favoris_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `favoris_ibfk_2` FOREIGN KEY (`id_logement`) REFERENCES `logements` (`id`);

--
-- Contraintes pour la table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `fk_logement` FOREIGN KEY (`logement_id`) REFERENCES `logements` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `question_formulaire`
--
ALTER TABLE `question_formulaire`
  ADD CONSTRAINT `question_formulaire_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `question_formulaire_ibfk_2` FOREIGN KEY (`id_logement`) REFERENCES `logements` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
