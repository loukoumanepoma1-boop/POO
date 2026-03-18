-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 21 oct. 2025 à 13:35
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
-- Structure de la table `wave`
--

DROP TABLE IF EXISTS `wave`;
CREATE TABLE IF NOT EXISTS `wave` (
  `id` int NOT NULL AUTO_INCREMENT,
  `telephone` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `solde` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `client` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `wave`
--

INSERT INTO `wave` (`id`, `telephone`, `solde`, `client`) VALUES
(1, '0708', '520000', 'ekra lydie'),
(2, '0504', '1000', 'kanga flora'),
(3, '0102', '5000', 'loukoumane');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
