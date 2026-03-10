-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 19, 2025 at 01:19 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `UKK`
--

-- --------------------------------------------------------

--
-- Table structure for table `boards`
--

CREATE TABLE `boards` (
  `board_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `board_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('todo','in_progress','review','done') NOT NULL DEFAULT 'todo',
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `boards`
--

INSERT INTO `boards` (`board_id`, `project_id`, `board_name`, `description`, `status`, `position`, `created_at`, `updated_at`) VALUES
(1, 1, 'To Do', 'Tasks that need to be started', 'todo', 0, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(2, 1, 'In Progress', 'Tasks currently being worked on', 'in_progress', 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(3, 1, 'Review', 'Tasks pending review', 'review', 2, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(4, 1, 'Done', 'Completed tasks', 'done', 3, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(5, 2, 'To Do', NULL, 'todo', 0, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(6, 2, 'In Progress', NULL, 'in_progress', 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(7, 2, 'Review', NULL, 'review', 2, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(8, 2, 'Done', NULL, 'done', 3, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(9, 3, 'To Do', NULL, 'todo', 0, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(10, 3, 'In Progress', NULL, 'in_progress', 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(11, 3, 'Review', NULL, 'review', 2, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(12, 3, 'Done', NULL, 'done', 3, '2025-11-17 18:03:58', '2025-11-17 18:03:58');

-- --------------------------------------------------------

--
-- Table structure for table `cards`
--

CREATE TABLE `cards` (
  `card_id` bigint(20) UNSIGNED NOT NULL,
  `board_id` bigint(20) UNSIGNED NOT NULL,
  `card_title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','accept','reject') NOT NULL DEFAULT 'pending',
  `priority` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `estimated_hours` decimal(5,2) DEFAULT NULL,
  `actual_hours` decimal(5,2) DEFAULT NULL,
  `submission_link` varchar(255) DEFAULT NULL,
  `submission_status` enum('pending','accept','rejected','rework') NOT NULL DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cards`
--

INSERT INTO `cards` (`card_id`, `board_id`, `card_title`, `description`, `position`, `created_by`, `due_date`, `status`, `priority`, `estimated_hours`, `actual_hours`, `submission_link`, `submission_status`, `rejection_reason`, `project_id`, `created_at`, `updated_at`) VALUES
(1, 2, 'Design Product Page Mockup', 'Create high-fidelity mockup for product detail page with responsive design', 0, 2, '2025-11-25', 'pending', 'high', 8.00, NULL, NULL, 'pending', NULL, 1, '2025-11-17 18:03:58', '2025-11-18 04:51:56'),
(2, 4, 'Implement Payment Gateway', 'Integrate Stripe payment gateway with checkout process', 1, 2, '2025-11-28', 'accept', 'high', 12.00, NULL, NULL, 'pending', NULL, 1, '2025-11-17 18:03:58', '2025-11-17 18:46:34'),
(3, 2, 'Build Shopping Cart Feature', 'Implement shopping cart with add/remove items, quantity update, and price calculation', 0, 2, '2025-11-23', 'accept', 'high', 10.00, 6.00, NULL, 'pending', NULL, 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(4, 2, 'Create User Authentication', 'Implement login, register, and forgot password functionality', 1, 2, '2025-11-21', 'accept', 'medium', 8.00, 5.00, NULL, 'pending', NULL, 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(5, 3, 'Homepage Banner Design', 'Responsive banner design with promotional content', 0, 2, '2025-11-20', 'pending', 'medium', 6.00, 6.00, 'https://figma.com/sample-design', 'pending', NULL, 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(6, 4, 'Database Schema Design', 'Design and implement database schema for e-commerce platform', 0, 2, '2025-11-13', 'accept', 'high', 8.00, 7.00, NULL, 'accept', NULL, 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(7, 4, 'Logo and Branding Assets', 'Create logo variations and branding guidelines', 1, 2, '2025-11-15', 'accept', 'medium', 10.00, 12.00, NULL, 'accept', NULL, 1, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(8, 5, 'Push Notification Setup', 'Configure Firebase push notifications for iOS and Android', 0, 3, '2025-11-26', 'pending', 'high', 6.00, NULL, NULL, 'pending', NULL, 2, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(9, 6, 'Task List UI Implementation', 'Build task list screen with drag-and-drop functionality', 0, 3, '2025-11-22', 'accept', 'high', 12.00, 8.00, NULL, 'pending', NULL, 2, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(10, 7, 'App Icon and Splash Screen', 'Design app icon and splash screen for both platforms', 0, 3, '2025-11-19', 'pending', 'medium', 4.00, 4.00, 'https://dribbble.com/sample-icon', 'pending', NULL, 2, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(11, 8, 'User Authentication API', 'REST API for user login, register, and token management', 0, 3, '2025-11-16', 'accept', 'high', 8.00, 9.00, NULL, 'accept', NULL, 2, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(12, 9, 'Data Visualization Charts', 'Implement interactive charts using Chart.js', 0, 2, '2025-11-24', 'pending', 'medium', 10.00, NULL, NULL, 'pending', NULL, 3, '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(13, 10, 'Dashboard Layout Design', 'Create responsive dashboard layout with sidebar navigation', 0, 2, '2025-11-23', 'accept', 'high', 8.00, 4.00, NULL, 'pending', NULL, 3, '2025-11-17 18:03:58', '2025-11-17 18:03:58');

-- --------------------------------------------------------

--
-- Table structure for table `card_assignments`
--

CREATE TABLE `card_assignments` (
  `assignment_id` bigint(20) UNSIGNED NOT NULL,
  `card_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('designer','developer','member') NOT NULL DEFAULT 'member',
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `status` enum('todo','in_progress','done') NOT NULL DEFAULT 'todo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `card_assignments`
--

INSERT INTO `card_assignments` (`assignment_id`, `card_id`, `user_id`, `role`, `assigned_at`, `started_at`, `completed_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'designer', '2025-11-18 01:03:58', '2025-11-18 11:51:56', '2025-11-18 11:52:28', 'done', '2025-11-17 18:03:58', '2025-11-18 04:52:28'),
(2, 2, 4, 'developer', '2025-11-18 01:03:58', '2025-11-18 01:44:36', '2025-11-18 01:46:34', 'done', '2025-11-17 18:03:58', '2025-11-17 18:45:07'),
(3, 3, 5, 'developer', '2025-11-18 01:03:58', NULL, NULL, 'in_progress', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(4, 4, 4, 'developer', '2025-11-18 01:03:58', NULL, NULL, 'in_progress', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(5, 5, 7, 'designer', '2025-11-18 01:03:58', NULL, NULL, 'done', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(6, 6, 4, 'developer', '2025-11-18 01:03:58', NULL, NULL, 'done', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(7, 7, 7, 'designer', '2025-11-18 01:03:58', NULL, NULL, 'done', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(8, 8, 5, 'developer', '2025-11-18 01:03:58', NULL, NULL, 'todo', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(9, 9, 6, 'developer', '2025-11-18 01:03:58', NULL, NULL, 'in_progress', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(10, 10, 8, 'designer', '2025-11-18 01:03:58', NULL, NULL, 'done', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(11, 11, 5, 'developer', '2025-11-18 01:03:58', NULL, NULL, 'done', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(12, 12, 4, 'developer', '2025-11-18 01:03:58', NULL, NULL, 'todo', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(13, 13, 7, 'designer', '2025-11-18 01:03:58', NULL, NULL, 'in_progress', '2025-11-17 18:03:58', '2025-11-17 18:03:58');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` bigint(20) UNSIGNED NOT NULL,
  `card_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtask_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `comment_type` enum('card','subtask') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `card_id`, `subtask_id`, `user_id`, `content`, `comment_type`, `created_at`) VALUES
(1, 3, NULL, 2, 'Great progress! Make sure to handle edge cases for quantity limits.', NULL, '2025-11-17 08:30:00'),
(2, 3, NULL, 5, 'Will do! I\'m also adding validation for stock availability.', NULL, '2025-11-17 09:00:00'),
(3, 4, NULL, 2, 'Don\'t forget to implement rate limiting for login attempts.', NULL, '2025-11-17 13:03:58'),
(4, 4, NULL, 4, 'Already implemented! Using Laravel\'s built-in throttle middleware.', NULL, '2025-11-17 14:03:58'),
(5, 5, NULL, 2, 'The design looks good! Can you make the CTA button more prominent?', NULL, '2025-11-17 15:03:58'),
(6, 5, NULL, 7, 'Sure! I\'ll increase the size and add a subtle animation.', NULL, '2025-11-17 16:03:58'),
(7, 6, NULL, 2, 'Excellent work on the schema! The relationships are well structured.', NULL, '2025-11-13 11:00:00'),
(8, 6, NULL, 4, 'Thank you! I\'ve also added proper indexes for performance.', NULL, '2025-11-13 11:30:00'),
(9, 6, NULL, 1, 'Great job team! This foundation will serve us well.', NULL, '2025-11-13 12:00:00'),
(10, 9, NULL, 3, 'The drag-and-drop is working smoothly. Make sure it works on touch devices too.', NULL, '2025-11-17 12:03:58'),
(11, 9, NULL, 6, 'I\'ve tested on iOS and Android. Working perfectly!', NULL, '2025-11-17 13:03:58'),
(12, 9, NULL, 8, 'The animations look great! Love the smooth transitions.', NULL, '2025-11-17 14:03:58'),
(13, 10, NULL, 3, 'The icon looks professional. Could you provide versions for different platforms?', NULL, '2025-11-17 16:03:58'),
(14, 10, NULL, 8, 'I\'ve included iOS, Android, and web versions with all required sizes.', NULL, '2025-11-17 17:03:58'),
(15, 11, NULL, 3, 'API is working flawlessly! Great documentation too.', NULL, '2025-11-16 10:00:00'),
(16, 11, NULL, 5, 'Thanks! I\'ve also added Swagger documentation for easier integration.', NULL, '2025-11-16 10:30:00'),
(17, 13, NULL, 2, 'The sidebar looks clean. Consider adding a collapsed state for more screen space.', NULL, '2025-11-17 15:03:58'),
(18, 13, NULL, 7, 'Good idea! I\'ll add a toggle button and animation for the collapse.', NULL, '2025-11-17 16:03:58'),
(19, 13, NULL, 4, 'Looking forward to implementing this! The design is very intuitive.', NULL, '2025-11-17 17:03:58'),
(20, 5, NULL, 2, 'mantap👍🏻', NULL, '2025-11-18 01:05:47'),
(21, 2, NULL, 4, 'ok', 'card', '2025-11-18 01:45:22'),
(22, 2, NULL, 2, 'ok', NULL, '2025-11-18 01:46:13'),
(23, 2, NULL, 2, '✅ Accepted: ok', NULL, '2025-11-18 01:46:34');

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `card_id` bigint(20) UNSIGNED NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`id`, `card_id`, `uploaded_by`, `file_name`, `file_path`, `file_type`, `created_at`, `updated_at`) VALUES
(1, 2, 4, 'External Link', 'http://localhost/phpmyadmin/index.php?route=/table/sql&db=UKK&table=log_table', 'link', '2025-11-17 18:45:07', '2025-11-17 18:45:07'),
(2, 1, 7, 'External Link', 'https://id.pinterest.com/pin/85286986688548007/', 'link', '2025-11-18 04:52:28', '2025-11-18 04:52:28');

-- --------------------------------------------------------

--
-- Table structure for table `history_logs`
--

CREATE TABLE `history_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `history_logs`
--

INSERT INTO `history_logs` (`id`, `user_id`, `project_id`, `action`, `description`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 'created', ' created Comment: #20', '2025-11-17 18:05:47', '2025-11-17 18:05:47'),
(2, 2, NULL, 'logout', 'lead1 logged out', '2025-11-17 18:08:07', '2025-11-17 18:08:07'),
(3, 4, NULL, 'login', 'dev1 logged in from 127.0.0.1', '2025-11-17 18:08:35', '2025-11-17 18:08:35'),
(4, 4, 1, 'updated', ' updated Card: Implement Payment Gateway', '2025-11-17 18:44:36', '2025-11-17 18:44:36'),
(5, 4, 1, 'status_changed', 'Status card \'Implement Payment Gateway\' diubah ke in_progress', '2025-11-17 18:44:36', '2025-11-17 18:44:36'),
(6, 4, NULL, 'created', ' created Subtask: #1', '2025-11-17 18:44:52', '2025-11-17 18:44:52'),
(7, 4, NULL, 'status_changed', ' changed status from todo to in_progress', '2025-11-17 18:44:55', '2025-11-17 18:44:55'),
(8, 4, NULL, 'status_changed', ' changed status from in_progress to done', '2025-11-17 18:45:02', '2025-11-17 18:45:02'),
(9, 4, NULL, 'created', ' created File: #1', '2025-11-17 18:45:07', '2025-11-17 18:45:07'),
(10, 4, 1, 'attachment_added', 'Menambahkan attachment dan menyelesaikan card \'Implement Payment Gateway\'', '2025-11-17 18:45:07', '2025-11-17 18:45:07'),
(11, 4, NULL, 'created', ' created Comment: #21', '2025-11-17 18:45:22', '2025-11-17 18:45:22'),
(12, 4, 1, 'commented', 'Menambahkan komentar di card \'Implement Payment Gateway\'', '2025-11-17 18:45:22', '2025-11-17 18:45:22'),
(13, 4, NULL, 'logout', 'dev1 logged out', '2025-11-17 18:45:41', '2025-11-17 18:45:41'),
(14, 2, NULL, 'login', 'lead1 logged in from 127.0.0.1', '2025-11-17 18:45:57', '2025-11-17 18:45:57'),
(15, 2, NULL, 'created', ' created Comment: #22', '2025-11-17 18:46:13', '2025-11-17 18:46:13'),
(16, 2, 1, 'status_changed', ' changed status from pending to accept', '2025-11-17 18:46:34', '2025-11-17 18:46:34'),
(17, 2, 1, 'updated', ' updated Card: Implement Payment Gateway', '2025-11-17 18:46:34', '2025-11-17 18:46:34'),
(18, 2, NULL, 'created', ' created Comment: #23', '2025-11-17 18:46:34', '2025-11-17 18:46:34'),
(19, 2, 1, 'accept', 'Submission card \'Implement Payment Gateway\' diterima oleh Team Lead. Member sekarang tersedia untuk tugas baru.', '2025-11-17 18:46:34', '2025-11-17 18:46:34'),
(20, 2, NULL, 'logout', 'lead1 logged out', '2025-11-17 18:59:17', '2025-11-17 18:59:17'),
(21, 1, NULL, 'login', 'admin logged in from 127.0.0.1', '2025-11-17 19:02:43', '2025-11-17 19:02:43'),
(22, 1, NULL, 'status_changed', ' changed status from completed to not_started', '2025-11-17 19:02:51', '2025-11-17 19:02:51'),
(23, 1, NULL, 'logout', 'admin logged out', '2025-11-17 19:29:49', '2025-11-17 19:29:49'),
(24, 1, NULL, 'login', 'admin logged in from 127.0.0.1', '2025-11-17 22:57:22', '2025-11-17 22:57:22'),
(25, 1, NULL, 'logout', 'admin logged out', '2025-11-17 22:57:27', '2025-11-17 22:57:27'),
(26, 1, NULL, 'login', 'admin logged in from 127.0.0.1', '2025-11-18 04:30:47', '2025-11-18 04:30:47'),
(27, 1, NULL, 'logout', 'admin logged out', '2025-11-18 04:36:08', '2025-11-18 04:36:08'),
(28, 2, NULL, 'login', 'lead1 logged in from 127.0.0.1', '2025-11-18 04:37:10', '2025-11-18 04:37:10'),
(29, 2, NULL, 'logout', 'lead1 logged out', '2025-11-18 04:45:19', '2025-11-18 04:45:19'),
(30, 2, NULL, 'login', 'lead1 logged in from 127.0.0.1', '2025-11-18 04:48:39', '2025-11-18 04:48:39'),
(31, 2, NULL, 'logout', 'lead1 logged out', '2025-11-18 04:48:51', '2025-11-18 04:48:51'),
(32, 7, NULL, 'login', 'designer1 logged in from 127.0.0.1', '2025-11-18 04:49:08', '2025-11-18 04:49:08'),
(33, 7, 1, 'updated', ' updated Card: Design Product Page Mockup', '2025-11-18 04:51:56', '2025-11-18 04:51:56'),
(34, 7, 1, 'status_changed', 'Status card \'Design Product Page Mockup\' diubah ke in_progress', '2025-11-18 04:51:56', '2025-11-18 04:51:56'),
(35, 7, NULL, 'created', ' created Subtask: #2', '2025-11-18 04:52:06', '2025-11-18 04:52:06'),
(36, 7, NULL, 'status_changed', ' changed status from todo to in_progress', '2025-11-18 04:52:08', '2025-11-18 04:52:08'),
(37, 7, NULL, 'status_changed', ' changed status from in_progress to done', '2025-11-18 04:52:13', '2025-11-18 04:52:13'),
(38, 7, NULL, 'created', ' created File: #2', '2025-11-18 04:52:28', '2025-11-18 04:52:28'),
(39, 7, 1, 'attachment_added', 'Menambahkan attachment dan menyelesaikan card \'Design Product Page Mockup\'', '2025-11-18 04:52:28', '2025-11-18 04:52:28'),
(40, 7, NULL, 'logout', 'designer1 logged out', '2025-11-18 05:00:30', '2025-11-18 05:00:30'),
(41, 1, NULL, 'login', 'admin logged in from 127.0.0.1', '2025-11-18 05:00:39', '2025-11-18 05:00:39'),
(42, 1, NULL, 'login', 'admin logged in from 127.0.0.1', '2025-11-18 06:52:05', '2025-11-18 06:52:05'),
(43, 1, NULL, 'login', 'admin logged in from 127.0.0.1', '2025-11-18 17:17:33', '2025-11-18 17:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `log_table`
--

CREATE TABLE `log_table` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_message` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2024_01_01_000000_create_all_tables', 1),
(2, '2025_11_16_120005_add_uploaded_by_to_files_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) DEFAULT NULL,
  `notifiable_id` bigint(20) UNSIGNED DEFAULT NULL,
  `data` longtext DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `title`, `message`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 4, 'task_assigned', NULL, NULL, '\"{\\\"card_id\\\":2,\\\"card_title\\\":\\\"Implement Payment Gateway\\\"}\"', NULL, 'You have been assigned to \"Implement Payment Gateway\"', NULL, '2025-11-17 16:03:58', '2025-11-17 18:03:58'),
(2, 4, 'comment_added', NULL, NULL, '\"{\\\"card_id\\\":4,\\\"comment\\\":\\\"Don\'t forget to implement rate limiting\\\"}\"', NULL, 'John Lead commented on \"User Authentication\"', '2025-11-17 15:03:58', '2025-11-17 13:03:58', '2025-11-17 18:03:58'),
(3, 4, 'task_completed', NULL, NULL, '\"{\\\"card_id\\\":6,\\\"card_title\\\":\\\"Database Schema Design\\\"}\"', NULL, 'Task \"Database Schema Design\" has been approved', '2025-11-13 18:03:58', '2025-11-12 18:03:58', '2025-11-17 18:03:58'),
(4, 5, 'task_assigned', NULL, NULL, '\"{\\\"card_id\\\":8,\\\"card_title\\\":\\\"Push Notification Setup\\\"}\"', NULL, 'You have been assigned to \"Push Notification Setup\"', NULL, '2025-11-17 17:03:58', '2025-11-17 18:03:58'),
(5, 5, 'comment_added', NULL, NULL, '\"{\\\"card_id\\\":3,\\\"comment\\\":\\\"Great progress!\\\"}\"', NULL, 'John Lead commented on \"Shopping Cart Feature\"', NULL, '2025-11-17 09:00:00', '2025-11-17 18:03:58'),
(6, 5, 'deadline_approaching', NULL, NULL, '\"{\\\"card_id\\\":3,\\\"due_date\\\":\\\"2025-11-23\\\"}\"', NULL, 'Task \"Build Shopping Cart Feature\" is due in 5 days', '2025-11-17 06:03:58', '2025-11-17 03:03:58', '2025-11-17 18:03:58'),
(7, 7, 'task_assigned', NULL, NULL, '\"{\\\"card_id\\\":1,\\\"card_title\\\":\\\"Design Product Page Mockup\\\"}\"', NULL, 'You have been assigned to \"Design Product Page Mockup\"', NULL, '2025-11-17 15:03:58', '2025-11-17 18:03:58'),
(8, 7, 'comment_added', NULL, NULL, '\"{\\\"card_id\\\":5,\\\"comment\\\":\\\"Can you make the CTA button more prominent?\\\"}\"', NULL, 'John Lead commented on \"Homepage Banner Design\"', NULL, '2025-11-17 15:03:58', '2025-11-17 18:03:58'),
(9, 7, 'task_completed', NULL, NULL, '\"{\\\"card_id\\\":7,\\\"card_title\\\":\\\"Logo and Branding Assets\\\"}\"', NULL, 'Task \"Logo and Branding Assets\" has been approved', '2025-11-15 18:03:58', '2025-11-14 18:03:58', '2025-11-17 18:03:58'),
(10, 2, 'submission_ready', NULL, NULL, '\"{\\\"card_id\\\":5,\\\"submitted_by\\\":\\\"Emily Designer\\\"}\"', NULL, 'Emily Designer submitted \"Homepage Banner Design\" for review', NULL, '2025-11-17 14:03:58', '2025-11-17 18:03:58'),
(11, 2, 'task_completed', NULL, NULL, '\"{\\\"card_id\\\":3,\\\"completed_by\\\":\\\"David Developer\\\"}\"', NULL, 'David Developer completed \"Shopping Cart Feature\"', '2025-11-17 17:03:58', '2025-11-17 16:03:58', '2025-11-17 18:03:58'),
(12, 2, 'project_update', NULL, NULL, '\"{\\\"project_id\\\":1,\\\"completion\\\":45}\"', NULL, 'Project \"E-Commerce Website Redesign\" is 45% complete', '2025-11-16 18:03:58', '2025-11-15 18:03:58', '2025-11-17 18:03:58'),
(13, 3, 'submission_ready', NULL, NULL, '\"{\\\"card_id\\\":10,\\\"submitted_by\\\":\\\"Sophie Designer\\\"}\"', NULL, 'Sophie Designer submitted \"App Icon and Splash Screen\" for review', NULL, '2025-11-17 16:03:58', '2025-11-17 18:03:58'),
(14, 3, 'comment_added', NULL, NULL, '\"{\\\"card_id\\\":9,\\\"comment\\\":\\\"Working perfectly on mobile!\\\"}\"', NULL, 'James Developer commented on \"Task List UI Implementation\"', NULL, '2025-11-17 13:03:58', '2025-11-17 18:03:58'),
(15, 3, 'deadline_approaching', NULL, NULL, '\"{\\\"project_id\\\":2,\\\"deadline\\\":\\\"2026-02-18\\\"}\"', NULL, 'Project \"Task Management Mobile App\" deadline in 3 months', '2025-11-16 18:03:58', '2025-11-15 18:03:58', '2025-11-17 18:03:58'),
(16, 6, 'task_assigned', NULL, NULL, '\"{\\\"card_id\\\":null,\\\"project_id\\\":4}\"', NULL, 'You have been assigned to \"Third-Party API Integration\"', NULL, '2025-11-17 12:03:58', '2025-11-17 18:03:58'),
(17, 6, 'comment_added', NULL, NULL, '\"{\\\"card_id\\\":9,\\\"comment\\\":\\\"Make sure it works on touch devices\\\"}\"', NULL, 'Sarah Lead commented on \"Task List UI Implementation\"', '2025-11-17 14:03:58', '2025-11-17 12:03:58', '2025-11-17 18:03:58'),
(18, 8, 'task_assigned', NULL, NULL, '\"{\\\"card_id\\\":10,\\\"card_title\\\":\\\"App Icon and Splash Screen\\\"}\"', NULL, 'You have been assigned to \"App Icon and Splash Screen\"', '2025-11-17 10:03:58', '2025-11-16 18:03:58', '2025-11-17 18:03:58'),
(19, 8, 'deadline_approaching', NULL, NULL, '\"{\\\"card_id\\\":10,\\\"due_date\\\":\\\"2025-11-19\\\"}\"', NULL, 'Task \"App Icon and Splash Screen\" is due tomorrow', NULL, '2025-11-17 14:03:58', '2025-11-17 18:03:58'),
(20, 1, 'project_created', NULL, NULL, '\"{\\\"project_id\\\":3,\\\"project_name\\\":\\\"Company Analytics Dashboard\\\"}\"', NULL, 'New project \"Company Analytics Dashboard\" has been created', '2025-11-14 18:03:58', '2025-11-13 18:03:58', '2025-11-17 18:03:58'),
(21, 1, 'project_update', NULL, NULL, '\"{\\\"project_id\\\":2,\\\"status\\\":\\\"on_track\\\"}\"', NULL, 'Project \"Task Management Mobile App\" is on track', '2025-11-18 04:31:34', '2025-11-17 06:03:58', '2025-11-18 04:31:34'),
(22, 4, 'task_approved', 'App\\Models\\Card', 2, '\"{\\\"message\\\":\\\"lead1 approved your task: Implement Payment Gateway\\\",\\\"task_title\\\":\\\"Implement Payment Gateway\\\",\\\"approver_name\\\":\\\"lead1\\\",\\\"project_name\\\":\\\"E-Commerce Website Redesign\\\",\\\"url\\\":\\\"http:\\\\\\/\\\\\\/127.0.0.1:8000\\\\\\/member\\\\\\/cards\\\\\\/2\\\"}\"', 'Task Approved', 'lead1 approved: Implement Payment Gateway', NULL, '2025-11-17 18:46:34', '2025-11-17 18:46:34'),
(23, 1, 'task_completed', 'App\\Models\\Card', 2, '\"{\\\"message\\\":\\\"Team Lead lead1 approved task: Implement Payment Gateway in project E-Commerce Website Redesign\\\",\\\"task_title\\\":\\\"Implement Payment Gateway\\\",\\\"lead_name\\\":\\\"lead1\\\",\\\"project_name\\\":\\\"E-Commerce Website Redesign\\\",\\\"url\\\":\\\"http:\\\\\\/\\\\\\/127.0.0.1:8000\\\\\\/admin\\\\\\/projects\\\\\\/1\\\"}\"', 'Task Completed', 'Task completed: Implement Payment Gateway', '2025-11-18 04:31:34', '2025-11-17 18:46:34', '2025-11-18 04:31:34');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `project_name` varchar(100) NOT NULL,
  `status` enum('not_started','in_progress','pending','completed') NOT NULL DEFAULT 'not_started',
  `is_active` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Active when status is in_progress, pending, or completed',
  `description` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `project_name`, `status`, `is_active`, `description`, `created_by`, `deadline`, `created_at`, `updated_at`) VALUES
(1, 'E-Commerce Website Redesign', 'in_progress', 1, 'Complete redesign of e-commerce platform with modern UI/UX and improved performance.', 1, '2026-01-18', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(2, 'Task Management Mobile App', 'in_progress', 1, 'Native mobile application for task management with real-time synchronization.', 1, '2026-02-18', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(3, 'Company Analytics Dashboard', 'in_progress', 1, 'Internal dashboard for analytics and reporting with data visualization.', 1, '2025-12-18', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(4, 'Third-Party API Integration', 'not_started', 0, 'Integration with payment gateways and shipping providers.', 1, '2025-12-18', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(5, 'Company Website Landing Page', 'not_started', 0, 'Modern landing page for company website with animations.', 1, '2025-10-18', '2025-11-17 18:03:58', '2025-11-17 19:02:51');

-- --------------------------------------------------------

--
-- Table structure for table `project_members`
--

CREATE TABLE `project_members` (
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('admin','member','lead','developer','designer') NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_members`
--

INSERT INTO `project_members` (`member_id`, `project_id`, `user_id`, `role`, `joined_at`) VALUES
(1, 1, 2, 'lead', '2025-11-18 01:03:58'),
(2, 1, 4, 'developer', '2025-11-18 01:03:58'),
(3, 1, 5, 'developer', '2025-11-18 01:03:58'),
(4, 1, 7, 'designer', '2025-11-18 01:03:58'),
(5, 1, 9, 'member', '2025-11-18 01:03:58'),
(6, 2, 3, 'lead', '2025-11-18 01:03:58'),
(7, 2, 5, 'developer', '2025-11-18 01:03:58'),
(8, 2, 6, 'developer', '2025-11-18 01:03:58'),
(9, 2, 8, 'designer', '2025-11-18 01:03:58'),
(10, 2, 10, 'member', '2025-11-18 01:03:58'),
(11, 3, 2, 'lead', '2025-11-18 01:03:58'),
(12, 3, 4, 'developer', '2025-11-18 01:03:58'),
(13, 3, 7, 'designer', '2025-11-18 01:03:58'),
(14, 4, 3, 'lead', '2025-11-18 01:03:58'),
(15, 4, 6, 'developer', '2025-11-18 01:03:58'),
(16, 5, 2, 'lead', '2025-11-18 01:03:58'),
(17, 5, 8, 'designer', '2025-11-18 01:03:58'),
(18, 5, 9, 'member', '2025-11-18 01:03:58');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subtasks`
--

CREATE TABLE `subtasks` (
  `subtask_id` bigint(20) UNSIGNED NOT NULL,
  `card_id` bigint(20) UNSIGNED NOT NULL,
  `subtask_title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('todo','in_progress','done') NOT NULL DEFAULT 'todo',
  `estimated_hours` decimal(5,2) DEFAULT NULL,
  `actual_hours` decimal(5,2) DEFAULT NULL,
  `position` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subtasks`
--

INSERT INTO `subtasks` (`subtask_id`, `card_id`, `subtask_title`, `description`, `status`, `estimated_hours`, `actual_hours`, `position`, `created_at`) VALUES
(1, 2, 'yes', 'pp', 'done', NULL, NULL, 1, '2025-11-17 18:44:52'),
(2, 1, 'y', 'j', 'done', NULL, NULL, 1, '2025-11-18 04:52:06');

-- --------------------------------------------------------

--
-- Table structure for table `time_logs`
--

CREATE TABLE `time_logs` (
  `log_id` bigint(20) UNSIGNED NOT NULL,
  `card_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtask_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('developer','designer','tester','reviewer','other') NOT NULL DEFAULT 'other',
  `started_at` datetime DEFAULT NULL,
  `stopped_at` datetime DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `time_logs`
--

INSERT INTO `time_logs` (`log_id`, `card_id`, `subtask_id`, `user_id`, `role`, `started_at`, `stopped_at`, `duration_minutes`, `description`) VALUES
(1, 6, NULL, 4, 'developer', '2025-11-13 09:00:00', '2025-11-13 12:00:00', 180, 'Initial database schema design and planning'),
(2, 6, NULL, 4, 'developer', '2025-11-13 13:00:00', '2025-11-13 17:00:00', 240, 'Implementing migrations and relationships'),
(3, 7, NULL, 7, 'designer', '2025-11-14 09:00:00', '2025-11-14 14:00:00', 300, 'Logo concept sketches and initial designs'),
(4, 7, NULL, 7, 'designer', '2025-11-15 09:00:00', '2025-11-15 16:00:00', 420, 'Final logo refinement and branding guidelines'),
(5, 11, NULL, 5, 'developer', '2025-11-15 10:00:00', '2025-11-15 13:00:00', 180, 'Setting up authentication endpoints'),
(6, 11, NULL, 5, 'developer', '2025-11-15 14:00:00', '2025-11-15 18:00:00', 240, 'Token management and security implementation'),
(7, 11, NULL, 5, 'developer', '2025-11-16 09:00:00', '2025-11-16 11:00:00', 120, 'Testing and bug fixes'),
(8, 3, NULL, 5, 'developer', '2025-11-16 13:00:00', '2025-11-16 17:00:00', 240, 'Building cart model and basic functionality'),
(9, 3, NULL, 5, 'developer', '2025-11-17 09:00:00', '2025-11-17 11:00:00', 120, 'Implementing price calculation logic'),
(10, 4, NULL, 4, 'developer', '2025-11-17 10:00:00', '2025-11-17 13:00:00', 180, 'Setting up authentication scaffolding'),
(11, 4, NULL, 4, 'developer', '2025-11-18 09:00:00', '2025-11-18 11:00:00', 120, 'Implementing password reset functionality'),
(12, 9, NULL, 6, 'developer', '2025-11-16 09:00:00', '2025-11-16 13:00:00', 240, 'Building task list component structure'),
(13, 9, NULL, 6, 'developer', '2025-11-17 14:00:00', '2025-11-17 18:00:00', 240, 'Implementing drag-and-drop functionality'),
(14, 5, NULL, 7, 'designer', '2025-11-16 10:00:00', '2025-11-16 13:00:00', 180, 'Banner design concepts'),
(15, 5, NULL, 7, 'designer', '2025-11-17 09:00:00', '2025-11-17 12:00:00', 180, 'Final banner design and responsive versions'),
(16, 10, NULL, 8, 'designer', '2025-11-17 10:00:00', '2025-11-17 12:00:00', 120, 'App icon design variations'),
(17, 10, NULL, 8, 'designer', '2025-11-18 09:00:00', '2025-11-18 11:00:00', 120, 'Splash screen design'),
(18, 13, NULL, 7, 'designer', '2025-11-17 14:00:00', '2025-11-17 16:00:00', 120, 'Dashboard wireframe and layout planning'),
(19, 13, NULL, 7, 'designer', '2025-11-18 10:00:00', '2025-11-18 12:00:00', 120, 'Creating responsive sidebar navigation'),
(20, 2, NULL, 4, 'other', '2025-11-18 01:44:36', '2025-11-18 01:45:07', 32, NULL),
(21, 1, NULL, 7, 'other', '2025-11-18 11:51:56', '2025-11-18 11:52:28', 33, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','member') NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_task_status` enum('idle','working') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `full_name`, `email`, `remember_token`, `current_task_status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$db7gFHz0V3U3VoV/AWzIMedse.1Ho2gZXJOWvXfyp8zbxYTl6fJzy', 'admin', 'Admin User', 'admin@gmail.com', NULL, 'idle', '2025-11-17 18:03:56', '2025-11-17 18:03:56'),
(2, 'lead1', '$2y$12$X0gewmqjEo1jPPbEWJDMcuodHMa.SgD1LXTyFtot4OuA03qifkIbW', 'member', 'John Lead', 'lead@gmail.com', NULL, 'idle', '2025-11-17 18:03:56', '2025-11-17 18:03:56'),
(3, 'lead2', '$2y$12$egNwsQgnuMWISOvcM4RXZe2wKmuUMZBRMbdrhJU8IVoOeWMNw6l7K', 'member', 'Sarah Lead', 'sarah.lead@gmail.com', NULL, 'idle', '2025-11-17 18:03:56', '2025-11-17 18:03:56'),
(4, 'dev1', '$2y$12$MEiMpG9OUm22NvUTs/Q05OE8OCnt51lckNipMLiwqzpPT3YImYxsq', 'member', 'Michael Developer', 'dev1@gmail.com', NULL, 'idle', '2025-11-17 18:03:57', '2025-11-17 18:03:57'),
(5, 'dev2', '$2y$12$pN11fQSsTWgjjBabP6KsEOrXeQhYgqZEfGJF.Nswd1b58.40JLdtS', 'member', 'David Developer', 'dev2@gmail.com', NULL, 'idle', '2025-11-17 18:03:57', '2025-11-17 18:03:57'),
(6, 'dev3', '$2y$12$LEp5oVIjYs64xTS5KmFmS.WN/FZU0XvCBlFC7SVPtd4BWc1GjoSh6', 'member', 'James Developer', 'dev3@gmail.com', NULL, 'idle', '2025-11-17 18:03:57', '2025-11-17 18:03:57'),
(7, 'designer1', '$2y$12$rojS3X63z.BB509H1g3OuuBw.gjsjPlKu9qZUigF85JyOnQreE2Me', 'member', 'Emily Designer', 'designer1@gmail.com', NULL, 'idle', '2025-11-17 18:03:57', '2025-11-17 18:03:57'),
(8, 'designer2', '$2y$12$cViEhc8fe6i1kBjkK9cvAuGsRv34fx6k.MSPf0SOYcse0y.0qa0OK', 'member', 'Sophie Designer', 'designer2@gmail.com', NULL, 'idle', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(9, 'member1', '$2y$12$b90bZspLzzLHeidQaLR.hO1S6wQuDQr/cgsBUKDGdpiW51P1K1NIi', 'member', 'Alex Member', 'member1@gmail.com', NULL, 'idle', '2025-11-17 18:03:58', '2025-11-17 18:03:58'),
(10, 'member2', '$2y$12$uMdAguEFUkSRzZF9f6VOw.XqyI2gVRjzcPJDqeWBNyB7VNcnvNiJm', 'member', 'Chris Member', 'member2@gmail.com', NULL, 'idle', '2025-11-17 18:03:58', '2025-11-17 18:03:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `boards`
--
ALTER TABLE `boards`
  ADD PRIMARY KEY (`board_id`),
  ADD KEY `boards_project_id_index` (`project_id`);

--
-- Indexes for table `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`card_id`),
  ADD KEY `cards_board_id_index` (`board_id`),
  ADD KEY `cards_created_by_index` (`created_by`),
  ADD KEY `cards_project_id_index` (`project_id`);

--
-- Indexes for table `card_assignments`
--
ALTER TABLE `card_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `card_assignments_card_id_index` (`card_id`),
  ADD KEY `card_assignments_user_id_index` (`user_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `comments_card_id_index` (`card_id`),
  ADD KEY `comments_subtask_id_index` (`subtask_id`),
  ADD KEY `comments_user_id_index` (`user_id`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `files_card_id_index` (`card_id`),
  ADD KEY `files_uploaded_by_index` (`uploaded_by`);

--
-- Indexes for table `history_logs`
--
ALTER TABLE `history_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `history_logs_user_id_index` (`user_id`),
  ADD KEY `history_logs_project_id_index` (`project_id`);

--
-- Indexes for table `log_table`
--
ALTER TABLE `log_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_index` (`user_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`),
  ADD KEY `projects_created_by_index` (`created_by`);

--
-- Indexes for table `project_members`
--
ALTER TABLE `project_members`
  ADD PRIMARY KEY (`member_id`),
  ADD KEY `project_members_project_id_index` (`project_id`),
  ADD KEY `project_members_user_id_index` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `subtasks`
--
ALTER TABLE `subtasks`
  ADD PRIMARY KEY (`subtask_id`),
  ADD KEY `subtasks_card_id_index` (`card_id`);

--
-- Indexes for table `time_logs`
--
ALTER TABLE `time_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `time_logs_card_id_index` (`card_id`),
  ADD KEY `time_logs_subtask_id_index` (`subtask_id`),
  ADD KEY `time_logs_user_id_index` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `boards`
--
ALTER TABLE `boards`
  MODIFY `board_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `cards`
--
ALTER TABLE `cards`
  MODIFY `card_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `card_assignments`
--
ALTER TABLE `card_assignments`
  MODIFY `assignment_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `history_logs`
--
ALTER TABLE `history_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `log_table`
--
ALTER TABLE `log_table`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `project_members`
--
ALTER TABLE `project_members`
  MODIFY `member_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `subtasks`
--
ALTER TABLE `subtasks`
  MODIFY `subtask_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `time_logs`
--
ALTER TABLE `time_logs`
  MODIFY `log_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `boards`
--
ALTER TABLE `boards`
  ADD CONSTRAINT `boards_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE;

--
-- Constraints for table `cards`
--
ALTER TABLE `cards`
  ADD CONSTRAINT `cards_board_id_foreign` FOREIGN KEY (`board_id`) REFERENCES `boards` (`board_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cards_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cards_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE;

--
-- Constraints for table `card_assignments`
--
ALTER TABLE `card_assignments`
  ADD CONSTRAINT `card_assignments_card_id_foreign` FOREIGN KEY (`card_id`) REFERENCES `cards` (`card_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `card_assignments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_card_id_foreign` FOREIGN KEY (`card_id`) REFERENCES `cards` (`card_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_subtask_id_foreign` FOREIGN KEY (`subtask_id`) REFERENCES `subtasks` (`subtask_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `files`
--
ALTER TABLE `files`
  ADD CONSTRAINT `files_card_id_foreign` FOREIGN KEY (`card_id`) REFERENCES `cards` (`card_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `files_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `history_logs`
--
ALTER TABLE `history_logs`
  ADD CONSTRAINT `history_logs_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `history_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `project_members`
--
ALTER TABLE `project_members`
  ADD CONSTRAINT `project_members_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `subtasks`
--
ALTER TABLE `subtasks`
  ADD CONSTRAINT `subtasks_card_id_foreign` FOREIGN KEY (`card_id`) REFERENCES `cards` (`card_id`) ON DELETE CASCADE;

--
-- Constraints for table `time_logs`
--
ALTER TABLE `time_logs`
  ADD CONSTRAINT `time_logs_card_id_foreign` FOREIGN KEY (`card_id`) REFERENCES `cards` (`card_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `time_logs_subtask_id_foreign` FOREIGN KEY (`subtask_id`) REFERENCES `subtasks` (`subtask_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `time_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
