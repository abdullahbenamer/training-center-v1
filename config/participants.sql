-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2026 at 06:52 AM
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
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `participant_id` int(11) NOT NULL,
  `participant_code` varchar(50) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `full_name_ar` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `national_id` varchar(100) DEFAULT NULL,
  `passport_number` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `nationality_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `participants`
--

INSERT INTO `participants` (`participant_id`, `participant_code`, `full_name`, `full_name_ar`, `photo_path`, `national_id`, `passport_number`, `email`, `mobile`, `gender`, `nationality_id`, `date_of_birth`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'P-000001', 'Sumaya Abdullah Saleh', 'سمية عبدالله صالح', NULL, NULL, 'ِABC000111', 'sumaya@mail.com', '0987652345', 'FEMALE', 1, '1993-07-27', NULL, 1, '2026-12-25 22:57:42', '2026-12-26 08:46:36'),
(2, 'P-000002', 'Taha Hussain Muhammed', 'طه حسين محمد', NULL, NULL, 'DEF810004', NULL, '+218976542345', 'MALE', 9, '1996-06-26', NULL, 1, '2026-12-26 10:06:00', '2026-12-26 12:45:50'),
(3, 'P-000003', 'SAAD AWADH MANSOUR', 'سعد عوض منصور', NULL, '1234598765', 'XY876123', 'saad@mail.com', '+90534888989', 'MALE', 7, '2008-01-15', NULL, 1, '2026-12-26 12:52:51', '2026-12-26 13:59:58'),
(4, 'P-000004', 'سعد سعيد مسعود', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:08:40', '2026-12-26 17:08:40'),
(5, 'P-000005', 'Ibrahim Said', 'ابراهيم سعيد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:08:40', '2026-12-29 13:41:28'),
(6, 'P-000006', 'مصطفى القوي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:08:40', '2026-12-26 17:08:40'),
(7, 'P-000007', 'صقر السالم', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:08:40', '2026-12-26 17:08:40'),
(8, 'P-000008', 'حميد سعيد سعدون', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:25:04', '2026-12-26 17:25:04'),
(9, 'P-000009', 'مصطفى عبدالله عبدالقوي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:25:04', '2026-12-26 17:25:04'),
(10, 'P-000010', 'نسرين احمد سامر', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:25:04', '2026-12-26 17:25:04'),
(11, 'P-000011', 'سعد سعيد مسعود', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 17:46:30', '2026-12-26 17:46:30'),
(12, 'P-000012', 'Taha Hussain Muhammed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 19:41:57', '2026-12-26 19:41:57'),
(13, 'P-000013', 'Taha Hussain Muhammed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-26 19:42:36', '2026-12-26 19:42:36'),
(14, 'P-000014', 'Ahmed Mansour', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 08:17:02', '2026-12-27 08:17:02'),
(15, 'P-000015', 'ALI SUKRATES AFLATONYAN', 'علي سقراط افلطوني', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 12:01:13', '2026-12-27 12:01:13'),
(16, 'P-000016', 'Muhammed matuosh', 'محمد ماطيوش', NULL, NULL, 'BNV928765', 'mu@mail.com', '+21890076548', 'MALE', 1, '1988-01-20', NULL, 1, '2026-12-27 12:22:02', '2026-12-27 12:26:41'),
(19, 'P-000019', NULL, 'صدقي حسين', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 12:40:27', '2026-12-27 12:40:27'),
(20, 'P-000020', NULL, 'صدقي حسين اول', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 12:40:27', '2026-12-27 12:40:27'),
(24, 'P-000024', NULL, 'صقر السالم', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 13:28:51', '2026-12-27 13:28:51'),
(25, 'P-000025', NULL, 'ابراهيم سعيد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 13:32:48', '2026-12-27 13:32:48'),
(26, 'P-000026', NULL, 'مصطفى القوي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 13:42:18', '2026-12-27 13:42:18'),
(27, 'P-000027', NULL, 'ALI SUKRATES AFLATONYAN', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 13:43:38', '2026-12-27 13:43:38'),
(28, 'P-000028', NULL, 'صقر السالم', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 18:15:50', '2026-12-27 18:15:50'),
(29, 'P-000029', NULL, 'سمية عبدالله صالح', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-27 18:31:09', '2026-12-27 18:31:09'),
(31, 'P-000031', NULL, 'ابراهيم سعيد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 13:11:27', '2026-12-29 13:11:27'),
(32, 'P-000032', NULL, 'taha hussian muhammed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 13:24:15', '2026-12-29 13:24:15'),
(33, 'P-000033', NULL, 'سعد سعيد مسعود', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 13:25:51', '2026-12-29 13:25:51'),
(34, 'P-000034', 'SAAD SAID MASOUD', 'سعد سعيد مسعود', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 13:28:56', '2026-12-29 13:28:56'),
(35, 'P-000035', 'SAD SAYED MASOUD', 'سعد سعيد مسعود', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 13:30:16', '2026-12-29 13:30:16'),
(36, 'P-000036', 'abdullah saleh 2', 'عبدالله صالح 2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 14:12:16', '2026-12-29 14:12:16'),
(38, 'P-000038', NULL, 'shaheer ahemd', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 15:13:11', '2026-12-29 15:13:11'),
(39, 'P-000039', NULL, 'sukker sada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 15:13:11', '2026-12-29 15:13:11'),
(40, 'P-000040', NULL, 'soap bar', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 15:13:11', '2026-12-29 15:13:11'),
(41, 'P-000041', NULL, 'سعد الراشد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 15:13:58', '2026-12-29 15:15:58'),
(42, 'P-000042', NULL, 'سعيد مفتاح', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 15:13:58', '2026-12-29 15:13:58'),
(43, 'P-000043', NULL, 'محمد أحمد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 18:00:29', '2026-12-29 18:00:29'),
(44, 'P-000044', NULL, 'أحمد محمد علي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 18:00:29', '2026-12-29 18:00:29'),
(45, 'P-000045', NULL, 'الهر المفترس', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 18:02:46', '2026-12-29 18:02:46'),
(46, 'P-000046', 'The Lonely Eagle', 'الصقر الوحيد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 18:02:46', '2026-12-29 18:03:26'),
(47, 'P-000047', NULL, 'abc def user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 18:04:43', '2026-12-29 18:04:43'),
(48, 'P-000048', NULL, 'جيفري سافي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 18:16:53', '2026-12-29 18:16:53'),
(49, 'P-000049', NULL, 'wahis fawzi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 18:18:16', '2026-12-29 18:18:16'),
(50, 'P-000050', 'Rushdi Abadha', 'رشدي اباضة', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 19:54:36', '2026-12-29 19:54:36'),
(51, 'P-000051', NULL, 'محمد Ahmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 19:55:32', '2026-12-29 19:55:32'),
(52, 'P-000052', NULL, 'John Ahmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 19:58:39', '2026-12-29 19:58:39'),
(53, 'P-000053', NULL, 'John Ahmed ahmed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 19:59:50', '2026-12-29 19:59:50'),
(54, 'P-000054', 'Redha Bahlwy', 'رضا بهلوي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:11:31', '2026-12-29 20:11:31'),
(55, 'P-000055', 'رضوان من الملائكة', 'رضوان خازن الجنة', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:12:20', '2026-12-29 20:12:20'),
(56, 'P-000056', 'محمد messenger of Allah', 'محمد رسول الله', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:13:14', '2026-12-29 20:13:14'),
(57, 'P-000057', 'shukri saeed', 'شكري سعيد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:25:55', '2026-12-29 20:25:55'),
(58, 'P-000058', 'shakkour', 'شكري shukri', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:26:49', '2026-12-29 20:26:49'),
(59, 'P-000059', 'Jacoub', 'Jacoub jakoup', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:27:57', '2026-12-29 20:27:57'),
(60, 'P-000060', 'حسنين wafi', 'حسنين وافي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:28:49', '2026-12-29 20:28:49'),
(61, 'P-000061', NULL, 'عبدالمعطي سريع', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:30:20', '2026-12-29 20:30:20'),
(62, 'P-000062', NULL, 'محمد احمد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 20:34:44', '2026-12-29 20:34:44'),
(63, 'P-000063', 'John Smithson', 'محمد أحمدين', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 21:41:34', '2026-12-29 21:41:34'),
(64, 'P-000064', NULL, 'سعدون النجار', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-29 21:51:34', '2026-12-29 21:51:34'),
(65, 'P-000065', 'Abdullah Shamroukh', 'عبدالله شمروخ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 08:27:30', '2026-12-30 08:27:30'),
(66, 'P-000066', NULL, 'عبدالله البطل', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 08:28:52', '2026-12-30 08:28:52'),
(67, 'P-000067', NULL, 'البداية بالفلاح والنهاية بالنجاح', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 08:32:24', '2026-12-30 08:32:24'),
(68, 'P-000068', 'Abdusamad Abdulhamid', 'عبدالصمد عبدالحميد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 08:40:08', '2026-12-30 08:40:08'),
(69, 'P-000069', NULL, 'صلاح الدين الايوبي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 08:45:05', '2026-12-30 08:45:05'),
(70, 'P-000070', NULL, 'علي عليان المهندس', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 12:03:54', '2026-12-30 12:03:54'),
(71, 'P-000071', NULL, 'يسري الهدار', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 18:07:22', '2026-12-30 18:07:22'),
(72, 'P-000072', NULL, 'عمر العبيدي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 18:11:15', '2026-12-30 18:11:15'),
(73, 'P-000073', NULL, 'عمران دوخي', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 18:11:15', '2026-12-30 18:11:15'),
(74, 'P-000074', NULL, 'طه حسين محمد', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 19:01:31', '2026-12-30 19:01:31'),
(75, 'P-000075', NULL, 'سعد سعيد مسعود', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-30 19:15:38', '2026-12-30 19:15:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`participant_id`),
  ADD UNIQUE KEY `uq_participant_code` (`participant_code`),
  ADD KEY `idx_participant_nationality` (`nationality_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `participant_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `fk_participant_nationality` FOREIGN KEY (`nationality_id`) REFERENCES `nationalities` (`nationality_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
