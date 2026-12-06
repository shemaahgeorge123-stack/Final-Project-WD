SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `finetune` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `finetune`;

-- --------------------------------------------------------
-- 1. Table structure for `users` (Stores Sign-Ups)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','teacher') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1;

-- --------------------------------------------------------
-- 2. Table structure for `tutor_profiles` (Stores Teacher Profiles)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tutor_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `teacher_name` varchar(100) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `subject` enum('Mathematics','Physics','Chemistry','Biology') NOT NULL,
  `location` varchar(150) NOT NULL,
  `class_duration` varchar(50) NOT NULL,
  `hourly_rate` decimal(10,2) NOT NULL,
  `date_range` varchar(100) NOT NULL,
  `available_days` varchar(100) NOT NULL,
  `class_time` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1;

-- --------------------------------------------------------
-- 3. Table structure for `messages` (Stores Student Requests)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tutor_profile_id` int(11) NOT NULL,
  `tutor_name` varchar(100) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `student_school` varchar(150) NOT NULL,
  `parent_contact` varchar(100) NOT NULL,
  `student_email` varchar(100) NOT NULL,
  `message_text` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1;
