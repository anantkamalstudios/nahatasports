-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2025 at 05:19 AM
-- Server version: 10.11.15-MariaDB
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nahatasports_nahata`
--

-- --------------------------------------------------------

--
-- Table structure for table `aboutus`
--

CREATE TABLE `aboutus` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `sinhagad_description` text DEFAULT NULL,
  `sinhagad_image` varchar(255) DEFAULT NULL,
  `gangadham_description` text DEFAULT NULL,
  `gangadham_image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aboutus`
--

INSERT INTO `aboutus` (`id`, `title`, `sinhagad_description`, `sinhagad_image`, `gangadham_description`, `gangadham_image`, `created_at`, `updated_at`) VALUES
(1, 'About Us', '<h3 data-start=\"161\" data-end=\"214\" style=\"text-align: left;\"><b>Transforming Future Champions, One Game at a Time</b></h3><p data-start=\"216\" data-end=\"532\" style=\"text-align: left;\">At <strong data-start=\"219\" data-end=\"236\">Nahata Sports</strong>, we\'re on a mission to inspire, train, and empower the next generation of athletes across Maharashtra. With facilities at <strong data-start=\"359\" data-end=\"376\">Sinhagad Road</strong> and <strong data-start=\"381\" data-end=\"400\">Gangadham Chowk</strong>, our multi-center complexes offer world-class training and seamless booking experiences that make sports easily accessible for all.</p><h3 data-start=\"534\" data-end=\"581\" style=\"text-align: left;\"><b>Expert Coaching Across Multiple Disciplines</b></h3><p data-start=\"583\" data-end=\"689\" style=\"text-align: left;\">Our comprehensive programs cater to every skill level—from beginner to advanced. Athletes can choose from:</p><ul><li style=\"text-align: left;\"><strong data-start=\"693\" data-end=\"704\">Cricket</strong> (in partnership with Rajasthan Royals Academy, Pune)</li><li style=\"text-align: left;\"><strong data-start=\"760\" data-end=\"773\">Badminton</strong><strong data-start=\"776\" data-end=\"790\"><br></strong></li><li style=\"text-align: left;\"><strong data-start=\"776\" data-end=\"790\">Basketball</strong><strong data-start=\"793\" data-end=\"804\"><br></strong></li><li style=\"text-align: left;\"><strong data-start=\"793\" data-end=\"804\">Skating</strong><strong data-start=\"807\" data-end=\"817\"><br></strong></li><li style=\"text-align: left;\"><strong data-start=\"807\" data-end=\"817\">Karate</strong><strong data-start=\"820\" data-end=\"837\"><br></strong></li><li style=\"text-align: left;\"><strong data-start=\"820\" data-end=\"837\">Dance &amp; Zumba</strong><strong data-start=\"840\" data-end=\"855\"><br></strong></li><li style=\"text-align: left;\"><strong data-start=\"840\" data-end=\"855\">Fun Fitness</strong> programs for motor skill development in children aged 3+</li>\r\n</ul><p>\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"914\" data-end=\"1093\" style=\"text-align: left;\">Each sport is overseen by experienced coaches who deliver structured training designed to foster growth, skill development, and confidence.</p><p data-start=\"914\" data-end=\"1093\" style=\"text-align: left;\"><br></p><h3 data-start=\"1095\" data-end=\"1131\" style=\"text-align: left;\"><b>Book Your Game Anytime, Anywhere</b></h3><p data-start=\"914\" data-end=\"1093\">\r\n</p><p data-start=\"1133\" data-end=\"1435\" style=\"text-align: left;\">Need a space to play or train? Our <strong data-start=\"1168\" data-end=\"1183\">Book &amp; Play</strong> feature lets you reserve courts and grounds in real time—with hassle-free QR code payments offering fast, secure, and convenient access. Available for sports such as Badminton, Football, Pickleball, and Cricket.</p>', '1754674089_da210bcc85dbdf3b873f.jpg', '<h3 data-start=\"1437\" data-end=\"1488\" style=\"text-align: left;\">Designed for You: Students and Parents Love It!</h3><p data-start=\"1490\" data-end=\"1534\" style=\"text-align: left;\">Our systems are built with families in mind:</p><ul><li style=\"text-align: left;\">Easy access to <strong data-start=\"1552\" data-end=\"1566\">fee status</strong> and receipts</li><li style=\"text-align: left;\"><strong data-start=\"1584\" data-end=\"1607\">Attendance tracking</strong> for students</li><li style=\"text-align: left;\"><strong data-start=\"1625\" data-end=\"1643\">Coach feedback</strong> visibility</li><li style=\"text-align: left;\">A structured <strong data-start=\"1672\" data-end=\"1692\">program timeline</strong> with clear expectations and progress</li>\r\n</ul><p data-start=\"1733\" data-end=\"1770\" style=\"text-align: left;\"><b style=\"font-size: 1.75rem;\">Community, Events &amp; Updates You Don’t Want to Miss</b></p><p data-start=\"1828\" data-end=\"1906\" style=\"text-align: left;\">We’re more than just a sports center—we’re a community. Stay in the loop with:</p><ul><li style=\"text-align: left;\"><strong data-start=\"1909\" data-end=\"1932\">Free training camps</strong> for skill-building</li><li style=\"text-align: left;\"><strong data-start=\"1956\" data-end=\"1971\">Tournaments</strong> to showcase talent</li><li style=\"text-align: left;\"><strong data-start=\"1995\" data-end=\"2014\">WhatsApp alerts</strong> for updates and announcements</li><li style=\"text-align: left;\"><strong data-start=\"2049\" data-end=\"2087\">Holiday and schedule notifications</strong> to plan ahead</li>\r\n</ul><h3 data-start=\"2148\" data-end=\"2178\" style=\"text-align: left;\"><b>Why Choose Nahata Sports?</b></h3><p data-start=\"2180\" data-end=\"2258\" style=\"text-align: left;\">Whether it’s competitive training or casual fitness, Nahata Sports brings you:</p><ul><li style=\"text-align: left;\">Convenient locations in Pune with modern amenities</li><li style=\"text-align: left;\">Expert instructors across multiple sports</li><li style=\"text-align: left;\">Simplified booking and payment systems</li><li style=\"text-align: left;\">A supportive environment for athletes of all ages</li><li style=\"text-align: left;\">Strong focus on progress, community, and real-time communication</li></ul>', '1754674184_66368e5e4ba2b91dc4d8.png', '2025-07-21 12:07:35', '2025-08-08 22:59:44');

-- --------------------------------------------------------

--
-- Table structure for table `about_us_centers`
--

CREATE TABLE `about_us_centers` (
  `id` int(11) NOT NULL,
  `center_name` varchar(255) NOT NULL,
  `sub_heading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT 'Contact Us',
  `button_link` varchar(255) DEFAULT 'contact',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `about_us_centers`
--

INSERT INTO `about_us_centers` (`id`, `center_name`, `sub_heading`, `description`, `image`, `button_text`, `button_link`, `created_at`, `updated_at`) VALUES
(4, 'Sinhagad Road', 'About Nahata Sports Complex', '<p class=\"mb-3\" style=\"line-height: 1.7; font-family: Poppins; background-color: rgb(247, 247, 247); color: rgb(85, 85, 85);\">Nahata Sports Complex is a premier facility dedicated to promoting sports and fitness in our community. Our mission is to provide top-quality training, world-class facilities, and a safe environment for athletes of all levels to achieve their potential.</p><p class=\"mb-3\" style=\"line-height: 1.7; font-family: Poppins; background-color: rgb(247, 247, 247); color: rgb(85, 85, 85);\">With multiple branches across the city, we offer coaching in various sports, state-of-the-art equipment, and host tournaments to encourage competitive spirit. Our team of certified coaches is committed to guiding every athlete to success while fostering teamwork and discipline.</p>', 'uploads/about_us/1755603856_efbe4ebe9b19e8ec5ceb.jpg', 'Contact Us', 'contact', '2025-08-14 03:46:29', '2025-08-19 11:44:16');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(256) NOT NULL,
  `phone` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `email` varchar(256) NOT NULL,
  `password` varchar(256) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`user_id`, `full_name`, `phone`, `username`, `email`, `password`, `type`, `insert_timestamp`, `update_timestamp`) VALUES
(18, 'admin', '8459060491', 'admin@gmail.com', 'admin@gmail.com', '$2y$10$pBA7fR0YIOIPpRrLHpV4FO.eRWMz5AKJ/j3ekqTkaOfaUWVHP8a4S', NULL, '2025-07-08 12:36:36', '2025-07-08 12:36:36');

-- --------------------------------------------------------

--
-- Table structure for table `all_venues`
--

CREATE TABLE `all_venues` (
  `user_id` int(11) NOT NULL,
  `add_venue_name` varchar(256) NOT NULL,
  `address` text NOT NULL,
  `details` varchar(256) NOT NULL,
  `venue_photo` varchar(256) NOT NULL,
  `map` varchar(256) NOT NULL,
  `location` varchar(256) NOT NULL,
  `select_amenity_name` varchar(256) NOT NULL,
  `select_sports_name` varchar(256) NOT NULL,
  `select_court_name` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `all_venues`
--

INSERT INTO `all_venues` (`user_id`, `add_venue_name`, `address`, `details`, `venue_photo`, `map`, `location`, `select_amenity_name`, `select_sports_name`, `select_court_name`, `insert_timestamp`, `update_timestamp`) VALUES
(1, 'football123', 'cidco', 'Start typing here... xyz', '1744785775.png', 'ganesh chowk', 'nashik', 'priyanka', 'basket-ball', 'foot-ball', '2025-04-16 06:42:55', '2025-04-16 06:42:55');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `coach_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent','Holiday') DEFAULT 'Absent',
  `remarks` varchar(255) DEFAULT NULL,
  `attendance_time` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `coach_id`, `attendance_date`, `status`, `remarks`, `attendance_time`, `created_at`) VALUES
(1, 262, 252, '2025-11-02', 'Absent', NULL, '0000-00-00 00:00:00', '2025-11-03 06:09:35'),
(2, 262, 252, '2025-11-04', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-03 06:15:58'),
(3, 262, 252, '2025-11-06', 'Holiday', NULL, '0000-00-00 00:00:00', '2025-11-03 06:26:46'),
(4, 262, 252, '2025-11-03', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-03 07:15:38'),
(5, 259, 252, '2025-11-03', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-03 13:12:54'),
(6, 260, 252, '2025-11-03', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-03 13:12:54'),
(7, 260, 252, '2025-11-07', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-07 13:01:34'),
(8, 260, 252, '2025-11-08', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-08 04:45:18'),
(9, 1, 3, '2025-11-11', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-11 07:15:37'),
(10, 2, 3, '2025-11-11', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-11 07:15:37'),
(12, 259, 252, '2025-11-11', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-11 08:12:36'),
(13, 260, 252, '2025-11-11', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-11 08:12:36'),
(14, 259, 252, '2025-11-26', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-11 08:12:43'),
(15, 260, 252, '2025-11-26', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-11 08:12:43'),
(16, 262, 252, '2025-11-26', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-11 08:12:43'),
(28, 260, 252, '2025-11-18', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-18 09:14:08'),
(29, 262, 252, '2025-11-18', 'Present', NULL, '0000-00-00 00:00:00', '2025-11-18 09:53:33');

-- --------------------------------------------------------

--
-- Table structure for table `batch`
--

CREATE TABLE `batch` (
  `id` int(11) NOT NULL,
  `sport_id` int(11) NOT NULL,
  `coach_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `month` varchar(255) DEFAULT NULL,
  `age_group` varchar(255) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `days` varchar(255) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batch`
--

INSERT INTO `batch` (`id`, `sport_id`, `coach_id`, `name`, `month`, `age_group`, `duration`, `days`, `start_time`, `end_time`, `price`, `created_at`, `updated_at`) VALUES
(161, 53, 46, '5 Days Batch', '2025-08', '5-10-20', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '05:00:00', '08:00:00', 1000.00, '2025-08-14 15:29:18', '2025-08-14 15:29:18'),
(162, 53, 46, '3 Days Batch', '2025-08', '5-20', '', 'Monday,Wednesday,Friday', '05:00:00', '08:00:00', 800.00, '2025-08-14 15:29:18', '2025-08-14 15:29:18'),
(170, 51, 36, 'Mix batch (for 2 Days)', '2025-08', '5-10', '', 'Tuesday,Thursday', '07:00:00', '08:00:00', 1600.00, '2025-08-14 15:49:56', '2025-08-14 15:49:56'),
(171, 51, 36, 'Beginner (for 2 Days)', '2025-08', '5-10', '', 'Saturday,Sunday', '08:00:00', '09:00:00', 1600.00, '2025-08-14 15:49:56', '2025-08-14 15:49:56'),
(172, 51, 36, 'Semi-Advance (for 2 Days)', '2025-08', '10-20', '', 'Saturday,Sunday', '05:00:00', '06:00:00', 1600.00, '2025-08-14 15:49:56', '2025-08-14 15:49:56'),
(173, 51, 36, ' Beginner (Mix Batch - for 2 Days)', '2025-08', '10-20', '', 'Saturday,Sunday', '06:00:00', '07:00:00', 1600.00, '2025-08-14 15:49:56', '2025-08-14 15:49:56'),
(179, 57, 47, 'Zumba', '2025-08', '', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '18:00:00', '19:00:00', 1600.00, '2025-08-19 10:51:00', '2025-08-19 10:51:00'),
(180, 57, 47, 'Lavani Regular classes', '2025-08', '', '', 'Saturday,Sunday', '17:00:00', '18:30:00', 1600.00, '2025-08-19 10:51:00', '2025-08-19 10:51:00'),
(181, 57, 47, 'Kids Regular batch', '2025-08', '', '', 'Thursday,Friday', '19:00:00', '20:00:00', 1250.00, '2025-08-19 10:51:00', '2025-08-19 10:51:00'),
(182, 57, 47, 'Adults Regular Batch', '2025-08', '', '', 'Tuesday,Wednesday,Thursday', '20:00:00', '21:00:00', 1600.00, '2025-08-19 10:51:00', '2025-08-19 10:51:00'),
(188, 54, 36, 'Beginner (Adults)', '2025-08', 'Up to 20yr', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '07:00:00', '08:00:00', 3000.00, '2025-08-19 14:47:42', '2025-08-19 14:47:42'),
(189, 54, 36, 'Beginner (Adults)', '2025-08', 'Up to 20yr', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '08:00:00', '09:00:00', 3000.00, '2025-08-19 14:47:42', '2025-08-19 14:47:42'),
(190, 54, 36, 'Beginner (Mix Age)', '2025-08', 'Up to 20yr', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '05:00:00', '06:00:00', 2500.00, '2025-08-19 14:47:42', '2025-08-19 14:47:42'),
(191, 54, 36, 'Intermediate (Mix Age)', '2025-08', 'Up to 20yr', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '06:00:00', '07:00:00', 2500.00, '2025-08-19 14:47:42', '2025-08-19 14:47:42'),
(192, 54, 36, 'Advanced (Mix Age)', '2025-08', 'Up to 20yr', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '07:00:00', '08:00:00', 3000.00, '2025-08-19 14:47:42', '2025-08-19 14:47:42'),
(193, 40, 29, 'Regular Batch 1', '2025-07', 'Up to 20yr', '', 'Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday', '06:30:00', '08:30:00', 5000.00, '2025-08-19 15:17:59', '2025-08-19 15:17:59'),
(194, 40, 29, 'Regular Batch 2', '2025-07', 'Up to 20yr', '', 'Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday', '04:30:00', '06:30:00', 5000.00, '2025-08-19 15:17:59', '2025-08-19 15:17:59'),
(195, 40, 29, 'Weekend Batch 1', '2025-07', 'Up to 20yr', '', 'Saturday,Sunday', '06:30:00', '08:30:00', 1000.00, '2025-08-19 15:17:59', '2025-08-19 15:17:59'),
(196, 40, 29, 'Weekend Batch 2', '2025-07', 'Up to 20yr', '', 'Saturday,Sunday', '04:30:00', '06:30:00', 1000.00, '2025-08-19 15:17:59', '2025-08-19 15:17:59'),
(198, 48, 35, 'Beginner (Mix Age)', '2025-08', 'Mix Age', '', 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday', '07:00:00', '08:00:00', 1500.00, '2025-10-11 10:54:17', '2025-10-11 10:54:17'),
(199, 48, 35, 'Beginner (Below 10 yrs)', '2025-08', 'Below 10 yrs', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '05:00:00', '06:00:00', 1500.00, '2025-10-11 10:54:17', '2025-10-11 10:54:17'),
(200, 48, 35, 'Intermediate (Above 10 yrs)', '2025-08', 'Above 10 yrs', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '06:00:00', '07:00:00', 1500.00, '2025-10-11 10:54:17', '2025-10-11 10:54:17'),
(201, 48, 35, 'Intermediate', '2025-08', 'Below 10yrs', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '06:00:00', '07:00:00', 1500.00, '2025-10-11 10:54:17', '2025-10-11 10:54:17'),
(202, 48, 35, 'Intermediate', '2025-08', 'Above 13yrs', '', 'Monday,Tuesday,Wednesday,Thursday,Friday', '06:45:00', '07:45:00', 1000.00, '2025-10-11 10:54:17', '2025-10-11 10:54:17');

-- --------------------------------------------------------

--
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `user_id` int(11) NOT NULL,
  `batch_name` varchar(256) NOT NULL,
  `coaching` varchar(256) NOT NULL,
  `age_group` varchar(256) NOT NULL,
  `difficulty_level` varchar(256) NOT NULL,
  `batch_type` varchar(256) NOT NULL,
  `select_venues` varchar(256) NOT NULL,
  `fees` varchar(256) NOT NULL,
  `start_date` varchar(256) NOT NULL,
  `end_date` varchar(256) NOT NULL,
  `start_time` varchar(256) NOT NULL,
  `end_time` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batches`
--

INSERT INTO `batches` (`user_id`, `batch_name`, `coaching`, `age_group`, `difficulty_level`, `batch_type`, `select_venues`, `fees`, `start_date`, `end_date`, `start_time`, `end_time`, `insert_timestamp`, `update_timestamp`) VALUES
(1, 'cricket', ' Kids Fitness - For Small Kids from 2.5 Years to 5 Years ', '2', 'Intermediate', 'Group', ' Nahata Sports Complex- Sinhgad Rd ', '400', '2025-04-19', '2025-04-10', '17:27', '17:27', '2025-04-15 10:57:22', '2025-04-15 10:57:22'),
(2, 'foot-ball', ' Cricket Coaching ', '5', 'Biginner', 'Single', ' Nahata Sports Complex- Gangadham Chowk  ', '500', '2025-04-18', '2025-05-11', '14:51', '14:51', '2025-04-15 14:21:25', '2025-04-15 14:21:25');

-- --------------------------------------------------------

--
-- Table structure for table `blocked_slots`
--

CREATE TABLE `blocked_slots` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `court_name` varchar(255) NOT NULL,
  `slot_time` varchar(50) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `blocked_slots`
--

INSERT INTO `blocked_slots` (`id`, `date`, `court_name`, `slot_time`, `reason`, `created_by`, `created_at`) VALUES
(1, '2025-11-18', 'Badminton Court 1', '9:00 AM TO 10:00 AM', '', NULL, '2025-11-18 06:07:03'),
(4, '2025-02-10', 'Badminton Court 1', '10:00 AM TO 11:00 AM', 'Maintenance', NULL, '2025-11-18 06:09:14');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `category_id`, `title`, `slug`, `content`, `image`, `status`, `created_at`, `updated_at`) VALUES
(10, 10, 'How India Can Build World-Class Sports Infrastructure by 2036', 'how-india-can-build-world-class-sports-infrastructure-by-2036', '<p>\r\n</p><h4 data-start=\"4715\" data-end=\"4746\"></h4><p></p><p data-start=\"4464\" data-end=\"4713\">India’s journey to hosting the 2036 Olympics will depend heavily on one factor—sports infrastructure. Currently, the nation has a few international stadiums but lacks the breadth and quality required for an event of this scale.</p><h1 class=\"\">Modern Stadiums &amp; Arenas</h1><p>\r\n</p><h4 data-start=\"4951\" data-end=\"4988\"></h4><p></p><p data-start=\"4747\" data-end=\"4949\">Cities like Delhi, Mumbai, and Ahmedabad will need state-of-the-art venues for athletics, swimming, gymnastics, and indoor sports. Lessons can be taken from Tokyo and Beijing’s Olympic infrastructure.</p><p data-start=\"4747\" data-end=\"4949\">\r\n</p><p data-start=\"4989\" data-end=\"5166\"></p><p></p><h2 class=\"\">Grassroots Training Facilities</h2><p>\r\n</p><h4 data-start=\"5168\" data-end=\"5197\"></h4><p></p><p data-start=\"4989\" data-end=\"5166\">It is not enough to build stadiums for show. The true legacy lies in creating academies and local training centers where young athletes can train with international standards.</p><p data-start=\"4989\" data-end=\"5166\">\r\n</p><p data-start=\"5198\" data-end=\"5330\"></p><p></p><h2 class=\"\">Technology Integration</h2><p>\r\n</p><h4 data-start=\"5332\" data-end=\"5359\"></h4><p></p><p data-start=\"5198\" data-end=\"5330\">From data-driven performance analysis to AI-powered injury management, India must invest in sports technology to compete globally.</p><p data-start=\"5198\" data-end=\"5330\">\r\n</p><p data-start=\"5360\" data-end=\"5502\"></p><p></p><h2 class=\"\">Eco-Friendly Designs</h2><p>\r\n<p data-start=\"5504\" data-end=\"5655\"></p></p><p data-start=\"5360\" data-end=\"5502\">Modern Olympics focus on sustainability. Green energy stadiums, recyclable materials, and eco-friendly transport systems must be a priority.</p><h2 class=\"\">Conclusion</h2><p data-start=\"5504\" data-end=\"5655\">Building world-class infrastructure is not just about hosting—it’s about creating a permanent foundation for India’s sporting future.</p>', '1756708913_31cb6f3bc0866d85c8b4.jpg', NULL, '2025-08-31 10:24:18', '2025-09-01 12:13:00'),
(11, 10, 'The Role of Technology in Shaping India’s Olympic Journey', 'the-role-of-technology-in-shaping-indias-olympic-journey', '<h1 data-start=\"366\" data-end=\"428\" class=\"\">How Local Sports Academies Can Help India Win Gold in 2036</h1><p data-start=\"430\" data-end=\"793\">India’s dream of becoming a global sporting powerhouse has never been stronger. With the growing discussions about hosting the <strong data-start=\"557\" data-end=\"586\">Olympics in India in 2036</strong>, the country stands at a turning point. Winning gold medals on home soil would not only be a matter of national pride but also a reflection of years of preparation, investment, and grassroots development.</p><p data-start=\"795\" data-end=\"1063\">But where does this journey begin? The answer lies in <strong data-start=\"849\" data-end=\"875\">local sports academies</strong> across India. These academies act as the backbone of Indian sports training, nurturing raw talent, shaping discipline, and producing athletes who can shine on the world’s biggest stage.</p><p data-start=\"1065\" data-end=\"1266\">In this blog, we’ll explore how <strong data-start=\"1097\" data-end=\"1132\">local sports academies in India</strong> can pave the road to Olympic success in 2036, the challenges they face, and what steps must be taken today to secure gold tomorrow.</p><h2 data-start=\"1273\" data-end=\"1319\" class=\"\">Why 2036 Could Be India’s Golden Olympics</h2><p data-start=\"1321\" data-end=\"1581\">Hosting the Olympics is about more than infrastructure. It’s about proving to the world that the nation is ready to compete at the highest level. If India hosts the 2036 Games, it will also shoulder the responsibility of delivering its best-ever performance.</p><p data-start=\"1583\" data-end=\"1854\">Currently, India’s Olympic medal tally lags behind sporting giants like the USA, China, and Japan. However, with <strong data-start=\"1696\" data-end=\"1719\">11 years to prepare</strong>, the right investments in <strong data-start=\"1746\" data-end=\"1772\">Indian sports training</strong> could make 2036 the year India breaks into the global top 5 medal-winners list.</p><p data-start=\"1856\" data-end=\"1931\">And the foundation for this ambition rests in <strong data-start=\"1902\" data-end=\"1928\">local sports academies</strong>.</p><h2 data-start=\"1938\" data-end=\"1996\">The Role of Local Sports Academies in Olympic Success</h2><h3 data-start=\"1998\" data-end=\"2050\">1. <strong data-start=\"2005\" data-end=\"2048\">Talent Identification at the Grassroots</strong></h3><p data-start=\"2051\" data-end=\"2262\">India is a country of 1.4 billion people, yet only a fraction of its talent is tapped for competitive sports. Local sports academies play a key role in spotting hidden potential in villages, towns, and cities.</p><ul data-start=\"2264\" data-end=\"2431\">\r\n<li data-start=\"2264\" data-end=\"2313\">\r\n<p data-start=\"2266\" data-end=\"2313\">Rural kids with natural stamina for athletics</p>\r\n</li>\r\n<li data-start=\"2314\" data-end=\"2365\">\r\n<p data-start=\"2316\" data-end=\"2365\">Urban children excelling in badminton or tennis</p>\r\n</li>\r\n<li data-start=\"2366\" data-end=\"2431\">\r\n<p data-start=\"2368\" data-end=\"2431\">Teens showing early promise in boxing, wrestling, or shooting</p>\r\n</li>\r\n</ul><p data-start=\"2433\" data-end=\"2513\">Without academies at the grassroots level, much of this talent goes unnoticed.</p><h3 data-start=\"2520\" data-end=\"2574\">2. <strong data-start=\"2527\" data-end=\"2572\">Providing Access to Professional Training</strong></h3><p data-start=\"2575\" data-end=\"2748\">A major challenge in India is that raw talent often remains raw. Children with extraordinary potential fail to grow due to lack of structured <strong data-start=\"2717\" data-end=\"2745\">sports training in India</strong>.</p><p data-start=\"2750\" data-end=\"2776\">Local academies provide:</p><ul data-start=\"2777\" data-end=\"2971\">\r\n<li data-start=\"2777\" data-end=\"2837\">\r\n<p data-start=\"2779\" data-end=\"2837\">Certified coaches with international training experience</p>\r\n</li>\r\n<li data-start=\"2838\" data-end=\"2868\">\r\n<p data-start=\"2840\" data-end=\"2868\">Regular practice schedules</p>\r\n</li>\r\n<li data-start=\"2869\" data-end=\"2914\">\r\n<p data-start=\"2871\" data-end=\"2914\">Fitness, nutrition, and recovery programs</p>\r\n</li>\r\n<li data-start=\"2915\" data-end=\"2971\">\r\n<p data-start=\"2917\" data-end=\"2971\">Exposure to tournaments at district and state levels</p>\r\n</li>\r\n</ul><p data-start=\"2973\" data-end=\"3063\">This structured training bridges the gap between “raw talent” and “world-class athlete.”</p><h3 data-start=\"3070\" data-end=\"3120\">3. <strong data-start=\"3077\" data-end=\"3118\">Affordability &amp; Accessibility for All</strong></h3><p data-start=\"3121\" data-end=\"3292\">Elite sports facilities in metros are often too expensive. But <strong data-start=\"3184\" data-end=\"3233\">local academies in semi-urban and rural areas</strong> provide cost-effective training that reaches the masses.</p><p data-start=\"3294\" data-end=\"3308\">For example:</p><ul data-start=\"3309\" data-end=\"3565\">\r\n<li data-start=\"3309\" data-end=\"3393\">\r\n<p data-start=\"3311\" data-end=\"3393\">A child in Pune training at a local badminton academy may rise to national level</p>\r\n</li>\r\n<li data-start=\"3394\" data-end=\"3473\">\r\n<p data-start=\"3396\" data-end=\"3473\">A wrestling academy in Haryana might produce the next Olympic gold medalist</p>\r\n</li>\r\n<li data-start=\"3474\" data-end=\"3565\">\r\n<p data-start=\"3476\" data-end=\"3565\">Affordable cricket and athletics programs in small towns give equal chances to everyone</p>\r\n</li>\r\n</ul><p data-start=\"3567\" data-end=\"3628\">This inclusivity is vital for expanding India’s medal pool.</p><h3 data-start=\"3635\" data-end=\"3692\">4. <strong data-start=\"3642\" data-end=\"3690\">Sports-Specific Academies for Specialization</strong></h3><p data-start=\"3693\" data-end=\"3925\">One of the reasons nations like China and Japan excel at the Olympics is <strong data-start=\"3766\" data-end=\"3790\">early specialization</strong>. Local academies focusing on a single sport — like shooting in Maharashtra, wrestling in Haryana, or hockey in Odisha — are crucial.</p><p data-start=\"3927\" data-end=\"3954\">By 2036, India must have:</p><ul data-start=\"3955\" data-end=\"4149\">\r\n<li data-start=\"3955\" data-end=\"4003\">\r\n<p data-start=\"3957\" data-end=\"4003\">Athletics and track academies in every state</p>\r\n</li>\r\n<li data-start=\"4004\" data-end=\"4052\">\r\n<p data-start=\"4006\" data-end=\"4052\">Boxing and wrestling hubs across North India</p>\r\n</li>\r\n<li data-start=\"4053\" data-end=\"4097\">\r\n<p data-start=\"4055\" data-end=\"4097\">Badminton and tennis academies in metros</p>\r\n</li>\r\n<li data-start=\"4098\" data-end=\"4149\">\r\n<p data-start=\"4100\" data-end=\"4149\">Shooting academies in states with proven talent</p>\r\n</li>\r\n</ul><p data-start=\"4151\" data-end=\"4231\">This sport-specific focus ensures that athletes master their discipline early.</p><h3 data-start=\"4238\" data-end=\"4284\">5. <strong data-start=\"4245\" data-end=\"4282\">Mental Strength &amp; Olympic Mindset</strong></h3><p data-start=\"4285\" data-end=\"4414\">Winning at the Olympics is not just about physical strength; it’s about <strong data-start=\"4357\" data-end=\"4378\">mental resilience</strong>. Local academies can incorporate:</p><ul data-start=\"4415\" data-end=\"4521\">\r\n<li data-start=\"4415\" data-end=\"4445\">\r\n<p data-start=\"4417\" data-end=\"4445\">Sports psychology programs</p>\r\n</li>\r\n<li data-start=\"4446\" data-end=\"4479\">\r\n<p data-start=\"4448\" data-end=\"4479\">Meditation and focus training</p>\r\n</li>\r\n<li data-start=\"4480\" data-end=\"4521\">\r\n<p data-start=\"4482\" data-end=\"4521\">Pressure handling during competitions</p>\r\n</li>\r\n</ul><p data-start=\"4523\" data-end=\"4651\">If introduced at academy level, these techniques will prepare athletes for the pressure of representing India at home in 2036.</p><h2 data-start=\"4658\" data-end=\"4714\">Challenges Faced by Local Sports Academies in India</h2><p data-start=\"4716\" data-end=\"4784\">Despite their importance, local academies face several roadblocks:</p><ol data-start=\"4786\" data-end=\"5297\">\r\n<li data-start=\"4786\" data-end=\"4902\">\r\n<p data-start=\"4789\" data-end=\"4902\"><strong data-start=\"4789\" data-end=\"4807\">Funding Issues</strong> – Many academies struggle with limited budgets, poor infrastructure, and outdated equipment.</p>\r\n</li>\r\n<li data-start=\"4903\" data-end=\"4995\">\r\n<p data-start=\"4906\" data-end=\"4995\"><strong data-start=\"4906\" data-end=\"4935\">Lack of Qualified Coaches</strong> – International-standard coaching is rare in small towns.</p>\r\n</li>\r\n<li data-start=\"4996\" data-end=\"5092\">\r\n<p data-start=\"4999\" data-end=\"5092\"><strong data-start=\"4999\" data-end=\"5019\">Parental Mindset</strong> – Parents still prioritize academics over sports, leading to dropouts.</p>\r\n</li>\r\n<li data-start=\"5093\" data-end=\"5189\">\r\n<p data-start=\"5096\" data-end=\"5189\"><strong data-start=\"5096\" data-end=\"5121\">Unequal Opportunities</strong> – Rural talent often gets left behind compared to urban athletes.</p>\r\n</li>\r\n<li data-start=\"5190\" data-end=\"5297\">\r\n<p data-start=\"5193\" data-end=\"5297\"><strong data-start=\"5193\" data-end=\"5223\">Limited Government Support</strong> – Schemes exist, but execution at the grassroots level is inconsistent.</p>\r\n</li>\r\n</ol><p data-start=\"5299\" data-end=\"5400\">If India wants to aim for Olympic glory in 2036, these challenges must be systematically addressed.</p><h2 data-start=\"5407\" data-end=\"5477\">Success Stories: How Local Academies Already Shaped Indian Sports</h2><p data-start=\"5479\" data-end=\"5565\">India already has examples where <strong data-start=\"5512\" data-end=\"5562\">local academies have produced global champions</strong>:</p><ul data-start=\"5567\" data-end=\"5925\">\r\n<li data-start=\"5567\" data-end=\"5669\">\r\n<p data-start=\"5569\" data-end=\"5669\"><strong data-start=\"5569\" data-end=\"5611\">Pullela Gopichand Academy (Hyderabad):</strong> Produced PV Sindhu, Saina Nehwal, and Kidambi Srikanth.</p>\r\n</li>\r\n<li data-start=\"5670\" data-end=\"5747\">\r\n<p data-start=\"5672\" data-end=\"5747\"><strong data-start=\"5672\" data-end=\"5710\">Mary Kom Boxing Academy (Manipur):</strong> Nurtured world-class women boxers.</p>\r\n</li>\r\n<li data-start=\"5748\" data-end=\"5834\">\r\n<p data-start=\"5750\" data-end=\"5834\"><strong data-start=\"5750\" data-end=\"5781\">Chandgi Ram Akhara (Delhi):</strong> Produced medal-winning wrestlers for the Olympics.</p>\r\n</li>\r\n<li data-start=\"5835\" data-end=\"5925\">\r\n<p data-start=\"5837\" data-end=\"5925\"><strong data-start=\"5837\" data-end=\"5888\">Prakash Padukone Badminton Academy (Bengaluru):</strong> Built India’s badminton dominance.</p>\r\n</li>\r\n</ul><p data-start=\"5927\" data-end=\"6015\">These academies show what’s possible when structured training meets raw Indian talent.</p><h2 data-start=\"6022\" data-end=\"6065\">Roadmap to 2036: What Needs to Be Done</h2><p data-start=\"6067\" data-end=\"6175\">For <strong data-start=\"6071\" data-end=\"6102\">India’s Olympic medal tally</strong> to skyrocket in 2036, here’s what must happen through local academies:</p><ol data-start=\"6177\" data-end=\"6844\">\r\n<li data-start=\"6177\" data-end=\"6287\">\r\n<p data-start=\"6180\" data-end=\"6287\"><strong data-start=\"6180\" data-end=\"6217\">Government + Private Partnerships</strong> – Corporates should adopt academies for funding and infrastructure.</p>\r\n</li>\r\n<li data-start=\"6288\" data-end=\"6372\">\r\n<p data-start=\"6291\" data-end=\"6372\"><strong data-start=\"6291\" data-end=\"6318\">Coach Training Programs</strong> – Train local coaches with international expertise.</p>\r\n</li>\r\n<li data-start=\"6373\" data-end=\"6484\">\r\n<p data-start=\"6376\" data-end=\"6484\"><strong data-start=\"6376\" data-end=\"6413\">Early Talent Scouting (Ages 8–12)</strong> – Schools and academies should collaborate for early identification.</p>\r\n</li>\r\n<li data-start=\"6485\" data-end=\"6614\">\r\n<p data-start=\"6488\" data-end=\"6614\"><strong data-start=\"6488\" data-end=\"6525\">Specialized Facilities per Region</strong> – Promote state-wise sports strengths (boxing in Haryana, archery in Jharkhand, etc.).</p>\r\n</li>\r\n<li data-start=\"6615\" data-end=\"6734\">\r\n<p data-start=\"6618\" data-end=\"6734\"><strong data-start=\"6618\" data-end=\"6649\">Nutrition &amp; Medical Support</strong> – Provide diet plans, physiotherapy, and injury recovery systems at academy level.</p>\r\n</li>\r\n<li data-start=\"6735\" data-end=\"6844\">\r\n<p data-start=\"6738\" data-end=\"6844\"><strong data-start=\"6738\" data-end=\"6774\">Digital Platforms for Monitoring</strong> – Use apps and AI to track athlete progress across local academies.</p>\r\n</li>\r\n</ol><p data-start=\"6846\" data-end=\"6953\">By aligning local academies with a national <strong data-start=\"6890\" data-end=\"6910\">Vision 2036 plan</strong>, India can ensure consistent medal wins.</p><h2 data-start=\"6960\" data-end=\"7006\">Conclusion: Local Academies, Global Glory</h2><p data-start=\"7008\" data-end=\"7231\">The journey to Olympic gold in 2036 starts not in stadiums or government offices but in <strong data-start=\"7096\" data-end=\"7135\">local sports academies across India</strong>. These centers of training, discipline, and opportunity are where future Olympians will rise.</p><p data-start=\"7233\" data-end=\"7391\">With the right investments, support, and vision, <strong data-start=\"7282\" data-end=\"7308\">Indian sports training</strong> at the grassroots level can transform the dream of Olympic success into reality.</p><p data-start=\"5985\" data-end=\"6121\" class=\"\">\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"7393\" data-end=\"7596\">As India prepares to possibly host the <strong data-start=\"7432\" data-end=\"7465\">Olympics in Ahmedabad in 2036</strong>, the question is not whether we can win gold — but how many. And the answer lies in empowering <strong data-start=\"7561\" data-end=\"7587\">local sports academies</strong> today.</p>', '1756795079_a1efde1be95dde7b594f.jpg', NULL, '2025-09-01 12:16:42', '2025-09-02 12:07:59'),
(18, 11, '2036 Olympics: What it Means for Youth Sports in India', '2036-olympics-what-it-means-for-youth-sports-in-india', '<h2 data-start=\"212\" data-end=\"229\">Introduction</h2><p data-start=\"230\" data-end=\"704\">India is buzzing with anticipation around the possibility of hosting the <strong data-start=\"303\" data-end=\"320\">2036 Olympics</strong>. While official confirmation is yet to come, the conversation itself has already sparked excitement across the nation. Beyond the grandeur of stadiums, ceremonies, and medals, one of the most critical aspects of this vision lies in <strong data-start=\"553\" data-end=\"581\">youth sports development</strong>. The future of Indian sports rests in how well we prepare our young athletes today to compete at global levels tomorrow.</p><p data-start=\"706\" data-end=\"879\">In this blog, we explore what the 2036 Olympics could mean for <strong data-start=\"769\" data-end=\"804\">youth Olympic training in India</strong> and how this moment can transform the entire <strong data-start=\"850\" data-end=\"876\">sports future of India</strong>.</p><h2 data-start=\"886\" data-end=\"948\">The Growing Importance of Youth Olympic Training in India</h2><p data-start=\"949\" data-end=\"1182\">For India to shine at the Olympics, the focus must begin at the grassroots. Currently, sports like cricket dominate the country’s attention, but with global aspirations, India must build systems that support multi-sport excellence.</p><p data-start=\"1184\" data-end=\"1246\">Youth Olympic training in India will play a pivotal role in:</p><ul data-start=\"1247\" data-end=\"1489\">\r\n<li data-start=\"1247\" data-end=\"1322\">\r\n<p data-start=\"1249\" data-end=\"1322\"><strong data-start=\"1249\" data-end=\"1277\">Identifying talent early</strong> through school-level and academy programs.</p>\r\n</li>\r\n<li data-start=\"1323\" data-end=\"1407\">\r\n<p data-start=\"1325\" data-end=\"1407\"><strong data-start=\"1325\" data-end=\"1345\">Nurturing skills</strong> with advanced coaching, nutrition, and mental conditioning.</p>\r\n</li>\r\n<li data-start=\"1408\" data-end=\"1489\">\r\n<p data-start=\"1410\" data-end=\"1489\"><strong data-start=\"1410\" data-end=\"1432\">Providing exposure</strong> via regional, national, and international tournaments.</p>\r\n</li>\r\n</ul><p data-start=\"1491\" data-end=\"1706\">Sports such as athletics, badminton, wrestling, hockey, boxing, and swimming have already proven India’s potential. With structured youth development, these sports can produce consistent Olympic medalists by 2036.</p><h2 data-start=\"1713\" data-end=\"1776\">How the 2036 Olympics Can Shape the Sports Future of India</h2><h3 data-start=\"1778\" data-end=\"1811\">1. Infrastructure Expansion</h3><p data-start=\"1812\" data-end=\"2049\">Preparing for 2036 will drive massive investment in <strong data-start=\"1864\" data-end=\"1916\">stadiums, training centers, and sports complexes</strong> across India. This infrastructure won’t just serve professional athletes but also encourage youth participation at the grassroots.</p><h3 data-start=\"2051\" data-end=\"2087\">2. Policy &amp; Government Support</h3><p data-start=\"2088\" data-end=\"2351\">The government is already pushing programs like <strong data-start=\"2136\" data-end=\"2151\">Khelo India</strong> and <strong data-start=\"2156\" data-end=\"2195\">Target Olympic Podium Scheme (TOPS)</strong>. With the Olympics on the horizon, such initiatives will expand, providing scholarships, sponsorships, and global-level coaching access for young talent.</p><h3 data-start=\"2353\" data-end=\"2389\">3. Rise of Multi-Sport Culture</h3><p data-start=\"2390\" data-end=\"2656\">Currently, cricket overshadows most other sports. Hosting the Olympics will balance the scales by popularizing athletics, gymnastics, swimming, and track events—sports where youth need early grooming. This cultural shift will define the <strong data-start=\"2627\" data-end=\"2653\">sports future of India</strong>.</p><h3 data-start=\"2658\" data-end=\"2703\">4. Private Academies &amp; Sports Complexes</h3><p data-start=\"2704\" data-end=\"3016\">Institutions like <strong data-start=\"2722\" data-end=\"2831\">Nahata Sports Complex, Gopichand Badminton Academy, JSW Sports facilities, and Inspire Institute of Sport</strong> are already laying foundations. By 2036, these academies will be the backbone of India’s Olympic training ecosystem, blending professional coaching with holistic athlete development.</p><h3 data-start=\"3018\" data-end=\"3057\">5. Career Opportunities in Sports</h3><p data-start=\"3058\" data-end=\"3300\">Beyond athletes, the sports economy will create opportunities in coaching, physiotherapy, nutrition, sports psychology, management, and event organization. For youth, this means a much broader spectrum of <strong data-start=\"3263\" data-end=\"3297\">career opportunities in sports</strong>.</p><h2 data-start=\"3307\" data-end=\"3342\">Challenges India Must Overcome</h2><p data-start=\"3343\" data-end=\"3444\">While the vision is inspiring, certain barriers must be addressed to secure India’s Olympic future:</p><ul data-start=\"3445\" data-end=\"3792\">\r\n<li data-start=\"3445\" data-end=\"3524\">\r\n<p data-start=\"3447\" data-end=\"3524\"><strong data-start=\"3447\" data-end=\"3465\">Accessibility:</strong> Sports must reach rural and underprivileged communities.</p>\r\n</li>\r\n<li data-start=\"3525\" data-end=\"3618\">\r\n<p data-start=\"3527\" data-end=\"3618\"><strong data-start=\"3527\" data-end=\"3539\">Funding:</strong> Many young athletes still struggle with finances for training and equipment.</p>\r\n</li>\r\n<li data-start=\"3619\" data-end=\"3702\">\r\n<p data-start=\"3621\" data-end=\"3702\"><strong data-start=\"3621\" data-end=\"3635\">Awareness:</strong> Parents and schools must prioritize sports as much as academics.</p>\r\n</li>\r\n<li data-start=\"3703\" data-end=\"3792\">\r\n<p data-start=\"3705\" data-end=\"3792\"><strong data-start=\"3705\" data-end=\"3721\">Consistency:</strong> Long-term planning is required; short-term enthusiasm won’t suffice.</p></li></ul><h2 data-start=\"3799\" data-end=\"3848\">The Role of Youth in India’s Olympic Journey</h2><p data-start=\"3849\" data-end=\"4103\">Youth athletes are not just participants—they are <strong data-start=\"3899\" data-end=\"3941\">flagbearers of India’s global identity</strong>. With early exposure to international standards, mental resilience training, and access to modern facilities, they can turn India’s Olympic dream into reality.</p><p data-start=\"4105\" data-end=\"4242\">Parents, schools, and communities must work hand in hand with government and private academies to create a culture where sports thrive.</p><h2 data-start=\"4249\" data-end=\"4264\">Conclusion</h2><p data-start=\"4265\" data-end=\"4629\">The <strong data-start=\"4269\" data-end=\"4286\">2036 Olympics</strong> represents more than an event—it is a <strong data-start=\"4325\" data-end=\"4363\">vision for India’s sporting future</strong>. It is a chance to build a nation where young athletes get the recognition, resources, and respect they deserve. With structured <strong data-start=\"4493\" data-end=\"4528\">youth Olympic training in India</strong>, improved infrastructure, and collective effort, the country can rise as a multi-sport powerhouse.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"4631\" data-end=\"4803\">The <strong data-start=\"4635\" data-end=\"4661\">sports future of India</strong> will no longer be about just celebrating individual victories but about creating a legacy of athletic excellence that inspires generations.</p>', '1756795021_3e925d2a874972968c91.jpg', NULL, '2025-09-01 13:44:34', '2025-09-02 12:07:01'),
(22, 12, 'Top Benefits of Starting Sports in Kindergarten', 'top-benefits-of-starting-sports-in-kindergarten', '<h1 data-start=\"162\" data-end=\"213\">Top Benefits of Starting Sports in Kindergarten</h1><p data-start=\"215\" data-end=\"650\">Sports are more than just games for children—they are essential tools that help shape physical health, social skills, and emotional development. Starting sports in kindergarten sets the foundation for a lifetime of healthy habits, teamwork, and confidence. At this early stage, children are naturally curious, energetic, and eager to explore new activities, making it the perfect time to introduce them to structured play and sports.</p><p data-start=\"652\" data-end=\"846\">In this blog, we’ll explore the <strong data-start=\"684\" data-end=\"735\">top benefits of starting sports in kindergarten</strong> and why parents and educators should encourage children to participate in age-appropriate sports activities.</p><h2 data-start=\"853\" data-end=\"905\">1. <strong data-start=\"859\" data-end=\"903\">Develops Strong Physical Health Early On</strong></h2><p data-start=\"907\" data-end=\"1259\">One of the most obvious benefits of introducing sports in kindergarten is <strong data-start=\"981\" data-end=\"1016\">building strong physical health</strong>. Kids between the ages of 4–6 are in a rapid growth phase where their bones, muscles, and motor skills are developing at a fast pace. Sports can channel their natural energy into structured activities that promote strength and coordination.</p><ul data-start=\"1261\" data-end=\"1673\">\r\n<li data-start=\"1261\" data-end=\"1371\">\r\n<p data-start=\"1263\" data-end=\"1371\"><strong data-start=\"1263\" data-end=\"1289\">Enhances motor skills:</strong> Running, jumping, balancing, and throwing all improve gross motor coordination.</p>\r\n</li>\r\n<li data-start=\"1372\" data-end=\"1458\">\r\n<p data-start=\"1374\" data-end=\"1458\"><strong data-start=\"1374\" data-end=\"1407\">Builds endurance and stamina:</strong> Regular activity improves cardiovascular health.</p>\r\n</li>\r\n<li data-start=\"1459\" data-end=\"1571\">\r\n<p data-start=\"1461\" data-end=\"1571\"><strong data-start=\"1461\" data-end=\"1499\">Promotes flexibility and strength:</strong> Sports like gymnastics or basic yoga improve posture and flexibility.</p>\r\n</li>\r\n<li data-start=\"1572\" data-end=\"1673\">\r\n<p data-start=\"1574\" data-end=\"1673\"><strong data-start=\"1574\" data-end=\"1605\">Prevents childhood obesity:</strong> Active children are less likely to develop weight-related issues.</p>\r\n</li>\r\n</ul><p data-start=\"1675\" data-end=\"1784\">By starting early, children are more likely to adopt physical activity as a normal part of their lifestyle.</p><h2 data-start=\"1791\" data-end=\"1834\">2. <strong data-start=\"1797\" data-end=\"1832\">Encourages Discipline and Focus</strong></h2><p data-start=\"1836\" data-end=\"2060\">Kindergarten sports aren’t about winning or losing—they’re about learning discipline and focus. Simple routines like standing in line, waiting for a turn, or following basic rules introduce children to structured behavior.</p><ul data-start=\"2062\" data-end=\"2294\">\r\n<li data-start=\"2062\" data-end=\"2130\">\r\n<p data-start=\"2064\" data-end=\"2130\">Sports <strong data-start=\"2071\" data-end=\"2089\">teach patience</strong>—children learn to wait for their turn.</p>\r\n</li>\r\n<li data-start=\"2131\" data-end=\"2212\">\r\n<p data-start=\"2133\" data-end=\"2212\"><strong data-start=\"2133\" data-end=\"2159\">Improves concentration</strong>—they must focus on instructions to complete tasks.</p>\r\n</li>\r\n<li data-start=\"2213\" data-end=\"2294\">\r\n<p data-start=\"2215\" data-end=\"2294\"><strong data-start=\"2215\" data-end=\"2237\">Encourages routine</strong>—consistent practice fosters a sense of responsibility.</p>\r\n</li>\r\n</ul><p data-start=\"2296\" data-end=\"2427\">These small habits often carry over into academics and daily life, setting the stage for better self-control and learning skills.</p><h2 data-start=\"2434\" data-end=\"2479\">3. <strong data-start=\"2440\" data-end=\"2477\">Builds Social Skills and Teamwork</strong></h2><p data-start=\"2481\" data-end=\"2693\">Sports are an excellent platform for children to interact with peers. In kindergarten, kids start developing social awareness and sports help them understand concepts like <strong data-start=\"2653\" data-end=\"2690\">sharing, cooperation, and empathy</strong>.</p><ul data-start=\"2695\" data-end=\"2964\">\r\n<li data-start=\"2695\" data-end=\"2782\">\r\n<p data-start=\"2697\" data-end=\"2782\"><strong data-start=\"2697\" data-end=\"2710\">Teamwork:</strong> Playing in groups teaches them how to cooperate toward a shared goal.</p>\r\n</li>\r\n<li data-start=\"2783\" data-end=\"2864\">\r\n<p data-start=\"2785\" data-end=\"2864\"><strong data-start=\"2785\" data-end=\"2803\">Communication:</strong> Children learn to express themselves and listen to others.</p>\r\n</li>\r\n<li data-start=\"2865\" data-end=\"2964\">\r\n<p data-start=\"2867\" data-end=\"2964\"><strong data-start=\"2867\" data-end=\"2891\">Friendship-building:</strong> Sports create opportunities for new friendships outside of classrooms.</p>\r\n</li>\r\n</ul><p data-start=\"2966\" data-end=\"3085\">At an age where kids are learning about relationships, sports provide a fun and natural way to practice these skills.</p><h2 data-start=\"3092\" data-end=\"3152\">4. <strong data-start=\"3098\" data-end=\"3150\">Boosts Self-Confidence and Emotional Development</strong></h2><p data-start=\"3154\" data-end=\"3347\">Children who participate in sports often show greater <strong data-start=\"3208\" data-end=\"3238\">self-esteem and resilience</strong>. Small achievements—like scoring a goal or finishing a race—give them a sense of pride and accomplishment.</p><ul data-start=\"3349\" data-end=\"3560\">\r\n<li data-start=\"3349\" data-end=\"3414\">\r\n<p data-start=\"3351\" data-end=\"3414\"><strong data-start=\"3351\" data-end=\"3377\">Celebrating small wins</strong> encourages positive reinforcement.</p>\r\n</li>\r\n<li data-start=\"3415\" data-end=\"3483\">\r\n<p data-start=\"3417\" data-end=\"3483\"><strong data-start=\"3417\" data-end=\"3439\">Coping with losses</strong> teaches resilience and emotional control.</p>\r\n</li>\r\n<li data-start=\"3484\" data-end=\"3560\">\r\n<p data-start=\"3486\" data-end=\"3560\"><strong data-start=\"3486\" data-end=\"3510\">Increased confidence</strong> motivates them to try new things beyond sports.</p>\r\n</li>\r\n</ul><p data-start=\"3562\" data-end=\"3653\">Sports give children a safe space to learn about success, failure, and emotional balance.</p><h2 data-start=\"3660\" data-end=\"3727\">5. <strong data-start=\"3666\" data-end=\"3725\">Improves Cognitive Development and Academic Performance</strong></h2><p data-start=\"3729\" data-end=\"3954\">It may sound surprising, but early exposure to sports enhances brain development too. Physical activities improve blood circulation and oxygen supply to the brain, which supports <strong data-start=\"3908\" data-end=\"3951\">memory, problem-solving, and creativity</strong>.</p><ul data-start=\"3956\" data-end=\"4170\">\r\n<li data-start=\"3956\" data-end=\"4020\">\r\n<p data-start=\"3958\" data-end=\"4020\">Studies show kids active in sports perform better in school.</p>\r\n</li>\r\n<li data-start=\"4021\" data-end=\"4090\">\r\n<p data-start=\"4023\" data-end=\"4090\">Sports teach <strong data-start=\"4036\" data-end=\"4058\">strategic thinking</strong> through games and challenges.</p>\r\n</li>\r\n<li data-start=\"4091\" data-end=\"4170\">\r\n<p data-start=\"4093\" data-end=\"4170\">Improves <strong data-start=\"4102\" data-end=\"4143\">attention span and learning readiness</strong> in classroom activities.</p>\r\n</li>\r\n</ul><p data-start=\"4172\" data-end=\"4274\">By balancing physical and mental growth, sports prepare children to excel academically and socially.</p><h2 data-start=\"4281\" data-end=\"4335\">6. <strong data-start=\"4287\" data-end=\"4333\">Instills Healthy Lifestyle Habits for Life</strong></h2><p data-start=\"4337\" data-end=\"4513\">Children who start sports early are more likely to remain active as adults. Sports in kindergarten make physical activity a natural and enjoyable part of their daily routine.</p><ul data-start=\"4515\" data-end=\"4730\">\r\n<li data-start=\"4515\" data-end=\"4606\">\r\n<p data-start=\"4517\" data-end=\"4606\">Encourages <strong data-start=\"4528\" data-end=\"4553\">healthy eating habits</strong>—many sports programs include lessons on nutrition.</p>\r\n</li>\r\n<li data-start=\"4607\" data-end=\"4660\">\r\n<p data-start=\"4609\" data-end=\"4660\">Reduces screen time by creating fun alternatives.</p>\r\n</li>\r\n<li data-start=\"4661\" data-end=\"4730\">\r\n<p data-start=\"4663\" data-end=\"4730\">Creates awareness about fitness, hygiene, and overall well-being.</p>\r\n</li>\r\n</ul><p data-start=\"4732\" data-end=\"4868\">Healthy habits developed in early childhood often stay with kids into adulthood, lowering the risks of chronic diseases later in life.</p><h2 data-start=\"4875\" data-end=\"4922\">7. <strong data-start=\"4881\" data-end=\"4920\">Enhances Creativity and Imagination</strong></h2><p data-start=\"4924\" data-end=\"5089\">Sports aren’t only about structure; they also boost creativity. Many kindergarten-level sports involve <strong data-start=\"5027\" data-end=\"5086\">imaginative play, fun exercises, and creative movements</strong>.</p><ul data-start=\"5091\" data-end=\"5297\">\r\n<li data-start=\"5091\" data-end=\"5137\">\r\n<p data-start=\"5093\" data-end=\"5137\">Children invent their own games and rules.</p>\r\n</li>\r\n<li data-start=\"5138\" data-end=\"5207\">\r\n<p data-start=\"5140\" data-end=\"5207\">They develop storytelling skills through role-play in activities.</p>\r\n</li>\r\n<li data-start=\"5208\" data-end=\"5297\">\r\n<p data-start=\"5210\" data-end=\"5297\">Sports like dance, gymnastics, or martial arts enhance body awareness and creativity.</p>\r\n</li>\r\n</ul><p data-start=\"5299\" data-end=\"5393\">This balance of structure and imagination helps children grow into well-rounded individuals.</p><h2 data-start=\"5400\" data-end=\"5462\">8. <strong data-start=\"5406\" data-end=\"5460\">Strengthens Parent-Child and Teacher-Student Bonds</strong></h2><p data-start=\"5464\" data-end=\"5592\">Sports programs in kindergarten often involve parents and teachers as guides. This strengthens relationships and builds trust.</p><ul data-start=\"5594\" data-end=\"5778\">\r\n<li data-start=\"5594\" data-end=\"5653\">\r\n<p data-start=\"5596\" data-end=\"5653\">Parents enjoy bonding moments during practice or games.</p>\r\n</li>\r\n<li data-start=\"5654\" data-end=\"5719\">\r\n<p data-start=\"5656\" data-end=\"5719\">Teachers use sports to observe and nurture children’s growth.</p>\r\n</li>\r\n<li data-start=\"5720\" data-end=\"5778\">\r\n<p data-start=\"5722\" data-end=\"5778\">Encouragement from adults motivates kids to do better.</p>\r\n</li>\r\n</ul><p data-start=\"5780\" data-end=\"5860\">These shared experiences build supportive environments for children to thrive.</p><h1 data-start=\"5867\" data-end=\"5881\">Conclusion</h1><p data-start=\"5883\" data-end=\"6186\">Starting sports in kindergarten is more than just fun—it’s an investment in a child’s future. From <strong data-start=\"5982\" data-end=\"6094\">building strong physical health and social skills to enhancing academic performance and emotional resilience</strong>, sports shape young children into healthier, more confident, and disciplined individuals.</p><p data-start=\"6188\" data-end=\"6329\">By encouraging early sports participation, parents and educators provide children with lifelong benefits that go far beyond the playground.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"6331\" data-end=\"6455\"><strong data-start=\"6331\" data-end=\"6344\">Remember:</strong> It’s not about competition at this age—it’s about enjoyment, exploration, and learning valuable life skills.</p>', '1759579056_70eee253a5ec9aa2646e.png', NULL, '2025-09-02 13:23:26', '2025-10-04 17:27:36'),
(27, 9, 'Basketball Coaching in Pune – What Makes Nahata Stand Out?', 'basketball-coaching-in-pune-what-makes-nahata-stand-out', '<p data-start=\"132\" data-end=\"528\">Basketball is not just a game; it’s a discipline that builds teamwork, leadership, fitness, and confidence in young players. With rising interest in sports education across India, Pune has become a hub for quality basketball training. Among the various academies in the city, <strong data-start=\"408\" data-end=\"433\">Nahata Sports Complex</strong> has gained recognition for delivering world-class basketball coaching to children and youth.</p><p data-start=\"530\" data-end=\"734\">If you are a parent looking for <strong data-start=\"562\" data-end=\"592\">basketball classes in Pune</strong> or a student eager to improve your game, this blog explains why <strong data-start=\"657\" data-end=\"682\">Nahata Sports Complex</strong> is one of the best <strong data-start=\"702\" data-end=\"731\">Pune basketball academies</strong>.</p><h2 data-start=\"741\" data-end=\"783\">Why Choose Basketball for Your Child?</h2><p data-start=\"784\" data-end=\"910\">Before diving into why Nahata stands out, it’s worth exploring why basketball is one of the fastest-growing sports in India.</p><ul data-start=\"912\" data-end=\"1311\">\r\n<li data-start=\"912\" data-end=\"1013\">\r\n<p data-start=\"914\" data-end=\"1013\"><strong data-start=\"914\" data-end=\"938\">Fitness and Agility:</strong> Basketball improves cardiovascular endurance, strength, and flexibility.</p>\r\n</li>\r\n<li data-start=\"1014\" data-end=\"1111\">\r\n<p data-start=\"1016\" data-end=\"1111\"><strong data-start=\"1016\" data-end=\"1044\">Teamwork and Leadership:</strong> Players learn collaboration, communication, and decision-making.</p>\r\n</li>\r\n<li data-start=\"1112\" data-end=\"1198\">\r\n<p data-start=\"1114\" data-end=\"1198\"><strong data-start=\"1114\" data-end=\"1138\">Confidence Building:</strong> Every basket scored or skill mastered boosts self-esteem.</p>\r\n</li>\r\n<li data-start=\"1199\" data-end=\"1311\">\r\n<p data-start=\"1201\" data-end=\"1311\"><strong data-start=\"1201\" data-end=\"1226\">Global Opportunities:</strong> With the NBA’s rising influence in India, basketball opens international pathways.</p>\r\n</li>\r\n</ul><p data-start=\"1313\" data-end=\"1453\">For children in Pune, starting basketball at the right age under expert guidance can lead to both personal growth and sporting excellence.</p><h2 data-start=\"1460\" data-end=\"1513\">What Makes Nahata Basketball Coaching Different?</h2><h3 data-start=\"1515\" data-end=\"1555\">1. Experienced Coaches and Mentors</h3><p data-start=\"1556\" data-end=\"1890\">Nahata Sports Complex is home to some of the <strong data-start=\"1601\" data-end=\"1636\">best basketball coaches in Pune</strong>, including mentors who have represented at state and national levels. Under the leadership of <strong data-start=\"1731\" data-end=\"1753\">Coach Lalit Nahata</strong>, a well-known name in the basketball community, students receive structured guidance that blends technical training with life lessons.</p><h3 data-start=\"1892\" data-end=\"1929\">2. Structured Training Programs</h3><p data-start=\"1930\" data-end=\"2100\">Unlike casual basketball classes, Nahata offers <strong data-start=\"1978\" data-end=\"2012\">age-specific training programs</strong> for kids (6+), teenagers, and aspiring athletes. The training is divided into phases:</p><ul data-start=\"2102\" data-end=\"2422\">\r\n<li data-start=\"2102\" data-end=\"2198\">\r\n<p data-start=\"2104\" data-end=\"2198\"><strong data-start=\"2104\" data-end=\"2137\">Foundation Stage (Ages 6–10):</strong> Focus on basic dribbling, shooting, passing, and footwork.</p>\r\n</li>\r\n<li data-start=\"2199\" data-end=\"2311\">\r\n<p data-start=\"2201\" data-end=\"2311\"><strong data-start=\"2201\" data-end=\"2237\">Intermediate Stage (Ages 11–14):</strong> Introduction to advanced drills, stamina building, and team formations.</p>\r\n</li>\r\n<li data-start=\"2312\" data-end=\"2422\">\r\n<p data-start=\"2314\" data-end=\"2422\"><strong data-start=\"2314\" data-end=\"2344\">Advanced Stage (Ages 15+):</strong> Competitive-level training, strategy sessions, and exposure to tournaments.</p>\r\n</li>\r\n</ul><p data-start=\"2424\" data-end=\"2523\">This structured approach ensures that every child grows step by step in their basketball journey.</p><h3 data-start=\"2525\" data-end=\"2556\">3. World-Class Facilities</h3><p data-start=\"2557\" data-end=\"2865\">Nahata Sports Complex boasts <strong data-start=\"2586\" data-end=\"2624\">state-of-the-art basketball courts</strong> that meet professional standards. With indoor and outdoor setups, the academy ensures training continues year-round, even during monsoons. Safety, high-quality flooring, and professional equipment set it apart from local coaching options.</p><h3 data-start=\"2867\" data-end=\"2905\">4. Focus on Holistic Development</h3><p data-start=\"2906\" data-end=\"3066\">At Nahata, basketball training is not only about learning the game but also about building discipline, confidence, and teamwork. Coaches encourage players to:</p><ul data-start=\"3068\" data-end=\"3213\">\r\n<li data-start=\"3068\" data-end=\"3102\">\r\n<p data-start=\"3070\" data-end=\"3102\">Balance academics with sports.</p>\r\n</li>\r\n<li data-start=\"3103\" data-end=\"3157\">\r\n<p data-start=\"3105\" data-end=\"3157\">Learn resilience by handling both wins and losses.</p>\r\n</li>\r\n<li data-start=\"3158\" data-end=\"3213\">\r\n<p data-start=\"3160\" data-end=\"3213\">Develop leadership skills through group activities.</p>\r\n</li>\r\n</ul><h3 data-start=\"3215\" data-end=\"3244\">5. Competitive Exposure</h3><p data-start=\"3245\" data-end=\"3579\">One of the standout features of <strong data-start=\"3277\" data-end=\"3314\">Nahata basketball academy in Pune</strong> is its focus on giving students real-world exposure. Players are encouraged to participate in <strong data-start=\"3409\" data-end=\"3480\">interschool tournaments, city leagues, and state-level competitions</strong>. This ensures they don’t just practice but also experience the thrill of competitive basketball.</p><h3 data-start=\"3581\" data-end=\"3626\">6. Individual Attention &amp; Small Batches</h3><p data-start=\"3627\" data-end=\"3872\">Nahata believes in <strong data-start=\"3646\" data-end=\"3671\">quality over quantity</strong>. Training is conducted in smaller groups to ensure each child receives personal attention from coaches. This helps identify strengths, correct weaknesses, and tailor drills to the individual’s pace.</p><h2 data-start=\"3879\" data-end=\"3929\">Parents’ Perspective – Why They Choose Nahata</h2><p data-start=\"3930\" data-end=\"4026\">Parents often highlight the following when talking about Nahata’s basketball coaching in Pune:</p><ul data-start=\"4028\" data-end=\"4253\">\r\n<li data-start=\"4028\" data-end=\"4073\">\r\n<p data-start=\"4030\" data-end=\"4073\">Safe and structured environment for kids.</p>\r\n</li>\r\n<li data-start=\"4074\" data-end=\"4124\">\r\n<p data-start=\"4076\" data-end=\"4124\">Balance between fun and discipline in classes.</p>\r\n</li>\r\n<li data-start=\"4125\" data-end=\"4194\">\r\n<p data-start=\"4127\" data-end=\"4194\">Steady improvement in confidence, stamina, and leadership skills.</p>\r\n</li>\r\n<li data-start=\"4195\" data-end=\"4253\">\r\n<p data-start=\"4197\" data-end=\"4253\">Transparent communication between coaches and parents.</p></li></ul><h2 data-start=\"4260\" data-end=\"4291\">Testimonials from Students</h2><ul data-start=\"4292\" data-end=\"4570\">\r\n<li data-start=\"4292\" data-end=\"4453\">\r\n<p data-start=\"4294\" data-end=\"4453\"><em data-start=\"4294\" data-end=\"4434\">“I love basketball now more than ever. Coach Nahata makes every session fun but also challenging. I’ve improved a lot in just six months.”</em> – Aarav, Age 12.</p>\r\n</li>\r\n<li data-start=\"4454\" data-end=\"4570\">\r\n<p data-start=\"4456\" data-end=\"4570\"><em data-start=\"4456\" data-end=\"4551\">“The courts and facilities are amazing. Playing tournaments has given me so much confidence.”</em> – Sneha, Age 14.</p></li></ul><h2 data-start=\"4577\" data-end=\"4592\">Conclusion</h2><p data-start=\"4593\" data-end=\"4911\">For parents and students seeking <strong data-start=\"4626\" data-end=\"4656\">basketball classes in Pune</strong>, Nahata Sports Complex is more than just an academy—it’s a nurturing ground for future athletes. With professional coaching, top-notch facilities, and a strong focus on holistic development, it truly stands out as a leading <strong data-start=\"4881\" data-end=\"4908\">Pune basketball academy</strong>.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"4913\" data-end=\"5075\">Whether your child dreams of competing professionally or simply wants to build fitness and confidence, Nahata offers the perfect platform to begin that journey.</p>', '1759578944_7ed5189f9cbe34f57280.png', NULL, '2025-09-03 20:37:57', '2025-10-04 17:25:44');
INSERT INTO `blogs` (`id`, `category_id`, `title`, `slug`, `content`, `image`, `status`, `created_at`, `updated_at`) VALUES
(29, 12, 'Top Drills for Junior Basketball Players (Age 6–14)', 'top-drills-for-junior-basketball-players-age-614', '<p data-start=\"116\" data-end=\"608\">Basketball is one of the best sports for children, combining physical fitness with teamwork, discipline, and confidence. For kids between <strong data-start=\"254\" data-end=\"267\">ages 6–14</strong>, learning the fundamentals through fun and structured drills is the key to building a strong basketball foundation. Whether your child dreams of becoming a professional athlete or simply enjoys playing for fun, regular <strong data-start=\"487\" data-end=\"517\">basketball drills for kids</strong> are essential for developing core skills like dribbling, passing, shooting, and defense.</p><p data-start=\"610\" data-end=\"768\">In this blog, we’ll share some of the <strong data-start=\"648\" data-end=\"689\">best youth basketball practice drills</strong> designed for junior players that make training both effective and enjoyable.</p><h2 data-start=\"775\" data-end=\"817\">Why Drills Matter in Youth Basketball</h2><p data-start=\"819\" data-end=\"927\">Basketball isn’t only about scoring points; it’s about building skills step by step. Drills help children:</p><ul data-start=\"928\" data-end=\"1149\">\r\n<li data-start=\"928\" data-end=\"981\">\r\n<p data-start=\"930\" data-end=\"981\">Develop <strong data-start=\"938\" data-end=\"955\">muscle memory</strong> for essential movements</p>\r\n</li>\r\n<li data-start=\"982\" data-end=\"1026\">\r\n<p data-start=\"984\" data-end=\"1026\">Improve coordination, speed, and agility</p>\r\n</li>\r\n<li data-start=\"1027\" data-end=\"1066\">\r\n<p data-start=\"1029\" data-end=\"1066\">Build confidence in their abilities</p>\r\n</li>\r\n<li data-start=\"1067\" data-end=\"1100\">\r\n<p data-start=\"1069\" data-end=\"1100\">Learn teamwork and discipline</p>\r\n</li>\r\n<li data-start=\"1101\" data-end=\"1149\">\r\n<p data-start=\"1103\" data-end=\"1149\">Stay engaged with structured, fun activities</p>\r\n</li>\r\n</ul><p data-start=\"1151\" data-end=\"1273\">By practicing drills regularly, young players create a strong base that helps them succeed at higher levels of the game.</p><h2 data-start=\"1280\" data-end=\"1313\">1. Dribbling Drills for Kids</h2><h3 data-start=\"1315\" data-end=\"1343\">Cone Dribble Challenge</h3><ul data-start=\"1344\" data-end=\"1502\">\r\n<li data-start=\"1344\" data-end=\"1384\">\r\n<p data-start=\"1346\" data-end=\"1384\">Set up 5–6 cones in a straight line.</p>\r\n</li>\r\n<li data-start=\"1385\" data-end=\"1456\">\r\n<p data-start=\"1387\" data-end=\"1456\">Have kids dribble the ball around the cones without losing control.</p>\r\n</li>\r\n<li data-start=\"1457\" data-end=\"1502\">\r\n<p data-start=\"1459\" data-end=\"1502\">Focus on using both left and right hands.</p>\r\n</li>\r\n</ul><p data-start=\"1504\" data-end=\"1570\">👉 <strong data-start=\"1507\" data-end=\"1519\">Benefit:</strong> Builds ball control, agility, and ambidexterity.</p><h3 data-start=\"1572\" data-end=\"1596\">Stationary Dribble</h3><ul data-start=\"1597\" data-end=\"1723\">\r\n<li data-start=\"1597\" data-end=\"1650\">\r\n<p data-start=\"1599\" data-end=\"1650\">Ask kids to dribble in place at different speeds.</p>\r\n</li>\r\n<li data-start=\"1651\" data-end=\"1723\">\r\n<p data-start=\"1653\" data-end=\"1723\">Encourage them to keep their eyes up instead of looking at the ball.</p>\r\n</li>\r\n</ul><p data-start=\"1725\" data-end=\"1787\">👉 <strong data-start=\"1728\" data-end=\"1740\">Benefit:</strong> Improves focus and dribbling under pressure.</p><h2 data-start=\"1794\" data-end=\"1816\">2. Passing Drills</h2><h3 data-start=\"1818\" data-end=\"1842\">Partner Chest Pass</h3><ul data-start=\"1843\" data-end=\"1960\">\r\n<li data-start=\"1843\" data-end=\"1869\">\r\n<p data-start=\"1845\" data-end=\"1869\">Pair players together.</p>\r\n</li>\r\n<li data-start=\"1870\" data-end=\"1960\">\r\n<p data-start=\"1872\" data-end=\"1960\">They practice <strong data-start=\"1886\" data-end=\"1902\">chest passes</strong>, making sure to step into the throw and follow through.</p>\r\n</li>\r\n</ul><p data-start=\"1962\" data-end=\"2019\">👉 <strong data-start=\"1965\" data-end=\"1977\">Benefit:</strong> Improves passing accuracy and teamwork.</p><h3 data-start=\"2021\" data-end=\"2046\">Circle Passing Game</h3><ul data-start=\"2047\" data-end=\"2188\">\r\n<li data-start=\"2047\" data-end=\"2100\">\r\n<p data-start=\"2049\" data-end=\"2100\">Form a circle with players and one in the center.</p>\r\n</li>\r\n<li data-start=\"2101\" data-end=\"2188\">\r\n<p data-start=\"2103\" data-end=\"2188\">The outside players pass quickly around while the center player tries to intercept.</p>\r\n</li>\r\n</ul><p data-start=\"2190\" data-end=\"2253\">👉 <strong data-start=\"2193\" data-end=\"2205\">Benefit:</strong> Enhances quick decision-making and awareness.</p><h2 data-start=\"2260\" data-end=\"2283\">3. Shooting Drills</h2><h3 data-start=\"2285\" data-end=\"2307\">Around the World</h3><ul data-start=\"2308\" data-end=\"2419\">\r\n<li data-start=\"2308\" data-end=\"2363\">\r\n<p data-start=\"2310\" data-end=\"2363\">Place markers at different spots around the basket.</p>\r\n</li>\r\n<li data-start=\"2364\" data-end=\"2419\">\r\n<p data-start=\"2366\" data-end=\"2419\">Players must shoot from each spot before moving on.</p>\r\n</li>\r\n</ul><p data-start=\"2421\" data-end=\"2488\">👉 <strong data-start=\"2424\" data-end=\"2436\">Benefit:</strong> Builds shooting consistency from multiple angles.</p><h3 data-start=\"2490\" data-end=\"2507\">Layup Lines</h3><ul data-start=\"2508\" data-end=\"2611\">\r\n<li data-start=\"2508\" data-end=\"2539\">\r\n<p data-start=\"2510\" data-end=\"2539\">Divide kids into two lines.</p>\r\n</li>\r\n<li data-start=\"2540\" data-end=\"2611\">\r\n<p data-start=\"2542\" data-end=\"2611\">Practice right-handed and left-handed layups in a continuous drill.</p>\r\n</li>\r\n</ul><p data-start=\"2613\" data-end=\"2684\">👉 <strong data-start=\"2616\" data-end=\"2628\">Benefit:</strong> Teaches finishing skills and balance near the basket.</p><h2 data-start=\"2691\" data-end=\"2713\">4. Defense Drills</h2><h3 data-start=\"2715\" data-end=\"2737\">Defensive Slides</h3><ul data-start=\"2738\" data-end=\"2860\">\r\n<li data-start=\"2738\" data-end=\"2776\">\r\n<p data-start=\"2740\" data-end=\"2776\">Set two cones about 10 feet apart.</p>\r\n</li>\r\n<li data-start=\"2777\" data-end=\"2860\">\r\n<p data-start=\"2779\" data-end=\"2860\">Players shuffle side-to-side in a defensive stance without crossing their feet.</p>\r\n</li>\r\n</ul><p data-start=\"2862\" data-end=\"2920\">👉 <strong data-start=\"2865\" data-end=\"2877\">Benefit:</strong> Improves agility and defensive footwork.</p><h3 data-start=\"2922\" data-end=\"2940\">Mirror Drill</h3><ul data-start=\"2941\" data-end=\"3082\">\r\n<li data-start=\"2941\" data-end=\"3000\">\r\n<p data-start=\"2943\" data-end=\"3000\">Pair two players. One is the leader, the other follows.</p>\r\n</li>\r\n<li data-start=\"3001\" data-end=\"3082\">\r\n<p data-start=\"3003\" data-end=\"3082\">The leader moves laterally, forward, and backward while the follower mirrors.</p>\r\n</li>\r\n</ul><p data-start=\"3084\" data-end=\"3147\">👉 <strong data-start=\"3087\" data-end=\"3099\">Benefit:</strong> Builds reaction time and defensive awareness.</p><h2 data-start=\"3154\" data-end=\"3177\">5. Fun Team Drills</h2><h3 data-start=\"3179\" data-end=\"3209\">Knockout (Shooting Game)</h3><ul data-start=\"3210\" data-end=\"3362\">\r\n<li data-start=\"3210\" data-end=\"3274\">\r\n<p data-start=\"3212\" data-end=\"3274\">Line players up at the free-throw line with two basketballs.</p>\r\n</li>\r\n<li data-start=\"3275\" data-end=\"3362\">\r\n<p data-start=\"3277\" data-end=\"3362\">The first player shoots; if they miss, they must score before the next player does.</p>\r\n</li>\r\n</ul><p data-start=\"3364\" data-end=\"3434\">👉 <strong data-start=\"3367\" data-end=\"3379\">Benefit:</strong> Encourages focus under pressure and adds excitement.</p><h3 data-start=\"3436\" data-end=\"3459\">3-on-3 Mini Games</h3><ul data-start=\"3460\" data-end=\"3562\">\r\n<li data-start=\"3460\" data-end=\"3517\">\r\n<p data-start=\"3462\" data-end=\"3517\">Divide players into small teams for half-court games.</p>\r\n</li>\r\n<li data-start=\"3518\" data-end=\"3562\">\r\n<p data-start=\"3520\" data-end=\"3562\">Focus on passing, spacing, and teamwork.</p>\r\n</li>\r\n</ul><p data-start=\"3564\" data-end=\"3639\">👉 <strong data-start=\"3567\" data-end=\"3579\">Benefit:</strong> Helps kids apply learned skills in a real-game situation.</p><h2 data-start=\"3646\" data-end=\"3677\">Tips for Parents &amp; Coaches</h2><ul data-start=\"3679\" data-end=\"4041\">\r\n<li data-start=\"3679\" data-end=\"3744\">\r\n<p data-start=\"3681\" data-end=\"3744\"><strong data-start=\"3681\" data-end=\"3696\">Keep it fun</strong> – Kids learn better when drills are engaging.</p>\r\n</li>\r\n<li data-start=\"3745\" data-end=\"3843\">\r\n<p data-start=\"3747\" data-end=\"3843\"><strong data-start=\"3747\" data-end=\"3784\">Balance fundamentals &amp; creativity</strong> – Encourage practice but allow freedom to explore moves.</p>\r\n</li>\r\n<li data-start=\"3844\" data-end=\"3938\">\r\n<p data-start=\"3846\" data-end=\"3938\"><strong data-start=\"3846\" data-end=\"3868\">Progress gradually</strong> – Start with simple drills and increase difficulty as kids improve.</p>\r\n</li>\r\n<li data-start=\"3939\" data-end=\"4041\">\r\n<p data-start=\"3941\" data-end=\"4041\"><strong data-start=\"3941\" data-end=\"3963\">Encourage teamwork</strong> – Reinforce that basketball is about the group, not just individual skills.</p></li></ul><h2 data-start=\"4048\" data-end=\"4067\">Final Thoughts</h2><p data-start=\"4069\" data-end=\"4554\">Developing strong basketball fundamentals at an early age sets kids up for long-term success both on and off the court. These <strong data-start=\"4195\" data-end=\"4225\">basketball drills for kids</strong> make practice enjoyable while improving essential skills like dribbling, passing, shooting, and defense. Whether you’re a parent supporting your child at home or a coach running <strong data-start=\"4404\" data-end=\"4433\">youth basketball practice</strong>, incorporating these drills can help junior players (ages 6–14) build confidence, discipline, and a love for the game.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"4556\" data-end=\"4661\">Encourage your child to practice consistently—and remember, every great player started with the basics.</p>', '1759578897_15e1d952ec6468cb9f2f.png', NULL, '2025-09-03 20:41:34', '2025-10-04 17:24:57'),
(31, 12, 'How to Prepare Your Child for Basketball Tournaments in India', 'how-to-prepare-your-child-for-basketball-tournaments-in-india', '<p data-start=\"141\" data-end=\"443\">Basketball is no longer just a playground game in India—it’s becoming one of the fastest-growing youth sports in schools, academies, and sports complexes. For parents whose children are passionate about the game, the ultimate dream is to see them compete in <strong data-start=\"399\" data-end=\"440\">youth basketball tournaments in India</strong>.</p><p data-start=\"445\" data-end=\"771\">But how do you ensure your child is ready for these <strong data-start=\"497\" data-end=\"524\">kids’ basketball events</strong>? Preparation requires more than just practicing shots. It involves building physical stamina, mental strength, emotional balance, and teamwork. In this blog, we’ll explore how you, as a parent, can help your child shine on the basketball court.</p><h2 data-start=\"778\" data-end=\"852\">Understanding the Importance of Youth Basketball Tournaments in India</h2><p data-start=\"854\" data-end=\"926\">Youth basketball events are more than just competitions. They provide:</p><ul data-start=\"927\" data-end=\"1266\">\r\n<li data-start=\"927\" data-end=\"1007\">\r\n<p data-start=\"929\" data-end=\"1007\"><strong data-start=\"929\" data-end=\"942\">Exposure:</strong> Kids play against top talent from other academies and schools.</p>\r\n</li>\r\n<li data-start=\"1008\" data-end=\"1093\">\r\n<p data-start=\"1010\" data-end=\"1093\"><strong data-start=\"1010\" data-end=\"1032\">Skill Development:</strong> Facing strong opponents helps children improve their game.</p>\r\n</li>\r\n<li data-start=\"1094\" data-end=\"1169\">\r\n<p data-start=\"1096\" data-end=\"1169\"><strong data-start=\"1096\" data-end=\"1117\">Confidence Boost:</strong> Performing in front of crowds builds self-belief.</p>\r\n</li>\r\n<li data-start=\"1170\" data-end=\"1266\">\r\n<p data-start=\"1172\" data-end=\"1266\"><strong data-start=\"1172\" data-end=\"1201\">Pathway to Higher Levels:</strong> Many state and national teams scout players from these events.</p>\r\n</li>\r\n</ul><p data-start=\"1268\" data-end=\"1420\">For children, these tournaments are opportunities to <strong data-start=\"1321\" data-end=\"1367\">learn discipline, teamwork, and resilience</strong>, lessons that will help them on and off the court.</p><h2 data-start=\"1427\" data-end=\"1491\">Physical Preparation: Building Strength, Endurance &amp; Skills</h2><p data-start=\"1493\" data-end=\"1605\">To excel in <strong data-start=\"1505\" data-end=\"1543\">youth basketball India tournaments</strong>, kids must be physically prepared. Here’s what to focus on:</p><h3 data-start=\"1607\" data-end=\"1632\">1. Fitness Training</h3><p data-start=\"1633\" data-end=\"1725\">Basketball requires a mix of speed, stamina, and agility. Encourage your child to include:</p><ul data-start=\"1726\" data-end=\"1922\">\r\n<li data-start=\"1726\" data-end=\"1792\">\r\n<p data-start=\"1728\" data-end=\"1792\"><strong data-start=\"1728\" data-end=\"1747\">Cardio workouts</strong> (running, skipping, cycling) for endurance</p>\r\n</li>\r\n<li data-start=\"1793\" data-end=\"1856\">\r\n<p data-start=\"1795\" data-end=\"1856\"><strong data-start=\"1795\" data-end=\"1817\">Strength exercises</strong> (push-ups, squats, lunges) for power</p>\r\n</li>\r\n<li data-start=\"1857\" data-end=\"1922\">\r\n<p data-start=\"1859\" data-end=\"1922\"><strong data-start=\"1859\" data-end=\"1881\">Flexibility drills</strong> (stretching, yoga) to prevent injuries</p>\r\n</li>\r\n</ul><h3 data-start=\"1924\" data-end=\"1950\">2. Skill Development</h3><p data-start=\"1951\" data-end=\"1985\">Basketball fundamentals are key:</p><ul data-start=\"1986\" data-end=\"2215\">\r\n<li data-start=\"1986\" data-end=\"2031\">\r\n<p data-start=\"1988\" data-end=\"2031\"><strong data-start=\"1988\" data-end=\"2002\">Dribbling:</strong> Daily ball-handling drills</p>\r\n</li>\r\n<li data-start=\"2032\" data-end=\"2096\">\r\n<p data-start=\"2034\" data-end=\"2096\"><strong data-start=\"2034\" data-end=\"2047\">Shooting:</strong> Practicing layups, free throws, and 3-pointers</p>\r\n</li>\r\n<li data-start=\"2097\" data-end=\"2155\">\r\n<p data-start=\"2099\" data-end=\"2155\"><strong data-start=\"2099\" data-end=\"2111\">Defense:</strong> Footwork drills to improve reaction speed</p>\r\n</li>\r\n<li data-start=\"2156\" data-end=\"2215\">\r\n<p data-start=\"2158\" data-end=\"2215\"><strong data-start=\"2158\" data-end=\"2170\">Passing:</strong> Two-ball drills and team practice sessions</p>\r\n</li>\r\n</ul><h3 data-start=\"2217\" data-end=\"2242\">3. Nutrition &amp; Rest</h3><p data-start=\"2243\" data-end=\"2391\">A balanced diet with proteins, carbs, and hydration is essential. Kids should also get at least <strong data-start=\"2339\" data-end=\"2361\">8–9 hours of sleep</strong> for recovery before events.</p><h2 data-start=\"2398\" data-end=\"2450\">Mental Preparation: Building Confidence &amp; Focus</h2><p data-start=\"2452\" data-end=\"2594\">Basketball tournaments can be overwhelming for young players. As a parent, you can support their <strong data-start=\"2549\" data-end=\"2569\">mental readiness</strong> in the following ways:</p><ul data-start=\"2596\" data-end=\"3002\">\r\n<li data-start=\"2596\" data-end=\"2685\">\r\n<p data-start=\"2598\" data-end=\"2685\"><strong data-start=\"2598\" data-end=\"2622\">Set Realistic Goals:</strong> Help them focus on effort and improvement, not just winning.</p>\r\n</li>\r\n<li data-start=\"2686\" data-end=\"2790\">\r\n<p data-start=\"2688\" data-end=\"2790\"><strong data-start=\"2688\" data-end=\"2715\">Positive Reinforcement:</strong> Encourage them after mistakes—remind them mistakes are part of learning.</p>\r\n</li>\r\n<li data-start=\"2791\" data-end=\"2884\">\r\n<p data-start=\"2793\" data-end=\"2884\"><strong data-start=\"2793\" data-end=\"2811\">Visualization:</strong> Teach them to imagine making successful shots or passes before a game.</p>\r\n</li>\r\n<li data-start=\"2885\" data-end=\"3002\">\r\n<p data-start=\"2887\" data-end=\"3002\"><strong data-start=\"2887\" data-end=\"2909\">Stress Management:</strong> Breathing exercises, meditation, or simply calming routines help reduce pre-match anxiety.</p></li></ul><h2 data-start=\"3009\" data-end=\"3064\">Teamwork &amp; Strategy: Playing Beyond the Individual</h2><p data-start=\"3066\" data-end=\"3208\">Basketball is not an individual sport—it’s about <strong data-start=\"3115\" data-end=\"3127\">teamwork</strong>. Coaches usually prepare strategies, but parents can reinforce values at home:</p><ul data-start=\"3209\" data-end=\"3473\">\r\n<li data-start=\"3209\" data-end=\"3296\">\r\n<p data-start=\"3211\" data-end=\"3296\">Teach kids to <strong data-start=\"3225\" data-end=\"3253\">communicate on the court</strong> (calling for passes, helping teammates).</p>\r\n</li>\r\n<li data-start=\"3297\" data-end=\"3380\">\r\n<p data-start=\"3299\" data-end=\"3380\">Encourage them to <strong data-start=\"3317\" data-end=\"3343\">celebrate team success</strong>, not just individual achievements.</p>\r\n</li>\r\n<li data-start=\"3381\" data-end=\"3473\">\r\n<p data-start=\"3383\" data-end=\"3473\">Remind them that <strong data-start=\"3400\" data-end=\"3436\">respect for coaches and referees</strong> is as important as scoring points.</p>\r\n</li>\r\n</ul><p data-start=\"3475\" data-end=\"3598\">By learning these lessons, your child will not only excel in <strong data-start=\"3536\" data-end=\"3562\">kids basketball events</strong> but also become a true sportsman.</p><h2 data-start=\"3605\" data-end=\"3642\">Preparing for the Tournament Day</h2><p data-start=\"3644\" data-end=\"3716\">Here are some practical steps to follow before and during the big day:</p><ul data-start=\"3718\" data-end=\"4076\">\r\n<li data-start=\"3718\" data-end=\"3805\">\r\n<p data-start=\"3720\" data-end=\"3805\"><strong data-start=\"3720\" data-end=\"3740\">Pack Essentials:</strong> Proper basketball shoes, uniform, water bottle, energy snacks.</p>\r\n</li>\r\n<li data-start=\"3806\" data-end=\"3878\">\r\n<p data-start=\"3808\" data-end=\"3878\"><strong data-start=\"3808\" data-end=\"3825\">Arrive Early:</strong> Warming up before the game helps prevent injuries.</p>\r\n</li>\r\n<li data-start=\"3879\" data-end=\"3942\">\r\n<p data-start=\"3881\" data-end=\"3942\"><strong data-start=\"3881\" data-end=\"3899\">Stay Hydrated:</strong> Encourage water breaks between quarters.</p>\r\n</li>\r\n<li data-start=\"3943\" data-end=\"4076\">\r\n<p data-start=\"3945\" data-end=\"4076\"><strong data-start=\"3945\" data-end=\"3963\">Parental Role:</strong> Cheer from the sidelines, but avoid giving too many instructions during the match—leave strategy to the coach.</p></li></ul><h2 data-start=\"4083\" data-end=\"4098\">Conclusion</h2><p data-start=\"4100\" data-end=\"4341\">Preparing your child for <strong data-start=\"4125\" data-end=\"4160\">basketball tournaments in India</strong> is a journey that combines <strong data-start=\"4188\" data-end=\"4240\">training, discipline, support, and encouragement</strong>. It’s not just about winning medals but about building confidence, character, and lifelong values.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"4343\" data-end=\"4714\">As a parent, your role is to provide the right environment—support their passion, give them access to professional coaching, and celebrate their progress at every stage. With the right balance of physical training, mental strength, and teamwork, your child can shine in <strong data-start=\"4613\" data-end=\"4646\">youth basketball India events</strong> and maybe even set the foundation for a future basketball career.</p>', '1759578839_1511db2fff646b338f93.png', NULL, '2025-09-03 20:48:37', '2025-10-04 17:23:59'),
(45, 10, 'From Twirls to Trophies – Competitive Dance for Kids', 'from-twirls-to-trophies-competitive-dance-for-kids', '<p data-start=\"127\" data-end=\"618\">Every child loves to move to the rhythm of music, but for some, dance becomes more than just fun – it transforms into a passion that opens doors to recognition, discipline, and achievement. <strong data-start=\"317\" data-end=\"347\">Competitive dance for kids</strong> is a growing trend in India, and cities like Pune are witnessing a surge in <strong data-start=\"424\" data-end=\"459\">dance competitions for children</strong>. From the sparkle of costumes to the applause of the audience, these experiences shape not just great dancers, but also confident, well-rounded individuals.</p><p data-start=\"620\" data-end=\"779\">If you’re a parent considering <strong data-start=\"651\" data-end=\"683\">child dance contests in Pune</strong>, this guide will walk you through everything you need to know – from benefits to preparation.</p><h2 data-start=\"786\" data-end=\"813\">Why Competitive Dance?</h2><p data-start=\"815\" data-end=\"912\">Dance competitions are more than just about winning trophies. They’re platforms where children:</p><ul data-start=\"913\" data-end=\"1101\">\r\n<li data-start=\"913\" data-end=\"959\">\r\n<p data-start=\"915\" data-end=\"959\">Showcase their talent in front of experts.</p>\r\n</li>\r\n<li data-start=\"960\" data-end=\"1012\">\r\n<p data-start=\"962\" data-end=\"1012\">Learn discipline and hard work through practice.</p>\r\n</li>\r\n<li data-start=\"1013\" data-end=\"1059\">\r\n<p data-start=\"1015\" data-end=\"1059\">Develop confidence by performing on stage.</p>\r\n</li>\r\n<li data-start=\"1060\" data-end=\"1101\">\r\n<p data-start=\"1062\" data-end=\"1101\">Build teamwork in group performances.</p>\r\n</li>\r\n</ul><p data-start=\"1103\" data-end=\"1196\">The structured environment of contests allows children to grow artistically and personally.</p><h2 data-start=\"1203\" data-end=\"1247\">Benefits of Dance Competitions for Kids</h2><h3 data-start=\"1249\" data-end=\"1278\">1. <strong data-start=\"1256\" data-end=\"1276\">Confidence Boost</strong></h3><p data-start=\"1279\" data-end=\"1393\">Performing in front of an audience and judges helps kids overcome stage fear and builds lasting self-confidence.</p><h3 data-start=\"1395\" data-end=\"1431\">2. <strong data-start=\"1402\" data-end=\"1429\">Discipline &amp; Commitment</strong></h3><p data-start=\"1432\" data-end=\"1526\">Regular rehearsals teach children the value of dedication, time management, and consistency.</p><h3 data-start=\"1528\" data-end=\"1559\">3. <strong data-start=\"1535\" data-end=\"1557\">Social Connections</strong></h3><p data-start=\"1560\" data-end=\"1705\">Participating in <strong data-start=\"1577\" data-end=\"1607\">dance competitions in Pune</strong> introduces kids to peers with similar interests, fostering friendships and healthy competition.</p><h3 data-start=\"1707\" data-end=\"1754\">4. <strong data-start=\"1714\" data-end=\"1752\">Exposure to Professional Standards</strong></h3><p data-start=\"1755\" data-end=\"1887\">Contests often have professional choreographers and judges, giving children early exposure to the standards of the dance industry.</p><h3 data-start=\"1889\" data-end=\"1922\">5. <strong data-start=\"1896\" data-end=\"1920\">Emotional Expression</strong></h3><p data-start=\"1923\" data-end=\"2042\">Dance allows kids to express emotions in creative ways, helping them process feelings while building artistic skills.</p><h2 data-start=\"2049\" data-end=\"2093\">What to Expect in a Child Dance Contest</h2><p data-start=\"2095\" data-end=\"2178\">If your child is entering their first competition, here’s what typically happens:</p><ul data-start=\"2180\" data-end=\"2632\">\r\n<li data-start=\"2180\" data-end=\"2268\">\r\n<p data-start=\"2182\" data-end=\"2268\"><strong data-start=\"2182\" data-end=\"2206\">Auditions/Selections</strong>: Kids may need to perform short routines for qualification.</p>\r\n</li>\r\n<li data-start=\"2269\" data-end=\"2348\">\r\n<p data-start=\"2271\" data-end=\"2348\"><strong data-start=\"2271\" data-end=\"2285\">Rehearsals</strong>: Weeks of practice to polish steps, expressions, and timing.</p>\r\n</li>\r\n<li data-start=\"2349\" data-end=\"2445\">\r\n<p data-start=\"2351\" data-end=\"2445\"><strong data-start=\"2351\" data-end=\"2372\">Stage Performance</strong>: A chance to perform solo, duet, or group routines under stage lights.</p>\r\n</li>\r\n<li data-start=\"2446\" data-end=\"2535\">\r\n<p data-start=\"2448\" data-end=\"2535\"><strong data-start=\"2448\" data-end=\"2459\">Judging</strong>: Evaluation is based on rhythm, expression, choreography, and confidence.</p>\r\n</li>\r\n<li data-start=\"2536\" data-end=\"2632\">\r\n<p data-start=\"2538\" data-end=\"2632\"><strong data-start=\"2538\" data-end=\"2560\">Feedback &amp; Results</strong>: Constructive criticism helps children grow, regardless of placement.</p></li></ul><h2 data-start=\"2639\" data-end=\"2689\">Dance Competitions in Pune – A Thriving Scene</h2><p data-start=\"2691\" data-end=\"3054\">Pune is fast becoming a hub for cultural and artistic activities. With several <strong data-start=\"2770\" data-end=\"2794\">child dance contests</strong> held throughout the year, children get opportunities to perform in various styles – from classical Bharatanatyam to Western hip-hop. Local dance academies and schools actively prepare kids for these competitions, ensuring they receive professional guidance.</p><h2 data-start=\"3061\" data-end=\"3108\">Preparing Your Child for Competitive Dance</h2><ol data-start=\"3110\" data-end=\"3637\">\r\n<li data-start=\"3110\" data-end=\"3238\">\r\n<p data-start=\"3113\" data-end=\"3238\"><strong data-start=\"3113\" data-end=\"3141\">Choose the Right Academy</strong> – Look for a reputed <strong data-start=\"3163\" data-end=\"3196\">dance training center in Pune</strong> that offers competition-level coaching.</p>\r\n</li>\r\n<li data-start=\"3239\" data-end=\"3322\">\r\n<p data-start=\"3242\" data-end=\"3322\"><strong data-start=\"3242\" data-end=\"3267\">Encourage Consistency</strong> – Practice regularly at home to build muscle memory.</p>\r\n</li>\r\n<li data-start=\"3323\" data-end=\"3427\">\r\n<p data-start=\"3326\" data-end=\"3427\"><strong data-start=\"3326\" data-end=\"3349\">Support Emotionally</strong> – Remind your child that participation and effort matter more than winning.</p>\r\n</li>\r\n<li data-start=\"3428\" data-end=\"3525\">\r\n<p data-start=\"3431\" data-end=\"3525\"><strong data-start=\"3431\" data-end=\"3457\">Balance School &amp; Dance</strong> – Create a routine that allows time for academics and rehearsals.</p>\r\n</li>\r\n<li data-start=\"3526\" data-end=\"3637\">\r\n<p data-start=\"3529\" data-end=\"3637\"><strong data-start=\"3529\" data-end=\"3553\">Celebrate Every Step</strong> – Whether it’s a small improvement or a big win, acknowledge your child’s growth.</p></li></ol><h2 data-start=\"3644\" data-end=\"3684\">Common Dance Styles in Competitions</h2><ul data-start=\"3686\" data-end=\"4072\">\r\n<li data-start=\"3686\" data-end=\"3774\">\r\n<p data-start=\"3688\" data-end=\"3774\"><strong data-start=\"3688\" data-end=\"3739\">Classical Dance (Bharatanatyam, Kathak, Odissi)</strong> – Perfect for cultural contests.</p>\r\n</li>\r\n<li data-start=\"3775\" data-end=\"3843\">\r\n<p data-start=\"3777\" data-end=\"3843\"><strong data-start=\"3777\" data-end=\"3793\">Contemporary</strong> – Great for expressing emotions and creativity.</p>\r\n</li>\r\n<li data-start=\"3844\" data-end=\"3918\">\r\n<p data-start=\"3846\" data-end=\"3918\"><strong data-start=\"3846\" data-end=\"3872\">Hip-Hop &amp; Street Dance</strong> – High-energy, crowd-pleasing performances.</p>\r\n</li>\r\n<li data-start=\"3919\" data-end=\"4018\">\r\n<p data-start=\"3921\" data-end=\"4018\"><strong data-start=\"3921\" data-end=\"3940\">Bollywood Dance</strong> – Popular in most <strong data-start=\"3959\" data-end=\"3989\">dance competitions in Pune</strong> due to its vibrant appeal.</p>\r\n</li>\r\n<li data-start=\"4019\" data-end=\"4072\">\r\n<p data-start=\"4021\" data-end=\"4072\"><strong data-start=\"4021\" data-end=\"4031\">Fusion</strong> – Combining styles for a modern twist.</p></li></ul><h2 data-start=\"4079\" data-end=\"4096\">The Takeaway</h2><p data-start=\"4098\" data-end=\"4325\">From the first <strong data-start=\"4113\" data-end=\"4144\">twirl to the shining trophy</strong>, competitive dance helps children grow in ways that extend far beyond the stage. It teaches resilience, discipline, and confidence – life skills that will stay with them forever.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"4327\" data-end=\"4577\">If you’re based in Pune, enrolling your child in a reputed dance academy and letting them experience <strong data-start=\"4428\" data-end=\"4452\">child dance contests</strong> could be one of the best gifts you give them. Who knows – today’s shy twirls could turn into tomorrow’s dazzling trophies.</p>', '1759255865_876e31fb1f1b7d069492.png', NULL, '2025-09-03 21:35:44', '2025-09-30 23:41:05'),
(51, 12, 'Fun, Fitness & Focus – What Makes Our Toddler Batches Special', 'fun-fitness-focus-what-makes-our-toddler-batches-special', '<p data-start=\"177\" data-end=\"591\">The early years of a child’s life are crucial for building habits that last a lifetime. While academics and playtime are important, structured <strong data-start=\"320\" data-end=\"347\">toddler fitness in Pune</strong> is fast becoming an essential part of childhood development. Parents today are realizing that introducing kids to movement, exercise, and guided activities at an early age helps them grow not just physically but mentally and emotionally too.</p><p data-start=\"593\" data-end=\"838\">At our <strong data-start=\"600\" data-end=\"620\">kids gym in Pune</strong>, we have designed special toddler batches that go beyond simple play. They combine <strong data-start=\"704\" data-end=\"731\">fun, fitness, and focus</strong>, ensuring that children enjoy every moment while building the foundation of a healthy, active lifestyle.</p><h2 data-start=\"845\" data-end=\"882\">Why Fitness Matters for Toddlers</h2><p data-start=\"884\" data-end=\"1164\">Children under the age of 5 are in a rapid stage of development. Their muscles, motor skills, and cognitive abilities are growing every day. Without structured activities, toddlers may spend more time on screens or inactive play. That’s why guided <strong data-start=\"1132\" data-end=\"1153\">kids gym sessions</strong> help in:</p><ul data-start=\"1165\" data-end=\"1391\">\r\n<li data-start=\"1165\" data-end=\"1214\">\r\n<p data-start=\"1167\" data-end=\"1214\">Building strength, coordination, and balance.</p>\r\n</li>\r\n<li data-start=\"1215\" data-end=\"1275\">\r\n<p data-start=\"1217\" data-end=\"1275\">Encouraging active habits instead of sedentary routines.</p>\r\n</li>\r\n<li data-start=\"1276\" data-end=\"1336\">\r\n<p data-start=\"1278\" data-end=\"1336\">Supporting better focus, attention span, and confidence.</p>\r\n</li>\r\n<li data-start=\"1337\" data-end=\"1391\">\r\n<p data-start=\"1339\" data-end=\"1391\">Teaching teamwork and discipline in a playful way.</p></li></ul><h2 data-start=\"1398\" data-end=\"1442\">What Makes Our Toddler Batches Special?</h2><h3 data-start=\"1444\" data-end=\"1482\">1. <strong data-start=\"1451\" data-end=\"1480\">Playful Learning Approach</strong></h3><p data-start=\"1483\" data-end=\"1678\">We believe toddlers learn best when they’re having fun. Activities like obstacle courses, ball games, and balance exercises are carefully designed to look like play but focus on skill-building.</p><h3 data-start=\"1680\" data-end=\"1718\">2. <strong data-start=\"1687\" data-end=\"1716\">Age-Appropriate Exercises</strong></h3><p data-start=\"1719\" data-end=\"1922\">Not all exercises are suitable for young kids. Our trained coaches ensure each session includes safe, developmentally-appropriate activities that enhance flexibility, coordination, and muscle strength.</p><h3 data-start=\"1924\" data-end=\"1968\">3. <strong data-start=\"1931\" data-end=\"1966\">Building Focus Through Movement</strong></h3><p data-start=\"1969\" data-end=\"2158\">While running, jumping, and balancing may look like simple fun, these activities actually train toddlers to concentrate, follow instructions, and build patience—all essential life skills.</p><h3 data-start=\"2160\" data-end=\"2202\">4. <strong data-start=\"2167\" data-end=\"2200\">Safe &amp; Supportive Environment</strong></h3><p data-start=\"2203\" data-end=\"2356\">Our <strong data-start=\"2207\" data-end=\"2227\">kids gym in Pune</strong> is equipped with soft mats, safety gear, and well-supervised setups so parents can relax knowing their child is in safe hands.</p><h3 data-start=\"2358\" data-end=\"2401\">5. <strong data-start=\"2365\" data-end=\"2399\">Confidence Boosting Activities</strong></h3><p data-start=\"2402\" data-end=\"2603\">Each session is designed to give toddlers a sense of achievement. Small wins—like completing a mini obstacle course or balancing longer than before—instill self-belief and confidence at an early age.</p><h2 data-start=\"2610\" data-end=\"2650\">The Balance of Fun, Fitness &amp; Focus</h2><p data-start=\"2652\" data-end=\"2750\">Our toddler batches are not just about physical activity; they combine three important elements:</p><ul data-start=\"2751\" data-end=\"3017\">\r\n<li data-start=\"2751\" data-end=\"2836\">\r\n<p data-start=\"2753\" data-end=\"2836\"><strong data-start=\"2753\" data-end=\"2760\">Fun</strong> – Games, music, and interactive activities keep kids excited and engaged.</p>\r\n</li>\r\n<li data-start=\"2837\" data-end=\"2917\">\r\n<p data-start=\"2839\" data-end=\"2917\"><strong data-start=\"2839\" data-end=\"2850\">Fitness</strong> – Exercises improve agility, flexibility, strength, and stamina.</p>\r\n</li>\r\n<li data-start=\"2918\" data-end=\"3017\">\r\n<p data-start=\"2920\" data-end=\"3017\"><strong data-start=\"2920\" data-end=\"2929\">Focus</strong> – Structured routines help toddlers develop discipline, patience, and attention span.</p>\r\n</li>\r\n</ul><p data-start=\"3019\" data-end=\"3120\">This unique combination prepares children for school readiness, sports, and overall healthy growth.</p><h2 data-start=\"3127\" data-end=\"3176\">Why Parents Love Our Toddler Fitness Program</h2><ul data-start=\"3178\" data-end=\"3418\">\r\n<li data-start=\"3178\" data-end=\"3232\">\r\n<p data-start=\"3180\" data-end=\"3232\">Convenient batch timings that suit busy schedules.</p>\r\n</li>\r\n<li data-start=\"3233\" data-end=\"3298\">\r\n<p data-start=\"3235\" data-end=\"3298\">Visible improvement in children’s energy levels and behavior.</p>\r\n</li>\r\n<li data-start=\"3299\" data-end=\"3349\">\r\n<p data-start=\"3301\" data-end=\"3349\">A safe, nurturing environment for little ones.</p>\r\n</li>\r\n<li data-start=\"3350\" data-end=\"3418\">\r\n<p data-start=\"3352\" data-end=\"3418\">Guidance from experienced fitness and child development coaches.</p>\r\n</li>\r\n</ul><p data-start=\"3420\" data-end=\"3541\">Many parents share that their kids look forward to every class, making weekends or evenings more joyful and productive.</p><h2 data-start=\"3548\" data-end=\"3563\">Conclusion</h2><p data-start=\"3565\" data-end=\"3803\">The right start can make all the difference in a child’s growth. By enrolling your child in <strong data-start=\"3657\" data-end=\"3684\">toddler fitness in Pune</strong>, you’re not just choosing physical activity—you’re giving them a strong foundation of health, focus, and confidence.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"3805\" data-end=\"3954\">At our <strong data-start=\"3812\" data-end=\"3832\">kids gym in Pune</strong>, we’re proud to create an environment where toddlers grow stronger, sharper, and happier—one playful session at a time.</p>', '1759255614_fdbed970d872892e8085.png', NULL, '2025-09-03 21:50:06', '2025-09-30 23:36:54'),
(54, 12, 'Top 10 Questions Parents Ask Before Enrolling Kids in Sports ', 'top-10-questions-parents-ask-before-enrolling-kids-in-sports', '<p data-start=\"185\" data-end=\"555\">Enrolling your child in sports is one of the best investments you can make in their physical health, mental growth, and overall personality development. But as parents, it’s natural to have concerns before signing up your child for any program. From safety and coaching style to balancing academics and sports, parents want to be sure they are making the right choice.</p><p data-start=\"557\" data-end=\"750\">To make things easier, we’ve compiled the <strong data-start=\"599\" data-end=\"633\">top 10 sports FAQs parents ask</strong>—along with expert answers—so you can use this as a <strong data-start=\"685\" data-end=\"708\">kids coaching guide</strong> when choosing the right sports academy.</p><h2 data-start=\"757\" data-end=\"821\">1. What is the right age to start sports training for kids?</h2><p data-start=\"822\" data-end=\"1109\">Most experts recommend starting with structured sports activities between <strong data-start=\"896\" data-end=\"908\">ages 4–6</strong>. At this stage, children are developing motor skills, coordination, and balance. For competitive training, ages 8–10 are ideal as children become more disciplined and can follow instructions better.</p><h2 data-start=\"1116\" data-end=\"1171\">2. How do I know which sport is best for my child?</h2><p data-start=\"1172\" data-end=\"1537\">Every child is unique. Observe your child’s interests—do they enjoy running, teamwork, or rhythmic movement? If unsure, enroll them in a <strong data-start=\"1309\" data-end=\"1332\">multi-sport program</strong> so they can try different activities before focusing on one. A professional <strong data-start=\"1409\" data-end=\"1432\">kids coaching guide</strong> at the academy can also help assess which sport suits your child’s personality and physical abilities.</p><h2 data-start=\"1544\" data-end=\"1587\">3. Are sports safe for young children?</h2><p data-start=\"1588\" data-end=\"1694\">Yes—when conducted under <strong data-start=\"1613\" data-end=\"1632\">trained coaches</strong> with proper safety measures. Always ensure the academy has:</p><ul data-start=\"1695\" data-end=\"1842\">\r\n<li data-start=\"1695\" data-end=\"1718\">\r\n<p data-start=\"1697\" data-end=\"1718\">Certified trainers.</p>\r\n</li>\r\n<li data-start=\"1719\" data-end=\"1746\">\r\n<p data-start=\"1721\" data-end=\"1746\">First-aid kits on-site.</p>\r\n</li>\r\n<li data-start=\"1747\" data-end=\"1811\">\r\n<p data-start=\"1749\" data-end=\"1811\">Mandatory safety gear (helmets, pads, etc., where required).</p>\r\n</li>\r\n<li data-start=\"1812\" data-end=\"1842\">\r\n<p data-start=\"1814\" data-end=\"1842\">Safe and clean facilities.</p></li></ul><h2 data-start=\"1849\" data-end=\"1906\">4. How can I balance academics with sports training?</h2><p data-start=\"1907\" data-end=\"2251\">One of the most common <strong data-start=\"1930\" data-end=\"1957\">sports FAQs parents ask</strong> is about managing schoolwork. The answer lies in scheduling. Many academies offer evening or weekend batches that don’t interfere with studies. In fact, research shows children who play sports are often better at time management and concentration, which can actually improve their academics.</p><h2 data-start=\"2258\" data-end=\"2310\">5. What qualities should I look for in a coach?</h2><p data-start=\"2311\" data-end=\"2333\">A good coach should:</p><ul data-start=\"2334\" data-end=\"2519\">\r\n<li data-start=\"2334\" data-end=\"2371\">\r\n<p data-start=\"2336\" data-end=\"2371\">Be <strong data-start=\"2339\" data-end=\"2368\">qualified and experienced</strong>.</p>\r\n</li>\r\n<li data-start=\"2372\" data-end=\"2420\">\r\n<p data-start=\"2374\" data-end=\"2420\">Have patience and a child-friendly approach.</p>\r\n</li>\r\n<li data-start=\"2421\" data-end=\"2468\">\r\n<p data-start=\"2423\" data-end=\"2468\">Focus on discipline as much as performance.</p>\r\n</li>\r\n<li data-start=\"2469\" data-end=\"2519\">\r\n<p data-start=\"2471\" data-end=\"2519\">Encourage kids through positive reinforcement.</p>\r\n</li>\r\n</ul><p data-start=\"2521\" data-end=\"2588\">Ask other parents for feedback or read reviews before finalizing.</p><h2 data-start=\"2595\" data-end=\"2642\">6. How much training is too much for kids?</h2><p data-start=\"2643\" data-end=\"2880\">For children under 10, <strong data-start=\"2666\" data-end=\"2691\">2–3 sessions per week</strong> is usually sufficient. Overtraining can cause fatigue, burnout, or even injuries. Always start slow and gradually increase the intensity based on your child’s interest and fitness level.</p><h2 data-start=\"2887\" data-end=\"2937\">7. Can sports help my child build confidence?</h2><p data-start=\"2938\" data-end=\"3228\">Absolutely! Sports teach kids how to handle wins and losses, work in teams, and achieve goals through effort. These lessons naturally build confidence and resilience, both on and off the field. This is one of the biggest reasons parents choose sports as part of their child’s development.</p><h2 data-start=\"3235\" data-end=\"3292\">8. Will my child get opportunities for competitions?</h2><p data-start=\"3293\" data-end=\"3565\">Competitions are important for growth, but they should be age-appropriate. Check if the academy organizes <strong data-start=\"3399\" data-end=\"3484\">in-house tournaments, inter-academy matches, or district/state-level competitions</strong>. These experiences give kids exposure, motivation, and a sense of achievement.</p><h2 data-start=\"3572\" data-end=\"3633\">9. How do I handle if my child loses interest in sports?</h2><p data-start=\"3634\" data-end=\"3701\">It’s normal for kids to lose motivation sometimes. The key is to:</p><ul data-start=\"3702\" data-end=\"3841\">\r\n<li data-start=\"3702\" data-end=\"3740\">\r\n<p data-start=\"3704\" data-end=\"3740\">Keep sports fun and pressure-free.</p>\r\n</li>\r\n<li data-start=\"3741\" data-end=\"3783\">\r\n<p data-start=\"3743\" data-end=\"3783\">Let them explore different activities.</p>\r\n</li>\r\n<li data-start=\"3784\" data-end=\"3841\">\r\n<p data-start=\"3786\" data-end=\"3841\">Celebrate small achievements instead of only results.</p>\r\n</li>\r\n</ul><p data-start=\"3843\" data-end=\"3904\">Sometimes, a change of coach or sport can reignite passion.</p><h2 data-start=\"3911\" data-end=\"3982\">10. What role should parents play in their child’s sports journey?</h2><p data-start=\"3983\" data-end=\"4039\">Parents are partners in this journey. Your role is to:</p><ul data-start=\"4040\" data-end=\"4209\">\r\n<li data-start=\"4040\" data-end=\"4080\">\r\n<p data-start=\"4042\" data-end=\"4080\">Provide encouragement, not pressure.</p>\r\n</li>\r\n<li data-start=\"4081\" data-end=\"4123\">\r\n<p data-start=\"4083\" data-end=\"4123\">Ensure regular attendance at practice.</p>\r\n</li>\r\n<li data-start=\"4124\" data-end=\"4164\">\r\n<p data-start=\"4126\" data-end=\"4164\">Support them during wins and losses.</p>\r\n</li>\r\n<li data-start=\"4165\" data-end=\"4209\">\r\n<p data-start=\"4167\" data-end=\"4209\">Communicate with coaches about progress.</p>\r\n</li>\r\n</ul><p data-start=\"4211\" data-end=\"4308\">Children thrive when they know their parents are proud of their efforts, not just the outcomes.</p><h2 data-start=\"4315\" data-end=\"4330\">Conclusion</h2><p data-start=\"4331\" data-end=\"4635\">Sports can shape a child’s future, but only when chosen thoughtfully. These <strong data-start=\"4407\" data-end=\"4441\">top 10 sports FAQs parents ask</strong> cover the most common concerns, from safety to motivation. With the right academy, supportive coaching, and positive parenting, sports can become a powerful tool for your child’s development.</p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p data-start=\"4637\" data-end=\"4772\">So, the next time you’re evaluating options, use this <strong data-start=\"4691\" data-end=\"4714\">kids coaching guide</strong> to ask the right questions and make an informed choice.</p>', '1759255533_984c4a1ac8e23a18017e.png', NULL, '2025-09-03 21:53:43', '2025-09-30 23:35:33');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `court_name` varchar(255) NOT NULL,
  `time_slot` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `book_curt`
--

CREATE TABLE `book_curt` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `online_paid` float DEFAULT 0,
  `cash_pending` float DEFAULT 0,
  `selected_date` varchar(255) NOT NULL,
  `court_name` varchar(255) NOT NULL,
  `slots` text NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `booked_by` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `cancelled_at` datetime DEFAULT NULL,
  `refund_id` varchar(100) DEFAULT NULL,
  `refund_status` varchar(50) DEFAULT NULL,
  `refund_error` text DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_curt`
--

INSERT INTO `book_curt` (`id`, `transaction_id`, `razorpay_payment_id`, `online_paid`, `cash_pending`, `selected_date`, `court_name`, `slots`, `amount`, `booked_by`, `status`, `created_at`, `updated_at`, `cancelled_at`, `refund_id`, `refund_status`, `refund_error`, `location_id`) VALUES
(1, 'N/A', 'N/A', 0, 1900, '2025-09-17', '', '\"[{\\\"court\\\":\\\"Badminton Court 1\\\",\\\"hourType\\\":\\\"Happy Hours\\\",\\\"dayType\\\":\\\"Mon\\u2013Fri\\\",\\\"time\\\":\\\"10:00 AM - 11:00 AM\\\",\\\"price\\\":200},{\\\"court\\\":\\\"Badminton Court 1\\\",\\\"hourType\\\":\\\"Happy Hours\\\",\\\"dayType\\\":\\\"Mon\\u2013Fri\\\",\\\"time\\\":\\\"10:00 PM - 11:00 PM\\\",\\\"price\\\":200},{\\\"court\\\":\\\"Cricket Nets\\\",\\\"hourType\\\":\\\"With Bowling Machine\\\",\\\"dayType\\\":\\\"Tuesday\\u2013Saturday\\\",\\\"time\\\":\\\"10:00 PM - 11:00 PM\\\",\\\"price\\\":1500}]\"', 1900.00, 'abcde@gmail.com', 'full', '2025-09-17 10:33:51', '2025-09-17 10:33:51', NULL, NULL, NULL, NULL, NULL),
(2, 'pay_RIciu3Le7iNmoG', 'pay_RIciu3Le7iNmoG', 200, 0, '2025-09-17', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_MonFri_400_PM__500_PM\"]', 200.00, 'Sarthak', 'full', '2025-09-17 15:15:05', '2025-09-17 15:15:05', NULL, NULL, NULL, NULL, NULL),
(3, 'CASH-1758273773', 'CASH-1758273773', 0, 300, '2025-09-19', 'Badminton Court 4', '[\"slot_Badminton_Court_4_Prime_Hours_MonFri_900_PM__1000_PM\"]', 300.00, 'Jadhav Shubham', 'full', '2025-09-19 14:52:53', '2025-09-19 14:52:53', NULL, NULL, NULL, NULL, NULL),
(4, 'CASH-1758274413', 'CASH-1758274413', 0, 300, '2025-09-19', 'Badminton Court 4', '[\"slot_Badminton_Court_4_Prime_Hours_MonFri_900_PM__1000_PM\"]', 300.00, 'Jadhav Shubham', 'full', '2025-09-19 15:03:33', '2025-09-19 15:03:33', NULL, NULL, NULL, NULL, NULL),
(5, 'N/A', 'N/A', 0, 200, '2025-09-20', '', '\"[{\\\"court\\\":\\\"Badminton Court 4\\\",\\\"hourType\\\":\\\"Happy Hours\\\",\\\"dayType\\\":\\\"Sat\\\",\\\"time\\\":\\\"10:00 AM - 11:00 AM\\\",\\\"price\\\":200}]\"', 200.00, 'anita@gmail.com', 'full', '2025-09-20 18:51:01', '2025-09-20 18:51:01', NULL, NULL, NULL, NULL, NULL),
(6, 'CASH-1758783481', 'CASH-1758783481', 0, 300, '2025-09-25', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Prime_Hours_MonFri_500_PM__600_PM\"]', 300.00, 'Arnav Birari ', 'full', '2025-09-25 12:28:01', '2025-09-25 12:28:01', NULL, NULL, NULL, NULL, NULL),
(7, 'N/A', 'N/A', 0, 300, '2025-09-28', '', '\"[{\\\"court\\\":\\\"Badminton Court 1\\\",\\\"hourType\\\":\\\"Prime Hours\\\",\\\"dayType\\\":\\\"Sun\\\",\\\"time\\\":\\\"8:00 AM - 9:00 AM\\\",\\\"price\\\":300}]\"', 300.00, 'ketan.murudkar1989@gmail.com', 'full', '2025-09-27 12:27:39', '2025-09-27 12:27:39', NULL, NULL, NULL, NULL, NULL),
(8, 'pay_RMXJaHCBO7FEee', 'pay_RMXJaHCBO7FEee', 300, 0, '2025-09-28', '', '\"[{\\\"court\\\":\\\"Badminton Court 1\\\",\\\"hourType\\\":\\\"Prime Hours\\\",\\\"dayType\\\":\\\"Sun\\\",\\\"time\\\":\\\"8:00 AM - 9:00 AM\\\",\\\"price\\\":300}]\"', 300.00, 'ketan.murudkar1989@gmail.com', 'full', '2025-09-27 12:32:50', '2025-09-27 12:32:50', NULL, NULL, NULL, NULL, NULL),
(9, 'CASH-1759039658', 'CASH-1759039658', 0, 400, '2025-09-28', 'Badminton Court 1, Badminton Court 2, Badminton Court 3, Badminton Court 4', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_1200_PM__100_PM\",\"slot_Badminton_Court_1_Happy_Hours_Sun_100_PM__200_PM\"]', 400.00, 'Abhishek Nirmal ', 'full', '2025-09-28 11:37:38', '2025-09-28 11:37:38', NULL, NULL, NULL, NULL, NULL),
(10, 'pay_RMux6odZ6OY9Z9', 'pay_RMux6odZ6OY9Z9', 400, 0, '2025-09-28', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_1200_PM__100_PM\",\"slot_Badminton_Court_1_Happy_Hours_Sun_100_PM__200_PM\"]', 400.00, 'Abhishek Nirmal ', 'full', '2025-09-28 11:40:20', '2025-09-28 11:40:20', NULL, NULL, NULL, NULL, NULL),
(11, 'CASH-1759394467', 'CASH-1759394467', 0, 200, '2025-10-04', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sat_900_PM__1000_PM\"]', 200.00, 'Vaishnavi Sabnis', 'full', '2025-10-02 14:11:07', '2025-10-02 14:11:07', NULL, NULL, NULL, NULL, NULL),
(12, 'CASH-1759509059', 'CASH-1759509059', 0, 600, '2025-10-04', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Prime_Hours_Sat_600_AM__700_AM\",\"slot_Badminton_Court_1_Prime_Hours_Sat_700_AM__800_AM\"]', 600.00, 'Tushar Kurundkar', 'full', '2025-10-03 22:00:59', '2025-10-12 04:31:39', NULL, NULL, NULL, NULL, NULL),
(13, 'pay_RP4FUnffvZwZfy', 'pay_RP4FUnffvZwZfy', 600, 0, '2025-10-04', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Prime_Hours_Sat_600_AM__700_AM\",\"slot_Badminton_Court_1_Prime_Hours_Sat_700_AM__800_AM\"]', 600.00, 'Tushar Kurundkar', 'full', '2025-10-03 22:03:40', '2025-10-03 22:03:40', NULL, NULL, NULL, NULL, NULL),
(14, 'CASH-1759760550', 'CASH-1759760550', 0, 300, '2025-10-06', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Prime_Hours_MonFri_700_AM__800_AM\"]', 300.00, 'Vaishnavi Kadam', 'full', '2025-10-06 19:52:30', '2025-10-06 19:52:30', NULL, NULL, NULL, NULL, NULL),
(15, 'CASH-1759760591', 'CASH-1759760591', 0, 300, '2025-10-06', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Prime_Hours_MonFri_700_AM__800_AM\"]', 300.00, 'Vaishnavi Kadam', 'full', '2025-10-06 19:53:11', '2025-10-06 19:53:11', NULL, NULL, NULL, NULL, NULL),
(16, 'pay_35XYzABC179', 'pay_35XYzABC179', 700, 0, '2025-10-09', 'Badminton Court 1', '[{\"time\":\"10:00-11:00\",\"court\":\"Badminton Court 1\",\"selected_date\":\"2025-10-10\"}]', 1000.00, 'Guest', 'full', '2025-10-09 09:06:08', '2025-10-09 09:06:08', NULL, NULL, NULL, NULL, NULL),
(17, 'pay_35XYzABC179', 'pay_35XYzABC179', 700, 0, '2025-10-09', 'Badminton Court 1', '[{\"time\":\"10:00-11:00\",\"court\":\"Badminton Court 1\",\"selected_date\":\"2025-10-10\"}]', 1000.00, 'Guest', 'full', '2025-10-09 09:06:26', '2025-10-09 09:06:26', NULL, NULL, NULL, NULL, NULL),
(18, 'pay_35XYzABC179', 'pay_35XYzABC179', 700, 0, '2025-10-09', 'Badminton Court 1', '[{\"time\":\"10:00-11:00\",\"court\":\"Badminton Court 1\",\"selected_date\":\"2025-10-10\"}]', 1000.00, 'Guest', 'full', '2025-10-09 09:06:28', '2025-10-09 09:06:28', NULL, NULL, NULL, NULL, NULL),
(19, 'pay_35XYzABC174', 'pay_35XYzABC174', 700, 0, '2025-10-09', 'Badminton Court 1', '[{\"time\":\"10:00-11:00\",\"court\":\"Badminton Court 1\",\"selected_date\":\"2025-10-10\"}]', 1000.00, 'Guest', 'full', '2025-10-09 09:06:37', '2025-10-12 06:22:46', NULL, NULL, NULL, NULL, NULL),
(21, 'pay_RSX9cMpc0adjQ4', 'pay_RSX9cMpc0adjQ4', 200, 0, '2025-10-12', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_500_PM__600_PM\"]', 200.00, 'Manali Bhandari', 'full', '2025-10-12 16:17:23', '2025-10-27 06:21:04', NULL, NULL, NULL, NULL, NULL),
(22, 'pay_RUzLXoUOYjSQXz', 'pay_RUzLXoUOYjSQXz', 200, 0, '2025-10-18', 'Badminton Court 1', '\"[{\\\"court\\\":\\\"Badminton Court 2\\\",\\\"hourType\\\":\\\"Happy Hours\\\",\\\"dayType\\\":\\\"Sat\\\",\\\"time\\\":\\\"6:00 PM - 7:00 PM\\\",\\\"price\\\":200}]\"', 200.00, 'amrutabharekar20@gmail.com', 'full', '2025-10-18 21:10:15', '2025-10-27 06:28:11', NULL, NULL, NULL, NULL, NULL),
(36, 'CASH-1761567371', 'CASH-1761567371', 0, 800, '2025-10-27', 'Badminton Court 1, Pickle Ball (Indoor)', '[\"slot_Badminton_Court_1_Happy_Hours_MonFri_900_AM_to_1000_AM\",\"slot_Badminton_Court_1_Happy_Hours_MonFri_1000_PM_to_1100_PM\",\"slot_Pickle_Ball_Indoor_Happy_Hours_MonFri_900_AM_to_1000_AM\"]', 800.00, 'admin', 'full', '2025-10-27 17:46:11', '2025-10-27 17:46:11', NULL, NULL, NULL, NULL, NULL),
(38, 'pay_35XYzABC179', 'pay_35XYzABC179', 500, 0, '2025-09-31', '', '[\"10:00-11:00\",\"11:00-12:00\"]', 1000.00, 'Guest', 'full', '2025-10-28 11:11:28', '2025-10-28 11:11:28', NULL, NULL, NULL, NULL, NULL),
(78, 'pay_RRqhBqnXsvLYQE', 'pay_RRqhBqnXsvLYQE', 1000, 0, '2025-11-02', 'Badminton Court 4, Cricket', '[{\"court\":\"Badminton Court 4\",\"time\":\"10:00 AM to 11:00 AM\"}]', 1000.00, 'Guest', 'partial_cancelled', '2025-10-31 11:59:36', '2025-10-31 17:17:05', NULL, NULL, NULL, 'The payment has been fully refunded already', NULL),
(79, 'pay_RRqhBqnXsvLYQE', 'pay_RRqhBqnXsvLYQE', 1000, 0, '2025-11-03', 'Badminton Court 4', '[{\"court\":\"Badminton Court 4\",\"time\":\"10:00 AM to 11:00 AM\"}]', 1000.00, 'Guest', 'full', '2025-10-31 11:59:36', '2025-10-31 11:59:36', NULL, NULL, NULL, NULL, NULL),
(80, 'hudle', 'hudle', 300, 0, '2025-11-04', '', '[\"6:00-07:00\"]', 300.00, 'Guest', 'cancelled', '2025-10-31 12:01:10', '2025-10-31 12:02:19', '2025-10-31 12:02:19', NULL, NULL, NULL, NULL),
(81, 'hudle', 'hudle', 300, 0, '2025-11-04', '', '[\"6:00-07:00\"]', 300.00, 'Guest', 'cancelled', '2025-10-31 12:01:31', '2025-10-31 12:02:13', '2025-10-31 12:02:13', NULL, NULL, NULL, NULL),
(82, 'hudle', 'hudle', 300, 0, '2025-11-04', '', '[\"6:00-07:00\"]', 300.00, 'Guest', 'cancelled', '2025-10-31 12:01:53', '2025-10-31 12:02:01', '2025-10-31 12:02:01', NULL, NULL, NULL, NULL),
(83, 'pay_RRqhBqnXsvLYQE', 'pay_RRqhBqnXsvLYQE', 1000, 0, '2025-11-02', 'Badminton Court 4, Cricket', '[{\"court\":\"Badminton Court 4\",\"time\":\"12:00 PM to 01:00 PM\"},{\"court\":\"Cricket\",\"time\":\"01:00 PM to 02:00 PM\"}]', 1000.00, 'Guest', 'full', '2025-10-31 12:04:16', '2025-10-31 12:04:16', NULL, NULL, NULL, NULL, NULL),
(84, 'pay_RRqhBqnXsvLYQE', 'pay_RRqhBqnXsvLYQE', 1000, 0, '2025-11-03', 'Badminton Court 4', '[{\"court\":\"Badminton Court 4\",\"time\":\"11:00 AM to 12:00 PM\"}]', 1000.00, 'Guest', 'full', '2025-10-31 12:04:16', '2025-10-31 12:04:16', NULL, NULL, NULL, NULL, NULL),
(85, 'pay_RRqhBqnXsvLYQE', 'pay_RRqhBqnXsvLYQE', 1000, 0, '2025-11-02', 'Badminton Court 2, Cricket', '[{\"court\":\"Badminton Court 2\",\"time\":\"12:00 PM to 01:00 PM\"},{\"court\":\"Cricket\",\"time\":\"02:00 PM to 03:00 PM\"}]', 1000.00, 'Guest', 'full', '2025-10-31 12:12:08', '2025-10-31 12:12:08', NULL, NULL, NULL, NULL, NULL),
(86, 'pay_RRqhBqnXsvLYQE', 'pay_RRqhBqnXsvLYQE', 1000, 0, '2025-11-03', 'Badminton Court 3', '[{\"court\":\"Badminton Court 3\",\"time\":\"11:00 AM to 12:00 PM\"}]', 1000.00, 'Guest', 'full', '2025-10-31 12:12:08', '2025-10-31 12:12:08', NULL, NULL, NULL, NULL, NULL),
(87, 'hudle', 'hudle', 200, 0, '2025-11-03', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"9:00 AM to 10:00 AM\"}]', 200.00, 'Guest', 'cancelled', '2025-10-31 17:40:10', '2025-10-31 18:06:34', '2025-10-31 18:06:34', NULL, NULL, 'The id provided does not exist', NULL),
(88, 'hudle', 'hudle', 200, 0, '2025-11-03', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"9:00 AM to 10:00 AM\"}]', 200.00, 'Guest', 'cancelled', '2025-10-31 17:40:33', '2025-10-31 17:40:47', '2025-10-31 17:40:47', NULL, NULL, NULL, NULL),
(89, 'hudle', 'hudle', 200, 0, '2025-11-03', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"9:00 AM to 10:00 AM\"}]', 200.00, 'Guest', 'cancelled', '2025-10-31 17:43:14', '2025-10-31 17:43:24', '2025-10-31 17:43:24', NULL, NULL, NULL, NULL),
(90, 'hudle', 'hudle', 200, 0, '2025-11-03', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"9:00 AM to 10:00 AM\"}]', 200.00, 'Guest', 'cancelled', '2025-10-31 17:48:05', '2025-10-31 12:34:17', '2025-10-31 17:48:17', NULL, NULL, NULL, NULL),
(91, 'CASH-1761933471', 'CASH-1761933471', 0, 300, '2025-11-02', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Prime_Hours_Sun_700_AM_to_800_AM\"]', 300.00, 'Parth Mangesh Salvi', 'full', '2025-10-31 23:27:51', '2025-10-31 23:27:51', NULL, NULL, NULL, NULL, NULL),
(92, 'hudle', 'hudle', 200, 0, '2025-11-05', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"9:00 AM to 10:00 AM\"}]', 200.00, 'Guest', 'cancelled', '2025-11-03 12:47:30', '2025-11-03 12:48:03', '2025-11-03 12:48:03', NULL, NULL, NULL, NULL),
(93, 'hudle', 'hudle', 300, 0, '2025-11-07', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"06:00 AM to 07:00 AM\"}]', 300.00, 'Guest', 'cancelled', '2025-11-03 12:59:52', '2025-11-03 13:02:34', '2025-11-03 13:02:34', NULL, NULL, NULL, NULL),
(94, 'hudle', 'hudle', 300, 0, '2025-11-07', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"07:00 AM to 08:00 AM\"}]', 300.00, 'Guest', 'cancelled', '2025-11-03 13:02:10', '2025-11-03 13:04:31', '2025-11-03 13:04:31', NULL, NULL, NULL, NULL),
(95, 'hudle', 'hudle', 300, 0, '2025-11-07', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"06:00 AM to 07:00 AM\"}]', 300.00, 'Guest', 'cancelled', '2025-11-03 13:07:10', '2025-11-03 13:08:43', '2025-11-03 13:08:43', NULL, NULL, NULL, NULL),
(96, 'hudle', 'hudle', 300, 0, '2025-11-07', 'Badminton Court 1', '[{\"court\":\"Badminton Court 1\",\"time\":\"06:00 AM to 07:00 AM\"}]', 300.00, 'Guest', 'cancelled', '2025-11-03 13:09:47', '2025-11-03 13:10:17', '2025-11-03 13:10:17', NULL, NULL, NULL, NULL),
(97, 'pay_MX8X9YZ12345', 'pay_MX8X9YZ12345', 1200, 0, '2025-11-05', 'BasketBall Court', '[{\"court\":\"BasketBall Court\",\"time\":\"8:00 AM to 9:00 AM\",\"price\":750,\"type\":\"Regular Hours\"},{\"court\":\"BasketBall Court\",\"time\":\"9:00 AM to 10:00 AM\",\"price\":750,\"type\":\"Regular Hours\"}]', 1200.00, 'Guest', 'full', '2025-11-04 17:11:48', '2025-11-04 17:11:48', NULL, NULL, NULL, NULL, NULL),
(98, 'pay_MX8X9YZ12345', 'pay_MX8X9YZ12345', 1200, 0, '2025-11-05', 'BasketBall Court', '[{\"court\":\"BasketBall Court\",\"time\":\"8:00 AM to 9:00 AM\",\"price\":750,\"type\":\"Regular Hours\"},{\"court\":\"BasketBall Court\",\"time\":\"9:00 AM to 10:00 AM\",\"price\":750,\"type\":\"Regular Hours\"}]', 1200.00, 'Guest', 'full', '2025-11-04 17:12:24', '2025-11-04 17:12:24', NULL, NULL, NULL, NULL, 2),
(99, 'CASH-1762600067', 'CASH-1762600067', 0, 200, '2025-11-08', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sat_800_PM_to_900_PM\"]', 200.00, 'Ajay Kulkarni', 'full', '2025-11-08 16:37:47', '2025-11-08 16:37:47', NULL, NULL, NULL, NULL, NULL),
(100, 'CASH-1762682951', 'CASH-1762682951', 0, 200, '2025-11-09', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_600_PM_to_700_PM\"]', 200.00, 'Tushar Maurya', 'full', '2025-11-09 15:39:11', '2025-11-09 15:39:11', NULL, NULL, NULL, NULL, NULL),
(101, 'CASH-1762683167', 'CASH-1762683167', 0, 200, '2025-11-09', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_600_PM_to_700_PM\"]', 200.00, 'Tushar Maurya', 'full', '2025-11-09 15:42:47', '2025-11-09 15:42:47', NULL, NULL, NULL, NULL, NULL),
(102, 'CASH-1763460384', 'CASH-1763460384', 0, 400, '2025-11-19', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_1000_AM_to_1100_AM\",\"slot_Badminton_Court_2_Happy_Hours_MonFri_1100_AM_to_1200_PM\"]', 400.00, 'Durvesh Patil', 'full', '2025-11-18 15:36:24', '2025-11-18 15:36:24', NULL, NULL, NULL, NULL, NULL),
(103, 'CASH-1763538516', 'CASH-1763538516', 0, 200, '2025-11-20', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_MonFri_400_PM_to_500_PM\"]', 200.00, 'wanskie gojo', 'full', '2025-11-19 13:18:36', '2025-11-19 13:18:36', NULL, NULL, NULL, NULL, NULL),
(104, 'pay_RhajNp76wn6Lcw', 'pay_RhajNp76wn6Lcw', 300, 0, '2025-11-19', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Prime_Hours_MonFri_800_AM_to_900_AM\"]', 300.00, 'Aditya Naik Nimbalkar', 'full', '2025-11-19 17:32:26', '2025-11-19 17:32:26', NULL, NULL, NULL, NULL, NULL),
(105, 'pay_RhgRmOKAcQsGz9', 'pay_RhgRmOKAcQsGz9', 200, 0, '2025-11-20', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_MonFri_200_PM_to_300_PM\"]', 200.00, 'SACHIN SAI', 'full', '2025-11-19 23:07:57', '2025-11-19 23:07:57', NULL, NULL, NULL, NULL, NULL),
(106, 'pay_Ri28daiysgPHJu', 'pay_Ri28daiysgPHJu', 400, 0, '2025-11-20', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_MonFri_1000_PM_to_1100_PM\",\"slot_Badminton_Court_1_Happy_Hours_MonFri_1100_PM_to_1200_AM\"]', 400.00, 'Himanshu Patil', 'full', '2025-11-20 20:21:00', '2025-11-20 20:21:00', NULL, NULL, NULL, NULL, NULL),
(107, 'CASH-1763710029', 'CASH-1763710029', 0, 400, '2025-11-23', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_500_PM_to_600_PM\",\"slot_Badminton_Court_1_Happy_Hours_Sun_600_PM_to_700_PM\"]', 400.00, 'Shubham Jain', 'full', '2025-11-21 12:57:09', '2025-11-21 12:57:09', NULL, NULL, NULL, NULL, NULL),
(108, 'CASH-1763710037', 'CASH-1763710037', 0, 400, '2025-11-23', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_500_PM_to_600_PM\",\"slot_Badminton_Court_1_Happy_Hours_Sun_600_PM_to_700_PM\"]', 400.00, 'Shubham Jain', 'full', '2025-11-21 12:57:17', '2025-11-21 12:57:17', NULL, NULL, NULL, NULL, NULL),
(109, 'pay_RiJ8WtdbFqp5Wu', 'pay_RiJ8WtdbFqp5Wu', 400, 0, '2025-11-23', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sun_500_PM_to_600_PM\",\"slot_Badminton_Court_1_Happy_Hours_Sun_600_PM_to_700_PM\"]', 400.00, 'Shubham Jain', 'full', '2025-11-21 12:58:52', '2025-11-21 12:58:52', NULL, NULL, NULL, NULL, NULL),
(110, 'CASH-1763741253', 'CASH-1763741253', 0, 200, '2025-11-22', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_Sat_500_PM_to_600_PM\"]', 200.00, 'shivani gandhe', 'full', '2025-11-21 21:37:33', '2025-11-21 21:37:33', NULL, NULL, NULL, NULL, NULL),
(111, 'pay_RiS35Wp06c1BXH', 'pay_RiS35Wp06c1BXH', 200, 0, '2025-11-22', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_Sat_500_PM_to_600_PM\"]', 200.00, 'shivani gandhe', 'full', '2025-11-21 21:41:53', '2025-11-21 21:41:53', NULL, NULL, NULL, NULL, NULL),
(112, 'CASH-1763991137', 'CASH-1763991137', 0, 200, '2025-11-25', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_900_AM_to_1000_AM\"]', 200.00, 'Nikhil Kulkarni', 'full', '2025-11-24 19:02:17', '2025-11-24 19:02:17', NULL, NULL, NULL, NULL, NULL),
(113, 'CASH-1764133162', 'CASH-1764133162', 0, 200, '2025-11-26', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_300_PM_to_400_PM\"]', 200.00, 'Yuga Naik', 'full', '2025-11-26 10:29:22', '2025-11-26 10:29:22', NULL, NULL, NULL, NULL, NULL),
(114, 'pay_RkdRiammQISFmT', 'pay_RkdRiammQISFmT', 200, 0, '2025-11-27', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_200_PM_to_300_PM\"]', 200.00, 'SACHIN SAI', 'full', '2025-11-27 10:08:55', '2025-11-27 10:08:55', NULL, NULL, NULL, NULL, NULL),
(115, 'pay_Rkf8k1E700LqFT', 'pay_Rkf8k1E700LqFT', 200, 0, '2025-11-27', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_MonFri_400_PM_to_500_PM\"]', 200.00, 'MRUNAL SHINDE', 'full', '2025-11-27 11:48:16', '2025-11-27 11:48:16', NULL, NULL, NULL, NULL, NULL),
(116, 'CASH-1764247592', 'CASH-1764247592', 0, 400, '2025-11-29', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sat_500_PM_to_600_PM\",\"slot_Badminton_Court_1_Happy_Hours_Sat_600_PM_to_700_PM\"]', 400.00, 'Shubham Jain', 'full', '2025-11-27 18:16:32', '2025-11-27 18:16:32', NULL, NULL, NULL, NULL, NULL),
(117, 'pay_RklogggVQ8vhcG', 'pay_RklogggVQ8vhcG', 400, 0, '2025-11-29', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sat_500_PM_to_600_PM\",\"slot_Badminton_Court_1_Happy_Hours_Sat_600_PM_to_700_PM\"]', 400.00, 'Shubham Jain', 'full', '2025-11-27 18:21:48', '2025-11-27 18:21:48', NULL, NULL, NULL, NULL, NULL),
(118, 'CASH-1764267120', 'CASH-1764267120', 0, 200, '2025-11-28', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_300_PM_to_400_PM\"]', 200.00, 'Gayatri Sonkawade', 'full', '2025-11-27 23:42:00', '2025-11-27 23:42:00', NULL, NULL, NULL, NULL, NULL),
(119, 'CASH-1764267167', 'CASH-1764267167', 0, 200, '2025-11-28', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_300_PM_to_400_PM\"]', 200.00, 'Gayatri Sonkawade', 'full', '2025-11-27 23:42:47', '2025-11-27 23:42:47', NULL, NULL, NULL, NULL, NULL),
(120, 'CASH-1764267199', 'CASH-1764267199', 0, 200, '2025-11-28', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_300_PM_to_400_PM\"]', 200.00, 'Gayatri Sonkawade', 'full', '2025-11-27 23:43:19', '2025-11-27 23:43:19', NULL, NULL, NULL, NULL, NULL),
(121, 'CASH-1764309097', 'CASH-1764309097', 0, 200, '2025-11-28', 'Badminton Court 2', '[\"slot_Badminton_Court_2_Happy_Hours_MonFri_400_PM_to_500_PM\"]', 200.00, 'Gayatri Sonkawade', 'full', '2025-11-28 11:21:37', '2025-11-28 11:21:37', NULL, NULL, NULL, NULL, NULL),
(122, 'CASH-1764399340', 'CASH-1764399340', 0, 200, '2025-11-29', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Happy_Hours_Sat_100_PM_to_200_PM\"]', 200.00, 'Piyush Suryawanshi', 'full', '2025-11-29 12:25:40', '2025-11-29 12:25:40', NULL, NULL, NULL, NULL, NULL),
(123, 'pay_Rld7coRWkyQF5u', 'pay_Rld7coRWkyQF5u', 300, 0, '2025-11-30', 'Badminton Court 1', '[\"slot_Badminton_Court_1_Prime_Hours_Sun_800_AM_to_900_AM\"]', 300.00, 'Shubham Jain', 'full', '2025-11-29 22:28:49', '2025-11-29 22:28:49', NULL, NULL, NULL, NULL, NULL),
(124, 'CASH-1764439867', 'CASH-1764439867', 0, 1000, '2025-11-30', 'Cricket Nets', '[\"slot_Cricket_Nets_With_Bowling_Machine_Sunday_900_AM_to_1000_AM\"]', 1000.00, 'Rushikesh Pawar', 'full', '2025-11-29 23:41:07', '2025-11-29 23:41:07', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cancelation_policies`
--

CREATE TABLE `cancelation_policies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cancelation_policies`
--

INSERT INTO `cancelation_policies` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Cancelation policy', '<div>CANCELLATION POLICY</div><div><br></div><div>Nahata Sports Complex maintains a strict no-cancellation policy:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Once a booking is confirmed, it is final and cannot be cancelled, modified, or rescheduled under any circumstances.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>In the rare event that Nahata Sports Complex cancels a booking for operational reasons, management may offer alternative slots or compensation at its discretion. Management’s decision in such cases will be final and binding.</div><div><br style=\"color: rgb(33, 37, 41); font-family: Poppins;\"></div>', '2025-07-17 12:25:15', '2025-08-14 09:28:10');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(8, 'Olympics 2036 & Indian Sports Future', 'olympics-2036-indian-sports-future', '2025-08-28 11:01:20', '2025-08-28 12:20:08'),
(9, 'Sports & Economy', 'sports-economy', '2025-08-31 10:16:21', '2025-08-31 10:16:21'),
(10, 'Sports Development', 'sports-development', '2025-08-31 10:21:53', '2025-08-31 10:21:53'),
(11, 'Olympics 2036', 'olympics-2036', '2025-09-01 12:55:11', '2025-09-01 12:55:11'),
(12, 'Kids Fitness & Early Development', 'kids-fitness-early-development', '2025-09-02 12:17:25', '2025-09-02 12:17:25'),
(13, 'Child Development & Sports Education', 'child-development-sports-education', '2025-09-02 12:21:23', '2025-09-02 12:21:23'),
(14, 'Navratri', 'navratri', '2025-10-04 19:59:31', '2025-10-04 19:59:31');

-- --------------------------------------------------------

--
-- Table structure for table `centers`
--

CREATE TABLE `centers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `map_url` text NOT NULL,
  `sports` text NOT NULL,
  `images` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `centers`
--

INSERT INTO `centers` (`id`, `name`, `address`, `map_url`, `sports`, `images`) VALUES
(10, 'Gangadham Chowk', 'Gangadham Chowk', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.872011586733!2d73.82829511487057!3d18.45827248740439!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c0a67b0a6d7b%3A0x2e04a4aa3f97b3e4!2sSinhagad%20Road%2C%20Pune%2C%20Maharashtra%20411030%2C%20India!5e0!3m2!1sen!2sus!4v1688487362635!5m2!1sen!2sus\"                         style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade', '[\"CRICKET | BASKETBALL | SKATING | BADMINTON | KARATE | FUN FITNESS | DANCE & ZUMBA\"]', '[\"uploads\\/multicenters\\/1759483750_393af345220c46a94129.jpg\",\"uploads\\/multicenters\\/1759483750_5bbb21b20216dbd9cd04.jpg\",\"uploads\\/multicenters\\/1759483750_c32b740954f32f2539ef.jpg\",\"uploads\\/multicenters\\/1759483750_5b67bbd87a8cd9a5edfe.jpg\",\"uploads\\/multicenters\\/1759483750_c3b41b6b170d426b9d9e.jpg\",\"uploads\\/multicenters\\/1759483750_c998a58d072bcb220e41.jpg\",\"uploads\\/multicenters\\/1759483750_ddda49ddea07f139e71b.jpg\"]'),
(11, 'Sinhagad Road', 'Sinhagad Road', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.872011586733!2d73.82829511487057!3d18.45827248740439!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c0a67b0a6d7b%3A0x2e04a4aa3f97b3e4!2sSinhagad%20Road%2C%20Pune%2C%20Maharashtra%20411030%2C%20India!5e0!3m2!1sen!2sus!4v1688487362635!5m2!1sen!2sus\"                         style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade', '[\"CRICKET | BASKETBALL | SKATING | BADMINTON | KARATE | FUN FITNESS | DANCE & ZUMBA\"]', '[\"uploads\\/multicenters\\/1759483819_195857b780fca9362bae.jpg\",\"uploads\\/multicenters\\/1759483819_59bb25d52fa63b03ffce.jpg\",\"uploads\\/multicenters\\/1759483819_fe0bd99089611309b4a8.jpg\",\"uploads\\/multicenters\\/1759483819_ed3eef8fb044c41c40bb.jpg\",\"uploads\\/multicenters\\/1759483819_6bce07097f5da1810316.jpg\",\"uploads\\/multicenters\\/1759483819_d0070956c8ae40e8b39c.jpg\",\"uploads\\/multicenters\\/1759483819_d3e79f7dc4cf14663e41.jpg\"]');

-- --------------------------------------------------------

--
-- Table structure for table `coaches`
--

CREATE TABLE `coaches` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `sport_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `sport` varchar(50) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `availability` varchar(255) DEFAULT NULL,
  `certification_text` text DEFAULT NULL,
  `certification_file` varchar(255) DEFAULT NULL,
  `awards` text DEFAULT NULL,
  `coachbio` text DEFAULT NULL,
  `ground` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaches`
--

INSERT INTO `coaches` (`id`, `user_id`, `sport_id`, `name`, `sport`, `price`, `availability`, `certification_text`, `certification_file`, `awards`, `coachbio`, `ground`, `image`, `created_at`, `updated_at`) VALUES
(29, 246, 40, 'Mr. Parag More – The Visionary Leader', 'Cricket', 2000.00, 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday', '<br>', '1752469337_4a9b83c0a9929dd6d4a9.jpg', '<br>', '<p>Ex-Ranji Player &amp; IPL 2008 Champion – Rajasthan Royals\r\nDirector – RR Academy Pune &amp; Raigad Royals (MPL)\r\nMCA Committee Member – Driving Grassroots Cricket</p><p>✅ Structured Coaching: Beginner to Advanced Levels<br>✅ Certified Coaches &amp; High-Performance Camps\r\n<br>✅ Skill, Fitness &amp; Mental Training Focus\r\n<br>✅ Match Simulation &amp; Personalized Growth Plans\r\n<br>✅ Affiliated with Maharashtra Cricket Association\r\n<br>✅ Tournaments: Academy &amp; Parents Premier Leagues\r\n<br>✅ Holistic Approach: Nutrition, Yoga &amp; Career Guidance</p><p><b>Perks for Students at Nahata Sports Complex</b></p><p>World-Class Coaching in a Safe Environment\r\nDiscipline, Punctuality &amp; Structured Learning\r\nTournaments, Camps &amp; Award Ceremonies\r\nAccess to Certified Coaching Programs\r\nParent-Student Engagement Activities\r\nClear Performance Tracking &amp; Communication<b></b></p>', 'Sinhgad Rd', '1755104544_bfa2d43bd27a73e34953.png', '2025-07-13 23:32:17', '2025-10-12 05:06:39'),
(35, 245, 48, 'Dashrath ', 'Basketball', 1500.00, 'Monday,Tuesday,Wednesday,Thursday,Friday', '', '1755144875_ab0a1e94030d8d284419.pdf', '<p><br></p>', '<p>Under the expert guidance of Lalit Nahata, the most experienced\r\nand awarded coach in Maharashtra, our basketball program has\r\nproduced some of the best teams across India. Our recent\r\nachievements include:</p><p>✅ U-13, U-16, U-18 Pune District Champions\r\n<br>✅ Jr. NBA Medalists\r\n<br>✅ 500+ National-Level Players\r\n<br>✅ 6 International Players\r\n<br>✅ 2 Players in Professional Basketball Services&nbsp;</p><p><b>Development Path:&nbsp;</b></p><p>• <b>Beginner Level:</b> Focus on dribbling, shooting, footwork,\r\nand game rules.\r\n<br>• <b>Intermediate Level: </b>Tactical training, team coordination, and endurance building.\r\n<br>• <b>Advanced Level:</b> Competitive exposure at district, national, and international\r\ntournaments.</p><p><b>How it Helps: </b>Improves stamina, agility, hand-eye coordination, and decision-making\r\nskills, preparing players for leadership roles both on and off the court.</p>', 'Sinhgad Rd', '1755149295_3c90f892621439cd41a9.jpg', '2025-08-14 09:44:35', '2025-10-31 19:58:33'),
(36, 74, 51, 'Shekhar', 'Skating', 1600.00, 'Tuesday,Thursday,Saturday,Sunday', '', NULL, '', '<p>With 100+ skaters competing at the international level, our\r\nprogram is designed to develop balance, endurance, and\r\nagility. We prepare students for speed skating, artistic\r\nskating, and roller hockey, with personalized training for\r\ncompetitive events</p><p><b>Development Path:&nbsp;</b></p><p>• Beginner Level: Balance, basic turns, and\r\nspeed control.<br>• Intermediate Level: Endurance training,\r\ntechnique refinement, and tactical skills.\r\n<br>• Advanced Level: Competitive racing strategies\r\nand national/international tournament\r\nparticipation.&nbsp;</p><p><b>How it Helps:</b> Builds core strength, coordination, and mental resilience,\r\ncrucial for competitive sports and everyday life.</p>', 'Sinhgad Rd', '1755149446_90e940bd06f119e968f7.jpg', '2025-08-14 11:00:46', '2025-10-12 11:07:29'),
(46, 100, 53, 'KAUSHAL JAISWAR (CKC PUNE INSTRUCTOR)', 'Karate', 1000.00, 'Tuesday,Wednesday', '', NULL, '', '<p><br></p>', 'Sinhgad Rd', '1755166522_116f5baef33c37e69970.jpg', '2025-08-14 13:45:25', '2025-10-12 05:05:10'),
(47, 101, 0, 'Samruddhi', '', 0.00, 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday', '', NULL, '', '', 'Sinhgad Rd', '1755166629_e6ef3f20de39e0b1119b.jpg', '2025-08-14 15:47:09', '2025-10-12 05:04:58'),
(48, 102, 54, 'Sudhanshu’s Badminton Academy ', 'BADMINTON', 3000.00, 'Monday,Tuesday,Wednesday,Thursday,Friday', '', NULL, '', '<p>Our badminton program has produced 50+ National players and\r\n2 International players, making it one of the most successful in\r\nPune. With expert coaching, we shape athletes into champions\r\nthrough rigorous skill training and high-intensity game strategy\r\ndevelopment.</p><p><b>Development Path:</b></p><p>• Beginner Level: Mastering grip, footwork, and\r\nbasic strokes.\r\n<br>• Intermediate Level: Developing strategic play,\r\nagility drills, and reaction time.\r\n<br>• Advanced Level: Competitive match training\r\nand exposure to state, national, and\r\ninternational tournaments.&nbsp;</p><p>How it Helps: Improves speed, reflexes, hand-eye coordination, and\r\nmental focus, while encouraging discipline and perseverance.</p><p><b></b></p>', 'Sinhgad Rd', '1755167001_a788d61b16d42a01b238.png', '2025-08-14 15:53:21', '2025-10-12 05:04:51'),
(49, 103, 54, 'Padukone Badminton Academy', 'Badminton', 3000.00, 'Monday,Tuesday,Wednesday,Thursday,Friday', '', NULL, '', '<p>Our badminton program has produced 50+ National players and\r\n2 International players, making it one of the most successful in\r\nPune. With expert coaching, we shape athletes into champions\r\nthrough rigorous skill training and high-intensity game strategy\r\ndevelopment.</p><p><b>Development Path:</b></p><p>• Beginner Level: Mastering grip, footwork, and\r\nbasic strokes.\r\n<br>• Intermediate Level: Developing strategic play,\r\nagility drills, and reaction time.\r\n<br>• Advanced Level: Competitive match training\r\nand exposure to state, national, and\r\ninternational tournaments.&nbsp;</p><p>How it Helps: Improves speed, reflexes, hand-eye coordination, and\r\nmental focus, while encouraging discipline and perseverance.</p>', 'Gangadham Chowk', '1755167194_654923960ea1c0944437.jpg', '2025-08-14 15:56:34', '2025-10-12 11:15:45'),
(60, 252, 48, 'Prince', 'Basketball', 0.00, NULL, '', NULL, '', '', 'Sinhgad Rd', NULL, '2025-10-12 11:15:58', '2025-10-12 11:17:26');

-- --------------------------------------------------------

--
-- Table structure for table `coaching`
--

CREATE TABLE `coaching` (
  `user_id` int(11) NOT NULL,
  `coaching_name` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaching`
--

INSERT INTO `coaching` (`user_id`, `coaching_name`, `insert_timestamp`, `update_timestamp`) VALUES
(1, 'cricket', '2025-04-14 10:50:38', '2025-04-14 10:50:38'),
(2, 'foot-ball', '2025-04-14 10:51:04', '2025-04-14 10:51:04'),
(3, 'basket-ball', '2025-04-14 10:51:18', '2025-04-14 10:51:18'),
(4, 'basket-ball', '2025-04-14 10:58:05', '2025-04-14 10:58:05'),
(5, 'cricket ', '2025-04-14 13:01:20', '2025-04-14 13:01:20'),
(6, 'basket-ball', '2025-04-16 09:06:49', '2025-04-16 09:06:49');

-- --------------------------------------------------------

--
-- Table structure for table `coaching_programs`
--

CREATE TABLE `coaching_programs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `age_group` varchar(100) DEFAULT NULL,
  `timings` varchar(100) DEFAULT NULL,
  `booking_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaching_programs`
--

INSERT INTO `coaching_programs` (`id`, `title`, `image`, `location`, `age_group`, `timings`, `booking_url`, `description`, `created_at`) VALUES
(3, 'CRICKET', 'uploads/coaching/1759471605_42e79a778b2299afc4f9.jpg', 'Sinhagad Road ', 'up to 20 years', 'Batch 1: 6:30 AM – 8:30 AM  Batch 2: 4:30 PM – 6:30 PM', 'https://nahatasports.com/court', '<ul><li>Regular Batch Quarterly Payment Offer - ₹5000\r\n</li><li>Weekend Batch - ₹1000/month\r\n</li><li>Batch 1: 6:30 AM – 8:30 AM\r\n</li><li>Batch 2: 4:30 PM – 6:30 PM\r\n</li><li>Age Group: Mixed batches – up to 20 years\r\n</li><li>Regular Batch - Tuesday to Sunday\r\n</li><li>Weekend - Saturday &amp; Sunday\r\n</li><li>Saturday - Morning 6:30am to 8:30am, Evening 4:30pm\r\nto 6:30pm\r\n</li><li>Sunday - 10am to 12pm ( All batches)</li></ul>', '2025-07-04 18:35:25'),
(4, 'BASKETBALL', 'uploads/coaching/1759471615_a90089e45c5c9559b571.jpg', 'Sinhagad Road ', '10 yrs to 15 yrs', '11:00 to 16:00', 'https://nahatasports.com/court', '<div><b>BASKETBALL COACHING -&nbsp;</b>₹1500/MONTH MON TO FRI</div><ul><li>7:00–8:00 AM – Beginner (Mix Age)</li><li>5:00–6:00 PM – Beginner (Below 10 yrs) </li><li>6:00–7:00 PM – Intermediate (Above 10 yrs) </li><li>6:45–7:45 PM – Intermediate (Above 13 yrs, Girls) </li><li>7:30–8:30 PM – Advanced (Above 13 yrs, Boys) </li><li>8:30–9:30 PM – Advanced (Above 15 yrs, Boys)</li></ul><p><b>Contact: Dashrath – 8237468642</b></p>', '2025-07-04 18:36:47'),
(6, 'SKATING', 'uploads/coaching/1759471627_911263c77ca56efacd25.jpg', 'Gangadham Chowk', '10 - 20', '7:00–8:00 PM', 'https://nahatasports.com/court', '<p><b>Tuesday,Thursday (₹1600 for 2 Days)</b></p><ul><li> 7:00–8:00 PM – (Mix batch)\r\nSat–Sun (₹1600 for 2 Days)&nbsp;</li><li> 8:00–9:00 AM – Semi-Advance </li><li>9:00–10:00 AM – Beginner </li><li>5:00–6:00 PM – Semi-Advance </li><li>6:00–7:00 PM – Beginner (Mix Batch)</li></ul><p><b>Contact: Shekhar – 99229 22833 / Preeti – 98604 86033</b></p>', '2025-07-07 12:54:40'),
(7, 'BADMINTON', 'uploads/coaching/1759471638_4505c2cacaa21f628af6.jpg', 'Gangadham Chowk', '10 - 30', '11:00 to 16:00', 'https://nahatasports.com/court', '<div><b>BADMINTON COACHING&nbsp;</b></div><ul><li>7–8 AM – Beginner (Adults) – ₹3000 </li><li>8–9 AM – Beginner (Adults) – ₹3000 </li><li>5–6 PM – Beginner (Mix Age) – ₹2500 </li><li>6–7 PM – Intermediate (Mix Age) – ₹2500 </li><li>7–8 PM – Advanced (Mix Age) – ₹3000</li></ul><p><b>Contact: 70987 77797&nbsp;</b></p>', '2025-07-07 12:55:40'),
(8, 'KARATE', 'uploads/coaching/1759471648_efe6c79609775d124aef.jpg', 'Sinhagad Road ', '12 - 30', '07:00 to 08:00', 'https://nahatasports.com/court', '<p><b>KARATE COACHING</b></p><p><b>COACH: KAUSHAL JAISWAR (CKC PUNE INSTRUCTOR)</b></p><ul><li>₹1000 (5 Days), ₹800 (3 Days) </li><li>Mon–Fri or Mon-Wed-Fri&nbsp;</li><li> Age: 4+ </li><li>Timings: 5:00–8:00 PM (Multiple batches by level)</li></ul><p><b>Contact: 93077 56458&nbsp;</b></p>', '2025-07-07 12:57:11'),
(9, 'FUN FITNESS', 'uploads/coaching/1759471664_e036043b73fbab761a6e.jpg', 'Sinhagad Road ', '3+ years', '6:30–7:30 PM', 'https://nahatasports.com/court', '<p><b>FUN FITNESS – MOTOR SKILLS BATCH</b>\r\n</p><ul><li>Timing: 6:30–7:30 PM (Mon–Fri)\r\n</li><li>Age: 3+ years</li><li>\r\nIncludes fitness activities, basic sports rules &amp;\r\ncoaching on natural lawns</li></ul><p><b>Contact: 8237468642&nbsp;</b></p>', '2025-07-07 12:58:16'),
(10, 'DANCE & ZUMBA', 'uploads/coaching/1759471673_bf806ee41481f53d49ec.jpg', 'Gangadham Chowk', '10 - 30', '07:00 to 08:00', 'https://nahatasports.com/court', '<p><b>DANCE &amp; ZUMBA – RHYTHM &amp; NUANCES\r\nSTUDIO</b></p><p><b><br></b></p><p><b>Zumba</b></p><ul><li>Monday to Friday\r\n</li><li>6-7pm\r\n</li><li>1600/- monthly</li></ul><p><b>Lavani Regurlar classes</b></p><ul><li>Weekend batch\r\n</li><li>5-6:30pm\r\n</li><li>1600/- monthly</li></ul><p><b>Kids Regurlar batch</b></p><ul><li>Thursday- Friday\r\n</li><li>7-8pm\r\n</li><li>1250/- monthly&nbsp;</li></ul><p><b>Adults Regurlar Batch</b></p><ul><li>Tuesday- Wednesday- Thursday\r\n</li><li>8-9pm\r\n</li><li>1600/-monthly</li></ul><p><span style=\"font-weight: bolder;\">Contact: 72495 22883</span></p>', '2025-07-07 12:59:15');

-- --------------------------------------------------------

--
-- Table structure for table `coaching_sport`
--

CREATE TABLE `coaching_sport` (
  `user_id` int(11) NOT NULL,
  `sport_title` varchar(256) NOT NULL,
  `sport_bannar_image` varchar(256) NOT NULL,
  `about_sport` varchar(256) NOT NULL,
  `benefits_sports` varchar(256) NOT NULL,
  `future_prospects` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaching_sport`
--

INSERT INTO `coaching_sport` (`user_id`, `sport_title`, `sport_bannar_image`, `about_sport`, `benefits_sports`, `future_prospects`, `insert_timestamp`, `update_timestamp`) VALUES
(2, 'priyanka12', '1744804639.png', 'Start typing here... iuyiyiuyiy', 'Start typing here...jhiuhyiuy', 'Start typing here...uhihiyi', '2025-04-16 11:57:19', '2025-04-16 11:57:19');

-- --------------------------------------------------------

--
-- Table structure for table `coach_bannar`
--

CREATE TABLE `coach_bannar` (
  `user_id` int(11) NOT NULL,
  `sports_bannar_image` varchar(256) NOT NULL,
  `sport_name` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coach_bannar`
--

INSERT INTO `coach_bannar` (`user_id`, `sports_bannar_image`, `sport_name`, `insert_timestamp`, `update_timestamp`) VALUES
(5, '1744696108.png', 'Professional Basketball Coaching - Best in Pune', '2025-04-15 05:48:28', '2025-04-15 05:48:28'),
(6, '1744778003.png', 'Professional Badminton Coaching ', '2025-04-15 14:03:58', '2025-04-15 14:03:58');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'name', 'email@gmail.com', 'sub', 'message', '2025-07-24 07:05:19'),
(2, 'Shankar', 'shankar.anantkamalstudios@gmail.com', 'Subject', 'Message', '2025-07-24 07:12:51'),
(3, 'Prince', 'prince.anantkamalstudios@gmail.com', 'Hi', 'I want to join coaching', '2025-08-14 17:55:43'),
(4, 'Nikita', 'nikita.rocketdigitaltech@gmail.com', 'Re Improve traffic to your website ', 'Hello,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nIf you’re interested, then I will send you SEO Packages and strategies.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nNikita', '2025-08-18 17:11:17'),
(5, 'Nikita', 'nikita.rocketdigitaltech@gmail.com', 'Sur fsuc T', 'Hello,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nIf you’re interested, then I will send you SEO Packages and strategies.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nNikita', '2025-08-19 21:22:44'),
(6, 'Gary Miller', 'gary_miller@dominatingkeywords.com', 'DominatingKeywords.com', 'Forget about the SEO and Pay Per Click. I have something different for you. Just send me your favorite keywords, and I\'ll make sure your website gets lot of clicks from Google and Bing with no SEO and Pay Per Click charges. Let me show you how it works. You\'re going to love the results!', '2025-08-26 01:28:40'),
(7, 'Michaelvef', 'nomin.momin+123p0@mail.ru', 'Odkwsdjferheejdfehueyidjaswdhuheufhe fjhwegfweuihdwhfi ifhewidjawsjdgewuifhqw', 'Mfwdjwdhefiejfh fhiwuewuoioruiwes jkcsjhcksdlalsdjfhgh ejdowkkDIEWHRUEOFIW JIEWFOKDWDJEWIHFIEWFJEWFJIkhfjejfie efjfwjdfe nahatasports.com', '2025-08-27 00:46:01'),
(8, 'Nikita', 'nikita.rocketdigitaltech@gmail.com', 'Wwf yij oj', 'Hello,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nIf you’re interested, then I will send you SEO Packages and strategies.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nNikita', '2025-08-27 12:12:02'),
(9, 'Nikita', 'nikita.rocketdigitaltech@gmail.com', 'Ff mrx fjajls', 'Hi,\r\n\r\nCould you please tell me if you want to show your website on top in Google searches and to increase organic traffic on your website.\r\n\r\nWe are a digital marketing company that deals in SEO and we can bring your website to the first page of Google as we are helping more than 100+ websites to get them top in Google.\r\n\r\nPlease let me know if you would like to discuss this opportunity.\r\n\r\nIf you are interested, I can send you our past work, pricing and proposals.\r\n\r\nThank you,\r\nNikita', '2025-08-28 16:33:52'),
(10, 'Anjali', 'anjali.easyrankingsolution@gmail.com', 'Re: Website ranking on google', 'Hi https://nahatasports.com/contact,\r\n\r\nI noticed that your website isn’t getting enough visibility on Google.\r\n\r\nI can help you rank your website in the Top 3 positions and bring in high-quality traffic.\r\n\r\nWould you like me to send a custom SEO plan for your business?\r\n\r\nI will be happy to share with you our strategies with package details.\r\n\r\nBest Regards,\r\nAnjali', '2025-09-03 15:30:49'),
(11, 'GeorgeFroff', 'irinademenkova86@gmail.com', 'Hi  i wrote about your   price for reseller', 'Sawubona, bengifuna ukwazi intengo yakho.', '2025-09-13 04:03:13'),
(12, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Aloha  i am wrote about   the price', 'Dia duit, theastaigh uaim do phraghas a fháil.', '2025-09-14 12:07:08'),
(13, 'MichaelMem', 'elizaconforti@icloud.com', 'Drive Sales Success: Explore AccBulk.com\'s Collaborative Platform', 'Join https://AccBulk.com and become a key player in the lucrative market of verified accounts. Partner with us to gain access to a wide range of digital assets, from social media profiles to gaming credentials. With our reliable platform and dedicated support, collaborating with https://AccBulk.com ensures mutual success and growth in the dynamic world of online sales. \r\n \r\nClick websites : https://AccBulk.com', '2025-09-16 15:04:48'),
(14, 'AveryGor', 'jasonottervanger@gmail.com', 'Urgently withdraw your earned $3,758,645', 'You registered in our mining affiliate program on January 19, 2021. \r\nYou have accumulated $3,758,645 in your account, but for some reason you have not logged into your personal account since October 17, 2023. \r\nWe closed on August 22, 2025. \r\nIf you want to withdraw your $3,758,645, then pay the withdrawal fee before September 20, 2025, since now all payments to partners are made manually. \r\nYou can pay the commission here: bitcoin:bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69?amount=0.02371&message=Payment%20of%20the%20fee%20for%20the%20payment%20of%20%243%2C758%2C645%2C%20due%20September%2020%2C%202025&time=1757758069&exp=604800 \r\nIn other words, send a withdrawal fee of 0.02371 BTC to a bitcoin wallet: bc1qa5r6cuvqde4kx5m4s3a5mh2j8arkpt0ve5lf69 \r\nAfter payment, $3,758,645 will be credited to your account. \r\nIf you do not pay the commission by September 20, 2025, you will no longer be able to receive your $3,758,645', '2025-09-16 22:03:46'),
(15, 'Stevensaurn', '11michael11strand@gmail.com', 'Your next viral unboxing could feature an iPhone 16 Pro', 'WIN AN IPHONE 16 PRO MAX FOR JUST THE COST OF SHIPPING https://telegra.ph/Win-iPhones-Samsung-09-18-1918?9v2p6k2t7n9r9qi', '2025-09-19 02:32:37'),
(16, 'Darshana Arun Patil', 'darshanapatil0708@gmail.com', 'thth', 'gfhtfhyf', '2025-09-20 16:07:40'),
(17, 'Darshana Arun ', 'darshanapatil0708@gmail.com', 'thth', 'gfhtfhyf', '2025-09-20 16:08:14'),
(18, 'DavidGaf', 'ktuthill50@gmail.com', 'THE GALAXY S24 ULTRA IS A WORK OF ART YOU CAN OWN.', 'SKIP THE STORE. WIN AN IPHONE 16 PRO DELIVERED TO YOUR DOOR. https://telegra.ph/Win-iPhones-Samsung-09-18-2492?8d8h6d1t6n0fslp \r\nThe iPhone 16 Pro 512GB is reward for your good fortune. https://telegra.ph/Win-iPhones-Samsung-09-18-3426?3v3m0d5q5z7rg54 \r\nCheck your purchase history for your iPhone 16 Pro win. https://telegra.ph/Win-iPhones-Samsung-09-18-4037?0c1k9k1i6m6y6j9 \r\nThe S24 Ultra is a game changer in your hands. https://telegra.ph/Win-iPhones-Samsung-09-18-2701?2r7o8k4p6z8yqg5 \r\nThe iPhone 16 Pro 512GB is your personal style icon. https://telegra.ph/Win-iPhones-Samsung-09-18-3997?8r4u0g2u4x6guqp', '2025-09-20 19:51:23'),
(19, 'jagdish hanumandas vaishnaw', 'jagdishvaishnaw1@gmail.com', 'enquiry  about coaching', 'All about coaching', '2025-09-20 20:20:15'),
(20, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Hallo  i write about your the price', 'Ola, quería saber o seu prezo.', '2025-09-21 22:27:43'),
(21, 'DavidGaf', 'martinpm2602@gmail.com', 'UNLOCK YOUR BOX. UNLOCK YOUR NEW IPHONE 16 PRO.', 'Halfway through the event. iPhone 16 Pros still available. https://telegra.ph/Win-iPhones-Samsung-09-18-993?5a6k8f4o4y9r9u3 \r\nYOUR TRACK CODE APPEARS WHEN YOUR GALAXY S24 ULTRA IS SHIPPED. https://telegra.ph/Win-iPhones-Samsung-09-18-2668?7w1m6h2w6z5rzlt \r\nTHE IPHONE 16 PRO 512GB IS THE HIDDEN GEM OF PRIZES. https://telegra.ph/Win-iPhones-Samsung-09-18-3561?6v6m8s2w5c9d9ju \r\nTHE IPHONE 16 PRO IS PURE PERFORMANCE, DELIVERED TO YOUR DOOR. https://telegra.ph/Win-iPhones-Samsung-09-18-816?8s3y6g1w5u8zn1o \r\nDELIVERY WITHIN 60 DAYS TO THE POST OFFICE NEAREST YOU. https://telegra.ph/Win-iPhones-Samsung-09-18-1354?2q9y9h5y7z0tdp1', '2025-09-22 19:45:53'),
(22, 'DavidGaf', 'mendschul@gmx.de', 'SEHR SCHONE MADCHEN SUCHEN AUF DIESER SEITE NUR NACH SCHNELLEM SEX', 'Sehr sexy Madchen wollen nur hier Sex http://tsin.co.id/lang/eng/?r=https%3A%2F%2Ftelegra.ph%2FOnline-Dating-f%25C3%25BCr-Sex-09-23%3F6225', '2025-09-23 22:49:36'),
(23, 'DavidGaf', 'fcmc1969@gmail.com', 'Very attractive women looking for quick sex only here', 'Very beautiful girls are looking for sex for one time only on this dating site http://siig.com/https://telegra.ph/Online-dating-for-sex-09-24?3393', '2025-09-25 06:08:11'),
(24, 'DavidGaf', 'livingineternal@yahoo.com', 'Very attractive girls are looking for quick sex only on this dating site', 'VERY BEAUTIFUL GIRLS ARE LOOKING FOR QUICK SEX ONLY ON THIS SITE https://vccircle1.page.link/?link=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F0727', '2025-09-26 17:27:53'),
(25, 'DavidGaf', 'livingineternal@yahoo.com', 'Very attractive girls are looking for quick sex only on this dating site', 'VERY BEAUTIFUL GIRLS ARE LOOKING FOR QUICK SEX ONLY ON THIS SITE https://vccircle1.page.link/?link=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F0727', '2025-09-26 17:27:55'),
(26, 'DavidGaf', 'livingineternal@yahoo.com', 'Very attractive girls are looking for quick sex only on this dating site', 'VERY BEAUTIFUL GIRLS ARE LOOKING FOR QUICK SEX ONLY ON THIS SITE https://vccircle1.page.link/?link=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F0727', '2025-09-26 17:27:57'),
(27, 'DavidGaf', 'livingineternal@yahoo.com', 'Very attractive girls are looking for quick sex only on this dating site', 'VERY BEAUTIFUL GIRLS ARE LOOKING FOR QUICK SEX ONLY ON THIS SITE https://vccircle1.page.link/?link=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F0727', '2025-09-26 17:27:59'),
(28, 'DavidGaf', 'livingineternal@yahoo.com', 'Very attractive girls are looking for quick sex only on this dating site', 'VERY BEAUTIFUL GIRLS ARE LOOKING FOR QUICK SEX ONLY ON THIS SITE https://vccircle1.page.link/?link=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F0727', '2025-09-26 17:28:02'),
(29, 'DavidGaf', 'henmwaniki2007@yahoo.com', 'SEXY GIRLS ARE LOOKING FOR ONE-TIME SEX ONLY HERE', 'Very beautiful girls are looking for sex for one time only here https://apenetwork.org/lang/sw?return=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F1511', '2025-09-28 04:43:54'),
(30, 'DavidGaf', 'henmwaniki2007@yahoo.com', 'SEXY GIRLS ARE LOOKING FOR ONE-TIME SEX ONLY HERE', 'Very beautiful girls are looking for sex for one time only here https://apenetwork.org/lang/sw?return=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F1511', '2025-09-28 04:43:56'),
(31, 'DavidGaf', 'henmwaniki2007@yahoo.com', 'SEXY GIRLS ARE LOOKING FOR ONE-TIME SEX ONLY HERE', 'Very beautiful girls are looking for sex for one time only here https://apenetwork.org/lang/sw?return=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F1511', '2025-09-28 04:43:59'),
(32, 'DavidGaf', 'henmwaniki2007@yahoo.com', 'SEXY GIRLS ARE LOOKING FOR ONE-TIME SEX ONLY HERE', 'Very beautiful girls are looking for sex for one time only here https://apenetwork.org/lang/sw?return=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F1511', '2025-09-28 04:44:01'),
(33, 'DavidGaf', 'henmwaniki2007@yahoo.com', 'SEXY GIRLS ARE LOOKING FOR ONE-TIME SEX ONLY HERE', 'Very beautiful girls are looking for sex for one time only here https://apenetwork.org/lang/sw?return=https%3A%2F%2Ftelegra.ph%2FOnline-dating-for-sex-09-24%3F1511', '2025-09-28 04:44:03'),
(34, 'DavidGaf', 'nellae715@gmail.com', 'Very beautiful girls meet for sex only on this dating site', 'ATTRACTIVE GIRLS MEET FOR SEX ONLY ON THIS DATING SITE https://www.e-reading-lib.com/outside.php?url=telegra.ph%2FOnline-dating-for-sex-09-24%3F6479', '2025-09-29 18:21:26'),
(35, 'DavidGaf', 'nellae715@gmail.com', 'Very beautiful girls meet for sex only on this dating site', 'ATTRACTIVE GIRLS MEET FOR SEX ONLY ON THIS DATING SITE https://www.e-reading-lib.com/outside.php?url=telegra.ph%2FOnline-dating-for-sex-09-24%3F6479', '2025-09-29 18:21:28'),
(36, 'DavidGaf', 'nellae715@gmail.com', 'Very beautiful girls meet for sex only on this dating site', 'ATTRACTIVE GIRLS MEET FOR SEX ONLY ON THIS DATING SITE https://www.e-reading-lib.com/outside.php?url=telegra.ph%2FOnline-dating-for-sex-09-24%3F6479', '2025-09-29 18:21:30'),
(37, 'DavidGaf', 'nellae715@gmail.com', 'Very beautiful girls meet for sex only on this dating site', 'ATTRACTIVE GIRLS MEET FOR SEX ONLY ON THIS DATING SITE https://www.e-reading-lib.com/outside.php?url=telegra.ph%2FOnline-dating-for-sex-09-24%3F6479', '2025-09-29 18:21:32'),
(38, 'DavidGaf', 'nellae715@gmail.com', 'Very beautiful girls meet for sex only on this dating site', 'ATTRACTIVE GIRLS MEET FOR SEX ONLY ON THIS DATING SITE https://www.e-reading-lib.com/outside.php?url=telegra.ph%2FOnline-dating-for-sex-09-24%3F6479', '2025-09-29 18:21:34'),
(39, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Hallo, i am wrote about your   price', 'Hi, ego volo scire vestri pretium.', '2025-09-29 19:54:41'),
(40, 'rjDmxsmqQPN', 'ubilebetawi56@gmail.com', 'CYvLPmVGjD', 'pRRPejTFcPhEP', '2025-10-02 10:36:39'),
(41, 'GeorgeFroff', 'dinanikolskaya99@gmail.com', 'Hello    write about     prices', 'Hej, jeg ønskede at kende din pris.', '2025-10-02 23:18:49'),
(42, 'Tushar Kurundkar ', 'tusharumesh.12@gmail.com', 'Badminton court not available ', 'While coming on we have our booking yet no one is letting us play', '2025-10-04 06:34:17'),
(43, 'Tushar Kurundkar ', 'tusharumesh.12@gmail.com', 'Badminton court not available ', 'While coming on we have our booking yet no one is letting us play', '2025-10-04 06:36:39'),
(44, 'GeorgeFroff', 'dinanikolskaya99@gmail.com', 'Hallo    writing about   the price for reseller', 'Zdravo, htio sam znati vašu cijenu.', '2025-10-06 00:40:59'),
(45, 'DavidQuike', 'tqtxnkcmj5gvab1@tempmail.us.com', 'AccStores.com Offers Secure, Reliable Bulk Accounts', 'https://AccStores.com is your go-to for bulk PVA accounts. We offer verified accounts that are secure, reliable, and ready to use on any social media platform. With our fast delivery and great prices, you can trust us for a seamless buying experience every time. \r\n \r\nAccess Link: \r\n \r\nhttps://AccStores.com \r\n \r\nAppreciated!', '2025-10-09 04:49:38'),
(46, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Aloha    wrote about     price', 'Salut, ech wollt Äre Präis wëssen.', '2025-10-09 05:47:06'),
(47, 'IanYJTYWddhUKj', 'azibafexe88@gmail.com', 'EVlTxBRPoAyfgqTg', 'xDgLMOswcGIes', '2025-10-10 18:04:15'),
(48, 'LhdjAxFZUfTM', 'evohife206@gmail.com', 'egbwideDbKroW', 'oOKulKjWWxDGJ', '2025-10-10 19:06:36'),
(49, 'slm_jjKl', 'reststerthorring1986@larpan-mobi4omes.ru', 'slm принтер купить', 'Найдите идеальный вариант для своего бизнеса и <a href=https://klpl3r.ru/>slm 3d принтер купить|3д принтер slm купить|slm принтер по металлу купить|slm принтер купить</a> уже сегодня! \r\nУспешная работа с slm принтером требует регулярного обслуживания.', '2025-10-11 02:28:59'),
(50, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Hallo    write about   the price for reseller', 'Kaixo, zure prezioa jakin nahi nuen.', '2025-10-14 17:55:18'),
(51, 'Rick Stephens', 'rick.stephens@dominatebanners.com', 'DominateBanners.com', 'If you want to get more visitors to your website, but do not want to pay a lot of money for each click to Google and also do not want to wait until SEO works, then we have a solution for you.\r\nJust fill Online Quote form on our website or send us your keywords and we\'ll send you estimated traffic our technology can provide.\r\nDo online demo on our website and see how it will appear on search engines.', '2025-10-18 15:24:47'),
(52, 'LeeFroff', 'zekisuquc419@gmail.com', 'Hello    writing about     price for reseller', 'Ndewo, achọrọ m ịmara ọnụahịa gị.', '2025-10-19 02:25:01'),
(53, 'fqDTMiamQbFSEh', 'uqafigic373@gmail.com', 'FPWqDwEyQAj', 'LnkNQOvgwGEPLhg', '2025-10-19 12:45:36'),
(54, 'SimonFroff', 'dinanikolskaya99@gmail.com', 'Hallo, i wrote about your   price', 'Hi, ego volo scire vestri pretium.', '2025-10-20 10:05:15'),
(55, 'dnjeBmNgGdIwGinc', 'qiwobujegisu73@gmail.com', 'JmGnvtaGClDPQGqAJwEUAgK', 'swnHrqhKqpgkEElaxqrQpTjx', '2025-10-21 16:04:57'),
(56, 'GeorgeFroff', 'dinanikolskaya99@gmail.com', 'Aloha,   writing about   the price', 'Hi, roeddwn i eisiau gwybod eich pris.', '2025-10-22 06:45:15'),
(57, 'Rohan Kunkekar', 'rohankunkekar@zohomail.in', 'Regarding membership ', 'Just want to get membership , please mail me quotation for a month.', '2025-10-23 15:57:02'),
(58, 'Lucastob', 'Sanelendungane@gmail.com', 'Win a Prize Worth Up to $100,000.77!', 'iPhone 17, gaming laptops, gift cards, crypto & more! \r\nJoin now: https://telegra.ph/Get-a-gift-worth-up-to-10000077-10-23-5485', '2025-10-24 01:46:51'),
(59, 'LeeFroff', 'zekisuquc419@gmail.com', 'Aloha    write about your   price for reseller', 'Sawubona, bengifuna ukwazi intengo yakho.', '2025-10-24 16:14:56'),
(60, 'xOPzpmebpzSxsKqwjDc', 'fbarrett6427@gmail.com', 'wdLSBHtmGpEAoIxmD', 'ouQEhswYobFGKMUBiemglyw', '2025-10-25 05:54:42'),
(61, 'Deepa', 'deepa.dgtlsolution@gmail.com', 'Website ranking on google.', 'Hi https://nahatasports.com/contact,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nI will be happy to share with you our strategies with packages details.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nDeepa', '2025-10-25 13:07:53'),
(62, 'Deepa', 'deepa.dgtlsolution@gmail.com', 'Website ranking on google.', 'Hi https://nahatasports.com/contact,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nI will be happy to share with you our strategies with packages details.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nDeepa', '2025-10-25 14:16:11'),
(63, 'Deepa', 'deepa.dgtlsolution@gmail.com', 'Website ranking on google.', 'Hi https://nahatasports.com/contact,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nI will be happy to share with you our strategies with packages details.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nDeepa', '2025-10-25 15:07:18'),
(64, 'Janet', 'ruchiuyou@gmail.com', 'YouTube Promotion: Grow your subscribers by 500 each month', 'Hi. We run a YouTube growth service, which increases your number of subscribers both safety and practically.\r\n\r\n- We guarantee to gain you new 500 subscribers per month\r\n- People subscribe because they are interested in your videos/channel, increasing video likes, comments and interaction.\r\n- All actions are made manually by our team. We do not use any bots.\r\n\r\nThe price is just $60 (USD) per month, and we can start immediately. If you are interested and would like to see some of our previous work, let me know and we can discuss further.\r\n\r\nKind Regards,\r\n\r\nTo Unsubscribe, reply with the word unsubscribe in the subject.', '2025-10-25 21:25:25'),
(65, 'LeeFroff', 'zekisuquc419@gmail.com', 'Aloha  i am write about     prices', 'Salam, qiymətinizi bilmək istədim.', '2025-10-26 14:17:02'),
(66, 'Margaret', 'royalredover@outlook.com', 'ChatGPT, Gemini, Stable Diffusion & More… Without Monthly Fees', 'Hello,\r\n\r\nWe have a promotional offer for your website nahatasports.com.\r\n\r\nWhat if you could use the best AI models in the world without limits or extra costs? Now you can. With our brand-new AI-powered app, you\'ll have ChatGPT, Gemini Pro, Stable Diffusion, Cohere AI, Leonardo AI Pro, and more — all under one roof. No monthly subscriptions, no API key expenses, no experience required, just one dashboard, one payment, and endless possibilities.\r\n\r\nSee it in action: https://aistore.vinhgrowth.com\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE: https://vinhgrowth.com/unsubscribe?domain=nahatasports.com\r\nAddress: 60 Crown Street, London\r\nLooking out for you, Margaret Julia', '2025-10-31 10:08:21'),
(67, 'Gary Charles', 'g.c@dominatingkeywords.com', 'DominatingKeywords.com', 'Forget about the SEO and Pay Per Click. I have something different for you. Just send me your favorite keywords, and I\'ll make sure your website gets lot of clicks from Google and Bing with no SEO and Pay Per Click charges. Let me show you how it works. You\'re going to love the results!', '2025-11-01 19:51:11'),
(68, 'edFaXjNURubhxZkFzSeczDCz', 'ruduwula76@gmail.com', 'suLMiTCkYqnjiaZfA', 'ctYMXZKmhwQzMWrqkYWc', '2025-11-03 13:53:23'),
(69, 'DavidQuike', 'tqtxnkcmj5gvab1@tempmail.us.com', 'AccStores.com: Bulk Verified Accounts You Can Trust', 'https://AccStores.com specializes in providing verified social media accounts for businesses, influencers, and marketers. Our accounts are crafted with security and performance in mind, making them perfect for enhancing your online presence. Get your verified accounts today at https://AccStores.com. \r\n \r\nCheck It Out: \r\n \r\nhttps://AccStores.com \r\n \r\nMy Gratitude!', '2025-11-04 05:58:11'),
(70, 'Ujwal mane', 'ujwalismgadchandur@gmail.com', 'Need good quality badminton racket for rent ', 'Contact asap', '2025-11-04 20:38:24'),
(71, 'LeeFroff', 'zekisuquc419@gmail.com', 'Hi    write about your   price', 'Hi, roeddwn i eisiau gwybod eich pris.', '2025-11-05 15:42:58'),
(72, 'Waldo', 'waldo.abraham@googlemail.com', 'nahatasports.com Daily Backlinks + Organic Traffic To Skyrocket Your Website Everyday', 'Improve nahatasports.com search engine rankings, improve your search visibility and build powerful backlinks! \r\nBonusBacklinks.com - we provide daily backlinks and drive website visits to your site EVERY DAY:\r\n\r\n+ Get 85% DISCOUNT\r\n+ Quality daily seo backlinks\r\n+ Organic website traffic\r\n+ Price as low as $1\r\n+ Bonus coupon codes\r\n\r\nhttp://tiny.cc/bonusbacklinks-85coupon\r\n\r\nBonusBacklinks.com - daily backlinks and organic clicks to increase your webpage every day', '2025-11-06 14:41:56'),
(73, 'LeeFroff', 'zekisuquc419@gmail.com', 'Hello,   write about your the price', 'Szia, meg akartam tudni az árát.', '2025-11-07 01:23:03'),
(74, 'Max', 'max@talosgrowth.nl', 'Your LinkedIn company page', 'Hey!\r\n\r\nComing across your LinkedIn company page on linkedin.com/company/nahatasports I was surprised about how good your content is and why you don\'t have more followers on the page. Your page should at least grow with 250 - 500 followers per month right? If not, you might currently not be reaching the right audience.\r\n\r\nWith Talos Growth we grow your company page on LinkedIn by liking posts from other companies and individuals that are interested in your business on behalf of your company page.\r\n\r\nThis way, you\'re generating exposure and genuine followers, who are interested in your business. Of course, you define the keywords, location, and other parameters yourself.\r\n\r\nFollowers eventually turn into customers, clients, or even employees. \r\n\r\nWould you like to use our two-week free trial to experience Talos Growth? You can directly signup at https://talosgrowth.com. Since I really see some potential for your page, you can use your personal code ‘nahatasports-10’ to get a 10% discount for the first 3 months. \r\n\r\nPlease let me know if you’ve questions or check out https://talosgrowth.com.\r\n\r\nMax', '2025-11-07 17:25:18'),
(75, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Hi  i wrote about     prices', 'Ողջույն, ես ուզում էի իմանալ ձեր գինը.', '2025-11-08 08:32:14'),
(76, 'Hannah Melotto', 'hannah@turbojot.com', 'Inquiry', 'Hey! Just launched TurboJot — the AI-powered outreach tool that actually wrote and submitted this message. It auto-fills forms with human-like messaging and precision targeting, consistently driving more conversions than email or ads. Book a demo on our site: https://go.turbojot.com/discover', '2025-11-09 02:50:25'),
(77, 'Hannah Melotto', 'h.melotto@melottogroup.com', 'Inquiry', 'Hey, I’m Hannah from Melotto Group. We’re a copywriting agency, and for almost 10 years, we’ve been helping businesses craft copy that connects and gets results. We’d love to see how we could help you communicate your message more effectively. You can learn more about us here: https://go.trymelotto.com/', '2025-11-10 01:13:23'),
(78, 'Kashyap Ramakrishnan ', 'kashyapramaa@gmail.com', 'Badminton enquiry', 'Wanted to enquire about training for Badminton\r\nDays Monday,Tuesday and Wednesday \r\nTime evening\r\nDaughter 8th Standard', '2025-11-14 17:26:07'),
(79, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Hi,   wrote about     price', 'Ola, quería saber o seu prezo.', '2025-11-16 02:35:38'),
(80, 'Nathaniel Brooks', 'nathaniel.reid@jmailservice.com', 'Take the Top Spot Before Your Competitors Do', 'We make it easy for your business to be seen first and chosen first. You pick the keywords, and we put your banner at the top of search results - usually live within 24 hours.\r\n\r\nNo contracts, no long setup - just traffic and visibility.\r\nWould you like me to prepare a few keyword options for your business?', '2025-11-17 01:35:41'),
(81, 'Hannah Melotto', 'hannah@punave.com', 'Inquiry', 'Hey! Just launched Punave — an AI-powered sales platform with unlimited lead generation, real-time enrichment, email verification, and full API access. It\'s like ZoomInfo or Apollo, but faster, simpler, and free to try: https://go.punave.com/trial', '2025-11-17 09:20:09'),
(82, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Aloha, i am write about   the price for reseller', 'Salut, ech wollt Äre Präis wëssen.', '2025-11-18 00:59:34'),
(83, 'Himanshu patil', 'himanshuppatil560900@gmail.com', 'Booking related query', 'I didn’t got any notification regarding booking how will i know it is booked or not ', '2025-11-20 20:22:51'),
(84, 'Louella', 'lander.louella@gmail.com', 'Full access to all AI models in one place', 'Multiverse AI - The Only Platform That Gives You Access To Every Top AI Model — In Every Version — All Inside A Single, Beautifully Simple Dashboard.\r\n\r\nhttps://ai108.online/MultiverseAI\r\n\r\nChatGPT (3.5 → 4.5 → 4o → 5 → Turbo → Nano)\r\nGemini (1.5 Pro → 2.0 Flash)\r\nClaude (3 Opus → Sonnet → Haiku)\r\nGrok (1 through 4)\r\nDALL·E, Veo, Kling, ElevenLabs, DeepSeek, FLUX, LLaMA & more\r\nAnd yes — you get every future version included automatically.\r\n\r\nhttps://ai108.online/MultiverseAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://ai108.online/unsubscribe?domain=nahatasports.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-11-22 09:50:07'),
(85, 'GeorgeFroff', 'dinanikolskaya99@gmail.com', 'Aloha, i am write about your the prices', 'Hi, roeddwn i eisiau gwybod eich pris.', '2025-11-22 23:00:16'),
(86, 'France', 'france.ferres@gmail.com', 'Get the Best Proxy Deals — Hand-Picked for You', 'We monitor the entire proxy market and select only the most profitable offers — discounts, exclusive rates, and limited-time deals.\r\n\r\nConfirm your subscription and start receiving the best proxy offers straight to your inbox. No spam — only real savings.\r\n\r\nhttps://www.novaai.expert/proxy\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://www.novaai.expert/unsubscribe?domain=nahatasports.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2025-11-26 12:36:07'),
(87, 'Hannah Melotto', 'hannah@punave.com', 'Inquiry', 'Hey! Following up on my earlier form submission — we recently launched Punave, an AI-powered sales assistant with unlimited lead generation, real-time company enrichment, email verification, and full API access. It’s like ZoomInfo or Apollo, but faster, simpler, and free to try: https://go.punave.com/trial', '2025-11-27 12:07:45'),
(88, 'GrgczWeygGVTPNZWJBXfZ', 'adujimenanaw47@gmail.com', 'PMiBOByAFSEnwLHFLC', 'BDwGIzedPjtqfCRbMmCqFaYN', '2025-11-27 17:29:11'),
(89, 'LeeFroff', 'dinanikolskaya99@gmail.com', 'Hello    writing about     price', 'Sveiki, es gribēju zināt savu cenu.', '2025-11-28 09:56:57'),
(90, 'DavidGaf', 'ymamhossain@gmail.com', 'Thanksgiving Greetings Come with an $80000 Bonus', 'AN $80000 TRANSFER TO ENHANCE THE CELEBRATION http://reporting.travelup.com/cgi-bin/rr/nobook:81899nosent:5432nosrep:90263/https://3398242923849.blogspot.com?4712', '2025-11-28 16:28:40'),
(91, 'DavidGaf', 'ymamhossain@gmail.com', 'Thanksgiving Greetings Come with an $80000 Bonus', 'AN $80000 TRANSFER TO ENHANCE THE CELEBRATION http://reporting.travelup.com/cgi-bin/rr/nobook:81899nosent:5432nosrep:90263/https://3398242923849.blogspot.com?4712', '2025-11-28 16:28:44'),
(92, 'DavidGaf', 'ymamhossain@gmail.com', 'Thanksgiving Greetings Come with an $80000 Bonus', 'AN $80000 TRANSFER TO ENHANCE THE CELEBRATION http://reporting.travelup.com/cgi-bin/rr/nobook:81899nosent:5432nosrep:90263/https://3398242923849.blogspot.com?4712', '2025-11-28 16:28:46'),
(93, 'DavidGaf', 'ymamhossain@gmail.com', 'Thanksgiving Greetings Come with an $80000 Bonus', 'AN $80000 TRANSFER TO ENHANCE THE CELEBRATION http://reporting.travelup.com/cgi-bin/rr/nobook:81899nosent:5432nosrep:90263/https://3398242923849.blogspot.com?4712', '2025-11-28 16:28:49'),
(94, 'DavidGaf', 'ymamhossain@gmail.com', 'Thanksgiving Greetings Come with an $80000 Bonus', 'AN $80000 TRANSFER TO ENHANCE THE CELEBRATION http://reporting.travelup.com/cgi-bin/rr/nobook:81899nosent:5432nosrep:90263/https://3398242923849.blogspot.com?4712', '2025-11-28 16:28:51'),
(95, '* * * $3,222 credit available! Confirm your transaction here: http://haesungint.com/?ajm6tr * * * hs=daa794dbdd5ac47fd43f05bf7f4991ef* ххх*', 'paouqua@mailbox.in.ua', 'wabava', 'j5012j', '2025-11-29 20:55:23'),
(96, '* * * <a href=\"http://haesungint.com/?ajm6tr\">$3,222 credit available</a> * * * hs=daa794dbdd5ac47fd43f05bf7f4991ef* ххх*', 'paouqua@mailbox.in.ua', 'wabava', 'j5012j', '2025-11-29 20:55:26'),
(97, 'GAURAB NAIYA ', 'gaurab.naiya@hunarsource.com', 'Sports day event ', 'Hello HOTFUT , \r\n\r\nHope everything is fine!​\r\n \r\n\r\nEvent Details\r\n\r\nDate: 30th January 2026\r\nTime: 4:00 PM – 8:00 PM\r\nNo. of Participants: 100 Pax\r\nGames Required: Cricket, Football, Badminton, Indoor Games\r\n \r\n\r\nF&B Requirement for 100 Pax\r\n\r\nHi-tea\r\nDinner (Veg & Non-Veg)\r\nSoft Drinks\r\n\r\nFor any FAQ do feel to contact.', '2025-12-01 17:23:36'),
(98, 'Franklin', 'franklin.drayton@gmail.com', 'Become the King of YouTube', 'This Invisible 10-Minute Faceless Video Hack\r\nPulled in 628,000+ Views…\r\nWith No Camera, No Gear & No Tech Skills\r\nhttps://buy-cialisdiscount.site/InvisibleTrafficSystem\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://buy-cialisdiscount.site/unsubscribe?domain=nahatasports.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2025-12-01 22:38:04'),
(99, 'Trever Gray', 'trever@turbojot.com', 'Inquiry', 'Hey! We submitted a message earlier and just wanted to follow up. We’ve been helping teams streamline their outreach with TurboJot, our tool that automates form submissions with personalized, natural messaging. If you’d like to get started, you can sign up directly on our website: https://go.turbojot.com/start', '2025-12-02 00:47:53'),
(100, 'Chana', 'chana.birdsong50@gmail.com', 'You\'re About To Step Into A $60 Billion Market... With Zero Competition', 'This Isn\'t A Course. It\'s A Fully Functional,\r\nDone-For-You Business... Powered Entirely By AI\r\n\r\nhttps://buycelebrex-generic.site/ConverslyAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://buycelebrex-generic.site/unsubscribe?domain=nahatasports.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-12-02 03:44:57');

-- --------------------------------------------------------

--
-- Table structure for table `courtground`
--

CREATE TABLE `courtground` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `booking_url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courtground`
--

INSERT INTO `courtground` (`id`, `name`, `description`, `image`, `booking_url`, `created_at`, `updated_at`) VALUES
(1, 'Badminton', '• Real-time availability\r\n• Book hourly slots\r\n• QR code payments', 'uploads/courts/1755609139_e52dd0027d3abb592cd0.png', 'https://nahatasports.com/court', '2025-07-05 06:03:36', '2025-08-19 13:12:19'),
(5, 'Pickleball', '• Real-time availability\r\n• Book hourly slots\r\n• QR code payments', 'uploads/courts/1755104999_c123f5fb03f1d47bf760.jpg', 'https://nahatasports.com/court', '2025-07-05 11:12:43', '2025-08-13 17:09:59'),
(6, 'Cricket', '• Real-time availability\r\n• Book hourly slots\r\n• QR code payments', 'uploads/courts/1755609146_736ae9ea83a7707b9671.png', 'https://nahatasports.com/court', '2025-07-05 11:13:08', '2025-08-19 13:12:26');

-- --------------------------------------------------------

--
-- Table structure for table `court_bookings`
--

CREATE TABLE `court_bookings` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `court_name` varchar(100) NOT NULL,
  `slot_time` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `booking_date` date NOT NULL,
  `qr_code` longtext DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `court_bookings`
--

INSERT INTO `court_bookings` (`id`, `student_id`, `court_name`, `slot_time`, `price`, `booking_date`, `qr_code`, `valid_until`, `created_at`, `updated_at`) VALUES
(2, 134, 'Pickle Ball (Indoor)', '05:35', 0.00, '2025-08-29', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Pickle+Ball+%28Indoor%29%22%2C%22slot%22%3A%2205%3A35%22%2C%22valid_until%22%3A%222025-08-30%22%7D&size=300&format=png&dark=1', '2025-08-30', '2025-08-28 17:35:56', '2025-08-28 17:35:56'),
(3, 134, 'Badminton Court 4', '05:37', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+4%22%2C%22slot%22%3A%2205%3A37%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=1', '2025-08-29', '2025-08-28 17:38:02', '2025-08-28 17:38:02'),
(4, 134, 'Badminton Court 1', '17:51', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+1%22%2C%22slot%22%3A%2217%3A51%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=1', '2025-08-29', '2025-08-28 17:51:12', '2025-08-28 17:51:12'),
(5, 134, 'Badminton Court 1', '17:55', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+1%22%2C%22slot%22%3A%2217%3A55%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=1', '2025-08-29', '2025-08-28 17:55:30', '2025-08-28 17:55:30'),
(6, 134, 'Badminton Court 3', '17:57', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+3%22%2C%22slot%22%3A%2217%3A57%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=1', '2025-08-29', '2025-08-28 17:58:02', '2025-08-28 17:58:02'),
(7, 134, 'Badminton Court 3', '18:00', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+3%22%2C%22slot%22%3A%2218%3A00%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-08-29', '2025-08-28 18:00:51', '2025-08-28 18:00:51'),
(8, 134, 'Badminton Court 1', '18:10', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+1%22%2C%22slot%22%3A%2218%3A10%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-08-29', '2025-08-28 18:10:59', '2025-08-28 18:10:59'),
(9, 134, 'Badminton Court 2', '18:15', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+2%22%2C%22slot%22%3A%2218%3A15%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-08-29', '2025-08-28 18:15:33', '2025-08-28 18:15:33'),
(10, 134, 'Badminton Court 2', '18:16', 0.00, '2025-08-29', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+2%22%2C%22slot%22%3A%2218%3A16%22%2C%22valid_until%22%3A%222025-08-30%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-08-30', '2025-08-28 18:16:45', '2025-08-28 18:16:45'),
(11, 134, 'Badminton Court 1', '18:20', 0.00, '2025-08-28', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+1%22%2C%22slot%22%3A%2218%3A20%22%2C%22valid_until%22%3A%222025-08-29%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-08-29', '2025-08-28 18:21:05', '2025-08-28 18:21:05'),
(12, 134, 'Badminton Court 1', '18:25', 0.00, '2025-08-29', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+1%22%2C%22slot%22%3A%2218%3A25%22%2C%22valid_until%22%3A%222025-08-30%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-08-30', '2025-08-28 18:23:06', '2025-08-28 18:23:06'),
(13, 134, 'Badminton Court 1', '10:00 AM', 0.00, '2025-08-30', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A134%2C%22court%22%3A%22Badminton+Court+1%22%2C%22slot%22%3A%2210%3A00+AM%22%2C%22valid_until%22%3A%222025-08-31%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-08-31', '2025-08-29 11:10:45', '2025-08-29 11:10:45'),
(14, 238, 'Badminton Court 1', '06:00', 0.00, '2025-10-04', 'https://quickchart.io/qr?text=%7B%22student_id%22%3A238%2C%22court%22%3A%22Badminton+Court+1%22%2C%22slot%22%3A%2206%3A00%22%2C%22valid_until%22%3A%222025-10-05%22%7D&size=300&format=png&dark=%23000000&light=%23FFFFFF', '2025-10-05', '2025-10-03 22:05:09', '2025-10-03 22:05:09');

-- --------------------------------------------------------

--
-- Table structure for table `disclaimers`
--

CREATE TABLE `disclaimers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disclaimers`
--

INSERT INTO `disclaimers` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Disclaimer Policy', '<div style=\"text-align: justify;\"><div style=\"color: rgb(33, 37, 41); font-family: Poppins; text-align: left;\">All information provided on the Nahata Sports Complex website or in any communication is for general informational purposes only. While every effort is made to ensure accuracy, Nahata Sports Complex makes no warranties or representations as to completeness, reliability, or accuracy.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins; text-align: left;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins; text-align: left;\">Participation in sports activities, coaching programs, or events is voluntary and entirely at your own risk. Nahata Sports Complex shall not be held liable for:</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins; text-align: left;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Personal injury or accidents</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins; text-align: left;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Loss or damage of personal belongings</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins; text-align: left;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Financial loss or damages arising from use of its premises or services</div></div>', '2025-07-17 13:00:48', '2025-08-14 09:28:50');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `coach_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`id`, `user_id`, `coach_id`, `created_at`) VALUES
(57, 16, 29, '2025-07-22 11:47:43'),
(58, 16, 29, '2025-07-22 12:03:07'),
(59, 16, 29, '2025-07-22 12:04:43'),
(60, 16, 29, '2025-07-22 12:15:32'),
(61, 16, 29, '2025-07-22 12:15:42'),
(62, 8, 33, '2025-07-22 12:20:04'),
(63, 8, 29, '2025-07-22 12:20:18'),
(64, 8, 33, '2025-07-22 12:20:29'),
(65, 8, 29, '2025-07-22 12:20:40'),
(66, 8, 29, '2025-07-22 12:20:53'),
(67, 8, 29, '2025-07-22 12:46:05'),
(68, 8, 29, '2025-07-22 12:47:42'),
(69, 31, 33, '2025-07-22 12:48:47'),
(70, 31, 29, '2025-07-22 13:14:18'),
(71, 5, 49, '2025-09-13 16:24:28'),
(72, 105, 29, '2025-09-13 18:12:22'),
(73, 5, 49, '2025-09-13 18:13:21'),
(74, 105, 29, '2025-09-13 18:15:12'),
(75, 105, 47, '2025-09-13 18:15:18'),
(76, 105, 35, '2025-09-13 18:16:18'),
(77, 121, 29, '2025-09-13 18:46:35'),
(78, 121, 29, '2025-09-13 18:47:58'),
(79, 121, 29, '2025-09-13 19:01:31'),
(80, 202, 35, '2025-09-14 20:39:23'),
(81, 202, 29, '2025-09-14 20:39:36'),
(82, 205, 46, '2025-09-17 10:32:48'),
(83, 121, 47, '2025-09-17 10:33:04'),
(84, 206, 29, '2025-09-17 12:07:18'),
(85, 206, 29, '2025-09-17 12:07:39'),
(86, 206, 29, '2025-09-17 12:14:27'),
(87, 206, 35, '2025-09-17 12:15:55'),
(88, 206, 36, '2025-09-17 12:18:43'),
(89, 121, 29, '2025-09-19 11:32:46'),
(90, 121, 29, '2025-09-19 11:33:06'),
(91, 121, 29, '2025-09-19 11:33:13'),
(92, 121, 29, '2025-09-19 17:06:24'),
(93, 214, 47, '2025-09-20 16:29:43'),
(94, 214, 46, '2025-09-20 16:30:11'),
(95, 190, 29, '2025-09-20 18:50:46'),
(96, 215, 29, '2025-09-21 19:55:34'),
(97, 215, 29, '2025-09-21 19:56:04'),
(98, 177, 47, '2025-09-23 11:57:49'),
(99, 221, 46, '2025-09-23 13:41:29'),
(100, 255, 29, '2025-10-25 10:42:05'),
(101, 177, 46, '2025-10-25 18:18:35'),
(102, 257, 29, '2025-10-29 13:35:21'),
(103, 257, 46, '2025-10-29 13:35:36'),
(104, 260, 35, '2025-11-02 23:24:43'),
(105, 260, 35, '2025-11-02 23:26:46'),
(106, 260, 29, '2025-11-12 18:18:14'),
(107, 275, 35, '2025-11-19 13:14:29'),
(108, 280, 35, '2025-11-20 14:27:24'),
(109, 285, 36, '2025-11-23 14:18:49'),
(110, 286, 36, '2025-11-23 18:24:15'),
(111, 286, 36, '2025-11-23 18:24:18'),
(112, 286, 36, '2025-11-23 18:25:14');

-- --------------------------------------------------------

--
-- Table structure for table `enrollcourse`
--

CREATE TABLE `enrollcourse` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `coach_id` int(11) UNSIGNED NOT NULL,
  `coach_name` varchar(255) NOT NULL,
  `sport_id` int(11) UNSIGNED NOT NULL,
  `sport_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollcourse`
--

INSERT INTO `enrollcourse` (`id`, `user_id`, `user_name`, `coach_id`, `coach_name`, `sport_id`, `sport_name`, `price`, `status`, `created_at`) VALUES
(1, 8, 'Shankar Gavit', 31, 'Tanuj', 15, 'Cricket', 900.00, 'completed', '2025-07-14 05:25:46'),
(2, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'approved', '2025-07-14 05:27:26'),
(3, 8, 'Shankar Gavit', 31, 'Tanuj', 15, 'Cricket', 900.00, 'approved', '2025-07-14 05:28:46'),
(4, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'disapproved', '2025-07-14 05:29:07'),
(5, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:56:51'),
(6, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:56:54'),
(7, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:56:56'),
(8, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'completed', '2025-07-14 06:56:58'),
(9, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:56:59'),
(10, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:57:00'),
(11, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:57:02'),
(12, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:57:04'),
(13, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:57:05'),
(14, 8, 'Shankar Gavit', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 06:57:08'),
(15, 12, 'student ', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-14 07:18:26'),
(16, 12, 'student ', 29, 'Prafull', 14, 'Badminton', 500.00, 'approved', '2025-07-14 07:18:35'),
(17, 12, 'student ', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-15 08:03:14'),
(18, 12, 'student ', 29, 'Prafull', 14, 'Badminton', 500.00, 'pending', '2025-07-15 08:05:54'),
(19, 106, 'Prince', 29, 'Mr. Parag More – The Visionary Leader', 40, 'Cricket', 2000.00, 'pending', '2025-08-14 17:09:22'),
(20, 262, 'TIMSOTS', 60, 'Prince', 48, 'Basketball', 0.00, 'disapproved', '2025-11-03 12:47:28'),
(21, 12, 'Rajesh Sharma', 60, 'Prince', 48, 'Basketball', 0.00, 'pending', '2025-11-14 17:46:15'),
(22, 260, 'Vedika Nikam', 60, 'Prince', 48, 'Basketball', 0.00, 'approved', '2025-11-14 17:47:19'),
(23, 260, 'Vedika Nikam', 29, 'Mr. Parag More – The Visionary Leader', 40, 'Cricket', 2000.00, 'pending', '2025-11-14 17:54:33'),
(24, 260, 'Vedika Nikam', 60, 'Prince', 48, 'Basketball', 0.00, 'pending', '2025-11-17 11:10:00'),
(25, 280, 'Ash', 35, 'Dashrath ', 48, 'Basketball', 1500.00, 'pending', '2025-11-20 16:55:10'),
(26, 287, 'Nikhil Kulkarni', 48, 'Sudhanshu’s Badminton Academy ', 54, 'Badminton', 3000.00, 'pending', '2025-11-24 19:02:48'),
(27, 287, 'Nikhil Kulkarni', 48, 'Sudhanshu’s Badminton Academy ', 54, 'Badminton', 3000.00, 'pending', '2025-11-24 19:02:52');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `coach_id` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `enrolled_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `coach_id`, `status`, `enrolled_at`) VALUES
(3, 14, 26, 'pending', '2025-07-10 11:22:18'),
(4, 14, 27, 'pending', '2025-07-10 11:23:16'),
(5, 12, 28, 'pending', '2025-07-10 12:01:50');

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `image`, `name`, `price`, `created_at`, `updated_at`) VALUES
(1, 'uploads/equipment/1759902557_162c71e1fc2f5a7a02e2.jpg', ' Badminton Racket (Per hour)', 50.00, '2025-07-18 07:42:43', '2025-10-08 11:19:17');

-- --------------------------------------------------------

--
-- Table structure for table `eventbookings`
--

CREATE TABLE `eventbookings` (
  `id` int(11) NOT NULL,
  `tournament_id` int(11) NOT NULL,
  `slot_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `members_count` int(11) NOT NULL DEFAULT 1,
  `razorpay_payment_id` varchar(255) NOT NULL,
  `booking_type` enum('online','counter') NOT NULL DEFAULT 'online',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `qr_code` text DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eventbookings`
--

INSERT INTO `eventbookings` (`id`, `tournament_id`, `slot_id`, `user_id`, `name`, `email`, `members_count`, `razorpay_payment_id`, `booking_type`, `created_at`, `qr_code`, `status`) VALUES
(1, 9, 175, 0, 'swapnil shinde', 'dnyaneshwari@gmail.com', 1, '', 'counter', '2025-09-25 05:02:43', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+swapnil+shinde%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+1', NULL),
(4, 9, 179, 0, 'Girija Jagtap', 'girijamanale8875@gmail.com', 7, '', 'counter', '2025-09-25 06:26:36', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+GROUP+OF+5+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Girija+Jagtap%0AEmail%3A+girijamanale8875%40gmail.com%0ANumber+of+Passes%3A+7', NULL),
(5, 9, 176, 0, 'Girija Jagtap', 'girijamanale8875@gmail.com', 7, '', 'counter', '2025-09-25 06:30:31', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Girija+Jagtap%0AEmail%3A+girijamanale8875%40gmail.com%0ANumber+of+Passes%3A+7', NULL),
(7, 9, 175, 0, 'Girija Jagtap', 'girijamanale8875@gmail.com', 1, '', 'counter', '2025-09-25 06:38:22', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Girija+Jagtap%0AEmail%3A+girijamanale8875%40gmail.com%0ANumber+of+Passes%3A+1', NULL),
(9, 9, 175, 0, 'Prince', 'admin@gmail.com', 1, '', 'counter', '2025-09-25 07:26:59', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Prince%0AEmail%3A+admin%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(10, 9, 176, 0, 'Shritej Patil', 'shritej2727@gmail.com', 1, '', 'counter', '2025-09-25 08:51:12', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Shritej+Patil%0AEmail%3A+shritej2727%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(11, 10, 173, 0, 'seema Taple', 'seema.taple@gmail.com', 1, '', 'counter', '2025-09-25 12:48:56', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28EARLY+BIRD+GROUP+OF+10+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+seema+Taple%0AEmail%3A+seema.taple%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+EARLY+BIRD+GROUP+OF+10%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(12, 10, 170, 0, 'seema taple', 'seema.taple@gmail.com', 1, '', 'counter', '2025-09-25 12:51:39', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+seema+taple%0AEmail%3A+seema.taple%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(13, 10, 171, 0, 'seema taple', 'seema.taple@gmail.com', 3, '', 'counter', '2025-09-25 12:53:12', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+seema+taple%0AEmail%3A+seema.taple%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(14, 10, 171, 0, 'Supriya Devkant ', 'supriyadevkant9@gmail.com', 3, '', 'counter', '2025-09-25 12:58:36', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Supriya+Devkant+%0AEmail%3A+supriyadevkant9%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(15, 10, 171, 0, 'varsha hadke', 'varsha.hdk@gmail.com', 1, '', 'counter', '2025-09-25 14:55:40', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+varsha+hadke%0AEmail%3A+varsha.hdk%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(16, 9, 179, 0, 'Amol Wagh ', 'amolwagh24062003@gmail.com', 1, '', 'counter', '2025-09-26 05:25:29', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+GROUP+OF+5+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Amol+Wagh+%0AEmail%3A+amolwagh24062003%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+GROUP+OF+5+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(17, 9, 175, 0, 'Amol Wagh', 'amolwagh24062003@gmail.com', 4, '', 'counter', '2025-09-26 05:26:41', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Amol+Wagh%0AEmail%3A+amolwagh24062003%40gmail.com%0ANumber+of+Passes%3A+4%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(18, 9, 175, 0, 'Aditi Mehare', 'childayurved@gmail.com', 4, '', 'counter', '2025-09-26 05:29:51', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Aditi+Mehare%0AEmail%3A+childayurved%40gmail.com%0ANumber+of+Passes%3A+4%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(19, 9, 175, 0, 'Yashwi Kankariya ', 'yashwikankariya@gmail.com', 2, '', 'counter', '2025-09-26 05:34:27', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Yashwi+Kankariya+%0AEmail%3A+yashwikankariya%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(20, 9, 175, 0, 'Rajendra Adeppa', 'raj4shanta23@gmail.com', 4, '', 'counter', '2025-09-26 06:42:57', 'https://quickchart.io/qr?text=Event%3A+26-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Rajendra+Adeppa%0AEmail%3A+raj4shanta23%40gmail.com%0ANumber+of+Passes%3A+4%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(21, 12, 185, 0, 'sharvari joshi ', 'aaditiyamj@gmail.com', 2, '', 'counter', '2025-09-26 07:02:29', 'https://quickchart.io/qr?text=Event%3A+01-10-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+sharvari+joshi+%0AEmail%3A+aaditiyamj%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(23, 10, 170, 0, 'Sunita swami', 'swapnil@gmail.com', 3, '', 'counter', '2025-09-26 10:09:42', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Sunita+swami%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(24, 10, 171, 0, 'Sunita swami', 'swapnil@gmail.com', 1, '', 'counter', '2025-09-26 10:11:30', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Sunita+swami%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(25, 10, 170, 0, 'Pallavi ', 'swapnil@gmail.com', 2, '', 'counter', '2025-09-26 10:13:01', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Pallavi+%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(26, 10, 171, 0, 'Pallavi ', 'swapnil@gmail.com', 1, '', 'counter', '2025-09-26 10:15:04', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Pallavi+%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(27, 10, 170, 0, 'Tejaswini Sangale', 'swapnil@gmail.com', 2, '', 'counter', '2025-09-26 10:20:08', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Tejaswini+Sangale%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(28, 10, 171, 0, 'Tejaswini Sangale', 'swapnil@gmail.com', 2, '', 'counter', '2025-09-26 10:20:51', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Tejaswini+Sangale%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(29, 10, 172, 0, 'Yogendra Rajput ', 'dnyaneshwari@gmail.com', 9, '', 'counter', '2025-09-26 10:59:33', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28EARLY+BIRD+1+ADULT+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Yogendra+Rajput+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+9%0APass+Type%3A+EARLY+BIRD+1+ADULT%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(30, 10, 170, 0, 'Neha Dandawate', 'ndandawate24@gmail.com', 1, '', 'counter', '2025-09-27 05:42:38', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Neha+Dandawate%0AEmail%3A+ndandawate24%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(31, 10, 170, 0, 'Akshita Sathe', 'satheakshita@gmail.com', 1, '', 'counter', '2025-09-27 05:44:59', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Akshita+Sathe%0AEmail%3A+satheakshita%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(32, 10, 170, 0, 'MAhableshwar Sawant', 'sawantmahbleshwar@gmail.com', 1, '', 'counter', '2025-09-27 05:45:55', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+MAhableshwar+Sawant%0AEmail%3A+sawantmahbleshwar%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(33, 10, 170, 0, 'Komal karale', 'Komalakarale@gmail.com', 1, '', 'counter', '2025-09-27 05:46:49', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Komal+karale%0AEmail%3A+Komalakarale%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(34, 10, 170, 0, 'Agastya Bhople', 'bhopleagastya025@gmail.com', 1, '', 'counter', '2025-09-27 05:47:32', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Agastya+Bhople%0AEmail%3A+bhopleagastya025%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(35, 10, 170, 0, 'Shravni Bhote', 'shravaneebhote@GMAIL.COM', 1, '', 'counter', '2025-09-27 05:48:32', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Shravni+Bhote%0AEmail%3A+shravaneebhote%40GMAIL.COM%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(36, 10, 170, 0, 'Vaishnavi Dhapal', 'vaishnavidaphal20@gmail.com', 1, '', 'counter', '2025-09-27 05:49:22', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Vaishnavi+Dhapal%0AEmail%3A+vaishnavidaphal20%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(37, 10, 170, 0, 'supriya ghanvat', 'supriyaghanwat49@gmail.com', 1, '', 'counter', '2025-09-27 08:25:56', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+supriya+ghanvat%0AEmail%3A+supriyaghanwat49%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(38, 10, 170, 0, 'Mayuri Kshirsagar ', 'mayuripari26@gmail.com', 1, '', 'counter', '2025-09-27 08:27:57', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Mayuri+Kshirsagar+%0AEmail%3A+mayuripari26%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(39, 10, 170, 0, 'Gauri Takalkar', 'gauri92.takalkar@gmail.com', 1, '', 'counter', '2025-09-27 08:29:31', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Gauri+Takalkar%0AEmail%3A+gauri92.takalkar%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(40, 10, 171, 0, 'yogendrasingh rajput ', 'yogendramungone@gmail.com', 3, '', 'counter', '2025-09-27 08:31:41', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+yogendrasingh+rajput+%0AEmail%3A+yogendramungone%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(41, 10, 173, 0, 'Swapnali Gaikwad', 'swapnalig374@gmail.com', 10, '', 'counter', '2025-09-27 09:00:32', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28EARLY+BIRD+GROUP+OF+10+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Swapnali+Gaikwad%0AEmail%3A+swapnalig374%40gmail.com%0ANumber+of+Passes%3A+10%0APass+Type%3A+EARLY+BIRD+GROUP+OF+10%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(42, 10, 174, 0, 'Swapnali Gaikwad', 'swapnalig374@gmail.com', 5, '', 'counter', '2025-09-27 09:01:06', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+GROUP+OF+5+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Swapnali+Gaikwad%0AEmail%3A+swapnalig374%40gmail.com%0ANumber+of+Passes%3A+5%0APass+Type%3A+PHASE+1+-+GROUP+OF+5+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(43, 10, 171, 0, 'sucheta kulkarni ', 'suchetak516@gmail.com', 2, '', 'counter', '2025-09-27 09:11:57', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+sucheta+kulkarni+%0AEmail%3A+suchetak516%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(44, 10, 170, 0, 'sucheta kulkarni', 'suchetak516@gmail.com', 11, '', 'counter', '2025-09-27 09:13:17', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+sucheta+kulkarni%0AEmail%3A+suchetak516%40gmail.com%0ANumber+of+Passes%3A+11%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(45, 10, 170, 0, 'Vaishnavi Misal ', 'dnyaneshwari@gmail.com', 6, '', 'counter', '2025-09-28 08:28:25', 'https://quickchart.io/qr?text=Event%3A+27-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Vaishnavi+Misal+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+6%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(46, 11, 180, 0, 'prathamesh pawar ', 'prathameshpawar1705@gmail.com', 15, '', 'counter', '2025-09-28 08:34:20', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+prathamesh+pawar+%0AEmail%3A+prathameshpawar1705%40gmail.com%0ANumber+of+Passes%3A+15%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(47, 11, 180, 0, 'Nilesh Daud', 'dnyaneshwari@gmail.com', 7, '', 'counter', '2025-09-28 08:41:48', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Nilesh+Daud%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+7%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(48, 11, 180, 0, 'Manjula B', 'manjulabm@gmail.com', 4, '', 'counter', '2025-09-28 08:52:01', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Manjula+B%0AEmail%3A+manjulabm%40gmail.com%0ANumber+of+Passes%3A+4%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(49, 11, 180, 0, 'Yash Vardhan Omar', 'yashwardhan30598@gmail.com', 1, '', 'counter', '2025-09-28 09:32:50', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Yash+Vardhan+Omar%0AEmail%3A+yashwardhan30598%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(50, 12, 185, 0, 'manasvi satav ', 'manasvisatav07@gmail.com', 3, '', 'counter', '2025-09-28 09:49:38', 'https://quickchart.io/qr?text=Event%3A+01-10-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+manasvi+satav+%0AEmail%3A+manasvisatav07%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(51, 11, 180, 0, 'Taniya Tadvi', 'taniya.tadvi2001@gmail.com', 1, '', 'counter', '2025-09-28 10:28:17', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Taniya+Tadvi%0AEmail%3A+taniya.tadvi2001%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(52, 11, 180, 0, 'taniya tadvi ', 'taniya.tadvi2001@gmail.com', 2, '', 'counter', '2025-09-28 10:29:16', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+taniya+tadvi+%0AEmail%3A+taniya.tadvi2001%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(53, 12, 185, 0, 'ketan patil', 'dnyaneshwari@gmail.com', 3, '', 'counter', '2025-09-28 10:40:35', 'https://quickchart.io/qr?text=Event%3A+01-10-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+ketan+patil%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(54, 11, 180, 0, 'Akshata Sarnaik', 'akshatasarnaik16@gmail.com', 9, '', 'counter', '2025-09-28 10:54:43', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Akshata+Sarnaik%0AEmail%3A+akshatasarnaik16%40gmail.com%0ANumber+of+Passes%3A+9%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(55, 11, 180, 0, 'pritam vijaykar', 'dnyaneshwari@gmail.com', 10, '', 'counter', '2025-09-28 10:57:53', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+pritam+vijaykar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+10%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(56, 11, 180, 0, 'fagun', 'dnyaneshwari@gmail.com', 6, '', 'counter', '2025-09-28 11:20:26', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+fagun%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+6%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(57, 11, 180, 0, 'sanika karalgikar ', 'dnyaneshwari@gmail.com', 5, '', 'counter', '2025-09-28 11:53:08', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+sanika+karalgikar+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+5%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(58, 11, 184, 0, 'sakshi bhunde ', 'Dnyaneshwari@gmail.com', 10, '', 'counter', '2025-09-28 12:06:01', 'https://quickchart.io/qr?text=Event%3A+28-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+GROUP+OF+5+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+sakshi+bhunde+%0AEmail%3A+Dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+10%0APass+Type%3A+PHASE+1+-+GROUP+OF+5+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(59, 13, 201, 0, 'Vineta gupta', 'swapnil@gmail.com', 3, '', 'counter', '2025-09-29 10:17:39', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28KIDS+UPTO+12+YRS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Vineta+gupta%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+KIDS+UPTO+12+YRS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(60, 13, 200, 0, 'priyanka', 'swapnil@gmail.com', 2, '', 'counter', '2025-09-29 10:25:15', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+priyanka%0AEmail%3A+swapnil%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(61, 13, 204, 0, 'Gayatri Shelke', 'dnyaneshwari@gmail.com', 5, '', 'counter', '2025-09-29 11:52:20', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+GROUP+OF+5+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Gayatri+Shelke%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+5%0APass+Type%3A+PHASE+1+-+GROUP+OF+5+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(62, 13, 200, 0, 'mansi more', 'dnyaneshwari@gmail.com', 6, '', 'counter', '2025-09-29 12:05:57', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+mansi+more%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+6%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(63, 12, 185, 0, 'Harshal Rawal', 'dnyaneshwari@gmail.com', 1, '', 'counter', '2025-09-29 12:20:14', 'https://quickchart.io/qr?text=Event%3A+01-10-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Harshal+Rawal%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(64, 13, 203, 0, 'Pratik Devgire', 'dnyaneshwari@gmail.com', 13, '', 'counter', '2025-09-29 12:28:02', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28EARLY+BIRD+GROUP+OF+10+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Pratik+Devgire%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+13%0APass+Type%3A+EARLY+BIRD+GROUP+OF+10%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(65, 13, 203, 0, 'Mukul Sangamkar', 'dnyaneshwari@gmail.com', 13, '', 'counter', '2025-09-29 13:04:05', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28EARLY+BIRD+GROUP+OF+10+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Mukul+Sangamkar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+13%0APass+Type%3A+EARLY+BIRD+GROUP+OF+10%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(66, 12, 185, 0, 'Navin chouhary', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-29 13:28:16', 'https://quickchart.io/qr?text=Event%3A+01-10-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Navin+chouhary%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(67, 13, 200, 0, 'Mahadev Patil', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-29 13:33:27', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Mahadev+Patil%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(68, 12, 185, 0, 'sulakshana mohite', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-29 14:06:34', 'https://quickchart.io/qr?text=Event%3A+01-10-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+sulakshana+mohite%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL),
(69, 13, 200, 0, 'Shrish Hatwalne', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-29 14:15:20', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Shrish+Hatwalne%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(70, 13, 200, 0, 'Mahadev Patil', 'dnyaneshwari@gmail.com', 1, '', 'counter', '2025-09-29 16:09:05', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Mahadev+Patil%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(71, 13, 200, 0, 'mansi more', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-29 16:13:42', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+mansi+more%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(72, 13, 200, 0, 'prachi bhosle', 'dnyaneshwari@gmail.com', 9, '', 'counter', '2025-09-29 16:23:10', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+prachi+bhosle%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+9%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(73, 13, 200, 0, 'hita bora', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 06:31:05', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+hita+bora%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(74, 13, 200, 0, 'sharvari bamne ', 'dnyaneshwari@gmail.com', 5, '', 'counter', '2025-09-30 08:16:19', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+sharvari+bamne+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+5%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(75, 13, 204, 0, 'Akash ', 'dnyaneshwari@gmail.com', 6, '', 'counter', '2025-09-30 10:25:46', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+GROUP+OF+5+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Akash+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+6%0APass+Type%3A+PHASE+1+-+GROUP+OF+5+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(76, 13, 200, 0, 'avantika ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 10:28:11', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+avantika+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(77, 13, 200, 0, 'Jagruti', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 10:31:20', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+Jagruti%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(78, 13, 200, 0, 'manisha jadhav ', 'dnyaneshwari@gmail.com', 3, '', 'counter', '2025-09-30 10:47:29', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+manisha+jadhav+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(79, 13, 200, 0, 'shreya ', 'dnyaneshwari@gmail.com', 3, '', 'counter', '2025-09-30 10:48:35', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+shreya+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(80, 13, 200, 0, 'milind joshi ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 10:49:13', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+milind+joshi+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(81, 13, 200, 0, 'payal boobana', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 10:50:14', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+payal+boobana%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(82, 13, 200, 0, 'payal boobana', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 10:50:14', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+payal+boobana%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(83, 13, 200, 0, 'supriya kunal ', 'dnyaneshwari@gmail.com', 1, '', 'counter', '2025-09-30 10:50:38', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+supriya+kunal+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(84, 13, 203, 0, 'poonam lalge ', 'dnyaneshwari@gmail.com', 10, '', 'counter', '2025-09-30 10:59:40', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28EARLY+BIRD+GROUP+OF+10+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+poonam+lalge+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+10%0APass+Type%3A+EARLY+BIRD+GROUP+OF+10%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(85, 13, 200, 0, 'akshay shelar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 11:05:40', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+akshay+shelar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(86, 13, 200, 0, 'neha & riya saraf ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 11:11:31', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+neha+%26+riya+saraf+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(87, 13, 200, 0, 'swaroop khursale', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:25:03', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+swaroop+khursale%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(88, 13, 200, 0, 'veer nagul ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:25:24', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+veer+nagul+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(89, 13, 200, 0, 'arohi kothawde', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:25:43', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+arohi+kothawde%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(90, 13, 200, 0, 'neehira doshi', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:26:02', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+neehira+doshi%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(91, 13, 200, 0, 'shanvi avhad', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:26:23', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+shanvi+avhad%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(92, 13, 200, 0, 'priyanka avhad ', 'dnyaneshwari@gmail.com', 1, '', 'counter', '2025-09-30 12:26:42', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+priyanka+avhad+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(93, 13, 200, 0, 'lalit joshi ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:27:08', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+lalit+joshi+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(94, 13, 200, 0, 'sidhant mule', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:27:29', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+sidhant+mule%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(95, 13, 200, 0, 'swaroop kulkarni', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:28:45', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+swaroop+kulkarni%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(96, 13, 200, 0, 'swara kulkarni ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:28:59', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+swara+kulkarni+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(97, 13, 200, 0, 'lavanya patil ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:29:14', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+lavanya+patil+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(98, 13, 200, 0, 'kesri patil', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:29:28', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+kesri+patil%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(99, 13, 200, 0, 'vihan pawar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:29:43', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+vihan+pawar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(100, 13, 200, 0, 'shanbhavi wadkar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:30:11', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+shanbhavi+wadkar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(101, 13, 200, 0, 'anvisha deshmukh ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:30:57', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+anvisha+deshmukh+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(102, 13, 200, 0, 'shanaya magar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:31:23', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+shanaya+magar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(103, 13, 200, 0, 'vedant lekavde ', 'dnyaneshwari@gmail.com', 1, '', 'counter', '2025-09-30 12:32:26', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+vedant+lekavde+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+1%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(104, 13, 200, 0, 'amey darwatkar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:32:48', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+amey+darwatkar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(105, 13, 200, 0, 'arnav darwatkar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:33:16', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+arnav+darwatkar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(106, 13, 200, 0, 'aradhya bachute', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:33:35', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+aradhya+bachute%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(107, 13, 200, 0, 'daksh mhaske', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:33:51', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+daksh+mhaske%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(108, 13, 200, 0, 'krishna katke', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:34:07', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+krishna+katke%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(109, 13, 200, 0, 'mayuresh jawalkar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:34:22', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+mayuresh+jawalkar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL);
INSERT INTO `eventbookings` (`id`, `tournament_id`, `slot_id`, `user_id`, `name`, `email`, `members_count`, `razorpay_payment_id`, `booking_type`, `created_at`, `qr_code`, `status`) VALUES
(110, 13, 200, 0, 'nishant sangle ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:34:39', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+nishant+sangle+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(111, 13, 200, 0, 'janhavi jadhav ', 'dnyaneshwari@gmail.com', 4, '', 'counter', '2025-09-30 12:36:11', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+janhavi+jadhav+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+4%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(112, 13, 200, 0, 'nilesh ', 'dnyaneshwari@gmail.com', 10, '', 'counter', '2025-09-30 12:36:29', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+nilesh+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+10%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(113, 13, 200, 0, 'dhruv ramkirte', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:36:54', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+dhruv+ramkirte%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(114, 13, 204, 0, 'artha gujar', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:55:47', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+GROUP+OF+5+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+artha+gujar%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+GROUP+OF+5+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(115, 13, 200, 0, 'sanvi omble', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 12:56:01', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+sanvi+omble%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(116, 13, 200, 0, 'kavya gogavle ', 'dnyaneshwari@gmail.com', 3, '', 'counter', '2025-09-30 12:56:17', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+kavya+gogavle+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+3%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(117, 13, 200, 0, 'abhiraj bhandare ', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 13:35:34', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+abhiraj+bhandare+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(118, 13, 200, 0, 'avni bhandare', 'dnyaneshwari@gmail.com', 2, '', 'counter', '2025-09-30 13:35:48', 'https://quickchart.io/qr?text=Event%3A+30-09-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+12%3A00%3A00+-+10%3A10%3A00%29%0AName%3A+avni+bhandare%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+2%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+12%3A00%3A00+-+10%3A10%3A00', NULL),
(119, 12, 185, 0, 'Bhakti ', 'dnyaneshwari@gmail.com', 8, '', 'counter', '2025-10-02 12:19:48', 'https://quickchart.io/qr?text=Event%3A+01-10-2025+%7C+Pune%E2%80%99s+Grandest+Navratri+Celebration%0ASlot%3A+Raas+Rasiya+Garba+%26+Dandiya+-+Season+3+%28PHASE+1+-+SINGLE+PASS+18%3A00%3A00+-+22%3A10%3A00%29%0AName%3A+Bhakti+%0AEmail%3A+dnyaneshwari%40gmail.com%0ANumber+of+Passes%3A+8%0APass+Type%3A+PHASE+1+-+SINGLE+PASS%0AValid+Till%3A+18%3A00%3A00+-+22%3A10%3A00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `events_announcements`
--

CREATE TABLE `events_announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `btn_title` varchar(50) NOT NULL,
  `btn_url` varchar(500) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events_announcements`
--

INSERT INTO `events_announcements` (`id`, `title`, `description`, `btn_title`, `btn_url`, `created_at`, `updated_at`) VALUES
(3, 'Free Camps.', 'Join our free training camps designed to improve your skills and fitness levels.', 'VIew Details', 'http://localhost/NahataSports', '2025-07-05 09:20:15', '2025-07-11 11:03:40'),
(4, 'Holiday Notices', 'Stay updated with upcoming holiday schedules and any changes in our operations.', 'VIew Details', '#', '2025-07-05 09:20:43', '2025-07-05 09:21:50'),
(5, 'Tournaments', 'Get details about upcoming tournaments and register to participate.', 'VIew Details', '#3', '2025-07-05 09:20:59', '2025-07-10 06:27:01'),
(7, 'WhatsApp Alerts', '(Optional Integration) Receive timely notifications and alerts via WhatsApp.', 'VIew Details', '#', '2025-07-05 09:24:58', '2025-07-10 06:27:16');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `status`) VALUES
(2, 'Where is Nahata Sports located?', 'Nahata Sports is located on Sinhagad Road, near Dhayari, Pune – easily accessible from Vadgaon, Narhe, and Katraj areas.', 1),
(3, 'What are your operating hours?', 'We’re open daily from 6:00 AM to 11:00 PM, offering morning and night slots for all sports.', 1),
(4, 'How can I book a court or turf?', 'You can easily book online through our website or message us on WhatsApp for instant confirmation.', 1),
(5, 'Do you offer parking and other amenities?', 'Yes, we provide free parking, clean washrooms, changing rooms, and seating areas for players and visitors.', 1),
(7, 'What sports can I play or learn at Nahata Sports?', 'We offer multiple facilities including Cricket, Badminton, Basketball, Pickleball, Karate, Skating, Dance, Zumba, and Kids Fitness programs.', 1),
(8, 'Are your facilities available for night games?', 'Absolutely! Our cricket and basketball turfs are floodlit, allowing players to enjoy exciting night matches and tournaments.', 1),
(9, 'How can I book the cricket turf in Sinhagad Road, Pune?', 'Simply visit our cricket booking page or WhatsApp us to confirm your slot. Morning bookings start at ₹499 per hour.', 1),
(10, 'Do you offer badminton coaching?', 'Yes, certified badminton coaches train kids and adults at all levels in well-maintained indoor courts.', 1),
(11, 'Can I join karate or skating classes for kids?', 'Yes! We provide karate coaching by black-belt instructors and skating classes for children aged 4 years and above.', 1),
(12, 'What kind of basketball court do you have?', 'We have a full-size outdoor basketball court with professional flooring and floodlights for evening play.', 1),
(13, 'Do you conduct Zumba and dance sessions?', 'Yes, our daily dance and Zumba batches focus on fitness, rhythm, and fun — open for all experience levels.', 1),
(14, 'Do you provide kids’ fitness programs?', 'Yes, we conduct fun fitness sessions designed to improve flexibility, coordination, and strength in kids aged 3 years and above.', 1),
(15, 'Is pickleball available at Nahata Sports?', 'Yes! We have dedicated pickleball courts with professional nets and paddles for players of all skill levels.', 1),
(16, 'Can I host a corporate event or tournament at your venue?', 'Definitely! You can host corporate tournaments, birthday events, or sports days, with seating, sound system, and lighting provided.', 1),
(17, 'Do you offer special discounts or packages?', 'Yes, we have morning slot discounts and team packages — contact us for current offers.', 1),
(18, 'Do you accept walk-ins?', 'Walk-ins are welcome based on slot availability, but advance booking is recommended to avoid waiting.', 1),
(19, 'How can I contact Nahata Sports for bookings?', 'You can reach us on +91 70987 77797, or send a DM/WhatsApp message to confirm your slot instantly.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `student_id`, `session_id`, `feedback`, `created_at`) VALUES
(14, 13, 0, 'hi', '2025-07-11 14:50:42'),
(15, 14, 0, 'hello\r\n', '2025-07-11 14:50:49'),
(16, 14, 0, 'one more', '2025-07-11 14:51:16'),
(17, 12, 0, 'rfvgerfge', '2025-07-14 07:19:26'),
(18, 8, 0, 'Demo', '2025-07-14 10:29:20'),
(19, 8, 0, '', '2025-07-14 11:05:25'),
(20, 8, 0, '', '2025-07-14 11:05:26'),
(21, 8, 0, '', '2025-07-14 11:05:27'),
(22, 8, 0, '', '2025-07-14 11:05:27'),
(23, 8, 0, 'hi', '2025-07-18 16:44:34'),
(24, 8, 0, 'hi', '2025-07-18 16:44:47'),
(25, 8, 0, 'hiiiiiiiiiiiiii', '2025-07-18 16:45:28'),
(26, 8, 0, 'hiiiiiiiiiiiiii', '2025-07-18 16:47:44'),
(27, 8, 0, 'Demo', '2025-07-18 16:47:56'),
(28, 8, 0, 'hhh', '2025-07-18 16:49:00'),
(29, 8, 0, 'hhh', '2025-07-18 16:51:02'),
(30, 8, 0, 'With Sewssion id\r\n', '2025-07-18 16:53:25'),
(31, 8, 0, 'swsssion', '2025-07-18 16:54:16'),
(32, 8, 0, 'dssasas', '2025-07-18 16:58:11'),
(33, 8, 24, 'hhh', '2025-07-18 17:00:59'),
(34, 8, 24, 'ss', '2025-07-18 17:01:01'),
(35, 121, 0, 'Great improvement this week!', '2025-11-13 09:20:48'),
(36, 121, 12, 'Great improvement this week!', '2025-11-14 07:15:01'),
(37, 260, 260, 'Great improvement this week!', '2025-11-14 12:23:07'),
(38, 262, 252, 'hi', '2025-11-17 06:49:30'),
(39, 262, 252, 'Great improvement', '2025-11-17 06:53:17');

-- --------------------------------------------------------

--
-- Table structure for table `gate_passes`
--

CREATE TABLE `gate_passes` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `qr_code` text DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `status` enum('active','expired') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gate_passes`
--

INSERT INTO `gate_passes` (`id`, `student_id`, `qr_code`, `valid_until`, `status`, `created_at`) VALUES
(8, 121, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6AQAAAACgl2eQAAABuklEQVR42u3Zvc3sIBCF4dcimJASKIXO/NMZpVACIQH6zrVgJWc39kgmGa32SSwznmOM/r8KH/jAB/yCARAaI50womDrAPYqkCQFFVWsDnJPV0+SvIGTdIPBDkSZ1BNkj6BBkmqQYPML8uBQvavVwyWQFFpmbbVimlXvAgA3CHW3OmLpNwTwBdZqqB7S2llruQIjqScA9tnlpnN1uTcgqeWgPyAKsKqW5Qpo/gH8pt68aeAN1K0ntfyrdDYpSPYmMDh6ChLpUr1hTycQizuwult/JkB1W799gXT1FBqhzsstsJMgOwMcnREV6opJc+qNWMwVmFEVGOxWQ8sTEIveBAZYHTCS5tV0DlU1vIE1zKSr80ukhJZ9AekkqWVYY8DqbgqSOQN/VolldvkA1Z255VyBAaQRC2xrXoDprq8CkjqQg6QKN9hNxOIOSLO7rydXuwMDTESRTpKeXO0LrNUgzWdUuasE2RN43jdXd0dpTT15As+R1wreKn1uPcneBdYpSqhYlfTkan9AGmwSoJlMG/IIyszVIxbSaYLsDUj6xaOVq08SUZ7A092s00VM14yu9gbwfab5wAccg3+7i2NOXsqh7QAAAABJRU5ErkJggg==', '2025-09-26', 'active', '2025-08-26 10:23:40'),
(9, 106, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6CAYAAACI7Fo9AAAAAklEQVR4AewaftIAAAgESURBVO3BQZIq25IEQfMQ9r9l6zv92WdAClBFxXPV+A9VtdpQVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6z34JUn4Zip3JOFbqDwrCXeo/LQknKicJOGbqfy0oarWG6pqvaGq1huqar0HX0TlpyXhjiScqJwk4UTlKgknKu+QhCuVkyTckYQTlasknKh8kspPS8I3GKpqvaGq1huqar2hqtYbqmq9B39AEt5B5VOScEcSrlTuSMIdKs9SuUPlJAnPSsJPS8I7qHyzoarWG6pqvaGq1huqar2hqtZ7UG+hcpKEE5WrJJyovEMSrlROknCicpKEE5WrJJyo1GcMVbXeUFXrDVW13lBV6w1Vtd6DukXlJAmfkoRPScKJyqeonCThRKVeM1TVekNVrTdU1XpDVa03VNV6D/4AlW+nckcSrlTuSMIdKq9KwonKSRKuVE5UTpJwovIqlf+CoarWG6pqvaGq1huqar0HXyQJ3y4JJyonSThRuUrCicodKidJuFI5ScKJykkSTlSuknCi8klJ+K8aqmq9oarWG6pqvaGq1huqar0Hv0Tlv0DlU1ROkvApSXiVykkS3kGl/tdQVesNVbXeUFXrDVW13lBV68V/+AVJuFL5aUk4UTlJwh0qJ0m4UjlJwonKq5JwonKShBOVT0nCO6g8KwnvoPINhqpab6iq9YaqWm+oqvWGqlrvwRdJwonKSRJepXKShDtU7lC5SsIdSbhD5VlJeIckXKmcJOEOlTuS8CyVkyT8RUNVrTdU1XpDVa03VNV6Q1Wt9+CLqJwk4R1UrpJwh8odSThR+WYq76BylYQTlZMkvIPKq1T+oqGq1huqar2hqtYbqmq9oarWi//wJZLwSSo/LQknKs9KwonKHUn4Biq/IQlXKidJuEPlJAlXKj9tqKr1hqpab6iq9YaqWu/BF1F5hyQ8KwknKp+UhE9JwonKVRJOVE6ScKJykoRnJeGTVJ6lckcSvtlQVesNVbXeUFXrDVW13lBV6z34Ikk4UXmHJFypnCThDpUTlWcl4R1UXpWEE5U7VDZJwonKSRK+wVBV6w1Vtd5QVesNVbXeUFXrPfgPUblKwonKSRJOkvAqlZMknCThVSonSbgjCc9SOVE5ScK3ULlD5RsMVbXeUFXrDVW13lBV6w1Vtd6DPywJJyonSbhSuUPlJAknKidJeJXKHUl4lso7qHyKyh1JuFK5Iwl3qHyDoarWG6pqvaGq1huqar2hqtZ78Ack4Y4kPCsJd6j8NJWTJLwqCScq3y4JJyrPSsIdKnck4Urlpw1Vtd5QVesNVbXeUFXrPfglSbhSeYckPEvlJAl3qPw0lZMkPEvlJAmfkoQ7VE6ScJKEZ6nckYQTlW82VNV6Q1WtN1TVekNVrTdU1XrxH35BEp6lcpKEb6fyrCTU/6dykoQTlZMkPEvljiQ8S+WnDVW13lBV6w1Vtd5QVesNVbXegz8gCScqn5KEE5U7kvAslZMknKicJOFZKnck4UTlWUk4UTlJwqeonCThDpWTJHyDoarWG6pqvaGq1huqar2hqtZ78EtUnpWEO5Lw05JwovKsJJyo3KHyqiScqNyRhCuVkyScqHxKEu5Q+YuGqlpvqKr1hqpab6iq9YaqWu/BL0nCp6icJOFK5ZOScKLyzVTeQeVVSThRuUPlKgknKidJuEPlGwxVtd5QVesNVbXeUFXrxX/4BUm4UnmHJJyoXCXhROUdkvApKj8tCScqJ0m4UnmHJJyofEoS7lD5BkNVrTdU1XpDVa03VNV6Q1Wt9+APSMI7JOFK5SQJ76BykoQrlZMk3JGEZ6mcJOGOJJyoPCsJd6jckYQrlf+CoarWG6pqvaGq1huqar2hqtZ78EWS8A4qJ0m4SsIdKidJ+BYqJ0m4SsKJyh1JeFYS3iEJr0rCicqJyl80VNV6Q1WtN1TVekNVrTdU1XrxH+ppSThR+RZJeJXKSRJOVE6S8CyVkyScqLwqCT9N5acNVbXeUFXrDVW13lBV6w1Vtd6DX5KEb6ZyovIOSbhSOUnCicpPU7lD5SoJJ0l4hyScqDxL5SQJJyrfbKiq9YaqWm+oqvWGqlpvqKr1HnwRlZ+WhHdIwonKicpVEt5B5VlJOEnCicodSfhpKq9KwiZDVa03VNV6Q1WtN1TVeg/+gCS8g8qnqJwk4VUqJ0l4lcodSfgUlZMknCThp6n8RUNVrTdU1XpDVa03VNV6Q1Wt96DeIgknKj9N5VlJuEPlU5JwonKShBOVZyXhROUkCScqJ0m4UvlpQ1WtN1TVekNVrTdU1XpDVa33oN5C5VVJuEPlJAknKlcqdyThROVVKneonCThROVZSThROUnCNxuqar2hqtYbqmq9oarWG6pqvQd/gMq3S8K3UPkUlU9JwonKSRLuSMKVyh1JOFH5ZkNVrTdU1XpDVa03VNV6Q1Wt9+CLJOHbJeFE5Y4kPEvljiS8SuWnqZwk4Q6VVyXhROUkCScq32CoqvWGqlpvqKr1hqpaL/5DVa02VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrfd/1u70FiKfPf4AAAAASUVORK5CYII=', '2025-09-30', 'active', '2025-08-26 11:15:43'),
(10, 123, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6CAYAAACI7Fo9AAAAAklEQVR4AewaftIAAAgMSURBVO3BQXIqWRAEwcgy7n/lmL9uewvaAAnVpHv8h6pabaiq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1HvySJHwzlZMkvIPKs5LwKSonSThRuSMJn6JykoRvpvLThqpab6iq9YaqWm+oqvUefBGVn5aEO1S+ncpJEl6VhBOVE5WrJJyonCThHVR+WhK+wVBV6w1Vtd5QVesNVbXeUFXrPfgDkvAOKp+ShDtUnqVykoSTJDwrCXeo3JGEK5U7VD4lCe+g8s2GqlpvqKr1hqpab6iq9YaqWu9B3ZKEE5WTJJwk4VkqJyp3JOFZKp+ShHdQqecMVbXeUFXrDVW13lBV6w1Vtd6D+hUqV0n4dkk4UXmWykkSTlTqNUNVrTdU1XpDVa03VNV6Q1Wt9+APUPk/UDlJwonKSRJOVF6lcpKEV6mcJOFE5VUq/wdDVa03VNV6Q1WtN1TVeg++SBL+z5JwonKShBOVkyRcqZwk4UTlDpWrJJyofFIS/q+GqlpvqKr1hqpab6iq9YaqWi/+Qz0tCScqJ0l4lcqnJOFE5SQJn6JSnzFU1XpDVa03VNV6Q1WtN1TVeg9+SRKuVN4hCScqV0n4JJVnJeGOJNyh8iqVkyQ8S+WOJHwLlTuScKXy04aqWm+oqvWGqlpvqKr1hqpaL/7Dl0jCO6icJOFK5SQJJyp3JOFVKidJ+GkqdyThp6mcJOFK5Y4knKh8s6Gq1huqar2hqtYbqmq9oarWe/BLkvANkvAOSbhD5SoJJ0n4FJWTJLyDyrOScKLyDipXSfg/GKpqvaGq1huqar2hqtYbqmq9B19E5ZNUXpWEO1ROknClcpKEE5WTJJyoPEvlJAl3qFwl4Y4knKh8iso7JOFK5acNVbXeUFXrDVW13lBV6z34Ikk4UbkjCZ+ickcSnpWEd1A5ScKVyjuovErlJAknSfiUJJyonCThmw1Vtd5QVesNVbXeUFXrDVW1XvyHX5CEK5VvkYQ7VE6S8CyVkyTcofKsJHySyrOScIfKT0vCHSrfYKiq9YaqWm+oqvWGqlpvqKr1HnyRJJyonCThROVZSThR+WlJuEPlJAknKs9SuSMJJ0l4lcpJEu5QuUrCO6h8s6Gq1huqar2hqtYbqmq9oarWi//w5ZLwKSonSThROUnCHSpXSThRuSMJn6JyRxKuVE6ScKJyRxJOVJ6VhBOVkyQ8S+WnDVW13lBV6w1Vtd5QVesNVbXeg1+ShCuVE5U7knCicpWEd1A5ScKnJOFE5SQJz1I5ScKJyqtUTpJwovKqJHySyjcYqmq9oarWG6pqvaGq1nvwP5KEK5WTJJwk4UTlROUkCVcqJ0k4UTlJwrNUTpJwonKHylUS7lC5Q+UkCVcqdyThLxqqar2hqtYbqmq9oarWG6pqvQd/WBJelYQ7VE6S8NOS8KoknKi8QxJelYQTlZMkPCsJJyp3qHyzoarWG6pqvaGq1huqar2hqtZ78EWScKJyh8qrkvBJKldJuEPlVUk4ScIdKs9SOUnCicpJEk5UnpWEO1TuSMKVyk8bqmq9oarWG6pqvaGq1huqar0HCyXhROUqCScqJ0m4Q+UkCVcqdyThDpUrlZMk3JGEE5WfloQTlWcl4UTlJAknKt9gqKr1hqpab6iq9YaqWm+oqvXiP/yCJFypfFISrlROknCicpKEO1RelYQTlZMkXKnckYQTlWcl4ZNUPiUJJyrfbKiq9YaqWm+oqvWGqlrvwS9ReVUSTlSelYQTlTtUTpLwKSqvSsL/WRLuUDlJwonKNxiqar2hqtYbqmq9oarWG6pqvQd/mMpJEp6l8kkqz0rCico7qFwl4UTlJAknSfgUlXrNUFXrDVW13lBV6w1Vtd5QVevFf/gFSfgUlZMkvErlJAmfonKShDtUPiUJz1K5IwnfQuUvGqpqvaGq1huqar2hqtYbqmq9+A/1tCScqLwqCScqdyThVSp3JOFVKidJOFF5VRLeQeWbDVW13lBV6w1Vtd5QVesNVbXeg1+ShG+m8g5JOFG5UjlJwonKHSrPSsKJyonKt0jCicqrVP6ioarWG6pqvaGq1huqar2hqtZ78EVUfloS7lA5ScKJykkSnqVykoRPUbkjCScqV0k4UXkHlVepvEMSrlR+2lBV6w1Vtd5QVesNVbXegz8gCe+g8qoknKi8SuUOlTuScKXyDio/LQmfkoQTlZMkfLOhqtYbqmq9oarWG6pqvaGq1ntQt6jckYRnJeFE5SQJJyonKldJ+CSVK5WTJJyo3JGEE5WrJJyonCThDpVvMFTVekNVrTdU1XpDVa03VNV6D+pXqDwrCScqJ0k4UblSOUnCicpJEp6VhBOVkyTcofKqJNyh8s2GqlpvqKr1hqpab6iq9YaqWu/BH6Dy7ZJwovKsJHxSEj5F5SQJVyqflIQTlVep/EVDVa03VNV6Q1WtN1TVekNVrffgiyTh2yXhWyThROUkCc9SOUnCt1A5ScJJEq5UTpLwDkm4UvlpQ1WtN1TVekNVrTdU1XrxH6pqtaGq1huqar2hqtYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9/wDg8Q4CATfhsgAAAABJRU5ErkJggg==', '2025-09-10', 'expired', '2025-08-26 12:03:34'),
(11, 134, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6CAYAAACI7Fo9AAAAAklEQVR4AewaftIAAAfvSURBVO3BQZIiWxIEQfMQ7n9lm17nvAUpQBUV31XjP1TVakNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1WtN1TVekNVrTdU1XpDVa03VNV6Q1Wt9+CXJOGbqZwk4R1UnpWET1E5ScKJyh1J+BSVkyR8M5WfNlTVekNVrTdU1XpDVa334Iuo/LQk3KHy7VROkvCqJJyonKhcJeFE5SQJ76Dy05LwDYaqWm+oqvWGqlpvqKr1hqpa78EfkIR3UPlpSXiWyonKSRJOkvCsJNyhckcSrlTuUPmUJLyDyjcbqmq9oarWG6pqvaGq1huqar0HdUsS7lA5ScKrVO5IwrNUPiUJ76BSzxmqar2hqtYbqmq9oarWG6pqvQdVNyThROVZKidJOFGp1wxVtd5QVesNVbXeUFXrDVW13oM/QOXbqZwk4UTlKgl3qJwk4UTlVSonSXiVykkSTlRepfJfMFTVekNVrTdU1XpDVa334Iskof6fykkSTlROknClcpKEE5U7VK6ScKLySUn4rxqqar2hqtYbqmq9oarWG6pqvfgP9bQk3KFykoRnqXxKEk5UTpLwKSr1GUNVrTdU1XpDVa03VNV6Q1Wt9+CXJOFK5R2ScKJylYRPSsKzVO5Iwh0qr1I5ScKzVO5IwrdQuSMJVyo/baiq9YaqWm+oqvWGqlpvqKr14j/8giQ8S+UkCScqr0rCicodSXiVykkSfprKHUn4aSonSbhSuSMJJyrfbKiq9YaqWm+oqvWGqlpvqKr14j/8RyThWSonSbhD5VVJ+BSVkyScqHxKEk5UPiUJ76DyzYaqWm+oqvWGqlpvqKr1hqpa78FCSXiWykkSTlROknCShBOVV6mcJOFE5VkqJ0m4Q+UqCXck4UTlU1TeIQlXKj9tqKr1hqpab6iq9YaqWu/BH5CEE5VXJeEdVF6VhHdQOUnClco7qLxK5SQJJ0n4lCScqJwk4ZsNVbXeUFXrDVW13lBV6w1Vtd6DX5KEn6byKUn4FJWTJJyonKhcJeEdknCicqVykoQ7VH5aEu5Q+QZDVa03VNV6Q1WtN1TVekNVrffgPy4JJyp3qJwk4Vkq75CEE5VnqdyRhJMkfEoS7lC5SsI7qHyzoarWG6pqvaGq1huqar2hqtaL/7BMEk5UfloSTlSuknCHykkSPkXljiRcqdyRhBOVkyScqDwrCScqJ0l4lspPG6pqvaGq1huqar2hqtYbqmq9B39AEk5UTlROkvAslZMknKicqJwk4VkqJ0k4UTlJwrNUTpJwovIXJeGTVL7BUFXrDVW13lBV6w1Vtd6DX5KEK5U7kvAqlXdIwk9TOUnCs1ROknCicofKVRLuULlD5SQJVyp3JOEvGqpqvaGq1huqar2hqtYbqmq9+A+/IAnPUjlJwonKs5Jwh8pJEk5UTpJwpXJHEj5F5R2S8CkqJ0l4lcpJEk5UvtlQVesNVbXeUFXrDVW13lBV6z34JSpXSfhpKidJOEnCHUk4UblKwjuoPCsJJ0m4Q+VZKidJOFE5ScKJyrOScIfKHUm4UvlpQ1WtN1TVekNVrTdU1XpDVa334IuovEMSPkXl2yXhROVK5SQJdyThROWnJeFE5VlJOFE5ScKJyjcYqmq9oarWG6pqvaGq1huqar34D78gCd9A5Y4kvIPKq5JwonKShCuVO5JwovKsJHySyqck4UTlmw1Vtd5QVesNVbXeUFXrPfglKq9KwonKs5Jwh8pJEk5UnpWEO1RelYRvp3KShFcl4Q6VkyScqHyDoarWG6pqvaGq1huqar2hqtZ78Ack4Y4knKhcqXxSEk5UXpWEE5UTlasknKicJOEkCc9SeQeVes5QVesNVbXeUFXrDVW13lBV68V/+AVJeJXKq5Jwh8o7JOFZKidJuEPlU5LwLJU7kvAtVP6ioarWG6pqvaGq1huqar2hqtaL/1BPS8I7qDwrCT9N5Y4kvErlJAknKq9KwjuofLOhqtYbqmq9oarWG6pqvaGq1nvwS5LwzVQ+KQk/TeVZSThROVH5Fkk4UXmVyl80VNV6Q1WtN1TVekNVrTdU1XoPvojKT0vCHSonSThROUnClcodSfgUlTuScKJylYQTlXdQeZXKOyThSuWnDVW13lBV6w1Vtd5QVes9+AOS8A4qr0rCicodKq9SuSMJVyrvoPLTkvApSThROUnCNxuqar2hqtYbqmq9oarWG6pqvQd1i8pJEr6FyonKVRI+SeVK5SQJJyp3JOFE5SoJJyonSbhD5RsMVbXeUFXrDVW13lBV6w1Vtd6DeguVkyScqFwl4R2ScKJypXKShBOVkyScJOFK5UTlJAl3qLwqCXeofLOhqtYbqmq9oarWG6pqvaGq1nvwB6h8uyScqJwk4UrlJAnvkIRPUTlJwlUSTlTeIQknKq9S+YuGqlpvqKr1hqpab6iq9YaqWu/BF0nCt0vCicpJEj5F5Y4kPEvlJAmvUnkHlZMknCThSuUkCe+QhCuVnzZU1XpDVa03VNV6Q1WtF/+hqlYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9oarWG6pqvaGq1huqar2hqtYbqmq9oarWG6pqvaGq1vsffW0F6ZdA5m4AAAAASUVORK5CYII=', '2025-09-27', 'active', '2025-08-28 11:36:41'),
(12, 117, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6AQAAAACgl2eQAAABr0lEQVR42u3Zsa2EMBBF0YsIHFKCS6GzXeiMUlyCQwfW3i+MVmQ/ZqSdZCR0CCz54QHw/zr4gR/4gbigA8za85ZkUfcGkB4FsjrXdVZLX46W95bVaGAjzxX9kFWYWoY1JFh7/sBYpmGBkjeYPSzvkECdPTovsnVNXlvuWQDgzEV5pW8uAGKBqypzeTc6WCZHxQH3MwqYzr7qRu4QC1wXFjsw8lAmy1yDgc4rOS5cKW95VzUaeFuskHcLkNTSWdOjwDVYHD3v7TwWUoGsRzxQrCt5VxYdoK7RwAdmtbzG0ZzcyKqhgIUz3YfuFr26lVig8x5bTW3XgEEqLKYnAQvQofMavZ3dusYCHVKBlWxj1CuV2SMYyJ+xLAujtzPtnTUWsFyDBVnti6m8LSxGAmOZyQ6dSe8b8FlgzA1Hz+rIw5Y0HvikYuVO92SJB8Ysd0I9U90AZo0Frqqojfk7aECKBO5PXkzt7I3pOgVDgfvd/60swqTwLHCn+wNWyBuwGBL4XaZlvJitKSQg27LX0JdZjkjg3nIj1ep32DMUuD95XenWLdmX4wng95vmB34gMvgDk93u7CY1FkYAAAAASUVORK5CYII=', '2025-09-28', 'active', '2025-08-29 06:20:44'),
(13, 125, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6CAYAAACI7Fo9AAAAAklEQVR4AewaftIAAAgaSURBVO3BQXIqWRAEwcgy7n/lmL/G3qLbQAjVpHv8h6pabaiq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1HvySJHwzlZMknKicJOHTVK5Kwh0qn5aEE5WTJHwzlU8bqmq9oarWG6pqvaGq1nvwRVQ+LQl3qJwk4Q6VT0vCM5V3SMKJyrMknKicqLyDyqcl4RsMVbXeUFXrDVW13lBV6w1Vtd6DPyAJ76DyqiTcoXJVEu5QOUnCVUk4UTlJwh1JeKZyRxJOVF6VhHdQ+WZDVa03VNV6Q1WtN1TVekNVrfegblG5IwlXqfwklVep1N8zVNV6Q1WtN1TVekNVrTdU1XoP6i2ScIfKX5SEE5WrknCicqJSrxmqar2hqtYbqmq9oarWG6pqvQd/gMq3SMI7JOEqlZMk/JQkvEMSnql8C5X/g6Gq1huqar2hqtYbqmq9B18kCX+VykkSTlSeJeEdVE6S8EzlDpWTJJyoPEvCicpJEk5U7kjC/9VQVesNVbXeUFXrDVW13lBV68V/qJcl4UTlJAnPVN4hCVep3JGEO1SuSsKJSr1mqKr1hqpab6iq9YaqWm+oqvUe/JIkPFM5ScKJyquScIfKicpJEk5UniXhROUkCScqJ0l4lcpJEq5Kwh1JOFG5IwnPVO5IwonKSRKeqXzaUFXrDVW13lBV6w1Vtd5QVevFf/gSSThROUnCicpJEp6pvEMS7lC5KgknKidJeJXKSRI+TeWOJFyl8g5JuErl04aqWm+oqvWGqlpvqKr1hqpa78EfpnKShBOVZ0k4UTlJwonKT1H5KSo/SeWqJJwk4R1UniXhDpW/aKiq9YaqWm+oqvWGqlpvqKr14j/8giQ8UzlJwonKSRJOVK5Kwk9SuSoJJyp3JOEqlZMkvErljiScqNyRhGcqJ0k4UbkjCc9UPm2oqvWGqlpvqKr1hqpa78EvUXmWhBOVkyScqFyVhBOVkyScqJwk4SQJPyUJJyrPkvAOKidJuCoJdyThDpWrVO5Iwjcbqmq9oarWG6pqvaGq1huqar0HvyQJz1Q+TeUkCScqJ0m4Q+VZEt5B5aeo3KHyKpWTJHwLlZMkfIOhqtYbqmq9oarWG6pqvaGq1nvwRZJwonKicpKEb6Fylco7JOFE5aok3KFykoSfovKqJNyhcpKEbzZU1XpDVa03VNV6Q1WtN1TVevEf/qgk3KFyVRLeQeWqJNyh8lOScKLyqiScqJwk4UTlJAmvUrkjCVepfNpQVesNVbXeUFXrDVW13lBV6z34JUl4pnKShBOVkyScJOEqlXdIwonKVSp3JOFE5SqVkyScqLwqCZ+m8pNUvsFQVesNVbXeUFXrDVW13oNfovINVE6S8JOS8GlJeKbyDkk4UfkpSfgWKidJeKbyaUNVrTdU1XpDVa03VNV6Q1WtF//hFyThmcodSThROUnCVSonSbhD5ack4f9A5SQJJyonSbhK5Y4kXKXyaUNVrTdU1XpDVa03VNV6Q1Wt9+CXqDxLwqep3KFyRxJOVF6lcpKEq1ROknCHylVJOFH5NJWTJJyonKicJOEbDFW13lBV6w1Vtd5QVesNVbVe/IdlknCi8iwJJyp3JOFE5aoknKicJOFE5SQJ30zljiS8SuUdknCi8g2GqlpvqKr1hqpab6iq9YaqWi/+wx+VhDtUrkrCp6n8pCQ8UzlJwonKSRJOVJ4l4Q6VO5JwovJTknCVyqcNVbXeUFXrDVW13lBV6z34JUn4KSpXJeEdVE6S8Kok3KFyVRJOVL5FEk5UXpWEd1A5ScI3GKpqvaGq1huqar2hqtYbqmq9+A9/VBJepXKShDtUvkUSrlK5Iwl3qFyVhBOVd0jCM5V3SMKJyjcYqmq9oarWG6pqvaGq1huqar34D78gCVepnCThDpVnSThReYckfJrKSRKuUrkjCScqz5Lw7VQ2GapqvaGq1huqar2hqtYbqmq9+A91WRJOVE6ScKLyLAl3qJwk4dNUTpJwlcpJEk5UXpWEO1ROknCVyqcNVbXeUFXrDVW13lBV6w1Vtd6DX5KEb6ZyRxJOVE6S8Gkqr0rCSRJOVD4tCScqr0rCXzRU1XpDVa03VNV6Q1WtN1TVeg++iMqnJeEOlZMknCThKpWTJNyhcpKEq1ROVE6ScJKEZyonSXgHlZ+ickcSvsFQVesNVbXeUFXrDVW13oM/IAnvoPJTVE6S8FOScIfKsyS8g8pJEn5KEn6Kyh1J+GZDVa03VNV6Q1WtN1TVekNVrfegfoXKVSp/lcqnqVyVhHdQOUnCNxiqar2hqtYbqmq9oarWG6pqvQd1SxJOVE5UXpWEE5WTJJyoPFO5IwknKidJeKZyovIOSThRuSoJJyonSfhmQ1WtN1TVekNVrTdU1XpDVa334A9Q+RYqdyThROVVSThReVUSTlTuUHmWhN+QhGcq76DyzYaqWm+oqvWGqlpvqKr1hqpa78EXScK3S8I7JOGZyonKHUk4UblK5SQJd6j8FJWTJJyoPEvCico7JOGZyqcNVbXeUFXrDVW13lBV68V/qKrVhqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvWGqlpvqKr1hqpab6iq9YaqWm+oqvX+A4luIucdbAcCAAAAAElFTkSuQmCC', '2025-09-25', 'expired', '2025-08-30 12:10:23'),
(14, 262, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6CAYAAACI7Fo9AAAAAklEQVR4AewaftIAAAgZSURBVO3BQZIq25IEQfMQ9r9l6zv92WdAChRFxXPV+A9VtdpQVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6z34JUn4ZionSbhD5SQJVyonSfgpKidJOFG5Iwk/ReUkCd9M5dOGqlpvqKr1hqpab6iq9R58EZVPS8IdKnck4dNUTpLwqiScqJyoXCXhROUkCe+g8mlJ+AZDVa03VNV6Q1WtN1TVekNVrffgD0jCO6j8lCT8FJWTJJwk4VlJuEPljiRcqdyh8lOS8A4q32yoqvWGqlpvqKr1hqpab6iq9R7ULUn4Fip3JOFZKj8lCe+gUs8Zqmq9oarWG6pqvaGq1huqar0H9RYqr0rCicq3SMKJyrNUTpJwolKvGapqvaGq1huqar2hqtYbqmq9B3+AyrdLwonKs1ROknCicpKEE5VXqZwk4VUqJ0k4UXmVyn/BUFXrDVW13lBV6w1Vtd6DL5KEv0rlJAknKldJOFE5ScKJykkSrlROknCicofKVRJOVH5SEv6rhqpab6iq9YaqWm+oqvWGqlrvwS9Rqdeo3KFylYQTlZMk3JGEV6ncoVL/a6iq9YaqWm+oqvWGqlpvqKr1HvySJFypvEMSTlSukvAOSThR+SlJuEPlVSonSXiWyh1J+BYqdyThSuXThqpab6iq9YaqWm+oqvWGqlov/kP9P0n4SSqvSsKnqdyRhE9TOUnClcodSThR+WZDVa03VNV6Q1WtN1TVekNVrffglyThVSqvSsKJykkS3iEJ30DlJAnvoPKsJJyovIPKVRL+C4aqWm+oqvWGqlpvqKr1hqpa78EvUblKwjsk4UTlSuU3qFwl4Q6VkyScqDxL5SQJd6hcJeGOJNyh8iqVd0jClcqnDVW13lBV6w1Vtd5QVes9+CVJeJbKSRJOVE6S8CyVO1ROknCShCuVkyTcoXKShCuVd1B5lcpJEu5IwquScKJykoRvNlTVekNVrTdU1XpDVa03VNV6D36JylUSPk3lHZJwovKsJJyonCThROVE5SoJ75CEE5UrlZMk3KHyaUm4Q+UbDFW13lBV6w1Vtd5QVesNVbXeg1+ShFepnCThWUm4Q+UkCXck4VlJOFE5ScKJyrNU7kjCs5Jwh8pJEu5QuUrCO6h8s6Gq1huqar2hqtYbqmq9oarWi//wC5JwpXKShDtUXpWEO1Q+LQmfpnJHEl6lckcSTlSelYQTlZMkPEvl04aqWm+oqvWGqlpvqKr1hqpa78EvUXmVykkSPi0JJyrPSsKJyh0qJ0l4lspJEk5UnqVyRxJOVF6VhJ+k8g2GqlpvqKr1hqpab6iq9eI/fIkk3KFyRxKuVLZJwrNUTpJwovKqJNyh8g5JuFK5Iwl3qHyDoarWG6pqvaGq1huqar2hqtZ78Icl4UTlWUk4UTlJwjuoPCsJJyqvSsKJyjsk4VVJOFF5VRJOVO5Q+WZDVa03VNV6Q1WtN1TVekNVrffglyThSuUkCXck4UTlp6i8KgknKidJOFF5VhJOknCHyrNUTpJwonKShBOVE5WrJNyhckcSrlQ+baiq9YaqWm+oqvWGqlpvqKr1HvwBKidJOFF5VhJOVO5IwonKSRJ+ShJOVK5UTpJwRxJOVD4tCScqz0rCicpJEk5UvsFQVesNVbXeUFXrDVW13lBV6z34j1P5DSpXSThJwh0qJ0m4UjlROUnCicqzknBHEu5QeZbKHUk4UflmQ1WtN1TVekNVrTdU1XoPfonKq1ROkvAqlROVkyTckYRnqfyUJHyaykkSPi0Jd6icJOFE5RsMVbXeUFXrDVW13lBV6w1Vtd6DPyAJd6icJOFK5SQJd6jcoXKVhJMknKjcoXKVhBOVkyScJOFVKvUzhqpab6iq9YaqWm+oqvWGqlov/sMvSMKrVF6VhDtUTpJwonKShCuVkyScqJwk4UTlpyThWSp3JOFbqPxFQ1WtN1TVekNVrTdU1XpDVa334JeofAOVO5LwaSrvkIRnqfyUJJyo3KHyqiTckYQTlW82VNV6Q1WtN1TVekNVrTdU1XoPfkkSvpnKT1K5SsKJykkS7lB5VhJOVE5UvkUSTlRepfIXDVW13lBV6w1Vtd5QVesNVbXegy+i8mlJuEPlJAl3JOFZSfg0lTuScKJylYQTlXdQeZXKOyThSuXThqpab6iq9YaqWm+oqvUe/AFJeAeVVyXhjiQ8S+WOJJyonCThSuUdVD4tCT8lCScqJ0n4ZkNVrTdU1XpDVa03VNV6Q1Wt96BuUTlJwonKs5JwovIOKldJ+EkqVyonSThRuSMJJypXSThROUnCHSrfYKiq9YaqWm+oqvWGqlpvqKr1HtTXS8KJykkSTlSuVE6ScKJykoRnJeFE5SQJd6i8Kgl3qHyzoarWG6pqvaGq1huqar2hqtZ78Aeo/JepnCThjiT8FJWTJHxaEk5UXqXyFw1Vtd5QVesNVbXeUFXrDVW13oMvkoRvl4Q7kvAslTtU7kjCs1ROkvAqlXdQOUnCSRKuVE6S8A5JuFL5tKGq1huqar2hqtYbqmq9+A9VtdpQVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13v8BF4AW/4SpwsEAAAAASUVORK5CYII=', '2025-11-30', 'active', '2025-11-03 05:58:13'),
(15, 260, 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAPoAAAD6CAYAAACI7Fo9AAAAAklEQVR4AewaftIAAAgESURBVO3BSQ4bSRAEQY8E//9lH50bdWCDi6icMIt/UFWrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeg78kCb9M5SQJ76DyrCR8ispJEk5U7kjCp6icJOGXqXzbUFXrDVW13lBV6w1Vtd6DH6LybUm4Q+WOJJwk4VNUTpLwqiScqJyoXCXhROUkCe+g8m1J+AVDVa03VNV6Q1WtN1TVekNVrffgH5CEd1D5lCTcoXKVhBOVkyScJOFZSbhD5Y4kXKncofIpSXgHlV82VNV6Q1WtN1TVekNVrTdU1XoP6pYkvEMSrlTuULkjCc9S+ZQkvINKPWeoqvWGqlpvqKr1hqpab6iq9R7UW6i8KgknKr8iCScqz1I5ScKJSr1mqKr1hqpab6iq9YaqWm+oqvUe/ANUfl0STlSepXKShBOVkyScqLxK5SQJr1I5ScKJyqtU/g+GqlpvqKr1hqpab6iq9R78kCT8q1ROknCicpWEE5WTJJyonCThSuUkCScqd6hcJeFE5ZOS8H81VNV6Q1WtN1TVekNVrTdU1XrxD+ppSbhD5VlJOFH5lCScqJwk4VNU6jOGqlpvqKr1hqpab6iq9YaqWu/BX5KEK5V3SMKJylUS3kHlJAknKq9Kwh0qr1I5ScKzVO5Iwq9QuSMJVyrfNlTVekNVrTdU1XpDVa03VNV68Q9+RBLeQeUkCVcq75CET1E5ScK3qdyRhG9TOUnClcodSThR+WVDVa03VNV6Q1WtN1TVekNVrffgL0nCs1TeQeUqCScqn6TyrCR8ispJEt5B5VlJOFF5B5WrJPwfDFW13lBV6w1Vtd5QVesNVbVe/IMfkYQTlTuScKLyqiR8ispJEk5UTpJwovKqJNyhcpWET1J5VhJOVN4hCVcq3zZU1XpDVa03VNV6Q1Wt9+AvScKrknCicpKET1E5ScK3qZwk4UrlHVRepXKShDuS8KoknKicJOGXDVW13lBV6w1Vtd5QVesNVbXeg79E5SoJ36ZyRxLuUHlWEu5IwonKicpVEt4hCScqVyonSbhD5duScIfKLxiqar2hqtYbqmq9oarWG6pqvQd/SRKuVO5QeVUS7lB5hyQ8S+WOJJyoPEvljiQ8Kwl3qJwk4Q6VqyS8g8ovG6pqvaGq1huqar2hqtYbqmq9+Ac/IgnvoPKqJLyDyrcl4VNU7kjCq1TuSMKJyrOScKJykoRnqXzbUFXrDVW13lBV6w1Vtd5QVes9+EuS8AuScIfKHUk4UblKwonKSRJOVE6S8CyVkyScqDxL5Y4knKi8KgmfpPILhqpab6iq9YaqWm+oqvXiH/yjknCicpKEK5VtkvAslZMknKi8Kgl3qLxDEq5U7kjCHSq/YKiq9YaqWm+oqvWGqlpvqKr1HvyQJHxbEn6FykkSTlRelYQTlXdIwquScKLyqiScqNyh8suGqlpvqKr1hqpab6iq9YaqWi/+wV+QhCuVO5Jwh8qzknCi8g5JeJbKSRJOVJ6VhHdQOUnClcpJEk5UTpJwovKsJJyovEMSrlS+baiq9YaqWm+oqvWGqlpvqKr1Hiyk8qwk3JGEO1S+LQknKlcqJ0m4IwknKt+WhBOVZyXhROUkCScqv2CoqvWGqlpvqKr1hqpab6iq9R4slIQTlSuVO5LwDipXSXgHlZMkXKmcqJwk4UTlWUm4Iwl3qDxL5Y4knKj8sqGq1huqar2hqtYbqmq9B3+JyqtU7kjCs1ROVE6ScEcSXqXyqiR8m8pJEr4tCXeonCThROUXDFW13lBV6w1Vtd5QVesNVbXeg39AEt5B5VlJ+CSVqyR8kspVEk5UTpJwkoRXqdRnDFW13lBV6w1Vtd5QVesNVbXeg78kCa9SuSMJr1J5hyR8ShJOVK5U7lA5ScKzVO5Iwq9T+WVDVa03VNV6Q1WtN1TVekNVrffgL1H5NpVXJeEdVK6S8ElJeJbKpyThROUOlVcl4Y4knKj8sqGq1huqar2hqtYbqmq9oarWe/CXJOGXqbyDykkSXpWEO1SelYQTlROVX5GEE5VXqfyLhqpab6iq9YaqWm+oqvWGqlrvwQ9R+bYk3KFykoQ7VK6ScJKEb1O5IwknKldJOFF5B5VXqbxDEq5Uvm2oqvWGqlpvqKr1hqpa78E/IAnvoPKqJNyRhBOVK5U7knCicpKEK5V3UPm2JHxKEk5UTpLwy4aqWm+oqvWGqlpvqKr1hqpa70HdonKShBOVZyXhk1SukvBJKlcqJ0k4UbkjCScqV0k4UTlJwh0qv2CoqvWGqlpvqKr1hqpab6iq9R7UW6h8isodSThRuVI5ScKJykkSTpLwLJWTJNyh8qok3KHyy4aqWm+oqvWGqlpvqKr1hqpa78E/QOVflYQTlVcl4Y4kfIrKSRK+LQknKq9S+RcNVbXeUFXrDVW13lBV6w1Vtd6DH5KEX5eEE5UTlZMkXKmcJOEOlZMkPEvlJAmvUnkHlZMknCThSuUkCe+QhCuVbxuqar2hqtYbqmq9oarWi39QVasNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6w1Vtd5QVesNVbXeUFXrDVW13lBV6/0HZ1kHAHeErL0AAAAASUVORK5CYII=', '2025-11-30', 'active', '2025-11-07 12:54:32');

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `button1_text` varchar(100) DEFAULT NULL,
  `button1_url` varchar(255) DEFAULT NULL,
  `button2_text` varchar(100) DEFAULT NULL,
  `button2_url` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_slides`
--

INSERT INTO `hero_slides` (`id`, `image`, `title`, `description`, `button1_text`, `button1_url`, `button2_text`, `button2_url`, `created_at`) VALUES
(4, 'uploads/hero/1755105827_cc726ea52728cb125eb5.jpg', 'Transforming Future Champions, One Game at a Time..', 'Enroll in professional coaching or book sports fac...', 'Book Your Slot ', 'https://nahatasports.com/court', 'View Coaching Programs ', 'https://nahatasports.com/coach', '2025-07-11 15:48:26'),
(5, 'uploads/hero/1759471487_a6410b96ee856191ac58.png', 'Empowering Tomorrow’s Stars, Game by Game...', 'Emphasizes long-term development across all disciplines.', 'Book Your Slot ', 'https://nahatasports.com/court', 'View Coaching Programs ', 'https://nahatasports.com/coach', '2025-07-11 16:53:34'),
(7, 'uploads/hero/1759471507_705782ed18d439c36ec1.png', 'Where Every Move Shapes the Future Champion', 'Focuses on how each training aspect contributes to athlete growth.', 'Book Your Slot ', 'https://nahatasports.com/court', 'View Coaching Programs ', 'https://nahatasports.com/coach', '2025-08-13 17:25:57'),
(8, 'uploads/hero/1759471529_237927d57f5fa8c62ef8.png', 'Training Hearts, Forging Champions', 'Adds a personal, emotional touch—ideal for holistic development programs.\r\n\r\n', 'Book Your Slot ', 'https://nahatasports.com/court', 'View Coaching Programs ', 'https://nahatasports.com/coach', '2025-08-13 17:26:56');

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `to_date` date NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `coverup` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `holidays`
--

INSERT INTO `holidays` (`id`, `date`, `to_date`, `purpose`, `coverup`, `created_at`, `updated_at`) VALUES
(4, '2025-07-18', '2025-07-24', 'Diwali', '<ol><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">&nbsp;. Etiam auctor ligula sit amet libero sollicitudin tempor. Pellentesque et dui justo. Donec ac elit sagittis, ornare ipsum quis, mollis lectus. Mauris vestibulum iaculis quam. Nunc sit amet purus eu augue viverra fermentum. Ut semper neque et dui lobortis finibus quis convallis mauris.&nbsp;</span></li><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">Donec efficitur libero id velit&nbsp; ntesque et dui justo. Donec ac elit sagittis, ornare ipsum quis, mollis lectus. Mauris vestibulum iaculis quam. Nunc sit amet purus eu augue viverra fermentum. Ut semper neque et dui lobortis finibus quis convallis mauris.&nbsp;</span></li><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">&nbsp; Donec ac elit sagittis, ornare ipsum quis, mollis lectus. Mauris vestibulum iaculis quam. Nunc sit amet purus eu augue viverra fermentum. Ut semper neque et dui lobortis finibus quis convallis mauris.&nbsp;</span></li></ol>', '2025-07-18 06:20:21', '2025-07-18 06:20:21'),
(5, '2025-07-19', '2025-07-28', 'Diwali', '<p>sss</p>', '2025-07-18 06:25:33', '2025-07-18 06:42:10');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sinhagad', 'active', '0000-00-00 00:00:00', '2025-10-25 17:53:11'),
(2, 'Gangadham Chowk', 'active', '0000-00-00 00:00:00', '2025-10-25 17:57:36');

-- --------------------------------------------------------

--
-- Table structure for table `nahata_sports_complex`
--

CREATE TABLE `nahata_sports_complex` (
  `user_id` int(11) NOT NULL,
  `date` varchar(256) NOT NULL,
  `available_court` varchar(256) NOT NULL,
  `available_slot` varchar(256) NOT NULL,
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `inert_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sent_to` varchar(255) DEFAULT NULL,
  `response` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `body`, `image`, `sent_to`, `response`, `created_at`, `updated_at`, `status`) VALUES
(2, 'Test Notification', 'This is a test notification from Postman', 'https://nahatasports.com/uploads/notifications/1761387577_5b8c367411f564514b37.jpg', 'topic_all', '{\n  \"name\": \"projects/nahatasportsapp/messages/7970398037203392480\"\n}\n', '2025-10-25 14:26:24', '2025-10-25 15:49:37', 'active'),
(3, 'Test', 'Testing ', 'https://nahatasports.com/uploads/notifications/1761382651_027289ccc4d6f19b3ab4.jpg', 'topic_all', '{\n  \"name\": \"projects/nahatasportsapp/messages/6194832706852858199\"\n}\n', '2025-10-25 14:27:32', '2025-10-25 15:49:46', 'inactive'),
(5, 'Nahata Sports Complex', 'Hello Welcome to Nahata Sports Complex', 'https://nahatasports.com/uploads/notifications/1761387102_024db8c6e51de95cfec8.jpg', 'topic_all', '{\n  \"name\": \"projects/nahatasportsapp/messages/7046903582071835286\"\n}\n', '2025-10-25 15:41:42', '2025-10-25 17:09:13', 'inactive'),
(15, 'notification19', 'notification19', 'https://nahatasports.com/uploads/notifications/1761398731_133c476902a95f178904.png', 'cSsK5Jb8S2Suv9T-cXwQCN:APA91bHUcpMn1o9bSnAGufIbNd_tcl-aqr6-GE3-wMYavEXcx-D80XcSKUjxgYTYc6KJuS_GQyxAYbO4rwOMPuJIZ87wqHXZ6cn3tfLGQ2HG-upr1sspmhQ', '{\n  \"name\": \"projects/nahatasportsapp/messages/0:1761398731759267%a89bb4daa89bb4da\"\n}\n', '2025-10-25 18:55:31', '2025-10-25 18:55:35', 'active'),
(17, 'Global Update!', 'New event added. Check it out!', 'https://cdn.pixabay.com/photo/2022/09/05/10/10/announcement-7433382_1280.jpg', 'topic_all', '{\n  \"name\": \"projects/nahatasportsapp/messages/5600262121664152016\"\n}\n', '2025-10-30 12:39:14', '2025-10-30 12:39:14', 'sent'),
(18, 'Hello ', 'Nahatasports', NULL, 'topic_all', '{\n  \"name\": \"projects/nahatasportsapp/messages/12100260546844372\"\n}\n', '2025-10-30 12:42:54', '2025-10-30 12:46:32', 'active'),
(19, 'hello1', 'Nahatasports', NULL, 'cSsK5Jb8S2Suv9T-cXwQCN:APA91bHUcpMn1o9bSnAGufIbNd_tcl-aqr6-GE3-wMYavEXcx-D80XcSKUjxgYTYc6KJuS_GQyxAYbO4rwOMPuJIZ87wqHXZ6cn3tfLGQ2HG-upr1sspmhQ', '{\n  \"name\": \"projects/nahatasportsapp/messages/6849750087891903445\"\n}\n', '2025-10-30 12:46:54', '2025-10-30 12:47:14', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `user_id` int(11) NOT NULL,
  `post_image` varchar(256) NOT NULL,
  `date` varchar(256) NOT NULL,
  `published_by` varchar(256) NOT NULL,
  `content` text NOT NULL,
  `inert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`user_id`, `post_image`, `date`, `published_by`, `content`, `inert_timestamp`, `update_timestamp`) VALUES
(3, '1746266482.jpg', '2025-05-14', 'geeta', 'nbyjt', '2025-05-03 10:01:22', '2025-05-03 10:01:22'),
(4, '1746267919.jpg', '2025-05-29', 'solar power', 'jhiuy56', '2025-05-03 10:25:19', '2025-05-03 10:25:19');

-- --------------------------------------------------------

--
-- Table structure for table `privacy_policies`
--

CREATE TABLE `privacy_policies` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `privacy_policies`
--

INSERT INTO `privacy_policies` (`id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 'Privacy Policy', '<div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">PRIVACY POLICY</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">Effective Date: 16/07/2025</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">Nahata Sports Complex values the privacy of its users. This Privacy Policy explains how we collect, use, and protect your information.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">⸻</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">Information We Collect</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Personal data such as name, contact details, and address during bookings or inquiries.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Transaction details for payments and bookings.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Technical information like IP addresses via website analytics.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">⸻</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">How We Use Your Information</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>To process bookings and payments</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>To send updates, schedules, and offers</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>For internal record-keeping and service improvement</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>To comply with legal obligations</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">⸻</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">Sharing of Data</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">We do not sell or trade your data. Data may be shared:</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>With trusted partners solely for processing payments and bookings (e.g. payment gateways, Playo, Khelomore)</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>If required by law, regulation, or legal process</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">⸻</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">Data Security</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">While we take reasonable precautions to secure your data, we cannot guarantee absolute security due to the nature of internet transmissions.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">⸻</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">Your Rights</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>You may request access to, correction of, or deletion of your personal information by writing to nahatasports@gmail.com.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>You can opt out of marketing communications anytime.</div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\"><br></div><div style=\"color: rgb(33, 37, 41); font-family: Poppins;\">This Privacy Policy may be updated periodically. Please review it regularly.</div><p></p>', '2025-07-17 17:34:51', '2025-08-14 03:57:39');

-- --------------------------------------------------------

--
-- Table structure for table `qrs`
--

CREATE TABLE `qrs` (
  `id` int(10) UNSIGNED NOT NULL,
  `links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`links`)),
  `details` text DEFAULT NULL,
  `qr_url` varchar(255) DEFAULT NULL,
  `qr_page_url` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qrs`
--

INSERT INTO `qrs` (`id`, `links`, `details`, `qr_url`, `qr_page_url`, `created_at`) VALUES
(12, '[{\"detail\":\"Google Play Store\",\"url\":\"https:\\/\\/play.google.com\\/store\\/apps\\/details?id=com.nahata_sports_app&pcampaignid=web_share\"},{\"detail\":\"App Store\",\"url\":\"https:\\/\\/www.apple.com\\/in\\/app-store\\/\"},{\"detail\":\"Web\",\"url\":\"https:\\/\\/nahatasports.com\\/\"},{\"detail\":\"Instagram\",\"url\":\"https:\\/\\/www.instagram.com\\/nahatasportscomplex\"}]', 'Nahata Sports', 'https://nahatasports.com/uploads/qr_for_share/qr_12.png', 'https://nahatasports.com/qr/page/12', '2025-09-08 18:28:22');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `role_id` int(11) NOT NULL,
  `role` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `role`, `insert_timestamp`, `update_timestamp`) VALUES
(1, 'admin', '2025-04-26 11:59:15', '2025-04-26 11:59:15');

-- --------------------------------------------------------

--
-- Table structure for table `scanned_passes`
--

CREATE TABLE `scanned_passes` (
  `id` int(11) NOT NULL,
  `qr_code` text NOT NULL,
  `scanned_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scanned_passes`
--

INSERT INTO `scanned_passes` (`id`, `qr_code`, `scanned_at`) VALUES
(1, 'Event: Demo event Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - GROUP OF 5 PASS 12:00:00 - 10:00:00)\nName: Rishabh Nahata\nEmail: nahatarishabh23@gmail.com\nNumber of Passes: 1', '2025-09-25 11:37:40'),
(2, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: swapnil shinde\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 1', '2025-09-25 11:38:05'),
(5, 'Event: Demo event Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (EARLY BIRD GROUP OF 10 12:00:00 - 10:00:00)\nName: swapnil shinde\nEmail: shinde.swapnil006@gmail.com\nNumber of Passes: 1', '2025-09-25 11:41:55'),
(7, 'Event: Demo event Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - GROUP OF 5 PASS 12:00:00 - 10:00:00)\nName: Dnyaneshwari\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 8', '2025-09-25 12:04:46'),
(8, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Girija Jagtap\nEmail: girijamanale8875@gmail.com\nNumber of Passes: 1', '2025-09-25 13:08:40'),
(9, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (KIDS UPTO 12 YRS 18:00:00 - 22:10:00)\nName: Girija Jagtap\nEmail: girijamanale8875@gmail.com\nNumber of Passes: 7', '2025-09-26 19:09:24'),
(10, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - GROUP OF 5 PASS 18:00:00 - 22:10:00)\nName: Amol Wagh \nEmail: amolwagh24062003@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - GROUP OF 5 PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-26 19:13:13'),
(11, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - GROUP OF 5 PASS 18:00:00 - 22:10:00)\nName: Girija Jagtap\nEmail: girijamanale8875@gmail.com\nNumber of Passes: 7', '2025-09-26 19:17:14'),
(12, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Yashwi Kankariya \nEmail: yashwikankariya@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-26 19:24:24'),
(13, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Amol Wagh\nEmail: amolwagh24062003@gmail.com\nNumber of Passes: 4\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-26 20:09:23'),
(14, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Aditi Mehare\nEmail: childayurved@gmail.com\nNumber of Passes: 4\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-26 20:25:13'),
(15, 'Event: 26-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Rajendra Adeppa\nEmail: raj4shanta23@gmail.com\nNumber of Passes: 4\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-26 21:20:39'),
(16, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: supriya ghanvat\nEmail: supriyaghanwat49@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 19:35:27'),
(17, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: sucheta kulkarni\nEmail: suchetak516@gmail.com\nNumber of Passes: 11\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 19:44:40'),
(18, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Pallavi \nEmail: swapnil@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 20:12:59'),
(19, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (KIDS UPTO 12 YRS 18:00:00 - 22:10:00)\nName: Pallavi \nEmail: swapnil@gmail.com\nNumber of Passes: 1\nPass Type: KIDS UPTO 12 YRS\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 20:13:28'),
(20, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (EARLY BIRD GROUP OF 10 18:00:00 - 22:10:00)\nName: Swapnali Gaikwad\nEmail: swapnalig374@gmail.com\nNumber of Passes: 10\nPass Type: EARLY BIRD GROUP OF 10\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 20:22:19'),
(21, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Mayuri Kshirsagar \nEmail: mayuripari26@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 20:29:57'),
(22, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Neha Dandawate\nEmail: ndandawate24@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 20:42:22'),
(23, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (KIDS UPTO 12 YRS 18:00:00 - 22:10:00)\nName: yogendrasingh rajput \nEmail: yogendramungone@gmail.com\nNumber of Passes: 3\nPass Type: KIDS UPTO 12 YRS\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 21:25:36'),
(24, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (EARLY BIRD 1 ADULT 18:00:00 - 22:10:00)\nName: Yogendra Rajput \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 9\nPass Type: EARLY BIRD 1 ADULT\nValid Till: 18:00:00 - 22:10:00', '2025-09-27 21:26:36'),
(25, '5SLpmPtDFvF5TwdTU7fWnbten01SlGOCKk2MWf94ntsQE7gcacTPN1YRUmVOn6So', '2025-09-28 19:03:51'),
(26, 'Event: 01-10-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: manasvi satav \nEmail: manasvisatav07@gmail.com\nNumber of Passes: 3\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 19:09:55'),
(27, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Yash Vardhan Omar\nEmail: yashwardhan30598@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 19:29:54'),
(28, 'Event: 27-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Vaishnavi Misal \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 6\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 19:43:49'),
(29, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: prathamesh pawar \nEmail: prathameshpawar1705@gmail.com\nNumber of Passes: 15\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 19:52:47'),
(30, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Nilesh Daud\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 7\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 19:56:34'),
(31, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: fagun\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 6\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 20:01:25'),
(32, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Akshata Sarnaik\nEmail: akshatasarnaik16@gmail.com\nNumber of Passes: 9\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 20:05:41'),
(33, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: pritam vijaykar\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 10\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 20:11:44'),
(34, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Manjula B\nEmail: manjulabm@gmail.com\nNumber of Passes: 4\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 20:27:19'),
(35, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: taniya tadvi \nEmail: taniya.tadvi2001@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 20:56:14'),
(36, 'Event: 28-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Taniya Tadvi\nEmail: taniya.tadvi2001@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-09-28 20:56:44'),
(37, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: anvisha deshmukh \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 18:40:35'),
(38, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (EARLY BIRD GROUP OF 10 12:00:00 - 10:10:00)\nName: Mukul Sangamkar\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 13\nPass Type: EARLY BIRD GROUP OF 10\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:08:32'),
(39, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - GROUP OF 5 PASS 12:00:00 - 10:10:00)\nName: Gayatri Shelke\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 5\nPass Type: PHASE 1 - GROUP OF 5 PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:09:11'),
(40, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: neha & riya saraf \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:09:50'),
(41, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: mansi more\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 6\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:12:04'),
(42, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: mayuresh jawalkar\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:13:05'),
(43, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: Mahadev Patil\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:19:41'),
(44, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: swara kulkarni \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:25:27'),
(45, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: swaroop kulkarni\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:25:44'),
(46, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: hita bora\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:26:02'),
(47, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: amey darwatkar\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:27:27'),
(48, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: milind joshi \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:28:59'),
(49, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: Jagruti\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:29:05'),
(50, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: mansi more\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:29:19'),
(51, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: veer nagul \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:29:39'),
(52, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: priyanka\nEmail: swapnil@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:40:31'),
(53, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: sidhant mule\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:46:03'),
(54, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: lalit joshi \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 19:58:20'),
(55, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (EARLY BIRD GROUP OF 10 12:00:00 - 10:10:00)\nName: Pratik Devgire\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 13\nPass Type: EARLY BIRD GROUP OF 10\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:00:12'),
(56, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - GROUP OF 5 PASS 12:00:00 - 10:10:00)\nName: artha gujar\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - GROUP OF 5 PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:00:50'),
(57, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: priyanka avhad \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:02:55'),
(58, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - GROUP OF 5 PASS 12:00:00 - 10:10:00)\nName: Akash \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 6\nPass Type: PHASE 1 - GROUP OF 5 PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:07:02'),
(59, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: avantika \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:08:30'),
(60, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: supriya kunal \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:22:07'),
(61, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: nilesh \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 10\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:22:50'),
(62, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: janhavi jadhav \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 4\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:28:47'),
(63, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: prachi bhosle\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 9\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:42:31'),
(64, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (EARLY BIRD GROUP OF 10 12:00:00 - 10:10:00)\nName: poonam lalge \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 10\nPass Type: EARLY BIRD GROUP OF 10\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:44:00'),
(65, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: akshay shelar\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 20:49:08'),
(66, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: sharvari bamne \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 5\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 21:00:40'),
(67, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: swaroop khursale\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-09-30 21:31:34'),
(68, 'Event: 01-10-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: ketan patil\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 3\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-10-01 19:14:16'),
(69, 'Event: 01-10-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: sulakshana mohite\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-10-01 19:33:57'),
(70, 'Event: 01-10-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: sharvari joshi \nEmail: aaditiyamj@gmail.com\nNumber of Passes: 2\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-10-01 20:02:55'),
(71, 'Event: 01-10-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Harshal Rawal\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-10-01 20:19:14'),
(72, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (KIDS UPTO 12 YRS 12:00:00 - 10:10:00)\nName: Vineta gupta\nEmail: swapnil@gmail.com\nNumber of Passes: 3\nPass Type: KIDS UPTO 12 YRS\nValid Till: 12:00:00 - 10:10:00', '2025-10-01 20:26:02'),
(73, 'Event: 30-09-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 12:00:00 - 10:10:00)\nName: Mahadev Patil\nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 1\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 12:00:00 - 10:10:00', '2025-10-01 21:07:44'),
(75, 'Event: 01-10-2025 | Pune’s Grandest Navratri Celebration\nSlot: Raas Rasiya Garba & Dandiya - Season 3 (PHASE 1 - SINGLE PASS 18:00:00 - 22:10:00)\nName: Bhakti \nEmail: dnyaneshwari@gmail.com\nNumber of Passes: 8\nPass Type: PHASE 1 - SINGLE PASS\nValid Till: 18:00:00 - 22:10:00', '2025-11-08 10:30:17'),
(76, 'Booking Confirmation\nName: Alice Smith\nEmail: alice@example.com\nEvent Name: CodeFest 2025\nPass Type: VIP\nNumber of Passes: 3\nSlot: Evening (6:00 PM - 8:00 PM)\nEvent Date: 2025-10-10\nValid Till: (7:00 PM - 8:00 PM)', '2025-11-11 14:24:26'),
(77, 'Visitor Pass\nName: Sunil Bora\nPhone: 9850953509\nPurpose: Nahata Lawns\nDate: 2025-11-07 13:03:10', '2025-11-18 09:49:54');

-- --------------------------------------------------------

--
-- Table structure for table `sports`
--

CREATE TABLE `sports` (
  `id` int(11) NOT NULL,
  `sport_name` varchar(100) DEFAULT NULL,
  `ground` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `allowed_member` int(100) DEFAULT NULL,
  `achivements` varchar(2555) DEFAULT NULL,
  `complex_info` varchar(2555) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sports`
--

INSERT INTO `sports` (`id`, `sport_name`, `ground`, `image`, `allowed_member`, `achivements`, `complex_info`, `created_at`, `updated_at`, `deleted_at`) VALUES
(40, 'Cricket', 'Sinhgad Rd', '1755596879_c35a62c33237e404c89b.png', NULL, '<p><br></p>', '<p><br></p>', '2025-07-22 06:01:04', '2025-08-19 15:17:59', NULL),
(48, 'Basketball', 'Sinhgad Rd', '1755150639_88f12e6bc1819fce38cd.jpg', 0, '', '', '2025-08-14 09:43:21', '2025-10-11 10:54:17', NULL),
(50, 'SKATING', 'Sinhgad Rd', '1755158384_895da9ce51a98b29a6e3.webp', NULL, '', '<p><br></p>', '2025-08-14 13:29:44', '2025-08-14 13:45:40', '2025-08-14 13:45:40'),
(51, 'Skating', 'Sinhgad Rd', '1755166796_30bdda5bfc5803ec8dcf.jpg', NULL, '', '', '2025-08-14 13:47:00', '2025-08-14 15:49:56', NULL),
(52, 'Badminton', 'Sinhgad Rd', NULL, NULL, NULL, NULL, '2025-08-14 13:52:40', '2025-08-14 13:52:50', '2025-08-14 13:52:50'),
(53, 'Karate', 'Sinhgad Rd', '1755165433_2496b55732a9f4abaf88.jpg', NULL, '', '', '2025-08-14 14:00:03', '2025-08-14 15:29:18', NULL),
(54, 'Badminton', 'Sinhgad Rd', '1755165915_6c94f801214ad4bd5cea.jpg', 2, '', '', '2025-08-14 15:35:15', '2025-08-28 12:18:55', NULL),
(55, 'DANCE & ZUMBA', 'Sinhgad Rd', '1755166186_68d9a72f40e8ecd7d413.jpg', NULL, NULL, NULL, '2025-08-14 15:39:46', '2025-08-14 15:48:52', '2025-08-14 15:48:52'),
(56, 'DANCE & ZUMBA', 'Sinhgad Rd', '1755166222_b086827fa5d349d3be71.jpg', NULL, NULL, NULL, '2025-08-14 15:40:22', '2025-08-14 15:49:07', '2025-08-14 15:49:07'),
(57, 'DANCE & ZUMBA', 'Sinhgad Rd', '1755167253_b91f9f3d0178d09ad9d7.webp', NULL, '', '', '2025-08-14 15:57:33', '2025-08-19 10:51:00', NULL),
(59, 'Badminton', 'Gangadham Chowk', '1756368634_b1799f29cb4cc6e52be3.jpg', 2, NULL, NULL, '2025-08-28 13:40:34', '2025-10-25 13:10:13', '2025-08-29 17:51:21');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `sport` varchar(50) DEFAULT NULL,
  `batch` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'assets/images/avatar.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `coach_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('paid','unpaid') DEFAULT 'unpaid',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `paid_date` date DEFAULT NULL,
  `next_due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `admin_status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_fees`
--

INSERT INTO `student_fees` (`id`, `student_id`, `coach_id`, `amount`, `status`, `start_date`, `end_date`, `paid_date`, `next_due_date`, `created_at`, `updated_at`, `admin_status`) VALUES
(4, 117, 122, 111.00, 'paid', NULL, NULL, NULL, '2025-09-26', '2025-08-25 12:33:16', '2025-08-29 18:55:40', 'approved'),
(5, 121, NULL, 12345.00, 'unpaid', NULL, NULL, NULL, '2025-09-29', '2025-08-25 12:34:23', '2025-08-29 12:13:30', 'pending'),
(6, 106, NULL, 11.00, 'paid', NULL, NULL, '2025-08-25', NULL, '2025-08-25 12:38:37', '2025-08-29 17:58:08', 'approved'),
(7, 106, 122, 122.00, 'paid', NULL, NULL, '2025-08-26', '2025-09-26', '2025-08-25 13:27:41', '2025-08-29 16:48:42', 'approved'),
(8, 121, 122, 111.00, 'paid', NULL, NULL, '2025-08-26', '2025-09-26', '2025-08-26 07:37:26', '2025-08-26 15:53:39', 'approved'),
(9, 123, 122, 100.00, 'paid', NULL, NULL, NULL, '2025-09-26', '2025-08-26 12:03:12', '2025-08-26 17:33:33', 'approved'),
(10, 125, 122, 1222.00, 'paid', NULL, NULL, '2025-08-30', '2025-09-30', '2025-08-28 08:14:40', '2025-09-08 12:47:33', 'approved'),
(14, 123, 122, 2000.00, 'paid', '2025-08-28', '2025-10-15', '2025-08-30', '2025-09-30', '2025-08-28 15:42:00', '2025-08-30 10:59:51', 'approved'),
(15, 134, 122, 900.00, 'paid', '2025-08-28', '2025-09-28', '2025-08-28', '2025-09-28', '2025-08-28 16:52:26', '2025-08-29 17:58:13', 'approved'),
(16, 123, NULL, 2000.00, 'unpaid', '2025-08-01', '2025-08-31', NULL, '2025-09-29', '2025-08-29 12:07:20', '2025-08-29 12:07:20', 'pending'),
(17, 123, NULL, 2000.00, 'unpaid', '2025-08-01', '2025-08-31', NULL, '2025-09-29', '2025-08-29 12:07:54', '2025-08-29 12:07:54', 'pending'),
(18, 123, 121, 500.00, 'unpaid', '2025-08-30', '2025-09-30', NULL, '2025-09-29', '2025-08-29 16:01:49', '2025-08-29 16:56:13', 'pending'),
(19, 134, NULL, 5088.00, 'unpaid', '2025-08-30', '2025-09-30', NULL, '2025-09-29', '2025-08-29 18:53:14', '2025-08-29 18:53:14', 'pending'),
(20, 123, NULL, 200.00, 'paid', '2025-08-30', '2025-09-10', '2025-09-23', '2025-10-23', '2025-08-30 16:30:49', '2025-09-23 10:50:32', 'pending'),
(21, 123, NULL, 200.00, 'paid', '2025-08-30', '2025-09-10', '2025-09-23', '2025-10-23', '2025-08-30 16:30:54', '2025-09-23 10:47:38', 'approved'),
(22, 123, NULL, 200.00, 'paid', '2025-08-30', '2025-09-10', '2025-09-01', '2025-10-01', '2025-08-30 16:31:52', '2025-09-08 12:47:08', 'approved'),
(23, 134, NULL, 200.00, 'paid', '2025-08-30', '2025-09-27', '2025-09-01', '2025-10-01', '2025-08-30 16:36:31', '2025-09-08 12:47:19', 'approved'),
(24, 125, 122, 200.00, 'paid', '2025-08-30', '2025-09-27', '2025-09-13', '2025-10-13', '2025-08-30 16:43:01', '2025-09-13 14:37:11', 'approved'),
(25, 106, 122, 600.00, 'paid', '2025-08-30', '2025-09-30', '2025-09-23', '2025-10-23', '2025-08-30 17:03:55', '2025-09-23 10:45:55', 'approved'),
(26, 117, NULL, 200.00, 'paid', '2025-09-23', '2025-09-27', '2025-09-23', '2025-10-23', '2025-09-23 10:52:27', '2025-09-23 11:05:32', 'pending'),
(27, 134, NULL, 100.00, 'paid', '2025-09-23', '2025-09-24', '2025-09-23', '2025-10-23', '2025-09-23 10:52:59', '2025-09-23 11:05:29', 'pending'),
(28, 123, NULL, 900.00, 'paid', '2025-09-23', '2025-09-26', '2025-09-23', '2025-10-23', '2025-09-23 11:05:44', '2025-09-23 11:13:25', 'pending'),
(29, 121, NULL, 600.00, 'unpaid', '2025-09-23', '2025-09-25', NULL, '2025-10-23', '2025-09-23 11:13:43', '2025-09-23 11:13:43', 'pending'),
(30, 117, 245, 500.00, 'paid', '2025-09-23', '2025-09-24', '2025-10-31', '2025-12-01', '2025-09-23 11:20:11', '2025-10-31 20:08:34', 'pending'),
(31, 134, NULL, 600.00, 'unpaid', '2025-09-23', '2025-09-25', NULL, '2025-10-23', '2025-09-23 11:23:44', '2025-09-23 11:23:44', 'pending'),
(32, 125, 245, 900.00, 'paid', '2025-09-23', '2025-09-25', '2025-10-31', '2025-12-01', '2025-09-23 11:35:01', '2025-11-18 15:27:06', 'approved'),
(33, 262, 252, 1000.00, 'paid', '2025-11-03', '2025-11-30', '2025-11-03', '2025-12-03', '2025-11-03 11:27:13', '2025-11-03 11:28:13', 'approved'),
(34, 260, 252, 1200.00, 'paid', '2025-11-01', '2025-11-30', '2025-11-07', '2025-12-07', '2025-11-07 18:16:31', '2025-11-07 18:24:32', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `student_parent_features`
--

CREATE TABLE `student_parent_features` (
  `id` int(11) NOT NULL,
  `feature_text` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_parent_features`
--

INSERT INTO `student_parent_features` (`id`, `feature_text`) VALUES
(3, 'Check fee status'),
(4, 'Download receipts'),
(5, 'Track attendance'),
(6, 'View coach feedback'),
(7, 'Book & Play');

-- --------------------------------------------------------

--
-- Table structure for table `summary_book`
--

CREATE TABLE `summary_book` (
  `user_id` int(11) NOT NULL,
  `slots` varchar(256) NOT NULL,
  `available_date` varchar(256) NOT NULL,
  `total_prise` varchar(256) NOT NULL,
  `booking_data` varchar(256) NOT NULL,
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `inert_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(4, 'Welcome to Nahata Sports Complex. By accessing our premises, booking facilities, or availing of any services, you agree to be bound by the following Terms & Conditions. These policies ensure safety, fairness, and smooth operations for all patrons and staf', '<div><div>Effective Date: 16/07/2025</div><div><br></div><div>Welcome to Nahata Sports Complex. By accessing our premises, booking facilities, or availing of any services, you agree to be bound by the following Terms &amp; Conditions. These policies ensure safety, fairness, and smooth operations for all patrons and staff.</div><div><br></div><div>1. General Rules of Conduct</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Footwear:<span style=\"white-space: pre;\">	</span>All players and users must wear appropriate sports attire and non-marking sports shoes when using any sports courts or facilities. Entry to courts will be denied if proper footwear is not worn, to protect our surfaces from damage.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Noise &amp; Behavior:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Loud shouting, aggressive behavior, or abusive language is strictly prohibited. Users must maintain a respectful atmosphere at all times.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Noise levels must adhere to the permissible limits set by applicable laws, especially under the Noise Abatement Act.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Music or amplified sound systems are strictly prohibited beyond legally permitted noise levels. Nahata Sports Complex reserves the right to halt any event or activity that violates noise regulations without any refund.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Smoking &amp; Prohibited Substances:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Smoking, tobacco chewing, gutkha, pan masala, alcohol consumption, and the use of any illegal or banned substances are strictly prohibited throughout the premises, including parking areas and outdoor spaces.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Pets:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Pets are not permitted on the premises unless explicitly approved in writing for specific events or activities.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Cleanliness &amp; Hygiene:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All users must maintain cleanliness. Littering is strictly prohibited. Trash must be disposed of in the designated bins.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Any group failing to clean up after an event or session will incur additional cleaning charges.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Professional Photography/Videography:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>No professional photography or videography is permitted on the premises for commercial purposes without written authorization from Nahata Sports Complex management.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Personal Belongings:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All valuables and personal belongings brought into the premises are the sole responsibility of the customer. Nahata Sports Complex will not be responsible for any loss, theft, or damage.</div><div><br></div><div>⸻</div><div><br></div><div>2. Damage &amp; Liability</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Customers shall be fully liable for any damage, accidental or intentional, caused to the property, courts, equipment, or any infrastructure of Nahata Sports Complex.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Pickleball Clause:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Any damage in any way to pickleball courts, nets, flooring, paddles, balls, lighting, or surrounding infrastructure shall be the sole responsibility of the customer, who shall pay the full cost of repair or replacement as determined by Nahata Sports Complex management.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Costs for repairs or replacements will be assessed at market rates and are payable immediately upon demand.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Nahata Sports Complex shall not be liable for:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Personal injuries sustained on the premises during any activity.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Loss, theft, or damage of personal belongings.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Disruptions due to power outages, including MSEB shutdowns, beyond our control.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Events affected by weather disturbances, natural calamities, government restrictions, or force majeure circumstances.</div><div><br></div><div>⸻</div><div><br></div><div>3. Bookings &amp; Facility Usage</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>First-Come, First-Served:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All bookings are strictly on a first-come, first-served basis and subject to availability.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>No Cancellations or Rescheduling:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Once a booking is confirmed and payment is made, it is final and non-cancellable. No rescheduling or refunds will be entertained under any circumstances.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Non-Transferable:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Bookings are non-transferable unless explicitly permitted in writing by Nahata Sports Complex management.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Right to Cancel:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Even after payment, Nahata Sports Complex reserves the right to cancel a booking at its sole discretion for operational, safety, or other valid reasons. In such cases, management may offer an alternate slot or compensation at its discretion. Such decisions will be final and binding.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Multiple Bookings:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>In the event of multiple bookings for the same time slot across different platforms, Nahata Sports Complex will allocate slots based on a first-come, first-served basis. Management’s decision shall be final.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Inspection Before Use:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Customers should inspect courts or facilities prior to use. Any issues must be reported immediately. Facilities must be vacated in the same condition as handed over. Any discrepancies or damages will attract fines as per market value.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Events and Holidays:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Nahata Sports Complex reserves the absolute right to host events, tournaments, or private functions and to declare holidays during which certain facilities or services may be unavailable. Such closures will be communicated to members and customers at least one week in advance wherever possible.</div><div><br></div><div>⸻</div><div><br></div><div>4. Coaching Programs</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Trial Sessions:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>No trial sessions will be provided unless explicitly approved by Nahata Sports Complex management and coaching staff.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Non-Refundable and Non-Transferable:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All coaching fees (hourly, monthly, quarterly, or yearly) are strictly non-refundable and non-transferable once paid, under all circumstances, except in rare medical emergencies, subject to management approval and supporting documentation.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Customers are advised to retain payment receipts for any future reference or verification.</div><div><br></div><div>⸻</div><div><br></div><div>5. Events, Tournaments &amp; Camps</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All bookings for events, tournaments, and camps are final and non-refundable.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>No refunds will be given for cancellations, no-shows, or same-day cancellations under any circumstances.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Clients are responsible for securing all statutory permissions (police, sound, excise, etc.) for any events held at Nahata Sports Complex. Failure to provide necessary permissions may result in cancellation or postponement of the event without refund.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Clients must ensure that no child labor (below 18 years) is employed during their events.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Caterers and decorators engaged by clients must maintain hygiene and cleanliness standards. Non-compliance may lead to additional cleaning charges or penalties.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Caterers are responsible for removing all leftover materials and garbage from the premises after the event.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Parking and traffic management must be handled responsibly to avoid inconvenience to the neighborhood. Valet services are available upon prior request and subject to availability.</div><div><br></div><div>⸻</div><div><br></div><div>6. Refunds &amp; Compensation</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Strict No Refund Policy:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Nahata Sports Complex maintains a strict no refund policy. Payments made for:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Facility bookings</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Coaching programs</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Events, tournaments, or camps</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Any services or bookings</div><div>are strictly non-refundable under all circumstances.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Exceptions:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>In rare instances where Nahata Sports Complex cancels a booking due to operational reasons (e.g., double booking, facility maintenance), the management may choose to offer either:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>An alternative slot of equal value</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Compensation at its discretion</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>The decision of Nahata Sports Complex management regarding refunds or compensation shall be final and binding.</div><div><br></div><div>⸻</div><div><br></div><div>7. Offers &amp; Promotions</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All offers, schemes, promotions, and discounts announced by Nahata Sports Complex are:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Subject to availability</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Time-bound unless explicitly mentioned otherwise</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Revocable, modifiable, or withdrawable at the sole discretion of management without prior notice</div><div><br></div><div>⸻</div><div><br></div><div>8. Payment Policy</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Advance Payment Required:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All bookings and services require full advance payment for confirmation. No services shall be rendered without complete payment.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Modes of Payment:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Online payment gateways</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>UPI apps</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Debit/Credit cards</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Cash (where applicable)</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Taxes:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Prices mentioned on the website or in communications are exclusive of applicable taxes unless specifically stated otherwise. Taxes will be charged as per prevailing government laws.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Outstanding Dues:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>All additional charges for extra services, damages, or extended time usage must be paid immediately. Management reserves the right to halt ongoing services or deny future bookings until dues are cleared.</div><div><br></div><div>⸻</div><div><br></div><div>9. Management’s Rights</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Nahata Sports Complex reserves the absolute right to:</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Modify services, pricing, schedules, terms, and policies at its discretion without prior notice.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Deny entry or services to any individual violating the terms and conditions.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Host events, tournaments, or private functions, and to declare holidays during which certain facilities may remain closed. Such closures will be communicated to members at least one week in advance wherever possible.</div><div><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Make final decisions on all operational, legal, or financial disputes arising under these terms.</div><div><br style=\"color: rgb(33, 37, 41); font-family: Poppins;\"></div></div>', '2025-07-18 10:17:29', '2025-08-14 09:29:38');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tournament`
--

CREATE TABLE `tournament` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tournament`
--

INSERT INTO `tournament` (`id`, `image`, `title`, `content`, `created_at`, `updated_at`) VALUES
(9, 'uploads/tournament/1758467910_29568fd822eb32ae97e9.jpg', '26-09-2025 | Pune’s Grandest Navratri Celebration', '<p><b>About The Event</b></p><p>Pune’s Grandest Navratri Celebration – Five Nights of Dance, Music &amp; Magic. Experience &amp; Celebrate Navratri Like Never Before!</p><p>This Navratri, step into the world of Raas Rasiya Garba 2024 at Nahata Lawns. With breathtaking décor, electrifying live performances, choreographer-led Garba circles, thrilling competitions and, a special end-of-night jam, every evening is designed to create unforgettable memories for you and your loved ones.<br><br></p><p><b>This Year’s Attractions<br></b></p><p>🌸 Spectacular Navratri Décor – Immerse yourself in dazzling festive themes crafted specially for the season.</p><p>🎤 Finale Jam Session – Every evening closes with a Finale Jam Session ~ all known songs, full of love, energy, and memories. Sing your heart out to medleys and all-time favorites in a collective vibe you’ll never forget.</p><p>🎶 Live Singer Performances Dance to authentic Garba tunes and high-energy festive hits performed live every evening.</p><p>💃 Choreographer-led Garba – Professional instructors guiding circles so everyone can join in with confidence and fun.</p><p>🏆 Exciting Competitions – Prizes for Best Dancer, Best Dressed, Group Performances, and digital categories like Best Reel &amp; Best Story with Cash prizes &amp; Amazon vouchers.<br></p><p>🔥 Cold Pyros , Special Effects &amp; Food Stalls (Paid)</p><p>Magical moments that make the dance floor come alive.Relish festive delicacies and quick bites while celebrating.<br><br></p><p>A Special Highlight – 2nd October (Dussehra Evening)<br></p><p>✨ A one-of-a-kind experience you cannot miss! ✨<br><br></p><p>On the evening of Dussehra (2nd October), we celebrate in style with:</p><p><span style=\"white-space: normal;\"><span style=\"white-space:pre\">	</span>•<span style=\"white-space:pre\">	</span>Sufi Night Qawwali indoors – A soulful performance celebrating friendship, love, and life.</span></p><p><span style=\"white-space: normal;\"><span style=\"white-space:pre\">	</span>•<span style=\"white-space:pre\">	</span>Traditional Garba outdoors – High-energy Garba circles under the open sky.</span></p><p><span style=\"white-space: normal;\"><span style=\"white-space:pre\">	</span>•<span style=\"white-space:pre\">	</span>Sufi Jam Finale – A magical collective jam to close the night, where voices merge and memories are made forever.</span></p><p><br></p><p>✨ Join us on 26th, 27th, 28th September &amp; 1st, 2nd October at Nahata Lawns, Sinhagad Road for Pune’s most vibrant Navratri Garba celebration – where every night brings something new, and Dussehra night brings something truly magical.</p>', '2025-09-21 19:16:57', '2025-09-22 19:10:14'),
(10, 'uploads/tournament/1758467931_d517aff87d03d366ed1a.jpg', '27-09-2025 | Pune’s Grandest Navratri Celebration', '<p><span style=\"font-weight: bolder;\">About The Event</span></p><p>Pune’s Grandest Navratri Celebration – Five Nights of Dance, Music &amp; Magic. Experience &amp; Celebrate Navratri Like Never Before!</p><p>This Navratri, step into the world of Raas Rasiya Garba 2024 at Nahata Lawns. With breathtaking décor, electrifying live performances, choreographer-led Garba circles, thrilling competitions and, a special end-of-night jam, every evening is designed to create unforgettable memories for you and your loved ones.<br><br></p><p><span style=\"font-weight: bolder;\">This Year’s Attractions<br></span></p><p>🌸 Spectacular Navratri Décor – Immerse yourself in dazzling festive themes crafted specially for the season.</p><p>🎤 Finale Jam Session – Every evening closes with a Finale Jam Session ~ all known songs, full of love, energy, and memories. Sing your heart out to medleys and all-time favorites in a collective vibe you’ll never forget.</p><p>🎶 Live Singer Performances Dance to authentic Garba tunes and high-energy festive hits performed live every evening.</p><p>💃 Choreographer-led Garba – Professional instructors guiding circles so everyone can join in with confidence and fun.</p><p>🏆 Exciting Competitions – Prizes for Best Dancer, Best Dressed, Group Performances, and digital categories like Best Reel &amp; Best Story with Cash prizes &amp; Amazon vouchers.<br></p><p>🔥 Cold Pyros , Special Effects &amp; Food Stalls (Paid)</p><p>Magical moments that make the dance floor come alive.Relish festive delicacies and quick bites while celebrating.<br><br></p><p>A Special Highlight – 2nd October (Dussehra Evening)<br></p><p>✨ A one-of-a-kind experience you cannot miss! ✨<br><br></p><p>On the evening of Dussehra (2nd October), we celebrate in style with:</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Night Qawwali indoors – A soulful performance celebrating friendship, love, and life.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Traditional Garba outdoors – High-energy Garba circles under the open sky.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Jam Finale – A magical collective jam to close the night, where voices merge and memories are made forever.</p><p><br></p><p>✨ Join us on 26th, 27th, 28th September &amp; 1st, 2nd October at Nahata Lawns, Sinhagad Road for Pune’s most vibrant Navratri Garba celebration – where every night brings something new, and Dussehra night brings something truly magical.</p>', '2025-09-21 19:34:32', '2025-09-22 15:03:12'),
(11, 'uploads/tournament/1758467942_4afe98e0bd5be63b2bb2.jpg', '28-09-2025 | Pune’s Grandest Navratri Celebration', '<p><span style=\"font-weight: bolder;\">About The Event</span></p><p>Pune’s Grandest Navratri Celebration – Five Nights of Dance, Music &amp; Magic. Experience &amp; Celebrate Navratri Like Never Before!</p><p>This Navratri, step into the world of Raas Rasiya Garba 2024 at Nahata Lawns. With breathtaking décor, electrifying live performances, choreographer-led Garba circles, thrilling competitions and, a special end-of-night jam, every evening is designed to create unforgettable memories for you and your loved ones.<br><br></p><p><span style=\"font-weight: bolder;\">This Year’s Attractions<br></span></p><p>🌸 Spectacular Navratri Décor – Immerse yourself in dazzling festive themes crafted specially for the season.</p><p>🎤 Finale Jam Session – Every evening closes with a Finale Jam Session ~ all known songs, full of love, energy, and memories. Sing your heart out to medleys and all-time favorites in a collective vibe you’ll never forget.</p><p>🎶 Live Singer Performances Dance to authentic Garba tunes and high-energy festive hits performed live every evening.</p><p>💃 Choreographer-led Garba – Professional instructors guiding circles so everyone can join in with confidence and fun.</p><p>🏆 Exciting Competitions – Prizes for Best Dancer, Best Dressed, Group Performances, and digital categories like Best Reel &amp; Best Story with Cash prizes &amp; Amazon vouchers.<br></p><p>🔥 Cold Pyros , Special Effects &amp; Food Stalls (Paid)</p><p>Magical moments that make the dance floor come alive.Relish festive delicacies and quick bites while celebrating.<br><br></p><p>A Special Highlight – 2nd October (Dussehra Evening)<br></p><p>✨ A one-of-a-kind experience you cannot miss! ✨<br><br></p><p>On the evening of Dussehra (2nd October), we celebrate in style with:</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Night Qawwali indoors – A soulful performance celebrating friendship, love, and life.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Traditional Garba outdoors – High-energy Garba circles under the open sky.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Jam Finale – A magical collective jam to close the night, where voices merge and memories are made forever.</p><p><br></p><p>✨ Join us on 26th, 27th, 28th September &amp; 1st, 2nd October at Nahata Lawns, Sinhagad Road for Pune’s most vibrant Navratri Garba celebration – where every night brings something new, and Dussehra night brings something truly magical.</p>', '2025-09-21 19:50:34', '2025-09-22 19:11:19'),
(12, 'uploads/tournament/1758467966_05031fac473de6c181cb.jpg', '01-10-2025 | Pune’s Grandest Navratri Celebration', '<p><span style=\"font-weight: bolder;\">About The Event</span></p><p>Pune’s Grandest Navratri Celebration – Five Nights of Dance, Music &amp; Magic. Experience &amp; Celebrate Navratri Like Never Before!</p><p>This Navratri, step into the world of Raas Rasiya Garba 2024 at Nahata Lawns. With breathtaking décor, electrifying live performances, choreographer-led Garba circles, thrilling competitions and, a special end-of-night jam, every evening is designed to create unforgettable memories for you and your loved ones.<br><br></p><p><span style=\"font-weight: bolder;\">This Year’s Attractions<br></span></p><p>🌸 Spectacular Navratri Décor – Immerse yourself in dazzling festive themes crafted specially for the season.</p><p>🎤 Finale Jam Session – Every evening closes with a Finale Jam Session ~ all known songs, full of love, energy, and memories. Sing your heart out to medleys and all-time favorites in a collective vibe you’ll never forget.</p><p>🎶 Live Singer Performances Dance to authentic Garba tunes and high-energy festive hits performed live every evening.</p><p>💃 Choreographer-led Garba – Professional instructors guiding circles so everyone can join in with confidence and fun.</p><p>🏆 Exciting Competitions – Prizes for Best Dancer, Best Dressed, Group Performances, and digital categories like Best Reel &amp; Best Story with Cash prizes &amp; Amazon vouchers.<br></p><p>🔥 Cold Pyros , Special Effects &amp; Food Stalls (Paid)</p><p>Magical moments that make the dance floor come alive.Relish festive delicacies and quick bites while celebrating.<br><br></p><p>A Special Highlight – 2nd October (Dussehra Evening)<br></p><p>✨ A one-of-a-kind experience you cannot miss! ✨<br><br></p><p>On the evening of Dussehra (2nd October), we celebrate in style with:</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Night Qawwali indoors – A soulful performance celebrating friendship, love, and life.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Traditional Garba outdoors – High-energy Garba circles under the open sky.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Jam Finale – A magical collective jam to close the night, where voices merge and memories are made forever.</p><p><br></p><p>✨ Join us on 26th, 27th, 28th September &amp; 1st, 2nd October at Nahata Lawns, Sinhagad Road for Pune’s most vibrant Navratri Garba celebration – where every night brings something new, and Dussehra night brings something truly magical.</p>', '2025-09-21 20:28:07', '2025-09-22 19:12:10'),
(13, 'uploads/tournament/1758778013_72458ada665c01f3e3df.jpg', '30-09-2025 | Pune’s Grandest Navratri Celebration', '<p><span style=\"font-weight: bolder;\">About The Event</span></p><p>Pune’s Grandest Navratri Celebration – Five Nights of Dance, Music &amp; Magic. Experience &amp; Celebrate Navratri Like Never Before!</p><p>This Navratri, step into the world of Raas Rasiya Garba 2024 at Nahata Lawns. With breathtaking décor, electrifying live performances, choreographer-led Garba circles, thrilling competitions and, a special end-of-night jam, every evening is designed to create unforgettable memories for you and your loved ones.<br><br></p><p><span style=\"font-weight: bolder;\">This Year’s Attractions<br></span></p><p>🌸 Spectacular Navratri Décor – Immerse yourself in dazzling festive themes crafted specially for the season.</p><p>🎤 Finale Jam Session – Every evening closes with a Finale Jam Session ~ all known songs, full of love, energy, and memories. Sing your heart out to medleys and all-time favorites in a collective vibe you’ll never forget.</p><p>🎶 Live Singer Performances Dance to authentic Garba tunes and high-energy festive hits performed live every evening.</p><p>💃 Choreographer-led Garba – Professional instructors guiding circles so everyone can join in with confidence and fun.</p><p>🏆 Exciting Competitions – Prizes for Best Dancer, Best Dressed, Group Performances, and digital categories like Best Reel &amp; Best Story with Cash prizes &amp; Amazon vouchers.<br></p><p>🔥 Cold Pyros , Special Effects &amp; Food Stalls (Paid)</p><p>Magical moments that make the dance floor come alive.Relish festive delicacies and quick bites while celebrating.<br><br></p><p>A Special Highlight – 2nd October (Dussehra Evening)<br></p><p>✨ A one-of-a-kind experience you cannot miss! ✨<br><br></p><p>On the evening of Dussehra (2nd October), we celebrate in style with:</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Night Qawwali indoors – A soulful performance celebrating friendship, love, and life.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Traditional Garba outdoors – High-energy Garba circles under the open sky.</p><p><span style=\"white-space: pre;\">	</span>•<span style=\"white-space: pre;\">	</span>Sufi Jam Finale – A magical collective jam to close the night, where voices merge and memories are made forever.</p><p><br></p><p>✨ Join us on 26th, 27th, 28th September &amp; 1st, 2nd October at Nahata Lawns, Sinhagad Road for Pune’s most vibrant Navratri Garba celebration – where every night brings something new, and Dussehra night brings something truly magical.</p>', '2025-09-25 10:56:53', '2025-09-29 15:22:32');

-- --------------------------------------------------------

--
-- Table structure for table `tournament_slots`
--

CREATE TABLE `tournament_slots` (
  `id` int(11) NOT NULL,
  `tournament_id` int(11) NOT NULL,
  `slot_name` varchar(100) NOT NULL,
  `pass_date` date DEFAULT NULL,
  `pass_price` int(11) DEFAULT NULL,
  `pass_type` varchar(255) DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tournament_slots`
--

INSERT INTO `tournament_slots` (`id`, `tournament_id`, `slot_name`, `pass_date`, `pass_price`, `pass_type`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(170, 10, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-27', 399, 'PHASE 1 - SINGLE PASS', '18:00:00', '22:10:00', '2025-09-22 09:33:12', '2025-09-22 09:33:12'),
(171, 10, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-27', 49, 'KIDS UPTO 12 YRS', '18:00:00', '22:10:00', '2025-09-22 09:33:12', '2025-09-22 09:33:12'),
(172, 10, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-27', 199, 'EARLY BIRD 1 ADULT', '18:00:00', '22:10:00', '2025-09-22 09:33:12', '2025-09-22 09:33:12'),
(173, 10, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-27', 1999, 'EARLY BIRD GROUP OF 10', '18:00:00', '22:10:00', '2025-09-22 09:33:12', '2025-09-22 09:33:12'),
(174, 10, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-27', 1699, 'PHASE 1 - GROUP OF 5 PASS', '18:00:00', '22:10:00', '2025-09-22 09:33:12', '2025-09-22 09:33:12'),
(175, 9, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-26', 399, 'PHASE 1 - SINGLE PASS', '18:00:00', '22:10:00', '2025-09-22 13:40:14', '2025-09-22 13:40:14'),
(176, 9, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-26', 49, 'KIDS UPTO 12 YRS', '18:00:00', '22:10:00', '2025-09-22 13:40:14', '2025-09-22 13:40:14'),
(177, 9, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-26', 199, 'EARLY BIRD 1 ADULT', '18:00:00', '22:10:00', '2025-09-22 13:40:14', '2025-09-22 13:40:14'),
(178, 9, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-26', 1999, 'EARLY BIRD GROUP OF 10', '18:00:00', '22:10:00', '2025-09-22 13:40:14', '2025-09-22 13:40:14'),
(179, 9, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-26', 1699, 'PHASE 1 - GROUP OF 5 PASS', '18:00:00', '22:10:00', '2025-09-22 13:40:14', '2025-09-22 13:40:14'),
(180, 11, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-28', 399, 'PHASE 1 - SINGLE PASS', '18:00:00', '22:10:00', '2025-09-22 13:41:19', '2025-09-22 13:41:19'),
(181, 11, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-28', 49, 'KIDS UPTO 12 YRS', '18:00:00', '22:10:00', '2025-09-22 13:41:19', '2025-09-22 13:41:19'),
(182, 11, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-28', 199, 'EARLY BIRD 1 ADULT', '18:00:00', '22:10:00', '2025-09-22 13:41:19', '2025-09-22 13:41:19'),
(183, 11, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-28', 1999, 'EARLY BIRD GROUP OF 10', '18:00:00', '22:10:00', '2025-09-22 13:41:19', '2025-09-22 13:41:19'),
(184, 11, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-28', 1699, 'PHASE 1 - GROUP OF 5 PASS', '18:00:00', '22:10:00', '2025-09-22 13:41:19', '2025-09-22 13:41:19'),
(185, 12, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-10-01', 399, 'PHASE 1 - SINGLE PASS', '18:00:00', '22:10:00', '2025-09-22 13:42:10', '2025-09-22 13:42:10'),
(186, 12, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-10-01', 49, 'KIDS UPTO 12 YRS', '18:00:00', '22:10:00', '2025-09-22 13:42:10', '2025-09-22 13:42:10'),
(187, 12, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-10-01', 199, 'EARLY BIRD 1 ADULT', '18:00:00', '22:10:00', '2025-09-22 13:42:10', '2025-09-22 13:42:10'),
(188, 12, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-10-01', 1999, 'EARLY BIRD GROUP OF 10', '18:00:00', '22:10:00', '2025-09-22 13:42:10', '2025-09-22 13:42:10'),
(189, 12, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-10-01', 1699, 'PHASE 1 - GROUP OF 5 PASS', '18:00:00', '22:10:00', '2025-09-22 13:42:10', '2025-09-22 13:42:10'),
(200, 13, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-30', 399, 'PHASE 1 - SINGLE PASS', '12:00:00', '10:10:00', '2025-09-29 09:52:32', '2025-09-29 09:52:32'),
(201, 13, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-30', 49, 'KIDS UPTO 12 YRS', '12:00:00', '10:10:00', '2025-09-29 09:52:32', '2025-09-29 09:52:32'),
(202, 13, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-30', 199, 'EARLY BIRD 1 ADULT', '12:00:00', '10:10:00', '2025-09-29 09:52:32', '2025-09-29 09:52:32'),
(203, 13, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-30', 1999, 'EARLY BIRD GROUP OF 10', '12:00:00', '10:10:00', '2025-09-29 09:52:32', '2025-09-29 09:52:32'),
(204, 13, 'Raas Rasiya Garba & Dandiya - Season 3', '2025-09-30', 1699, 'PHASE 1 - GROUP OF 5 PASS', '12:00:00', '10:10:00', '2025-09-29 09:52:32', '2025-09-29 09:52:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `blood_group` enum('A+','A-','B+','B-','AB+','AB-','O+','O-','A','B','AB','O') DEFAULT NULL,
  `student_photo` varchar(255) DEFAULT NULL,
  `id_card` varchar(50) DEFAULT NULL,
  `parent_contact` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 0,
  `passcode` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `coach_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `google_photo` varchar(255) DEFAULT NULL,
  `reset_otp` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `dob`, `gender`, `blood_group`, `student_photo`, `id_card`, `parent_contact`, `email`, `password`, `status`, `passcode`, `role`, `coach_id`, `created_at`, `updated_at`, `deleted_at`, `google_photo`, `reset_otp`, `otp_expiry`) VALUES
(74, 'Shekhar', '99229 22833', NULL, NULL, NULL, NULL, NULL, NULL, '', '$2y$10$xLDC1dKNIzGHP5aR1OQUTurr0NUi55w/elK.Nan90pj6737jzFbsG', 0, NULL, 'coach', NULL, '2025-08-14 11:00:46', '2025-10-12 11:07:29', NULL, NULL, NULL, NULL),
(100, 'KAUSHAL JAISWAR (CKC PUNE INSTRUCTOR)', '93077 56458', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$iusqA2ScYjnSur32TWRdreUSaSZlT5xFISB.o6OYEhVxKSqFikgLm', 0, NULL, 'coach', NULL, '2025-08-14 13:45:25', '2025-08-14 13:45:25', NULL, NULL, NULL, NULL),
(101, 'Samruddhi', '72495 22883', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$nE2guh30bKuFr0cNYLQu7OIFaw9oS.0eSUGRhJWfcQDqc3ghE1kr.', 0, NULL, 'coach', NULL, '2025-08-14 15:47:09', '2025-08-14 15:47:09', NULL, NULL, NULL, NULL),
(102, 'Sudhanshu’s Badminton Academy ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$6lIbgl0en.IjLzQ8AB./CeIA6l4jV6ix1K4VQuwejAM147jZauYQi', 0, NULL, 'coach', NULL, '2025-08-14 15:53:21', '2025-08-14 11:26:34', NULL, NULL, NULL, NULL),
(103, 'Padukone Badminton Academy', '099871 91226', NULL, NULL, NULL, NULL, NULL, NULL, 'padukone@gmail.com', '$2y$10$Vb4aJS0IdPx9doX5SFDWy.5Kqf2gFhpNpXxC3uoQWN589Unu0iuh6', 0, NULL, 'coach', NULL, '2025-08-14 15:56:34', '2025-10-12 11:15:45', NULL, NULL, NULL, NULL),
(105, 'admin', '7774820476', NULL, NULL, NULL, '1762580024_cb85572de80bd84f2560.jpeg', NULL, NULL, 'admin@gmail.com', '$2y$10$bmthuFIRVeANKMgpD3ks1u02u4fNq.8uODdmOojPdGJVHQi.PTuAu', 0, NULL, 'admin', NULL, '2025-08-14 16:49:12', '2025-11-08 11:04:12', NULL, NULL, NULL, NULL),
(117, 'Swanandi Kholkute', '8208298762', NULL, NULL, NULL, NULL, NULL, NULL, 'swanandikholkute2@gmail.com', '$2y$10$U9tJtwLvp/qgsEm7uoExDuRod06P8CY.vvX2WLOg6ZZy3BG1jExNm', 0, NULL, 'user', NULL, '2025-08-20 22:14:21', '2025-08-20 22:14:21', NULL, NULL, NULL, NULL),
(118, 'Prince', '7777777777', NULL, NULL, NULL, NULL, NULL, NULL, 'admin12@gmail.com', '$2y$10$i4Et5TBB5JPPTHzdp9rKmOM8D6gqqVtopCjVIu4bMQ1PWoC9SaKpi', 0, NULL, 'user', NULL, '2025-08-22 12:02:50', '2025-08-22 12:02:50', NULL, NULL, NULL, NULL),
(121, 'sachin k', '9370098337', NULL, NULL, NULL, NULL, NULL, NULL, 'sachink@gmail.com', '$2y$10$gMUJ9EulE9Nr3Fe2p4cpUu5.b1TB8thXMV2jvVXC9J4asMGu20t4u', 0, '216', 'user', NULL, '2025-08-25 13:48:26', '2025-09-22 17:52:09', NULL, NULL, NULL, NULL),
(122, 'Coach', '7774820476', NULL, NULL, NULL, NULL, NULL, NULL, 'coach@gmail.com', '$2y$10$cAb7WAFbcQXgYHwz4fx78uhAfMKQD9et4Egg70h1dd1l4vYamKus.', 0, NULL, 'coach', NULL, '2025-08-14 16:49:12', '2025-08-26 07:42:48', NULL, NULL, NULL, NULL),
(123, 'Harshada', '6466454664', NULL, NULL, NULL, NULL, NULL, NULL, 'liya@gmail.com', '$2y$10$P4vz2/K2IIaOgEmQXVTzb.EKwjHIMFkAtuJRHFg2YYyu.WYxLcQYi', 0, NULL, 'user', NULL, '2025-08-26 10:35:49', '2025-08-26 10:35:49', NULL, NULL, NULL, NULL),
(124, 'nahata sports', '7774820475', NULL, NULL, NULL, NULL, NULL, NULL, 'nahatasports@gmail.com', '$2y$10$zaTR6/UmaRJnrxs32UsVsO7KMvxxEA8Ujt5Q/0wKDTbzJR0uMp/Ji', 0, '121', 'user', NULL, '2025-08-26 10:48:08', '2025-09-12 19:20:28', NULL, NULL, NULL, NULL),
(125, 'niya', '8563154875', NULL, NULL, NULL, NULL, NULL, NULL, 'niya@gmail.com', '$2y$10$yDMdHrDdeezo7QK7Nn9o0.5GaqnOkRu/7FDhk8OPbD5Z1U25tjtt.', 0, NULL, 'user', NULL, '2025-08-26 15:10:55', '2025-08-26 15:10:55', NULL, NULL, NULL, NULL),
(127, 'cAlkkFhtStzRMls', '6284158629', NULL, NULL, NULL, NULL, NULL, NULL, 'usudemaluvub49@gmail.com', '$2y$10$ZDLFmaQocOsuA2MCpmsTLO4CXfI0hIrjHZSbBBvnogvL0yMm6FHCS', 0, NULL, 'user', NULL, '2025-08-27 19:29:27', '2025-08-27 19:29:27', NULL, NULL, NULL, NULL),
(128, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$R.1JVp7W7kQ9JwmAAbH.lO1HFGYG/MePrBKTd2.SSTkpBLaOuJj8O', 0, NULL, 'user', NULL, '2025-08-27 19:29:31', '2025-08-27 19:29:31', NULL, NULL, NULL, NULL),
(133, 'Prisha', '9307756458', '2025-08-25', 'Female', 'A+', '1756377224_fa834dbe483211cf6fd0.webp', 'STD000001', '8676565656', 'student@gmail.com', '$2y$10$DB/qoLoi9M3lA6EbEOvjWuArCwj6yFn8yNO0HTL9ngrs096QUHAxW', 0, NULL, 'user', NULL, '2025-08-28 16:03:44', '2025-08-28 10:35:12', NULL, NULL, NULL, NULL),
(135, 'Rahul Sharma', '9876543210', '2003-07-15', 'Male', 'B+', 'https://yourdomain.com/public/uploads/students/sample.jpg', 'STD0003', '9123456789', 'rahul.sharma@example.com', '$2y$10$Zw/808ZviDwYi2Hp044cSuBUR7F2glGDDFUE1Vc6/cnLIYgiIc9RK', 0, NULL, 'user', NULL, '2025-08-29 10:36:32', '2025-08-29 10:36:32', NULL, NULL, NULL, NULL),
(136, 'ola', '2323232323', '0000-00-00', 'Male', 'A+', 'https://yourdomain.com/public/uploads/students/scaled_1000291035.jpg', 'STD0004', '4545454545', 'ola@gmail.com', '$2y$10$L.quD.GMyFzE7D0liHSYLeQ6KVhXZbEkdKx/lI2Ji652l0tJvfW1a', 0, NULL, 'user', NULL, '2025-08-29 10:57:59', '2025-08-29 10:57:59', NULL, NULL, NULL, NULL),
(138, 'jkl', '123456789', '0000-00-00', 'Male', 'A+', 'student_68b13d045c94c2.28150756.png', 'STD0005', '9876654321', 'jkl@gmail.com', '$2y$10$AWUNwYw5IxIxip.WOnZJLuF3GtJj3UsTpPrlpnqoKtNhuJSpNrI5y', 0, NULL, 'user', NULL, '2025-08-29 11:09:16', '2025-08-29 11:09:16', NULL, NULL, NULL, NULL),
(139, 'abc', '123456789', '0000-00-00', 'Male', 'A+', 'student_68b13d7d635ba5.71632873.png', 'STD0006', '987654321', 'abc@gmail.com', '$2y$10$owlcZX4u5N81TLhgBnPjwuAOiAXg/ZJ5hxNhb3Fb3PYyYgBglatEe', 0, NULL, 'user', NULL, '2025-08-29 11:11:17', '2025-08-29 11:11:17', NULL, NULL, NULL, NULL),
(140, 'pqr', '123456789', '0000-00-00', 'Male', 'A+', 'student_68b13dd9d13473.26793196.png', 'STD0007', '9876543321', 'pqr@gmail.com', '$2y$10$e.9Kc6Bn0cC1vKdazJf0O.E8uzC5u/Ox6kCtGdyXKxBd/xOl2zMji', 0, NULL, 'user', NULL, '2025-08-29 11:12:49', '2025-08-29 11:12:49', NULL, NULL, NULL, NULL),
(141, 'user', '9823091217', '0000-00-00', 'Male', 'B+', 'student_68b14641990077.04431669.png', 'STD0008', '9923115579', 'user@gmail.com', '$2y$10$wtb72L1hJ6cY3ziuH2/JZe/oqwWUa.BVbZhZ8xxlrurVDBFXje26K', 0, NULL, 'user', NULL, '2025-08-29 11:48:41', '2025-08-29 11:48:41', NULL, NULL, NULL, NULL),
(142, 'user2', '9562583698', '0000-00-00', 'Male', 'A-', 'student_68b1479e133a10.19086682.png', 'STD0009', '9856985698', 'user2@gmail.com', '$2y$10$s4u0NjnP7uF3zA1otNAO8ulhy0pkUP0WeM0tW9y/wSqxsmZMVdicW', 0, NULL, 'user', NULL, '2025-08-29 11:54:30', '2025-08-29 11:54:30', NULL, NULL, NULL, NULL),
(143, 'user3', '7845784578', '0000-00-00', 'Male', 'B+', 'student_68b148dc2bbda9.19880477.png', 'STD0010', '9856985698', 'user3@gmail.com', '$2y$10$IOGO5opWuo.D8I1cmgBMaeXzcUEL19AUuGcXRZC1GZs0vIsUGHg3y', 0, NULL, 'user', NULL, '2025-08-29 11:59:48', '2025-08-29 11:59:48', NULL, NULL, NULL, NULL),
(144, 'Riya Sharma', '9876543210', '0000-00-00', 'Male', 'O+', 'student_144_1762850655.png', 'STD0011', '9623962396', 'riya_new@example.com', '$2y$10$xBXZqUdkMQpyjW2uH8C43OWU/qFYnOw2DKwSUz6ToV9sTUvBV.qC6', 0, NULL, 'user', NULL, '2025-08-29 12:09:35', '2025-11-11 14:14:15', NULL, NULL, NULL, NULL),
(145, 'abcd', '8956231474', '0000-00-00', 'Female', 'O+', 'student_68b16a3cb37811.55152930.png', 'STD0012', '2314567895', 'abcd@gmail.com', '$2y$10$gE.8GvnFBStNPEDg3a/BRux0PhCpe7G1t29/9ARs9HfXSU6h8vyR2', 0, NULL, 'user', NULL, '2025-08-29 14:22:12', '2025-08-29 14:22:12', NULL, NULL, NULL, NULL),
(146, 'sdsd', '9860486033', NULL, NULL, NULL, NULL, NULL, NULL, 'admin123@gmail.com', '$2y$10$8UZcEcUkdGg/34IMCaLMcOohmFtuwL6Gs7ipCBZKbeM68Q2EEDYwO', 0, NULL, 'coach', NULL, '2025-08-29 17:21:35', '2025-08-29 17:21:35', NULL, NULL, NULL, NULL),
(148, 'Prince', '9860486033', NULL, NULL, NULL, NULL, NULL, NULL, 'harshada.anantkamalstudios@gmail.com', '$2y$10$HAQqlcl2xukSiCQ9t1piLeU3HgwgU97UxdlMt.39J.FxVVUQsmHN2', 0, NULL, 'coach', NULL, '2025-08-29 17:35:26', '2025-08-29 17:35:26', NULL, NULL, NULL, NULL),
(149, 'user8', '9898989898', '0000-00-00', 'Female', 'AB-', 'student_68b29fd9da20f2.29535239.png', 'STD0001', '5656565656', 'user8@gmail.com', '$2y$10$f7.wKsPC429z8Gsr0X8P.e.N9XZ/Se5W2uRT/NsAoMxWJ8LWwA17q', 0, NULL, 'user', NULL, '2025-08-30 12:23:13', '2025-08-30 12:23:13', NULL, NULL, NULL, NULL),
(150, 'lina', '3698521472', '0000-00-00', 'Female', 'AB-', 'student_68b2a0580daec4.28103403.png', 'STD0002', '1478523691', 'lina@gmail.com', '$2y$10$6TD7y3e6VZGm.Xo3hf.oUeKB8Bo.rIf56m.Ny7kzANaD9gs/5RNW.', 0, NULL, 'user', NULL, '2025-08-30 12:25:20', '2025-08-30 12:25:20', NULL, NULL, NULL, NULL),
(151, 'Hari', '+91664646654665', '0000-00-00', 'Male', 'O+', 'student_68b2a785ab2698.34737547.png', 'STD0003', '+91959656656656566664', 'hari@gmail.com', '$2y$10$8nk0pAh.Of2HE9ToraBqv.x34iaH.7sXK45MPDewEICpF5lhIauEu', 0, NULL, 'user', NULL, '2025-08-30 12:55:57', '2025-08-30 12:55:57', NULL, NULL, NULL, NULL),
(152, 'real', '+918888888888', '0000-00-00', 'Male', 'O+', 'student_68b2bae9cfec59.29940894.png', 'STD0004', '+918888888888', 'real@gmail.com', '$2y$10$hnbetT5k0a84sYkf5GR9GuX70m2/EP5BaHKZBoI72EPXzrapSpcrK', 0, NULL, 'user', NULL, '2025-08-30 14:18:41', '2025-08-30 14:18:41', NULL, NULL, NULL, NULL),
(153, 'news', '+915252525252', '0000-00-00', 'Male', 'AB+', 'student_68b2bb7e201e55.19222829.png', 'STD0005', '+918985688556', 'news@gmail.com', '$2y$10$FzklouV44LdMlRS1gr6UQuETtumnJhzkzh6f9r9x60R9/rKPWXaKK', 0, NULL, 'user', NULL, '2025-08-30 14:21:10', '2025-08-30 14:21:10', NULL, NULL, NULL, NULL),
(154, 'ziya', '+915555555555', '0000-00-00', 'Female', 'O+', 'student_68b2c696193469.26378186.png', 'STD0006', '+916666666666', 'ziya@gmail.com', '$2y$10$wTU4q8rGzoJklzwAIsTZyOSrbKKz6ztDueFfnzKbo5WsO1pbn.F/W', 0, NULL, 'user', NULL, '2025-08-30 15:08:30', '2025-08-30 15:08:30', NULL, NULL, NULL, NULL),
(155, 'llll', '+913636363639', '0000-00-00', 'Male', 'O-', 'student_68b2c9666eac05.26860094.png', 'STD0007', '+918454564646', 'llll@gmail.com', '$2y$10$ZX1MJ8V5..tELnYhGrn2vuYmr3a83F1M0ERMhWdBEH5inArFBIG9u', 0, NULL, 'user', NULL, '2025-08-30 15:20:30', '2025-08-30 15:20:30', NULL, NULL, NULL, NULL),
(156, 'aaaa', '+918464664665', '0000-00-00', 'Female', 'B-', 'student_68b2cda11df413.67788525.png', 'STD0008', '+918464649798', 'aaaa@gmail.com', '$2y$10$RB.pe7bqDbGupNVjP8T60uA0XsHCIa69jbk/cdTmyMcPWDc7Asveq', 0, NULL, 'user', NULL, '2025-08-30 15:38:33', '2025-08-30 15:38:33', NULL, NULL, NULL, NULL),
(157, 'Dddd', '+916666666669', '0000-00-00', 'Male', 'O-', 'student_68b2ec4a2cd712.17088190.png', 'STD0009', '+912155457854', 'dddd@gmail.com', '$2y$10$6BegaOP4Sun5HL0C18M.m.iUwihz2SitMo98e4OgN9cbpKJaDUfhO', 0, NULL, 'user', NULL, '2025-08-30 17:49:22', '2025-08-30 17:49:22', NULL, NULL, NULL, NULL),
(158, 'Oooo', '+915853555353', '0000-00-00', 'Female', 'O+', 'student_68b2f3418f4597.68984919.png', 'STD0010', '+916835567868', 'oooo@gmail.com', '$2y$10$uRj2J3oawQYjxnZh6Tn9SOsZZezErbIjAscNUys4CYWAoT7EdUCd2', 0, NULL, 'user', NULL, '2025-08-30 18:19:05', '2025-08-30 18:19:05', NULL, NULL, NULL, NULL),
(159, 'zone', '+912356891245', '0000-00-00', 'Male', 'B-', 'student_68b6c45dc8acb1.41448478.png', 'STD0011', '+918523697415', 'zone@gmail.com', '$2y$10$yU3DNDvv3bv4vvePoPXyN.k0dKR.gq0tbaE10.6RWLNNB1luWCwWC', 0, NULL, 'user', NULL, '2025-09-02 15:48:05', '2025-09-02 15:48:05', NULL, NULL, NULL, NULL),
(160, 'sasa', '+919823091245', '0000-00-00', 'Female', 'O+', 'student_68b7d70696bbb8.40475631.png', 'STD0012', '+919922336655', 'sasa@gmail.com', '$2y$10$DTEGPWFHooGVKIFmyRgjwuU8JN4Fz5Zc2PK7TcXnS93rXeWNJbQ3i', 0, NULL, 'user', NULL, '2025-09-03 11:19:58', '2025-09-03 11:19:58', NULL, NULL, NULL, NULL),
(161, 'Nahata', '+918448488484', '0000-00-00', 'Male', 'O+', 'student_68b7f40543ba18.09133892.png', 'STD0013', '+918484849499', 'nahata@gmail.com', '$2y$10$sW5HYbtF85mtFny43fnMBeE38bHbDLtFHK47zlI438Z85X0IqQCoS', 0, NULL, 'user', NULL, '2025-09-03 13:23:41', '2025-09-03 13:23:41', NULL, NULL, NULL, NULL),
(162, 'Rishabh', '+917798467678', '0000-00-00', 'Male', 'B+', 'student_68b816a8d5df13.60310947.png', 'STD0014', '+917098777797', 'nahatarishabh23@gmail.com', '$2y$10$Jbhz42dyiaUuFVuWgEBf5OrsnJ8plJcOig.EYkLX3gB89jnJ6/PF6', 0, NULL, 'user', NULL, '2025-09-03 15:51:28', '2025-09-03 15:51:28', NULL, NULL, NULL, NULL),
(163, 'pooja', '+915464994346', '0000-00-00', 'Female', 'O+', 'student_68b829252d0ed1.77258901.png', 'STD0015', '+916494949466', 'pooja@gmail.com', '$2y$10$3jbUOjtQGGq9bNbUURhAseGLALEny8KzZ0mgIIXytsU9TYN3SUpDu', 0, NULL, 'user', NULL, '2025-09-03 17:10:21', '2025-09-03 17:10:21', NULL, NULL, NULL, NULL),
(177, 'Super Admin', '9860486033', '2025-09-05', 'Male', 'O+', '1757064177_8e5934dbe7abe02c64e0.png', 'STD0029', '8676565656', 'superadmin@gmail.com', '$2y$10$IwHZFn7hoHGtbLFjzEKG2.XhvRll4ZSncuKntMhekd6q3gH03rQNy', 0, '', 'superAdmin', NULL, '2025-09-05 14:52:57', '2025-09-05 09:23:21', NULL, NULL, NULL, NULL),
(186, 'Piyush', '+918484848849', '0000-00-00', 'Male', 'O+', 'student_68bad59cf3d558.14812329.png', 'STD0038', '+919397973499', 'piyush@gmail.com', '$2y$10$TM9/tStn0GwZCJzrMdX7VuMeydK4LTPZC83bIHmm1K2T5OaoBaP26', 0, '175', 'user', NULL, '2025-09-05 17:50:45', '2025-09-05 18:45:43', NULL, NULL, NULL, NULL),
(188, 'Dnyaneshwari', '9860486033', '2025-09-05', 'Female', 'A+', '1757239145_d7fef0ade3d3233f90a2.webp', 'STD0040', '8676565656', 'dnyaneshwari@gmail.com', '$2y$10$aUnPbuqRxhhc8y6xhyPKGOOa8Q080sWxpvPRV0rBz8x6YItVKyYmy', 0, 'dnyaneshwari@gmail.com', 'admin', NULL, '2025-09-07 15:29:05', '2025-09-07 16:09:00', NULL, NULL, NULL, NULL),
(189, 'Swapnil', '9860486033', '2025-09-05', '', '', '1757239561_abefa132f974272b3c58.webp', 'STD0041', '', 'swapnil@gmail.com', '$2y$10$DuMSVU4pTJ/Qs.7fbIv4u.QpFN4cmTE5XSdzxf30rk1GKdwEjprwa', 0, 'Swapnil@gmail.om', 'admin', NULL, '2025-09-07 15:36:01', '2025-09-23 13:10:06', NULL, NULL, NULL, NULL),
(190, 'Anita', '9860486033', '2025-09-05', '', '', '1757239617_504a3097e657c87d7aff.webp', 'STD0042', '', 'anita@gmail.com', '$2y$10$/JuITE.Ishy9Uq0H/1NWH.4mHBw4p5EdHbapdOHJkwSuqDk5leStO', 0, '105', 'admin', NULL, '2025-09-07 15:36:57', '2025-09-09 15:44:55', NULL, NULL, NULL, NULL),
(191, 'Security', '9860486033', '2025-09-07', '', '', '1757239923_885ef91e3fc09855c98a.webp', 'STD0043', '', 'security@gmail.com', '$2y$10$LyIBoo3faYUrDPFFJyW.ueWbBisjoB6H5YE7B1GolLfvXhKPmkP62', 0, 'security@gmail.com', 'security', NULL, '2025-09-07 15:42:03', '2025-09-25 11:08:44', NULL, NULL, NULL, NULL),
(194, 'test', '918484849443', '0000-00-00', 'Male', 'O+', NULL, 'STD0001', '+91', 'testing@gmail.com', '$2y$10$K7FMjp6b9mAY2FXzvzTe7OMpiKwe/uGgtQMKQFqVmQTxkkbnJezTq', 0, '123', 'user', NULL, '2025-09-10 07:07:07', '2025-09-10 07:07:33', NULL, NULL, NULL, NULL),
(195, 'xoxo', '919823091217', '0000-00-00', 'Male', 'O+', 'student_68c103e72c6269.69565344.png', 'STD0002', '919923091217', 'xoxo@gmail.com', '$2y$10$NzNfj./0IZ7R4vYLZgJMyuzgTwgCELjwkuAg15b4cjoIL0zg3ciL2', 0, '', 'user', NULL, '2025-09-10 10:21:51', '2025-09-10 10:21:51', NULL, NULL, NULL, NULL),
(196, 'aaaa', '+917447264838', '2005-01-01', 'Male', NULL, 'student_68c3f7a67066b3.07974326.png', 'STD0003', '', 'a1a@gmail.com', '$2y$10$SwWcBNiJMmDLy2pu7IDO.uizdiW.7f7a4IqCbSFJLxB3JSnYA62ba', 0, NULL, 'user', NULL, '2025-09-12 16:06:22', '2025-09-12 16:06:22', NULL, NULL, NULL, NULL),
(197, 'bvnm', '8888888888', '2005-01-01', 'Male', NULL, 'student_68c3f9a43b12f7.60018477.png', 'STD0004', '9999916165', 'bvnm@gmail.com', '$2y$10$/V2N5lrhJ2WkeUppWcmd7uImIbwo4mmB6zEWS/WEaVeJvec6c7lBG', 0, NULL, 'user', NULL, '2025-09-12 16:14:52', '2025-09-12 16:14:52', NULL, NULL, NULL, NULL),
(198, 'Anvit Jadhav', '8087127574', '2025-09-16', 'Male', 'O+', '1757679249_5b3eb5496b43f104da37.jpg', 'STD0005', '9865667990', 'vaishnavijadhav409@gmail.com', '$2y$10$WUGRuuzNtU4GPwDTWidCYe0CbDU/HkFm4m0ynaj4Hpvn7oscTRgHm', 0, '3020', 'user', NULL, '2025-09-12 17:44:09', '2025-09-12 17:44:09', NULL, NULL, NULL, NULL),
(199, 'Ishaan Shukla', '9284900248', '2003-11-02', 'Male', 'B+', '1757746555_2216114c448a1063c9e2.jpg', 'STD0006', '9673006561', 'ishaanshuklavalo@gmail.com', '$2y$10$O7mxSL33Q5mIqt6p/evoDuqasPd6CU.gMMhNAMImx72uMHuig/iAW', 0, '', 'user', NULL, '2025-09-13 12:25:55', '2025-09-13 12:25:55', NULL, NULL, NULL, NULL),
(200, 'vashi', '9823091217', '2005-01-01', 'Male', NULL, 'student_68c53d3a3936c9.76022120.png', 'STD0007', '', 'vashi@gmail.com', '$2y$10$UMYNSoFnWvw58EpbBfEpte0tK9eB7bXZBhSsz/2ro22.DwhYjNjZ6', 0, NULL, 'user', NULL, '2025-09-13 15:15:30', '2025-09-13 15:15:30', NULL, NULL, NULL, NULL),
(201, 'jojoba', '9823091217', '2005-01-01', 'Male', NULL, 'student_68c6d1b34cb3e3.12259905.png', 'STD0008', '', 'jojo@gmail.com', '$2y$10$86iXjEAejc4iHtV4fQ5u5O.p2XNHAt8bp/skZkSqk4kgbBm5ZDYEy', 0, NULL, 'user', NULL, '2025-09-14 20:01:15', '2025-09-14 20:01:15', NULL, NULL, NULL, NULL),
(202, 'mono', '9923091217', '2005-01-01', 'Male', NULL, 'student_68c6d3b850fbd0.43905706.png', 'STD0009', '', 'mono@gmail.com', '$2y$10$WzMGLXADOEP7RAjbe4Sn4uvWagSjRGoMEsWKqZ0YiSGKFNB1Qe5jC', 0, '202', 'user', NULL, '2025-09-14 20:09:52', '2025-09-14 20:31:32', NULL, NULL, NULL, NULL),
(203, 'ijk', '9823912170', '2005-01-01', 'Female', NULL, 'student_68ca4037966917.26351259.png', 'STD0010', '', 'ijk@gmail.com', '$2y$10$SbB2GXgaZsZxzUjURbAqju24tx92vKomCAoY3Gvt6NaNzpj4y47ym', 0, NULL, 'user', NULL, '2025-09-17 10:29:35', '2025-09-17 10:29:35', NULL, NULL, NULL, NULL),
(204, 'mn', '9853455487', '2005-01-01', 'Female', NULL, 'student_68ca406a5b59a9.85540025.png', 'STD0011', '', 'mn@gmail.com', '$2y$10$ZzpsiCxPwRxOvpqmvgdyn.cpaTpAZgOfDgkfPDvtxvh2OBOMzitXC', 0, NULL, 'user', NULL, '2025-09-17 10:30:26', '2025-09-17 10:30:26', NULL, NULL, NULL, NULL),
(205, 'ajjsjd', '1379876466', '2005-01-01', 'Male', NULL, NULL, 'STD0012', '', 'abcde@gmail.com', '$2y$10$RsrtUY76DrfsRn43kjCKVuClDyimD5pZpalwy6t1hq9P4yg8GVp8a', 0, '175', 'user', NULL, '2025-09-17 10:31:27', '2025-09-17 10:31:53', NULL, NULL, NULL, NULL),
(206, 'Darshana Arun Patil', '8600338524', '2004-08-07', 'Female', NULL, NULL, 'STD0013', '', 'darshanapatil0708@gmail.com', '$2y$10$xgI4CmG7xQqxDxYugZu8EOlJrAoOq4F6TjYuJEPpbY.bKdZn0yj3W', 0, NULL, 'user', NULL, '2025-09-17 10:39:58', '2025-09-17 10:39:58', NULL, NULL, NULL, NULL),
(207, 'Sarthak', '8888595606', '2001-10-07', 'Male', 'A+', '1758102161_8f3cd742854417c03b61.jpg', 'STD0014', '', 'zaware122@gmail.com', '$2y$10$M7Vt94BnCx0anJThdppieOfWIPl4K2g6bPECPSV4VNz1u4YKlbHJm', 0, '', 'user', NULL, '2025-09-17 15:12:41', '2025-09-17 15:12:41', NULL, NULL, NULL, NULL),
(208, 'lolo', '9823037845', '2025-09-19', 'Male', 'B+', '1758262034_efa7b5045798ad3e46ba.jpg', 'STD0015', '', 'lolo@gmail.com', '$2y$10$p6IaZvJCIta2MMDg7mdvUOSmj5v8qD6pIDXJXHzHA5Co2R2vWC8Bq', 0, '', 'user', NULL, '2025-09-19 11:37:14', '2025-09-19 11:37:14', NULL, NULL, NULL, NULL),
(209, 'fish', '9823091217', '2005-01-01', 'Female', NULL, 'student_68ccf3684670f0.57569977.png', 'STD0016', '9923091217', 'fish@gmail.com', '$2y$10$JIfWKYOsH4NH/Ps1CnNDdu7T650qKNMiSFCEs6Mq./34ADX3Xtmsy', 0, NULL, 'user', NULL, '2025-09-19 11:38:40', '2025-09-19 11:38:40', NULL, NULL, NULL, NULL),
(210, 'king', '8888888855', '2005-01-01', 'Female', NULL, NULL, 'STD0017', '', 'king@gmail.com', '$2y$10$IdPNWt/GcU716.hUeumu8.99eDxfXChZtUYLbLj2agMuTF1f15mVq', 0, NULL, 'user', NULL, '2025-09-19 11:39:23', '2025-09-19 11:39:23', NULL, NULL, NULL, NULL),
(211, 'Jadhav Shubham', '7013008161', '2002-05-17', 'Male', 'A+', '1758273718_091a0696c03d2c2cfbf1.jpg', 'STD0018', '', 'jadhavsubbu17@gmail.com', '$2y$10$NLGxlyy24yhKBYvWTdGQZ.M.pOKRDhTJfcmGVQ34WipyoIQBj1Fi.', 0, '', 'user', NULL, '2025-09-19 14:51:58', '2025-09-19 14:51:58', NULL, NULL, NULL, NULL),
(212, 'Shambhavi Shirish Kulkarni ', '8149588348', '1996-02-19', 'Female', 'B+', '1758297767_f0410021cdd6b08ad3c6.jpg', 'STD0019', '7972063548', 'Shambhavi.kulkarni18@gmail.com', '$2y$10$BLyGF1dkpu9s0ROrQCGwGOVc3RySZ5VgKGW2zDAJ905RkbEsnOuxW', 0, '', 'user', NULL, '2025-09-19 21:32:47', '2025-09-19 21:32:47', NULL, NULL, NULL, NULL),
(213, 'abhishek gadekar', '1166224488', '2005-01-01', 'Male', NULL, NULL, 'STD0020', '', 'abhishek.anantkamal@gmail.com', '$2y$10$8ohC4voBkjNXn1A4kWOzpelmRZ3723TKuhuOMv.uyCUiH7Q6xaB7C', 0, NULL, 'user', NULL, '2025-09-20 13:17:07', '2025-09-20 13:17:07', NULL, NULL, NULL, NULL),
(214, 'Darshana Arun Patil', '8600338524', '2025-09-02', 'Female', 'O+', '1758363247_5cbdb0426acfd1641358.jpg', 'STD0021', '', 'darshanapatil0811@gmail.com', '$2y$10$6QpqqSIqzcPnjIJEayNS7uYoCC.8rVxaiP/5N3SN0MlVX/Ocu1HcS', 0, '', 'user', NULL, '2025-09-20 15:44:07', '2025-09-20 15:44:07', NULL, NULL, NULL, NULL),
(215, 'pk', '9788485632', '2000-01-31', '', NULL, NULL, 'STD0022', '', 'libemi7789@dawhe.com', '$2y$10$tLzl45o2YPle10SB.JhZwOiCQ.83sXwK2zOIRCDNlpzHvitwAydIG', 0, NULL, 'user', NULL, '2025-09-21 19:54:30', '2025-09-21 19:54:30', NULL, NULL, NULL, NULL),
(216, 'utoo', '9823091287', '2005-01-01', 'Male', NULL, NULL, 'STD0023', '', 'utoo@gmail.com', '$2y$10$XNVWjCDX45WUAl5mpXMTmeXhLsTnqY135ZKoOJSsKpA1UAEiIhgzu', 0, '217', 'user', NULL, '2025-09-22 11:30:52', '2025-09-23 12:01:15', NULL, NULL, NULL, NULL),
(217, 'bon', '9823091246', '2005-01-30', 'Male', NULL, NULL, 'STD0024', '', 'bon@gmail.com', '$2y$10$1mh9icwoZl99XF85yz7ZS.IrFLSJJb.mQFcdoJ37.nwAXhOY7HIFq', 0, '217', 'user', NULL, '2025-09-23 11:58:36', '2025-09-23 12:00:34', NULL, NULL, NULL, NULL),
(218, 'gs', '9823095558', '2005-01-01', 'Female', NULL, NULL, 'STD0025', '', 'gs@gmail.com', '$2y$10$T94AHbVA/iKWydSqhalEAOc5uL1Y/WCrnSNKyWf1vya2EhoJ71AYS', 0, '217', 'user', NULL, '2025-09-23 12:02:04', '2025-09-23 12:02:30', NULL, NULL, NULL, NULL),
(219, 'hsusuhsbshsjsj', '9864554349', '2005-01-19', 'Male', NULL, NULL, 'STD0026', '', 'ramsha1234@gmajl.com', '$2y$10$bofhS4Bg5gaWRU3zFm5KAetgzWXyUC42xzwcrB5tzQZqxI.Kuk2/q', 0, NULL, 'user', NULL, '2025-09-23 13:32:12', '2025-09-23 13:32:12', NULL, NULL, NULL, NULL),
(220, 'hsyshsbbs', '9086534210', '2005-01-10', 'Female', NULL, NULL, 'STD0027', '', 'RamSham0987@gmail.com', '$2y$10$kcBwAqYWYBryKt9/clS0I.iXKWfoPzggLseY8oBjyB2D5BulhPpzW', 0, NULL, 'user', NULL, '2025-09-23 13:33:18', '2025-09-23 13:33:18', NULL, NULL, NULL, NULL),
(221, 'hsusush', '6464945404', '2005-01-17', 'Female', NULL, NULL, 'STD0028', '', 'darshana@gmail.com', '$2y$10$bqS2QmD3chVIuwBh3m3TwebiQ17JJu2gecT0GNc1BYl5IKOoSfcQS', 0, '221', 'user', NULL, '2025-09-23 13:36:16', '2025-09-23 13:41:10', NULL, NULL, NULL, NULL),
(222, 'jkl', '9853958836', '0000-00-00', '', NULL, NULL, 'STD0029', '', 'nbhjkl@gmail.com', '$2y$10$uZA/KYhkzjvsVZ9FItyVrexYvyXCFlRxcAuIht1XK9C3RY7dBgC/O', 0, NULL, 'user', NULL, '2025-09-23 13:49:19', '2025-09-23 13:49:19', NULL, NULL, NULL, NULL),
(223, 'tyt', '9823091215', '2005-01-01', 'Male', NULL, NULL, 'STD0030', '', 'tyt@gmail.com', '$2y$10$MG7J.JnCwsZuvqkhz/Nnj.Raz.oHMx6Fw4G7E4hBF5SL/ysoe3T4q', 0, NULL, 'user', NULL, '2025-09-23 14:02:04', '2025-09-23 14:02:04', NULL, NULL, NULL, NULL),
(224, 'Shree Dugad', '9175513351', '2008-04-08', 'Male', NULL, NULL, 'STD0031', '9225542956', 'shreedugad05@gmail.com', '$2y$10$o6mNr9u0RePCaGaM.4IrwuPEmuL6MqZw9r9BrIdpQkCtrYEQhn7.K', 0, NULL, 'user', NULL, '2025-09-23 22:59:38', '2025-09-23 22:59:38', NULL, NULL, NULL, NULL),
(225, 'Arnav Birari ', '9765800126', '2009-10-05', 'Male', 'A+', '1758783317_87fd98a20683ed8b4560.jpg', 'STD0032', '9765800126', 'sandesh.birari@gmail.com', '$2y$10$q8ySo5dGsVWOnfAf.4D3yedixdLOav0cv7Z10pYLFbwzlmwYfrE3G', 0, '', 'user', NULL, '2025-09-25 12:25:17', '2025-09-25 12:25:17', NULL, NULL, NULL, NULL),
(226, 'Ketan Murudkar', '9823466168', '1989-10-20', 'Male', NULL, NULL, 'STD0033', '', 'ketan.murudkar1989@gmail.com', '$2y$10$4FNNzk2WlWQZi9Tn.TzIf.bRVJfwMBZcwUkvsi4ZiqglH/btHxPsS', 0, NULL, 'user', NULL, '2025-09-27 10:44:08', '2025-09-27 10:44:08', NULL, NULL, NULL, NULL),
(227, '* * * $3,222 deposit available! Confirm your transfer here: http://omega-thunder.online/index.php?pa', '716941555899', '2025-09-27', 'Other', 'O-', '1758952959_54ea4d22c51b327f3534.jpg', 'STD0034', '716941555899', 'paouqua@mailbox.in.ua', '$2y$10$pV1OS7OmZVbC57mCtHW95ORR9KJlDOrumzO53CA8y9V9nTZhoYJka', 0, 'cnuov9', 'user', NULL, '2025-09-27 11:32:40', '2025-09-27 11:32:40', NULL, NULL, NULL, NULL),
(228, 'rj65cbwg8', '716941555899', '2025-09-27', 'Other', 'O-', '1758952964_4d1281910530e22671d4.jpg', 'STD0035', '716941555899', 'ugf3teinq@88ydb.com', '$2y$10$YkD1Gwu0mN4cGCEn78OMWOFg2Kg6iWNFF9SMNslc8PcRhu8VQ9uRS', 0, 'cnuov9', 'user', NULL, '2025-09-27 11:32:44', '2025-09-27 11:32:44', NULL, NULL, NULL, NULL),
(229, '1abdb57t2', '925090562855', '2025-09-27', 'Other', 'O-', '1758953048_5170e4de667c10ce6461.jpg', 'STD0036', '925090562855', 'ju5qk3fv6@xulos.com', '$2y$10$clmVxJSnjxpbJi4Fzc1Nbe/1lEeUsg2gmKZ39Mh2Frqe05qi3Om0m', 0, '7o4k3l', 'user', NULL, '2025-09-27 11:34:08', '2025-09-27 11:34:08', NULL, NULL, NULL, NULL),
(230, 'ozqpjn55n', '276425281482', '2025-09-27', 'Other', 'O-', '1758953175_b17c05b8b6d27d40dbf2.jpg', 'STD0037', '276425281482', 'fl6k0nsa6@8xh2w.com', '$2y$10$3G9mfKjNotF3lELfxXyWwOm10ci4Y9gMTuzV/fycjpL1BNHCxFjKu', 0, 'cmpf76', 'user', NULL, '2025-09-27 11:36:15', '2025-09-27 11:36:15', NULL, NULL, NULL, NULL),
(231, 'q7kabv75j', '863182996014', '2025-09-27', 'Other', 'O-', '1758953248_28d0936583874e944db3.jpg', 'STD0038', '863182996014', 'npbwk1beh@8d0vk.com', '$2y$10$BEpCkIxGw6mo5V2KF8Hx8OPf8SR9S3auktjvxzhFxOPllzFch0r2a', 0, 'kgua04', 'user', NULL, '2025-09-27 11:37:28', '2025-09-27 11:37:28', NULL, NULL, NULL, NULL),
(232, '5uatb26cj', '410870891293', '2025-09-27', 'Other', 'O-', '1758953349_744c528e3cc99e32a43c.jpg', 'STD0039', '410870891293', 'v0sjmphj8@vwyvw.com', '$2y$10$EkJTpQxyx1DMvogC0vsGxebMjBQlBZ8oVmgWnkzZQ.8EdlQz5XEfS', 0, 'h2nof4', 'user', NULL, '2025-09-27 11:39:09', '2025-09-27 11:39:09', NULL, NULL, NULL, NULL),
(233, '9j2cibhp2', '797331469735', '2025-09-27', 'Other', 'O-', '1758953515_7e3b0a2bc47b3b264c84.jpg', 'STD0040', '797331469735', '7ose0q6sm@m1yoj.com', '$2y$10$kwa1un4XQ9nXJFZiwO98aeH2eSRNZYdmezVUyIHBYl4YpJGYmZMEO', 0, '6wht3r', 'user', NULL, '2025-09-27 11:41:55', '2025-09-27 11:41:55', NULL, NULL, NULL, NULL),
(234, '4kopnkzxd', '326264477074', '2025-09-27', 'Other', 'O-', '1758953703_f9776ed9715bc6e537d7.jpg', 'STD0041', '326264477074', 'd25f8l9ci@t8scx.com', '$2y$10$aA8LzVmQKyvQ6xU4La5fMO5MhUNNoZC7Xwp.gepb3LoQYHGdmnleG', 0, 'h62gr4', 'user', NULL, '2025-09-27 11:45:03', '2025-09-27 11:45:03', NULL, NULL, NULL, NULL),
(235, 'Pratik Gheware ', '7887365255', '2001-07-03', 'Male', 'AB+', '1759039561_26cd414cdbe95e0393b4.jpeg', 'STD0042', '', 'pratikgheware42@gmail.com', '$2y$10$IhnIdy.ABoY2eaVhPrzsGOcoMzK48e/gSZ5fyu8KaQ51xz5Mj/tti', 0, '', 'user', NULL, '2025-09-28 11:36:01', '2025-09-28 11:36:01', NULL, NULL, NULL, NULL),
(236, 'Abhishek Nirmal ', '8412057778', '1993-08-03', 'Male', 'O+', '1759039593_f68de588f48f34c3fb47.jpg', 'STD0043', '', 'abh.nirmal007@gmail.com', '$2y$10$8iamJUmEraw3rNN0fJ49JuBVxZtuE7gXvZBDx.WtH9lbwdaYDmCbi', 0, '', 'user', NULL, '2025-09-28 11:36:33', '2025-09-28 11:36:33', NULL, NULL, NULL, NULL),
(237, 'Vaishnavi Sabnis', '8408061238', '1999-01-16', 'Female', 'O+', '1759394389_1c8bc364ef9c9f273ef7.jpg', 'STD0044', '7030644486', 'vaishnavisabnis007@gmail.com', '$2y$10$EM6v/hSXGpRBpsaesxU7UeGz5j7PHRDWBF/LId1Hd.XzdRTUtVXNu', 0, '', 'user', NULL, '2025-10-02 14:09:49', '2025-10-02 14:09:49', NULL, NULL, NULL, NULL),
(238, 'Tushar Kurundkar', '9930084133', '2002-10-01', 'Male', 'A+', '1759509006_1c2e22e082019a5f956c.jpg', 'STD0045', '7875360809', 'tusharumesh.12@gmail.com', '$2y$10$rtkU4ctHqmgbmFr4BYHmYu/egl1PRGLtYcGhRfaG5f/tiaWskAZZC', 0, '', 'user', NULL, '2025-10-03 22:00:06', '2025-10-03 22:00:06', NULL, NULL, NULL, NULL),
(239, 'Vaishnavi Kadam', '7030181080', '1999-12-21', 'Female', 'O+', '1759760476_6f7e33dd5ac4ad48707f.jpeg', 'STD0046', '9665012595', 'vaishnavi.kadam21@gmail.com', '$2y$10$p9KUGPa/VRkkf3YwHb3Acu7QlcSLkXRsxSmcE3dV4Z.CfzLWQi5ra', 0, '', 'user', NULL, '2025-10-06 19:51:17', '2025-10-06 19:51:17', NULL, NULL, NULL, NULL),
(240, 'Niranjan Mangesh Parkhi', '9370997153', '2002-08-16', 'Male', NULL, NULL, 'STD0047', '9850310960', 'niruparkhi1619@gmail.com', '$2y$10$ZlIE5Y0EPLz/p27K8HYO2.9fCHR1BzsdREKe1YLl2qGUyaluX1poS', 0, NULL, 'user', NULL, '2025-10-06 23:24:58', '2025-10-06 23:24:58', NULL, NULL, NULL, NULL),
(241, 'Aarya Ingule ', '08530761768', '2004-01-01', 'Female', 'B+', '1760116343_8e1dc914fd5adcf9dfcc.jpg', 'STD0048', '', 'trixie9936@gmail.com', '$2y$10$BleiRCFoTREj7k6N3O7gl.4uu57QsA3s/iCcpMM0U8L9NvKheeYe6', 0, '', 'user', NULL, '2025-10-10 22:42:23', '2025-10-10 22:42:23', NULL, NULL, NULL, NULL),
(245, 'Dashrath ', '8237468642', NULL, NULL, NULL, NULL, NULL, NULL, 'das.010590@gmail.com', '$2y$10$pJC4dpBXt/aXLlP.1/mlgO2roUMnS9KPW7ITT2KSFJc0CDYvcYFd2', 0, NULL, 'coach', NULL, '2025-08-14 11:00:46', '2025-10-31 19:58:33', NULL, NULL, NULL, NULL),
(246, 'Mr. Parag More – The Visionary Leader', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$56FwV9mg6eJcQFATfGojmeXrv0tC2VySriwGg5fGDmIF2p7qLor6S', 0, NULL, 'coach', NULL, '2025-08-14 11:00:46', '2025-08-14 06:09:28', NULL, NULL, NULL, NULL),
(252, 'Prince', '8484944381', NULL, NULL, NULL, NULL, NULL, NULL, 'prince.anantkamalstudios@gmail.com', '$2y$10$N50rywPhjjbfc8PHb7bWJeE.NmAQkGEIn3zW91oC7OElAyKZHIKP.', 0, NULL, 'coach', NULL, '2025-10-12 11:15:58', '2025-11-18 14:06:41', NULL, NULL, '452926', '2025-11-18 14:16:41'),
(253, 'Manali Bhandari', '8888892589', '1996-05-23', 'Female', 'B+', '1760265884_dec69dbddbc3ec28cf9a.jpg', 'STD0001', '', 'mmbhandari.1996@gmail.com', '$2y$10$DGvcY5PR.2I5PdsiEVNHR.qt8117S/VwTULnfEEkOvm3Ulup6JvfO', 0, '', 'user', NULL, '2025-10-12 16:14:44', '2025-10-12 16:14:44', NULL, NULL, NULL, NULL),
(254, 'amruta bhareka', '9822570097', '0000-00-00', 'Female', NULL, NULL, 'STD0002', '', 'amrutabharekar20@gmail.com', '$2y$10$fGD0WvdkyZ3wbiHbG5RoXewxU9hCOWitZTjyUKgDRXVmDsF8LlOzm', 0, NULL, 'user', NULL, '2025-10-18 21:08:49', '2025-10-18 21:08:49', NULL, NULL, NULL, NULL),
(255, 'Dipika', '7620439576', '2005-01-01', 'Female', NULL, NULL, 'STD0003', '', 'dipikailag@gmail.com', '$2y$10$ohQ0SQMCZ45zIvhFDtPZJOSaghlp06RR7xr/fobLBnJv/GdbokOly', 0, 'ghjjk', 'user', NULL, '2025-10-25 10:27:57', '2025-10-25 10:50:07', NULL, NULL, NULL, NULL),
(256, 'abcdjklgh', '3256896523', '2025-02-05', 'Female', 'A+', '1761645777_645a1ea59ac381e72e19.jpg', 'STD0004', '777777778', 'abcdertgk@gmail.com', '$2y$10$oyuZH0P6CkQz.YnrN9IfZeOF/v7hddYffQkUW8.1eFCOBGYawcooe', 0, '123', 'user', NULL, '2025-10-27 15:03:57', '2025-10-29 10:53:49', NULL, NULL, NULL, NULL),
(257, 'Rohini', '9823098989', '2005-01-01', 'Female', 'A+', 'student_6901ab7e74c114.91867354.png', 'STD0005', '8562369883', 'rohini@gmail.com', '$2y$10$MT8TkyW7.xlvKragQ/WvdOBHnSK.BOuVKqxX0/8A7tpanmexZbhJ.', 0, '123', 'user', NULL, '2025-10-29 11:21:58', '2025-10-29 11:26:44', NULL, NULL, NULL, NULL),
(258, 'Sarvesh Jaju ', '8483925533', '2001-09-22', 'Male', 'B+', '1761891295_f8581df94eae1e1300bf.jpg', 'STD0006', '9422556611', 'sarvesh22032001@gmail.com', '$2y$10$vzYsm2jR7U7okTO2GN2eHuZeU0SZE4UwjUNngWybQxLE1FHVz7QYG', 0, '', 'user', NULL, '2025-10-31 11:44:55', '2025-10-31 11:44:55', NULL, NULL, NULL, NULL),
(259, 'Parth Mangesh Salvi', '9209173766', '2000-09-27', 'Male', 'A+', '1761933414_9a744a5c86124f436bcc.jpeg', 'STD0007', '', 'salviparth56@gmail.com', '$2y$10$ENrGrEWY/YnNhA54r.8Fe.2aaVUYzB7b3raf4LporhyhVfmblix3S', 0, '', 'user', 252, '2025-10-31 23:26:54', '2025-11-03 12:02:53', NULL, NULL, NULL, NULL),
(260, 'Vedika Nikam', '7588668859', '2005-03-17', 'Female', 'A+', '1762580281_9133a5cc51127b01c9c7.jpg', 'STD0008', '7588668859', 'vedikanikam7579@gmail.com', '$2y$10$dZPLsSzuDlA97A6nY1i3d.grCz22LiKoF3dhjljPivjOnOIp8aILW', 0, '', 'user', 252, '2025-11-02 23:24:09', '2025-11-18 14:25:43', NULL, NULL, NULL, NULL),
(262, 'TIMSOTS', '8888888888', '2025-10-26', 'Male', 'O+', '1762148467_b6f2c74bd7fa94ba2c94.jpg', 'STD0009', '8888888444', 'pragya.anantkamal@gmail.com', '$2y$10$DdxVgjw6k/Rls2V1CaBTye5rXthZTaxEzbrTHGtpGqhaiFRA7NgDe', 0, '', 'user', 252, '2025-11-03 11:11:07', '2025-11-18 14:12:01', NULL, NULL, NULL, NULL),
(264, 'Harshada', '8446518989', '2005-01-01', 'Female', NULL, 'student_690f1930232576.16686604.png', 'STD0010', '', 'harshada@gmail.com', '$2y$10$KtZFcB47GaJ.3kBqeDt1WelcJ5ksvr.y69UYQD01ffO5OJeTOnDoK', 0, NULL, 'user', NULL, '2025-11-08 15:49:28', '2025-11-08 15:49:28', NULL, NULL, NULL, NULL),
(265, 'Ajay Kulkarni', '09158699579', '1991-05-04', 'Male', 'A+', '1762600005_011e3632d14cb7561dc1.jpg', 'STD0011', '', 'ajaynkulkarni107@gmail.com', '$2y$10$ooqnF8Kh0s9fYjN12dvigugALrClB5cThaFuyod3ZG6jUY8VbPDGS', 0, '', 'user', NULL, '2025-11-08 16:36:45', '2025-11-08 16:36:45', NULL, NULL, NULL, NULL),
(266, 'Tushar Maurya', '9316106782', '2001-02-14', 'Male', 'B-', '1762682796_48daf1100e65af601646.jpg', 'STD0012', '8000277331', 'tmaurya800@gmail.com', '$2y$10$NcKoSFqG29ChN3NiRgd6n.Qtng7ya6RiTDAjfcvsVg83Rxs/YGHqy', 0, '', 'user', NULL, '2025-11-09 15:36:36', '2025-11-09 15:36:36', NULL, NULL, NULL, NULL),
(267, 'Sagar Kumluri', '8390888149', '1997-10-22', 'Male', 'B+', '1763140906_cacb0d4662b8d02ca901.webp', 'STD0013', '', 'sagarkumluri149@gmail.com', '$2y$10$YVUDNZOQkAUyNVuBz9UdIOBql34gHVJvO32GHYTZz9SYyZdDGw.bq', 0, '12345678', 'user', NULL, '2025-11-14 22:51:46', '2025-11-14 22:51:46', NULL, NULL, NULL, NULL),
(268, 'Rushikesh Pawar', '7038767177', '2000-01-03', 'Male', 'B+', '1763214977_6be7ee9406d485f97f57.jpg', 'STD0014', '8888949208', 'rush.pawar2000@gmail.com', '$2y$10$Obq/f3rCObAvD0FdNRWVBe720t7MYsKZA6KPmRwWC9TaiEJ34DCLa', 0, '', 'user', NULL, '2025-11-15 19:26:17', '2025-11-15 19:26:17', NULL, NULL, NULL, NULL),
(271, 'Harshadaa Shinde', NULL, NULL, NULL, NULL, NULL, 'STD0015', NULL, 'harshadaashinde91@gmail.com', '$2y$10$DItowDfTSTFe5Vsb59q74eHerIIo1Eo/Pyf1NLllFK6DEfzpEL6lC', 0, NULL, 'user', NULL, '2025-11-17 15:42:45', '2025-11-17 15:42:45', NULL, NULL, NULL, NULL),
(272, 'Harshada Shinde', '8989898989', '0000-00-00', 'Female', 'B-', '1763380012_be74e4ac17477c5709d2.jpg', 'STD0016', '7878787878', 'harshushinde89@gmail.com', '$2y$10$iREcAznHGhziY4WHT1CjO.eSUghc8H.GkpGOMzFEa3IKcAtJUPIkW', 0, '123', 'user', NULL, '2025-11-17 15:48:50', '2025-11-18 15:11:08', NULL, NULL, NULL, NULL),
(273, 'Durvesh Patil', NULL, NULL, NULL, NULL, NULL, 'STD0017', NULL, 'durvesh.patil555@gmail.com', '$2y$10$vXc417eWVWQAqfoYbc/X.u8KMOamvQRD7Sp0BRKzCNK0MjwukUXiu', 0, NULL, 'user', NULL, '2025-11-18 15:35:47', '2025-11-18 15:35:47', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocLEMEmCSyCDYRmIwE8_RNU2cS6DlGttM-HsZ3o1hbhZtriaCosT=s96-c', NULL, NULL),
(274, 'Rohan Deshmukh', NULL, NULL, NULL, NULL, NULL, 'STD0018', NULL, 'rohandeshmukh10190@gmail.com', '$2y$10$0ZL0GplImJp3Lb3LZGJZpOgHZ5GHJJ5PSWaRvzvfnNMEQiz6aC3wm', 0, NULL, 'user', NULL, '2025-11-18 19:00:45', '2025-11-18 19:00:45', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocJfNKvMnb3wejKL-L85QvSk_2khGPwnjjXKKK5eX2CO6lgBag=s96-c', NULL, NULL),
(275, 'Chinmayee Khare', NULL, NULL, NULL, NULL, NULL, 'STD0019', NULL, '10chinmayeekhare@gmail.com', '$2y$10$PrrmPaqImnJ8W7PJwcdJcet//gFvOYa946JPg2npBxkJwywjWVxPa', 0, NULL, 'user', NULL, '2025-11-19 13:14:01', '2025-11-19 13:14:01', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocLAnS_HWsypYI8E7CJoQ4Q9wJxKFI8z35ESHO19ibCN2AjzbzDu=s96-c', NULL, NULL),
(276, 'wanskie gojo', NULL, NULL, NULL, NULL, NULL, 'STD0020', NULL, 'wanskiegojo@gmail.com', '$2y$10$iEzlT1DfATlbrLp0TvpkVuXBPoaXEAHGMjUUMXnJsbJKisHv8Uoci', 0, NULL, 'user', NULL, '2025-11-19 13:18:04', '2025-11-19 13:18:04', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocL5PUTX5T97gYzVuk10YhL8O7n5MdUsLZr-lduYM2pZWdvWUMnn=s96-c', NULL, NULL),
(277, 'Aditya Naik Nimbalkar', NULL, NULL, NULL, NULL, NULL, 'STD0021', NULL, 'adinaiknimbalkar@gmail.com', '$2y$10$TbceII4LeGp6hy0rvZaT3ONNeyB0dVilpN4vlw9LAbcTS1LhDupV.', 0, NULL, 'user', NULL, '2025-11-19 17:28:40', '2025-11-19 17:28:40', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKn5V38uKZCtNZMG4AZf8u11kqmySnkZdXifyW_HWjc0JV8dQ=s96-c', NULL, NULL),
(278, 'SACHIN SAI', NULL, NULL, NULL, NULL, NULL, 'STD0022', NULL, '5052411025@despu.edu.in', '$2y$10$x9HIv8R4l5isBAfNaSMyYOz1aVUZINWowg.2bJAzP46La1jVtkYSy', 0, NULL, 'user', NULL, '2025-11-19 23:00:27', '2025-11-27 10:07:15', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIza73kYCPdaDeGzrWxh80apChNZHei7NfQM35zUk9acodTFg=s96-c', NULL, NULL),
(279, 'Anantkamal studios', NULL, NULL, NULL, NULL, NULL, 'STD0023', NULL, 'akstudios.social@gmail.com', '$2y$10$wR11TJtnHcU.Fb.o/FsxD.kXlPDOh5nPAPuzy2tg55a3YAtnr46tq', 0, NULL, 'user', NULL, '2025-11-20 13:42:23', '2025-11-20 13:42:23', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIY1Ecc0AAtBkfawNho3B6hSbB4TLlaLaLe2rtrZhxAbr4vUjk=s96-c', NULL, NULL),
(280, 'Ash', '8010422955', '2006-02-24', 'Female', 'O', NULL, 'STD0024', '8010422955', 'ashmarkad240@gmail.com', '$2y$10$SXsZ.pfmCUe4.MRLrAXzNuUmzKWYMdzTkAydGvhSzOh2h2BPvrsBm', 0, NULL, 'user', NULL, '2025-11-20 14:26:23', '2025-11-20 14:29:46', NULL, NULL, NULL, NULL),
(281, 'Himanshu Patil', NULL, NULL, NULL, NULL, NULL, 'STD0025', NULL, 'himanshuppatil560900@gmail.com', '$2y$10$Q8Q2cT7Pkf2ZLhCg9yqX7urSe59DwTNGtRaDz79nntOzBGm3Kmmj.', 0, NULL, 'user', NULL, '2025-11-20 20:19:48', '2025-11-20 20:19:48', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKP9vaDyeLNNXj2TJnaMxAK9lT1shwqJYySi9a_GlihZurm-LEL=s96-c', NULL, NULL),
(282, 'Shubham Jain', NULL, NULL, NULL, NULL, NULL, 'STD0026', NULL, 'shubhamharishchandrajain@gmail.com', '$2y$10$0.zUDo24KV8atBlksCTlJOvXVexZ.6yPwQbdrkvEh5wG4aYGNpmx.', 0, NULL, 'user', NULL, '2025-11-21 12:56:00', '2025-11-21 12:56:00', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIgD0KLL0mWqc3RbXygXn_MPXPNRh3bZgNpaqMQuQ1v3NAcLg=s96-c', NULL, NULL),
(283, 'shivani gandhe', '8149605453', '0000-00-00', 'Female', '', NULL, 'STD0027', '', 'shivanigandhe98@gmail.com', '$2y$10$RKSNKNpvXoNQZh0kKjrbVuKZtoIoz/.QFBVFQUYJCNmlpJxfIMZPK', 0, NULL, 'user', NULL, '2025-11-21 21:34:27', '2025-11-21 21:40:54', NULL, NULL, NULL, NULL),
(284, 'Rohit Pitekar', NULL, NULL, NULL, NULL, NULL, 'STD0028', NULL, 'rohitpitekar15@gmail.com', '$2y$10$KamGZRkkwiGBX4Sax.SMp.T2J499FbJ/TLukqRl1a/1EJKhHHkUY6', 0, NULL, 'user', NULL, '2025-11-23 12:48:39', '2025-11-23 12:48:39', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIGhP1dmvL2zvokrXSILvtMjxHmLo8xnSOcPctopGLuJrAt-vcAIA=s96-c', NULL, NULL),
(285, 'Shashikant Jawale', NULL, NULL, NULL, NULL, NULL, 'STD0029', NULL, 'shashicj@gmail.com', '$2y$10$oWjj2fqw0YwC8ZhlZ5PWt.iLG.rPi5lGk0Y5Gzc82UQVwtT35YPX6', 0, NULL, 'user', NULL, '2025-11-23 14:18:32', '2025-11-23 14:18:32', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKToMgJAtfgHfGOaG6tsDORDr3BoCF4K99R_qeIszctNnUIRJk=s96-c', NULL, NULL),
(286, 'Rajas Kulkarni', NULL, NULL, NULL, NULL, NULL, 'STD0030', NULL, 'raj28kulkarni@gmail.com', '$2y$10$7NKU.tNdwJPXFmgFagnDRehL/e/1m3ibASTK1bNtwKMJ3QEA.j/Q6', 0, NULL, 'user', NULL, '2025-11-23 18:24:03', '2025-11-23 18:24:03', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocK3Pcq8LYbH3XxevsyULta-E1JPC0VHIMcNveJDEaU2DD7r4w=s96-c', NULL, NULL),
(287, 'Nikhil Kulkarni', NULL, NULL, NULL, NULL, NULL, 'STD0031', NULL, 'nikhilkulkarni706@gmail.com', '$2y$10$9Nmj2bV4I8VmggPzWvXavO5Hi5TeamylFydTlejBgGbSlwW01L6bi', 0, NULL, 'user', NULL, '2025-11-24 19:01:00', '2025-11-24 19:01:00', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocJasHsW2PStG1xY8aJqD-jt7Vh-7doEQr3SpqqpZjHc9sUvsBpb=s96-c', NULL, NULL),
(288, 'Yuga Naik', NULL, NULL, NULL, NULL, NULL, 'STD0032', NULL, 'yuganaik1703@gmail.com', '$2y$10$8R9V2S9XFAcLw7GGF8fPsOWqRsVG.B7m60g48qKM.A3C6eun6o/Gy', 0, NULL, 'user', NULL, '2025-11-26 10:27:06', '2025-11-26 10:27:06', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIedjHjnNzxr7vL5zVkxqlkU2xSsTKVf0IdgS05Ka_Z0rRTfg=s96-c', NULL, NULL),
(289, 'MRUNAL SHINDE', NULL, NULL, NULL, NULL, NULL, 'STD0033', NULL, 'connectwithmrunal@gmail.com', '$2y$10$qT3y3VcwMZRvu.q25jgke.fYPOWunWApIib3RLzHnZ69iB6LJTsaS', 0, NULL, 'user', NULL, '2025-11-27 11:38:39', '2025-11-27 11:38:39', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKPELRb2iErOuY7SZENsgDvPNxHLlcHfwNtAKU2oldUiXksiQ=s96-c', NULL, NULL),
(290, 'Gayatri Sonkawade', NULL, NULL, NULL, NULL, NULL, 'STD0034', NULL, 'gayatrisonkawade02@gmail.com', '$2y$10$TCMTI7KwAlmSdiEY2IwLuuQvrcAxJ1sqHbZVIKIiP39qJ9bAI4RYe', 0, NULL, 'user', NULL, '2025-11-27 23:41:33', '2025-11-27 23:41:33', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocKe9HCpqrbUnx2hYuaQn_UYrkQhae6YxAZpvDnUnLAFmNyjP_wC=s96-c', NULL, NULL),
(291, 'test Apple', '9934567889', '0000-00-00', 'Other', NULL, NULL, 'STD0035', '', 'steph.p24g38b.bmb7@icloud.com', '$2y$10$mZWDMI4VhowKx3pJy3vAp.VDRndwJOu5FwvQG2JKoTRj/yvtS9rSW', 0, NULL, 'user', NULL, '2025-11-28 13:10:30', '2025-11-28 13:10:30', NULL, NULL, NULL, NULL),
(292, 'Rajesh Dankh', NULL, NULL, NULL, NULL, NULL, 'STD0036', NULL, 'rajesh.dankh@gmail.com', '$2y$10$qOnTYHYD4AfVUUuQE7WJuOPMGl.SeiJZnlMIO0gznMIXbFsNfV6jq', 0, NULL, 'user', NULL, '2025-11-29 11:36:49', '2025-11-29 11:36:49', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocLnePw8yfs1gStSmLFDNLveofatQuiJJJAJz08D45vDZcBHfYT5=s96-c', NULL, NULL),
(293, 'Piyush Suryawanshi', NULL, NULL, NULL, NULL, NULL, 'STD0037', NULL, 'piyushsuryawanshi10@gmail.com', '$2y$10$bI5cN.0nNEKOSH/OWIiHF.bZbVlJj/B01rDMTL4gClarTEXx7qCm2', 0, NULL, 'user', NULL, '2025-11-29 12:25:02', '2025-11-29 12:25:02', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocJ4boSGnw83YeafLc9TkG_eJzC-uUoHSEzNAjG0ayBYWaebylM=s96-c', NULL, NULL),
(294, 'Soham Athalye', NULL, NULL, NULL, NULL, NULL, 'STD0038', NULL, 'sohamn.athalye@gmail.com', '$2y$10$UAbhlNOXh4kSukcx5iYEYuiOo.0TwEJ5c8zMYULj.r7yoO2NSb2ae', 0, NULL, 'user', NULL, '2025-11-30 16:31:18', '2025-11-30 16:31:18', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIU67biQyrUe2TurSXrqiDq2rcX0mbxTbcxIuSHxLhti2Gclg=s96-c', NULL, NULL),
(295, 'Anantkamal Software Labs', NULL, NULL, NULL, NULL, NULL, 'STD0039', NULL, 'anantkamalsoftwarelab@gmail.com', '$2y$10$alo4p60NfJoyBZPlwdjiyeB1ARzLohV8/w249wsUsqTs6M/DtK6ci', 0, NULL, 'user', NULL, '2025-12-02 16:09:26', '2025-12-02 16:09:26', NULL, 'https://lh3.googleusercontent.com/a/ACg8ocI2ekQYpP_LkO0_2PQd_zr_gpmpet-O-Is2D-v5AiPPqAK2pyA=s96-c', NULL, NULL),
(296, 'amit pawar', '9373980583', '1993-11-28', 'Male', NULL, NULL, 'STD0040', '', 'amitpawar1225@gmail.com', '$2y$10$/G/SfBBIohm4nuXNtmC7T./SviIliJWuNakV2BzKjoTYDtIkrEXYO', 0, NULL, 'user', NULL, '2025-12-02 17:33:10', '2025-12-02 17:33:10', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `venue_amenities`
--

CREATE TABLE `venue_amenities` (
  `user_id` int(11) NOT NULL,
  `amenity_name` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue_amenities`
--

INSERT INTO `venue_amenities` (`user_id`, `amenity_name`, `insert_timestamp`, `update_timestamp`) VALUES
(1, 'Shuttles For Sale', '2025-04-22 07:51:00', '2025-04-22 07:51:00'),
(2, 'Restroom', '2025-04-22 07:51:12', '2025-04-22 07:51:12'),
(3, 'Refreshments', '2025-04-22 07:51:27', '2025-04-22 07:51:27'),
(4, 'Rackets On Rent', '2025-04-22 07:51:43', '2025-04-22 07:51:43'),
(5, 'Free WiFi', '2025-04-22 07:51:58', '2025-04-22 07:51:58'),
(6, 'Drinking Water', '2025-04-22 07:52:12', '2025-04-22 07:52:12'),
(7, 'Basketball On Rent', '2025-04-22 07:52:24', '2025-04-22 07:52:24'),
(8, 'Ample Parking ', '2025-04-22 07:52:40', '2025-04-22 07:52:40');

-- --------------------------------------------------------

--
-- Table structure for table `venue_banner`
--

CREATE TABLE `venue_banner` (
  `user_id` int(11) NOT NULL,
  `venue_name` varchar(256) NOT NULL,
  `banner_image` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue_banner`
--

INSERT INTO `venue_banner` (`user_id`, `venue_name`, `banner_image`, `insert_timestamp`, `update_timestamp`) VALUES
(4, 'Nahata Sports Complex-Sinhgad Rd', '1744617981.png', '2025-04-14 08:06:21', '2025-04-14 08:06:21'),
(5, 'Nahata Sports Complex-Sinhgad Rd5', '1744780440.png', '2025-04-16 05:14:00', '2025-04-16 05:14:00');

-- --------------------------------------------------------

--
-- Table structure for table `venue_court`
--

CREATE TABLE `venue_court` (
  `user_id` int(11) NOT NULL,
  `court_name` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue_court`
--

INSERT INTO `venue_court` (`user_id`, `court_name`, `insert_timestamp`, `update_timestamp`) VALUES
(3, 'foot-ball', '2025-04-11 11:21:55', '2025-04-11 11:21:55'),
(4, 'basket-ball', '2025-04-11 11:22:44', '2025-04-11 11:22:44');

-- --------------------------------------------------------

--
-- Table structure for table `venue_sports`
--

CREATE TABLE `venue_sports` (
  `user_id` int(11) NOT NULL,
  `sports_title` varchar(256) NOT NULL,
  `sports_image` varchar(256) NOT NULL,
  `insert_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venue_sports`
--

INSERT INTO `venue_sports` (`user_id`, `sports_title`, `sports_image`, `insert_timestamp`, `update_timestamp`) VALUES
(1, 'Basketball', '1745313916.jpg', '2025-04-22 08:23:20', '2025-04-22 08:23:20'),
(2, 'Cricket', '1745313907.jpg', '2025-04-22 08:23:59', '2025-04-22 08:23:59'),
(3, 'Dance', '1745313895.png', '2025-04-22 08:24:21', '2025-04-22 08:24:21'),
(4, 'Karate', '1745313886.jpg', '2025-04-22 08:24:40', '2025-04-22 08:24:40'),
(5, 'Kids Fitness', '1745313876.jpg', '2025-04-22 08:25:01', '2025-04-22 08:25:01'),
(6, 'Skating', '1745313865.png', '2025-04-22 08:25:20', '2025-04-22 08:25:20'),
(7, 'krate123', '1749875552.jpg', '2025-06-14 04:32:32', '2025-06-14 04:32:32');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_passes`
--

CREATE TABLE `visitor_passes` (
  `id` int(11) NOT NULL,
  `visitor_name` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `purpose` enum('Nahata Sports','Nahata Lawns','Dreams to Fly','Happywedz','Multipurpose Studio','Lalit Nahata Infrastructure','Labour') NOT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `generated_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitor_passes`
--

INSERT INTO `visitor_passes` (`id`, `visitor_name`, `phone`, `purpose`, `qr_code`, `generated_by`, `created_at`) VALUES
(1, 'ABC', '83838383838', 'Nahata Lawns', 'uploads/qrcodes/visitor_pass_1.png', 191, '2025-09-08 09:37:36'),
(2, 'ABC', '83838383838', 'Dreams to Fly', 'uploads/qrcodes/visitor_pass_2.png', 191, '2025-09-08 09:39:53'),
(3, 'Sunil Bora', '9850953509', 'Nahata Lawns', 'uploads/qrcodes/visitor_pass_3.png', 191, '2025-11-07 13:03:10'),
(11, 'Sunil', '9850953509', 'Happywedz', 'uploads/qrcodes/visitor_pass_11.png', 12, '2025-11-18 06:35:10'),
(12, 'Sunil', '9850953509', 'Happywedz', 'uploads/qrcodes/visitor_pass_12.png', 12, '2025-11-18 06:57:59'),
(13, 'Harshada', '8989898989', 'Happywedz', 'uploads/qrcodes/visitor_pass_13.png', 12, '2025-11-18 07:02:52'),
(14, 'Harshada', '5623892356', 'Dreams to Fly', 'uploads/qrcodes/visitor_pass_14.png', 105, '2025-11-18 08:45:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aboutus`
--
ALTER TABLE `aboutus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `about_us_centers`
--
ALTER TABLE `about_us_centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `all_venues`
--
ALTER TABLE `all_venues`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `batch`
--
ALTER TABLE `batch`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sport_id` (`sport_id`);

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `blocked_slots`
--
ALTER TABLE `blocked_slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_curt`
--
ALTER TABLE `book_curt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cancelation_policies`
--
ALTER TABLE `cancelation_policies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `centers`
--
ALTER TABLE `centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coaches`
--
ALTER TABLE `coaches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coaching`
--
ALTER TABLE `coaching`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `coaching_programs`
--
ALTER TABLE `coaching_programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coaching_sport`
--
ALTER TABLE `coaching_sport`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `coach_bannar`
--
ALTER TABLE `coach_bannar`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courtground`
--
ALTER TABLE `courtground`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `court_bookings`
--
ALTER TABLE `court_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `disclaimers`
--
ALTER TABLE `disclaimers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollcourse`
--
ALTER TABLE `enrollcourse`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eventbookings`
--
ALTER TABLE `eventbookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_eventbooking_tournament` (`tournament_id`),
  ADD KEY `fk_eventbooking_slot` (`slot_id`);

--
-- Indexes for table `events_announcements`
--
ALTER TABLE `events_announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gate_passes`
--
ALTER TABLE `gate_passes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nahata_sports_complex`
--
ALTER TABLE `nahata_sports_complex`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `privacy_policies`
--
ALTER TABLE `privacy_policies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `qrs`
--
ALTER TABLE `qrs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `scanned_passes`
--
ALTER TABLE `scanned_passes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sports`
--
ALTER TABLE `sports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_parent_features`
--
ALTER TABLE `student_parent_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `summary_book`
--
ALTER TABLE `summary_book`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tournament`
--
ALTER TABLE `tournament`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tournament_slots`
--
ALTER TABLE `tournament_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tournament` (`tournament_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `venue_amenities`
--
ALTER TABLE `venue_amenities`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `venue_banner`
--
ALTER TABLE `venue_banner`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `venue_court`
--
ALTER TABLE `venue_court`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `venue_sports`
--
ALTER TABLE `venue_sports`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `visitor_passes`
--
ALTER TABLE `visitor_passes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aboutus`
--
ALTER TABLE `aboutus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `about_us_centers`
--
ALTER TABLE `about_us_centers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `all_venues`
--
ALTER TABLE `all_venues`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `batch`
--
ALTER TABLE `batch`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=203;

--
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `blocked_slots`
--
ALTER TABLE `blocked_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `book_curt`
--
ALTER TABLE `book_curt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `cancelation_policies`
--
ALTER TABLE `cancelation_policies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `centers`
--
ALTER TABLE `centers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `coaches`
--
ALTER TABLE `coaches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `coaching`
--
ALTER TABLE `coaching`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `coaching_programs`
--
ALTER TABLE `coaching_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `coaching_sport`
--
ALTER TABLE `coaching_sport`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `coach_bannar`
--
ALTER TABLE `coach_bannar`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `courtground`
--
ALTER TABLE `courtground`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `court_bookings`
--
ALTER TABLE `court_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `disclaimers`
--
ALTER TABLE `disclaimers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `enrollcourse`
--
ALTER TABLE `enrollcourse`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `eventbookings`
--
ALTER TABLE `eventbookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `events_announcements`
--
ALTER TABLE `events_announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `gate_passes`
--
ALTER TABLE `gate_passes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `nahata_sports_complex`
--
ALTER TABLE `nahata_sports_complex`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `privacy_policies`
--
ALTER TABLE `privacy_policies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `qrs`
--
ALTER TABLE `qrs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `scanned_passes`
--
ALTER TABLE `scanned_passes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `sports`
--
ALTER TABLE `sports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `student_parent_features`
--
ALTER TABLE `student_parent_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `summary_book`
--
ALTER TABLE `summary_book`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tournament`
--
ALTER TABLE `tournament`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tournament_slots`
--
ALTER TABLE `tournament_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=205;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=297;

--
-- AUTO_INCREMENT for table `venue_amenities`
--
ALTER TABLE `venue_amenities`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `venue_banner`
--
ALTER TABLE `venue_banner`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `venue_court`
--
ALTER TABLE `venue_court`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `venue_sports`
--
ALTER TABLE `venue_sports`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `visitor_passes`
--
ALTER TABLE `visitor_passes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `batch`
--
ALTER TABLE `batch`
  ADD CONSTRAINT `batch_ibfk_1` FOREIGN KEY (`sport_id`) REFERENCES `sports` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `eventbookings`
--
ALTER TABLE `eventbookings`
  ADD CONSTRAINT `fk_eventbooking_slot` FOREIGN KEY (`slot_id`) REFERENCES `tournament_slots` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_eventbooking_tournament` FOREIGN KEY (`tournament_id`) REFERENCES `tournament` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tournament_slots`
--
ALTER TABLE `tournament_slots`
  ADD CONSTRAINT `fk_tournament` FOREIGN KEY (`tournament_id`) REFERENCES `tournament` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
