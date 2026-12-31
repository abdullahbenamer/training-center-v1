-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2026 at 06:53 AM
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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_name_ar` varchar(255) DEFAULT NULL,
  `category_code` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_name_ar`, `category_code`) VALUES
(1, 'MANAGEMENT', '', 'M'),
(2, 'INFORMATION TECHNOLOGY', '', 'T'),
(3, 'ENGINEERING', '', 'E'),
(4, 'FINANCE AND ACCOUNTING', '', 'F'),
(5, 'CAPACITY BUILDING', '', 'C'),
(6, 'SECURITY AND SAFETY', '', 'S'),
(7, 'PUBLIC AND POLITICS', '', 'P'),
(8, 'MEDICAL AND HEALTH', '', 'H'),
(9, 'OIL & GAS Specific', '', 'O');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `certificate_id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `certificate_number` varchar(100) NOT NULL,
  `certificate_title` varchar(255) DEFAULT NULL,
  `certificate_title_ar` varchar(255) DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'DRAFT',
  `certificate_file` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `city_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `city_name` varchar(150) NOT NULL,
  `city_name_ar` varchar(150) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`city_id`, `country_id`, `city_name`, `city_name_ar`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Abu Dhabi', 'أبوظبي', 1, '2026-12-25 22:36:16', NULL),
