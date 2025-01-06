-- phpMyAdmin SQL Dump
-- version 5.2.1deb1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : dim. 05 jan. 2025 à 17:32
-- Version du serveur : 10.11.6-MariaDB-0+deb12u1
-- Version de PHP : 8.2.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `portail_captif`
--

-- --------------------------------------------------------

--
-- Structure de la table `contents`
--

CREATE TABLE `contents` (
  `content_id` int(11) NOT NULL,
  `content_type` enum('Video','Article','WhatsAppMessage') NOT NULL,
  `content_title` varchar(255) NOT NULL,
  `content_url` varchar(255) NOT NULL,
  `upload_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `interactions`
--

CREATE TABLE `interactions` (
  `interaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `interaction_type` enum('Like','Share','Comment') NOT NULL,
  `content_id` int(11) DEFAULT NULL,
  `interaction_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `levels`
--

CREATE TABLE `levels` (
  `level_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level_number` int(11) NOT NULL,
  `achieved_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `levels`
--

INSERT INTO `levels` (`level_id`, `user_id`, `level_number`, `achieved_date`) VALUES
(1, 6, 0, '2025-01-05 03:51:18'),
(2, 6, 1, '2025-01-05 17:09:00');

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `message`, `created_at`) VALUES
(1, 5, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 03:48:44'),
(2, 5, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 03:53:46'),
(3, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 04:19:48'),
(4, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 04:20:53'),
(5, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 04:21:50'),
(6, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 05:13:03'),
(7, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 05:16:12'),
(8, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 05:26:28'),
(9, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 05:37:49'),
(10, 6, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.', '2025-01-05 12:40:53');

-- --------------------------------------------------------

--
-- Structure de la table `rewards`
--

CREATE TABLE `rewards` (
  `reward_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reward_type` enum('FreeMinutes','Bonus') NOT NULL,
  `reward_value` int(11) NOT NULL,
  `reward_date` timestamp NULL DEFAULT current_timestamp(),
  `level` int(11) NOT NULL DEFAULT 0 COMMENT 'Niveau correspondant à la récompense',
  `reward_history` int(11) NOT NULL DEFAULT 0 COMMENT 'Récompense à des fins d''information (non utilisée pour le décompte)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rewards`
--

INSERT INTO `rewards` (`reward_id`, `user_id`, `reward_type`, `reward_value`, `reward_date`, `level`, `reward_history`) VALUES
(1, 6, 'FreeMinutes', 258, '2025-01-05 03:51:18', 0, 15),
(2, 6, 'FreeMinutes', 240, '2025-01-05 17:09:00', 1, 30);

-- --------------------------------------------------------

--
-- Structure de la table `screenshots`
--

CREATE TABLE `screenshots` (
  `screenshot_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `screenshot_path` varchar(255) NOT NULL,
  `upload_date` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `screenshots`
--

INSERT INTO `screenshots` (`screenshot_id`, `user_id`, `screenshot_path`, `upload_date`, `status`) VALUES
(3, 6, '../../assets/users/0758591558/bot.png', '2025-01-05 17:09:00', 'Pending');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `whatsapp_number` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `geographic_area` varchar(100) DEFAULT NULL,
  `status` enum('Particulier','Professionnel','Étudiant','Autre') NOT NULL,
  `registration_date` timestamp NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `whatsapp_number`, `password`, `remember_token`, `geographic_area`, `status`, `registration_date`, `last_login`) VALUES
(1, 'a', '0123456789', '$2y$10$OtoYEFuV7KgjE.KKX4nrbOfu7dsGhSwZpeu/2/BcyvuZJkGFatkhG', NULL, 'Arrêt de bus 81/82', 'Autre', '2025-01-04 22:42:46', NULL),
(2, 'a', '0123456780', '$2y$10$ocFicSfw.WqXd.eBTjqnWOnr1L5yXghfHUbSIVmMc40MqQ0R9zxVK', NULL, 'Arrêt de bus 81/82', 'Autre', '2025-01-05 01:21:13', NULL),
(3, 'a', '0123456781', '$2y$10$2Qs57SWoMVnBOgWe1iHOs.TAAjmHRZcglN3i9Si2GtvQq5jdOvdM6', NULL, 'Arrêt de bus 81/82', 'Autre', '2025-01-05 01:36:35', NULL),
(4, 'a', '0123456782', '$2y$10$6Bhuz2Vc4q1rtQEg7HZY4exsN502n6GF.G9QvRUfjYC.BcFJ2uSeC', NULL, 'Arrêt de bus 81/82', 'Autre', '2025-01-05 01:38:04', NULL),
(5, 'a', '0123456783', '$2y$10$ixQeajLmaUDzDQcpjKMYr.26Xc6cpdjno1ph3zf4iVGLLa3/mygRq', NULL, 'Arrêt de bus 81/82', 'Autre', '2025-01-05 02:30:17', NULL),
(6, 'Sen', '0758591558', '$2y$10$W0C92pbW5Uuc2wmvQND5qucWJl5JGUW3GI44V5N61Kk9.MPX.vuXm', NULL, 'Arrêt de bus 81/82', 'Autre', '2025-01-05 03:51:18', '2025-01-05 17:28:11');

-- --------------------------------------------------------

--
-- Structure de la table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `session_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `start_time` timestamp NULL DEFAULT current_timestamp(),
  `end_time` timestamp NULL DEFAULT NULL,
  `remaining_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_sessions`
--

INSERT INTO `user_sessions` (`session_id`, `user_id`, `start_time`, `end_time`, `remaining_time`) VALUES
(1, 5, '2025-01-05 03:46:07', '2025-01-05 03:46:07', 0),
(2, 5, '2025-01-05 03:48:44', '2025-01-05 03:48:44', 0),
(3, 5, '2025-01-05 03:53:46', '2025-01-05 03:53:46', 0),
(4, 6, '2025-01-05 03:54:27', '2025-01-05 04:09:27', 0),
(5, 6, '2025-01-05 04:23:29', '2025-01-05 04:38:29', 0),
(6, 6, '2025-01-05 05:26:28', '2025-01-05 05:26:28', 0),
(7, 6, '2025-01-05 05:37:49', '2025-01-05 05:37:49', 0),
(8, 6, '2025-01-05 05:49:46', '2025-01-05 07:19:46', 0),
(9, 6, '2025-01-05 12:53:17', '2025-01-05 21:13:17', 14390);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`content_id`);

--
-- Index pour la table `interactions`
--
ALTER TABLE `interactions`
  ADD PRIMARY KEY (`interaction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`level_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`reward_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `screenshots`
--
ALTER TABLE `screenshots`
  ADD PRIMARY KEY (`screenshot_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `whatsapp_number` (`whatsapp_number`);

--
-- Index pour la table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `contents`
--
ALTER TABLE `contents`
  MODIFY `content_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `interactions`
--
ALTER TABLE `interactions`
  MODIFY `interaction_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `levels`
--
ALTER TABLE `levels`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `rewards`
--
ALTER TABLE `rewards`
  MODIFY `reward_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `screenshots`
--
ALTER TABLE `screenshots`
  MODIFY `screenshot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `interactions`
--
ALTER TABLE `interactions`
  ADD CONSTRAINT `interactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `levels`
--
ALTER TABLE `levels`
  ADD CONSTRAINT `levels_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `rewards`
--
ALTER TABLE `rewards`
  ADD CONSTRAINT `rewards_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `screenshots`
--
ALTER TABLE `screenshots`
  ADD CONSTRAINT `screenshots_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
