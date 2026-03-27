-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : ven. 27 mars 2026 à 15:16
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `AppVote`
--

-- --------------------------------------------------------

--
-- Structure de la table `candidats`
--

CREATE TABLE `candidats` (
  `id_candidat` int(11) NOT NULL,
  `programme` text NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `candidats`
--

INSERT INTO `candidats` (`id_candidat`, `programme`, `photo_url`) VALUES
(1, 'Bonjour je suis Toto votez pour moi.', 'logo-IAM.png'),
(2, 'Bonjour je suis Matt Hugg', 'https://www.google.com/url?sa=t&source=web&rct=j&url=https%3A%2F%2Fabakafe.abaka.fr%2Fpersonal-branding-identite-numerique%2Fpersonal-branding-marque-candidat%2F&ved=0CBYQjRxqFwoTCMCd-tj9qZMDFQAAAAAdAAAAABAH&opi=89978449'),
(4, 'Bonjour je suis Anna, votez pour moi.', 'logo-IAM.png'),
(5, 'Bonjour je suis Marc, voter pour moi.', '69be9a9f7ff2e.jpg'),
(6, 'C’est moi le GOAT vous êtes des sacs ', '69bea1119b896.jpeg'),
(8, 'Le bon choix', '69bff4368ecf8.jpeg');

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id_etudiant` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `a_deja_vote` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id_etudiant`, `nom`, `prenom`, `email`, `mot_de_passe`, `a_deja_vote`) VALUES
(1, 'toto', 'tata', 'tototata@test.com', '$2y$10$nW3QzK7zkoTkVCa9TUTDeOIy8jSwjZIm0XHIuQl7QHkInC6oaIM5W', 0),
(2, 'Hugg', 'Matt', 'MattHugg@test.com', '$2y$10$xtoORbe1pXKEB9sR2c3Hc.XBQjfsPs6CAYhgRXjplYF4DPLP4.GtG', 0),
(3, 'DOE', 'Jon', 'Jondoe@test.com', '$2y$10$AFl8eSuPx/J4va3wbQCYFuhzbdbFE4DzkkdQF/i.HUEsTOFvAAJdW', 1),
(4, 'Ndong', 'Annabelle', 'annaellendong@test.com', '$2y$10$cm3RVPQep2gPrZxwARcxD.kvKjFc9Rf0Ezxwrr3kPj8TjuC9/2Aca', 1),
(5, 'MAGG', 'Marc', 'maggmarc@test.com', '$2y$10$O9l1N1.RqDjKNhBQ.ka1a.HV0p/OpSRVYCD9arOnAR9NdGASS/heC', 1),
(6, 'L’explorateur', 'Polo', 'admin@test.com', '$2y$10$VkJmNR424WgSyQFStZ69I.iq1T8EISMAgMqY.RjnjJRAr9bfTqEzG', 1),
(7, 'L’explorateur', 'The', 'test412@test.com', '$2y$10$nR5hjcUfw297ZneUMmwzx.9y9QiL8E2U51lMLyc3Ue.mK4FlaraOe', 1),
(8, 'Madame', 'Anna', 'Maria@test.com', '$2y$10$e5r/avfRKYDWe9QB7UJ.HOeM88dvruyXkGxKlIKqzY0nVUR4hkwmq', 0),
(9, 'yahya', 'ghalai', 'yahyemed83@gmail.com', '$2y$10$XNuV5tEpLrPYjysMtPKWP.ChW05vy0su5YXzrE7wu/io8A10apPXO', 1),
(10, 'toto', 'titi', 'toto@test.com', '$2y$10$NbyH1zZ3vAhJZmE8LI43XOt4YTkGQg2SKgPp8OcPxq9q0aPGNRfJ2', 1);

-- --------------------------------------------------------

--
-- Structure de la table `votes`
--

CREATE TABLE `votes` (
  `id_vote` int(11) NOT NULL,
  `id_etudiant` int(11) NOT NULL,
  `id_candidat` int(11) NOT NULL,
  `date_vote` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `votes`
--

INSERT INTO `votes` (`id_vote`, `id_etudiant`, `id_candidat`, `date_vote`) VALUES
(2, 3, 2, '2026-03-19 10:13:04'),
(3, 4, 2, '2026-03-20 09:20:04'),
(4, 6, 1, '2026-03-21 13:44:19'),
(5, 5, 1, '2026-03-21 13:47:33'),
(6, 7, 1, '2026-03-21 13:49:11'),
(7, 9, 8, '2026-03-24 12:24:40'),
(8, 10, 5, '2026-03-27 13:23:02');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `candidats`
--
ALTER TABLE `candidats`
  ADD PRIMARY KEY (`id_candidat`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id_etudiant`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id_vote`),
  ADD UNIQUE KEY `unique_vote_par_etudiant` (`id_etudiant`),
  ADD KEY `fk_vote_candidat` (`id_candidat`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id_etudiant` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `votes`
--
ALTER TABLE `votes`
  MODIFY `id_vote` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `candidats`
--
ALTER TABLE `candidats`
  ADD CONSTRAINT `fk_candidat_etudiant` FOREIGN KEY (`id_candidat`) REFERENCES `etudiants` (`id_etudiant`) ON DELETE CASCADE;

--
-- Contraintes pour la table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `fk_vote_candidat` FOREIGN KEY (`id_candidat`) REFERENCES `candidats` (`id_candidat`),
  ADD CONSTRAINT `fk_vote_etudiant` FOREIGN KEY (`id_etudiant`) REFERENCES `etudiants` (`id_etudiant`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
