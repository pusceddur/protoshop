-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 30 août 2026 à 22:57
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `protoshop`
--

-- --------------------------------------------------------

--
-- Structure de la table `produit`
--

CREATE TABLE `produit` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `slug` varchar(160) NOT NULL DEFAULT '',
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `prix` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produit`
--

INSERT INTO `produit` (`id`, `nom`, `slug`, `image`, `description`, `prix`) VALUES
(1, 'Cuffie Wireless', 'cuffie-wireless', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTOpqjK4MVw26zCGdyODc1ouH6PdVdJ6tcG1nTg8iH1rA&s=10', 'Cuffie over-ear con cancellazione del rumore, 30 ore di autonomia e ricarica rapida via USB-C.', 89.90),
(2, 'Tastiera Meccanica', 'tastiera-meccanica', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIaLHECCpvSTHsJuZLwo4N4a7si_GcgYI7Cz29XsNXKw&s=10', 'Tastiera meccanica retroilluminata RGB, switch red, layout italiano, corpo in alluminio.', 119.00),
(3, 'Mouse Gaming', 'mouse-gaming', 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcRLrgzcgjMUzHP-pqbz1hezbMnvx4_FyU7Je1pgtRy-5GreYQmMA7dnN6EHM3HgMNuvlmp9FtLKp4p8RfXSAU6U00D2pZR-jRrBXzRqmimz3YpjnZGLUW8eIvefnEpgPNJb7Y7OJajdN_Qz__eC&usqp=CAc', 'Mouse ergonomico 16000 DPI con 6 tasti programmabili e peso regolabile.', 20.00),
(7, 'Tapis de souris', 'tapis-de-souris', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQo8JPWxp3SP8FvY3XfmLgaSW4Y7521nSJS8PkJAmDzQw&s=10', 'Tapis de souris  gaming ...', 28.00),
(9, 'ciao', 'ciao', '', 'ciaoooo', 15.00),
(12, 'Ecran 4K', 'ecran-4k', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR5vgXKN8sOFREcJrvpOp9uPWTBNfS2rHmLXgGfkgI0Gg&s=10', 'Ecran PC Gamer MSI MAG 272UP 4K 240Hz QD-OLED HDR True Black 400 HDMI 2.1 USB-C 15W Adaptive-Sync', 599.00);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `produit`
--
ALTER TABLE `produit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_slug` (`slug`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `produit`
--
ALTER TABLE `produit`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
