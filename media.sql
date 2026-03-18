-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 17 oct. 2025 à 11:54
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `poo`
--

-- --------------------------------------------------------

--
-- Structure de la table `media`
--

DROP TABLE IF EXISTS `media`;
CREATE TABLE IF NOT EXISTS `media` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `extension` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `taille` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `erreur` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `temporaire` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `media`
--

INSERT INTO `media` (`id`, `nom`, `extension`, `taille`, `erreur`, `temporaire`) VALUES
(1, '6963f905577efcdf969990c5d5a2d3db.jpg', 'image/jpeg', '123686', '0', 'C:\\wamp64\\tmp\\php3CFC.tmp'),
(2, '531.pdf', 'application/pdf', '389313', '0', 'C:\\wamp64\\tmp\\php7F70.tmp'),
(4, '5385db6eac6ca.pdf', 'application/pdf', '326148', '0', 'C:\\wamp64\\tmp\\php5C13.tmp');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
