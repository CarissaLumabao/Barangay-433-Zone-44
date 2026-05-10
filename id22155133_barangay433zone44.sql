-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2026 at 09:13 AM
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
-- Database: `id22155133_barangay433zone44`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `forwho` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `activity_log`
--

INSERT INTO `activity_log` (`id`, `user_id`, `message`, `forwho`, `timestamp`) VALUES
(1, 12, 'Jeremie A. Albaña Requested The Certificate \'First Time Job Seeker\'.', 'admin', '2024-06-18 00:25:11'),
(2, 12, 'Jeremie A. Albaña Requested the Certificate \'Business Permit\'.', 'admin', '2024-06-18 00:39:30'),
(3, 12, 'Jeremie A. Albaña Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2024-06-18 03:21:54'),
(4, 12, 'Your request for file id:  \'\', has been Accepted.', 'user', '2024-06-18 03:25:28'),
(5, 12, 'Your request for file id: 55 \'\', has been Accepted.', 'user', '2024-06-18 03:27:36'),
(6, 12, 'Your request for file id: 54 \'First Time Job Seeker\', has been Accepted.', 'user', '2024-06-18 03:29:10'),
(7, 12, 'Your request for \'Certificate of Indigency\' (id:56), has been Scheduled For Pickup.', 'user', '2024-06-18 03:36:42'),
(8, 12, 'Your request for \'Business Permit\' (id:55), has been Scheduled For Pickup.', 'user', '2024-06-18 04:11:33'),
(9, 12, 'Your request for \'First Time Job Seeker\' (id:54), has been Scheduled For Pickup.', 'user', '2024-06-18 04:15:51'),
(10, 12, 'Your request for \'Barangay Clearance\' (id:53), has been Denied.', 'user', '2024-06-18 04:18:22'),
(11, 12, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2024-06-18 04:29:12'),
(12, 12, 'User JEREMIE A. ALBAñA have claimed the request for \'\',  Succesfully.', 'admin', '2024-06-18 04:29:12'),
(13, 12, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2024-06-18 04:29:37'),
(14, 12, 'User JEREMIE A. ALBAñA have claimed the request for \'\',  Succesfully.', 'admin', '2024-06-18 04:29:37'),
(15, 12, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2024-06-18 04:31:45'),
(16, 12, 'User JEREMIE A. ALBAñA have claimed the request for \'\',  Succesfully.', 'admin', '2024-06-18 04:31:45'),
(17, 12, 'Jeremie A. Albaña Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2024-07-11 16:51:21'),
(18, 12, 'Your request for \'First Time Job Seeker\', has been Accepted.', 'user', '2024-07-11 16:53:08'),
(19, 12, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2024-07-11 16:53:17'),
(20, 12, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2024-07-11 04:53:24'),
(21, 12, 'User JEREMIE A. ALBAñA have claimed the request for \'\',  Succesfully.', 'admin', '2024-07-11 04:53:24'),
(22, 12, 'Your request for \'Barangay Clearance\', has been Accepted.', 'user', '2024-07-18 05:49:04'),
(23, 13, 'Zhannien Mhay P. Catubigan Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2024-07-18 05:57:24'),
(24, 12, 'Your request for \'Barangay Clearance\', has been Denied.', 'user', '2024-07-18 06:09:56'),
(25, 13, 'Your request for \'First Time Job Seeker\', has been Accepted.', 'user', '2024-07-18 06:24:10'),
(26, 12, 'Your request for \'Barangay Clearance\', has been Accepted.', 'user', '2024-07-18 06:24:29'),
(27, 12, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2024-07-18 06:24:44'),
(28, 12, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2024-07-18 06:42:49'),
(29, 12, 'User Jeremie A. Albaña have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2024-07-18 06:42:49'),
(30, 14, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-03-14 05:04:17'),
(31, 14, 'Your request for \'Barangay Clearance\', has been Accepted.', 'user', '2025-03-14 05:06:34'),
(32, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 04:38:25'),
(33, 15, 'Your request for \'Barangay Clearance\', has been Accepted.', 'user', '2025-04-30 04:38:53'),
(34, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 05:02:22'),
(35, 15, 'Your request for \'First Time Job Seeker\', has been Accepted.', 'user', '2025-04-30 05:10:05'),
(36, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-04-30 05:29:45'),
(37, 15, 'Your request for \'Business Permit\', has been Accepted.', 'user', '2025-04-30 05:29:54'),
(38, 15, 'Your request for \'Business Permit\', has been Denied.', 'user', '2025-04-30 05:35:05'),
(39, 15, 'Katrina B. Fabi Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2025-04-30 05:35:28'),
(40, 15, 'Your request for \'Certificate of Indigency\', has been Accepted.', 'user', '2025-04-30 05:43:50'),
(41, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 06:08:05'),
(42, 15, 'Your request for \'Barangay Clearance\', has been Accepted.', 'user', '2025-04-30 06:08:12'),
(43, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 06:39:54'),
(44, 15, 'Your request for \'First Time Job Seeker\', has been Accepted by admin123.', 'user', '2025-04-30 06:53:17'),
(45, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 06:54:08'),
(46, 15, 'Your request for \'Barangay Clearance\', has been Accepted by admin123.', 'user', '2025-04-30 06:54:17'),
(47, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 06:56:19'),
(48, 15, 'Your request for \'First Time Job Seeker\', has been Accepted by admin123.', 'user', '2025-04-30 06:56:26'),
(49, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:01:07'),
(50, 15, 'Your request for \'Barangay Clearance\', has been Accepted by .', 'user', '2025-04-30 07:01:17'),
(51, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-04-30 07:06:40'),
(52, 15, 'Your request for \'Business Permit\', has been Accepted by .', 'user', '2025-04-30 07:06:48'),
(53, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:07:36'),
(54, 15, 'Your request for \'Barangay Clearance\', has been Accepted.', 'user', '2025-04-30 07:07:43'),
(55, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:09:49'),
(56, 15, 'Your request for \'Barangay Clearance\', has been Accepted by admin123.', 'user', '2025-04-30 07:09:57'),
(57, 15, 'Katrina B. Fabi Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2025-04-30 07:10:46'),
(58, 15, 'Your request for \'Certificate of Indigency\', has been Accepted by Unknown Admin.', 'user', '2025-04-30 07:17:49'),
(59, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:21:41'),
(60, 15, 'Your request for \'Barangay Clearance\', has been Accepted by Unknown Admin.', 'user', '2025-04-30 07:21:48'),
(61, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:22:49'),
(62, 15, 'Your request for \'Barangay Clearance\', has been Accepted by Unknown Admin.', 'user', '2025-04-30 07:22:56'),
(63, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 07:25:15'),
(64, 15, 'Your request for \'First Time Job Seeker\', has been Accepted by Unknown Admin.', 'user', '2025-04-30 07:25:22'),
(65, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:25:51'),
(66, 15, 'Your request for \'Barangay Clearance\', has been Accepted by Unknown Admin.', 'user', '2025-04-30 07:25:58'),
(67, 15, 'Katrina B. Fabi Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2025-04-30 07:27:51'),
(68, 15, 'Your request for \'Certificate of Indigency\', has been Accepted by Unknown Admin.', 'user', '2025-04-30 07:28:01'),
(69, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-04-30 07:30:46'),
(70, 15, 'Your request for \'Business Permit\' has been accepted by Unknown Admin.', 'user', '2025-04-30 07:30:51'),
(71, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:31:29'),
(72, 15, 'Your request for \'Barangay Clearance\' has been accepted by Unknown Admin.', 'user', '2025-04-30 07:31:33'),
(73, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 07:34:25'),
(74, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Unknown Admin.', 'user', '2025-04-30 07:34:31'),
(75, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:37:40'),
(76, 15, 'Your request for \'Barangay Clearance\' has been accepted by Unknown Admin.', 'user', '2025-04-30 07:37:45'),
(77, 15, 'Katrina B. Fabi Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2025-04-30 07:45:58'),
(78, 15, 'Your request for \'Certificate of Indigency\' has been accepted by Unknown Admin.', 'user', '2025-04-30 07:46:03'),
(79, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 07:54:26'),
(80, 15, 'Your request for \'Barangay Clearance\' has been accepted by Unknown Admin.', 'user', '2025-04-30 07:54:32'),
(81, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 07:56:25'),
(82, 15, 'Your request for \'First Time Job Seeker\' has been accepted by .', 'user', '2025-04-30 07:56:29'),
(83, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 11:43:08'),
(84, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat.', 'user', '2025-04-30 11:43:42'),
(85, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 11:45:30'),
(86, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Yuri (Secretary).', 'user', '2025-04-30 11:48:19'),
(87, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 11:53:25'),
(88, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Secretary).', 'user', '2025-04-30 11:53:39'),
(89, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-04-30 11:53:48'),
(90, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 11:56:14'),
(91, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Secretary).', 'user', '2025-04-30 11:56:30'),
(92, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-04-30 12:04:21'),
(93, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-04-30 12:05:34'),
(94, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Kagawad).', 'user', '2025-04-30 12:09:35'),
(95, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-04-30 12:15:29'),
(96, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Kagawad).', 'user', '2025-04-30 12:15:38'),
(97, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-04-30 12:53:36'),
(98, 15, 'Katrina B. Fabi Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2025-04-30 13:13:24'),
(99, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-01 05:02:14'),
(100, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-01 05:13:29'),
(101, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Kagawad).', 'user', '2025-05-01 05:17:06'),
(102, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-01 05:52:29'),
(103, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-01 05:52:46'),
(104, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 06:07:05'),
(105, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-01 06:07:41'),
(106, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 06:07:55'),
(107, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-01 06:26:59'),
(108, 15, 'Katrina B. Fabi Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2025-05-01 07:14:39'),
(109, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-04-30 19:29:34'),
(110, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-04-30 19:29:34'),
(111, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-05-01 07:30:11'),
(112, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-05-01 07:39:52'),
(113, 15, 'Your request for \'Business Permit\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 07:40:07'),
(114, 15, 'Katrina B. Fabi Requested the Certificate \'Certificate of Indigency\'.', 'admin', '2025-05-01 07:40:44'),
(115, 15, 'Your request for \'Certificate of Indigency\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 07:40:53'),
(116, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-01 07:41:22'),
(117, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 07:41:31'),
(118, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup by Kat.', 'user', '2025-05-01 07:58:13'),
(119, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-01 08:02:53'),
(120, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 08:03:01'),
(121, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup by Kat.', 'user', '2025-05-01 08:05:58'),
(122, 15, 'Your request for \'Certificate of Indigency\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-01 17:29:19'),
(123, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-01 17:31:25'),
(124, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 17:31:32'),
(125, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-01 17:32:01'),
(126, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-05-01 23:20:41'),
(127, 15, 'Your request for \'Business Permit\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-01 23:20:51'),
(128, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 00:07:00'),
(129, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 00:08:29'),
(130, 15, 'Your request for \'Barangay Clearance\' has been accepted by Yuri (Barangay Kagawad).', 'user', '2025-05-02 00:08:38'),
(131, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 00:08:58'),
(132, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 00:10:14'),
(133, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 00:10:25'),
(134, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 00:10:39'),
(135, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 00:12:47'),
(136, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 00:12:56'),
(137, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 00:13:15'),
(138, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 00:14:48'),
(139, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Captain).', 'user', '2025-05-02 00:14:56'),
(140, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 00:15:49'),
(141, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 00:16:00'),
(142, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 00:16:28'),
(143, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 00:17:30'),
(144, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Kagawad).', 'user', '2025-05-02 00:17:44'),
(145, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 00:18:00'),
(146, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 00:22:14'),
(147, 15, 'Your request for \'Barangay Clearance\' has been accepted by Yuri (Barangay Kagawad).', 'user', '2025-05-02 00:28:36'),
(148, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 00:28:53'),
(149, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 00:49:11'),
(150, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 00:49:20'),
(151, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 00:52:44'),
(152, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 00:52:44'),
(153, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 00:52:43'),
(154, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 01:01:21'),
(155, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 01:01:29'),
(156, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup. Handled by , .', 'user', '2025-05-02 01:01:45'),
(157, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 01:10:22'),
(158, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 01:10:32'),
(159, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 01:28:17'),
(160, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 01:39:08'),
(161, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 01:39:21'),
(162, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 01:39:36'),
(163, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 01:42:07'),
(164, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 01:42:16'),
(165, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 01:42:31'),
(166, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 01:50:19'),
(167, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 01:50:29'),
(168, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 01:53:08'),
(169, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 01:54:21'),
(170, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 01:54:48'),
(171, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 01:55:10'),
(172, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 01:57:35'),
(173, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 01:57:55'),
(174, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 01:58:08'),
(175, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 02:00:59'),
(176, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Yuri (Secretary).', 'user', '2025-05-02 02:01:10'),
(177, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-05-02 02:14:49'),
(178, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 02:33:41'),
(179, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 02:33:51'),
(180, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-05-02 02:42:41'),
(181, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-05-02 02:42:43'),
(182, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 02:43:37'),
(183, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 02:43:46'),
(184, 15, 'Your request for \'Barangay Clearance\', has been Denied.', 'user', '2025-05-02 02:52:33'),
(185, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 03:10:48'),
(186, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 03:12:08'),
(187, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 03:13:00'),
(188, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 03:16:31'),
(189, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Yuri (Secretary).', 'user', '2025-05-02 03:16:41'),
(190, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 03:21:41'),
(191, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 03:21:50'),
(192, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-05-02 03:23:21'),
(193, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-05-02 03:23:22'),
(194, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 03:30:25'),
(195, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 03:30:32'),
(196, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 03:31:55'),
(197, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 03:32:04'),
(198, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 12:21:50'),
(199, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 12:22:04'),
(200, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-05-02 12:22:36'),
(201, 15, 'Your request for \'First Time Job Seeker\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 12:22:45'),
(202, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-05-02 12:23:48'),
(203, 15, 'Your request for \'Business Permit\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 12:23:55'),
(204, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 12:27:09'),
(205, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 12:27:22'),
(206, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 12:33:08'),
(207, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 12:34:13'),
(208, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 12:43:02'),
(209, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 12:43:12'),
(210, 15, 'Your request for \'Barangay Clearance\', has been Denied.', 'user', '2025-05-02 12:43:26'),
(211, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 12:50:43'),
(212, 15, 'Your request for \'Barangay Clearance\' has been accepted by Kat (Barangay Kagawad).', 'user', '2025-05-02 12:50:52'),
(213, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 12:57:01'),
(214, 15, 'Your request for \'Barangay Clearance\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-05-02 13:00:39'),
(215, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 13:01:02'),
(216, 15, 'Your request for \'Barangay Clearance\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-05-02 13:26:55'),
(217, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 13:27:35'),
(218, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 13:29:08'),
(219, 15, 'Your request for \'Barangay Clearance\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-05-02 13:38:52'),
(220, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 13:46:24'),
(221, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 14:16:21'),
(222, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-05-02 14:16:39'),
(223, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 14:41:42'),
(224, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 14:58:31'),
(225, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-05-02 14:58:40'),
(226, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 14:58:52'),
(227, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 15:11:45'),
(228, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-05-02 15:11:54'),
(229, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 15:55:33'),
(230, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 15:58:19'),
(231, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-05-02 15:58:28'),
(232, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 16:01:27'),
(233, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 16:02:55'),
(234, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-05-02 16:03:04'),
(235, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 16:04:54'),
(236, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 16:06:51'),
(237, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-05-02 16:07:01'),
(238, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-05-02 16:07:13'),
(239, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-05-02 16:17:21'),
(240, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-05-02 16:17:31'),
(241, 15, 'Your request for \'Barangay Clearance\', has been Denied.', 'user', '2025-05-02 16:17:41'),
(242, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-06-01 11:09:20'),
(243, 15, 'Your request for \'First Time Job Seeker\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-06-01 11:35:50'),
(244, 15, 'Your request for \'First Time Job Seeker\', has been Scheduled For Pickup.', 'user', '2025-06-01 11:35:59'),
(245, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-06-08 07:09:50'),
(246, 15, 'Your request for \'Business Permit\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-06-14 09:48:09'),
(247, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup.', 'user', '2025-06-14 09:48:32'),
(248, 15, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2025-06-13 21:48:46'),
(249, 15, 'User KATRINA B. FABI have claimed the request for \'\',  Succesfully.', 'admin', '2025-06-13 21:48:46'),
(250, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 09:57:15'),
(251, 15, 'Your request for \'Barangay Clearance\' has been accepted by KAYCE ALMAJOSE (Barangay Kagawad).', 'user', '2025-06-14 09:57:58'),
(252, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 10:00:57'),
(253, 15, 'Your request for \'Barangay Clearance\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 16:11:40'),
(254, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-06-14 16:11:48'),
(255, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-15 04:12:02'),
(256, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-15 04:12:02'),
(257, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 16:13:29'),
(258, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-06-14 16:13:39'),
(259, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-06-14 16:13:46'),
(260, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-15 04:13:57'),
(261, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-15 04:13:57'),
(262, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 16:15:36'),
(263, 15, 'Your request for \'Barangay Clearance\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 16:15:43'),
(264, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-06-14 16:15:51'),
(265, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-15 04:15:59'),
(266, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-15 04:15:59'),
(267, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 16:17:34'),
(268, 15, 'Your request for \'Barangay Clearance\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 16:17:43'),
(269, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-06-14 16:17:54'),
(270, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-15 04:18:02'),
(271, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-15 04:18:02'),
(272, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 16:28:38'),
(273, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-06-14 16:29:28'),
(274, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-06-14 16:29:43'),
(275, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-15 04:29:54'),
(276, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-15 04:29:54'),
(277, 15, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2025-06-15 04:30:43'),
(278, 15, 'User KATRINA B. FABI have claimed the request for \'\',  Succesfully.', 'admin', '2025-06-15 04:30:43'),
(279, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 16:36:04'),
(280, 15, 'Your request for \'Barangay Clearance\' has been accepted by MARICAR TAPANG (Secretary).', 'user', '2025-06-14 16:36:24'),
(281, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-06-14 16:36:37'),
(282, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-15 04:36:47'),
(283, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-15 04:36:47'),
(284, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-15 04:41:28'),
(285, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-15 04:41:28'),
(286, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-06-14 17:08:18'),
(287, 15, 'Your request for \'Business Permit\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 17:08:38'),
(288, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup.', 'user', '2025-06-14 17:09:41'),
(289, 15, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2025-06-14 17:09:52'),
(290, 15, 'User KATRINA B. FABI have claimed the request for \'\',  Succesfully.', 'admin', '2025-06-14 17:09:52'),
(291, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-06-14 17:10:35'),
(292, 15, 'Your request for \'Business Permit\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 17:14:45'),
(293, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup.', 'user', '2025-06-14 17:14:56'),
(294, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup.', 'user', '2025-06-14 17:14:57'),
(295, 15, 'You\'ve claimed your request for \'\', Succesfully.', 'user', '2025-06-14 17:15:11'),
(296, 15, 'User KATRINA B. FABI have claimed the request for \'\',  Succesfully.', 'admin', '2025-06-14 17:15:11'),
(297, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-06-14 17:22:25'),
(298, 15, 'Your request for \'Business Permit\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 17:22:35'),
(299, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup.', 'user', '2025-06-14 17:22:46'),
(300, 15, 'You\'ve claimed your request for \'Business Permit\', Succesfully.', 'user', '2025-06-14 17:27:29'),
(301, 15, 'User KATRINA B. FABI have claimed the request for \'Business Permit\',  Succesfully.', 'admin', '2025-06-14 17:27:29'),
(302, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-06-14 17:33:42'),
(303, 15, 'Your request for \'Business Permit\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 17:33:56'),
(304, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup.', 'user', '2025-06-14 17:34:16'),
(305, 15, 'You\'ve claimed your request for \'Business Permit\', Succesfully.', 'user', '2025-06-14 17:34:42'),
(306, 15, 'User KATRINA B. FABI have claimed the request for \'Business Permit\',  Succesfully.', 'admin', '2025-06-14 17:34:42'),
(307, 15, 'You\'ve claimed your request for \'Business Permit\', Succesfully.', 'user', '2025-06-14 17:37:05'),
(308, 15, 'User KATRINA B. FABI have claimed the request for \'Business Permit\',  Succesfully.', 'admin', '2025-06-14 17:37:05'),
(309, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-14 18:03:35'),
(310, 15, 'Your request for \'Barangay Clearance\' has been accepted by JUDE GARCIA (Barangay Chairman).', 'user', '2025-06-14 18:03:51'),
(311, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-06-14 18:03:58'),
(312, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:04:07'),
(313, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:04:07'),
(314, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:05:10'),
(315, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:05:10'),
(316, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:05:47'),
(317, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:05:47'),
(318, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:06:31'),
(319, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:06:31'),
(320, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:10:21'),
(321, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:10:21'),
(322, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:13:13'),
(323, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:13:13'),
(324, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:16:09'),
(325, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:16:09'),
(326, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-06-14 18:18:47'),
(327, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-06-14 18:18:47'),
(328, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-16 02:46:01'),
(329, 15, 'Your request for \'Barangay Clearance\' has been accepted by admin123.', 'user', '2025-06-20 15:30:46'),
(330, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-20 15:49:40'),
(331, 15, 'Your request for \'Barangay Clearance\', has been Accepted.', 'user', '2025-06-21 10:18:57'),
(332, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-06-21 10:29:03'),
(333, 15, 'Your request for \'Barangay Clearance\' has been accepted by admin.', 'user', '2025-06-21 10:48:11'),
(334, 15, 'Your request for \'Barangay Clearance\' has been Denied.', 'user', '2025-06-21 11:24:49'),
(335, 15, 'Katrina B. Fabi Requested the Certificate \'Business Permit\'.', 'admin', '2025-06-21 11:44:59'),
(336, 15, 'Your request for \'Business Permit\' has been accepted by admin.', 'user', '2025-06-21 11:45:34'),
(337, 15, 'Your request for \'Business Permit\', has been Scheduled For Pickup.', 'user', '2025-06-21 11:47:05'),
(338, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-07-02 03:16:24'),
(339, 15, 'Your request for \'Barangay Clearance\' has been accepted by spradmin.', 'user', '2025-07-02 07:22:24'),
(340, 15, 'Your request for \'Barangay Clearance\', has been Scheduled For Pickup.', 'user', '2025-07-02 07:22:38'),
(341, 15, 'You\'ve claimed your request for \'Barangay Clearance\', Succesfully.', 'user', '2025-07-01 19:23:07'),
(342, 15, 'User Katrina B. Fabi have claimed the request for \'Barangay Clearance\',  Succesfully.', 'admin', '2025-07-01 19:23:07'),
(343, 15, 'Katrina B. Fabi Requested the Certificate \'First Time Job Seeker\'.', 'admin', '2025-07-02 07:24:13'),
(344, 15, 'Your request for \'First Time Job Seeker\' has been accepted by spradmin.', 'user', '2025-07-03 02:32:56'),
(345, 15, 'Katrina B. Fabi Requested the Certificate \'Barangay Clearance\'.', 'admin', '2025-07-03 02:35:43');

-- --------------------------------------------------------

--
-- Table structure for table `officials`
--

CREATE TABLE `officials` (
  `id` int(15) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `officials`
--

INSERT INTO `officials` (`id`, `name`, `position`, `photo`) VALUES
(11, 'JUDE GARCIA', 'Barangay Chairman', 'chairman.png'),
(12, 'TRISHALAYNE DEL MUNDO', 'SK Chairman', 'skchairman.png'),
(13, 'KAYCE ALMAJOSE', 'Barangay Kagawad', 'kagawad1.png'),
(15, 'MELCHOR LEAÑO', 'Barangay Kagawad', 'kagawad3.png'),
(16, 'IRENE GARCIA', 'Barangay Kagawad', 'kagawad4.png'),
(17, 'LILITO LASMARIAS', 'Barangay Kagawad', 'kagawad5.png'),
(18, 'MARK ANTHONY ALMA-JOSE', 'Barangay Kagawad', 'kagawad6.png'),
(19, 'JOSEPH HIZON', 'Barangay Kagawad', 'kagawad8.png'),
(20, 'JONATHAN ARIS', 'Barangay Kagawad', 'kagawad2.png'),
(21, 'MARICAR TAPANG', 'Secretary', '');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset`
--

CREATE TABLE `password_reset` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `password_reset`
--

INSERT INTO `password_reset` (`id`, `email`, `token`, `expires`, `created_at`) VALUES
(1, 'albana.jeremie.bscs@gmail.com', '5eb453476f2d4f34f686dd2ac8f5cbdf095c4faf4bf4a1e3deb6576df17a8521', 1716922770, '2024-05-28 18:29:31'),
(10, 'espiritu.ma.bscs@gmail.com', '87d48ca993154875899179244a5eb80ef84de51e2a68c8d103af45a3d3f6a485', 1717042925, '2024-05-30 03:52:05'),
(11, 'espiritu.ma.bscs@gmail.com', '668e4069306516819d50a3865b209d132e5931cfe6de02c9fad51ae5badc63a9', 1717042926, '2024-05-30 03:52:07'),
(12, 'espiritu.ma.bscs@gmail.com', 'ced57612ce153578dd5d97f07f19fb89d9074a21cf39adfe51dc6aca5e3eeaea', 1717042947, '2024-05-30 03:52:27'),
(14, 'albana.jeremie.bscs@gmail.com', 'aec1fe870280ab6696968c0ea5fdc6c208471a79a14871bf8dc5f648aa29afff', 1717122460, '2024-05-31 01:57:41'),
(16, 'fabikatrina88@gmail.com', 'b89f7baf0f6bb2381b259d6540b8b95897bfd6114e64e91fbb74fe79c4fd592b', 1778311974, '2026-05-09 07:02:54');

-- --------------------------------------------------------

--
-- Table structure for table `server`
--

CREATE TABLE `server` (
  `id` int(15) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `code_expiry` datetime DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `server`
--

INSERT INTO `server` (`id`, `username`, `password`, `email`, `phone_number`, `verification_code`, `code_expiry`, `role`) VALUES
(1, 'admin123', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', NULL, NULL, NULL, NULL, NULL),
(3, 'admin', '$2y$10$UGigzr.4.w86M0zGlj4/CO/.kjz5axW0wgI2kaUo2P1rHRBo1SjHG', 'brgy433@gmail.com', '0912-346-5678', NULL, NULL, 'admin'),
(6, 'spradmin', '$2y$10$eQU.eU.28o57V1ItDwRpze8Q041i/NjFOze.ZFawzFeogv5Iu6iX2', NULL, NULL, NULL, NULL, 'superadmin'),
(7, 'katerpii', '$2y$10$21vVplz4C29JUZVcaQMNdOpgvBap6MvgCY40z1FMnfm/rpTfd4Lui', NULL, NULL, NULL, NULL, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(15) NOT NULL,
  `last_name` varchar(225) NOT NULL,
  `first_name` varchar(225) NOT NULL,
  `mid_name` varchar(225) NOT NULL,
  `suffix` varchar(20) NOT NULL,
  `birthdate` date NOT NULL,
  `age` int(12) NOT NULL,
  `birthplace` varchar(225) NOT NULL,
  `sex` varchar(225) NOT NULL,
  `status` varchar(225) NOT NULL,
  `religion` varchar(225) NOT NULL,
  `address` longtext NOT NULL,
  `city` mediumtext NOT NULL,
  `zip` varchar(225) NOT NULL,
  `citizenship` varchar(225) NOT NULL,
  `contact` varchar(225) NOT NULL,
  `tel` varchar(225) DEFAULT NULL,
  `email` varchar(225) NOT NULL,
  `username` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `last_name`, `first_name`, `mid_name`, `suffix`, `birthdate`, `age`, `birthplace`, `sex`, `status`, `religion`, `address`, `city`, `zip`, `citizenship`, `contact`, `tel`, `email`, `username`, `password`) VALUES
(12, 'Albaña', 'Jeremie', 'A', '', '2001-03-22', 23, 'Manila', 'male', 'Single', 'Catholic', '26 General Tirona, Bagong 2375', 'Caloocan', '1400', 'Filipino', '09167828232', '', 'albana.jeremie.bscs@gmail.com', 'jems123', '$2y$10$n.Hu.TaNf39lDCZIR/ellOLtv7EHHejyVYuSSPLIHhEIGV.SGcf5e'),
(13, 'Catubigan', 'Zhannien Mhay', 'Padogdog', '', '2002-01-07', 22, 'Pasig City', 'female', 'Single', 'Born Again', 'Tawiran St', 'Manila', '1008', 'Filipino', '09339654127', '', 'zhanniencatubigan@gmail.com', 'zhannienmhay', '$2y$10$p8wS.D2gjdlRFHXj0YqisuYDH/r7FM4G4Ghj/jw4Dt0oHBazGEoZO'),
(15, 'Fabi', 'Katrina', 'Bongos', '', '2003-09-18', 21, 'Marikina City', 'female', 'Single', 'Catholic', 'Champaca 1', 'Marikina City', '1800', 'Filipino', '09999999999', '', 'fabikatrina88@gmail.com', 'katerpillar', '$2y$10$WRe7CHiXD8kMqDLXd9gj4.4aXolTHr9WT1UCY9M/uSsUa865DDVTK'),
(16, 'Cruz', 'David', 'Ramos', '', '1998-03-20', 27, 'Quezon City', 'Male', 'Single', 'Roman Catholic', '789 Kalayaan Ave, Brgy. Central', 'Quezon City', '1100', 'Filipino', '09171112223', NULL, 'david.cruz@email.com', 'davidcruz', 'K5$'),
(17, 'Rivera', 'Grace', 'Lim', '', '1992-06-01', 33, 'Pasig City', 'Female', 'Married', 'Born Again Christian', '101 Emerald St, Brgy. San Antonio', 'Pasig City', '1600', 'Filipino', '09203334445', '8631-7890', 'grace.rivera@email.com', 'gracer', 'L6%'),
(18, 'Hernandez', 'Mark Anthony', 'Santiago', '', '1987-09-05', 37, 'Taguig City', 'Male', 'Married', 'Roman Catholic', '23 Sunflower Blvd, Brgy. Fort Bonifacio', 'Taguig City', '1634', 'Filipino', '09985556667', NULL, 'mark.h@email.com', 'markh', 'M7^'),
(19, 'Bautista', 'Sophia', 'Torres', '', '2000-01-15', 25, 'Mandaluyong City', 'Female', 'Single', 'Iglesia ni Cristo', '456 Acacia Road, Brgy. Highway Hills', 'Mandaluyong City', '1550', 'Filipino', '09397778889', '8532-1234', 'sophia.b@email.com', 'sophiab', 'N8&'),
(20, 'Gonzales', 'Christian', 'Dela Vega', '', '1979-04-10', 46, 'Manila', 'Male', 'Married', 'Roman Catholic', '78 Mabini St, Brgy. 660-A', 'Manila', '1000', 'Filipino', '09279990001', NULL, 'christian.g@email.com', 'christiang', 'O9*'),
(21, 'Alvarez', 'Nicole Anne', 'Lopez', '', '1994-11-28', 30, 'Paranaque City', 'Female', 'Single', 'Protestant', '12 Jupiter St, Brgy. BF Homes', 'Paranaque City', '1700', 'Filipino', '09151234567', '8828-9876', 'nicole.a@email.com', 'nicolea', 'P0!'),
(22, 'Flores', 'Kenneth', 'Santos', '', '1983-02-03', 42, 'Caloocan City', 'Male', 'Married', 'Roman Catholic', '345 Rizal Ave Ext, Brgy. 120', 'Caloocan City', '1400', 'Filipino', '09082233445', NULL, 'kenneth.f@email.com', 'kennethf', 'Q1@'),
(23, 'Castro', 'Angelica', 'Reyes', '', '2002-07-22', 22, 'Makati City', 'Female', 'Single', 'Roman Catholic', '56 Ayala Ave, Brgy. Bel-Air', 'Makati City', '1209', 'Filipino', '09456677889', '8810-5678', 'angelica.c@email.com', 'angelicac', 'R2#'),
(24, 'Ramos', 'Francis', 'Lim', '', '1970-12-01', 54, 'Pasay City', 'Male', 'Married', 'Born Again Christian', '90 Roxas Blvd, Brgy. 76', 'Pasay City', '1300', 'Filipino', '09191110000', NULL, 'francis.r@email.com', 'francisr', 'S3$'),
(25, 'Medina', 'Joyce', 'Garcia', '', '1991-05-10', 34, 'San Juan City', 'Female', 'Married', 'Roman Catholic', '12 N. Domingo St, Brgy. Balong Bato', 'San Juan City', '1500', 'Filipino', '09223334445', '8721-3456', 'joyce.m@email.com', 'joycem', 'T4%'),
(26, 'Santiago', 'Robert', 'Dizon', '', '1984-08-28', 40, 'Muntinlupa City', 'Male', 'Married', 'Protestant', '23 Alabang-Zapote Road, Brgy. Alabang', 'Muntinlupa City', '1770', 'Filipino', '09095556667', NULL, 'robert.s@email.com', 'roberts', 'U5^'),
(27, 'Aquino', 'Michelle', 'Cruz', '', '1996-03-05', 29, 'Las Piñas City', 'Female', 'Single', 'Roman Catholic', '45 Pamplona St, Brgy. Pamplona Tres', 'Las Piñas City', '1740', 'Filipino', '09287778889', '8874-9012', 'michelle.a@email.com', 'michellea', 'V6&'),
(28, 'Corpuz', 'Daniel', 'David', '', '1989-10-17', 35, 'Malabon City', 'Male', 'Married', 'Iglesia ni Cristo', '67 Gen. Luna St, Brgy. Malabon', 'Malabon City', '1470', 'Filipino', '09189990001', NULL, 'daniel.c@email.com', 'danielc', 'W7*'),
(29, 'Lopez', 'Erica Jane', 'Salvador', '', '1997-01-22', 28, 'Navotas City', 'Female', 'Single', 'Roman Catholic', '89 Lapu-Lapu Ave, Brgy. Navotas East', 'Navotas City', '1485', 'Filipino', '09301122334', '8281-2345', 'erica.l@email.com', 'erical', 'X8!'),
(30, 'Reyes', 'Ana', 'Garcia', '', '1981-06-12', 44, 'Valenzuela City', 'Female', 'Married', 'Roman Catholic', '100 Maysan Road, Brgy. Maysan', 'Valenzuela City', '1440', 'Filipino', '09062233445', NULL, 'ana.r@email.com', 'anar', 'Y9@');

-- --------------------------------------------------------

--
-- Table structure for table `user_activty`
--

CREATE TABLE `user_activty` (
  `id` int(15) NOT NULL,
  `email` varchar(225) NOT NULL,
  `name` varchar(225) NOT NULL,
  `suffix` varchar(225) DEFAULT NULL,
  `file_code` varchar(225) NOT NULL,
  `file_id` int(11) NOT NULL,
  `status` varchar(225) NOT NULL,
  `timestamp` timestamp NULL DEFAULT NULL,
  `date_issued` timestamp NULL DEFAULT NULL,
  `date_denied` timestamp NULL DEFAULT NULL,
  `deny_reason` varchar(225) DEFAULT NULL,
  `reason` longtext NOT NULL,
  `denied_by` varchar(255) DEFAULT NULL,
  `address` longtext NOT NULL,
  `birthdate` date DEFAULT NULL,
  `age` int(20) NOT NULL,
  `reference_number` varchar(50) DEFAULT NULL,
  `b_name` varchar(225) DEFAULT NULL,
  `notified` tinyint(1) DEFAULT 0,
  `admin_name` varchar(255) DEFAULT NULL,
  `admin_position` varchar(255) DEFAULT NULL,
  `approved_by` varchar(255) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user_activty`
--

INSERT INTO `user_activty` (`id`, `email`, `name`, `suffix`, `file_code`, `file_id`, `status`, `timestamp`, `date_issued`, `date_denied`, `deny_reason`, `reason`, `denied_by`, `address`, `birthdate`, `age`, `reference_number`, `b_name`, `notified`, `admin_name`, `admin_position`, `approved_by`, `approved_at`) VALUES
(12, 'albana.jeremie.bscs@gmail.com', 'Jeremie A. Albaña', '', 'Business Permit', 51, 'Completed', '2024-06-17 23:06:26', '2024-06-17 11:08:05', NULL, NULL, 'Business Permits', NULL, '26 General Tirona, Bagong 2375', '2001-03-22', 23, 'REF17186368381251', 'Poster Store', 0, NULL, NULL, NULL, NULL),
(12, 'albana.jeremie.bscs@gmail.com', 'Jeremie A. Albaña', '', 'Business Permit', 52, 'Completed', '2024-06-17 23:11:18', '2024-06-17 11:11:52', NULL, NULL, 'Business Permits', NULL, '26 General Tirona, Bagong 2375', '2001-03-22', 23, 'REF17186370971252', 'Planned St', 0, NULL, NULL, NULL, NULL),
(12, 'albana.jeremie.bscs@gmail.com', 'Jeremie A. Albaña', '', 'Barangay Clearance', 53, 'Completed', '2024-07-18 06:23:50', '2024-07-18 06:42:49', NULL, '', 'Utility Services Applications', NULL, '26 General Tirona, Bagong 2375', '2001-03-22', 23, 'REF17212550841253', '', 0, NULL, NULL, NULL, NULL),
(12, 'albana.jeremie.bscs@gmail.com', 'Jeremie A. Albaña', '', 'First Time Job Seeker', 54, 'Completed', '2024-06-18 00:25:11', '2024-06-18 04:29:37', NULL, NULL, 'Employment', NULL, '26 General Tirona, Bagong 2375', '2001-03-22', 23, 'REF17186553511254', '', 0, NULL, NULL, NULL, NULL),
(12, 'albana.jeremie.bscs@gmail.com', 'Jeremie A. Albaña', '', 'Business Permit', 55, 'Completed', '2024-06-18 00:39:30', '2024-06-18 04:29:12', NULL, NULL, 'Employment', NULL, '26 General Tirona, Bagong 2375', '2001-03-22', 23, 'REF17186550931255', 'Ps Store', 0, NULL, NULL, NULL, NULL),
(12, 'albana.jeremie.bscs@gmail.com', 'Jeremie A. Albaña', '', 'Certificate of Indigency', 56, 'Completed', '2024-06-18 03:21:54', '2024-06-18 04:31:45', NULL, NULL, 'Loan Applications', NULL, '26 General Tirona, Bagong 2375', '2001-03-22', 23, 'REF17186530021256', '', 0, NULL, NULL, NULL, NULL),
(12, 'albana.jeremie.bscs@gmail.com', 'Jeremie A. Albaña', '', 'First Time Job Seeker', 57, 'Completed', '2024-07-11 16:51:21', '2024-07-11 04:53:24', NULL, NULL, 'Business Permits', NULL, '26 General Tirona, Bagong 2375', '2001-03-22', 23, 'REF17206879971257', '', 0, NULL, NULL, NULL, NULL),
(13, 'zhanniencatubigan@gmail.com', 'Zhannien Mhay P. Catubigan', '', 'First Time Job Seeker', 58, 'In Process', '2024-07-18 05:57:24', NULL, NULL, NULL, 'Employment', NULL, 'Tawiran St', '2002-01-07', 22, NULL, '', 0, NULL, NULL, NULL, NULL),
(15, 'fabikatrina88@gmail.com', 'Katrina B. Fabi', '', 'Business Permit', 159, 'For Pickup', '2025-06-21 11:44:59', NULL, NULL, NULL, 'Business Permits', NULL, 'Champaca', '2003-09-18', 21, 'REF175050642515159', 'Nissin Ramen', 0, 'admin', NULL, 'admin', '2025-06-21 11:47:05'),
(15, 'fabikatrina88@gmail.com', 'Katrina B. Fabi', '', 'Barangay Clearance', 160, 'Completed', '2025-07-02 03:16:24', '2025-07-01 19:23:07', NULL, NULL, 'Business Permits', NULL, 'Champaca 1', '2003-09-18', 21, 'REF175144095815160', '', 0, 'spradmin', NULL, 'spradmin', '2025-07-02 07:22:38'),
(15, 'fabikatrina88@gmail.com', 'Katrina B. Fabi', '', 'First Time Job Seeker', 161, 'In Process', '2025-07-02 07:24:13', NULL, NULL, NULL, 'Employment', NULL, 'Champaca 1', '2003-09-18', 21, NULL, '', 0, 'spradmin', NULL, NULL, NULL),
(15, 'fabikatrina88@gmail.com', 'Katrina B. Fabi', '', 'Barangay Clearance', 162, 'Pending', '2025-07-03 02:35:43', NULL, NULL, NULL, 'Employment', NULL, 'Champaca 1', '2003-09-18', 21, NULL, '', 0, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `officials`
--
ALTER TABLE `officials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset`
--
ALTER TABLE `password_reset`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `server`
--
ALTER TABLE `server`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`,`username`);

--
-- Indexes for table `user_activty`
--
ALTER TABLE `user_activty`
  ADD PRIMARY KEY (`file_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=346;

--
-- AUTO_INCREMENT for table `officials`
--
ALTER TABLE `officials`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `password_reset`
--
ALTER TABLE `password_reset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `server`
--
ALTER TABLE `server`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `user_activty`
--
ALTER TABLE `user_activty`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=163;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