(2, 1, 'Ajman', 'عجمان', 1, '2026-12-25 22:36:16', NULL),
(3, 1, 'Al Ain', 'العين', 1, '2026-12-25 22:36:16', NULL),
(4, 1, 'Dubai', 'دبي', 1, '2026-12-25 22:36:16', NULL),
(5, 1, 'Fujairah', NULL, 1, '2026-12-25 22:36:16', NULL),
(6, 1, 'Ras Al Khaimah', NULL, 1, '2026-12-25 22:36:16', NULL),
(7, 1, 'Sharjah', 'الشارقة', 1, '2026-12-25 22:36:16', NULL),
(8, 2, 'Kabul', NULL, 1, '2026-12-25 22:36:16', NULL),
(9, 3, 'Calgary', NULL, 1, '2026-12-25 22:36:16', NULL),
(10, 3, 'Edmonton', NULL, 1, '2026-12-25 22:36:16', NULL),
(11, 3, 'Montreal', 'مونتريال', 1, '2026-12-25 22:36:16', NULL),
(12, 3, 'Ottawa', 'أوتاوا', 1, '2026-12-25 22:36:16', NULL),
(13, 3, 'Quebec City', NULL, 1, '2026-12-25 22:36:16', NULL),
(14, 3, 'Toronto', 'تورونتو', 1, '2026-12-25 22:36:16', NULL),
(15, 3, 'Vancouver', 'فانكوفر', 1, '2026-12-25 22:36:16', NULL),
(16, 3, 'Winnipeg', NULL, 1, '2026-12-25 22:36:16', NULL),
(17, 4, 'Nicosia', NULL, 1, '2026-12-25 22:36:16', NULL),
(18, 5, 'Berlin', 'برلين', 1, '2026-12-25 22:36:16', NULL),
(19, 5, 'Cologne', NULL, 1, '2026-12-25 22:36:16', NULL),
(20, 5, 'Dortmund', NULL, 1, '2026-12-25 22:36:16', NULL),
(21, 5, 'Dusseldorf', NULL, 1, '2026-12-25 22:36:16', NULL),
(22, 5, 'Frankfurt', 'فرانكفورت', 1, '2026-12-25 22:36:16', NULL),
(23, 5, 'Hamburg', 'هامبورغ', 1, '2026-12-25 22:36:16', NULL),
(24, 5, 'Leipzig', NULL, 1, '2026-12-25 22:36:16', NULL),
(25, 5, 'Munich', 'ميونخ', 1, '2026-12-25 22:36:16', NULL),
(26, 5, 'Stuttgart', NULL, 1, '2026-12-25 22:36:16', NULL),
(27, 6, 'Algiers', 'الجزائر', 1, '2026-12-25 22:36:16', NULL),
(28, 6, 'Annaba', 'عنابة', 1, '2026-12-25 22:36:16', NULL),
(29, 6, 'Batna', 'باتنة', 1, '2026-12-25 22:36:16', NULL),
(30, 6, 'Blida', 'البليدة', 1, '2026-12-25 22:36:16', NULL),
(31, 6, 'Constantine', 'قسنطينة', 1, '2026-12-25 22:36:16', NULL),
(32, 6, 'Oran', 'وهران', 1, '2026-12-25 22:36:16', NULL),
(33, 6, 'Setif', 'سطيف', 1, '2026-12-25 22:36:16', NULL),
(34, 6, 'Tlemcen', 'تلمسان', 1, '2026-12-25 22:36:16', NULL),
(35, 7, 'Alexandria', 'الإسكندرية', 1, '2026-12-25 22:36:16', NULL),
(36, 7, 'Aswan', 'أسوان', 1, '2026-12-25 22:36:16', NULL),
(37, 7, 'Cairo', 'القاهرة', 1, '2026-12-25 22:36:16', NULL),
(38, 7, 'Giza', 'الجيزة', 1, '2026-12-25 22:36:16', NULL),
(39, 7, 'Luxor', 'الأقصر', 1, '2026-12-25 22:36:16', NULL),
(40, 7, 'Mansoura', 'المنصورة', 1, '2026-12-25 22:36:16', NULL),
(41, 7, 'Port Said', 'بورسعيد', 1, '2026-12-25 22:36:16', NULL),
(42, 7, 'Suez', 'السويس', 1, '2026-12-25 22:36:16', NULL),
(43, 7, 'Tanta', 'طنطا', 1, '2026-12-25 22:36:16', NULL),
(44, 8, 'Barcelona', 'برشلونة', 1, '2026-12-25 22:36:16', NULL),
(45, 8, 'Bilbao', NULL, 1, '2026-12-25 22:36:16', NULL),
(46, 8, 'Granada', NULL, 1, '2026-12-25 22:36:16', NULL),
(47, 8, 'Madrid', 'مدريد', 1, '2026-12-25 22:36:16', NULL),
(48, 8, 'Malaga', NULL, 1, '2026-12-25 22:36:16', NULL),
(49, 8, 'Seville', NULL, 1, '2026-12-25 22:36:16', NULL),
(50, 8, 'Valencia', NULL, 1, '2026-12-25 22:36:16', NULL),
(51, 8, 'Zaragoza', NULL, 1, '2026-12-25 22:36:16', NULL),
(52, 9, 'Bordeaux', NULL, 1, '2026-12-25 22:36:16', NULL),
(53, 9, 'Lille', NULL, 1, '2026-12-25 22:36:16', NULL),
(54, 9, 'Lyon', 'ليون', 1, '2026-12-25 22:36:16', NULL),
(55, 9, 'Marseille', 'مرسيليا', 1, '2026-12-25 22:36:16', NULL),
(56, 9, 'Nantes', NULL, 1, '2026-12-25 22:36:16', NULL),
(57, 9, 'Nice', NULL, 1, '2026-12-25 22:36:16', NULL),
(58, 9, 'Paris', 'باريس', 1, '2026-12-25 22:36:16', NULL),
(59, 9, 'Strasbourg', NULL, 1, '2026-12-25 22:36:16', NULL),
(60, 9, 'Toulouse', NULL, 1, '2026-12-25 22:36:16', NULL),
(61, 10, 'Birmingham', 'برمنغهام', 1, '2026-12-25 22:36:16', NULL),
(62, 10, 'Bristol', NULL, 1, '2026-12-25 22:36:16', NULL),
(63, 10, 'Edinburgh', 'إدنبرة', 1, '2026-12-25 22:36:16', NULL),
(64, 10, 'Glasgow', 'غلاسكو', 1, '2026-12-25 22:36:16', NULL),
(65, 10, 'Leeds', NULL, 1, '2026-12-25 22:36:16', NULL),
(66, 10, 'Liverpool', 'ليفربول', 1, '2026-12-25 22:36:16', NULL),
(67, 10, 'Manchester', 'مانشستر', 1, '2026-12-25 22:36:16', NULL),
(68, 10, 'Sheffield', NULL, 1, '2026-12-25 22:36:16', NULL),
(69, 11, 'Athens', 'أثينا', 1, '2026-12-25 22:36:16', NULL),
(70, 11, 'Heraklion', NULL, 1, '2026-12-25 22:36:16', NULL),
(71, 11, 'Larissa', NULL, 1, '2026-12-25 22:36:16', NULL),
(72, 11, 'Patras', NULL, 1, '2026-12-25 22:36:16', NULL),
(73, 11, 'Thessaloniki', NULL, 1, '2026-12-25 22:36:16', NULL),
(74, 12, 'Bandung', NULL, 1, '2026-12-25 22:36:16', NULL),
(75, 12, 'Denpasar', NULL, 1, '2026-12-25 22:36:16', NULL),
(76, 12, 'Jakarta', 'جاكرتا', 1, '2026-12-25 22:36:16', NULL),
(77, 12, 'Makassar', NULL, 1, '2026-12-25 22:36:16', NULL),
(78, 12, 'Medan', NULL, 1, '2026-12-25 22:36:16', NULL),
(79, 12, 'Semarang', NULL, 1, '2026-12-25 22:36:16', NULL),
(80, 12, 'Surabaya', NULL, 1, '2026-12-25 22:36:16', NULL),
(81, 12, 'Yogyakarta', NULL, 1, '2026-12-25 22:36:16', NULL),
(82, 13, 'Cork', NULL, 1, '2026-12-25 22:36:16', NULL),
(83, 13, 'Dublin', NULL, 1, '2026-12-25 22:36:16', NULL),
(84, 13, 'Galway', NULL, 1, '2026-12-25 22:36:16', NULL),
(85, 13, 'Limerick', NULL, 1, '2026-12-25 22:36:16', NULL),
(86, 13, 'Waterford', NULL, 1, '2026-12-25 22:36:16', NULL),
(87, 14, 'Baghdad', 'بغداد', 1, '2026-12-25 22:36:16', NULL),
(88, 14, 'Basra', 'البصرة', 1, '2026-12-25 22:36:16', NULL),
(89, 14, 'Erbil', 'أربيل', 1, '2026-12-25 22:36:16', NULL),
(90, 14, 'Karbala', NULL, 1, '2026-12-25 22:36:16', NULL),
(91, 14, 'Mosul', 'الموصل', 1, '2026-12-25 22:36:16', NULL),
(92, 14, 'Najaf', NULL, 1, '2026-12-25 22:36:16', NULL),
(93, 14, 'Sulaymaniyah', NULL, 1, '2026-12-25 22:36:16', NULL),
(94, 15, 'Tehran', NULL, 1, '2026-12-25 22:36:16', NULL),
(95, 16, 'Bologna', NULL, 1, '2026-12-25 22:36:16', NULL),
(96, 16, 'Florence', NULL, 1, '2026-12-25 22:36:16', NULL),
(97, 16, 'Genoa', NULL, 1, '2026-12-25 22:36:16', NULL),
(98, 16, 'Milan', 'ميلانو', 1, '2026-12-25 22:36:16', NULL),
(99, 16, 'Naples', NULL, 1, '2026-12-25 22:36:16', NULL),
(100, 16, 'Palermo', NULL, 1, '2026-12-25 22:36:16', NULL),
(101, 16, 'Rome', 'روما', 1, '2026-12-25 22:36:16', NULL),
(102, 16, 'Turin', NULL, 1, '2026-12-25 22:36:16', NULL),
(103, 16, 'Venice', NULL, 1, '2026-12-25 22:36:16', NULL),
(104, 17, 'Amman', 'عمّان', 1, '2026-12-25 22:36:16', NULL),
(105, 17, 'Aqaba', 'العقبة', 1, '2026-12-25 22:36:16', NULL),
(106, 17, 'Irbid', 'إربد', 1, '2026-12-25 22:36:16', NULL),
(107, 17, 'Madaba', NULL, 1, '2026-12-25 22:36:16', NULL),
(108, 17, 'Zarqa', 'الزرقاء', 1, '2026-12-25 22:36:16', NULL),
(109, 18, 'Fukuoka', NULL, 1, '2026-12-25 22:36:16', NULL),
(110, 18, 'Kobe', NULL, 1, '2026-12-25 22:36:16', NULL),
(111, 18, 'Kyoto', NULL, 1, '2026-12-25 22:36:16', NULL),
(112, 18, 'Nagoya', NULL, 1, '2026-12-25 22:36:16', NULL),
(113, 18, 'Osaka', 'أوساكا', 1, '2026-12-25 22:36:16', NULL),
(114, 18, 'Sapporo', NULL, 1, '2026-12-25 22:36:16', NULL),
(115, 18, 'Tokyo', 'طوكيو', 1, '2026-12-25 22:36:16', NULL),
(116, 18, 'Yokohama', NULL, 1, '2026-12-25 22:36:16', NULL),
(117, 19, 'Ahmadi', NULL, 1, '2026-12-25 22:36:16', NULL),
(118, 19, 'Hawalli', NULL, 1, '2026-12-25 22:36:16', NULL),
(119, 19, 'Kuwait City', 'مدينة الكويت', 1, '2026-12-25 22:36:16', NULL),
(120, 19, 'Salmiya', NULL, 1, '2026-12-25 22:36:16', NULL),
(121, 20, 'Beirut', 'بيروت', 1, '2026-12-25 22:36:16', NULL),
(122, 20, 'Byblos', NULL, 1, '2026-12-25 22:36:16', NULL),
(123, 20, 'Sidon', 'صيدا', 1, '2026-12-25 22:36:16', NULL),
(124, 20, 'Tripoli', 'طرابلس', 1, '2026-12-25 22:36:16', NULL),
(125, 20, 'Tyre', 'صور', 1, '2026-12-25 22:36:16', NULL),
(126, 20, 'Zahle', NULL, 1, '2026-12-25 22:36:16', NULL),
(127, 21, 'Ajdabiya', 'أجدابيا', 1, '2026-12-25 22:36:16', NULL),
(128, 21, 'Benghazi', 'بنغازي', 1, '2026-12-25 22:36:16', NULL),
(129, 21, 'Derna', 'درنة', 1, '2026-12-25 22:36:16', NULL),
(130, 21, 'Gharyan', 'غريان', 1, '2026-12-25 22:36:16', NULL),
(131, 21, 'Misrata', 'مصراتة', 1, '2026-12-25 22:36:16', NULL),
(132, 21, 'Sabha', 'سبها', 1, '2026-12-25 22:36:16', NULL),
(133, 21, 'Tobruk', 'طبرق', 1, '2026-12-25 22:36:16', NULL),
(134, 21, 'Tripoli', 'طرابلس', 1, '2026-12-25 22:36:16', NULL),
(135, 21, 'Zawiya', 'الزاوية', 1, '2026-12-25 22:36:16', NULL),
(136, 22, 'Agadir', 'أكادير', 1, '2026-12-25 22:36:16', NULL),
(137, 22, 'Fes', 'فاس', 1, '2026-12-25 22:36:16', NULL),
(138, 22, 'Rabat', 'الرباط', 1, '2026-12-25 22:36:16', NULL),
(139, 22, 'Tangier', 'طنجة', 1, '2026-12-25 22:36:16', NULL),
(140, 23, 'Valletta', NULL, 1, '2026-12-25 22:36:16', NULL),
(141, 24, 'Muscat', 'مسقط', 1, '2026-12-25 22:36:16', NULL),
(142, 24, 'Nizwa', NULL, 1, '2026-12-25 22:36:16', NULL),
(143, 24, 'Salalah', 'صلالة', 1, '2026-12-25 22:36:16', NULL),
(144, 24, 'Sohar', NULL, 1, '2026-12-25 22:36:16', NULL),
(145, 24, 'Sur', NULL, 1, '2026-12-25 22:36:16', NULL),
(146, 25, 'Baguio', NULL, 1, '2026-12-25 22:36:16', NULL),
(147, 25, 'Cebu City', 'مدينة سيبو', 1, '2026-12-25 22:36:16', NULL),
(148, 25, 'Davao City', 'مدينة دافاو', 1, '2026-12-25 22:36:16', NULL),
(149, 25, 'Iloilo City', NULL, 1, '2026-12-25 22:36:16', NULL),
(150, 25, 'Makati', NULL, 1, '2026-12-25 22:36:16', NULL),
(151, 25, 'Manila', 'مانيلا', 1, '2026-12-25 22:36:16', NULL),
(152, 25, 'Quezon City', 'مدينة كويزون', 1, '2026-12-25 22:36:16', NULL),
(153, 25, 'Taguig', NULL, 1, '2026-12-25 22:36:16', NULL),
(154, 26, 'Faisalabad', NULL, 1, '2026-12-25 22:36:16', NULL),
(155, 26, 'Islamabad', 'إسلام آباد', 1, '2026-12-25 22:36:16', NULL),
(156, 26, 'Karachi', 'كراتشي', 1, '2026-12-25 22:36:16', NULL),
(157, 26, 'Lahore', 'لاهور', 1, '2026-12-25 22:36:16', NULL),
(158, 26, 'Multan', NULL, 1, '2026-12-25 22:36:16', NULL),
(159, 26, 'Peshawar', NULL, 1, '2026-12-25 22:36:16', NULL),
(160, 26, 'Rawalpindi', NULL, 1, '2026-12-25 22:36:16', NULL),
(161, 27, 'Gdansk', NULL, 1, '2026-12-25 22:36:16', NULL),
(162, 27, 'Krakow', NULL, 1, '2026-12-25 22:36:16', NULL),
(163, 27, 'Lodz', NULL, 1, '2026-12-25 22:36:16', NULL),
(164, 27, 'Poznan', NULL, 1, '2026-12-25 22:36:16', NULL),
(165, 27, 'Szczecin', NULL, 1, '2026-12-25 22:36:16', NULL),
(166, 27, 'Warsaw', 'وارسو', 1, '2026-12-25 22:36:16', NULL),
(167, 27, 'Wroclaw', NULL, 1, '2026-12-25 22:36:16', NULL),
(168, 29, 'Braga', NULL, 1, '2026-12-25 22:36:16', NULL),
(169, 29, 'Coimbra', NULL, 1, '2026-12-25 22:36:16', NULL),
(170, 29, 'Faro', NULL, 1, '2026-12-25 22:36:16', NULL),
(171, 29, 'Lisbon', 'لشبونة', 1, '2026-12-25 22:36:16', NULL),
(172, 29, 'Porto', 'بورتو', 1, '2026-12-25 22:36:16', NULL),
(173, 29, 'Vila Nova de Gaia', NULL, 1, '2026-12-25 22:36:16', NULL),
(174, 30, 'Al Khor', NULL, 1, '2026-12-25 22:36:16', NULL),
(175, 30, 'Al Rayyan', NULL, 1, '2026-12-25 22:36:16', NULL),
(176, 30, 'Al Wakrah', NULL, 1, '2026-12-25 22:36:16', NULL),
(177, 30, 'Doha', 'الدوحة', 1, '2026-12-25 22:36:16', NULL),
(178, 31, 'Brasov', NULL, 1, '2026-12-25 22:36:16', NULL),
(179, 31, 'Bucharest', NULL, 1, '2026-12-25 22:36:16', NULL),
(180, 31, 'Cluj-Napoca', NULL, 1, '2026-12-25 22:36:16', NULL),
(181, 31, 'Constanta', NULL, 1, '2026-12-25 22:36:16', NULL),
(182, 31, 'Iasi', NULL, 1, '2026-12-25 22:36:16', NULL),
(183, 31, 'Timisoara', NULL, 1, '2026-12-25 22:36:16', NULL),
(184, 32, 'Abha', 'أبها', 1, '2026-12-25 22:36:16', NULL),
(185, 32, 'Dammam', 'الدمام', 1, '2026-12-25 22:36:16', NULL),
(186, 32, 'Jeddah', 'جدة', 1, '2026-12-25 22:36:16', NULL),
(187, 32, 'Khobar', 'الخبر', 1, '2026-12-25 22:36:16', NULL),
(188, 32, 'Mecca', 'مكة المكرمة', 1, '2026-12-25 22:36:16', NULL),
(189, 32, 'Medina', 'المدينة المنورة', 1, '2026-12-25 22:36:16', NULL),
(190, 32, 'Riyadh', 'الرياض', 1, '2026-12-25 22:36:16', NULL),
(191, 32, 'Tabuk', 'تبوك', 1, '2026-12-25 22:36:16', NULL),
(192, 32, 'Taif', 'الطائف', 1, '2026-12-25 22:36:16', NULL),
(193, 33, 'El Obeid', 'الأبيض', 1, '2026-12-25 22:36:16', NULL),
(194, 33, 'Kassala', 'كسلا', 1, '2026-12-25 22:36:16', NULL),
(195, 33, 'Khartoum', 'الخرطوم', 1, '2026-12-25 22:36:16', NULL),
(196, 33, 'Nyala', 'نيالا', 1, '2026-12-25 22:36:16', NULL),
(197, 33, 'Omdurman', 'أم درمان', 1, '2026-12-25 22:36:16', NULL),
(198, 33, 'Port Sudan', 'بورتسودان', 1, '2026-12-25 22:36:16', NULL),
(199, 34, 'Singapore', 'سنغافورة', 1, '2026-12-25 22:36:16', NULL),
(200, 35, 'Aleppo', 'حلب', 1, '2026-12-25 22:36:16', NULL),
(201, 35, 'Damascus', 'دمشق', 1, '2026-12-25 22:36:16', NULL),
(202, 35, 'Hama', NULL, 1, '2026-12-25 22:36:16', NULL),
(203, 35, 'Homs', 'حمص', 1, '2026-12-25 22:36:16', NULL),
(204, 35, 'Latakia', 'اللاذقية', 1, '2026-12-25 22:36:16', NULL),
(205, 35, 'Tartus', NULL, 1, '2026-12-25 22:36:16', NULL),
(206, 36, 'Bizerte', 'بنزرت', 1, '2026-12-25 22:36:16', NULL),
(207, 36, 'Gabes', 'قابس', 1, '2026-12-25 22:36:16', NULL),
(208, 36, 'Kairouan', 'القيروان', 1, '2026-12-25 22:36:16', NULL),
(209, 36, 'Monastir', 'المنستير', 1, '2026-12-25 22:36:16', NULL),
(210, 36, 'Sfax', 'صفاقس', 1, '2026-12-25 22:36:16', NULL),
(211, 36, 'Sousse', 'سوسة', 1, '2026-12-25 22:36:16', NULL),
(212, 36, 'Tunis', 'تونس', 1, '2026-12-25 22:36:16', NULL),
(213, 37, 'Adana', 'أضنة', 1, '2026-12-25 22:36:16', NULL),
(214, 37, 'Ankara', 'أنقرة', 1, '2026-12-25 22:36:16', NULL),
(215, 37, 'Antalya', 'أنطاليا', 1, '2026-12-25 22:36:16', NULL),
(216, 37, 'Bursa', 'بورصة', 1, '2026-12-25 22:36:16', NULL),
(217, 37, 'Gaziantep', 'غازي عنتاب', 1, '2026-12-25 22:36:16', NULL),
(218, 37, 'Istanbul', 'إسطنبول', 1, '2026-12-25 22:36:16', NULL),
(219, 37, 'Izmir', 'إزمير', 1, '2026-12-25 22:36:16', NULL),
(220, 37, 'Konya', 'قونية', 1, '2026-12-25 22:36:16', NULL),
(221, 37, 'Trabzon', NULL, 1, '2026-12-25 22:36:16', NULL),
(222, 38, 'Atlanta', NULL, 1, '2026-12-25 22:36:16', NULL),
(223, 38, 'Boston', NULL, 1, '2026-12-25 22:36:16', NULL),
(224, 38, 'Chicago', 'شيكاغو', 1, '2026-12-25 22:36:16', NULL),
(225, 38, 'Dallas', NULL, 1, '2026-12-25 22:36:16', NULL),
(226, 38, 'Houston', 'هيوستن', 1, '2026-12-25 22:36:16', NULL),
(227, 38, 'Los Angeles', 'لوس أنجلوس', 1, '2026-12-25 22:36:16', NULL),
(228, 38, 'Miami', NULL, 1, '2026-12-25 22:36:16', NULL),
(229, 38, 'New York', 'نيويورك', 1, '2026-12-25 22:36:16', NULL),
(230, 38, 'Philadelphia', NULL, 1, '2026-12-25 22:36:16', NULL),
(231, 38, 'Phoenix', NULL, 1, '2026-12-25 22:36:16', NULL),
(232, 38, 'San Antonio', NULL, 1, '2026-12-25 22:36:16', NULL),
(233, 38, 'San Diego', NULL, 1, '2026-12-25 22:36:16', NULL),
(234, 38, 'San Francisco', NULL, 1, '2026-12-25 22:36:16', NULL),
(235, 38, 'San Jose', NULL, 1, '2026-12-25 22:36:16', NULL),
(236, 38, 'Seattle', NULL, 1, '2026-12-25 22:36:16', NULL),
(237, 38, 'Washington D.C.', NULL, 1, '2026-12-25 22:36:16', NULL),
(238, 39, 'Aden', 'عدن', 1, '2026-12-25 22:36:16', NULL),
(239, 39, 'Hodeidah', NULL, 1, '2026-12-25 22:36:16', NULL),
(240, 39, 'Ibb', NULL, 1, '2026-12-25 22:36:16', NULL),
(241, 39, 'Mukalla', NULL, 1, '2026-12-25 22:36:16', NULL),
(242, 39, 'Sana\'a', 'صنعاء', 1, '2026-12-25 22:36:16', NULL),
(243, 39, 'Taiz', NULL, 1, '2026-12-25 22:36:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `country_id` int(11) NOT NULL,
  `country_name` varchar(150) NOT NULL,
  `country_name_ar` varchar(150) DEFAULT NULL,
  `country_code` char(2) NOT NULL,
  `phone_code` varchar(10) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`country_id`, `country_name`, `country_name_ar`, `country_code`, `phone_code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'United Arab Emirates', 'الإمارات العربية المتحدة', 'AE', '+971', 1, '2026-12-25 22:35:00', NULL),
(2, 'Afghanistan', 'أفغانستان', 'AF', '+93', 1, '2026-12-25 22:35:00', NULL),
(3, 'Canada', 'كندا', 'CA', '+1', 1, '2026-12-25 22:35:00', NULL),
(4, 'Cyprus', 'قبرص', 'CY', '+357', 1, '2026-12-25 22:35:00', NULL),
(5, 'Germany', 'ألمانيا', 'DE', '+49', 1, '2026-12-25 22:35:00', NULL),
(6, 'Algeria', 'الجزائر', 'DZ', '+213', 1, '2026-12-25 22:35:00', NULL),
(7, 'Egypt', 'مصر', 'EG', '+20', 1, '2026-12-25 22:35:00', NULL),
(8, 'Spain', 'إسبانيا', 'ES', '+34', 1, '2026-12-25 22:35:00', NULL),
(9, 'France', 'فرنسا', 'FR', '+33', 1, '2026-12-25 22:35:00', NULL),
(10, 'United Kingdom', 'المملكة المتحدة', 'GB', NULL, 1, '2026-12-25 22:35:00', NULL),
(11, 'Greece', 'اليونان', 'GR', '+30', 1, '2026-12-25 22:35:00', NULL),
(12, 'Indonesia', 'إندونيسيا', 'ID', '+62', 1, '2026-12-25 22:35:00', NULL),
(13, 'Ireland', 'أيرلندا', 'IE', '+353', 1, '2026-12-25 22:35:00', NULL),
(14, 'Iraq', 'العراق', 'IQ', '+964', 1, '2026-12-25 22:35:00', NULL),
(15, 'Iran', 'إيران', 'IR', '+98', 1, '2026-12-25 22:35:00', NULL),
(16, 'Italy', 'إيطاليا', 'IT', '+39', 1, '2026-12-25 22:35:00', NULL),
(17, 'Jordan', 'الأردن', 'JO', '+962', 1, '2026-12-25 22:35:00', NULL),
(18, 'Japan', 'اليابان', 'JP', '+81', 1, '2026-12-25 22:35:00', NULL),
(19, 'Kuwait', 'الكويت', 'KW', '+965', 1, '2026-12-25 22:35:00', NULL),
(20, 'Lebanon', 'لبنان', 'LB', '+961', 1, '2026-12-25 22:35:00', NULL),
(21, 'Libya', 'ليبيا', 'LY', '+218', 1, '2026-12-25 22:35:00', NULL),
(22, 'Morocco', 'المغرب', 'MA', '+212', 1, '2026-12-25 22:35:00', NULL),
(23, 'Malta', 'مالطا', 'MT', '+356', 1, '2026-12-25 22:35:00', NULL),
(24, 'Oman', 'عُمان', 'OM', '+968', 1, '2026-12-25 22:35:00', NULL),
(25, 'Philippines', 'الفلبين', 'PH', '+63', 1, '2026-12-25 22:35:00', NULL),
(26, 'Pakistan', 'باكستان', 'PK', '+92', 1, '2026-12-25 22:35:00', NULL),
(27, 'Poland', 'بولندا', 'PL', '+48', 1, '2026-12-25 22:35:00', NULL),
(28, 'Palestine', 'فلسطين', 'PS', NULL, 1, '2026-12-25 22:35:00', NULL),
(29, 'Portugal', 'البرتغال', 'PT', '+351', 1, '2026-12-25 22:35:00', NULL),
(30, 'Qatar', 'قطر', 'QA', '+974', 1, '2026-12-25 22:35:00', NULL),
(31, 'Romania', 'رومانيا', 'RO', '+40', 1, '2026-12-25 22:35:00', NULL),
(32, 'Saudi Arabia', 'المملكة العربية السعودية', 'SA', '+966', 1, '2026-12-25 22:35:00', NULL),
(33, 'Sudan', 'السودان', 'SD', '+249', 1, '2026-12-25 22:35:00', NULL),
(34, 'Singapore', 'سنغافورة', 'SG', '+65', 1, '2026-12-25 22:35:00', NULL),
(35, 'Syria', 'سوريا', 'SY', '+963', 1, '2026-12-25 22:35:00', NULL),
(36, 'Tunisia', 'تونس', 'TN', '+216', 1, '2026-12-25 22:35:00', NULL),
(37, 'Türkiye', 'تركيا', 'TR', '+90', 1, '2026-12-25 22:35:00', NULL),
(38, 'United States', 'الولايات المتحدة', 'US', '+1', 1, '2026-12-25 22:35:00', NULL),
(39, 'Yemen', 'اليمن', 'YE', '+967', 1, '2026-12-25 22:35:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `course_categories`
--

CREATE TABLE `course_categories` (
  `course_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `currency_id` int(11) NOT NULL,
  `currency_code` varchar(10) NOT NULL,
  `currency_name` varchar(100) NOT NULL,
  `currency_name_ar` varchar(100) DEFAULT NULL,
  `currency_symbol` varchar(10) DEFAULT NULL,
  `decimal_places` tinyint(4) NOT NULL DEFAULT 2,
  `is_base_currency` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`currency_id`, `currency_code`, `currency_name`, `currency_name_ar`, `currency_symbol`, `decimal_places`, `is_base_currency`, `is_active`) VALUES
