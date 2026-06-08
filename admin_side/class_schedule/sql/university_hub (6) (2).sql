-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 03:50 PM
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
-- Database: `university_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_log`
--

CREATE TABLE `admin_log` (
  `sr_no` int(11) NOT NULL,
  `admin_name` varchar(150) NOT NULL,
  `admin_pass` varchar(150) NOT NULL,
  `role` varchar(100) DEFAULT 'job_manager',
  `company_name` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_log`
--

INSERT INTO `admin_log` (`sr_no`, `admin_name`, `admin_pass`, `role`, `company_name`, `created_by`, `created_at`) VALUES
(2, 'Oroni', '0987654321@', 'employee_admin', NULL, NULL, '2025-09-04 15:23:37'),
(3, 'Sudipta', '$2y$10$wqhbyblTXov5T2y9hVlxL.q11b.Y.b8K1CJTMZeRA88mdHZQKwzGa', 'employee_admin', NULL, NULL, '2025-09-04 15:23:37'),
(4, 'superadmin', '$2y$10$GsrE6eRz/FHd1aCFkbHkz.pNzjjobLZm/cbBU2IGHqrIsfvqa7w8y', 'superadmin', 'System', NULL, '2025-09-04 15:23:37'),
(7, 'priya', '$2y$10$mK9chIXIfVHJcxugVFsuA.lHUQZQlu36R1nUN34UBaX9NSdYHyatG', 'employee_admin', 'TechBD', 4, '2025-09-04 15:47:48'),
(17, 'lupa', '$2y$10$LSaTJAQtbTixitsPUsk9LucfOO1Oj5Rxi6SmHn2ocBs/Vi2V8q7da', 'employee_admin', 'NEUB', 4, '2025-10-26 17:01:32'),
(19, 'Maymuna', '$2y$10$6aByzA4nSfd35UAgluMESupwuynBc93bKalA1t/at9gI7LlMzjg52', 'employee_admin', 'sabyasachi', 4, '2026-01-14 16:27:39'),
(31, 'mak', '$2y$10$Xk68AUAlPZWEysn2oicJJuMtyYPJ1HGH18ycsRP86wgmQ9gECebCa', 'event_manager', NULL, 4, '2026-01-15 07:44:40'),
(33, 'Alexa', '$2y$10$3qh/o0O5SUJmN2cyZzSQ0uIPA1BTwucAKHVAKBJhLzL04Ieik1ZYy', 'job_manager', 'HighTechIT', 4, '2026-01-15 09:38:55'),
(34, 'Alok', '$2y$10$m9xy4ZnSDKaNghOTsDmW0eC/zURk1cUrmBJZS4HGdD6jy7xVtK/QO', 'job_manager', 'IT_world', 4, '2026-01-15 09:40:23'),
(35, 'Sadaf', '$2y$10$R4Tsdfx6qF0eDzsS0hgIWOl.AIP24Non2PA8giOoSC52zEMN6SlQ6', 'event_manager', '', 4, '2026-01-16 19:59:32'),
(37, 'Yeasnim', '$2y$10$9w2XHcbBb7PtMiOPtnqv4urWAb/lQYvoCEfVAPUwilxvYZHDl5zK.', 'schedule_manager', '', 4, '2026-01-16 20:03:08'),
(38, 'lolita', '$2y$10$Cp4ZiYQ/UtuMm0uphXPU6u6zJx3DgAWZw2uT0MU.aI88TbaktJu1i', 'schedule_manager', '', 4, '2026-01-16 20:15:49'),
(39, 'Sonia', '$2y$10$huW4KNe74j1A0.yiEprEaObdwa8mr5bKXGhaN8b9uOdLnUGWU.3Iu', 'job_manager', 'Times IT', 4, '2026-01-18 15:36:12'),
(40, 'Mukta', '$2y$10$wpW4ch6DdwqP9bJTFxunXO5XNDm3zKL2DI9AN5My5l.FztdZ4oV2K', 'event_manager', '', 4, '2026-01-28 21:02:22'),
(41, 'Tonni', '$2y$10$3s/cFBDmEhro/6fOOSYmnOADFQUa.hXe6N7nQcyvEIQ6C.Ryxj9O2', 'schedule_manager', '', 4, '2026-01-29 14:15:06'),
(42, 'koli', '$2y$10$05T4X5Xu1hLOJyl/JaYOAeh6KzOnS8gXgcpMxywpXpU.kOS.x.AqG', 'event_manager', '', 4, '2026-01-29 15:12:25'),
(43, 'meherin', '$2y$10$0P8eTZnJDXsevGJqNKiMh.zKkpk3Ijk8grM/dBnas8Y4ZBT3fZNh6', 'content_manager', '', 4, '2026-01-29 15:13:35'),
(44, 'Nusrath', '$2y$10$R8DCI9I1qmZIjzYLAI0z/uKx3xBR6IcsNHyQToFuzagS99kBElFjG', 'event_manager', '', 4, '2026-01-30 20:25:16'),
(45, 'rakhi', '$2y$10$R/5EDu3jgD4uC2nOBOoR2OhzzalbSzEn1XeiXFZq.VFpgAfWKe0/i', 'contest_manager', '', 4, '2026-01-30 20:41:10'),
(46, 'Urmi', '$2y$10$WZ5lscNED8tIwOA3YQNTSu6wGTnmOib8hrivVaoHuF8//imGTl/LK', 'poll_manager', '', 4, '2026-01-30 21:08:36');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `temp_password` tinyint(1) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `name`, `email`, `password`, `role_id`, `is_active`, `temp_password`, `created_by`, `created_at`, `last_login`) VALUES
(1, 'System Administrator', 'superadmin@universe.edu', '$2y$10$WoZfDg.hWGrdc6SiXNtlCemkugEjNpEHAoOy0t34Nf.o4LnQ85/oS', 1, 1, 0, NULL, '2025-08-28 19:43:43', '2025-08-28 19:48:35');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `resume_path` varchar(255) DEFAULT NULL,
  `availability` varchar(255) DEFAULT NULL,
  `cover_letter` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `student_id`, `job_id`, `resume_path`, `availability`, `cover_letter`, `status`, `applied_at`, `updated_at`) VALUES
(34, 84, 5, '1756489580_Joydipx2 (1).pdf', 'Immediately', 'hashshshs', 'Approved', '2025-08-29 17:46:20', NULL),
(35, 84, 8, '1756491321_Joydipx.pdf', 'Flexible', 'hwhsh', 'Rejected', '2025-08-29 18:15:21', '2025-08-30 00:18:26'),
(36, 84, 14, '1757003147_English.pdf', 'Within 1 week', 'jsjsh', 'Pending', '2025-09-04 16:25:47', NULL),
(38, 89, 17, '1768673041_Resume.pdf', 'Immediately', 'gghg', 'Pending', '2026-01-17 18:04:01', NULL),
(39, 84, 18, '1768754190_Resume(1).pdf', 'Within 1 week', 'yeywyw', 'Approved', '2026-01-18 16:36:30', NULL),
(40, 84, 17, '1769859428_COMPUTER GRAPHICS LAB CSE-424.pdf', 'Within 1 week', 'jfjdj', 'Pending', '2026-01-31 11:37:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `admin_id`, `action`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'login_success', 'Successful login as super_admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 Edg/138.0.0.0', '2025-08-28 19:48:36');

-- --------------------------------------------------------

--
-- Table structure for table `class_schedule`
--

CREATE TABLE `class_schedule` (
  `id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `semester` varchar(20) NOT NULL DEFAULT '1st',
  `teacher_name` varchar(100) DEFAULT NULL,
  `schedule_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_schedule`
--

INSERT INTO `class_schedule` (`id`, `course_name`, `department`, `semester`, `teacher_name`, `schedule_date`, `start_time`, `end_time`, `room`, `created_at`) VALUES
(44, 'Programming Concepts', 'CSE', '1st', 'PCM', '2025-10-10', '11:30:00', '12:55:00', 'R-412', '2025-10-05 15:24:57'),
(45, 'Project Planning', 'CSE', '1st', 'PRP', '2025-10-10', '11:30:00', '12:55:00', 'R-301', '2025-10-05 15:24:57'),
(46, 'Research Project1', 'CSE', '1st', 'RPT', '2025-10-10', '10:00:00', '11:25:00', 'R-309', '2025-10-05 15:24:57'),
(47, 'Mobile Internet', 'CSE', '1st', 'MIJ', '2025-10-10', '11:30:00', '12:55:00', 'R-412', '2025-10-05 15:24:57'),
(49, 'DSA', 'CSE', '7th', 'KM Asif', '2026-01-19', '10:01:00', '11:30:00', '401', '2026-01-18 17:23:49'),
(50, 'Artificial Intelligence', 'CSE', '5th', 'KMA', '2026-01-19', '14:30:00', '16:00:00', '301', '2026-01-18 17:42:27'),
(51, 'AI', 'CSE', '5th', 'KMA', '2026-01-19', '11:30:00', '13:00:00', '412', '2026-01-18 17:44:46'),
(52, 'Computer Security', 'CSE', '6th', 'RPT', '2026-01-22', '08:30:00', '10:00:00', '402', '2026-01-18 18:08:10'),
(53, 'Discrete Math', 'CSE', '4th', 'AAD', '2026-01-21', '08:30:00', '10:10:00', '202', '2026-01-18 18:09:42'),
(54, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-02', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(55, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-03', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(56, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-09', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(57, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-10', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(58, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-16', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(59, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-17', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(60, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-23', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(61, 'DLD', 'CSE', '3rd', 'KMA', '2026-02-24', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(62, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-02', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(63, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-03', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(64, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-09', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(65, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-10', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(66, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-16', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(67, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-17', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(68, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-23', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(69, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-24', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(70, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-30', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(71, 'DLD', 'CSE', '3rd', 'KMA', '2026-03-31', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(72, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-06', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(73, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-07', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(74, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-13', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(75, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-14', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(76, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-20', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(77, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-21', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(78, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-27', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(79, 'DLD', 'CSE', '3rd', 'KMA', '2026-04-28', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(80, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-04', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(81, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-05', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(82, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-11', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(83, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-12', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(84, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-18', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(85, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-19', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(86, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-25', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(87, 'DLD', 'CSE', '3rd', 'KMA', '2026-05-26', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(88, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-01', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(89, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-02', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(90, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-08', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(91, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-09', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(92, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-15', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(93, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-16', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(94, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-22', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(95, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-23', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(96, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-29', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(97, 'DLD', 'CSE', '3rd', 'KMA', '2026-06-30', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(98, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-06', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(99, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-07', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(100, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-13', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(101, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-14', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(102, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-20', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(103, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-21', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(104, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-27', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(105, 'DLD', 'CSE', '3rd', 'KMA', '2026-07-28', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(106, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-03', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(107, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-04', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(108, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-10', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(109, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-11', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(110, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-17', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(111, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-18', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(112, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-24', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(113, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-25', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(114, 'DLD', 'CSE', '3rd', 'KMA', '2026-08-31', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(115, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-01', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(116, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-07', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(117, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-08', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(118, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-14', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(119, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-15', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(120, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-21', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(121, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-22', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(122, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-28', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(123, 'DLD', 'CSE', '3rd', 'KMA', '2026-09-29', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(124, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-05', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(125, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-06', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(126, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-12', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(127, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-13', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(128, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-19', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(129, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-20', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(130, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-26', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(131, 'DLD', 'CSE', '3rd', 'KMA', '2026-10-27', '11:30:00', '13:00:00', '202', '2026-01-28 17:57:31'),
(132, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-01-12', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(133, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-01-19', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(134, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-01-26', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(135, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-02-02', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(136, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-02-09', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(137, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-02-16', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(138, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-02-23', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(139, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-03-02', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(140, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-03-09', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(141, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-03-16', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(142, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-03-23', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(143, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-03-30', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(144, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-04-06', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(145, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-04-13', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(146, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-04-20', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(147, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-04-27', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(148, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-05-04', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(149, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-05-11', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(150, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-05-18', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(151, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-05-25', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(152, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-06-01', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(153, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-06-08', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(154, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-06-15', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(155, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-06-22', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(156, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-06-29', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(157, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-07-06', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(158, 'OOP', 'CSE', '5th', 'Rana Pir', '2026-07-13', '14:30:00', '16:00:00', '401', '2026-01-28 20:19:15'),
(159, 'Si', 'CSE', '8th', 'jj', '2026-01-08', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(160, 'Si', 'CSE', '8th', 'jj', '2026-01-15', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(161, 'Si', 'CSE', '8th', 'jj', '2026-01-22', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(162, 'Si', 'CSE', '8th', 'jj', '2026-01-29', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(163, 'Si', 'CSE', '8th', 'jj', '2026-02-05', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(164, 'Si', 'CSE', '8th', 'jj', '2026-02-12', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(165, 'Si', 'CSE', '8th', 'jj', '2026-02-19', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(166, 'Si', 'CSE', '8th', 'jj', '2026-02-26', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(167, 'Si', 'CSE', '8th', 'jj', '2026-03-05', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(168, 'Si', 'CSE', '8th', 'jj', '2026-03-12', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(169, 'Si', 'CSE', '8th', 'jj', '2026-03-19', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(170, 'Si', 'CSE', '8th', 'jj', '2026-03-26', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(171, 'Si', 'CSE', '8th', 'jj', '2026-04-02', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(172, 'Si', 'CSE', '8th', 'jj', '2026-04-09', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(173, 'Si', 'CSE', '8th', 'jj', '2026-04-16', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(174, 'Si', 'CSE', '8th', 'jj', '2026-04-23', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(175, 'Si', 'CSE', '8th', 'jj', '2026-04-30', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(176, 'Si', 'CSE', '8th', 'jj', '2026-05-07', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(177, 'Si', 'CSE', '8th', 'jj', '2026-05-14', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(178, 'Si', 'CSE', '8th', 'jj', '2026-05-21', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(179, 'Si', 'CSE', '8th', 'jj', '2026-05-28', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(180, 'Si', 'CSE', '8th', 'jj', '2026-06-04', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(181, 'Si', 'CSE', '8th', 'jj', '2026-06-11', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(182, 'Si', 'CSE', '8th', 'jj', '2026-06-18', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(183, 'Si', 'CSE', '8th', 'jj', '2026-06-25', '17:51:00', '19:54:00', '202', '2026-01-28 20:49:31'),
(184, 'hhh', 'CSE', '8th', 'hsh', '2026-01-19', '18:54:00', '19:53:00', '77', '2026-01-28 20:52:58'),
(185, 'hhh', 'CSE', '8th', 'hsh', '2026-01-26', '18:54:00', '19:53:00', '77', '2026-01-28 20:52:58'),
(186, 'hort', 'CSE', '1st', 'jjdj', '2026-01-12', '18:09:00', '20:09:00', '555', '2026-01-28 21:07:54'),
(187, 'hort', 'CSE', '1st', 'jjdj', '2026-01-19', '18:09:00', '20:09:00', '555', '2026-01-28 21:07:54'),
(188, 'hort', 'CSE', '1st', 'jjdj', '2026-01-26', '18:09:00', '20:09:00', '555', '2026-01-28 21:07:54'),
(189, 'hort', 'CSE', '1st', 'jjdj', '2026-02-02', '18:09:00', '20:09:00', '555', '2026-01-28 21:07:54'),
(190, 'hort', 'CSE', '1st', 'jjdj', '2026-01-12', '18:09:00', '20:09:00', '555', '2026-01-28 21:54:07'),
(191, 'hort', 'CSE', '1st', 'jjdj', '2026-01-19', '18:09:00', '20:09:00', '555', '2026-01-28 21:54:07'),
(192, 'hort', 'CSE', '1st', 'jjdj', '2026-01-26', '18:09:00', '20:09:00', '555', '2026-01-28 21:54:07'),
(193, 'hort', 'CSE', '1st', 'jjdj', '2026-02-02', '18:09:00', '20:09:00', '555', '2026-01-28 21:54:07'),
(194, 'tyuioo', 'CSE', '7th', 'Arif', '2026-02-02', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(195, 'tyuioo', 'CSE', '7th', 'Arif', '2026-02-09', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(196, 'tyuioo', 'CSE', '7th', 'Arif', '2026-02-16', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(197, 'tyuioo', 'CSE', '7th', 'Arif', '2026-02-23', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(198, 'tyuioo', 'CSE', '7th', 'Arif', '2026-03-02', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(199, 'tyuioo', 'CSE', '7th', 'Arif', '2026-03-09', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(200, 'tyuioo', 'CSE', '7th', 'Arif', '2026-03-16', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(201, 'tyuioo', 'CSE', '7th', 'Arif', '2026-03-23', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(202, 'tyuioo', 'CSE', '7th', 'Arif', '2026-03-30', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(203, 'tyuioo', 'CSE', '7th', 'Arif', '2026-04-06', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(204, 'tyuioo', 'CSE', '7th', 'Arif', '2026-04-13', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(205, 'tyuioo', 'CSE', '7th', 'Arif', '2026-04-20', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(206, 'tyuioo', 'CSE', '7th', 'Arif', '2026-04-27', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(207, 'tyuioo', 'CSE', '7th', 'Arif', '2026-05-04', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(208, 'tyuioo', 'CSE', '7th', 'Arif', '2026-05-11', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(209, 'tyuioo', 'CSE', '7th', 'Arif', '2026-05-18', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(210, 'tyuioo', 'CSE', '7th', 'Arif', '2026-05-25', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(211, 'tyuioo', 'CSE', '7th', 'Arif', '2026-06-01', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(212, 'tyuioo', 'CSE', '7th', 'Arif', '2026-06-08', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(213, 'tyuioo', 'CSE', '7th', 'Arif', '2026-06-15', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(214, 'tyuioo', 'CSE', '7th', 'Arif', '2026-06-22', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(215, 'tyuioo', 'CSE', '7th', 'Arif', '2026-06-29', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(216, 'tyuioo', 'CSE', '7th', 'Arif', '2026-07-06', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(217, 'tyuioo', 'CSE', '7th', 'Arif', '2026-07-13', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(218, 'tyuioo', 'CSE', '7th', 'Arif', '2026-07-20', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(219, 'tyuioo', 'CSE', '7th', 'Arif', '2026-07-27', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(220, 'tyuioo', 'CSE', '7th', 'Arif', '2026-08-03', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(221, 'tyuioo', 'CSE', '7th', 'Arif', '2026-08-10', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(222, 'tyuioo', 'CSE', '7th', 'Arif', '2026-08-17', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(223, 'tyuioo', 'CSE', '7th', 'Arif', '2026-08-24', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(224, 'tyuioo', 'CSE', '7th', 'Arif', '2026-08-31', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(225, 'tyuioo', 'CSE', '7th', 'Arif', '2026-09-07', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(226, 'tyuioo', 'CSE', '7th', 'Arif', '2026-09-14', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(227, 'tyuioo', 'CSE', '7th', 'Arif', '2026-09-21', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(228, 'tyuioo', 'CSE', '7th', 'Arif', '2026-09-28', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(229, 'tyuioo', 'CSE', '7th', 'Arif', '2026-10-05', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(230, 'tyuioo', 'CSE', '7th', 'Arif', '2026-10-12', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(231, 'tyuioo', 'CSE', '7th', 'Arif', '2026-10-19', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(232, 'tyuioo', 'CSE', '7th', 'Arif', '2026-10-26', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(233, 'tyuioo', 'CSE', '7th', 'Arif', '2026-11-02', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(234, 'tyuioo', 'CSE', '7th', 'Arif', '2026-11-09', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(235, 'tyuioo', 'CSE', '7th', 'Arif', '2026-11-16', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(236, 'tyuioo', 'CSE', '7th', 'Arif', '2026-11-23', '12:20:00', '14:23:00', '202', '2026-01-29 14:17:14'),
(237, 'huhui', 'CSE', '8th', 'jhuihb', '2026-01-04', '05:58:00', '09:58:00', '777', '2026-01-30 21:58:25'),
(238, 'huhui', 'CSE', '8th', 'jhuihb', '2026-01-11', '05:58:00', '09:58:00', '777', '2026-01-30 21:58:25'),
(239, 'huhui', 'CSE', '8th', 'jhuihb', '2026-01-18', '05:58:00', '09:58:00', '777', '2026-01-30 21:58:25'),
(240, 'huhui', 'CSE', '8th', 'jhuihb', '2026-01-25', '05:58:00', '09:58:00', '777', '2026-01-30 21:58:25'),
(241, 'huhui', 'CSE', '8th', 'jhuihb', '2026-02-01', '05:58:00', '09:58:00', '777', '2026-01-30 21:58:25'),
(242, 'DSP', 'CSE', '1st', 'asif', '2026-02-16', '14:14:00', '15:14:00', '412', '2026-02-02 08:18:07');

-- --------------------------------------------------------

--
-- Table structure for table `contests`
--

CREATE TABLE `contests` (
  `sr_no` int(10) UNSIGNED NOT NULL,
  `link` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `status` enum('Upcoming','Ongoing','Expired') NOT NULL DEFAULT 'Upcoming',
  `duration_minutes` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contests`
--

INSERT INTO `contests` (`sr_no`, `link`, `description`, `contact_number`, `start_datetime`, `end_datetime`, `status`, `duration_minutes`) VALUES
(2, 'https://codeforces.com/contests/2110', 'u7eueue', '', '2026-01-19 02:47:00', '2026-01-19 04:50:00', 'Expired', 123),
(5, 'https://codeforces.com/contests/2110', '', '', '2026-01-25 00:01:00', '2026-01-26 23:15:00', 'Expired', 2834),
(6, 'https://codeforces.com/gym/105884', '', '', '2026-01-25 20:28:00', '2026-01-25 21:28:00', 'Expired', 60),
(7, 'https://codeforces.com/contests/2110', 'uudjh', '125778', '2026-02-03 15:27:00', '2026-02-07 15:28:00', 'Upcoming', 5761);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `semester_id` int(11) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `course_title` varchar(100) NOT NULL,
  `credit` float NOT NULL,
  `grade_point` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `semester_id`, `course_code`, `course_title`, `credit`, `grade_point`) VALUES
(1, 1, 'CSE-201', 'spl', 3, 4),
(2, 1, 'CSE-202', 'spl_lab', 1.5, 2.5),
(3, 2, 'CSE-401', 'cg', 3, 4),
(4, 2, 'CSE-222', 'obb', 3, 3),
(5, 3, 'CSE-121', 'Computer Architecture', 3, 3.75),
(6, 3, 'CSE-400', 'Project Work 2', 2, 4);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `start` date NOT NULL,
  `end` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `department` varchar(20) NOT NULL DEFAULT 'all',
  `batch` varchar(10) NOT NULL DEFAULT 'all'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `title`, `description`, `location`, `category`, `start`, `end`, `created_at`, `department`, `batch`) VALUES
(1, 'Saraswati puja', '', '', 'cultural_and_social', '2026-01-23', '2026-01-23', '2026-01-23 09:31:34', 'all', 'ALL'),
(5, 'Pre-presentation', '', '', 'academic', '2026-01-26', '2026-01-26', '2026-01-23 12:24:41', 'CSE', '2022'),
(6, 'Defense', '', 'NEUB', 'academic', '2026-02-05', '2026-02-05', '2026-01-23 12:26:02', 'CSE', '2022'),
(7, 'National election', '', '', 'other', '2026-02-12', '2026-02-12', '2026-01-23 12:31:38', 'all', 'ALL'),
(14, 'Shab E Barat', '', '', 'cultural_and_social', '2026-02-03', '2026-02-04', '2026-01-24 18:10:42', 'all', 'ALL'),
(20, 'Pitha Utshob', '', 'NEUB', 'cultural_and_social', '2026-01-29', '2026-01-29', '2026-01-29 16:58:08', 'all', 'ALL'),
(22, 'Viva voce', 'hshshs', 'jhshsh', 'holiday', '2026-02-06', '2026-02-06', '2026-01-31 09:24:16', 'CSE', 'ALL');

-- --------------------------------------------------------

--
-- Table structure for table `event_feedback`
--

CREATE TABLE `event_feedback` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `rating` tinyint(4) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_feedback`
--

INSERT INTO `event_feedback` (`id`, `event_id`, `student_id`, `rating`, `comment`, `created_at`) VALUES
(19, 18, 90, NULL, 'good', '2026-01-29 16:09:52'),
(20, 19, 90, 2, 'good\n', '2026-01-29 16:10:44'),
(21, 1, 90, 5, 'very big occasion', '2026-01-29 16:14:03'),
(22, 5, 90, 4, 'alhamdulillah', '2026-01-29 16:16:44'),
(23, 14, 90, NULL, 'Next day our defense ,,,can change the date please', '2026-01-29 16:36:41'),
(24, 20, 90, 4, 'it is amazing', '2026-01-29 17:02:24'),
(25, 21, 90, NULL, 'want more ', '2026-01-29 17:15:16'),
(26, 20, 89, 5, 'superb', '2026-01-29 17:40:06'),
(27, 21, 89, NULL, 'good', '2026-01-29 17:40:27'),
(28, 5, 89, 5, 'Thank You', '2026-01-29 17:59:22'),
(29, 14, 89, NULL, 'good', '2026-01-30 09:38:47');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`, `status`) VALUES
(1, 'Meherun', 'meherunnesanahas@gmail.com', 'Feedback on Lecture Notes', 'jggv', '2025-08-07 16:23:16', 'unread'),
(2, 'sudipta', 'meheribhnerahimalibelal@gmail.com', 'electricity', 'hi there. we need more electricity here', '2025-08-07 16:38:53', 'read'),
(4, 'Mouli', 'mouli@gmail.com', 'nothing', 't is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English.', '2025-08-07 17:45:27', 'unread'),
(5, 'Mozammel', 'mozammwl@gmail.com', 'Feedback on Lecture Notes', 't is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. t is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. t is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English.', '2025-08-07 17:47:20', 'unread'),
(6, 'Oroni', 'oroni@gmail.com', 'Where does it come from', 'Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock,', '2025-08-07 18:06:05', 'unread'),
(7, 'Opi', 'opi@gmail.com', 'Where can I get some?', 'There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going ', '2025-08-07 18:29:38', 'read'),
(8, 'Yeasnim', 'yeasnim@gmail.com', '1914 translation by H. Rackham', 'On the other hand, we denounce with righteous indignation and dislike men who are so beguiled and demoralized by the charms of pleasure of the moment, so blinded by desire, that they cannot foresee the pain and trouble that are bound to ensue; and equal blame belongs to those who fail', '2025-08-07 19:35:59', 'read'),
(9, 'Mukta', 'mukta@gmail.com', 'network', '-in their duty through weakness of will, which is the same as saying through shrinking from toil and pain. These cases are perfectly simple and easy to distinguish. In a free hour, when our power of choice is untrammelled and when nothing prevents our being able to do what we like best, every pleasure\r\n', '2025-08-07 19:36:44', 'unread'),
(10, 'Muhsi', 'muhsi@gmail.com', 'Section 1.10.32 of \"de ', ' inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, ', '2025-08-07 19:37:23', 'unread'),
(11, 'mashiyath', 'oronibakth@gmail.com', 'math', 'I want more advance ', '2025-08-09 10:31:59', 'unread'),
(12, 'mashiyath', 'oronibakth@gmail.com', 'math', 'I want more advance ', '2025-08-09 10:35:56', 'unread'),
(13, 'sudiptadas', 'dipta321@gmail.com', 'Deep Learning', 'I want justice', '2025-08-09 10:57:12', 'read'),
(14, 'sudiptadas', 'dipta321@gmail.com', 'Deep Learning', 'I want justice', '2025-08-09 10:57:46', 'unread'),
(15, 'sudiptadas', 'dipta321@gmail.com', 'Deep Learning', 'I want justice', '2025-08-09 10:57:50', 'unread'),
(17, 'Ifthy', 'ifthy@gmail.com', 'everything', 'hojoborolo', '2025-08-13 12:17:34', 'read'),
(19, 'isfar bakth', 'saqif@gmail.com', 'electricity', 'cvgbh', '2026-01-30 17:09:26', 'unread'),
(20, 'Mouli', 'mouli@gmail.com', 'network', 'sxdcfvgbhj', '2026-01-30 17:11:41', 'unread'),
(21, 'Mouli', 'mouli@gmail.com', 'network', 'sxdcfvgbhj', '2026-01-30 17:20:27', 'unread'),
(22, 'Mouli', 'mouli@gmail.com', 'network', 'sxdcfvgbhj', '2026-01-30 17:20:32', 'read'),
(23, 'Mouli', 'mouli@gmail.com', '1914 translation by H. Rackham', 'dcfvgbhjk', '2026-01-30 17:21:01', 'unread'),
(24, 'Mouli', 'mouli@gmail.com', '1914 translation by H. Rackham', 'dcfvgbhjk', '2026-01-30 17:25:54', 'unread'),
(25, 'Mouli', 'mouli@gmail.com', 'Feedback on Lecture Notes', 'is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer ', '2026-02-02 20:46:24', 'unread'),
(26, 'Mouli', 'mouli@gmail.com', 'network', 'is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer ', '2026-02-02 20:46:32', 'unread'),
(27, 'Mouli', 'mouli@gmail.com', 'electricity', 'is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer ', '2026-02-02 20:46:40', 'unread'),
(28, 'isfar bakth', 'saqif@gmail.com', 'Feedback on Lecture Notes', ' is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially', '2026-02-04 10:18:11', 'unread'),
(29, 'isfar bakth', 'saqif@gmail.com', 'network', ' is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially', '2026-02-04 10:18:19', 'unread'),
(30, 'isfar bakth', 'saqif@gmail.com', 'electricity', ' is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially', '2026-02-04 10:18:26', 'unread'),
(31, 'isfar bakth', 'saqif@gmail.com', 'Feedback on Lecture Notes', ' is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially', '2026-02-04 10:18:40', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `deadline` date NOT NULL,
  `category` enum('Full-time','Part-time','Contract','Remote') NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `salary` varchar(100) DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `employer_id` int(11) DEFAULT NULL,
  `company_id` varchar(255) DEFAULT NULL,
  `company_logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `company_name`, `description`, `deadline`, `category`, `location`, `salary`, `requirements`, `created_at`, `employer_id`, `company_id`, `company_logo`) VALUES
(1, 'Software Engineer', 'Brain Station 23', 'We are looking for a talented Software Engineer to join our dynamic team. You will be responsible for developing and maintaining web applications using modern technologies. The ideal candidate should have strong problem-solving skills and experience with full-stack development.', '2025-12-31', 'Full-time', 'Dhaka', '80,000 - 120,000', 'PHP, JavaScript, MySQL, React, Node.js', '2025-08-08 18:50:07', NULL, 'Brain Station 23', NULL),
(2, 'Data Analyst', 'Datasoft Systems', 'Join our data team to analyze complex datasets and generate insightful reports. You will work with stakeholders to understand business requirements and translate them into actionable insights.', '2025-11-30', 'Part-time', 'Remote', '50,000 - 70,000', 'Python, SQL, Excel, Power BI, Statistical Analysis', '2025-08-08 18:50:07', NULL, 'Datasoft Systems', NULL),
(3, 'Web Developer', 'Creative IT Institute', 'Create beautiful and responsive websites for our clients. You will work on front-end development and collaborate with designers to bring concepts to life.', '2025-10-15', 'Contract', 'Sylhet', '40,000 - 60,000', 'HTML, CSS, JavaScript, WordPress, UI/UX Design', '2025-08-08 18:50:07', NULL, 'Creative IT Institute', NULL),
(5, 'UI/UX Designer', 'Digital Creative Agency', 'Create stunning user interfaces and exceptional user experiences. You will work closely with development teams to ensure designs are both beautiful and functional.', '2025-11-20', 'Full-time', 'Dhaka', '70,000 - 100,000', 'Figma, Adobe Creative Suite, User Research, Prototyping', '2025-08-08 18:50:07', NULL, 'Digital Creative Agency', NULL),
(6, 'Content Writer', 'Media Hub Bangladesh', 'Write engaging content for various digital platforms. You will create blog posts, social media content, and marketing materials that resonate with our audience.', '2025-12-10', 'Part-time', 'Remote', '30,000 - 50,000', 'Excellent Writing Skills, SEO Knowledge, Content Strategy', '2025-08-08 18:50:07', NULL, 'Media Hub Bangladesh', NULL),
(7, 'Digital Marketing Specialist', 'Growth Marketing Pro', 'Develop and execute digital marketing campaigns across multiple channels. You will analyze performance metrics and optimize campaigns for maximum ROI.', '2025-11-25', 'Full-time', 'Dhaka', '60,000 - 90,000', 'Google Ads, Facebook Ads, Analytics, Email Marketing', '2025-08-08 18:50:07', NULL, 'Growth Marketing Pro', NULL),
(8, 'DevOps Engineer', 'CloudTech Solutions', 'Manage and optimize our cloud infrastructure. You will implement CI/CD pipelines and ensure high availability of our systems.', '2025-12-20', 'Full-time', 'Dhaka', '100,000 - 150,000', 'AWS, Docker, Kubernetes, Jenkins, Linux Administration', '2025-08-08 18:50:07', NULL, 'CloudTech Solutions', NULL),
(9, 'Database collection', 'staff asia', 'store all database', '2025-08-20', 'Part-time', 'dhaka', '30000-60000', 'HSC pass', '2025-08-09 09:46:41', NULL, 'staff asia', NULL),
(11, 'Graphics Desinger', 'Technext', 'Graphics Designer to produce engaging visuals for digital and print media, ensuring brand consistency', '2025-08-30', 'Part-time', 'Jollarpar', '10000-15000', 'Photoshop, Illustrator, InDesign) or equivalent tools', '2025-08-13 17:11:54', NULL, 'Technext', NULL),
(14, 'Frontened Developer', 'TechBD', 'jjsd', '2025-09-11', 'Part-time', 'Sylhet', '10000-15000', 'jejsjs', '2025-09-04 15:53:39', NULL, 'TechBD', NULL),
(17, 'web dev', 'IT_Master', 'Junior Dev', '2026-01-31', 'Part-time', 'Remote', '5000', 'need year experience', '2026-01-15 20:09:14', NULL, NULL, NULL),
(18, 'TAship', 'Technext', 'hahsg', '2026-02-28', 'Full-time', 'Sylhet', '5000', 'ueueue', '2026-01-18 15:38:58', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `application_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `status` enum('Approved','Rejected') NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` varchar(50) NOT NULL DEFAULT 'general'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `student_id`, `application_id`, `job_id`, `job_title`, `company_name`, `status`, `message`, `is_read`, `created_at`, `type`) VALUES
(4, 84, 34, 5, '', '', 'Approved', 'You have applied for the position of UI/UX Designer at Digital Creative Agency', 1, '2025-08-29 17:46:20', 'application'),
(5, 84, 35, 8, '', '', 'Approved', 'You have applied for the position of DevOps Engineer at CloudTech Solutions', 1, '2025-08-29 18:15:21', 'application'),
(6, 84, 35, 8, '', '', 'Approved', 'Your application for \'DevOps Engineer\' at CloudTech Solutions has been rejected', 1, '2025-08-29 18:16:04', 'status_update'),
(7, 84, 35, 8, '', '', 'Approved', 'Your application for \'DevOps Engineer\' at CloudTech Solutions has been approved', 1, '2025-08-29 18:16:19', 'status_update'),
(8, 84, 35, 8, '', '', 'Approved', 'Your application for \'DevOps Engineer\' at CloudTech Solutions has been rejected', 1, '2025-08-29 18:18:26', 'status_update'),
(9, 84, 36, 14, '', '', 'Approved', 'You have applied for the position of Frontened Developer at TechBD', 1, '2025-09-04 16:25:47', 'application'),
(13, 89, 38, 17, '', '', 'Approved', 'You have applied for the position of web dev at IT_Master', 1, '2026-01-17 18:04:01', 'application'),
(14, 84, 39, 18, '', '', 'Approved', 'You have applied for the position of TAship at Technext', 1, '2026-01-18 16:36:30', 'application'),
(15, 84, 39, 18, '', '', 'Approved', 'Your application for \'TAship\' at Technext has been approved', 1, '2026-01-18 16:37:13', 'status_update'),
(16, 84, 40, 17, '', '', 'Approved', 'You have applied for the position of web dev at IT_Master', 1, '2026-01-31 11:37:08', 'application');

-- --------------------------------------------------------

--
-- Table structure for table `polls`
--

CREATE TABLE `polls` (
  `poll_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `polls`
--

INSERT INTO `polls` (`poll_id`, `title`, `description`, `start_date`, `end_date`, `created_at`) VALUES
(7, 'Extend Library Hour', 'Should the university library stay open 2 hours later during exam weeks?', '2026-01-31', '2026-01-31', '2025-08-12 21:49:43'),
(8, 'New Cafeteria Menu Options', 'What new food options would you like to see in the campus cafeteria?', '2026-02-01', '2026-02-11', '2025-08-12 21:51:34'),
(9, 'Preferred Study Space', 'Which type of study space do you prefer on campus?', '2026-01-19', '2026-01-31', '2025-08-12 21:54:13'),
(13, 'Exam System', 'How fair and organized is the exam system?', '2026-02-02', '2026-02-05', '2026-01-19 07:35:54'),
(14, 'campus security', 'Do you feel safe on campus?', '2026-02-01', '2026-02-04', '2026-01-19 07:37:05');

-- --------------------------------------------------------

--
-- Table structure for table `poll_options`
--

CREATE TABLE `poll_options` (
  `option_id` int(11) NOT NULL,
  `poll_id` int(11) NOT NULL,
  `option_text` varchar(255) NOT NULL,
  `votes` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poll_options`
--

INSERT INTO `poll_options` (`option_id`, `poll_id`, `option_text`, `votes`) VALUES
(17, 7, 'Yes', 3),
(18, 7, 'No', 1),
(19, 8, 'More Vegan', 0),
(20, 8, 'More Dessert', 1),
(21, 9, 'Quiet Zones,', 2),
(22, 9, 'Group Study Rooms', 1),
(23, 9, 'Computer Labs', 0),
(32, 13, 'Fair', 0),
(33, 13, 'acceptable', 0),
(34, 13, 'unfair', 0),
(35, 14, 'Always', 1),
(36, 14, 'Mostly', 1),
(37, 14, 'rarely', 0);

-- --------------------------------------------------------

--
-- Table structure for table `poll_votes`
--

CREATE TABLE `poll_votes` (
  `vote_id` int(11) NOT NULL,
  `poll_id` int(11) NOT NULL,
  `option_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `vote_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poll_votes`
--

INSERT INTO `poll_votes` (`vote_id`, `poll_id`, `option_id`, `student_id`, `vote_time`) VALUES
(9, 13, 34, 1, '2026-01-18 16:22:45'),
(10, 13, 33, 88, '2026-01-18 17:33:21'),
(11, 14, 37, 88, '2026-01-18 17:34:27'),
(12, 16, 41, 88, '2026-01-18 17:34:44'),
(13, 13, 34, 87, '2026-01-18 17:36:40'),
(14, 14, 35, 87, '2026-01-18 17:37:08'),
(15, 9, 21, 89, '2026-01-19 07:38:31'),
(16, 14, 35, 89, '2026-01-19 07:39:48'),
(17, 9, 21, 90, '2026-01-19 07:44:57'),
(18, 9, 22, 84, '2026-01-31 09:31:36'),
(19, 0, 0, 89, '2026-01-31 17:07:58'),
(20, 8, 20, 91, '2026-02-02 20:47:19'),
(21, 14, 36, 91, '2026-02-02 20:47:27');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_notifications`
--

CREATE TABLE `schedule_notifications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `schedule_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `reminder_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule_notifications`
--

INSERT INTO `schedule_notifications` (`id`, `student_id`, `schedule_id`, `message`, `created_at`, `is_read`, `reminder_id`) VALUES
(435, 86, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(436, 82, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(437, 84, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 1, NULL),
(438, 76, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(439, 78, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(440, 79, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(441, 80, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(442, 85, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(443, 87, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(444, 77, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(445, 83, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(446, 81, 47, 'Class schedule updated: Mobile Internet (1st Semester) on October 10, 2025 at 11:30 AM in room R-412', '2026-01-17 02:22:08', 0, NULL),
(476, 86, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(477, 89, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(478, 82, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(479, 84, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 1, NULL),
(480, 76, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(481, 78, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(482, 79, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(483, 80, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(484, 85, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(485, 87, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(486, 77, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(487, 83, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(488, 81, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(489, 88, 49, 'Class schedule updated: DSA (7th Semester) on January 19, 2026 at 10:00 AM in room 401', '2026-01-18 23:24:11', 0, NULL),
(492, 86, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(493, 89, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(494, 82, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(495, 84, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 1, NULL),
(496, 76, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(497, 78, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(498, 79, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(499, 80, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(500, 85, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(501, 87, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(502, 77, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(503, 83, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(504, 81, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(505, 88, 50, 'Class schedule updated: Artificial Intelligence (5th Semester) on January 19, 2026 at 2:30 PM in room 301', '2026-01-18 23:46:57', 0, NULL),
(522, 86, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(523, 89, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(524, 82, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(525, 84, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 1, NULL),
(526, 76, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(527, 78, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(528, 79, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(529, 80, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(530, 90, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(531, 85, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(532, 87, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(533, 77, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(534, 83, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(535, 81, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(536, 88, 54, 'New class schedule created: DLD (Mon, Tue) from January 30, 2026 to October 28, 2026 at 11:30 AM in room 202', '2026-01-28 23:57:31', 0, NULL),
(537, 86, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(538, 89, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(539, 82, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(540, 84, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 1, NULL),
(541, 76, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(542, 78, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(543, 79, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(544, 80, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(545, 90, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(546, 85, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(547, 87, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(548, 77, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(549, 83, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(550, 81, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(551, 88, 132, 'New class schedule created: OOP (Mon) from January 7, 2026 to July 17, 2026 at 2:30 PM in room 401', '2026-01-29 02:19:15', 0, NULL),
(552, 86, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(553, 89, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(554, 82, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(555, 84, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 1, NULL),
(556, 76, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(557, 78, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(558, 79, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(559, 80, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(560, 90, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(561, 85, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(562, 87, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:31', 0, NULL),
(563, 77, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:32', 0, NULL),
(564, 83, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:32', 0, NULL),
(565, 81, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:32', 0, NULL),
(566, 88, 159, 'New class schedule created: Si (Thu) from January 8, 2026 to June 29, 2026 at 5:51 PM in room 202', '2026-01-29 02:49:32', 0, NULL),
(567, 86, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(568, 89, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(569, 82, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(570, 84, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 1, NULL),
(571, 76, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(572, 78, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(573, 79, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(574, 80, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(575, 90, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(576, 85, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(577, 87, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(578, 77, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(579, 83, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(580, 81, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(581, 88, 184, 'New class schedule created: hhh (Mon) at 6:54 PM in room 77', '2026-01-29 02:52:58', 0, NULL),
(582, 86, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(583, 89, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(584, 82, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(585, 84, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 1, NULL),
(586, 76, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(587, 78, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(588, 79, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(589, 80, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(590, 90, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(591, 85, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(592, 87, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(593, 77, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(594, 83, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(595, 81, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(596, 88, 186, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:07:54', 0, NULL),
(597, 86, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(598, 89, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(599, 82, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(600, 84, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(601, 76, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(602, 78, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(603, 79, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(604, 80, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(605, 90, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(606, 85, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(607, 87, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(608, 77, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(609, 83, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(610, 81, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(611, 88, 190, 'New class schedule created: hort (Mon) at 6:09 PM in room 555', '2026-01-29 03:54:07', 0, NULL),
(612, 86, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(613, 89, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(614, 82, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(615, 84, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(616, 76, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(617, 78, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(618, 79, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(619, 80, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(620, 90, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(621, 85, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(622, 87, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(623, 77, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(624, 83, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(625, 81, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(626, 88, 46, 'Class schedule updated: Research Project (1st Semester) on October 10, 2025 at 10:00 AM in room R-309', '2026-01-29 20:15:42', 0, NULL),
(627, 86, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(628, 89, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(629, 82, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(630, 84, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(631, 76, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(632, 78, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(633, 79, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(634, 80, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(635, 90, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(636, 85, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(637, 87, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(638, 77, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(639, 83, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(640, 81, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(641, 88, 194, 'New class schedule created: tyuioo (Mon) at 12:20 PM in room 202', '2026-01-29 20:17:14', 0, NULL),
(642, 86, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(643, 89, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(644, 82, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(645, 84, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(646, 76, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(647, 78, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(648, 79, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(649, 80, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(650, 90, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(651, 91, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(652, 85, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(653, 87, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(654, 77, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(655, 83, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(656, 81, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(657, 88, 237, 'New class schedule created: huhui (Sun) at 5:58 AM in room 777', '2026-01-31 03:58:25', 0, NULL),
(658, 86, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(659, 89, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(660, 82, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(661, 84, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(662, 76, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(663, 78, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(664, 79, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(665, 80, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(666, 90, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(667, 91, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(668, 85, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(669, 87, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(670, 77, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(671, 83, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(672, 81, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(673, 88, NULL, 'New class schedule created: xyz (Mon) at 2:14 PM in room 412', '2026-02-02 14:15:36', 0, NULL),
(674, 86, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(675, 89, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(676, 82, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(677, 84, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(678, 76, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(679, 78, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(680, 79, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(681, 80, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(682, 90, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(683, 91, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(684, 85, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(685, 87, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(686, 77, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(687, 83, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(688, 81, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL),
(689, 88, 242, 'New class schedule created: DSP (Mon) at 2:14 PM in room 412', '2026-02-02 14:18:07', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `semesters`
--

CREATE TABLE `semesters` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `semester_name` varchar(50) NOT NULL,
  `total_credits` float NOT NULL,
  `semester_gpa` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `semesters`
--

INSERT INTO `semesters` (`id`, `student_id`, `semester_name`, `total_credits`, `semester_gpa`) VALUES
(1, 1, 'spring-2022', 4.5, 3.5),
(2, 2, 'fall-2023', 6, 3.5),
(3, 2, 'spring-2024', 5, 3.85);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `registration_no` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `registration_no`) VALUES
(1, 'sudipta das', '56610005101040'),
(2, 'sudipta das', '2210005101040');

-- --------------------------------------------------------

--
-- Table structure for table `student_profile`
--

CREATE TABLE `student_profile` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `department` varchar(150) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_profile`
--

INSERT INTO `student_profile` (`id`, `student_id`, `profile_image`, `cover_image`, `bio`, `department`, `semester`) VALUES
(1, 91, 'profile_91.jpg', 'cover_91.jpg', 'Hey there, I\'m Mouli', 'LLB', '5th Semester'),
(2, 89, 'profile_89.png', 'cover_89.jpg', 'Hey there, I am Saqif', 'LLB', '4th Semester');

-- --------------------------------------------------------

--
-- Table structure for table `student_profiles`
--

CREATE TABLE `student_profiles` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `reg_number` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_projects`
--

CREATE TABLE `student_projects` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `project_folder` varchar(255) DEFAULT NULL,
  `project_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_projects`
--

INSERT INTO `student_projects` (`id`, `student_id`, `title`, `description`, `thumbnail`, `project_folder`, `project_file`, `created_at`) VALUES
(3, 89, 'Apple', 'zxdfcghbj', '1769856107_Apple.avif', NULL, '1769856107_tinified.zip', '2026-01-31 10:41:47'),
(4, 89, 'Dragon', 'xdfcghj', '1769856130_dragon fruit.jpg', NULL, '1769856130_tinified.zip', '2026-01-31 10:42:10'),
(7, 91, 'Graphic Designing', 'is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer ', '1770065432_92236f101024549.5f15d49a8e2c6.jpg', NULL, '1770065432_tinified.zip', '2026-02-02 20:50:32'),
(8, 89, 'chocolate', 'wectxs', '1770199035_chocolate.jpg', NULL, '1770199035_tinified.zip', '2026-02-04 09:57:15');

-- --------------------------------------------------------

--
-- Table structure for table `student_reminders`
--

CREATE TABLE `student_reminders` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `reminder_time` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_reminders`
--

INSERT INTO `student_reminders` (`id`, `student_id`, `schedule_id`, `reminder_time`, `created_at`) VALUES
(2, 84, 122, '2026-02-03 00:00:00', '2026-01-28 18:00:20'),
(3, 89, 241, '2026-01-31 21:05:00', '2026-01-31 15:03:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','employer') DEFAULT 'employer',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@university.edu', '$2y$10$HhFOCTS0adKz5f6YS9z.jeIQoLC8vesLiirUw08GPdO5SbcG07AIC', 'super_admin', 'active', '2025-08-28 20:30:06', '2025-08-28 20:30:06');

-- --------------------------------------------------------

--
-- Table structure for table `user_cred`
--

CREATE TABLE `user_cred` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` varchar(120) NOT NULL,
  `phonenum` varchar(100) NOT NULL,
  `reg_id` int(15) NOT NULL,
  `dob` date NOT NULL,
  `password` varchar(200) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `datentime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_cred`
--

INSERT INTO `user_cred` (`id`, `name`, `email`, `address`, `phonenum`, `reg_id`, `dob`, `password`, `status`, `datentime`) VALUES
(76, 'mashiyath', 'mashiyathoroni@gmail.com', 'fdgfgdfgddfg', '2325475698780', 16, '2025-07-29', '$2y$10$U4yWUyXGNmO6JQEJ1uYlye4uF90b8J8LuxHEJX/NIcece8cFjWePa', 1, '2025-08-09 04:20:30'),
(77, 'oronibakth', 'oronibakth@gmail.com', 'fdfdsdfsdff', '01784197917', 2342, '2025-08-03', '$2y$10$9lPyLz4bH83mIPoOi4e8LOl3CUY8BjZT5VckxtFpQ0M2XN9nOLpu6', 1, '2025-08-09 04:53:49'),
(78, 'mashiyathbakth', 'mo@gmail.com', 'sylhet', '2325475698780', 12, '2025-08-08', '$2y$10$LY6EvYLPcsembDaeR8BYye2lm7aX3dV4w95G8nD7eZqz6Li144m8K', 1, '2025-08-09 05:11:45'),
(79, 'mashiyathbakthoroni', 'bakthoroni@gmail.com', 'sylhet', '0178419000', 16, '2025-07-29', '$2y$10$ihKz6O2XmravVci8jQ7w7uMQC/fAydI6pOVloCkvkOBAIIV4XC46i', 1, '2025-08-09 15:41:24'),
(80, 'meherun', 'meher@gmail.com', 'subidbazar', '0134567890', 5, '2001-05-09', '$2y$10$3QniwSsHkadr3JycBk.fTevtl5Rr4Beq14i/ZTJ9jEubPPuQ.8vge', 1, '2025-08-09 17:15:16'),
(81, 'sudipta das', 'sudipta@gmail.com', 'subidbazar', '0185432198', 40, '2001-12-09', '$2y$10$0AJGa9I4wGQjwUMvX99IxOEIIyxq/Y/SyYhCvMMM/ElsyytvEy6vS', 1, '2025-08-09 18:56:56'),
(82, 'lipi', 'lipiakter@gmail.com', 'chattak', '01305618013', 0, '1988-02-09', '$2y$10$Mt57.fvRVnxTXxolZxbjyOsfKZZ5rw/zYOKaLV.PpqHyRqsqFiRuW', 1, '2025-08-09 23:24:10'),
(83, 'Siddik', 'siddik@gmail.com', 'Lamakaji, Sylhet', '017890765', 44, '2001-01-11', '$2y$10$d0xDh5.DTO71CcrgIKJNYuxvAluxb5p8OmqMR.igEz1CwDZEhBlpq', 1, '2025-08-11 19:31:45'),
(84, 'liza', 'liza@gmail.com', 'khulna', '01304045678', 98765432, '2025-08-05', '$2y$10$1JS7Ya5zSJOjhPWv0sKWrOe7bKIYfG10E/mhPbj3/93L7AvwhjJI6', 1, '2025-08-13 22:09:32'),
(85, 'Nahas', 'nahas@gmail.com', 'Housing State', '01324511834', 2147483647, '2001-12-01', '$2y$10$Rw6kSQ9HWHoFIlaTzOXYQ.2j0wk7oNlPyV6iG6QlijmPvrlhSHESC', 1, '2025-08-13 22:54:02'),
(86, 'das Sudipta', 'dasudipta@gmail.com', 'MirerMoidan', '08753157485', 2147483647, '2002-12-29', '$2y$10$yFkLeU1/u9EzNJq8Ivxbduo2D116znM/abGUhS5K.Zkk7np/v69rW', 1, '2025-08-13 23:14:46'),
(87, 'Opi', 'opi@gmail.com', 'khulna', '01307581651', 98765432, '2008-07-14', '$2y$10$GJLY7NLy4.iy2jugVoqlZuuxtog3PcDViukMbeqRVmbNDXi.sHlka', 1, '2025-08-14 09:46:09'),
(88, 'sudipta dash', 'momme@gmail.com', 'ronikhail', '475698780', 2147483647, '2026-01-07', '$2y$10$sJROMIPHmKK3Cv6rGKQVZOQbjpOKNFX82uptwkA/TSnM9AyU9eJqe', 1, '2026-01-17 15:25:51'),
(89, 'isfar bakth', 'saqif@gmail.com', 'taltola,sylhet', '01788990066', 2147483647, '1998-02-01', '$2y$10$5aK93vM4j.RVdWfI0kaIjeCIhGVZdC9D7hn1k5WDUEaVf4XKbkQwi', 1, '2026-01-17 15:58:03'),
(90, 'meherun nesa', 'meherunnesanahas@gmail.com', 'iudfidb', '01314022051', 2147483647, '2001-07-20', '$2y$10$h0M/5mtnCX.nj3N57ZBQk.GQnLD8gp5t8cfPrcMIUfix7UFH26EOq', 1, '2026-01-19 13:44:17'),
(91, 'Mouli', 'mouli@gmail.com', 'Subid Bazar, Miah Fazil Chisth', '01398765432', 2147483647, '2003-02-28', '$2y$10$pdy64S3eoHF9QGxzRzQ20OB/.VSoqOziv/E8kPn9WHoCxdnHgcMxi', 1, '2026-01-30 00:35:53');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `role_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `role_name`, `role_description`, `created_at`, `is_active`) VALUES
(1, 'super_admin', 'Super Administrator with full system access', '2025-08-28 19:43:43', 1),
(2, 'employer_admin', 'Employer Administrator for job management only', '2025-08-28 19:43:43', 1),
(3, 'cr_admin', 'Class Representative Administrator for schedule management only', '2025-08-28 19:43:43', 1),
(4, 'club_admin', 'Club Administrator for event management only', '2025-08-28 19:43:43', 1),
(5, 'student', 'Regular student user with limited access', '2025-08-28 19:43:43', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_log`
--
ALTER TABLE `admin_log`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `class_schedule`
--
ALTER TABLE `class_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contests`
--
ALTER TABLE `contests`
  ADD PRIMARY KEY (`sr_no`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `semester_id` (`semester_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `event_feedback`
--
ALTER TABLE `event_feedback`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_feedback` (`event_id`,`student_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jobs_employer` (`employer_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `application_id` (`application_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indexes for table `polls`
--
ALTER TABLE `polls`
  ADD PRIMARY KEY (`poll_id`);

--
-- Indexes for table `poll_options`
--
ALTER TABLE `poll_options`
  ADD PRIMARY KEY (`option_id`),
  ADD KEY `poll_id` (`poll_id`);

--
-- Indexes for table `poll_votes`
--
ALTER TABLE `poll_votes`
  ADD PRIMARY KEY (`vote_id`),
  ADD UNIQUE KEY `unique_vote` (`poll_id`,`student_id`),
  ADD KEY `option_id` (`option_id`);

--
-- Indexes for table `schedule_notifications`
--
ALTER TABLE `schedule_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `semesters`
--
ALTER TABLE `semesters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_no` (`registration_no`);

--
-- Indexes for table `student_profile`
--
ALTER TABLE `student_profile`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `student_id_2` (`student_id`);

--
-- Indexes for table `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_projects`
--
ALTER TABLE `student_projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_reminders`
--
ALTER TABLE `student_reminders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_cred`
--
ALTER TABLE `user_cred`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_log`
--
ALTER TABLE `admin_log`
  MODIFY `sr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `class_schedule`
--
ALTER TABLE `class_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=243;

--
-- AUTO_INCREMENT for table `contests`
--
ALTER TABLE `contests`
  MODIFY `sr_no` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `event_feedback`
--
ALTER TABLE `event_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `polls`
--
ALTER TABLE `polls`
  MODIFY `poll_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `poll_options`
--
ALTER TABLE `poll_options`
  MODIFY `option_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `poll_votes`
--
ALTER TABLE `poll_votes`
  MODIFY `vote_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `schedule_notifications`
--
ALTER TABLE `schedule_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=690;

--
-- AUTO_INCREMENT for table `semesters`
--
ALTER TABLE `semesters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student_profile`
--
ALTER TABLE `student_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `student_profiles`
--
ALTER TABLE `student_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_projects`
--
ALTER TABLE `student_projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `student_reminders`
--
ALTER TABLE `student_reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_cred`
--
ALTER TABLE `user_cred`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD CONSTRAINT `admin_users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `user_roles` (`id`),
  ADD CONSTRAINT `admin_users_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `admin_users` (`id`);

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `user_cred` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `fk_jobs_employer` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `user_cred` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_3` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `poll_options`
--
ALTER TABLE `poll_options`
  ADD CONSTRAINT `poll_options_ibfk_1` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`poll_id`) ON DELETE CASCADE;

--
-- Constraints for table `schedule_notifications`
--
ALTER TABLE `schedule_notifications`
  ADD CONSTRAINT `schedule_notifications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `user_cred` (`id`),
  ADD CONSTRAINT `schedule_notifications_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `class_schedule` (`id`);

--
-- Constraints for table `semesters`
--
ALTER TABLE `semesters`
  ADD CONSTRAINT `semesters_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_profile`
--
ALTER TABLE `student_profile`
  ADD CONSTRAINT `student_profile_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `user_cred` (`id`);

--
-- Constraints for table `student_reminders`
--
ALTER TABLE `student_reminders`
  ADD CONSTRAINT `student_reminders_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `user_cred` (`id`),
  ADD CONSTRAINT `student_reminders_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `class_schedule` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
