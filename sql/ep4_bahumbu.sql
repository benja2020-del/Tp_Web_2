-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 25 mai 2026 à 21:00
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ep4_bahumbu`
--

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE IF NOT EXISTS `classes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `level` varchar(20) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id`, `name`, `level`, `description`) VALUES
(1, '1ère Primaire', 'Primaire', 'Première année du cycle primaire'),
(2, '2ème Primaire', 'Primaire', 'Deuxième année du cycle primaire'),
(3, '3ème Primaire', 'Primaire', 'Troisième année du cycle primaire'),
(4, '4ème Primaire', 'Primaire', 'Quatrième année du cycle primaire'),
(5, '5ème Primaire', 'Primaire', 'Cinquième année du cycle primaire'),
(6, '6ème Primaire', 'Primaire', 'Sixième année du cycle primaire');

-- --------------------------------------------------------

--
-- Structure de la table `fees`
--

DROP TABLE IF EXISTS `fees`;
CREATE TABLE IF NOT EXISTS `fees` (
  `id` int NOT NULL AUTO_INCREMENT,
  `trimester` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `academic_year` varchar(9) NOT NULL,
  `due_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `fees`
--

INSERT INTO `fees` (`id`, `trimester`, `amount`, `academic_year`, `due_date`) VALUES
(1, 1, 150000.00, '2025-2026', '2025-10-31'),
(2, 2, 150000.00, '2025-2026', '2026-01-31'),
(3, 3, 150000.00, '2025-2026', '2026-04-30');

-- --------------------------------------------------------

--
-- Structure de la table `parent_students`
--

DROP TABLE IF EXISTS `parent_students`;
CREATE TABLE IF NOT EXISTS `parent_students` (
  `parent_id` int NOT NULL,
  `student_id` int NOT NULL,
  PRIMARY KEY (`parent_id`,`student_id`),
  KEY `student_id` (`student_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `parent_students`
--

INSERT INTO `parent_students` (`parent_id`, `student_id`) VALUES
(4, 1),
(5, 1);

-- --------------------------------------------------------

--
-- Structure de la table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `trimester` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `payer_name` varchar(100) DEFAULT NULL,
  `payer_email` varchar(100) DEFAULT NULL,
  `payer_phone` varchar(20) DEFAULT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `receipt_number` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_id` (`transaction_id`),
  UNIQUE KEY `receipt_number` (`receipt_number`),
  KEY `student_id` (`student_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `payments`
--

INSERT INTO `payments` (`id`, `student_id`, `trimester`, `amount`, `payment_method`, `transaction_id`, `payer_name`, `payer_email`, `payer_phone`, `status`, `receipt_number`, `created_at`) VALUES
(1, 1, 1, 150000.00, 'Mobile Money', 'TXN17797313372632', 'Benjamin Benji Mososu', 'bmososu@gmail.com', '0898292837', 'completed', 'REC202605255675', '2026-05-25 17:48:57');

-- --------------------------------------------------------

--
-- Structure de la table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `class_id` int NOT NULL,
  `student_number` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text,
  `parent_id` int DEFAULT NULL,
  `enrollment_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_number` (`student_number`),
  KEY `user_id` (`user_id`),
  KEY `class_id` (`class_id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `students`
--

INSERT INTO `students` (`id`, `user_id`, `class_id`, `student_number`, `birth_date`, `address`, `parent_id`, `enrollment_date`) VALUES
(1, 2, 1, 'STU-2025-001', '2015-05-10', 'Kinshasa, Matete', 5, '2025-09-01');

-- --------------------------------------------------------

--
-- Structure de la table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
CREATE TABLE IF NOT EXISTS `teachers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `class_id` int DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `class_id` (`class_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `class_id`, `hire_date`) VALUES
(1, 3, 1, '2020-09-01'),
(2, 7, 1, '2026-05-25');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','teacher','student','parent') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `full_name`, `phone`, `role`, `created_at`) VALUES
(6, 'admin@ep4bahumbu.com', '$2y$10$Qa8yPOjoLZA0hk1itWOMPumqi/bGt4hdeIunQHW0WgWjUPKmJXpGG', 'Administrateur', '+243800000000', 'admin', '2026-05-25 18:20:18'),
(2, 'jean.dupont@example.com', '$2y$10$u7aHrcYbMUtHYL/ju3kLou2cGErqyEU7Du5LrIFLVfVYBUNP5AP26', 'Jean Dupont', '+243 811111111', 'student', '2026-05-25 17:46:00'),
(5, 'bmososu@gmail.com', '$2y$10$OgKULrKa6aw36QmP2/4yKOFmVgFFRUvEHecQeTAbXF.8GDetMoGYO', 'Benjamin Mososu', '0898292837', 'parent', '2026-05-25 18:07:31'),
(7, 'israelnzundu@gmail.com', '$2y$10$o376PoD5Z7UTgIkEkCsJqufT4UqhIq3IEVfypNwrdlGpYd7iD5/DK', 'Israël Nzundu', '0898292839', 'teacher', '2026-05-25 19:02:29');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
