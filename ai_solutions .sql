-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 05:57 PM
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
-- Database: `ai_solutions`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_log`
--

CREATE TABLE `admin_activity_log` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `admin_username` varchar(80) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(300) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_activity_log`
--

INSERT INTO `admin_activity_log` (`id`, `admin_id`, `admin_username`, `action`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-10 14:44:47'),
(2, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-10 15:02:46'),
(3, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-10 15:06:29'),
(4, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-10 15:07:04'),
(5, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-10 15:11:19'),
(6, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-11 07:08:44'),
(7, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-11 07:09:43'),
(8, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-11 12:25:24'),
(9, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-13 16:16:42'),
(10, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-13 16:38:05'),
(11, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-13 16:41:24'),
(12, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-13 16:43:13'),
(13, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-13 16:46:35'),
(14, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-13 16:48:20'),
(15, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-13 16:48:57'),
(16, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-13 16:49:20'),
(17, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-13 16:50:21'),
(18, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-13 16:58:55'),
(19, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-13 17:00:50'),
(20, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-14 03:44:09'),
(21, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-17 17:27:48'),
(22, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-19 16:06:52'),
(23, 1, 'admin', 'session_locked', 'Admin manually locked the session', '::1', NULL, '2026-06-19 16:30:20'),
(24, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-19 16:30:20'),
(25, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-20 14:18:38'),
(26, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-20 14:18:57'),
(27, 1, 'admin', 'account_locked', 'Account locked after 5 failed attempts', '::1', NULL, '2026-06-20 14:24:05'),
(28, 1, 'admin', 'account_locked', 'Account locked after 5 failed attempts', '::1', NULL, '2026-06-20 14:38:50'),
(29, 1, 'admin', 'account_locked', 'Account locked after 5 failed attempts', '::1', NULL, '2026-06-20 14:49:12'),
(30, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-20 15:10:40'),
(31, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-20 15:44:16'),
(32, 1, 'admin', 'failed_login', 'Incorrect password, 4 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-20 17:17:38'),
(33, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-20 17:18:04'),
(34, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-20 17:18:34'),
(35, 1, 'admin', 'failed_login', 'Incorrect password, 4 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-20 17:19:37'),
(36, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-20 17:19:59'),
(37, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-20 17:20:14'),
(38, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-20 17:23:14'),
(39, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 00:33:22'),
(40, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-21 00:57:23'),
(41, 1, 'admin', 'failed_login', 'Incorrect password, 4 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 00:57:38'),
(42, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 00:57:53'),
(43, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-21 00:59:08'),
(44, 1, 'admin', 'failed_login', 'Incorrect password, 4 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 01:15:32'),
(45, 1, 'admin', 'failed_login', 'Incorrect password, 3 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 01:15:38'),
(46, 1, 'admin', 'failed_login', 'Incorrect password, 2 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 01:15:45'),
(47, 1, 'admin', 'failed_login', 'Incorrect password, 1 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 01:15:51'),
(48, 1, 'admin', 'account_locked', 'Account locked after 5 failed attempts', '::1', NULL, '2026-06-21 01:16:02'),
(49, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 03:06:34'),
(50, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-21 03:17:25'),
(51, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 03:17:49'),
(52, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-21 03:18:00'),
(54, 1, 'admin', 'failed_login', 'Incorrect password, 4 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 03:18:30'),
(55, 1, 'admin', 'failed_login', 'Incorrect password, 3 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 03:18:40'),
(56, 1, 'admin', 'failed_login', 'Incorrect password, 2 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 03:18:47'),
(57, 1, 'admin', 'failed_login', 'Incorrect password, 1 attempts remaining', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-21 03:18:55'),
(58, 1, 'admin', 'account_locked', 'Account locked after 5 failed attempts', '::1', NULL, '2026-06-21 03:19:04'),
(59, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-23 04:17:33'),
(60, 1, 'admin', 'timeout', 'Session expired after 10 minutes of inactivity', '::1', NULL, '2026-06-23 04:31:20'),
(61, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-23 04:31:46'),
(62, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-23 06:25:10'),
(63, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-23 06:25:33'),
(64, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-24 15:52:00'),
(65, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 07:47:33'),
(66, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 07:47:51'),
(67, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 07:49:45'),
(68, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 07:49:55'),
(69, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 07:50:16'),
(70, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 08:01:06'),
(71, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 08:01:32'),
(72, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 08:01:38'),
(73, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 08:01:58'),
(74, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 08:02:02'),
(75, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 08:02:26'),
(76, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 08:02:41'),
(77, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 08:03:50'),
(78, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 08:03:54'),
(79, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 08:46:20'),
(80, 1, 'admin', 'login', 'Successful login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-25 14:51:27'),
(81, 1, 'admin', 'logout', 'Admin logged out', '::1', NULL, '2026-06-25 14:52:17');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(80) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `failed_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `email`, `role`, `created_at`, `failed_attempts`, `locked_until`, `last_login`) VALUES
(1, 'admin', '$2y$10$jJImncgx2jW6VCFwaYGviOYC/lVR3smInA8k/pQXwQ46rHgth7I8W', 'admin@ai-solutions.com', 'admin', '2026-06-10 14:44:12', 0, NULL, '2026-06-25 20:36:27'),
(3, 'anish193', '$2y$10$vR5KIlZUU1e79ChNSQW9xu9z3pHcqYKOfL/YYdK4sFdE6o5G0Jkoq', 'anish@gmail.com', 'viewer', '2026-06-21 00:55:02', 0, NULL, NULL),
(4, 'dhirenraaz60@gmail.com', '$2y$10$uNSamV3eQyZSubah4L.Pw.s.mDyE1GADGJPWjaLDh4ryJ7XHJF3b6', 'bj18ol@student.sunderland.ac.uk', 'viewer', '2026-06-21 03:16:18', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(250) NOT NULL,
  `content` text NOT NULL,
  `author` varchar(100) DEFAULT 'AI-Solutions Team',
  `image_path` varchar(300) DEFAULT '',
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `content`, `author`, `image_path`, `is_published`, `created_at`) VALUES
(1, 'The Future of AI in Business Operations', 'Artificial Intelligence is rapidly changing how businesses operate. From automating repetitive tasks to providing deep customer insights, AI solutions are becoming indispensable. At AI-Solutions, we are at the forefront of this transformation, helping companies harness the power of AI to boost productivity and enhance customer experiences. Our virtual assistant technology alone has helped clients reduce response times by up to 80%.', 'Dr. Sarah Williams', 'uploads/articles/article1.jpg', 1, '2026-06-10 14:44:12'),
(2, '5 Ways AI Virtual Assistants Improve Employee Experience', 'Modern workplaces are increasingly leveraging AI virtual assistants to streamline operations. These tools can handle scheduling, answer common HR queries, assist with IT support, and much more. The result is a more productive and satisfied workforce. This article explores five key ways our AI solutions are making a real difference in organisations across the UK and beyond.', 'AI-Solutions Team', 'uploads/articles/article2.jpg', 1, '2026-06-10 14:44:12'),
(3, 'Case Study: Transforming Customer Support with AI', 'One of our clients, a leading logistics company, was struggling with high volumes of customer queries and long response times. After implementing our AI-powered virtual assistant, they saw a 65% reduction in response time and a 40% increase in customer satisfaction scores. Read the full case study to learn how we achieved these remarkable results.', 'James Peterson', 'uploads/articles/article3.jpg', 1, '2026-06-10 14:44:12'),
(4, 'Automating Repetitive Tasks with AI', 'Discover how AI automation can reduce manual workloads, increase operational efficiency, and allow teams to focus on higher-value activities.', 'James Anderson', '', 1, '2026-06-11 12:33:00'),
(5, 'Building an AI Strategy for Business Growth', 'A practical guide to identifying AI opportunities, aligning technology with business goals, and creating a roadmap for successful implementation.', 'Laura Mitchell', '', 1, '2026-06-11 12:34:42'),
(6, 'AI-Powered Data Analytics for Smarter Decisions', 'Organizations are using AI-driven analytics to uncover valuable insights from data, improve forecasting accuracy, and make more informed strategic decisions.', 'Emily Carter', '', 1, '2026-06-11 12:36:42'),
(7, 'Enhancing Customer Support with AI Chatbots', 'AI-powered chatbots are transforming customer service by providing instant responses, reducing wait times, and delivering personalized support experiences around the clock.', 'Michael Thompson', 'uploads/articles/article_1781184458_627.png', 1, '2026-06-11 12:37:31'),
(9, 'Maximizing Business Efficiency with Smart Aumation', 'Automation is changing how modern business operates', 'AI-Solutions Team', 'uploads/articles/article_1781403228_319.jpeg', 1, '2026-06-14 02:13:48');

-- --------------------------------------------------------

--
-- Table structure for table `demo_requests`
--

CREATE TABLE `demo_requests` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `company` varchar(150) DEFAULT NULL,
  `job_title` varchar(150) DEFAULT NULL,
  `preferred_date` date DEFAULT NULL,
  `preferred_time` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `demo_requests`
--

INSERT INTO `demo_requests` (`id`, `name`, `email`, `phone`, `company`, `job_title`, `preferred_date`, `preferred_time`, `message`, `status`, `created_at`) VALUES
(1, 'Dhirendra Rajak', 'bj18ol@student.sunderland.ac.uk', '9864687283', 'it', 'Project Manger', '2026-06-15', '09:00', 'how chat bot work', 'denied', '2026-06-14 01:47:04'),
(2, 'Dhirendra Rajak', 'bj18ol@student.sunderland.ac.uk', '9864687283', 'it', 'Project Manger', '2026-06-22', '09:00', 'for job', 'approved', '2026-06-21 00:38:01');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `image_path` varchar(300) DEFAULT '',
  `is_visible` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `location`, `image_path`, `is_visible`, `created_at`) VALUES
(1, 'AI Innovation Summit', 'Join us for a full day of AI innovation talks and networking opportunities with industry leaders.', '2026-07-10', '09:00:00', 'Sunderland Conference Centre', 'uploads/events/event_1781184324_242.jpg', 1, '2026-06-10 14:44:12'),
(2, 'Virtual Assistant Demo Day', 'Live demonstration of our latest AI-powered virtual assistant capabilities.', '2026-06-25', '14:00:00', 'Online - Zoom Webinar', 'uploads/events/event_1781184093_430.webp', 1, '2026-06-10 14:44:12'),
(3, 'Digital Transformation Workshop', 'Hands-on workshop for businesses looking to integrate AI into their workflows.', '2026-07-25', '10:00:00', 'Newcastle Technology Hub', 'uploads/events/event_1781184371_964.jpg', 1, '2026-06-10 14:44:12'),
(4, 'AI Retrospective 2025', 'A look back at AI projects and outcomes from the previous year.', '2026-05-11', '11:00:00', 'Sunderland Conference Centre', 'uploads/events/event_past1.jpg', 1, '2026-06-10 14:44:12'),
(5, 'Customer Success Meetup', 'Discussing case studies and successes with clients.', '2026-05-26', '15:00:00', 'Online - Zoom Webinar', 'uploads/events/event_past2.jpg', 1, '2026-06-10 14:44:12'),
(6, 'Internal Tech Workshop', 'Team workshop covering internal tooling and best practices.', '2026-04-26', '09:30:00', 'Newcastle Technology Hub', 'uploads/events/event_past3.jpg', 1, '2026-06-10 14:44:12'),
(7, 'AI Ethics & Governance Forum', 'Explore responsible AI development, governance frameworks, and ethical considerations shaping the future of artificial intelligence.', '2026-06-09', '18:12:00', 'Durham Innovation Centre', '', 1, '2026-06-11 12:27:20'),
(8, 'Machine Learning Masterclass', 'An intensive hands-on session covering practical machine learning techniques, model deployment, and real-world business applications.', '2026-06-11', '06:20:00', 'Leeds Digital Academy', 'uploads/events/event_1781184019_546.jpg', 1, '2026-06-11 12:29:24');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `company` varchar(150) DEFAULT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `review` text NOT NULL,
  `is_visible` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `customer_name`, `company`, `rating`, `review`, `is_visible`, `created_at`) VALUES
(1, 'John Mitchell', 'TechCorp UK', 5, 'AI-Solutions transformed our customer support. The virtual assistant handles 70% of queries automatically. Outstanding service!', 1, '2026-06-10 14:44:12'),
(2, 'Sarah Chen', 'GlobalFinance Ltd', 5, 'Exceptional team. The prototyping solution they delivered was exactly what we needed. Highly recommend!', 1, '2026-06-10 14:44:12'),
(3, 'Ahmed Al-Rashid', 'Dubai Logistics', 4, 'Very professional team. Delivered on time and the product exceeded expectations. Will work with them again.', 1, '2026-06-10 14:44:12'),
(4, 'Emma Thompson', 'HealthTech Solutions', 5, 'The AI integration was seamless. Our employees love the new digital assistant. Fantastic work!', 1, '2026-06-10 14:44:12'),
(6, 'Parkash madal', 'Monk Tech', 5, 'best ai solution', 1, '2026-06-21 00:41:06'),
(7, 'Abdul Alam', 'Monk Tech', 5, 'best', 1, '2026-06-21 03:09:09');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(300) NOT NULL,
  `category` varchar(100) DEFAULT 'General',
  `is_visible` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `description`, `image_path`, `category`, `is_visible`, `created_at`) VALUES
(1, 'AI Conference 2024', 'Annual AI conference showcasing our latest solutions', 'uploads/gallery/gallery_1781182479_261.jpg', 'Events', 1, '2026-06-10 14:44:12'),
(2, 'Product Launch Event', 'Launch of our new virtual assistant platform', 'uploads/gallery/gallery_1781182406_119.jpg', 'Events', 1, '2026-06-10 14:44:12'),
(3, 'Team Workshop', 'Internal development and innovation workshop', 'uploads/gallery/gallery_1781182671_271.webp', 'Team', 1, '2026-06-10 14:44:12'),
(4, 'Client Presentation', 'Presenting solutions to our enterprise clients', 'uploads/gallery/gallery_1781182538_756.jpeg', 'Solutions', 1, '2026-06-10 14:44:12'),
(5, 'Innovation Summit', 'Industry-wide innovation summit hosted by AI-Solutions', 'uploads/gallery/gallery_1781182785_771.jpg', 'Events', 1, '2026-06-10 14:44:12'),
(6, 'Award Ceremony', 'AI-Solutions wins Best AI Company 2024', 'uploads/gallery/gallery_1781182319_650.jpg', 'Awards', 1, '2026-06-10 14:44:12'),
(7, 'Research Partnership Announcement', 'Strategic collaboration established with leading universities to advance AI research and innovation.', 'uploads/gallery/gallery_1781182838_601.jpg', 'General', 1, '2026-06-11 12:40:14'),
(8, 'Smart Automation Showcase', 'Demonstration of intelligent automation solutions helping businesses improve efficiency and productivity.', 'uploads/gallery/gallery_1781182925_484.png', 'Solutions', 1, '2026-06-11 12:41:00'),
(9, 'Global AI Leadership Forum', 'Industry experts and business leaders gathered to discuss emerging trends in artificial intelligence.', 'uploads/gallery/gallery_1781182996_827.webp', 'Solutions', 1, '2026-06-11 12:43:37');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `job_title` varchar(150) DEFAULT NULL,
  `job_details` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `phone`, `company_name`, `country`, `job_title`, `job_details`, `status`, `created_at`) VALUES
(5, 'Parkash mndal', 'notanemail@gmail.com', '98', 'mot tech', 'India', 'Cyber Expert', 'job for ceo', 'accepted', '2026-06-21 00:39:22'),
(6, 'Dhirendra Rajak', 'bj18ol@student.sunderland.ac.uk', '9864687283', 'it', 'United Kingdom', 'Project Manger', 'for job', 'accepted', '2026-06-21 03:08:20');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(250) NOT NULL,
  `client` varchar(150) DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `outcome` text DEFAULT NULL,
  `image_path` varchar(300) DEFAULT '',
  `is_visible` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `client`, `industry`, `description`, `outcome`, `image_path`, `is_visible`, `created_at`) VALUES
(1, 'Intelligent Customer Service Platform', 'TechRetail Inc.', 'Retail', 'Developed an AI-powered chatbot system that reduced customer response times by 70% and improved satisfaction scores by 35%. Integrated across web, mobile, and social channels with full CRM sync.', '70% faster response times • 35% increase in customer satisfaction • 24/7 automated support coverage • £1.2M annual savings', 'uploads/projects/project_1781183889_173.jpg', 1, '2026-06-10 14:44:12'),
(2, 'Enterprise Data Analytics Dashboard', 'Global Finance Corp.', 'Retail', 'Built a comprehensive analytics platform providing real-time insights into business operations and financial metrics across 15+ integrated data sources.', 'Real-time data visualisation • 40% faster decision making • Integrated 15+ data sources • 99.9% uptime SLA', 'uploads/projects/project_1781183754_259.png', 1, '2026-06-10 14:44:12'),
(3, 'HealthTrack Mobile Application', 'MediCare Solutions', 'Retail', 'Cross-platform mobile app for patients to track health metrics, schedule appointments and communicate with healthcare providers securely.', '50,000+ downloads in 90 days • 4.8 star App Store rating • 60% reduction in missed appointments • Featured in NHS Digital showcase', 'uploads/projects/project_1781183692_870.webp', 1, '2026-06-10 14:44:12'),
(4, 'AI-Powered Business Intelligence Suite', 'Enterprise Analytics Ltd.', 'Retail', 'Custom BI platform replacing three legacy reporting tools with a unified, AI-enhanced intelligence layer with predictive forecasting and automated insight generation.', '3x faster reporting cycle • 45% reduction in BI tooling costs • Automated 80% of weekly reports • Delivered on time and on budget', 'uploads/projects/project_1781183600_205.jpg', 1, '2026-06-10 14:44:12'),
(5, 'Predictive Maintenance System', 'Manufacturing Solutions Inc.', 'Retail', 'Machine learning system deployed on IoT sensor data from 200+ CNC machines. Models predict component failures 2-4 weeks in advance and auto-schedule maintenance during planned downtime.', '50% reduction in unplanned downtime • 25% maintenance cost savings • 92% predictive accuracy • £800K annual savings in lost production', 'uploads/projects/project_1781183537_380.webp', 1, '2026-06-10 14:44:12'),
(6, 'Supply Chain Optimisation Platform', 'Logistics International', 'Retail', 'Advanced analytics platform combining demand forecasting, route optimisation, and supplier risk scoring across 50+ warehouses and 200+ carrier feeds.', '20% logistics cost reduction • On-time delivery improved from 78% to 94% • Real-time tracking across 50+ locations • Safety stock reduced by 30%', 'uploads/projects/project_1781183419_960.jpg', 1, '2026-06-10 14:44:12'),
(7, 'Smart E-Commerce Recommendation Engine', 'ShopNow Platform', 'Retail', 'Collaborative filtering and content-based recommendation engine personalising shopping for 1M+ active users. Integrates with product catalogue and inventory feeds in real time.', '35% increase in conversion rate • 28% higher average order value • Personalisation across 1M+ users • Delivered 12 weeks ahead of schedule', 'uploads/projects/project_1781183326_919.png', 1, '2026-06-10 14:44:12'),
(8, 'Corporate Intranet & Collaboration Portal', 'GlobalCorp Ltd.', 'Retail', 'Modern web-based collaboration platform replacing a decade-old intranet for a 500-person organisation. Features project management, document collaboration, and HR self-service.', '40% improvement in cross-team productivity • 90% employee adoption in 60 days • 55% reduction in internal email • Saved 3 hours per employee per week', 'uploads/projects/project_1781183229_552.webp', 1, '2026-06-10 14:44:12'),
(9, 'Corporate Intranet & Collaboration Portal', 'GlobalCorp Ltd.', 'Retail', 'Modern web-based collaboration platform replacing a decade-old intranet for a 500-person organisation. Features project management, document collaboration, team workspaces, and enterprise integrations.', 'Key Results\r\n\r\n	\r\n\r\nTechnologies Used\r\n\r\n\r\n\r\n\r\n40% improvement in cross-team productivity\r\n\r\n90% employee adoption in 60 days\r\n\r\n55% reduction in internal email\r\n\r\n	\r\n\r\nReact\r\n\r\nNode.js\r\n\r\nMongoDB\r\n\r\nAWS', 'uploads/projects/project_1781183161_941.jpg', 1, '2026-06-11 12:50:09'),
(10, 'Cyberspace', 'Anish', 'Retail', 'Increased online sales by 40% with in the first three month of launch.', 'the first three month of launch.', 'uploads/projects/project_1781403734_755.png', 1, '2026-06-14 02:22:14'),
(11, 'personal project', 'Anish', 'Retail', 'for marketing', 'better ai solution', 'uploads/projects/project_1782011576_975.png', 1, '2026-06-21 00:48:41');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT 'fa-gears',
  `is_visible` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_created` (`created_at`),
  ADD KEY `idx_log_admin` (`admin_id`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `demo_requests`
--
ALTER TABLE `demo_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `demo_requests`
--
ALTER TABLE `demo_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_activity_log`
--
ALTER TABLE `admin_activity_log`
  ADD CONSTRAINT `admin_activity_log_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
