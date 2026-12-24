-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 24, 2026 at 06:09 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sumipavi_attendance`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Super Admin','HR Admin','Supervisor') COLLATE utf8mb4_unicode_ci DEFAULT 'HR Admin',
  `status` enum('Active','Inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'Active',
  `created_at` date NOT NULL,
  `last_login_at` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password_hash`, `role`, `status`, `created_at`, `last_login_at`) VALUES
('adm_karthik', 'Karthik Selvan', 'karthik.ops@sumipavi.com', '$2y$10$AYHxrpsqu60z1.9cOXGQIeV0iAEr6ef8bySfWXxAMazPIBHDOid/.', 'Supervisor', 'Active', '2026-10-25', '20 Dec 2026'),
('adm_pavi', 'Pavithra R.', 'pavi@sumipavi.com', '$2y$10$AYHxrpsqu60z1.9cOXGQIeV0iAEr6ef8bySfWXxAMazPIBHDOid/.', 'HR Admin', 'Active', '2026-09-18', '21 Dec 2026'),
('adm_sumi', 'Sumithra', 'admin@sumipavi.com', '$2y$10$AYHxrpsqu60z1.9cOXGQIeV0iAEr6ef8bySfWXxAMazPIBHDOid/.', 'Super Admin', 'Active', '2026-08-24', '22 Dec 2026');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_id` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Late','Leave','Absent') COLLATE utf8mb4_unicode_ci NOT NULL,
  `check_in` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `check_out` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `marked_by` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `attendance_date`, `status`, `check_in`, `check_out`, `notes`, `marked_by`) VALUES
('att_1', 'emp_1', '2026-12-22', 'Present', '08:57', '18:10', '', 'Sumithra'),
('att_10', 'emp_10', '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra'),
('att_2', 'emp_2', '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra'),
('att_274f1cbe434021aa', 'emp_0caf29acf45cbb59', '2026-12-24', 'Present', '09:00', '18:00', '', 'Sumithra'),
('att_3', 'emp_3', '2026-12-22', 'Late', '09:52', '18:45', 'Traffic delay reported', 'Sumithra'),
('att_4', 'emp_4', '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra'),
('att_5', 'emp_5', '2026-12-22', 'Present', '08:57', '18:10', '', 'Sumithra'),
('att_6', 'emp_6', '2026-12-22', 'Present', '09:22', '18:31', '', 'Sumithra'),
('att_7', 'emp_7', '2026-12-22', 'Leave', '', '', 'Approved casual leave', 'Sumithra'),
('att_8', 'emp_8', '2026-12-22', 'Present', '08:57', '18:10', '', 'Sumithra'),
('att_9', 'emp_9', '2026-12-22', 'Absent', '', '', 'Uninformed absence', 'Sumithra');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `department` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shift` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `joining_date` date NOT NULL,
  `status` enum('Active','Inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'Active',
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_code`, `full_name`, `email`, `phone`, `department`, `designation`, `shift`, `joining_date`, `status`, `remarks`) VALUES
('emp_0caf29acf45cbb59', 'SP-111', 'Test User', 'test.user@sumipavi.com', '9840012345', 'Engineering', 'Intern', '09:00 – 18:00', '2026-12-24', 'Active', 'joind madurai software team'),
('emp_1', 'SP-101', 'Aravind Kumar', 'aravind@sumipavi.com', '+91 98401 22314', 'Engineering', 'Frontend Developer', '09:00 – 18:00', '2024-03-11', 'Active', ''),
('emp_10', 'SP-110', 'Meenakshi Iyer', 'meenakshi@sumipavi.com', '+91 98412 98876', 'Design', 'Content Designer', '09:30 – 18:30', '2025-03-04', 'Active', ''),
('emp_2', 'SP-102', 'Divya Bharathi', 'divya@sumipavi.com', '+91 98402 33918', 'Design', 'UI/UX Designer', '09:30 – 18:30', '2024-05-20', 'Active', ''),
('emp_3', 'SP-103', 'Vigneshwaran M', 'vignesh@sumipavi.com', '+91 98403 88218', 'Engineering', 'Backend Engineer', '09:00 – 18:00', '2023-11-04', 'Active', ''),
('emp_4', 'SP-104', 'Keerthana S', 'keerthana@sumipavi.com', '+91 97901 66412', 'Human Resources', 'HR Executive', '09:30 – 18:30', '2024-08-01', 'Active', ''),
('emp_5', 'SP-105', 'Surya Prakash', 'surya@sumipavi.com', '+91 98405 44399', 'Operations', 'Operations Lead', '09:00 – 18:00', '2023-09-18', 'Active', ''),
('emp_6', 'SP-106', 'Nivetha Raj', 'nivetha@sumipavi.com', '+91 98845 77102', 'Finance', 'Accounts Analyst', '09:30 – 18:30', '2024-02-05', 'Active', ''),
('emp_7', 'SP-107', 'Pradeep Natarajan', 'pradeep@sumipavi.com', '+91 95661 31298', 'Sales', 'Account Executive', '13:00 – 22:00', '2024-09-02', 'Active', ''),
('emp_8', 'SP-108', 'Ananya Sundar', 'ananya@sumipavi.com', '+91 98408 88101', 'Engineering', 'QA Engineer', '09:00 – 18:00', '2025-01-13', 'Active', ''),
('emp_9', 'SP-109', 'Harish Balaji', 'harish@sumipavi.com', '+91 98941 14788', 'Operations', 'Shift Coordinator', '13:00 – 22:00', '2024-10-08', 'Active', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_emp_date` (`employee_id`,`attendance_date`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_code` (`employee_code`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
