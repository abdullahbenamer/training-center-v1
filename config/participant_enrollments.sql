-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2026 at 09:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `training_center`
--

-- --------------------------------------------------------

--
-- Table structure for table `participant_enrollments`
--

CREATE TABLE `participant_enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `employee_number` varchar(100) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `enrollment_date` date DEFAULT NULL,
  `agreed_fee` decimal(12,2) DEFAULT NULL,
  `currency_code` varchar(10) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'ENROLLED',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `uq_participant_group` (`participant_id`,`group_id`),
  ADD UNIQUE KEY `uq_participant_event` (`participant_id`,`event_id`),
  ADD KEY `idx_enrollment_participant` (`participant_id`),
  ADD KEY `idx_enrollment_group` (`group_id`),
  ADD KEY `idx_enrollment_group_event` (`group_id`,`event_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  ADD CONSTRAINT `fk_enrollment_group_event` FOREIGN KEY (`group_id`,`event_id`) REFERENCES `training_groups` (`group_id`, `event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enrollment_participant` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`participant_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
