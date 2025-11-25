-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 23 نوفمبر 2025 الساعة 23:44
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projects_portal`
--

-- --------------------------------------------------------

--
-- بنية الجدول `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `table_name`, `record_id`, `ip_address`, `user_agent`, `created_at`) VALUES
(13, NULL, 'REGISTER', 'تسجيل مستخدم جديد: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:24:16'),
(14, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:24:25'),
(15, 7, 'CREATE_COURSE', 'إنشاء مقرر: برمجة متقدمة', 'courses', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:25:29'),
(16, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:25:51'),
(17, NULL, 'REGISTER', 'تسجيل مستخدم جديد: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:26:20'),
(18, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:26:33'),
(19, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:26:47'),
(20, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:26:56'),
(21, 7, 'ENROLL', 'تسجيل طالب في مقرر', 'course_enrollments', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:27:16'),
(22, 7, 'CREATE_PROJECT', 'إنشاء مشروع: تطوير موقع تجارة إلكترونية متكامل&#039;', 'projects', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:44:25'),
(23, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:44:59'),
(24, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:45:12'),
(25, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:45:37'),
(26, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:46:08'),
(27, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:46:11'),
(28, 7, 'ADD_FEEDBACK', 'إضافة ملاحظة وتقييم', 'feedback', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 15:49:22'),
(29, 7, 'CREATE_PROJECT', 'إنشاء مشروع: php', 'projects', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:02:45'),
(30, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:02:57'),
(31, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:03:04'),
(32, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:03:29'),
(33, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:03:38'),
(34, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:03:40'),
(35, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:04:57'),
(36, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:05:04'),
(37, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:05:23'),
(38, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:05:29'),
(39, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:05:32'),
(40, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:15:27'),
(41, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:15:34'),
(42, 8, 'EXCEPTION', 'Too few arguments to function submitProject(), 3 passed in C:\\xampp\\htdocs\\projects_portal\\student\\project.php on line 38 and exactly 5 expected', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:15:49'),
(43, 8, 'EXCEPTION', 'Too few arguments to function submitProject(), 3 passed in C:\\xampp\\htdocs\\projects_portal\\student\\project.php on line 38 and exactly 5 expected', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:16:01'),
(44, 8, 'EXCEPTION', 'Too few arguments to function submitProject(), 3 passed in C:\\xampp\\htdocs\\projects_portal\\student\\project.php on line 38 and exactly 5 expected', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:16:07'),
(45, 8, 'EXCEPTION', 'Too few arguments to function submitProject(), 3 passed in C:\\xampp\\htdocs\\projects_portal\\student\\project.php on line 38 and exactly 5 expected', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:16:35'),
(46, 8, 'EXCEPTION', 'Too few arguments to function submitProject(), 3 passed in C:\\xampp\\htdocs\\projects_portal\\student\\project.php on line 38 and exactly 5 expected', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:16:43'),
(47, 8, 'EXCEPTION', 'Too few arguments to function submitProject(), 3 passed in C:\\xampp\\htdocs\\projects_portal\\student\\project.php on line 38 and exactly 5 expected', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:17:00'),
(48, 8, 'EXCEPTION', 'Too few arguments to function submitProject(), 3 passed in C:\\xampp\\htdocs\\projects_portal\\student\\project.php on line 38 and exactly 5 expected', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:17:07'),
(49, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:17:28'),
(50, 8, 'UPDATE_SUBMISSION', 'تحديث تسليم', 'submissions', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:17:33'),
(51, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:17:36'),
(52, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:17:38'),
(53, 7, 'CREATE_PROJECT', 'إنشاء مشروع: java', 'projects', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:29:32'),
(54, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:29:45'),
(55, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:29:52'),
(56, 8, 'UPDATE_SUBMISSION', 'تحديث تسليم', 'submissions', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:35:02'),
(57, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:35:09'),
(58, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:35:11'),
(59, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 31', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:42:25'),
(60, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:44:42'),
(61, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:44:51'),
(62, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:45:12'),
(63, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:45:17'),
(64, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:45:24'),
(65, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:45:31'),
(66, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:45:33'),
(67, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 31', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:45:44'),
(68, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:49:52'),
(69, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:50:00'),
(70, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:50:18'),
(71, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:50:24'),
(72, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:50:27'),
(73, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 31', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:50:38'),
(74, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 31', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 16:50:54'),
(75, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:14:15'),
(76, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:14:21'),
(77, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:14:34'),
(78, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:14:40'),
(79, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:14:43'),
(80, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:29:38'),
(81, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:29:47'),
(82, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:30:04'),
(83, 8, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:30:08'),
(84, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:30:11'),
(85, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:37:53'),
(86, NULL, 'REGISTER', 'تسجيل مستخدم جديد: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:38:31'),
(87, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:38:39'),
(88, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:38:44'),
(89, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:38:49'),
(90, 7, 'ENROLL', 'تسجيل طالب في مقرر', 'course_enrollments', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:39:15'),
(91, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:39:28'),
(92, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:39:35'),
(93, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:39:57'),
(94, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:40:08'),
(95, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:40:10'),
(96, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 20', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:48:58'),
(97, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 20', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:50:41'),
(98, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 20', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:50:41'),
(99, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 20', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:50:42'),
(100, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 20', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-10 17:50:43'),
(101, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:13:57'),
(102, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:30:30'),
(103, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:30:39'),
(104, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:31:14'),
(105, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:31:24'),
(106, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:31:52'),
(107, 9, 'UPDATE_SUBMISSION', 'تحديث تسليم', 'submissions', 10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:32:04'),
(108, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:32:30'),
(109, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:32:39'),
(110, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:42:21'),
(111, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:42:32'),
(112, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:42:50'),
(113, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:42:55'),
(114, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:43:03'),
(115, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:44:38'),
(116, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:44:46'),
(117, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:45:01'),
(118, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:45:08'),
(119, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:45:29'),
(120, 9, 'UPDATE_SUBMISSION', 'تحديث تسليم', 'submissions', 11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:45:38'),
(121, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:45:40'),
(122, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 11:45:47'),
(123, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:24:05'),
(124, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:26:52'),
(125, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:26:58'),
(126, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:27:18'),
(127, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:27:32'),
(128, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:27:42'),
(129, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:41:55'),
(130, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:42:03'),
(131, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:42:14'),
(132, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:42:51'),
(133, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:48:49'),
(134, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:48:59'),
(135, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:49:20'),
(136, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:49:29'),
(137, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:49:36'),
(138, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:53:14'),
(139, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:53:22'),
(140, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:53:49'),
(141, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:53:53'),
(142, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:54:11'),
(143, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:59:24'),
(144, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 12:59:31'),
(145, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:00:08'),
(146, 9, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 18, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:00:22'),
(147, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:00:23'),
(148, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:00:41'),
(149, 9, 'UPDATE_SUBMISSION', 'تحديث تسليم', 'submissions', 17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:10:54'),
(150, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:10:55'),
(151, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:11:01'),
(152, 7, 'ERROR', 'خطأ: Undefined array key \"teacher_id\" في C:\\xampp\\htdocs\\projects_portal\\download.php على السطر 26', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:28:40'),
(153, 7, 'ADD_FEEDBACK', 'إضافة ملاحظة وتقييم', 'feedback', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:34:19'),
(154, 7, 'ADD_FEEDBACK', 'إضافة ملاحظة وتقييم', 'feedback', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:35:46'),
(155, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:36:08'),
(156, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:36:17'),
(157, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 13:59:52'),
(158, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:00:45'),
(159, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:00:57'),
(160, 7, 'ADD_FEEDBACK', 'إضافة ملاحظة وتقييم', 'feedback', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:08:03'),
(161, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:14:02'),
(162, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:18:17'),
(163, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:29:16'),
(164, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:32:11'),
(165, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:32:17'),
(166, 9, 'UPDATE_SUBMISSION', 'تحديث تسليم', 'submissions', 17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 14:36:04'),
(167, 7, 'EXCEPTION', 'Call to undefined function getProjectStatusText()', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:05:49'),
(168, 7, 'EXCEPTION', 'Call to undefined function getProjectStatusText()', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:05:56'),
(169, 7, 'EXCEPTION', 'Call to undefined function getProjectStatusText()', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:05:59'),
(170, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:16:26'),
(171, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:16:26'),
(172, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:16:45'),
(173, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:16:45'),
(174, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:17:00'),
(175, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:17:00'),
(176, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:17:15'),
(177, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:17:15'),
(178, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:23:46'),
(179, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:23:46'),
(180, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:23:47'),
(181, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:23:47'),
(182, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:23:57'),
(183, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:23:57'),
(184, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:25:54'),
(185, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:25:54'),
(186, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:26:24'),
(187, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:26:24'),
(188, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:26:46'),
(189, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:26:46'),
(190, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:27:51'),
(191, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:27:51'),
(192, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:27:59'),
(193, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:27:59'),
(194, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:28:59'),
(195, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:28:59'),
(196, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:29:04'),
(197, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:29:04'),
(198, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:29:36'),
(199, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 15:29:46'),
(200, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:17:30'),
(201, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:18:14'),
(202, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:20:06'),
(203, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:20:43'),
(204, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:21:26'),
(205, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:21:26'),
(206, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:22:08'),
(207, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:11'),
(208, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:11'),
(209, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:11'),
(210, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:11'),
(211, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:12'),
(212, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:12'),
(213, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:12'),
(214, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:12'),
(215, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:17'),
(216, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:17'),
(217, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:19'),
(218, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:21'),
(219, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:27'),
(220, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:24:27'),
(221, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:27:32'),
(222, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:27:32'),
(223, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:27:35'),
(224, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:27:39'),
(225, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:27:44'),
(226, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:27:44'),
(227, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 53', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:30:25'),
(228, 7, 'ERROR', 'خطأ: Undefined variable $role في C:\\xampp\\htdocs\\projects_portal\\teacher\\courses.php على السطر 56', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:30:25'),
(229, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:55:45'),
(230, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-11 16:55:52'),
(231, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 11:49:28'),
(232, 7, 'ADD_FEEDBACK', 'إضافة ملاحظة وتقييم', 'feedback', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 11:50:39'),
(233, 7, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 11:51:20'),
(234, 9, 'LOGIN', 'تسجيل دخول: mohammed', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 11:51:27'),
(235, 9, 'UPDATE_SUBMISSION', 'تحديث تسليم', 'submissions', 17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 11:52:16');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `table_name`, `record_id`, `ip_address`, `user_agent`, `created_at`) VALUES
(236, 9, 'LOGOUT', 'تسجيل خروج', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 12:24:00'),
(237, 8, 'LOGIN', 'تسجيل دخول: student', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 12:47:11'),
(238, 8, 'SUBMIT_PROJECT', 'تسليم مشروع', 'submissions', 19, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-12 12:48:31'),
(239, 7, 'LOGIN', 'تسجيل دخول: admin1', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-23 22:40:56');

-- --------------------------------------------------------

--
-- بنية الجدول `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `submission_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `is_private` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `code` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `teacher_id` int(11) NOT NULL,
  `semester` varchar(50) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT NULL,
  `max_students` int(11) DEFAULT 50,
  `credits` int(11) DEFAULT NULL,
  `status` enum('active','inactive','archived') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `courses`
--

INSERT INTO `courses` (`id`, `name`, `code`, `description`, `teacher_id`, `semester`, `academic_year`, `max_students`, `credits`, `status`, `created_at`, `updated_at`) VALUES
(1, 'برمجة الويب المتقدمة', 'CS301', 'مقرر متقدم في تطوير تطبيقات الويب باستخدام PHP و MySQL', 1, 'الفصل الأول', '2024-2025', 50, NULL, 'active', '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(2, 'قواعد البيانات', 'CS201', 'مقرر شامل عن قواعد البيانات العلاقية والاستعلامات', 2, 'الفصل الأول', '2024-2025', 50, NULL, 'active', '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(3, 'هندسة البرمجيات', 'CS401', 'مقرر في تصميم وتطوير البرمجيات بطرق احترافية', 1, 'الفصل الثاني', '2024-2025', 50, NULL, 'active', '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(4, 'برمجة متقدمة', 'CS101', 'مقرر متقدم في تطوير تطبيقات الويب باستخدام PHP', 7, 'الفصل الأول', '2025-2024', 50, NULL, 'active', '2025-11-10 15:25:29', '2025-11-10 15:25:29');

-- --------------------------------------------------------

--
-- بنية الجدول `course_enrollments`
--

CREATE TABLE `course_enrollments` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','dropped','completed') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `course_enrollments`
--

INSERT INTO `course_enrollments` (`id`, `course_id`, `student_id`, `enrollment_date`, `status`) VALUES
(1, 1, 3, '2025-11-10 15:15:35', 'active'),
(2, 1, 4, '2025-11-10 15:15:35', 'active'),
(3, 1, 5, '2025-11-10 15:15:35', 'active'),
(4, 2, 3, '2025-11-10 15:15:35', 'active'),
(5, 2, 4, '2025-11-10 15:15:35', 'active'),
(6, 2, 5, '2025-11-10 15:15:35', 'active'),
(7, 3, 3, '2025-11-10 15:15:35', 'active'),
(8, 3, 4, '2025-11-10 15:15:35', 'active'),
(9, 4, 8, '2025-11-10 15:27:16', 'active'),
(10, 4, 9, '2025-11-10 17:39:15', 'active');

-- --------------------------------------------------------

--
-- بنية الجدول `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `submission_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `grade` decimal(5,2) DEFAULT NULL,
  `max_grade` decimal(5,2) DEFAULT 100.00,
  `comments` longtext DEFAULT NULL,
  `rubric_score` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`rubric_score`)),
  `is_final` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `file_uploads`
--

CREATE TABLE `file_uploads` (
  `id` int(11) NOT NULL,
  `submission_id` int(11) DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','warning','success','error','deadline') DEFAULT 'info',
  `related_id` int(11) DEFAULT NULL,
  `related_type` varchar(50) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` longtext DEFAULT NULL,
  `instructions` longtext DEFAULT NULL,
  `due_date` datetime NOT NULL,
  `max_file_size` int(11) DEFAULT 52428800,
  `allowed_extensions` varchar(255) DEFAULT 'pdf,doc,docx,zip,rar,txt,pptx,xlsx,jpg,png',
  `status` enum('draft','published','closed','grading','completed') DEFAULT 'draft',
  `is_group` tinyint(1) DEFAULT 0,
  `max_group_size` int(11) DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `projects`
--

INSERT INTO `projects` (`id`, `course_id`, `title`, `description`, `instructions`, `due_date`, `max_file_size`, `allowed_extensions`, `status`, `is_group`, `max_group_size`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'موقع تجارة إلكترونية', 'تطوير موقع تجارة إلكترونية متكامل', 'يجب تطوير موقع يحتوي على سلة التسوق والدفع', '2025-11-24 18:15:35', 52428800, 'pdf,doc,docx,zip,rar,txt,pptx,xlsx,jpg,png', 'published', 0, 1, 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(2, 1, 'نظام إدارة المحتوى', 'بناء نظام CMS بسيط', 'يجب أن يحتوي على إدارة المستخدمين والمحتوى', '2025-12-01 18:15:35', 52428800, 'pdf,doc,docx,zip,rar,txt,pptx,xlsx,jpg,png', 'published', 0, 1, 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(3, 2, 'تصميم قاعدة بيانات', 'تصميم قاعدة بيانات لنظام إدارة مدرسة', 'استخدم نموذج البيانات المعطى', '2025-11-20 18:15:35', 52428800, 'pdf,doc,docx,zip,rar,txt,pptx,xlsx,jpg,png', 'published', 0, 1, 2, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(9, 4, 'تطوير موقع تجارة إلكترونية متكامل&#039;', 'تطوير موقع تجارة إلكترونية متكامل&#039;', 'تطوير موقع تجارة إلكترونية متكامل&#039;', '2025-12-12 18:43:00', 52428800, 'pdf,doc,docx,zip,rar,txt,pptx,xlsx,jpg,png', 'published', 0, 1, 7, '2025-11-10 15:44:25', '2025-11-10 15:44:25');

-- --------------------------------------------------------

--
-- بنية الجدول `statistics`
--

CREATE TABLE `statistics` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `total_students` int(11) DEFAULT 0,
  `total_projects` int(11) DEFAULT 0,
  `total_submissions` int(11) DEFAULT 0,
  `average_grade` decimal(5,2) DEFAULT NULL,
  `submission_rate` decimal(5,2) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_late` tinyint(1) DEFAULT 0,
  `status` enum('submitted','reviewed','graded','returned') DEFAULT 'submitted',
  `version` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `submissions`
--

INSERT INTO `submissions` (`id`, `project_id`, `student_id`, `file_name`, `file_path`, `file_size`, `file_type`, `submission_date`, `is_late`, `status`, `version`, `created_at`, `updated_at`) VALUES
(19, 9, 8, 'os.zip', 'os_6914821f98528.zip', 1164701, NULL, '2025-11-12 12:48:31', 0, 'submitted', 1, '2025-11-12 12:48:31', '2025-11-12 12:48:31');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('student','teacher','admin') DEFAULT 'student',
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `avatar`, `bio`, `phone`, `department`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'teacher1', 'teacher1@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'د. أحمد محمد', 'teacher', NULL, NULL, NULL, 'تقنية المعلومات', 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(2, 'teacher2', 'teacher2@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'د. فاطمة علي', 'teacher', NULL, NULL, NULL, 'تقنية المعلومات', 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(3, 'student1', 'student1@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'محمد علي', 'student', NULL, NULL, NULL, 'تقنية المعلومات', 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(4, 'student2', 'student2@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'فاطمة أحمد', 'student', NULL, NULL, NULL, 'تقنية المعلومات', 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(5, 'student3', 'student3@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'حسن محمود', 'student', NULL, NULL, NULL, 'تقنية المعلومات', 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(6, 'admin', 'admin@example.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/tvO', 'مسؤول النظام', 'admin', NULL, NULL, NULL, 'الإدارة', 1, '2025-11-10 15:15:35', '2025-11-10 15:15:35'),
(7, 'admin1', 'admin@gmail.com', '$2y$10$4fP8bDrpMk8mRs4v5xdz5.LEl2W5D1wnLLaPeb29PiwxPN2fh4MXq', 'admin', 'teacher', NULL, NULL, '', '', 1, '2025-11-10 15:24:16', '2025-11-10 15:24:16'),
(8, 'student', 'student@gmail.com', '$2y$10$EW7kGQTeU8G4XY6XDGFnJuPNX3LALECI1vckX3Q4M4FNTh9MS0PXe', 'student', 'student', NULL, NULL, '', '', 1, '2025-11-10 15:26:20', '2025-11-10 15:26:20'),
(9, 'mohammed', 'mohammed@gmail.com', '$2y$10$MbtMxRMhAkIuo.lyl1jxT.IwDCVF.HIeU5TwXwMCLNbYBumr8BY/K', 'mohammed', 'student', NULL, NULL, '', '', 1, '2025-11-10 17:38:31', '2025-11-10 17:38:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_submission` (`submission_id`),
  ADD KEY `idx_user` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_teacher` (`teacher_id`),
  ADD KEY `idx_code` (`code`);

--
-- Indexes for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`course_id`,`student_id`),
  ADD KEY `idx_course` (`course_id`),
  ADD KEY `idx_student` (`student_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_submission` (`submission_id`),
  ADD KEY `idx_teacher` (`teacher_id`);

--
-- Indexes for table `file_uploads`
--
ALTER TABLE `file_uploads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`),
  ADD KEY `idx_submission` (`submission_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_read` (`is_read`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_course` (`course_id`),
  ADD KEY `idx_due_date` (`due_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `statistics`
--
ALTER TABLE `statistics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_course` (`course_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_submission` (`project_id`,`student_id`),
  ADD KEY `idx_project` (`project_id`),
  ADD KEY `idx_student` (`student_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=240;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `file_uploads`
--
ALTER TABLE `file_uploads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `statistics`
--
ALTER TABLE `statistics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD CONSTRAINT `course_enrollments_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_enrollments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `file_uploads`
--
ALTER TABLE `file_uploads`
  ADD CONSTRAINT `file_uploads_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `file_uploads_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `projects_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `statistics`
--
ALTER TABLE `statistics`
  ADD CONSTRAINT `statistics_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
