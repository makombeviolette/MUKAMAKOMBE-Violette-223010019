-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 19, 2026 at 01:03 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project2_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

DROP TABLE IF EXISTS `registrations`;
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `dob_day` int DEFAULT NULL,
  `dob_month` varchar(20) DEFAULT NULL,
  `dob_year` int DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `address` text,
  `city` varchar(100) DEFAULT NULL,
  `pin_code` varchar(20) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `hobbies` varchar(255) DEFAULT NULL,
  `hobbies_other` varchar(100) DEFAULT NULL,
  `qual_classx_board` varchar(100) DEFAULT NULL,
  `qual_classx_percent` varchar(10) DEFAULT NULL,
  `qual_classx_year` varchar(10) DEFAULT NULL,
  `qual_classxii_board` varchar(100) DEFAULT NULL,
  `qual_classxii_percent` varchar(10) DEFAULT NULL,
  `qual_classxii_year` varchar(10) DEFAULT NULL,
  `qual_grad_board` varchar(100) DEFAULT NULL,
  `qual_grad_percent` varchar(10) DEFAULT NULL,
  `qual_grad_year` varchar(10) DEFAULT NULL,
  `qual_masters_board` varchar(100) DEFAULT NULL,
  `qual_masters_percent` varchar(10) DEFAULT NULL,
  `qual_masters_year` varchar(10) DEFAULT NULL,
  `course_applied` varchar(20) DEFAULT NULL,
  `registered_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
