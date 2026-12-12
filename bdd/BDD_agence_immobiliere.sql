-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 08 déc. 2026 à 15:17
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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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
(22, 'julie.mercier', '$2y$10$P6jM7bAvsvDbUnWVURq0oOtTd.g8YAJLwlyqUCOOPPDmjnZrR4FPO', 'user');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `favoris`
--

INSERT INTO `favoris` (`id`, `id_client`, `id_logement`) VALUES
(1, 2, 1),
(2, 2, 2),
(3, 3, 9);

-- --------------------------------------------------------

--
-- Structure de la table `question_formulaire`
--

DROP TABLE IF EXISTS `question_formulaire`;
CREATE TABLE IF NOT EXISTS `question_formulaire`(
  `id` int NOT NULL AUTO_INCREMENT,
  `id_client` int NOT NULL,
  `id_logement` int NOT NULL,
  `sujet_questionnaire` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `message_questionnaire` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `logements`
--

INSERT INTO `question_formulaire` (`id`, `id_client`, `id_logement`, `sujet_questionnaire`, `message_questionnaire`) VALUES
(1,2,1,'Etat de la plomberie','Bonjour, je voulais savoir si la plomberie a été refaite. Cordialement, DUPONT Marie'),
(2,3,2,'Etat des lieux','Bonjour, notre ami qui est entrée en conctact avec vous pour la vente de la maison nous a prévenus que beaucoup de dalle ont été cassées lors du déménagement. Nous voulons savoir si ces dalles ont été changées. Cordialement, MARTIN Julien'),
(3,4,3,'Etat de la chaudière','Bonjour, je voulais savoir si le problème de fuite de la chaudière avait été réglé. Cordialement, BERNART Sophie');

-- --------------------------------------------------------

--
-- Structure de la table `logements`
--

CREATE TABLE IF NOT EXISTS `images` (
  `id` int NOT NULL AUTO_INCREMENT,
  `logement_id` int NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `position` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `logement_id` (`logement_id`),
  CONSTRAINT `fk_logement` FOREIGN KEY (`logement_id`) REFERENCES `logements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

INSERT INTO images (logement_id, nom_fichier, position) VALUES
(1, 'salon.png', 0),
(1, 'cuisine.png', 1),
(1, 'vue.png', 2),
(1, 'salledebain.png', 3),
(2, 'exterieur.webp', 0),
(2, 'salon.webp', 1),
(2, 'cuisine.webp', 2),
(2, 'veranda.webp', 3),
(3, 'salon.webp', 0),
(3, 'cuisine.webp', 1),
(3, 'chambre.webp', 2),
(3, 'salledebain.webp', 3),
(4, 'salon.webp', 0),
(4, 'terrasse.webp', 1),
(4, 'chambre.webp', 2),
(4, 'salledebain.webp', 3),
(5, 'salon.webp', 0),
(5, 'cuisine.webp', 1),
(5, 'salledebain.webp', 3),
(6, 'salon.webp', 0),
(6, 'chambre.webp', 1),
(6, 'salledebain.webp', 3),
(7, 'exterieur.webp', 0),
(7, 'salon.webp', 1),
(7, 'chambre.webp', 2),
(7, 'salledebain.webp', 3),
(8, 'salon.webp', 0),
(8, 'cuisine.webp', 1),
(8, 'salledebain.webp', 3),
(9, 'salon.webp', 0),
(9, 'cuisine.webp', 1),
(9, 'salledebain.webp', 3);
--
-- Déchargement des données de la table `logements`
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
(21, '2 rue d Isly, 87000 Limoges', 'appartement', 81),
(22, '11 rue Ferrerie, 87000 Limoges', 'loft', 135),
(23, '76 avenue Adrien Tarrade, 87100 Limoges', 'maison', 182),
(24, '19 rue de Feytiat, 87000 Limoges', 'maison', 105),
(25, '6 rue du Clocher, 87000 Limoges', 'studio', 24),
(26, '1 Rue Rochegude, 81000 Albi', 'appartement', 31);

--
-- Contraintes pour les tables déchargées
--
CREATE TABLE images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bien_id INT NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    position INT DEFAULT 0,
    FOREIGN KEY (bien_id) REFERENCES biens(id) ON DELETE CASCADE
);
--
-- Contraintes pour la table `favoris`
--
ALTER TABLE `favoris`
  ADD CONSTRAINT `favoris_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `favoris_ibfk_2` FOREIGN KEY (`id_logement`) REFERENCES `logements` (`id`);
COMMIT;

--
-- Contraintes pour la table `question_formulaire`
--
ALTER TABLE `question_formulaire`
  ADD CONSTRAINT `question_formulaire_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `question_formulaire_ibfk_2` FOREIGN KEY (`id_logement`) REFERENCES `logements` (`id`);
COMMIT;

ALTER TABLE question_formulaire
ADD date_question DATETIME DEFAULT CURRENT_TIMESTAMP,
ADD statut ENUM('non_lu', 'lu', 'repondu') DEFAULT 'non_lu';

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
