-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 04 juin 2025 à 13:21
-- Version du serveur : 8.3.0
-- Version de PHP : 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `films_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `acteurs`
--

DROP TABLE IF EXISTS `acteurs`;
CREATE TABLE IF NOT EXISTS `acteurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `date_deces` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `acteurs`
--

INSERT INTO `acteurs` (`id`, `nom`, `date_naissance`, `date_deces`) VALUES
(1, 'Leonardo DiCaprio', '1974-11-11', NULL),
(2, 'Brad Pitt', '1963-12-18', NULL),
(3, 'Heath Ledger', '1979-04-04', '2008-01-22');

--
-- Déclencheurs `acteurs`
--
DROP TRIGGER IF EXISTS `trg_delete_version_acteurs`;
DELIMITER $$
CREATE TRIGGER `trg_delete_version_acteurs` AFTER DELETE ON `acteurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'acteurs';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_insert_version_acteurs`;
DELIMITER $$
CREATE TRIGGER `trg_insert_version_acteurs` AFTER INSERT ON `acteurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'acteurs';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_update_version_acteurs`;
DELIMITER $$
CREATE TRIGGER `trg_update_version_acteurs` AFTER UPDATE ON `acteurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'acteurs';
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `pwd` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `email`, `pwd`) VALUES
(9, 'azertyu', 'sxdcfvgbn');

--
-- Déclencheurs `admin`
--
DROP TRIGGER IF EXISTS `trg_delete_version_admin`;
DELIMITER $$
CREATE TRIGGER `trg_delete_version_admin` AFTER DELETE ON `admin` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'admin';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_insert_version_admin`;
DELIMITER $$
CREATE TRIGGER `trg_insert_version_admin` AFTER INSERT ON `admin` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'admin';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_update_version_admin`;
DELIMITER $$
CREATE TRIGGER `trg_update_version_admin` AFTER UPDATE ON `admin` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'admin';
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `films`
--

DROP TABLE IF EXISTS `films`;
CREATE TABLE IF NOT EXISTS `films` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `synopsis` text,
  `annee` year DEFAULT NULL,
  `duree` int DEFAULT NULL,
  `genre_id` int NOT NULL,
  `realisateur_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `genre_id` (`genre_id`),
  KEY `realisateur_id` (`realisateur_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `films`
--

INSERT INTO `films` (`id`, `titre`, `synopsis`, `annee`, `duree`, `genre_id`, `realisateur_id`) VALUES
(1, 'Inception', 'Un voleur d’idées s’attaque à l’inconscient.', '2010', 148, 1, 1),
(2, 'Pulp Fiction', 'Des histoires entremêlées de criminels.', '1994', 154, 2, 2),
(3, 'The Dark Knight', 'Batman affronte le Joker.', '2008', 152, 1, 1),
(5, '1Inception', 'Un voleur infiltre les rêves.', '2010', 148, 2, 1);

--
-- Déclencheurs `films`
--
DROP TRIGGER IF EXISTS `trg_delete_version_films`;
DELIMITER $$
CREATE TRIGGER `trg_delete_version_films` AFTER DELETE ON `films` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'films';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_insert_version_films`;
DELIMITER $$
CREATE TRIGGER `trg_insert_version_films` AFTER INSERT ON `films` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'films';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_update_version_films`;
DELIMITER $$
CREATE TRIGGER `trg_update_version_films` AFTER UPDATE ON `films` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'films';
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `film_acteurs`
--

DROP TABLE IF EXISTS `film_acteurs`;
CREATE TABLE IF NOT EXISTS `film_acteurs` (
  `film_id` int NOT NULL,
  `acteur_id` int NOT NULL,
  PRIMARY KEY (`film_id`,`acteur_id`),
  KEY `acteur_id` (`acteur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `film_acteurs`
--

INSERT INTO `film_acteurs` (`film_id`, `acteur_id`) VALUES
(1, 1),
(3, 1),
(2, 3);

--
-- Déclencheurs `film_acteurs`
--
DROP TRIGGER IF EXISTS `trg_delete_version_film_acteurs`;
DELIMITER $$
CREATE TRIGGER `trg_delete_version_film_acteurs` AFTER DELETE ON `film_acteurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'film_acteurs';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_insert_version_film_acteurs`;
DELIMITER $$
CREATE TRIGGER `trg_insert_version_film_acteurs` AFTER INSERT ON `film_acteurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'film_acteurs';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_update_version_film_acteurs`;
DELIMITER $$
CREATE TRIGGER `trg_update_version_film_acteurs` AFTER UPDATE ON `film_acteurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'film_acteurs';
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `genres`
--

DROP TABLE IF EXISTS `genres`;
CREATE TABLE IF NOT EXISTS `genres` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `genres`
--

INSERT INTO `genres` (`id`, `nom`) VALUES
(1, 'Action'),
(2, 'Comédie'),
(3, 'Drame');

--
-- Déclencheurs `genres`
--
DROP TRIGGER IF EXISTS `trg_delete_version_genres`;
DELIMITER $$
CREATE TRIGGER `trg_delete_version_genres` AFTER DELETE ON `genres` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'genres';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_insert_version_genres`;
DELIMITER $$
CREATE TRIGGER `trg_insert_version_genres` AFTER INSERT ON `genres` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'genres';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_update_version_genres`;
DELIMITER $$
CREATE TRIGGER `trg_update_version_genres` AFTER UPDATE ON `genres` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'genres';
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `realisateurs`
--

DROP TABLE IF EXISTS `realisateurs`;
CREATE TABLE IF NOT EXISTS `realisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `realisateurs`
--

INSERT INTO `realisateurs` (`id`, `nom`, `date_naissance`) VALUES
(1, 'Christopher Nolan', '1970-07-30'),
(2, 'Quentin Tarantino', '1963-03-27');

--
-- Déclencheurs `realisateurs`
--
DROP TRIGGER IF EXISTS `trg_delete_version_realisateurs`;
DELIMITER $$
CREATE TRIGGER `trg_delete_version_realisateurs` AFTER DELETE ON `realisateurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'realisateurs';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_insert_version_realisateurs`;
DELIMITER $$
CREATE TRIGGER `trg_insert_version_realisateurs` AFTER INSERT ON `realisateurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'realisateurs';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_update_version_realisateurs`;
DELIMITER $$
CREATE TRIGGER `trg_update_version_realisateurs` AFTER UPDATE ON `realisateurs` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'realisateurs';
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `support`
--

DROP TABLE IF EXISTS `support`;
CREATE TABLE IF NOT EXISTS `support` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL,
  `numero_serie` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_serie` (`numero_serie`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `support`
--

INSERT INTO `support` (`id`, `type`, `numero_serie`) VALUES
(1, 'Blu-ray', 'BR-0001'),
(2, 'DVD', 'DVD-2342'),
(3, 'Digital', 'DIG-9087');

--
-- Déclencheurs `support`
--
DROP TRIGGER IF EXISTS `trg_delete_version_support`;
DELIMITER $$
CREATE TRIGGER `trg_delete_version_support` AFTER DELETE ON `support` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'support';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_insert_version_support`;
DELIMITER $$
CREATE TRIGGER `trg_insert_version_support` AFTER INSERT ON `support` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'support';
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_update_version_support`;
DELIMITER $$
CREATE TRIGGER `trg_update_version_support` AFTER UPDATE ON `support` FOR EACH ROW BEGIN
    UPDATE version
    SET version_number = version_number + 0.1
    WHERE table_name = 'support';
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `version`
--

DROP TABLE IF EXISTS `version`;
CREATE TABLE IF NOT EXISTS `version` (
  `table_name` varchar(50) NOT NULL,
  `version_number` float NOT NULL DEFAULT '1',
  PRIMARY KEY (`table_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `version`
--

INSERT INTO `version` (`table_name`, `version_number`) VALUES
('acteurs', 1.1),
('admin', 1.1),
('film_acteurs', 1),
('films', 1.2),
('genres', 1.1),
('global_database', 2.3),
('realisateurs', 1),
('support', 1);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `films`
--
ALTER TABLE `films`
  ADD CONSTRAINT `films_ibfk_1` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `films_ibfk_2` FOREIGN KEY (`realisateur_id`) REFERENCES `realisateurs` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `film_acteurs`
--
ALTER TABLE `film_acteurs`
  ADD CONSTRAINT `film_acteurs_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `film_acteurs_ibfk_2` FOREIGN KEY (`acteur_id`) REFERENCES `acteurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