(1, 'USD', 'US Dollar', 'دولار امريكي', '$', 2, 0, 1),
(2, 'LYD', 'Libyan Dinar', 'دينار ليبي', 'LD', 2, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_name_ar` varchar(255) DEFAULT NULL,
  `customer_code` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `customer_name`, `customer_name_ar`, `customer_code`, `address`, `telephone`, `email`, `website`, `is_active`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'test customer', 'عميل تجريبي', 'TC-01', 'some where address', '09188887776', 'tc@mail.com', 'eample.com', 1, NULL, '2026-12-24 12:10:23', '2026-12-24 15:56:22'),
(2, 'Libyan Oil Technology Company', 'شركة التقنية النفطية الليبية', 'CUST-LY-001', 'Tripoli Industrial Zone, Tripoli, Libya', '+218-21-444-1200', 'info@lotc.ly', 'https://www.lotc.ly', 1, 'Major client in the oil & gas sector. Prefers Arabic communication for official documents.', '2026-12-25 10:41:13', NULL),
(3, 'National Bank of Tunisia', 'البنك الوطني التونسي', 'CUST-TN-001', 'Avenue Habib Bourguiba, Tunis 1000, Tunisia', '+216-71-340-000', 'contact@bnt.tn', 'https://www.bnt.tn', 1, 'Corporate training partner. Requires formal contracts in both Arabic and French.', '2026-12-25 10:41:13', NULL),
(4, 'Algerian Energy Solutions', 'حلول الطاقة الجزائرية', 'CUST-DZ-001', 'Rue Didouche Mourad, Algiers 16000, Algeria', '+213-21-63-45-78', 'info@aes.dz', 'https://www.aes.dz', 1, 'Focuses on renewable energy projects. Active training programs for engineers.', '2026-12-25 10:41:13', NULL),
(5, 'Egyptian Telecom Services', 'خدمات الاتصالات المصرية', 'CUST-EG-001', 'Smart Village, KM 28 Cairo-Alexandria Desert Road, Giza, Egypt', '+20-2-3535-1000', 'training@ets.com.eg', 'https://www.ets.com.eg', 1, 'Large corporate client. Regular soft skills and technical training requests.', '2026-12-25 10:41:13', NULL),
(6, 'Misurata Steel Company', 'شركة مصراتة للصلب', 'CUST-LY-002', 'Misurata Industrial Complex, Misurata, Libya', '+218-51-261-0800', 'hr@misuratasteel.ly', 'https://www.misuratasteel.ly', 1, 'Industrial client. Interested in safety and leadership development programs.', '2026-12-25 10:41:13', NULL),
(7, 'Tunisian Tourism Authority', 'الهيئة التونسية للسياحة', 'CUST-TN-002', '1 Avenue Mohamed V, Tunis 1002, Tunisia', '+216-71-341-077', 'formation@ontt.tn', 'https://www.tourisme.gov.tn', 1, 'Government-related entity. Requests customer service and hospitality training.', '2026-12-25 10:41:13', NULL),
(8, 'Sonatrach Training Center', 'مركز سوناطراك للتدريب', 'CUST-DZ-002', 'Hydra, Algiers, Algeria', '+213-21-54-70-00', 'formation@sonatrach.dz', 'https://www.sonatrach.dz', 1, 'State-owned energy company. High volume of technical and HSE training needs.', '2026-12-25 10:41:13', NULL),
(9, 'Cairo Pharmaceutical Industries', 'صناعات الأدوية بالقاهرة', 'CUST-EG-002', '6th of October City, Industrial Zone A1, Giza, Egypt', '+20-2-3833-4500', 'hr@cpi.com.eg', 'https://www.cpi.com.eg', 1, 'Pharmaceutical manufacturer. Focus on compliance, quality, and soft skills training.', '2026-12-25 10:41:13', NULL),
(10, 'Benghazi Logistics Group', 'مجموعة بنغازي للخدمات اللوجستية', 'CUST-LY-003', 'Port of Benghazi Area, Benghazi, Libya', '+218-61-909-2200', 'ops@blg.ly', NULL, 1, 'Logistics and freight company. Prefers on-site training sessions.', '2026-12-25 10:41:13', NULL),
(11, 'Sfax Business Center', 'مركز صفاقس للأعمال', 'CUST-TN-003', 'Avenue de la République, Sfax 3000, Tunisia', '+216-74-228-500', 'contact@sbc.tn', 'https://www.sbc.tn', 1, 'SME support organization. Frequently books group courses for member companies.', '2026-12-25 10:41:13', NULL),
(12, 'Oran Petroleum Services', 'خدمات البترول بوهران', 'CUST-DZ-003', 'Zone Industrielle d\'Arzew, Oran, Algeria', '+213-41-47-21-50', 'info@ops.dz', NULL, 0, 'Currently inactive. Previous training contracts completed in 2024.', '2026-12-25 10:41:13', NULL),
(13, 'Alexandria Maritime Academy', 'أكاديمية الإسكندرية البحرية', 'CUST-EG-003', 'Abu Qir, Alexandria, Egypt', '+20-3-562-1400', 'training@ama.edu.eg', 'https://www.ama.edu.eg', 1, 'Educational institution. Regular requests for leadership and communication courses.', '2026-12-25 10:41:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_contacts`
--

CREATE TABLE `customer_contacts` (
  `contact_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `full_name_ar` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `position_ar` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `department_ar` varchar(255) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `customer_contacts`
--

INSERT INTO `customer_contacts` (`contact_id`, `customer_id`, `full_name`, `full_name_ar`, `position`, `position_ar`, `department`, `department_ar`, `telephone`, `mobile`, `email`, `is_primary`, `is_active`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ali customer 1', 'علي العميل 1', 'manager', 'مدير', 'operations', 'العمليات', '+218967873542', '+21890000254', 'ali@customer1.com', 1, 1, NULL, '2026-12-24 16:00:26', NULL),
(2, 1, 'Ahmed El-Mabrouk', 'أحمد المبروك', 'Training Manager', 'مدير التدريب', 'Human Resources', 'الموارد البشرية', '+218-21-444-1210', '+218-91-321-4567', 'a.elmabrouk@lotc.ly', 1, 1, 'Primary contact for all training requests.', '2026-12-25 10:46:08', NULL),
(3, 1, 'Fatima Al-Zawi', 'فاطمة الزاوي', 'HR Coordinator', 'منسقة الموارد البشرية', 'Human Resources', 'الموارد البشرية', '+218-21-444-1215', '+218-92-765-4321', 'f.alzawi@lotc.ly', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(4, 2, 'Sami Ben Ammar', 'سامي بن عمار', 'Head of Learning & Development', 'رئيس التعلم والتطوير', 'Human Resources', 'الموارد البشرية', '+216-71-340-120', '+216-98-765-432', 's.benammar@bnt.tn', 1, 1, 'Prefers formal communication and dual-language materials.', '2026-12-25 10:46:08', NULL),
(5, 2, 'Leila Trabelsi', 'ليلى الطرابلسي', 'Training Officer', 'مسؤولة التدريب', 'Human Resources', 'الموارد البشرية', '+216-71-340-125', '+216-22-345-678', 'l.trabelsi@bnt.tn', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(6, 3, 'Karim Bouaziz', 'كريم بوعزيز', 'HR Director', 'مدير الموارد البشرية', 'Human Resources', 'الموارد البشرية', '+213-21-63-45-80', '+213-661-234-567', 'k.bouaziz@aes.dz', 1, 1, 'Main decision maker for training contracts.', '2026-12-25 10:46:08', NULL),
(7, 3, 'Amina Cherif', 'أمينة شريف', 'Learning Specialist', 'أخصائية التعلم', 'Training Department', 'قسم التدريب', '+213-21-63-45-85', '+213-555-987-654', 'a.cherif@aes.dz', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(8, 4, 'Mohamed Hassan', 'محمد حسن', 'Corporate Training Manager', 'مدير التدريب المؤسسي', 'Learning & Development', 'التعلم والتطوير', '+20-2-3535-1100', '+20-100-123-4567', 'm.hassan@ets.com.eg', 1, 1, 'Primary contact. Handles large group bookings.', '2026-12-25 10:46:08', NULL),
(9, 4, 'Nour El-Din', 'نور الدين', 'Training Coordinator', 'منسق التدريب', 'Learning & Development', 'التعلم والتطوير', '+20-2-3535-1115', '+20-122-987-6543', 'n.eldin@ets.com.eg', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(10, 4, 'Sara Abdelrahman', 'سارة عبد الرحمن', 'HR Business Partner', 'شريك أعمال الموارد البشرية', 'Human Resources', 'الموارد البشرية', '+20-2-3535-1120', '+20-111-555-7890', 's.abdelrahman@ets.com.eg', 0, 1, 'Involved in leadership development programs.', '2026-12-25 10:46:08', NULL),
(11, 5, 'Omar Al-Gaddafi', 'عمر القذافي', 'Safety & Training Manager', 'مدير السلامة والتدريب', 'HSE Department', 'قسم الصحة والسلامة والبيئة', '+218-51-261-0810', '+218-91-876-5432', 'o.algaddafi@misuratasteel.ly', 1, 1, 'Focuses on safety and technical training.', '2026-12-25 10:46:08', NULL),
(12, 5, 'Huda Mansour', 'هدى منصور', 'HR Officer', 'موظفة موارد بشرية', 'Human Resources', 'الموارد البشرية', '+218-51-261-0820', '+218-92-234-5678', 'h.mansour@misuratasteel.ly', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(13, 6, 'Youssef Khelifi', 'يوسف خليفي', 'Director of Training', 'مدير التدريب', 'Human Resources', 'الموارد البشرية', '+216-71-341-100', '+216-98-112-233', 'y.khelifi@ontt.tn', 1, 1, 'Requests hospitality and customer service courses frequently.', '2026-12-25 10:46:08', NULL),
(14, 6, 'Amira Ben Salah', 'أميرة بن صالح', 'Training Coordinator', 'منسقة التدريب', 'Training Unit', 'وحدة التدريب', '+216-71-341-110', '+216-22-445-566', 'a.bensalah@ontt.tn', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(15, 7, 'Rachid Benali', 'رشيد بن علي', 'Center Director', 'مدير المركز', 'Training Center', 'مركز التدريب', '+213-21-54-70-10', '+213-661-112-233', 'r.benali@sonatrach.dz', 1, 1, 'Key decision maker for large technical training programs.', '2026-12-25 10:46:08', NULL),
(16, 7, 'Nadia Hamidi', 'نادية حميدي', 'Program Manager', 'مديرة البرامج', 'Training Center', 'مركز التدريب', '+213-21-54-70-20', '+213-555-334-455', 'n.hamidi@sonatrach.dz', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(17, 7, 'Farid Meziane', 'فريد مزيان', 'Technical Training Supervisor', 'مشرف التدريب التقني', 'Technical Training', 'التدريب التقني', '+213-21-54-70-25', '+213-770-998-877', 'f.meziane@sonatrach.dz', 0, 1, 'Handles HSE and technical course coordination.', '2026-12-25 10:46:08', NULL),
(18, 8, 'Hesham Fouad', 'هشام فؤاد', 'Learning & Development Manager', 'مدير التعلم والتطوير', 'Human Resources', 'الموارد البشرية', '+20-2-3833-4510', '+20-100-987-6543', 'h.fouad@cpi.com.eg', 1, 1, 'Primary contact for compliance and soft skills training.', '2026-12-25 10:46:08', NULL),
(19, 8, 'Mona El-Sayed', 'منى السيد', 'Training Specialist', 'أخصائية تدريب', 'Learning & Development', 'التعلم والتطوير', '+20-2-3833-4520', '+20-122-345-6789', 'm.elsayed@cpi.com.eg', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(20, 9, 'Khaled Al-Werfalli', 'خالد الورفلي', 'Operations Manager', 'مدير العمليات', 'Operations', 'العمليات', '+218-61-909-2210', '+218-91-543-2109', 'k.alwerfalli@blg.ly', 1, 1, 'Prefers on-site training sessions in Benghazi.', '2026-12-25 10:46:08', NULL),
(21, 9, 'Salma El-Hassi', 'سلمى الحاسي', 'HR Coordinator', 'منسقة الموارد البشرية', 'Human Resources', 'الموارد البشرية', '+218-61-909-2220', '+218-92-678-9012', 's.elhassi@blg.ly', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(22, 10, 'Mehdi Gharbi', 'مهدي الغربي', 'Director', 'المدير', 'Management', 'الإدارة', '+216-74-228-510', '+216-98-776-655', 'm.gharbi@sbc.tn', 1, 1, 'Coordinates training for member SMEs.', '2026-12-25 10:46:08', NULL),
(23, 10, 'Ines Bouazizi', 'إيناس بوعزيزي', 'Program Coordinator', 'منسقة البرامج', 'Programs', 'البرامج', '+216-74-228-520', '+216-22-334-455', 'i.bouazizi@sbc.tn', 0, 1, NULL, '2026-12-25 10:46:08', NULL),
(24, 11, 'Abdelkader Moulay', 'عبد القادر مولاي', 'Former HR Manager', 'مدير الموارد البشرية السابق', 'Human Resources', 'الموارد البشرية', '+213-41-47-21-60', '+213-661-445-566', 'a.moulay@ops.dz', 1, 0, 'Contact is inactive because the customer account is currently inactive.', '2026-12-25 10:46:08', NULL),
(25, 12, 'Captain Tarek Mahmoud', 'الكابتن طارق محمود', 'Dean of Training', 'عميد التدريب', 'Academic Affairs', 'الشؤون الأكاديمية', '+20-3-562-1410', '+20-100-222-3333', 't.mahmoud@ama.edu.eg', 1, 1, 'Main contact for leadership and communication courses.', '2026-12-25 10:46:08', NULL),
(26, 12, 'Dr. Rania Kamal', 'د. رانيا كمال', 'Training Programs Coordinator', 'منسقة برامج التدريب', 'Training Department', 'قسم التدريب', '+20-3-562-1420', '+20-122-444-5555', 'r.kamal@ama.edu.eg', 0, 1, NULL, '2026-12-25 10:46:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_payments`
--

CREATE TABLE `customer_payments` (
  `payment_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `participant_id` int(11) DEFAULT NULL,
  `receipt_number` varchar(100) NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'USD',
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'RECEIVED',
  `notes` text DEFAULT NULL,
  `received_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `event_instructors`
--

CREATE TABLE `event_instructors` (
  `event_instructor_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `role` varchar(100) DEFAULT NULL,
  `agreed_daily_rate` decimal(12,2) NOT NULL,
  `agreed_days` decimal(8,2) NOT NULL,
  `total_agreed_amount` decimal(12,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'USD',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exchange_rates`
--

CREATE TABLE `exchange_rates` (
  `exchange_rate_id` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `rate_date` date NOT NULL,
  `rate_to_usd` decimal(18,8) NOT NULL,
  `rate_source` varchar(100) DEFAULT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(11) NOT NULL,
  `expense_number` varchar(50) NOT NULL,
  `expense_category_id` int(11) NOT NULL,
  `expense_date` date NOT NULL,
  `description` varchar(500) NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `exchange_rate_to_usd` decimal(18,8) NOT NULL DEFAULT 1.00000000,
  `amount_usd` decimal(14,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `paid_to` varchar(255) DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `expense_category_id` int(11) NOT NULL,
  `category_name` varchar(150) NOT NULL,
  `category_name_ar` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `income_categories`
--

CREATE TABLE `income_categories` (
  `income_category_id` int(11) NOT NULL,
  `category_name` varchar(150) NOT NULL,
  `category_name_ar` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `instructor_code` varchar(50) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `full_name_ar` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `nationality_id` int(11) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `bio_ar` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_agreements`
--

CREATE TABLE `instructor_agreements` (
  `instructor_agreement_id` int(11) NOT NULL,
  `event_instructor_id` int(11) NOT NULL,
  `agreement_number` varchar(100) NOT NULL,
  `agreement_date` date NOT NULL,
  `language_code` varchar(10) NOT NULL DEFAULT 'EN',
  `agreement_content` longtext DEFAULT NULL,
  `agreement_file` varchar(255) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'DRAFT',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_courses`
--

CREATE TABLE `instructor_courses` (
  `instructor_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_experience`
--

CREATE TABLE `instructor_experience` (
  `experience_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `organization_name` varchar(255) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_payments`
--

CREATE TABLE `instructor_payments` (
  `instructor_payment_id` int(11) NOT NULL,
  `event_instructor_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'USD',
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `paid_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_qualifications`
--

CREATE TABLE `instructor_qualifications` (
  `instructor_qualification_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `major` varchar(255) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `graduation_year` year(4) DEFAULT NULL,
  `certificate_file` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_specializations`
--

CREATE TABLE `instructor_specializations` (
  `instructor_id` int(11) NOT NULL,
  `specialization_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `invoice_id` int(11) NOT NULL,
  `invoice_number` varchar(100) NOT NULL,
  `group_id` int(11) DEFAULT NULL,
  `enrollment_id` int(11) DEFAULT NULL,
  `invoice_scope` enum('GROUP','PARTICIPANT') NOT NULL DEFAULT 'GROUP',
  `invoice_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `currency_code` varchar(10) NOT NULL DEFAULT 'USD',
  `status` varchar(30) NOT NULL DEFAULT 'DRAFT',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_payments`
--

CREATE TABLE `invoice_payments` (
  `payment_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'USD',
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `received_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nationalities`
--

CREATE TABLE `nationalities` (
  `nationality_id` int(11) NOT NULL,
  `country_id` int(11) DEFAULT NULL,
  `nationality_name` varchar(100) NOT NULL,
  `nationality_name_ar` varchar(100) DEFAULT NULL,
  `country_code` char(2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nationalities`
--

INSERT INTO `nationalities` (`nationality_id`, `country_id`, `nationality_name`, `nationality_name_ar`, `country_code`, `is_active`, `created_at`) VALUES
(1, NULL, 'Libyan', 'ليبي', 'LY', 1, '2026-12-25 22:13:41'),
(2, NULL, 'Egyptian', 'مصري', 'EG', 1, '2026-12-25 22:13:41'),
(3, NULL, 'Syrian', 'سوري', 'SY', 1, '2026-12-25 22:13:41'),
(4, NULL, 'Tunisian', 'تونسي', 'TN', 1, '2026-12-25 22:13:41'),
(5, NULL, 'Algerian', 'جزائري', 'DZ', 1, '2026-12-25 22:13:41'),
(6, NULL, 'Sudanese', 'سوداني', 'SD', 1, '2026-12-25 22:13:41'),
(7, NULL, 'Moroccan', 'مغربي', 'MA', 1, '2026-12-25 22:13:41'),
(8, NULL, 'Filipino', 'فلبيني', 'PH', 1, '2026-12-25 22:13:41'),
(9, NULL, 'Turkish', 'تركي', 'TR', 1, '2026-12-25 22:13:41');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `order_type_id` int(11) NOT NULL,
  `order_status_id` int(11) NOT NULL,
  `request_date` date NOT NULL,
  `source` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `request_details` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_number`, `customer_id`, `contact_id`, `order_type_id`, `order_status_id`, `request_date`, `source`, `subject`, `request_details`, `assigned_to`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'ORD-26-0001', NULL, NULL, 1, 1, '2026-12-24', 'email', 'ADVANCED EXCEL', 'ADVANCED EXCEL ADVANCED EXCEL', 4, 'some notes ...............', 1, '2026-12-24 11:58:05', NULL),
(2, 'ORD-26-0002', 1, 1, 1, 1, '2026-12-24', NULL, NULL, NULL, NULL, NULL, 1, '2026-12-24 16:01:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_statuses`
--

CREATE TABLE `order_statuses` (
  `order_status_id` int(11) NOT NULL,
  `status_name` varchar(100) NOT NULL,
  `status_name_ar` varchar(100) DEFAULT NULL,
  `status_code` varchar(50) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_statuses`
--

INSERT INTO `order_statuses` (`order_status_id`, `status_name`, `status_name_ar`, `status_code`, `sort_order`, `is_active`) VALUES
(1, 'NEW', 'جديد', 'NEW', 1, 1),
(2, 'IN PROGRESS', 'قيد التنفيذ', 'IN_PROGRESS', 2, 1),
(3, 'PENDING', 'قيد الانتظار', 'PENDING', 3, 1),
(4, 'COMPLETED', 'مكتمل', 'COMPLETED', 4, 1),
(5, 'CANCELLED', 'ملغي', 'CANCELLED', 5, 1),
(6, 'CLOSED', 'مغلق', 'CLOSED', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_types`
--

CREATE TABLE `order_types` (
  `order_type_id` int(11) NOT NULL,
  `order_type_name` varchar(100) NOT NULL,
  `order_type_name_ar` varchar(100) DEFAULT NULL,
  `type_code` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_types`
--

INSERT INTO `order_types` (`order_type_id`, `order_type_name`, `order_type_name_ar`, `type_code`, `is_active`) VALUES
(1, 'QUOTATION', 'عرض سعر', 'QUOTATION', 1),
(2, 'LOGISTICS', 'الخدمات اللوجستية', 'LOGISTICS', 1),
(3, 'TRAINING INFORMATION', 'معلومات تدريبية', 'TRAINING_INFO', 1),
(4, 'ENQUIRY', 'استفسار', 'ENQUIRY', 1),
(5, 'CONSULTING', 'استشارات', 'CONSULTING', 1),
(6, 'OTHER SERVICES', 'خدمات أخرى', 'OTHER_SERVICES', 1),
(7, 'INTERNAL WORK', 'عمل داخلي', 'INTERNAL_WORK', 1);

-- --------------------------------------------------------

--
-- Table structure for table `other_income`
--

CREATE TABLE `other_income` (
  `income_id` int(11) NOT NULL,
  `income_number` varchar(50) NOT NULL,
  `income_category_id` int(11) NOT NULL,
  `income_date` date NOT NULL,
  `description` varchar(500) NOT NULL,
  `received_from` varchar(255) DEFAULT NULL,
  `amount` decimal(14,2) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `exchange_rate_to_usd` decimal(18,8) NOT NULL DEFAULT 1.00000000,
  `amount_usd` decimal(14,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `received_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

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
-- Dumping data for table `participant_enrollments`
--

INSERT INTO `participant_enrollments` (`enrollment_id`, `participant_id`, `event_id`, `group_id`, `employee_number`, `position`, `department`, `enrollment_date`, `agreed_fee`, `currency_code`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, NULL, NULL, NULL, '2026-12-26', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:08:40', NULL),
(2, 1, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', 'Re-enrolled on 2026-12-29', '2026-12-26 17:08:40', '2026-12-29 11:24:47'),
(3, 4, 1, 1, NULL, NULL, NULL, '2026-12-26', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:08:40', NULL),
(4, 5, 1, 1, NULL, NULL, NULL, '2026-12-26', 1650.00, 'USD', 'WITHDRAWN', NULL, '2026-12-26 17:08:40', '2026-12-29 11:12:25'),
(5, 6, 1, 1, NULL, NULL, NULL, '2026-12-26', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:08:40', NULL),
(6, 7, 1, 1, NULL, NULL, NULL, '2026-12-26', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:08:40', NULL),
(7, 8, 2, 2, NULL, NULL, NULL, '2026-12-26', 500.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:25:04', NULL),
(8, 9, 2, 2, NULL, NULL, NULL, '2026-12-26', 500.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:25:04', NULL),
(9, 10, 2, 2, NULL, NULL, NULL, '2026-12-26', 500.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:25:04', NULL),
(10, 11, 1, 1, NULL, NULL, NULL, '2026-12-26', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-26 17:46:30', NULL),
(11, 12, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', 'Re-enrolled on 2026-12-29', '2026-12-26 19:41:57', '2026-12-29 11:25:32'),
(12, 13, 1, 1, NULL, NULL, NULL, '2026-12-26', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-26 19:42:36', NULL),
(13, 14, 1, 1, 'AM-1987', 'Journalist', 'Media', '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 08:17:02', NULL),
(14, 15, 1, 1, NULL, NULL, NULL, '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 12:01:13', NULL),
(15, 16, 1, 1, NULL, NULL, NULL, '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 12:22:02', NULL),
(16, 12, 2, 2, NULL, NULL, NULL, '2026-12-27', 500.00, 'USD', 'ENROLLED', NULL, '2026-12-27 12:29:09', NULL),
(17, 16, 2, 2, NULL, NULL, NULL, '2026-12-27', 500.00, 'USD', 'ENROLLED', NULL, '2026-12-27 12:34:15', NULL),
(20, 19, 2, 2, NULL, NULL, NULL, '2026-12-27', 500.00, 'USD', 'ENROLLED', NULL, '2026-12-27 12:40:27', NULL),
(21, 20, 2, 2, NULL, NULL, NULL, '2026-12-27', 500.00, 'USD', 'ENROLLED', NULL, '2026-12-27 12:40:27', NULL),
(25, 24, 1, 1, NULL, NULL, NULL, '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 13:28:51', NULL),
(26, 25, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', 'Re-enrolled on 2026-12-29', '2026-12-27 13:32:48', '2026-12-29 13:09:46'),
(27, 26, 1, 1, NULL, NULL, NULL, '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 13:42:18', NULL),
(28, 27, 1, 1, NULL, NULL, NULL, '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 13:43:38', NULL),
(29, 28, 1, 1, NULL, NULL, NULL, '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 18:15:50', NULL),
(30, 29, 1, 1, NULL, NULL, NULL, '2026-12-27', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-27 18:31:09', NULL),
(31, 31, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 13:11:27', NULL),
(32, 32, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 13:24:15', NULL),
(33, 33, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 13:25:51', NULL),
(34, 38, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 15:13:11', NULL),
(35, 39, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 15:13:11', NULL),
(36, 40, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 15:13:11', NULL),
(37, 41, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 15:13:58', NULL),
(38, 42, 1, 1, NULL, NULL, NULL, '2026-12-29', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-29 15:13:58', NULL),
(39, 43, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 18:00:29', NULL),
(40, 44, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 18:00:29', NULL),
(41, 45, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 18:02:46', NULL),
(42, 46, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 18:02:46', NULL),
(43, 47, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 18:04:43', NULL),
(44, 48, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 18:16:53', NULL),
(45, 49, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 18:18:16', NULL),
(46, 50, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 19:54:36', NULL),
(47, 51, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 19:55:32', NULL),
(48, 52, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 19:58:39', NULL),
(49, 53, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 19:59:50', NULL),
(50, 54, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:11:31', NULL),
(51, 55, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:12:20', NULL),
(52, 56, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:13:14', NULL),
(53, 57, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:25:55', NULL),
(54, 58, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:26:49', NULL),
(55, 59, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:27:57', NULL),
(56, 60, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:28:49', NULL),
(57, 61, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:30:20', NULL),
(58, 62, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 20:34:44', NULL),
(59, 63, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 21:41:34', NULL),
(60, 64, 2, 3, NULL, NULL, NULL, '2026-12-29', 500.00, 'LYD', 'ENROLLED', NULL, '2026-12-29 21:51:34', NULL),
(61, 68, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 08:40:08', NULL),
(62, 69, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 08:45:05', NULL),
(63, 70, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 12:03:54', NULL),
(64, 71, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 18:07:22', NULL),
(65, 67, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 18:09:18', NULL),
(66, 72, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 18:11:15', NULL),
(67, 73, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 18:11:15', NULL),
(68, 74, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 19:01:31', NULL),
(69, 75, 1, 1, NULL, NULL, NULL, '2026-12-30', 1650.00, 'USD', 'ENROLLED', NULL, '2026-12-30 19:15:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `payment_allocations`
--

CREATE TABLE `payment_allocations` (
  `allocation_id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `allocated_amount` decimal(12,2) NOT NULL,
  `allocated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `quotation_id` int(11) NOT NULL,
  `quotation_number` varchar(50) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `quotation_date` date NOT NULL,
  `quotation_status_id` int(11) NOT NULL,
  `valid_until` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotations`
--

INSERT INTO `quotations` (`quotation_id`, `quotation_number`, `order_id`, `customer_id`, `contact_id`, `quotation_date`, `quotation_status_id`, `valid_until`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'QUO-26-0001', NULL, 2, 4, '2026-12-25', 1, '2027-03-25', 'بعض الملاحظات عن العرض والزبون', 1, '2026-12-25 10:52:35', NULL),
(2, 'QUO-26-0002', NULL, 6, 13, '2026-12-25', 1, '2027-03-25', 'بعض الملاحظات توضع هنا', 1, '2026-12-25 10:53:56', NULL),
(3, 'QUO-26-0003', NULL, 1, 1, '2026-12-25', 4, '2027-06-25', NULL, 1, '2026-12-25 10:58:47', '2026-12-25 18:45:03');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_acceptances`
--

CREATE TABLE `quotation_acceptances` (
  `acceptance_id` int(11) NOT NULL,
  `quotation_id` int(11) NOT NULL,
  `acceptance_date` date NOT NULL,
  `acceptance_channel` enum('MANUAL','PORTAL') NOT NULL DEFAULT 'MANUAL',
  `acceptance_method` enum('EMAIL','SIGNED_DOCUMENT','PURCHASE_ORDER','PORTAL','OTHER') NOT NULL DEFAULT 'EMAIL',
  `customer_reference` varchar(100) DEFAULT NULL,
  `accepted_by_name` varchar(255) DEFAULT NULL,
  `accepted_by_email` varchar(255) DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotation_acceptances`
--

INSERT INTO `quotation_acceptances` (`acceptance_id`, `quotation_id`, `acceptance_date`, `acceptance_channel`, `acceptance_method`, `customer_reference`, `accepted_by_name`, `accepted_by_email`, `document_path`, `notes`, `recorded_by`, `created_at`) VALUES
(1, 3, '2026-12-25', 'MANUAL', 'EMAIL', 'email received', 'abdullah', 'ben@mail.com', NULL, 'only Project Management Fundamentals accepted', 1, '2026-12-25 18:24:21'),
(2, 3, '2026-12-25', 'MANUAL', 'EMAIL', 'email only', 'Ali Shami', 'ali@mail.com', NULL, NULL, 1, '2026-12-25 18:45:03');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_acceptance_items`
--

CREATE TABLE `quotation_acceptance_items` (
  `acceptance_item_id` int(11) NOT NULL,
  `acceptance_id` int(11) NOT NULL,
  `quotation_course_id` int(11) NOT NULL,
  `decision` enum('ACCEPTED','REJECTED','POSTPONED') NOT NULL,
  `decision_notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotation_acceptance_items`
--

INSERT INTO `quotation_acceptance_items` (`acceptance_item_id`, `acceptance_id`, `quotation_course_id`, `decision`, `decision_notes`, `created_at`) VALUES
(1, 1, 7, 'ACCEPTED', NULL, '2026-12-25 18:24:21'),
(2, 2, 6, 'ACCEPTED', NULL, '2026-12-25 18:45:03');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_courses`
--

CREATE TABLE `quotation_courses` (
  `quotation_course_id` int(11) NOT NULL,
  `quotation_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `duration_unit` enum('HOURS','DAYS','WEEKS','MONTHS') NOT NULL DEFAULT 'DAYS',
  `number_of_trainees` int(10) UNSIGNED DEFAULT NULL,
  `venue_id` int(11) DEFAULT NULL,
  `course_introduction` text DEFAULT NULL,
  `course_introduction_ar` text DEFAULT NULL,
  `objectives` text DEFAULT NULL,
  `objectives_ar` text DEFAULT NULL,
  `target_audience` text DEFAULT NULL,
  `target_audience_ar` text DEFAULT NULL,
  `course_outlines` text DEFAULT NULL,
  `course_outlines_ar` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotation_courses`
--

INSERT INTO `quotation_courses` (`quotation_course_id`, `quotation_id`, `course_id`, `duration`, `duration_unit`, `number_of_trainees`, `venue_id`, `course_introduction`, `course_introduction_ar`, `objectives`, `objectives_ar`, `target_audience`, `target_audience_ar`, `course_outlines`, `course_outlines_ar`) VALUES
(2, 2, 5, 3, 'DAYS', 7, 3, 'Develop powerful verbal, non-verbal, and written communication skills to improve workplace collaboration, presentations, and professional relationships.', 'طور مهارات التواصل اللفظي وغير اللفظي والكتابي القوية لتحسين التعاون في مكان العمل والعروض التقديمية والعلاقات المهنية.', '1. Master active listening techniques\r\n2. Improve verbal and non-verbal communication\r\n3. Deliver clear and persuasive presentations\r\n4. Write professional emails and reports\r\n5. Handle difficult conversations constructively', '1. إتقان تقنيات الاستماع النشط\r\n2. تحسين التواصل اللفظي وغير اللفظي\r\n3. تقديم عروض تقديمية واضحة ومقنعة\r\n4. كتابة رسائل بريد إلكتروني وتقارير مهنية\r\n5. التعامل مع المحادثات الصعبة بشكل بناء', 'Employees at all levels who want to enhance their interpersonal and professional communication skills.', 'الموظفون على جميع المستويات الذين يرغبون في تعزيز مهارات التواصل الشخصية والمهنية.', 'Module 1: Principles of Effective Communication\r\nModule 2: Active Listening\r\nModule 3: Verbal & Non-verbal Skills\r\nModule 4: Presentation Skills\r\nModule 5: Business Writing\r\nModule 6: Difficult Conversations', 'الوحدة 1: مبادئ التواصل الفعال\r\nالوحدة 2: الاستماع النشط\r\nالوحدة 3: المهارات اللفظية وغير اللفظية\r\nالوحدة 4: مهارات العرض التقديمي\r\nالوحدة 5: الكتابة التجارية\r\nالوحدة 6: المحادثات الصعبة'),
(5, 1, 6, 3, 'DAYS', 6, 12, 'Learn how to use MS Excel for data cleaning, analysis, visualization, and reporting. Ideal for professionals who work with data on a daily basis.', 'تعلم كيفية استخدام MS Excel لتنظيف البيانات وتحليلها وتصورها وإعداد التقارير. مثالي للمهنيين الذين يعملون مع البيانات يوميًا.', '1. Clean and prepare raw data\r\n2. Use formulas and functions effectively\r\n3. Create pivot tables and charts\r\n4. Apply conditional formatting and filters\r\n5. Build basic dashboards and reports', '1. تنظيف وإعداد البيانات الخام\r\n2. استخدام الصيغ والدوال بفعالية\r\n3. إنشاء جداول محورية ورسوم بيانية\r\n4. تطبيق التنسيق الشرطي والفلاتر\r\n5. بناء لوحات معلومات وتقارير أساسية', 'Analysts, accountants, administrators, and any professional who regularly works with spreadsheets and data.', 'المحللون، والمحاسبون، والإداريون، وأي مهني يعمل بانتظام مع جداول البيانات والبيانات.', 'Module 1: Excel Essentials Review\r\nModule 2: Data Cleaning Techniques\r\nModule 3: Formulas & Functions\r\nModule 4: Pivot Tables & Charts\r\nModule 5: Conditional Formatting\r\nModule 6: Building Simple Dashboards', 'الوحدة 1: مراجعة أساسيات Excel\r\nالوحدة 2: تقنيات تنظيف البيانات\r\nالوحدة 3: الصيغ والدوال\r\nالوحدة 4: الجداول المحورية والرسوم البيانية\r\nالوحدة 5: التنسيق الشرطي\r\nالوحدة 6: بناء لوحات معلومات بسيطة'),
(6, 3, 7, 1, 'DAYS', NULL, NULL, 'A practical course focused on delivering outstanding customer experiences, handling complaints professionally, and building long-term customer loyalty.', 'دورة عملية تركز على تقديم تجارب عملاء متميزة والتعامل مع الشكاوى بشكل احترافي وبناء ولاء العملاء على المدى الطويل.', '1. Understand customer expectations\r\n2. Apply effective service techniques\r\n3. Handle complaints and difficult customers\r\n4. Use positive language and empathy\r\n5. Measure and improve service quality', '1. فهم توقعات العملاء\r\n2. تطبيق تقنيات الخدمة الفعالة\r\n3. التعامل مع الشكاوى والعملاء الصعبين\r\n4. استخدام اللغة الإيجابية والتعاطف\r\n5. قياس وتحسين جودة الخدمة', 'Customer service representatives, front-line staff, call center agents, and anyone in a client-facing role.', 'مندوبو خدمة العملاء، وموظفو الخطوط الأمامية، ووكلاء مراكز الاتصال، وأي شخص في دور يواجه العملاء.', 'Module 1: The Customer Experience Mindset\r\nModule 2: Communication in Service\r\nModule 3: Handling Complaints\r\nModule 4: Empathy & Emotional Intelligence\r\nModule 5: Service Recovery\r\nModule 6: Measuring Customer Satisfaction', 'الوحدة 1: عقلية تجربة العميل\r\nالوحدة 2: التواصل في الخدمة\r\nالوحدة 3: التعامل مع الشكاوى\r\nالوحدة 4: التعاطف والذكاء العاطفي\r\nالوحدة 5: استعادة الخدمة\r\nالوحدة 6: قياس رضا العملاء'),
(7, 3, 2, 5, 'DAYS', 5, 2, 'This course introduces the core principles of project management based on PMI standards. Participants will learn how to initiate, plan, execute, monitor, and close projects successfully.', 'تقدم هذه الدورة المبادئ الأساسية لإدارة المشاريع وفقًا لمعايير PMI. سيتعلم المشاركون كيفية بدء المشاريع وتخطيطها وتنفيذها ومراقبتها وإغلاقها بنجاح.', '1. Define project scope, goals, and deliverables\r\n2. Create realistic project schedules and budgets\r\n3. Identify and manage project risks\r\n4. Apply stakeholder communication techniques\r\n5. Use basic project management tools', '1. تحديد نطاق المشروع وأهدافه ومخرجاته\r\n2. إنشاء جداول زمنية وميزانيات واقعية للمشروع\r\n3. تحديد وإدارة مخاطر المشروع\r\n4. تطبيق تقنيات التواصل مع أصحاب المصلحة\r\n5. استخدام أدوات إدارة المشاريع الأساسية', 'Project coordinators, junior project managers, team members involved in projects, and professionals seeking PMP foundation knowledge.', 'منسقو المشاريع، ومديرو المشاريع المبتدئون، وأعضاء الفرق المشاركون في المشاريع، والمهنيون الراغبون في اكتساب المعرفة الأساسية لـ PMP.', 'Module 1: Introduction to Project Management\r\nModule 2: Project Initiation & Charter\r\nModule 3: Scope Management\r\nModule 4: Time & Cost Management\r\nModule 5: Risk Management\r\nModule 6: Closing the Project', 'الوحدة 1: مقدمة في إدارة المشاريع\r\nالوحدة 2: بدء المشروع وميثاقه\r\nالوحدة 3: إدارة النطاق\r\nالوحدة 4: إدارة الوقت والتكلفة\r\nالوحدة 5: إدارة المخاطر\r\nالوحدة 6: إغلاق المشروع');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_documents`
--

CREATE TABLE `quotation_documents` (
  `quotation_document_id` int(11) NOT NULL,
  `quotation_id` int(11) NOT NULL,
  `language_code` varchar(10) NOT NULL,
  `document_title` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_statuses`
--

CREATE TABLE `quotation_statuses` (
  `quotation_status_id` int(11) NOT NULL,
  `status_name` varchar(100) NOT NULL,
  `status_name_ar` varchar(100) DEFAULT NULL,
  `status_code` varchar(50) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotation_statuses`
--

INSERT INTO `quotation_statuses` (`quotation_status_id`, `status_name`, `status_name_ar`, `status_code`, `sort_order`, `is_active`) VALUES
(1, 'DRAFT', 'مسودة', 'DRAFT', 1, 1),
(2, 'SENT', 'تم الإرسال', 'SENT', 2, 1),
(3, 'REVISED', 'معدل', 'REVISED', 3, 1),
(4, 'ACCEPTED', 'مقبول', 'ACCEPTED', 4, 1),
(5, 'REJECTED', 'مرفوض', 'REJECTED', 5, 1),
(6, 'EXPIRED', 'منتهي الصلاحية', 'EXPIRED', 6, 1),
(7, 'CANCELLED', 'ملغي', 'CANCELLED', 7, 1),
(8, 'PARTIALLY ACCEPTED', 'مقبول جزئياً', 'PARTIALLY_ACCEPTED', 8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_code` varchar(30) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `role_name_ar` varchar(100) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_code`, `role_name`, `role_name_ar`, `description`, `is_active`, `created_at`) VALUES
(1, 'ADMIN', 'Administrator', 'مدير النظام', NULL, 1, '2026-12-22 09:12:12'),
(2, 'MANAGER', 'Manager', 'مدير', NULL, 1, '2026-12-22 09:12:12'),
(3, 'ACCOUNTANT', 'Accountant', 'محاسب', NULL, 1, '2026-12-22 09:12:12'),
(4, 'USER', 'User', 'مستخدم', NULL, 1, '2026-12-22 09:12:12'),
(5, 'INSTRUCTOR', 'Instructor', 'مدرب', NULL, 1, '2026-12-22 09:12:12');

-- --------------------------------------------------------

--
-- Table structure for table `specializations`
--

CREATE TABLE `specializations` (
  `specialization_id` int(11) NOT NULL,
  `specialization_name` varchar(255) NOT NULL,
  `specialization_name_ar` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specializations`
--

INSERT INTO `specializations` (`specialization_id`, `specialization_name`, `specialization_name_ar`, `description`, `description_ar`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PROJECT MANAGEMENT', 'إدارة المشاريع', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(2, 'LEADERSHIP', 'القيادة', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(3, 'RISK MANAGEMENT', 'إدارة المخاطر', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(4, 'OIL AND GAS', 'النفط والغاز', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(5, 'HEALTH AND SAFETY', 'الصحة والسلامة', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(6, 'HUMAN RESOURCES', 'الموارد البشرية', NULL, NULL, 1, '2026-08-27 07:31:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `training_courses`
--

CREATE TABLE `training_courses` (
  `course_id` int(11) NOT NULL,
  `course_title` varchar(255) DEFAULT NULL,
  `course_title_ar` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `objectives` text DEFAULT NULL,
  `objectives_ar` text DEFAULT NULL,
  `target_audience` text DEFAULT NULL,
  `target_audience_ar` text DEFAULT NULL,
  `course_outlines` text DEFAULT NULL,
  `course_outlines_ar` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `training_courses`
--

INSERT INTO `training_courses` (`course_id`, `course_title`, `course_title_ar`, `description`, `description_ar`, `objectives`, `objectives_ar`, `target_audience`, `target_audience_ar`, `course_outlines`, `course_outlines_ar`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Leadership Skills Development', 'تطوير مهارات القيادة', 'A comprehensive course designed to build essential leadership competencies for managers and team leaders. Participants will learn how to inspire teams, make effective decisions, and drive organizational performance.', 'دورة شاملة مصممة لبناء الكفاءات القيادية الأساسية للمديرين وقادة الفرق. سيتعلم المشاركون كيفية إلهام الفرق واتخاذ قرارات فعالة ودفع أداء المؤسسة.', '1. Understand different leadership styles\n2. Develop emotional intelligence\n3. Improve decision-making skills\n4. Learn effective team motivation techniques\n5. Master conflict resolution strategies', '1. فهم أنماط القيادة المختلفة\n2. تطوير الذكاء العاطفي\n3. تحسين مهارات اتخاذ القرار\n4. تعلم تقنيات تحفيز الفريق الفعالة\n5. إتقان استراتيجيات حل النزاعات', 'Mid-level managers, team leaders, supervisors, and high-potential employees preparing for leadership roles.', 'المديرون من المستوى المتوسط، وقادة الفرق، والمشرفون، والموظفون ذوو الإمكانات العالية المستعدون لأدوار قيادية.', 'Module 1: Foundations of Leadership\nModule 2: Emotional Intelligence\nModule 3: Decision Making & Problem Solving\nModule 4: Motivating & Coaching Teams\nModule 5: Conflict Management\nModule 6: Leading Change', 'الوحدة 1: أسس القيادة\nالوحدة 2: الذكاء العاطفي\nالوحدة 3: اتخاذ القرار وحل المشكلات\nالوحدة 4: تحفيز الفرق وتدريبها\nالوحدة 5: إدارة النزاعات\nالوحدة 6: قيادة التغيير', 1, '2026-12-25 10:29:20', NULL),
(2, 'Project Management Fundamentals', 'أساسيات إدارة المشاريع', 'This course introduces the core principles of project management based on PMI standards. Participants will learn how to initiate, plan, execute, monitor, and close projects successfully.', 'تقدم هذه الدورة المبادئ الأساسية لإدارة المشاريع وفقًا لمعايير PMI. سيتعلم المشاركون كيفية بدء المشاريع وتخطيطها وتنفيذها ومراقبتها وإغلاقها بنجاح.', '1. Define project scope, goals, and deliverables\n2. Create realistic project schedules and budgets\n3. Identify and manage project risks\n4. Apply stakeholder communication techniques\n5. Use basic project management tools', '1. تحديد نطاق المشروع وأهدافه ومخرجاته\n2. إنشاء جداول زمنية وميزانيات واقعية للمشروع\n3. تحديد وإدارة مخاطر المشروع\n4. تطبيق تقنيات التواصل مع أصحاب المصلحة\n5. استخدام أدوات إدارة المشاريع الأساسية', 'Project coordinators, junior project managers, team members involved in projects, and professionals seeking PMP foundation knowledge.', 'منسقو المشاريع، ومديرو المشاريع المبتدئون، وأعضاء الفرق المشاركون في المشاريع، والمهنيون الراغبون في اكتساب المعرفة الأساسية لـ PMP.', 'Module 1: Introduction to Project Management\nModule 2: Project Initiation & Charter\nModule 3: Scope Management\nModule 4: Time & Cost Management\nModule 5: Risk Management\nModule 6: Closing the Project', 'الوحدة 1: مقدمة في إدارة المشاريع\nالوحدة 2: بدء المشروع وميثاقه\nالوحدة 3: إدارة النطاق\nالوحدة 4: إدارة الوقت والتكلفة\nالوحدة 5: إدارة المخاطر\nالوحدة 6: إغلاق المشروع', 1, '2026-12-25 10:29:20', NULL),
(3, 'Digital Marketing Essentials', 'أساسيات التسويق الرقمي', 'Learn the fundamentals of digital marketing including social media, SEO, content marketing, email campaigns, and performance analytics to grow brand presence online.', 'تعلم أساسيات التسويق الرقمي بما في ذلك وسائل التواصل الاجتماعي وتحسين محركات البحث وتسويق المحتوى وحملات البريد الإلكتروني وتحليلات الأداء لتنمية حضور العلامة التجارية عبر الإنترنت.', '1. Understand digital marketing channels\n2. Create effective social media strategies\n3. Apply basic SEO techniques\n4. Design engaging content and email campaigns\n5. Measure and analyze campaign performance', '1. فهم قنوات التسويق الرقمي\n2. إنشاء استراتيجيات فعالة لوسائل التواصل الاجتماعي\n3. تطبيق تقنيات SEO الأساسية\n4. تصميم محتوى جذاب وحملات بريد إلكتروني\n5. قياس وتحليل أداء الحملات', 'Marketing professionals, business owners, entrepreneurs, and anyone looking to build or improve their online marketing skills.', 'محترفو التسويق، وأصحاب الأعمال، ورواد الأعمال، وأي شخص يرغب في بناء أو تحسين مهارات التسويق عبر الإنترنت.', 'Module 1: Digital Marketing Landscape\nModule 2: Social Media Marketing\nModule 3: Search Engine Optimization (SEO)\nModule 4: Content Marketing\nModule 5: Email Marketing\nModule 6: Analytics & Optimization', 'الوحدة 1: مشهد التسويق الرقمي\nالوحدة 2: التسويق عبر وسائل التواصل الاجتماعي\nالوحدة 3: تحسين محركات البحث (SEO)\nالوحدة 4: تسويق المحتوى\nالوحدة 5: التسويق عبر البريد الإلكتروني\nالوحدة 6: التحليلات والتحسين', 1, '2026-12-25 10:29:20', NULL),
(4, 'Cybersecurity Awareness', 'التوعية بالأمن السيبراني', 'An essential course that equips employees with the knowledge to recognize and respond to common cybersecurity threats such as phishing, malware, and social engineering.', 'دورة أساسية تزود الموظفين بالمعرفة اللازمة للتعرف على التهديدات السيبرانية الشائعة مثل التصيد والبرمجيات الخبيثة والهندسة الاجتماعية والاستجابة لها.', '1. Identify common cyber threats\n2. Practice safe email and internet habits\n3. Protect sensitive company data\n4. Understand password best practices\n5. Know how to report security incidents', '1. التعرف على التهديدات السيبرانية الشائعة\n2. ممارسة عادات البريد الإلكتروني والإنترنت الآمنة\n3. حماية بيانات الشركة الحساسة\n4. فهم أفضل ممارسات كلمات المرور\n5. معرفة كيفية الإبلاغ عن حوادث الأمن', 'All employees across the organization, especially those handling sensitive data or customer information.', 'جميع الموظفين في المؤسسة، وخاصة أولئك الذين يتعاملون مع بيانات حساسة أو معلومات العملاء.', 'Module 1: Introduction to Cybersecurity\nModule 2: Phishing & Social Engineering\nModule 3: Password Security & Authentication\nModule 4: Safe Browsing & Email Practices\nModule 5: Data Protection & Privacy\nModule 6: Incident Reporting', 'الوحدة 1: مقدمة في الأمن السيبراني\nالوحدة 2: التصيد والهندسة الاجتماعية\nالوحدة 3: أمان كلمات المرور والمصادقة\nالوحدة 4: ممارسات التصفح والبريد الإلكتروني الآمنة\nالوحدة 5: حماية البيانات والخصوصية\nالوحدة 6: الإبلاغ عن الحوادث', 1, '2026-12-25 10:29:20', NULL),
(5, 'Effective Communication Skills', 'مهارات التواصل الفعال', 'Develop powerful verbal, non-verbal, and written communication skills to improve workplace collaboration, presentations, and professional relationships.', 'طور مهارات التواصل اللفظي وغير اللفظي والكتابي القوية لتحسين التعاون في مكان العمل والعروض التقديمية والعلاقات المهنية.', '1. Master active listening techniques\n2. Improve verbal and non-verbal communication\n3. Deliver clear and persuasive presentations\n4. Write professional emails and reports\n5. Handle difficult conversations constructively', '1. إتقان تقنيات الاستماع النشط\n2. تحسين التواصل اللفظي وغير اللفظي\n3. تقديم عروض تقديمية واضحة ومقنعة\n4. كتابة رسائل بريد إلكتروني وتقارير مهنية\n5. التعامل مع المحادثات الصعبة بشكل بناء', 'Employees at all levels who want to enhance their interpersonal and professional communication skills.', 'الموظفون على جميع المستويات الذين يرغبون في تعزيز مهارات التواصل الشخصية والمهنية.', 'Module 1: Principles of Effective Communication\nModule 2: Active Listening\nModule 3: Verbal & Non-verbal Skills\nModule 4: Presentation Skills\nModule 5: Business Writing\nModule 6: Difficult Conversations', 'الوحدة 1: مبادئ التواصل الفعال\nالوحدة 2: الاستماع النشط\nالوحدة 3: المهارات اللفظية وغير اللفظية\nالوحدة 4: مهارات العرض التقديمي\nالوحدة 5: الكتابة التجارية\nالوحدة 6: المحادثات الصعبة', 1, '2026-12-25 10:29:20', NULL),
(6, 'Data Analysis with Excel', 'تحليل البيانات باستخدام Excel', 'Learn how to use Excel for data cleaning, analysis, visualization, and reporting. Ideal for professionals who work with data on a daily basis.', 'تعلم كيفية استخدام Excel لتنظيف البيانات وتحليلها وتصورها وإعداد التقارير. مثالي للمهنيين الذين يعملون مع البيانات يوميًا.', '1. Clean and prepare raw data\n2. Use formulas and functions effectively\n3. Create pivot tables and charts\n4. Apply conditional formatting and filters\n5. Build basic dashboards and reports', '1. تنظيف وإعداد البيانات الخام\n2. استخدام الصيغ والدوال بفعالية\n3. إنشاء جداول محورية ورسوم بيانية\n4. تطبيق التنسيق الشرطي والفلاتر\n5. بناء لوحات معلومات وتقارير أساسية', 'Analysts, accountants, administrators, and any professional who regularly works with spreadsheets and data.', 'المحللون، والمحاسبون، والإداريون، وأي مهني يعمل بانتظام مع جداول البيانات والبيانات.', 'Module 1: Excel Essentials Review\nModule 2: Data Cleaning Techniques\nModule 3: Formulas & Functions\nModule 4: Pivot Tables & Charts\nModule 5: Conditional Formatting\nModule 6: Building Simple Dashboards', 'الوحدة 1: مراجعة أساسيات Excel\nالوحدة 2: تقنيات تنظيف البيانات\nالوحدة 3: الصيغ والدوال\nالوحدة 4: الجداول المحورية والرسوم البيانية\nالوحدة 5: التنسيق الشرطي\nالوحدة 6: بناء لوحات معلومات بسيطة', 1, '2026-12-25 10:29:20', '2026-12-25 11:02:55'),
(7, 'Customer Service Excellence', 'التميز في خدمة العملاء', 'A practical course focused on delivering outstanding customer experiences, handling complaints professionally, and building long-term customer loyalty.', 'دورة عملية تركز على تقديم تجارب عملاء متميزة والتعامل مع الشكاوى بشكل احترافي وبناء ولاء العملاء على المدى الطويل.', '1. Understand customer expectations\n2. Apply effective service techniques\n3. Handle complaints and difficult customers\n4. Use positive language and empathy\n5. Measure and improve service quality', '1. فهم توقعات العملاء\n2. تطبيق تقنيات الخدمة الفعالة\n3. التعامل مع الشكاوى والعملاء الصعبين\n4. استخدام اللغة الإيجابية والتعاطف\n5. قياس وتحسين جودة الخدمة', 'Customer service representatives, front-line staff, call center agents, and anyone in a client-facing role.', 'مندوبو خدمة العملاء، وموظفو الخطوط الأمامية، ووكلاء مراكز الاتصال، وأي شخص في دور يواجه العملاء.', 'Module 1: The Customer Experience Mindset\nModule 2: Communication in Service\nModule 3: Handling Complaints\nModule 4: Empathy & Emotional Intelligence\nModule 5: Service Recovery\nModule 6: Measuring Customer Satisfaction', 'الوحدة 1: عقلية تجربة العميل\nالوحدة 2: التواصل في الخدمة\nالوحدة 3: التعامل مع الشكاوى\nالوحدة 4: التعاطف والذكاء العاطفي\nالوحدة 5: استعادة الخدمة\nالوحدة 6: قياس رضا العملاء', 1, '2026-12-25 10:29:20', NULL),
(8, 'Time Management & Productivity', 'إدارة الوقت والإنتاجية', 'Discover proven techniques to prioritize tasks, eliminate time wasters, and increase personal and professional productivity.', 'اكتشف تقنيات مثبتة لتحديد أولويات المهام والقضاء على مضيعات الوقت وزيادة الإنتاجية الشخصية والمهنية.', '1. Identify personal time wasters\n2. Apply prioritization frameworks (Eisenhower Matrix)\n3. Use goal-setting techniques (SMART)\n4. Manage interruptions and distractions\n5. Build sustainable productivity habits', '1. تحديد مضيعات الوقت الشخصية\n2. تطبيق أطر تحديد الأولويات (مصفوفة أيزنهاور)\n3. استخدام تقنيات تحديد الأهداف (SMART)\n4. إدارة المقاطعات والمشتتات\n5. بناء عادات إنتاجية مستدامة', 'Professionals at all levels who want to improve their efficiency and work-life balance.', 'المهنيون على جميع المستويات الذين يرغبون في تحسين كفاءتهم وتحقيق التوازن بين العمل والحياة.', 'Module 1: Understanding Time Management\nModule 2: Prioritization Techniques\nModule 3: Goal Setting & Planning\nModule 4: Overcoming Procrastination\nModule 5: Managing Interruptions\nModule 6: Building Productive Habits', 'الوحدة 1: فهم إدارة الوقت\nالوحدة 2: تقنيات تحديد الأولويات\nالوحدة 3: تحديد الأهداف والتخطيط\nالوحدة 4: التغلب على المماطلة\nالوحدة 5: إدارة المقاطعات\nالوحدة 6: بناء عادات إنتاجية', 1, '2026-12-25 10:29:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `training_events`
--

CREATE TABLE `training_events` (
  `event_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `quotation_course_id` int(11) DEFAULT NULL,
  `event_number` varchar(50) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `venue_id` int(11) DEFAULT NULL,
  `public_fee_per_participant` decimal(12,2) DEFAULT NULL,
  `public_currency_code` varchar(10) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'PLANNED',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training_events`
--

INSERT INTO `training_events` (`event_id`, `course_id`, `quotation_course_id`, `event_number`, `start_date`, `end_date`, `venue_id`, `public_fee_per_participant`, `public_currency_code`, `status`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 2, 7, 'EVT-26-0001', '2027-01-03', '2027-01-07', 6, 1650.00, 'USD', 'CONFIRMED', 'يتم استقبال المشاركين في المطار حسب التذاكر', 1, '2026-12-25 19:45:58', NULL),
(2, 3, NULL, 'EVT-26-0002', '2027-01-17', '2027-01-19', 2, 500.00, 'LYD', 'CONFIRMED', 'تتضمن غداء', 1, '2026-12-25 20:06:18', '2026-12-25 20:08:24');

-- --------------------------------------------------------

--
-- Table structure for table `training_groups`
--

CREATE TABLE `training_groups` (
  `group_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `group_number` varchar(50) NOT NULL,
  `group_name` varchar(255) DEFAULT NULL,
  `group_name_ar` varchar(255) DEFAULT NULL,
  `expected_participants` int(11) DEFAULT NULL,
  `agreed_fee_per_participant` decimal(12,2) DEFAULT NULL,
  `currency_code` varchar(10) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'ACTIVE',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `public_group_event_id` int(11) GENERATED ALWAYS AS (case when `customer_id` is null then `event_id` else NULL end) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training_groups`
--

INSERT INTO `training_groups` (`group_id`, `event_id`, `customer_id`, `group_number`, `group_name`, `group_name_ar`, `expected_participants`, `agreed_fee_per_participant`, `currency_code`, `status`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'GRP-26-0001', 'Project Management Fundamentals', 'اساسيات إدارة المشروعات', 5, 1650.00, 'USD', 'ACTIVE', NULL, 1, '2026-12-25 20:58:22', '2026-12-26 18:57:44'),
(2, 2, 3, 'GRP-26-0002', 'basics of digital marketing', 'اساسيات التسويق الرقمي', 7, 500.00, 'USD', 'ACTIVE', NULL, 1, '2026-12-26 17:22:38', NULL),
(3, 2, NULL, 'GRP-26-0003', 'Fundamentals Of Digital Marketing - group 2', 'اساسيات التسويق الدقمي - مجموعة 2', 5, 500.00, 'LYD', 'ACTIVE', NULL, 1, '2026-12-29 17:59:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `full_name_ar` varchar(255) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'public/assets/images/default-avatar.svg',
  `preferred_language` enum('en','ar') NOT NULL DEFAULT 'en',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `role_id`, `username`, `email`, `password_hash`, `full_name`, `full_name_ar`, `mobile`, `avatar`, `preferred_language`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', NULL, '$2y$10$Gxrat66ji9BvtbfN2U3S1.R05amln7H5z.M3yUd0laCsyZkibcto.', 'Main Admin', NULL, NULL, 'public/assets/images/default-avatar.svg', 'en', 1, '2026-12-30 08:03:07', '2026-12-23 11:46:03', '2026-12-30 19:33:46'),
(2, 4, 'usr', NULL, '$2y$10$X3fk2bZe5Wf0FXhh9gefleEdKhUQIuTgsj3PEiIdBpCnL3xt2lgS2', 'Test User', 'مستخدم تجريبي', 'anymail@mail.com', 'public/assets/images/default-avatar.svg', 'ar', 0, '2026-12-23 21:08:02', '2026-12-23 15:40:12', '2026-12-24 09:26:05'),
(3, 1, 'abdullah', 'benamer@gmail.com', '$2y$10$wEYj/390zUPfkbdxi/qQq.kB9peumjxafGHPeS1/HbeT/VBcfsBay', 'Abdullah Saleh', 'عبدالله صالح', '+905349216965', 'uploads/avatars/7931fcf2fbb3a9f2df3b0f8ded622983.png', 'en', 1, '2026-12-24 09:07:33', '2026-12-24 09:01:56', '2026-12-24 09:27:03'),
(4, 3, 'account', 'sameer@mail.com', '$2y$10$5lrzW91Z21v6RLgmVk21S.U//VkSGrBoLbMjCpV.tQd1sR4NDiAHO', 'Sameer Rami', 'سمير رامي', '+21897652348', 'uploads/avatars/74d1db47f2c9a11c9f5cbeab73f290ef.jpg', 'ar', 1, '2026-12-24 09:07:04', '2026-12-24 09:06:47', '2026-12-24 09:07:04');

-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `venue_id` int(11) NOT NULL,
  `venue_name` varchar(255) NOT NULL,
  `venue_name_ar` varchar(255) DEFAULT NULL,
  `venue_type` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venues`
--

INSERT INTO `venues` (`venue_id`, `venue_name`, `venue_name_ar`, `venue_type`, `address`, `city`, `country`, `contact_person`, `telephone`, `email`, `notes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Tripoli International Conference Center', 'مركز طرابلس الدولي للمؤتمرات', 'Conference Center', 'Airport Road, Near Tripoli International Airport', 'Tripoli', 'Libya', 'Mr. Khaled Mansour', '+218-21-360-1200', 'info@ticc.ly', 'Large capacity halls suitable for corporate training and conferences. AV equipment available.', 1, '2026-12-25 10:50:35', NULL),
(2, 'Radisson Blu Hotel Tripoli', 'فندق راديسون بلو طرابلس', 'Hotel', 'Al Fatah Street, Tripoli', 'Tripoli', 'Libya', 'Ms. Amina El-Sharif', '+218-21-340-1800', 'events.tripoli@radissonblu.com', 'Multiple meeting rooms. Popular for executive training programs.', 1, '2026-12-25 10:50:35', NULL),
(3, 'Misurata Business Training Hall', 'قاعة مصراتة للتدريب التجاري', 'Training Hall', 'Industrial Zone, Misurata', 'Misurata', 'Libya', 'Mr. Omar Al-Gaddafi', '+218-51-262-3400', 'training@misuratabiz.ly', 'Suitable for technical and safety training. On-site parking available.', 1, '2026-12-25 10:50:35', NULL),
(4, 'Tunis Convention Centre', 'مركز تونس للمؤتمرات', 'Conference Center', 'Avenue Mohamed V, Tunis', 'Tunis', 'Tunisia', 'Mr. Sami Ben Ammar', '+216-71-841-000', 'info@tuniscc.tn', 'Modern facilities with simultaneous interpretation equipment.', 1, '2026-12-25 10:50:35', NULL),
(5, 'Mövenpick Hotel du Lac Tunis', 'فندق موفنبيك بحيرة تونس', 'Hotel', 'Avenue de la Bourse, Les Berges du Lac, Tunis', 'Tunis', 'Tunisia', 'Ms. Leila Trabelsi', '+216-71-104-100', 'events.tunis@movenpick.com', 'Preferred venue for leadership and soft-skills programs.', 1, '2026-12-25 10:50:35', NULL),
(6, 'Sfax Business Training Center', 'مركز صفاقس للتدريب التجاري', 'Training Center', 'Avenue de la République, Sfax', 'Sfax', 'Tunisia', 'Mr. Mehdi Gharbi', '+216-74-228-600', 'venues@sbc.tn', 'Ideal for SME group training sessions.', 1, '2026-12-25 10:50:35', NULL),
(7, 'Smart Village Conference Center', 'مركز سمارت فيلدج للمؤتمرات', 'Conference Center', 'Smart Village, KM 28 Cairo-Alexandria Desert Road', 'Giza', 'Egypt', 'Mr. Mohamed Hassan', '+20-2-3535-2000', 'events@smartvillage.com.eg', 'Modern tech-enabled halls. Frequently used by telecom and IT companies.', 1, '2026-12-25 10:50:35', NULL),
(8, 'InterContinental Cairo Citystars', 'إنتركونتيننتال القاهرة سيتي ستارز', 'Hotel', 'Omar Ibn El Khattab Street, Heliopolis, Cairo', 'Cairo', 'Egypt', 'Ms. Sara Abdelrahman', '+20-2-2480-0100', 'events.cairo@ihg.com', 'Large ballrooms and breakout rooms suitable for multi-day training programs.', 1, '2026-12-25 10:50:35', NULL),
(9, 'Alexandria Maritime Training Facility', 'منشأة الإسكندرية للتدريب البحري', 'Training Center', 'Abu Qir, Alexandria', 'Alexandria', 'Egypt', 'Captain Tarek Mahmoud', '+20-3-562-1500', 'venues@ama.edu.eg', 'Specialized facility for maritime and leadership training.', 1, '2026-12-25 10:50:35', NULL),
(10, 'Steigenberger Hotel El Tahrir', 'فندق شتايجنبرجر التحرير', 'Hotel', 'Tahrir Square, Downtown Cairo', 'Cairo', 'Egypt', 'Mr. Hesham Fouad', '+20-2-2575-0000', 'events.eltahrir@steigenberger.com', 'Central location. Good for short executive workshops.', 1, '2026-12-25 10:50:35', NULL),
(11, 'Istanbul Congress Center', 'مركز إسطنبول للمؤتمرات', 'Conference Center', 'Harbiye, Şişli, Istanbul', 'Istanbul', 'Turkey', 'Mr. Emre Yılmaz', '+90-212-373-1100', 'info@iccistanbul.com', 'Large international venue. Suitable for regional training events.', 1, '2026-12-25 10:50:35', NULL),
(12, 'Hilton Istanbul Bosphorus', 'هيلتون إسطنبول البوسفور', 'Hotel', 'Cumhuriyet Caddesi, Harbiye, Istanbul', 'Istanbul', 'Turkey', 'Ms. Ayşe Demir', '+90-212-315-6000', 'events.istanbul@hilton.com', 'Premium venue for executive leadership programs.', 1, '2026-12-25 10:50:35', NULL),
(13, 'Ankara Training & Development Center', 'مركز أنقرة للتدريب والتطوير', 'Training Center', 'Çankaya, Ankara', 'Ankara', 'Turkey', 'Mr. Mehmet Kaya', '+90-312-440-2500', 'info@ankaratdc.com.tr', 'Dedicated training facility with multiple classrooms and simulation rooms.', 1, '2026-12-25 10:50:35', NULL),
(14, 'Swissotel The Bosphorus Istanbul', 'سويسوتيل البوسفور إسطنبول', 'Hotel', 'Bayanıldır Sokak, Maçka, Istanbul', 'Istanbul', 'Turkey', 'Ms. Zeynep Arslan', '+90-212-326-1100', 'events.istanbul@swissotel.com', 'High-end venue preferred for senior management programs.', 1, '2026-12-25 10:50:35', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_category_code` (`category_code`),
  ADD UNIQUE KEY `uq_category_name` (`category_name`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`certificate_id`),
  ADD UNIQUE KEY `uq_certificate_number` (`certificate_number`),
  ADD UNIQUE KEY `uq_certificate_enrollment` (`enrollment_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`city_id`),
  ADD UNIQUE KEY `uq_city_country` (`country_id`,`city_name`),
  ADD KEY `idx_city_country` (`country_id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`country_id`),
  ADD UNIQUE KEY `uq_country_code` (`country_code`),
  ADD UNIQUE KEY `uq_country_name` (`country_name`);

--
-- Indexes for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD PRIMARY KEY (`course_id`,`category_id`),
  ADD KEY `fk_course_categories_category` (`category_id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`currency_id`),
  ADD UNIQUE KEY `uq_currency_code` (`currency_code`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `uq_customer_code` (`customer_code`);

--
-- Indexes for table `customer_contacts`
--
ALTER TABLE `customer_contacts`
  ADD PRIMARY KEY (`contact_id`),
  ADD KEY `fk_customer_contacts_customer` (`customer_id`);

--
-- Indexes for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `uq_receipt_number` (`receipt_number`),
  ADD KEY `fk_customer_payments_customer` (`customer_id`),
  ADD KEY `fk_customer_payments_participant` (`participant_id`);

--
-- Indexes for table `event_instructors`
--
ALTER TABLE `event_instructors`
  ADD PRIMARY KEY (`event_instructor_id`),
  ADD UNIQUE KEY `uq_event_instructor` (`event_id`,`instructor_id`),
  ADD KEY `idx_event_instructors_event` (`event_id`),
  ADD KEY `idx_event_instructors_instructor` (`instructor_id`);

--
-- Indexes for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  ADD PRIMARY KEY (`exchange_rate_id`),
  ADD UNIQUE KEY `uq_currency_rate_date` (`currency_id`,`rate_date`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`),
  ADD UNIQUE KEY `uq_expense_number` (`expense_number`),
  ADD KEY `idx_expenses_date` (`expense_date`),
  ADD KEY `idx_expenses_category` (`expense_category_id`),
  ADD KEY `idx_expenses_currency` (`currency_id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`expense_category_id`),
  ADD UNIQUE KEY `uq_expense_category_name` (`category_name`);

--
-- Indexes for table `income_categories`
--
ALTER TABLE `income_categories`
  ADD PRIMARY KEY (`income_category_id`),
  ADD UNIQUE KEY `uq_income_category_name` (`category_name`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `uq_instructor_code` (`instructor_code`);

--
-- Indexes for table `instructor_agreements`
--
ALTER TABLE `instructor_agreements`
  ADD PRIMARY KEY (`instructor_agreement_id`),
  ADD UNIQUE KEY `uq_instructor_agreement_number` (`agreement_number`),
  ADD UNIQUE KEY `uq_agreement_event_instructor` (`event_instructor_id`);

--
-- Indexes for table `instructor_courses`
--
ALTER TABLE `instructor_courses`
  ADD PRIMARY KEY (`instructor_id`,`course_id`),
  ADD KEY `idx_instructor_courses_course` (`course_id`);

--
-- Indexes for table `instructor_experience`
--
ALTER TABLE `instructor_experience`
  ADD PRIMARY KEY (`experience_id`),
  ADD KEY `idx_instructor_experience_instructor` (`instructor_id`);

--
-- Indexes for table `instructor_payments`
--
ALTER TABLE `instructor_payments`
  ADD PRIMARY KEY (`instructor_payment_id`),
  ADD KEY `idx_instructor_payments_event_instructor` (`event_instructor_id`),
  ADD KEY `idx_instructor_payments_date` (`payment_date`);

--
-- Indexes for table `instructor_qualifications`
--
ALTER TABLE `instructor_qualifications`
  ADD PRIMARY KEY (`instructor_qualification_id`),
  ADD KEY `idx_instructor_qualifications_instructor` (`instructor_id`);

--
-- Indexes for table `instructor_specializations`
--
ALTER TABLE `instructor_specializations`
  ADD PRIMARY KEY (`instructor_id`,`specialization_id`),
  ADD KEY `fk_instructor_specializations_specialization` (`specialization_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`invoice_id`),
  ADD UNIQUE KEY `uq_invoice_number` (`invoice_number`),
  ADD UNIQUE KEY `uq_invoice_group` (`group_id`),
  ADD UNIQUE KEY `uq_invoice_enrollment` (`enrollment_id`),
  ADD KEY `idx_invoices_enrollment` (`enrollment_id`);

--
-- Indexes for table `invoice_payments`
--
ALTER TABLE `invoice_payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_invoice_payments_invoice` (`invoice_id`);

--
-- Indexes for table `nationalities`
--
ALTER TABLE `nationalities`
  ADD PRIMARY KEY (`nationality_id`),
  ADD UNIQUE KEY `uq_nationality_name` (`nationality_name`),
  ADD UNIQUE KEY `uq_nationality_country_code` (`country_code`),
  ADD KEY `idx_nationality_country` (`country_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `uq_order_number` (`order_number`),
  ADD KEY `idx_orders_customer` (`customer_id`),
  ADD KEY `idx_orders_contact` (`contact_id`),
  ADD KEY `idx_orders_type` (`order_type_id`),
  ADD KEY `idx_orders_status` (`order_status_id`),
  ADD KEY `idx_orders_assigned_to` (`assigned_to`);

--
-- Indexes for table `order_statuses`
--
ALTER TABLE `order_statuses`
  ADD PRIMARY KEY (`order_status_id`),
  ADD UNIQUE KEY `uq_order_status_code` (`status_code`);

--
-- Indexes for table `order_types`
--
ALTER TABLE `order_types`
  ADD PRIMARY KEY (`order_type_id`),
  ADD UNIQUE KEY `uq_order_type_code` (`type_code`);

--
-- Indexes for table `other_income`
--
ALTER TABLE `other_income`
  ADD PRIMARY KEY (`income_id`),
  ADD UNIQUE KEY `uq_income_number` (`income_number`),
  ADD KEY `idx_other_income_date` (`income_date`),
  ADD KEY `idx_other_income_category` (`income_category_id`),
  ADD KEY `idx_other_income_currency` (`currency_id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`participant_id`),
  ADD UNIQUE KEY `uq_participant_code` (`participant_code`),
  ADD KEY `idx_participant_nationality` (`nationality_id`);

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
-- Indexes for table `payment_allocations`
--
ALTER TABLE `payment_allocations`
  ADD PRIMARY KEY (`allocation_id`),
  ADD UNIQUE KEY `uq_payment_invoice` (`payment_id`,`invoice_id`),
  ADD KEY `idx_allocation_invoice` (`invoice_id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`quotation_id`),
  ADD UNIQUE KEY `uq_quotation_number` (`quotation_number`),
  ADD KEY `idx_quotation_order` (`order_id`),
  ADD KEY `idx_quotation_customer` (`customer_id`),
  ADD KEY `idx_quotation_contact` (`contact_id`),
  ADD KEY `fk_quotation_status_id` (`quotation_status_id`);

--
-- Indexes for table `quotation_acceptances`
--
ALTER TABLE `quotation_acceptances`
  ADD PRIMARY KEY (`acceptance_id`),
  ADD KEY `idx_acceptances_quotation` (`quotation_id`);

--
-- Indexes for table `quotation_acceptance_items`
--
ALTER TABLE `quotation_acceptance_items`
  ADD PRIMARY KEY (`acceptance_item_id`),
  ADD UNIQUE KEY `uq_acceptance_course` (`acceptance_id`,`quotation_course_id`),
  ADD KEY `idx_acceptance_items_course` (`quotation_course_id`);

--
-- Indexes for table `quotation_courses`
--
ALTER TABLE `quotation_courses`
  ADD PRIMARY KEY (`quotation_course_id`),
  ADD KEY `fk_quotation_courses_course` (`course_id`),
  ADD KEY `idx_quotation_course` (`quotation_id`,`course_id`),
  ADD KEY `idx_quotation_course_venue` (`venue_id`);

--
-- Indexes for table `quotation_documents`
--
ALTER TABLE `quotation_documents`
  ADD PRIMARY KEY (`quotation_document_id`),
  ADD UNIQUE KEY `uq_quotation_document_language` (`quotation_id`,`language_code`),
  ADD KEY `idx_quotation_documents_quotation` (`quotation_id`);

--
-- Indexes for table `quotation_statuses`
--
ALTER TABLE `quotation_statuses`
  ADD PRIMARY KEY (`quotation_status_id`),
  ADD UNIQUE KEY `uq_quotation_status_code` (`status_code`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `uq_roles_code` (`role_code`);

--
-- Indexes for table `specializations`
--
ALTER TABLE `specializations`
  ADD PRIMARY KEY (`specialization_id`),
  ADD UNIQUE KEY `uq_specialization_name` (`specialization_name`);

--
-- Indexes for table `training_courses`
--
ALTER TABLE `training_courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `training_events`
--
ALTER TABLE `training_events`
  ADD PRIMARY KEY (`event_id`),
  ADD UNIQUE KEY `uq_training_event_number` (`event_number`),
  ADD KEY `idx_events_dates` (`start_date`,`end_date`),
  ADD KEY `idx_training_events_venue` (`venue_id`),
  ADD KEY `idx_events_course` (`course_id`),
  ADD KEY `idx_events_quotation_course` (`quotation_course_id`);

--
-- Indexes for table `training_groups`
--
ALTER TABLE `training_groups`
  ADD PRIMARY KEY (`group_id`),
  ADD UNIQUE KEY `uq_group_number` (`group_number`),
  ADD UNIQUE KEY `uq_group_event_pair` (`group_id`,`event_id`),
  ADD UNIQUE KEY `uq_event_customer` (`event_id`,`customer_id`),
  ADD UNIQUE KEY `uq_one_public_group_per_event` (`public_group_event_id`),
  ADD KEY `idx_groups_event` (`event_id`),
  ADD KEY `idx_groups_customer` (`customer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role_id`);

--
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`venue_id`),
  ADD KEY `idx_venues_name` (`venue_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `certificate_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=256;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `currency_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `customer_contacts`
--
ALTER TABLE `customer_contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_payments`
--
ALTER TABLE `customer_payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_instructors`
--
ALTER TABLE `event_instructors`
  MODIFY `event_instructor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  MODIFY `exchange_rate_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `expense_category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `income_categories`
--
ALTER TABLE `income_categories`
  MODIFY `income_category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_agreements`
--
ALTER TABLE `instructor_agreements`
  MODIFY `instructor_agreement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_experience`
--
ALTER TABLE `instructor_experience`
  MODIFY `experience_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_payments`
--
ALTER TABLE `instructor_payments`
  MODIFY `instructor_payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_qualifications`
--
ALTER TABLE `instructor_qualifications`
  MODIFY `instructor_qualification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_payments`
--
ALTER TABLE `invoice_payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nationalities`
--
ALTER TABLE `nationalities`
  MODIFY `nationality_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_statuses`
--
ALTER TABLE `order_statuses`
  MODIFY `order_status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_types`
--
ALTER TABLE `order_types`
  MODIFY `order_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `other_income`
--
ALTER TABLE `other_income`
  MODIFY `income_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `participant_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `payment_allocations`
--
ALTER TABLE `payment_allocations`
  MODIFY `allocation_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `quotation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `quotation_acceptances`
--
ALTER TABLE `quotation_acceptances`
  MODIFY `acceptance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quotation_acceptance_items`
--
ALTER TABLE `quotation_acceptance_items`
  MODIFY `acceptance_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quotation_courses`
--
ALTER TABLE `quotation_courses`
  MODIFY `quotation_course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `quotation_documents`
--
ALTER TABLE `quotation_documents`
  MODIFY `quotation_document_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_statuses`
--
ALTER TABLE `quotation_statuses`
  MODIFY `quotation_status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `specializations`
--
ALTER TABLE `specializations`
  MODIFY `specialization_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `training_courses`
--
ALTER TABLE `training_courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_events`
--
ALTER TABLE `training_events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `training_groups`
--
ALTER TABLE `training_groups`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `venue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_certificates_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `participant_enrollments` (`enrollment_id`);

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `fk_city_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`);

--
-- Constraints for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD CONSTRAINT `fk_course_categories_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `fk_course_categories_course` FOREIGN KEY (`course_id`) REFERENCES `training_courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_contacts`
--
ALTER TABLE `customer_contacts`
  ADD CONSTRAINT `fk_customer_contacts_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_payments`
--
ALTER TABLE `customer_payments`
  ADD CONSTRAINT `fk_customer_payments_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_customer_payments_participant` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`participant_id`);

--
-- Constraints for table `event_instructors`
--
ALTER TABLE `event_instructors`
  ADD CONSTRAINT `fk_event_instructors_event` FOREIGN KEY (`event_id`) REFERENCES `training_events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_event_instructors_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`);

--
-- Constraints for table `exchange_rates`
--
ALTER TABLE `exchange_rates`
  ADD CONSTRAINT `fk_exchange_rates_currency` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`currency_id`);

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `fk_expenses_category` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`expense_category_id`),
  ADD CONSTRAINT `fk_expenses_currency` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`currency_id`);

--
-- Constraints for table `instructor_agreements`
--
ALTER TABLE `instructor_agreements`
  ADD CONSTRAINT `fk_instructor_agreements_event_instructor` FOREIGN KEY (`event_instructor_id`) REFERENCES `event_instructors` (`event_instructor_id`);

--
-- Constraints for table `instructor_courses`
--
ALTER TABLE `instructor_courses`
  ADD CONSTRAINT `fk_instructor_courses_course` FOREIGN KEY (`course_id`) REFERENCES `training_courses` (`course_id`),
  ADD CONSTRAINT `fk_instructor_courses_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_experience`
--
ALTER TABLE `instructor_experience`
  ADD CONSTRAINT `fk_instructor_experience_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_payments`
--
ALTER TABLE `instructor_payments`
  ADD CONSTRAINT `fk_instructor_payments_event_instructor` FOREIGN KEY (`event_instructor_id`) REFERENCES `event_instructors` (`event_instructor_id`);

--
-- Constraints for table `instructor_qualifications`
--
ALTER TABLE `instructor_qualifications`
  ADD CONSTRAINT `fk_instructor_qualifications_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_specializations`
--
ALTER TABLE `instructor_specializations`
  ADD CONSTRAINT `fk_instructor_specializations_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_instructor_specializations_specialization` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`specialization_id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `fk_invoices_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `participant_enrollments` (`enrollment_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_invoices_group` FOREIGN KEY (`group_id`) REFERENCES `training_groups` (`group_id`);

--
-- Constraints for table `invoice_payments`
--
ALTER TABLE `invoice_payments`
  ADD CONSTRAINT `fk_invoice_payments_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`);

--
-- Constraints for table `nationalities`
--
ALTER TABLE `nationalities`
  ADD CONSTRAINT `fk_nationality_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`country_id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_contact` FOREIGN KEY (`contact_id`) REFERENCES `customer_contacts` (`contact_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_orders_status` FOREIGN KEY (`order_status_id`) REFERENCES `order_statuses` (`order_status_id`),
  ADD CONSTRAINT `fk_orders_type` FOREIGN KEY (`order_type_id`) REFERENCES `order_types` (`order_type_id`);

--
-- Constraints for table `other_income`
--
ALTER TABLE `other_income`
  ADD CONSTRAINT `fk_other_income_category` FOREIGN KEY (`income_category_id`) REFERENCES `income_categories` (`income_category_id`),
  ADD CONSTRAINT `fk_other_income_currency` FOREIGN KEY (`currency_id`) REFERENCES `currencies` (`currency_id`);

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `fk_participant_nationality` FOREIGN KEY (`nationality_id`) REFERENCES `nationalities` (`nationality_id`) ON DELETE SET NULL;

--
-- Constraints for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  ADD CONSTRAINT `fk_enrollment_group_event` FOREIGN KEY (`group_id`,`event_id`) REFERENCES `training_groups` (`group_id`, `event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enrollment_participant` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`participant_id`);

--
-- Constraints for table `payment_allocations`
--
ALTER TABLE `payment_allocations`
  ADD CONSTRAINT `fk_allocations_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`),
  ADD CONSTRAINT `fk_allocations_payment` FOREIGN KEY (`payment_id`) REFERENCES `customer_payments` (`payment_id`);

--
-- Constraints for table `quotations`
--
ALTER TABLE `quotations`
  ADD CONSTRAINT `fk_quotation_status_id` FOREIGN KEY (`quotation_status_id`) REFERENCES `quotation_statuses` (`quotation_status_id`),
  ADD CONSTRAINT `fk_quotations_contact` FOREIGN KEY (`contact_id`) REFERENCES `customer_contacts` (`contact_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_quotations_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_quotations_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE SET NULL;

--
-- Constraints for table `quotation_acceptances`
--
ALTER TABLE `quotation_acceptances`
  ADD CONSTRAINT `fk_acceptances_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`quotation_id`) ON UPDATE CASCADE;

--
-- Constraints for table `quotation_acceptance_items`
--
ALTER TABLE `quotation_acceptance_items`
  ADD CONSTRAINT `fk_acceptance_items_course` FOREIGN KEY (`quotation_course_id`) REFERENCES `quotation_courses` (`quotation_course_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_acceptance_items_header` FOREIGN KEY (`acceptance_id`) REFERENCES `quotation_acceptances` (`acceptance_id`) ON UPDATE CASCADE;

--
-- Constraints for table `quotation_courses`
--
ALTER TABLE `quotation_courses`
  ADD CONSTRAINT `fk_quotation_courses_course` FOREIGN KEY (`course_id`) REFERENCES `training_courses` (`course_id`),
  ADD CONSTRAINT `fk_quotation_courses_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`quotation_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_quotation_courses_venue` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`venue_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `quotation_documents`
--
ALTER TABLE `quotation_documents`
  ADD CONSTRAINT `fk_quotation_documents_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`quotation_id`) ON DELETE CASCADE;

--
-- Constraints for table `training_events`
--
ALTER TABLE `training_events`
  ADD CONSTRAINT `fk_training_events_course` FOREIGN KEY (`course_id`) REFERENCES `training_courses` (`course_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_training_events_quotation_course` FOREIGN KEY (`quotation_course_id`) REFERENCES `quotation_courses` (`quotation_course_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_training_events_venue` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`venue_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `training_groups`
--
ALTER TABLE `training_groups`
  ADD CONSTRAINT `fk_training_groups_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_training_groups_event` FOREIGN KEY (`event_id`) REFERENCES `training_events` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
