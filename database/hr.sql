-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2026 at 04:19 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hr`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` enum('company_news','policy_updates','events','hr','it_updates') NOT NULL,
  `description` text NOT NULL,
  `content` longtext NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `featured_announcement` tinyint(1) NOT NULL DEFAULT 0,
  `high_priority` tinyint(1) NOT NULL DEFAULT 0,
  `company_wide_announcement` tinyint(1) NOT NULL DEFAULT 0,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `name`, `category`, `description`, `content`, `start_date`, `end_date`, `document_path`, `featured_announcement`, `high_priority`, `company_wide_announcement`, `branch_id`, `department_id`, `created_at`, `updated_at`) VALUES
(1, 'Brock Mcintyre', 'company_news', 'Omnis consequat Aut', 'Qui rerum ut volupta', '2026-05-19', '2026-05-28', 'organization_structure/Documents/uMdRBjyXTCAw68ZVw4jyLw6Kkrm7VcmEQ16z6EGf.png', 1, 1, 1, NULL, NULL, '2026-05-19 18:41:30', '2026-05-19 19:17:31'),
(2, 'Amber Wong', 'events', 'Est id commodo molli', 'Officia et et vitae', '2026-05-19', '2026-05-20', NULL, 1, 1, 0, 1, 2, '2026-05-19 19:21:27', '2026-05-19 19:21:27'),
(3, 'Welcome to New Financial Year 2027', 'company_news', 'Important updates and goals for the new financial year', 'Dear Team, As we begin the new financial year, we are excited to share our strategic goals and initiatives. This year, we focus on innovation, employee development, and sustainable growth. We have planned several training programs, team building activities, and performance improvement initiatives. Your dedication and hard work are the foundation of our success. Let us work together to achieve new milestones and create a positive impact in our industry.', '2026-12-20', '2027-01-03', NULL, 1, 1, 0, 6, 1, '2026-07-14 01:44:07', '2026-07-14 01:44:07'),
(4, 'Updated Employee Handbook and Policies', 'policy_updates', 'Important changes to company policies and procedures', 'We have updated our Employee Handbook to reflect current best practices and regulatory requirements. Key changes include updated leave policies, remote work guidelines, performance evaluation criteria, and code of conduct. All employees are required to review the updated handbook and acknowledge receipt. The new policies are effective immediately. Please contact HR department for any clarifications or questions regarding the policy changes.', '2026-07-14', '2026-07-31', NULL, 1, 1, 1, NULL, NULL, '2026-07-14 01:45:24', '2026-07-14 01:45:24'),
(5, 'New Employee Benefits Program Launch', 'hr', 'Enhanced benefits package for all employees', 'We are pleased to announce the launch of our enhanced employee benefits program. New benefits include expanded health insurance coverage, flexible spending accounts, professional development allowances, and wellness programs. The program also includes mental health support, childcare assistance, and transportation allowances. Enrollment is mandatory for all eligible employees. Detailed information and enrollment forms are available on the employee portal.', '2026-08-01', '2026-08-31', NULL, 1, 1, 1, NULL, NULL, '2026-07-14 01:46:49', '2026-07-14 01:46:49');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `days` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `reason` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` enum('approved','pending','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `employee_id`, `leave_type_id`, `start_date`, `end_date`, `days`, `reason`, `attachment`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-06-04', '2026-06-04', 1, NULL, NULL, 'approved', '2026-06-04 11:54:51', '2026-06-04 11:54:59'),
(2, 2, 1, '2026-06-04', '2026-06-04', 1, NULL, NULL, 'pending', '2026-06-04 11:56:21', '2026-06-04 11:56:21'),
(3, 5, 1, '2026-06-04', '2026-06-04', 1, NULL, NULL, 'pending', '2026-06-04 11:56:54', '2026-06-04 11:56:54'),
(4, 11, 1, '2026-06-04', '2026-06-04', 1, NULL, NULL, 'pending', '2026-06-04 11:57:18', '2026-06-04 11:57:18'),
(5, 1, 3, '2026-06-08', '2026-06-08', 1, NULL, NULL, 'approved', '2026-06-07 20:39:58', '2026-06-07 20:40:06'),
(6, 1, 1, '2026-06-29', '2026-07-02', 4, NULL, NULL, 'approved', '2026-06-09 13:08:07', '2026-06-09 13:08:12');

-- --------------------------------------------------------

--
-- Table structure for table `assets`
--

CREATE TABLE `assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `asset_type_id` bigint(20) UNSIGNED NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `purchase_date` date NOT NULL,
  `purchase_cost` decimal(12,2) NOT NULL,
  `status` enum('available','assigned','under_maintenance','disposed') NOT NULL,
  `condition` enum('new','good','fair','poor') NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `warranty_information` varchar(255) DEFAULT NULL,
  `warranty_exp_date` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `depreciation` enum('no_depreciation','straight_line','reducing_balance') DEFAULT NULL,
  `useful_life` tinyint(3) UNSIGNED DEFAULT NULL,
  `salvage_value` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `assets`
--

INSERT INTO `assets` (`id`, `name`, `asset_type_id`, `serial_number`, `code`, `purchase_date`, `purchase_cost`, `status`, `condition`, `description`, `location`, `supplier`, `warranty_information`, `warranty_exp_date`, `image`, `document`, `depreciation`, `useful_life`, `salvage_value`, `created_at`, `updated_at`) VALUES
(1, 'TP-Link Wireless Router', 1, 'TP001', 'NET002', '2025-02-10', 8000.00, 'available', 'good', 'Standard Network Equipment for business operations', 'Main Office', 'Tech Solutions Pvt Ltd', '2 Year Manufacturer Warranty', '2028-01-01', 'asset/image/MgDJftumbtMFK0NOqWR8KSFwlqUmmX0UGCIsqWuK.png', 'asset/document/UpgPw3SMsDVLTXH7r3ZxGZXOhxe71aOgR4dr2CH5.pdf', 'straight_line', 5, 800.00, '2026-06-14 10:21:41', '2026-06-16 10:57:24'),
(2, 'Honda City 2022', 2, 'HC001', 'VEH002', '2025-05-01', 1800000.00, 'under_maintenance', 'good', 'Standard Vehicles for business operations', 'Main Office', 'Tech Solutions Pvt Ltd', '2 Year Manufacturer Warranty', '2027-05-01', NULL, NULL, 'reducing_balance', 20, 500000.00, '2026-06-17 05:35:25', '2026-07-15 00:27:28'),
(3, 'Conference Table 12-Seater', 3, 'FU003', 'FUR003', '2024-09-01', 35000.00, 'under_maintenance', 'fair', 'Standard Furniture for business operations', 'Main Office', 'Tech Solutions Pvt Ltd', '1 Year Manufacturer Warranty', '2025-09-01', NULL, NULL, 'straight_line', 5, 2000.00, '2026-06-17 12:15:45', '2026-06-17 12:15:45'),
(4, 'Brother MFC Scanner', 4, 'BR001', 'OFF003', '2025-08-05', 35000.00, 'assigned', 'good', 'Standard Office Equipment for business operations', 'Main Office', 'Tech Solutions Pvt Ltd', '2 Year Manufacturer Warranty', '2026-08-05', NULL, NULL, 'reducing_balance', 8, 1500.00, '2026-06-17 13:04:04', '2026-07-15 00:24:01');

-- --------------------------------------------------------

--
-- Table structure for table `asset_assignments`
--

CREATE TABLE `asset_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `checkout_date` date DEFAULT NULL,
  `expected_return_date` date DEFAULT NULL,
  `checkout_condition` enum('new','good','fair','poor') DEFAULT NULL,
  `checkout_notes` text DEFAULT NULL,
  `checkin_date` date DEFAULT NULL,
  `checkin_condition` enum('new','good','fair','poor') DEFAULT NULL,
  `checkin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_assignments`
--

INSERT INTO `asset_assignments` (`id`, `asset_id`, `employee_id`, `checkout_date`, `expected_return_date`, `checkout_condition`, `checkout_notes`, `checkin_date`, `checkin_condition`, `checkin_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-06-14', '2026-06-16', 'good', NULL, '2026-06-17', 'good', NULL, '2026-06-14 12:59:07', '2026-06-14 13:54:32'),
(2, 1, 2, '2026-06-16', '2026-06-17', 'good', NULL, '2026-06-17', 'good', NULL, '2026-06-15 18:29:31', '2026-06-15 18:29:50'),
(3, 1, 1, '2026-06-16', '2026-06-17', 'good', NULL, '2026-06-17', 'good', NULL, '2026-06-16 05:40:15', '2026-06-16 05:40:47'),
(4, 1, 1, '2026-06-16', '2026-06-18', 'good', NULL, '2026-06-16', 'good', NULL, '2026-06-16 07:58:24', '2026-06-16 10:57:24'),
(5, 4, 4, '2026-07-15', '2026-07-17', 'good', NULL, NULL, NULL, NULL, '2026-07-15 00:24:01', '2026-07-15 00:24:01');

-- --------------------------------------------------------

--
-- Table structure for table `asset_maintenances`
--

CREATE TABLE `asset_maintenances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `asset_id` bigint(20) UNSIGNED NOT NULL,
  `maintenance_type` enum('repair','preventive','calibration','software_update','hardware_upgrade') DEFAULT NULL,
  `start_date` date NOT NULL,
  `expected_return_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `cost` decimal(8,2) NOT NULL,
  `details` text NOT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_maintenances`
--

INSERT INTO `asset_maintenances` (`id`, `asset_id`, `maintenance_type`, `start_date`, `expected_return_date`, `end_date`, `cost`, `details`, `supplier`, `created_at`, `updated_at`) VALUES
(1, 1, 'repair', '2026-06-16', '2026-06-17', '2026-06-16', 500.00, 'sdwsd', 'aaa', '2026-06-15 22:12:34', '2026-06-15 22:21:43'),
(2, 1, 'preventive', '2026-06-17', '2026-06-18', '2026-06-16', 555.00, 'aaaa', 'aaa', '2026-06-15 22:26:18', '2026-06-15 22:27:01'),
(3, 1, 'calibration', '2026-06-18', '2026-06-19', '2026-06-16', 777.00, 'www', 'eee', '2026-06-15 22:46:46', '2026-06-15 22:48:59'),
(4, 1, 'repair', '2026-06-16', '2026-06-17', '2026-06-16', 500.00, 'gfdglfdgf', 'fddfhf', '2026-06-16 05:41:25', '2026-06-16 05:41:49'),
(5, 2, 'repair', '2026-07-16', '2026-07-23', NULL, 5000.00, 'Replace Oil', 'Tech Solutions Pvt Ltd', '2026-07-15 00:27:28', '2026-07-15 00:27:28');

-- --------------------------------------------------------

--
-- Table structure for table `asset_types`
--

CREATE TABLE `asset_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asset_types`
--

INSERT INTO `asset_types` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Network Equipment', 'Networking hardware', '2026-06-14 04:17:57', '2026-06-14 04:17:57'),
(2, 'Vehicles', 'Company vehicles', '2026-06-14 04:18:30', '2026-06-14 04:18:30'),
(3, 'Furniture', 'Office furniture including desks, chairs, cabinets, conference tables, and other workplace essentials used for daily operations.', '2026-06-14 04:18:47', '2026-06-14 04:18:47'),
(4, 'Office Equipment', 'Office machinery', '2026-06-14 04:19:12', '2026-06-14 04:19:12'),
(5, 'Mobile Devices', 'Portable electronic devices such as smartphones and tablets assigned to employees for communication, work tasks, and business use.', '2026-06-14 04:19:36', '2026-06-14 04:19:36'),
(6, 'Computer Hardware', 'Computing equipment', '2026-06-14 04:20:03', '2026-06-14 04:20:03');

-- --------------------------------------------------------

--
-- Table structure for table `attendnce_records`
--

CREATE TABLE `attendnce_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `regularization_id` bigint(20) UNSIGNED DEFAULT NULL,
  `biometric_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date` date NOT NULL,
  `clockin` time DEFAULT NULL,
  `clockout` time DEFAULT NULL,
  `source` enum('biometric','regularization','manual') DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendnce_records`
--

INSERT INTO `attendnce_records` (`id`, `employee_id`, `regularization_id`, `biometric_id`, `date`, `clockin`, `clockout`, `source`, `notes`, `created_at`, `updated_at`) VALUES
(9, 1, NULL, 18, '2026-06-01', '08:00:00', '16:00:00', 'biometric', 'From Biometric', '2026-06-08 00:14:46', '2026-06-08 00:40:10'),
(10, 1, NULL, 19, '2026-06-02', '08:00:00', '20:00:00', 'biometric', 'From Biometric', '2026-06-08 00:15:13', '2026-06-08 00:15:13'),
(12, 1, 7, NULL, '2026-06-03', '08:00:00', '16:00:00', 'regularization', 'From Regularization', '2026-06-08 01:52:09', '2026-06-08 01:52:09');

-- --------------------------------------------------------

--
-- Table structure for table `awards`
--

CREATE TABLE `awards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `award_type_id` bigint(20) UNSIGNED NOT NULL,
  `award_date` date NOT NULL,
  `gift` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `certificate_path` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `awards`
--

INSERT INTO `awards` (`id`, `employee_id`, `award_type_id`, `award_date`, `gift`, `description`, `certificate_path`, `photo_path`, `created_at`, `updated_at`) VALUES
(1, 8, 2, '2026-05-11', 'In ex incididunt ut', 'Necessitatibus paria', NULL, NULL, '2026-05-11 17:44:01', '2026-05-11 17:44:01'),
(3, 2, 1, '2026-07-14', 'Dinner Voucher', NULL, NULL, NULL, '2026-07-14 04:38:04', '2026-07-14 04:38:04'),
(4, 1, 2, '2026-07-01', 'Plaque', NULL, NULL, NULL, '2026-07-14 04:54:01', '2026-07-14 04:54:01'),
(5, 11, 6, '2026-07-16', 'Medal', NULL, NULL, NULL, '2026-07-14 04:55:19', '2026-07-14 04:55:19'),
(6, 6, 6, '2026-07-30', 'Gift Voucher', NULL, NULL, NULL, '2026-07-14 04:57:06', '2026-07-14 04:57:06'),
(7, 9, 3, '2026-07-28', 'Bonus Cash', NULL, NULL, NULL, '2026-07-14 04:57:49', '2026-07-14 04:57:49');

-- --------------------------------------------------------

--
-- Table structure for table `award_types`
--

CREATE TABLE `award_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `award_types`
--

INSERT INTO `award_types` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Employee of the Month', 'Outstanding performance and dedication award', 'active', '2026-05-11 01:05:49', '2026-05-11 01:05:49'),
(2, 'Employee of the Year', 'Annual recognition for exceptional contributions, consistent excellence, and outstanding dedication throughout the year', 'active', '2026-05-11 01:06:11', '2026-05-11 01:06:11'),
(3, 'Excellence Award', 'Excellence in quality, innovation, and standards', 'active', '2026-05-11 01:06:35', '2026-05-11 01:06:35'),
(4, 'Innovation Award', 'Recognition for outstanding creative thinking, impactful innovative solutions, and continuous contributions toward improving processes, driving efficiency, and fostering a culture of innovation within the organization', 'active', '2026-07-14 01:23:00', '2026-07-14 01:23:00'),
(5, 'Leadership Award', 'Recognition for exceptional leadership and team guidance', 'active', '2026-07-14 01:23:15', '2026-07-14 01:23:15'),
(6, 'Customer Service Award', 'Recognition for outstanding customer service, consistently high client satisfaction, and excellence in building and maintaining strong, long-term customer relationships through professionalism, responsiveness, and care', 'active', '2026-07-14 01:23:31', '2026-07-14 01:23:31');

-- --------------------------------------------------------

--
-- Table structure for table `balances`
--

CREATE TABLE `balances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `total_days` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `used_days` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `balances`
--

INSERT INTO `balances` (`id`, `employee_id`, `leave_type_id`, `total_days`, `used_days`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 21, 5, '2026-06-04 11:54:51', '2026-06-09 13:08:12'),
(2, 2, 1, 21, 0, '2026-06-04 11:56:21', '2026-06-04 11:56:21'),
(3, 5, 1, 21, 0, '2026-06-04 11:56:54', '2026-06-04 11:56:54'),
(4, 11, 1, 21, 0, '2026-06-04 11:57:18', '2026-06-04 11:57:18'),
(5, 1, 3, 5, 1, '2026-06-07 20:39:58', '2026-06-07 20:40:06');

-- --------------------------------------------------------

--
-- Table structure for table `biometrics`
--

CREATE TABLE `biometrics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `clockin` time DEFAULT NULL,
  `clockout` time DEFAULT NULL,
  `total_entries` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `biometrics`
--

INSERT INTO `biometrics` (`id`, `employee_id`, `date`, `clockin`, `clockout`, `total_entries`, `created_at`, `updated_at`) VALUES
(18, 1, '2026-06-01', '08:00:00', '16:00:00', 2, '2026-06-08 00:14:46', '2026-06-08 00:40:10'),
(19, 1, '2026-06-02', '08:00:00', '20:00:00', 2, '2026-06-08 00:15:13', '2026-06-08 00:15:13'),
(20, 1, '2026-06-03', '09:00:00', '16:00:00', 2, '2026-06-08 00:15:42', '2026-06-08 00:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Main Office', 'active', '2026-05-11 19:55:21', '2026-05-11 19:55:21'),
(2, 'Downtown Branch', 'active', '2026-05-11 19:55:21', '2026-05-11 19:55:21'),
(3, 'North Branch', 'active', '2026-05-11 19:55:21', '2026-05-11 19:55:21'),
(4, 'City Center', 'active', '2026-07-14 00:34:08', '2026-07-14 00:34:08'),
(5, 'Business Park', 'active', '2026-07-14 00:34:16', '2026-07-14 00:34:16'),
(6, 'Corporate Center', 'active', '2026-07-14 00:34:25', '2026-07-14 00:34:25'),
(7, 'West Branch', 'active', '2026-07-14 00:34:35', '2026-07-14 00:34:35'),
(8, 'East Branch', 'active', '2026-07-14 00:34:45', '2026-07-14 00:34:45'),
(9, 'South Branch', 'active', '2026-07-14 00:35:02', '2026-07-14 00:35:02');

-- --------------------------------------------------------

--
-- Table structure for table `branch_holiday`
--

CREATE TABLE `branch_holiday` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `holiday_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branch_holiday`
--

INSERT INTO `branch_holiday` (`id`, `branch_id`, `holiday_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, NULL, NULL),
(2, 2, 2, NULL, NULL),
(3, 3, 2, NULL, NULL),
(4, 1, 3, '2026-05-19 09:57:19', '2026-05-19 09:57:19'),
(5, 1, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(6, 2, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(7, 3, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(8, 4, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(9, 5, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(10, 6, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(11, 7, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(12, 8, 4, '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(13, 1, 5, '2026-07-14 01:34:27', '2026-07-14 01:34:27'),
(14, 2, 5, '2026-07-14 01:34:27', '2026-07-14 01:34:27'),
(15, 3, 5, '2026-07-14 01:34:27', '2026-07-14 01:34:27'),
(16, 4, 5, '2026-07-14 01:34:27', '2026-07-14 01:34:27'),
(17, 5, 5, '2026-07-14 01:34:27', '2026-07-14 01:34:27'),
(18, 2, 6, '2026-07-14 01:35:24', '2026-07-14 01:35:24'),
(19, 3, 6, '2026-07-14 01:35:24', '2026-07-14 01:35:24'),
(20, 5, 6, '2026-07-14 01:35:24', '2026-07-14 01:35:24'),
(21, 6, 6, '2026-07-14 01:35:24', '2026-07-14 01:35:24'),
(22, 7, 6, '2026-07-14 01:35:24', '2026-07-14 01:35:24'),
(23, 8, 6, '2026-07-14 01:35:24', '2026-07-14 01:35:24'),
(24, 3, 7, '2026-07-14 01:36:29', '2026-07-14 01:36:29'),
(25, 4, 7, '2026-07-14 01:36:29', '2026-07-14 01:36:29'),
(26, 5, 7, '2026-07-14 01:36:29', '2026-07-14 01:36:29'),
(27, 8, 7, '2026-07-14 01:36:29', '2026-07-14 01:36:29'),
(28, 9, 7, '2026-07-14 01:36:29', '2026-07-14 01:36:29'),
(29, 4, 8, '2026-07-14 01:37:27', '2026-07-14 01:37:27'),
(30, 5, 8, '2026-07-14 01:37:27', '2026-07-14 01:37:27'),
(31, 6, 8, '2026-07-14 01:37:27', '2026-07-14 01:37:27'),
(32, 7, 8, '2026-07-14 01:37:27', '2026-07-14 01:37:27'),
(33, 8, 8, '2026-07-14 01:37:27', '2026-07-14 01:37:27'),
(34, 9, 8, '2026-07-14 01:37:27', '2026-07-14 01:37:27');

-- --------------------------------------------------------

--
-- Table structure for table `business_settings`
--

CREATE TABLE `business_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `branch_id` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `business_settings`
--

INSERT INTO `business_settings` (`id`, `type`, `value`, `branch_id`, `created_at`, `updated_at`) VALUES
(1, 'language', '[{\"code\":\"en\",\"name\":\"English\",\"status\":1},{\"code\":\"ar\",\"name\":\"Arabic\",\"status\":1}]', NULL, '2026-05-09 20:11:59', '2026-05-09 20:11:59');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('hr-cache-active_policy', 'O:28:\"App\\Models\\attendance\\Policy\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:8:\"policies\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:10:{s:2:\"id\";i:2;s:4:\"name\";s:26:\"Flexible Attendance Policy\";s:10:\"late_grace\";i:30;s:11:\"early_grace\";i:30;s:14:\"overtime_grace\";i:2;s:13:\"overtime_rate\";i:175;s:11:\"description\";s:86:\"Flexible attendance policy with extended grace periods for remote and flexible workers\";s:6:\"status\";s:6:\"active\";s:10:\"created_at\";s:19:\"2026-06-09 12:17:42\";s:10:\"updated_at\";s:19:\"2026-06-09 12:17:42\";}s:11:\"\0*\0original\";a:10:{s:2:\"id\";i:2;s:4:\"name\";s:26:\"Flexible Attendance Policy\";s:10:\"late_grace\";i:30;s:11:\"early_grace\";i:30;s:14:\"overtime_grace\";i:2;s:13:\"overtime_rate\";i:175;s:11:\"description\";s:86:\"Flexible attendance policy with extended grace periods for remote and flexible workers\";s:6:\"status\";s:6:\"active\";s:10:\"created_at\";s:19:\"2026-06-09 12:17:42\";s:10:\"updated_at\";s:19:\"2026-06-09 12:17:42\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:1:{i:0;s:2:\"id\";}}', 1784083438);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_posting_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_source_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `experience` tinyint(3) UNSIGNED NOT NULL,
  `current_salary` mediumint(8) UNSIGNED NOT NULL,
  `expected_salary` mediumint(8) UNSIGNED NOT NULL,
  `notice_period` tinyint(3) UNSIGNED DEFAULT NULL,
  `gender` enum('male','female') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `terms_and_conditions` tinyint(1) DEFAULT NULL,
  `status` enum('new','screening','interview','offer','hired','rejected') NOT NULL DEFAULT 'new',
  `employee_converted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `job_posting_id`, `candidate_source_id`, `name`, `email`, `phone`, `address`, `city`, `state`, `country`, `zip_code`, `document_path`, `experience`, `current_salary`, `expected_salary`, `notice_period`, `gender`, `date_of_birth`, `terms_and_conditions`, `status`, `employee_converted`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Frances Klein', 'cypyb@mailinator.com', '+1 (573) 945-2836', 'Ab placeat veritati', 'Est est saepe et do', 'Labore dolor velit', 'Culpa nihil a volupt', '15348', NULL, 0, 19, 26, 6, 'male', '1985-01-08', 1, 'new', 0, '2026-05-24 21:39:47', '2026-05-24 21:39:47'),
(2, 1, 1, 'Len Mejia', 'woqejedyw@mailinator.com', '+1 (566) 244-3447', 'Voluptates cumque qu', 'Laborum eu dolores a', 'Voluptates qui irure', 'Delectus ad minima', '53459', NULL, 5, 16, 91, 19, 'female', '2007-09-04', 1, 'hired', 1, '2026-05-24 21:41:53', '2026-05-24 22:16:51'),
(3, 3, 4, 'Garrett Johnson', 'nybinidav@mailinator.com', '+1 (139) 695-6107', 'Nostrum aut unde pro', 'Doloremque aut repre', 'Odit eius qui nostru', 'Sit tempora invento', '42106', 'recruitment/Documents/zbtdcD4Jr4g94N9RXxcLvBYr9NepS7h2MGCbZnOW.pdf', 1, 2000, 4000, 7, 'male', '1989-06-10', 1, 'new', 0, '2026-05-24 22:32:06', '2026-05-24 22:32:06'),
(4, 3, 4, 'Garrett Johnson', 'nybinidwewav@mailinator.com', '+1 (139) 695-6107', 'Nostrum aut unde pro', 'Doloremque aut repre', 'Odit eius qui nostru', 'Sit tempora invento', '42106', 'recruitment/Documents/g7CLUrej0q2vAg4O6ZdHiLHwudk3ME5aU7d4CQ9c.pdf', 1, 2000, 4000, 7, 'male', '1989-06-10', 1, 'rejected', 0, '2026-05-24 22:32:39', '2026-05-24 22:43:32'),
(5, 3, 4, 'Garrett Johnson', 'nybinidwewwav@mailinator.com', '+1 (139) 695-6107', 'Nostrum aut unde pro', 'Doloremque aut repre', 'Odit eius qui nostru', 'Sit tempora invento', '42106', 'recruitment/Documents/7mKF0PgbIRVRjhxKaNGg0axfndPsmczfAQN1MbI9.pdf', 1, 2000, 4000, 7, 'male', '1989-06-10', 1, 'hired', 1, '2026-05-24 22:33:11', '2026-05-24 23:16:26'),
(9, 4, 1, 'Uta Goodman', 'qigovubefa@mailinator.com', '+1 (364) 614-1954', 'Aut repudiandae obca', 'Et ea eiusmod ut a e', 'Velit sapiente pari', 'Ipsum dignissimos i', '45030', 'recruitment/Documents/v6RrLKoSmRZUuGTCgcKsdFId5YAyHbQAv0oizvLH.docx', 2, 19, 57, 4, 'female', '1973-05-01', 1, 'new', 0, '2026-05-24 22:55:29', '2026-05-24 22:55:29'),
(10, 2, 2, 'Oleg Rivers', 'kodakupuro@mailinator.com', '+1 (235) 347-5181', 'Excepturi dolores au', 'Molestias esse sequ', 'Rerum libero odio et', 'Voluptatem atque vel', '18252', NULL, 2, 3000, 5000, 4, 'male', '1972-08-12', 1, 'new', 0, '2026-05-25 23:24:45', '2026-05-25 23:24:45');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_assessments`
--

CREATE TABLE `candidate_assessments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `score` tinyint(3) UNSIGNED NOT NULL,
  `max_score` tinyint(3) UNSIGNED NOT NULL,
  `status` enum('pending','pass','fail') NOT NULL,
  `date` date NOT NULL,
  `comments` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_assessments`
--

INSERT INTO `candidate_assessments` (`id`, `candidate_id`, `user_id`, `name`, `score`, `max_score`, `status`, `date`, `comments`, `created_at`, `updated_at`) VALUES
(1, 9, 1, 'Harding Boyer', 88, 100, 'pass', '2026-05-26', 'Non impedit iure el', '2026-05-25 19:57:13', '2026-05-25 20:01:35'),
(2, 1, 1, 'Personality Assessment', 88, 100, 'pass', '2026-07-14', NULL, '2026-07-14 07:37:25', '2026-07-14 07:37:25'),
(3, 2, 1, 'Aptitude Test', 92, 100, 'pass', '2026-07-13', NULL, '2026-07-14 07:38:04', '2026-07-14 07:38:04'),
(4, 10, 1, 'Presentation Skills', 45, 100, 'fail', '2026-07-13', NULL, '2026-07-14 07:38:39', '2026-07-14 07:38:39');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_onboardings`
--

CREATE TABLE `candidate_onboardings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `buddy_employee_id` bigint(20) UNSIGNED NOT NULL,
  `onboarding_checklist_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_onboardings`
--

INSERT INTO `candidate_onboardings` (`id`, `employee_id`, `buddy_employee_id`, `onboarding_checklist_id`, `start_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 2, 3, '2026-05-27', 'in_progress', '2026-05-26 21:27:42', '2026-05-26 21:37:26'),
(2, 4, 5, 3, '2026-05-27', 'completed', '2026-05-26 21:37:44', '2026-05-26 21:37:55'),
(3, 1, 2, 3, '2026-07-14', 'pending', '2026-07-14 08:02:32', '2026-07-14 08:02:32'),
(4, 5, 7, 4, '2026-07-07', 'pending', '2026-07-14 08:03:21', '2026-07-14 08:03:21'),
(5, 6, 8, 5, '2026-07-15', 'in_progress', '2026-07-14 08:03:55', '2026-07-14 08:04:06');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_question`
--

CREATE TABLE `candidate_question` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `answer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_question`
--

INSERT INTO `candidate_question` (`id`, `candidate_id`, `question_id`, `answer`, `created_at`, `updated_at`) VALUES
(1, 9, 1, 'Harrington and Burke Traders', '2026-05-24 22:55:29', '2026-05-24 22:55:29'),
(2, 9, 2, 'In aliquid sed conse', '2026-05-24 22:55:29', '2026-05-24 22:55:29'),
(3, 9, 3, 'Dicta maiores dicta', '2026-05-24 22:55:29', '2026-05-24 22:55:29'),
(4, 9, 4, 'Veniam ex qui qui e', '2026-05-24 22:55:29', '2026-05-24 22:55:29'),
(5, 10, 1, 'Mccall Jarvis Co', '2026-05-25 23:24:45', '2026-05-25 23:24:45'),
(6, 10, 3, 'Qui et illo quia mag', '2026-05-25 23:24:45', '2026-05-25 23:24:45');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_sources`
--

CREATE TABLE `candidate_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_sources`
--

INSERT INTO `candidate_sources` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Company Website', 'Direct career page applicants', 'active', '2026-05-23 22:55:19', '2026-05-23 22:55:19'),
(2, 'LinkedIn', 'Professional networking platform widely used for recruiting, sourcing, and connecting with qualified candidates across industries', 'active', '2026-05-23 22:55:42', '2026-05-23 22:55:42'),
(3, 'Naukri.com', 'Popular job portal in India', 'active', '2026-05-23 22:56:04', '2026-05-23 22:56:04'),
(4, 'Indeed', 'Global job search platform', 'active', '2026-05-23 22:56:21', '2026-05-23 22:56:41');

-- --------------------------------------------------------

--
-- Table structure for table `checklist_items`
--

CREATE TABLE `checklist_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `onboarding_checklist_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('documentation','it_setup','training','hr','facilities','other') NOT NULL,
  `required` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `checklist_items`
--

INSERT INTO `checklist_items` (`id`, `onboarding_checklist_id`, `name`, `description`, `category`, `required`, `status`, `created_at`, `updated_at`) VALUES
(1, 7, 'Sophia Fuller', 'Molestiae soluta qui', 'it_setup', 1, 'active', '2026-05-26 19:40:05', '2026-05-26 19:42:47'),
(2, 5, 'Garrett Savage', 'Recusandae Nulla ea', 'hr', 1, 'active', '2026-05-26 19:43:04', '2026-05-26 19:43:04'),
(3, 4, 'Naomi Hester', 'Reprehenderit suscip', 'training', 1, 'active', '2026-05-26 19:43:15', '2026-05-26 19:43:15'),
(4, 4, 'Kirk Savage', 'Eos perspiciatis il', 'hr', 0, 'inactive', '2026-05-26 19:43:24', '2026-05-26 19:43:24'),
(5, 7, 'Florence Cote', 'Quod sit do esse es', 'other', 0, 'active', '2026-05-26 19:43:37', '2026-05-26 19:43:37'),
(6, 5, 'Herrod Kennedy', 'Est libero impedit', 'other', 1, 'active', '2026-05-26 19:43:46', '2026-05-26 19:43:46');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complainant_id` bigint(20) UNSIGNED NOT NULL,
  `againstable_id` bigint(20) UNSIGNED NOT NULL,
  `againstable_type` varchar(255) NOT NULL,
  `complaint_type` enum('harassment','discrimination','workplace_conditions','bullying','unfair_treatment','compensation_issues','work_schedule','safety_concerns','ethics_violation','management_issues') NOT NULL,
  `subject` varchar(255) NOT NULL,
  `complaint_date` date NOT NULL,
  `description` text NOT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('submitted','under_investigation','resolved','dismissed') NOT NULL DEFAULT 'submitted',
  `assigned_to_id` bigint(20) UNSIGNED DEFAULT NULL,
  `resolution_deadline_date` date DEFAULT NULL,
  `resolution_type` enum('resolved','dismissed') DEFAULT NULL,
  `investigation_notes` text DEFAULT NULL,
  `resolution_action` text DEFAULT NULL,
  `resolution_date` date DEFAULT NULL,
  `follow_up_action` text DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complainant_id`, `againstable_id`, `againstable_type`, `complaint_type`, `subject`, `complaint_date`, `description`, `document_path`, `anonymous`, `status`, `assigned_to_id`, `resolution_deadline_date`, `resolution_type`, `investigation_notes`, `resolution_action`, `resolution_date`, `follow_up_action`, `follow_up_date`, `feedback`, `created_at`, `updated_at`) VALUES
(1, 10, 1, 'App\\Models\\employee\\Employee', 'compensation_issues', 'Deserunt adipisci co', '2026-05-17', 'Ipsum velit quia ita', NULL, 1, 'resolved', 1, '2026-05-17', 'resolved', 'Quis porro perspicia', 'Do ipsam recusandae', '2026-05-17', 'Enim quidem nesciunt', '2026-05-17', 'Voluptatem unde sed', '2026-05-17 17:28:59', '2026-05-17 17:47:53'),
(2, 6, 10, 'App\\Models\\employee\\Employee', 'harassment', 'Ipsa beatae vero eu', '2026-05-17', 'Error magnam dolorib', NULL, 1, 'submitted', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-17 17:54:08', '2026-05-17 17:54:08'),
(3, 7, 1, 'App\\Models\\User', 'workplace_conditions', 'Doloremque odit nequ', '2026-05-17', 'Praesentium molestia', NULL, 0, 'submitted', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-17 17:56:25', '2026-05-17 17:56:25');

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `symbol` varchar(255) DEFAULT NULL,
  `decimal_digits` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `branch_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Finance & Accounting', 6, 'active', '2026-07-14 01:04:51', '2026-07-14 01:04:51'),
(2, 'Human Resources', 7, 'active', '2026-07-14 01:05:04', '2026-07-14 01:05:04'),
(3, 'Information Technology', 7, 'active', '2026-07-14 01:05:15', '2026-07-14 01:05:15'),
(4, 'Finance & Accounting', 7, 'active', '2026-07-14 01:05:28', '2026-07-14 01:05:28'),
(5, 'Human Resources', 6, 'active', '2026-07-14 01:05:42', '2026-07-14 01:05:42'),
(6, 'Information Technology', 6, 'active', '2026-07-14 01:05:54', '2026-07-14 01:05:54'),
(7, 'Finance & Accounting', 5, 'active', '2026-07-14 01:06:10', '2026-07-14 01:06:10'),
(8, 'Information Technology', 4, 'active', '2026-07-14 01:06:23', '2026-07-14 01:06:23'),
(9, 'Human Resources', 4, 'active', '2026-07-14 01:06:40', '2026-07-14 01:06:40'),
(10, 'Information Technology', 8, 'active', '2026-07-14 01:06:54', '2026-07-14 01:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `department_training_type`
--

CREATE TABLE `department_training_type` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `training_type_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `department_training_type`
--

INSERT INTO `department_training_type` (`id`, `training_type_id`, `department_id`, `created_at`, `updated_at`) VALUES
(3, 1, 2, NULL, NULL),
(4, 1, 1, NULL, NULL),
(5, 4, 1, NULL, NULL),
(6, 4, 5, NULL, NULL),
(7, 4, 6, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `department_id` tinyint(4) DEFAULT NULL,
  `branch_id` tinyint(4) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`id`, `name`, `department_id`, `branch_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'HR Manager', 1, 1, 'active', '2026-05-11 19:55:25', '2026-05-11 19:55:25'),
(2, 'Software Developer', 2, 1, 'active', '2026-05-11 19:55:25', '2026-05-11 19:55:25'),
(3, 'Accountant', 3, 2, 'active', '2026-05-11 19:55:25', '2026-05-11 19:55:25'),
(4, 'IT Manager', 2, 1, 'active', '2026-05-11 19:55:25', '2026-05-11 19:55:25'),
(5, 'System Administrator', 6, 6, 'active', '2026-07-14 01:18:04', '2026-07-14 01:18:04'),
(6, 'HR Executive', 2, 6, 'active', '2026-07-14 01:18:28', '2026-07-14 01:18:28'),
(7, 'Financial Analyst', 1, 7, 'active', '2026-07-14 01:18:49', '2026-07-14 01:18:49'),
(10, 'Recruiter', 2, 6, 'active', '2026-07-14 01:19:52', '2026-07-14 01:19:52');

-- --------------------------------------------------------

--
-- Table structure for table `document_types`
--

CREATE TABLE `document_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('required','optional') NOT NULL DEFAULT 'optional',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_types`
--

INSERT INTO `document_types` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Identity Proof', 'A valid government-issued identity document, such as a passport, driver’s license, or national ID, used to verify identity for official and legal purposes, ensuring authenticity and compliance', 'required', '2026-07-14 01:26:10', '2026-07-14 01:26:10'),
(3, 'Address Proof', 'Address verification proof', 'required', '2026-07-14 01:26:37', '2026-07-14 01:26:37'),
(4, 'Educational Certificates', 'Academic certificates, degrees, diplomas, and transcripts', 'required', '2026-07-14 01:26:53', '2026-07-14 01:26:53'),
(5, 'Experience Letters', 'Documents from previous employers confirming work experience, roles, and performance, along with recommendation letters supporting professional credibility', 'optional', '2026-07-14 01:27:21', '2026-07-14 01:27:21');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `employment_type` varchar(255) DEFAULT NULL,
  `address_line_1` varchar(255) DEFAULT NULL,
  `address_line_2` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_relation` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(255) DEFAULT NULL,
  `salary` decimal(15,5) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_holder_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `swift_code` varchar(255) DEFAULT NULL,
  `bank_branch_name` varchar(255) DEFAULT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `date_of_joing` date DEFAULT NULL,
  `department_id` tinyint(4) DEFAULT NULL,
  `branch_id` tinyint(4) DEFAULT NULL,
  `shift_id` tinyint(4) DEFAULT NULL,
  `designation_id` tinyint(4) DEFAULT NULL,
  `login_status` tinyint(4) DEFAULT NULL,
  `status` enum('active','inactive','probation','terminated') NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `name`, `code`, `username`, `email`, `password`, `phone`, `profile_image`, `employment_type`, `address_line_1`, `address_line_2`, `city`, `state`, `country`, `zip_code`, `emergency_contact_name`, `emergency_contact_relation`, `emergency_contact_phone`, `salary`, `bank_name`, `account_holder_name`, `account_number`, `swift_code`, `bank_branch_name`, `tax_id`, `date_of_birth`, `date_of_joing`, `department_id`, `branch_id`, `shift_id`, `designation_id`, `login_status`, `status`, `gender`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Ashlee Schamberger', 'EMP001', NULL, 'ashlee@gmail.com', NULL, '0551234567', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5000.00000, NULL, NULL, NULL, NULL, NULL, NULL, '1990-05-15', NULL, 3, 2, 1, 3, NULL, 'active', 'female', '2026-05-10 08:23:52', '2026-06-13 19:51:14'),
(2, 'Ahmed Mohamed Ali', 'EMP002', NULL, 'a.ali@gmail.com', NULL, '0509876543', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1988-11-20', NULL, 1, 6, 1, 7, NULL, 'active', 'male', '2026-05-10 08:23:52', '2026-07-14 05:22:22'),
(3, 'Sara Khalid Hassan', 'EMP003', NULL, 'sara@gmail.com', NULL, '0561122334', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3000.00000, NULL, NULL, NULL, NULL, NULL, NULL, '1995-03-10', NULL, 3, 2, 1, 3, NULL, 'inactive', 'female', '2026-05-10 08:23:52', '2026-07-14 22:18:03'),
(4, 'Omar Farouk Ibrahim', 'EMP004', NULL, NULL, NULL, '0555566778', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1992-08-25', NULL, 3, 2, 1, 3, NULL, 'active', 'male', '2026-05-10 08:23:52', '2026-05-10 08:23:52'),
(5, 'Fatima Noor Al-Sayed', 'EMP005', NULL, NULL, NULL, '0584455667', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1993-12-05', NULL, 3, 2, 1, 3, NULL, 'active', 'female', '2026-05-10 08:23:52', '2026-05-10 08:23:52'),
(6, 'Khaled Hassan Mahmoud', 'EMP006', NULL, NULL, NULL, '0507788990', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1987-07-18', NULL, NULL, NULL, NULL, NULL, NULL, 'active', 'male', '2026-05-10 08:23:52', '2026-05-10 08:23:52'),
(7, 'Mariam Abdulrahman', 'EMP007', NULL, NULL, NULL, '0563344556', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1996-02-28', NULL, NULL, NULL, NULL, NULL, NULL, 'active', 'female', '2026-05-10 08:23:52', '2026-05-10 08:23:52'),
(8, 'Youssef Karim Saleh', 'EMP008', NULL, NULL, NULL, '0556677889', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1991-09-14', NULL, NULL, NULL, NULL, NULL, NULL, 'active', 'male', '2026-05-10 08:23:52', '2026-05-10 08:23:52'),
(9, 'Nour El-Din Mustafa', 'EMP009', NULL, NULL, NULL, '0502233445', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1989-04-30', NULL, NULL, NULL, NULL, NULL, NULL, 'inactive', 'male', '2026-05-10 08:23:52', '2026-05-13 21:15:24'),
(10, 'Layla Hassan Ahmed', 'EMP010', NULL, NULL, NULL, '0569988776', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1994-06-12', NULL, NULL, NULL, NULL, NULL, NULL, 'active', 'female', '2026-05-10 08:23:52', '2026-05-10 08:23:52'),
(11, 'Garrett Johnson', 'EMP-00011', NULL, 'nybinidwewwav@mailinator.com', NULL, '+1 (139) 695-6107', NULL, NULL, 'Nostrum aut unde pro', NULL, 'Doloremque aut repre', 'Odit eius qui nostru', 'Sit tempora invento', '42106', NULL, NULL, NULL, 4000.00000, NULL, NULL, NULL, NULL, NULL, NULL, '1989-06-10', NULL, 2, 1, NULL, NULL, NULL, 'probation', 'male', '2026-05-24 23:16:26', '2026-05-24 23:16:26');

-- --------------------------------------------------------

--
-- Table structure for table `employee_attachments`
--

CREATE TABLE `employee_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `path` varchar(255) NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `expired_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL,
  `approval_status` enum('verified','pending','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_reviews`
--

CREATE TABLE `employee_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `reviewer_id` bigint(20) UNSIGNED NOT NULL,
  `review_cycle_id` bigint(20) UNSIGNED NOT NULL,
  `indicator_id` bigint(20) UNSIGNED NOT NULL,
  `indicator_rating` decimal(3,1) DEFAULT NULL,
  `indicator_comments` text DEFAULT NULL,
  `review_date` date NOT NULL,
  `completion_date` date DEFAULT NULL,
  `status` enum('scheduled','in_progress','completed') NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_reviews`
--

INSERT INTO `employee_reviews` (`id`, `employee_id`, `reviewer_id`, `review_cycle_id`, `indicator_id`, `indicator_rating`, `indicator_comments`, `review_date`, `completion_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 9, 5, 1, 1.0, 'Ex quo est dolore f', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(2, 3, 9, 5, 2, 1.0, 'Neque fuga Beatae m', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(3, 3, 9, 5, 3, 1.0, 'Nulla quae reprehend', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(4, 3, 9, 5, 4, 1.0, 'Odio commodo maiores', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(5, 3, 9, 5, 5, 1.0, 'Ab cumque neque labo', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(6, 3, 9, 5, 6, 2.0, 'Non quia illo facili', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(7, 3, 9, 5, 7, 4.0, 'Velit laborum Proid', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(8, 3, 9, 5, 8, 2.0, 'Et nihil proident a', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(9, 3, 9, 5, 9, 1.0, 'Et qui nulla natus u', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33'),
(10, 3, 9, 5, 10, 2.0, 'Id eligendi veniam', '2026-05-10', '2026-05-20', 'scheduled', '2026-05-10 12:40:33', '2026-05-10 12:40:33');

-- --------------------------------------------------------

--
-- Table structure for table `employee_salaries`
--

CREATE TABLE `employee_salaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `basic_salary` decimal(10,2) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_salaries`
--

INSERT INTO `employee_salaries` (`id`, `employee_id`, `basic_salary`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 5000.00, 'active', NULL, '2026-06-03 01:34:13', '2026-06-03 01:34:59'),
(2, 3, 3000.00, 'active', NULL, '2026-07-14 22:18:03', '2026-07-14 22:18:03');

-- --------------------------------------------------------

--
-- Table structure for table `employee_salary_salary_component`
--

CREATE TABLE `employee_salary_salary_component` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_salary_id` bigint(20) UNSIGNED NOT NULL,
  `salary_component_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_salary_salary_component`
--

INSERT INTO `employee_salary_salary_component` (`id`, `employee_salary_id`, `salary_component_id`, `created_at`, `updated_at`) VALUES
(1, 1, 10, NULL, NULL),
(2, 1, 8, NULL, NULL),
(3, 1, 6, NULL, NULL),
(4, 1, 5, NULL, NULL),
(5, 1, 7, NULL, NULL),
(6, 1, 9, NULL, NULL),
(7, 1, 14, NULL, NULL),
(8, 1, 12, NULL, NULL),
(9, 1, 11, NULL, NULL),
(10, 1, 13, NULL, NULL),
(11, 2, 10, NULL, NULL),
(12, 2, 8, NULL, NULL),
(13, 2, 14, NULL, NULL),
(14, 2, 6, NULL, NULL),
(15, 2, 5, NULL, NULL),
(16, 2, 12, NULL, NULL),
(17, 2, 7, NULL, NULL),
(18, 2, 11, NULL, NULL),
(19, 2, 9, NULL, NULL),
(20, 2, 13, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employee_trainings`
--

CREATE TABLE `employee_trainings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `training_program_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('assigned','in_progress','completed','failed') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `certification_path` varchar(255) DEFAULT NULL,
  `score` decimal(6,2) DEFAULT NULL,
  `is_passed` tinyint(1) NOT NULL DEFAULT 0,
  `feedback` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_trainings`
--

INSERT INTO `employee_trainings` (`id`, `employee_id`, `training_program_id`, `status`, `start_date`, `end_date`, `certification_path`, `score`, `is_passed`, `feedback`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'completed', '2026-06-01', '2026-06-21', 'training/certifications/DNsuwlkK3R3d833xmskmDP2ZRHmzC0t87jNmTDj7.pdf', 93.00, 1, 'Magni quaerat maiore', 'Vel maiores temporib', '2026-06-01 11:29:55', '2026-06-01 11:49:43'),
(2, 9, 1, 'in_progress', '2026-06-01', NULL, NULL, NULL, 0, NULL, NULL, '2026-06-01 11:49:18', '2026-06-01 11:49:18'),
(3, 1, 3, 'assigned', '2026-07-15', NULL, NULL, NULL, 0, NULL, NULL, '2026-07-14 20:47:53', '2026-07-14 20:47:53'),
(4, 3, 2, 'completed', '2026-07-01', '2026-07-14', 'training/certifications/C8edaeMlE693z5KuJri4VzpRkeP5v0Vws8iBujao.png', 79.80, 1, NULL, NULL, '2026-07-14 20:49:17', '2026-07-14 20:49:43');

-- --------------------------------------------------------

--
-- Table structure for table `employee_training_session`
--

CREATE TABLE `employee_training_session` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `training_session_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_training_session`
--

INSERT INTO `employee_training_session` (`id`, `employee_id`, `training_session_id`, `created_at`, `updated_at`) VALUES
(1, 2, 1, NULL, NULL),
(2, 3, 1, NULL, NULL),
(8, 3, 2, NULL, NULL),
(9, 4, 2, NULL, NULL),
(10, 8, 3, NULL, NULL),
(11, 10, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `trip_id` bigint(20) UNSIGNED NOT NULL,
  `expense_type` enum('transportation','accommodation','meals','registration_fees','entertainment','miscellaneous') NOT NULL,
  `expense_date` date NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `currency` enum('USD','EUR','GBP','AED','SAR','EGP','KWD','QAR','OMR','BHD','JOD','INR','CAD','AUD','SGD') NOT NULL DEFAULT 'USD',
  `description` text DEFAULT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `reimbursable` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `employee_id`, `trip_id`, `expense_type`, `expense_date`, `amount`, `currency`, `description`, `receipt_path`, `reimbursable`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 2, 'miscellaneous', '2024-01-24', 180.00, 'QAR', 'Ut error nostrum vol', NULL, 1, 'pending', '2026-05-16 13:31:51', '2026-05-16 13:41:38'),
(2, 4, 2, 'transportation', '2022-11-24', 33.00, 'JOD', 'Dolor culpa repelle', NULL, 0, 'pending', '2026-05-16 13:32:33', '2026-05-16 13:32:33');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `general_settings`
--

CREATE TABLE `general_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `branch_id` tinyint(4) DEFAULT NULL,
  `timezone` varchar(255) DEFAULT NULL,
  `logo_width` int(11) DEFAULT NULL,
  `logo_height` int(11) DEFAULT NULL,
  `credit_amount` int(11) DEFAULT NULL,
  `credit_days` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `financial_year_start_month` int(11) DEFAULT NULL,
  `currency_symbol_placement` varchar(255) DEFAULT NULL,
  `currency_precision` int(11) DEFAULT NULL,
  `currency_symbol` varchar(255) DEFAULT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `goals`
--

CREATE TABLE `goals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `goal_type_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `target` varchar(255) DEFAULT NULL,
  `progress` tinyint(4) NOT NULL,
  `status` enum('not started','inprogress','completed') NOT NULL DEFAULT 'not started',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goals`
--

INSERT INTO `goals` (`id`, `employee_id`, `goal_type_id`, `name`, `description`, `start_date`, `end_date`, `target`, `progress`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 6, 'Implement Process Improvement', 'Lead initiative to streamline departmental processes and reduce inefficiencies', '2026-01-01', '2026-12-31', '25% efficiency gain', 55, 'inprogress', '2026-07-13 23:07:28', '2026-07-13 23:07:28'),
(2, 1, 4, 'Achieve Quality Certification', 'Work towards obtaining quality management certification for the department', '2026-01-01', '2026-12-31', 'Quality certification', 25, 'inprogress', '2026-07-13 23:09:04', '2026-07-13 23:09:04'),
(3, 5, 5, 'Increase Customer Retention', 'Improve customer retention rate through enhanced service and relationship management', '2026-01-01', '2026-12-31', '95% retention rate', 88, 'inprogress', '2026-07-13 23:10:16', '2026-07-13 23:10:16'),
(4, 11, 6, 'Launch New Product Feature', 'Coordinate cross-functional team to launch new product feature successfully', '2026-01-01', '2026-12-31', 'Successful launch', 35, 'inprogress', '2026-07-13 23:11:27', '2026-07-13 23:11:27'),
(5, 10, 7, 'Learn New Software Tools', 'Gain proficiency in advanced features of job-related software applications', '2026-01-01', '2026-12-31', 'Advanced proficiency', 45, 'inprogress', '2026-07-13 23:12:53', '2026-07-13 23:12:53'),
(6, 9, 9, 'Meet Quality Standards', 'Maintain consistent quality standards with zero critical errors in deliverables', '2026-01-01', '2026-12-31', 'Zero critical errors', 90, 'inprogress', '2026-07-13 23:14:43', '2026-07-13 23:14:43'),
(7, 4, 4, 'Enhance Review Process', 'Establish comprehensive review process to ensure deliverable quality', '2026-01-01', '2026-12-31', 'Implement review process', 100, 'completed', '2026-07-13 23:15:52', '2026-07-13 23:15:52');

-- --------------------------------------------------------

--
-- Table structure for table `goal_types`
--

CREATE TABLE `goal_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `goal_types`
--

INSERT INTO `goal_types` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Leadership Goals', 'Leadership and management development', 'active', '2026-07-13 22:59:37', '2026-07-13 22:59:37'),
(2, 'Team Collaboration Goals', 'Objectives aimed at improving teamwork, communication, cross-functional collaboration, and team effectiveness', 'active', '2026-07-13 22:59:58', '2026-07-13 22:59:58'),
(3, 'Customer Service Goals', 'Customer service improvement goals', 'active', '2026-07-13 23:00:22', '2026-07-13 23:00:22'),
(4, 'Quality Improvement Goals', 'Goals aimed at enhancing work quality, reducing errors, improving processes, and maintaining high standards of excellence', 'active', '2026-07-13 23:00:42', '2026-07-13 23:00:42'),
(5, 'Sales and Revenue Goals', 'Sales and growth targets', 'active', '2026-07-13 23:01:03', '2026-07-13 23:01:03'),
(6, 'Project Goals', 'Project objectives and milestones', 'active', '2026-07-13 23:01:21', '2026-07-13 23:01:21'),
(7, 'Learning and Training Goals', 'Goals related to acquiring new knowledge, completing training programs, and developing competencies required for current or future roles', 'active', '2026-07-13 23:01:38', '2026-07-13 23:01:38'),
(8, 'Career Development Goals', 'Career growth and skills', 'active', '2026-07-13 23:01:57', '2026-07-13 23:01:57'),
(9, 'Performance Goals', 'Performance and productivity goals', 'active', '2026-07-13 23:02:14', '2026-07-13 23:02:14');

-- --------------------------------------------------------

--
-- Table structure for table `holidays`
--

CREATE TABLE `holidays` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` enum('national','religious','company_specific','regional') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `holidays`
--

INSERT INTO `holidays` (`id`, `name`, `category`, `start_date`, `end_date`, `description`, `created_at`, `updated_at`) VALUES
(4, 'New Year\'s Day', 'national', '2026-01-01', '2026-01-02', 'New Year celebration', '2026-07-14 01:33:21', '2026-07-14 01:33:21'),
(5, 'Martin Luther King Day', 'national', '2026-01-20', '2026-01-22', 'MLK Day', '2026-07-14 01:34:27', '2026-07-14 01:34:27'),
(6, 'Presidents\' Day', 'national', '2026-02-17', '2026-02-20', 'Presidents\' Day', '2026-07-14 01:35:24', '2026-07-14 01:35:24'),
(7, 'Good Friday', 'religious', '2026-04-18', '2026-04-18', 'Good Friday observance', '2026-07-14 01:36:29', '2026-07-14 01:36:29'),
(8, 'Halloween', 'company_specific', '2026-10-31', '2026-11-03', NULL, '2026-07-14 01:37:27', '2026-07-14 01:37:27');

-- --------------------------------------------------------

--
-- Table structure for table `indicators`
--

CREATE TABLE `indicators` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `measure_unit` varchar(255) NOT NULL,
  `target_value` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `indicators`
--

INSERT INTO `indicators` (`id`, `category_id`, `name`, `description`, `measure_unit`, `target_value`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Task Completion Rate', 'Percentage of assigned tasks completed within specified timeframes', 'Percentage', '95%', 'active', '2026-05-10 08:30:33', '2026-05-10 09:04:39'),
(2, 1, 'Goal Achievement', 'Success rate in achieving individual and team objectives', 'Percentage', '90%', 'active', '2026-05-10 08:30:33', '2026-05-10 09:04:46'),
(3, 1, 'Productivity Level', 'Output efficiency compared to established benchmarks', 'Rating', '4/5', 'active', '2026-05-10 08:30:33', '2026-05-10 09:05:01'),
(4, 2, 'Error Rate', 'Frequency of mistakes or defects in work output', 'Percentage', '<5%', 'active', '2026-05-10 08:30:33', '2026-05-10 09:05:09'),
(5, 2, 'Accuracy Level', 'Precision and correctness in completing tasks', 'Percentage', '98%', 'active', '2026-05-10 08:30:33', '2026-05-10 09:05:16'),
(6, 2, 'Attention to Detail', 'Thoroughness and care in reviewing and completing work', 'Rating', '4/5', 'active', '2026-05-10 08:30:33', '2026-05-10 09:05:25'),
(7, 3, 'Verbal Communication', 'Effectiveness in spoken communication and presentations', 'Rating', '4/5', 'active', '2026-05-10 08:30:33', '2026-05-10 09:05:33'),
(8, 3, 'Written Communication', 'Clarity and professionalism in written correspondence', 'Rating', '4/5', 'active', '2026-05-10 08:30:33', '2026-05-10 09:05:40'),
(9, 4, 'Team Contribution', 'Active participation and valuable input in team activities', 'Rating', '4/5', 'active', '2026-05-10 08:30:33', '2026-05-10 09:05:48'),
(10, 4, 'Conflict Resolution', 'Ability to handle disagreements constructively', 'Rating', '4/5', 'active', '2026-05-10 08:30:33', '2026-05-10 09:06:03');

-- --------------------------------------------------------

--
-- Table structure for table `indicator_categories`
--

CREATE TABLE `indicator_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `indicator_categories`
--

INSERT INTO `indicator_categories` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Job Performance', NULL, 'active', '2026-05-09 20:12:13', '2026-05-09 20:12:13'),
(2, 'Quality of Work', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:08:23'),
(3, 'Communication Skills', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:08:30'),
(4, 'Teamwork and Collaboration', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:08:37'),
(5, 'Leadership and Initiative', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:08:46'),
(6, 'Problem Solving', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:08:53'),
(7, 'Adaptability and Flexibility', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:09:02'),
(8, 'Time Management', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:09:09'),
(9, 'Customer Service', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:09:16'),
(10, 'Technical Competency', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:09:24'),
(11, 'Professional Development', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:09:35'),
(12, 'Attendance and Punctuality', NULL, 'active', '2026-05-09 20:12:13', '2026-05-10 09:09:50');

-- --------------------------------------------------------

--
-- Table structure for table `interviews`
--

CREATE TABLE `interviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `candidate_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `interview_round_id` bigint(20) UNSIGNED NOT NULL,
  `interview_type_id` bigint(20) UNSIGNED NOT NULL,
  `interview_date` date NOT NULL,
  `interview_time` time NOT NULL,
  `interview_duration` tinyint(3) UNSIGNED NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `status` enum('sheduled','completed','cancelled','no_show') NOT NULL DEFAULT 'sheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interviews`
--

INSERT INTO `interviews` (`id`, `candidate_id`, `user_id`, `interview_round_id`, `interview_type_id`, `interview_date`, `interview_time`, `interview_duration`, `location`, `meeting_link`, `status`, `created_at`, `updated_at`) VALUES
(1, 10, 1, 3, 3, '2026-05-26', '03:59:00', 56, 'Deserunt voluptatem', 'https://zoom.us/j/123456789', 'completed', '2026-05-25 23:38:28', '2026-05-26 10:17:20'),
(2, 10, 1, 2, 1, '2026-05-26', '16:17:00', 50, 'Online', 'https://zoom.us/j/123456789', 'completed', '2026-05-26 10:17:04', '2026-07-14 07:47:25'),
(3, 9, 1, 1, 3, '2026-07-14', '15:54:00', 60, 'Conference Room A', NULL, 'sheduled', '2026-07-14 07:48:31', '2026-07-14 07:48:31'),
(4, 1, 1, 2, 4, '2026-07-15', '14:50:00', 120, 'Training Room', NULL, 'sheduled', '2026-07-14 07:49:27', '2026-07-14 07:49:27');

-- --------------------------------------------------------

--
-- Table structure for table `interview_feedback`
--

CREATE TABLE `interview_feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `interview_id` bigint(20) UNSIGNED NOT NULL,
  `technical_rating` tinyint(3) UNSIGNED NOT NULL,
  `communication_rating` tinyint(3) UNSIGNED NOT NULL,
  `cultural_fit_rating` tinyint(3) UNSIGNED NOT NULL,
  `recommendation` enum('strong_hire','hire','maybe','reject','strong_reject') NOT NULL,
  `strengths` text NOT NULL,
  `weaknesses` text DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interview_feedback`
--

INSERT INTO `interview_feedback` (`id`, `interview_id`, `technical_rating`, `communication_rating`, `cultural_fit_rating`, `recommendation`, `strengths`, `weaknesses`, `comments`, `created_at`, `updated_at`) VALUES
(1, 2, 4, 3, 5, 'strong_hire', 'Ipsam similique assu', 'Veritatis reiciendis', 'Ipsum occaecat Nam e', '2026-05-26 11:16:04', '2026-05-26 11:25:21'),
(2, 1, 2, 2, 3, 'maybe', 'Good communication skills, shows enthusiasm, has relevant educational background', NULL, NULL, '2026-07-14 07:53:34', '2026-07-14 07:54:18');

-- --------------------------------------------------------

--
-- Table structure for table `interview_rounds`
--

CREATE TABLE `interview_rounds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_posting_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sequence_number` tinyint(4) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interview_rounds`
--

INSERT INTO `interview_rounds` (`id`, `job_posting_id`, `name`, `sequence_number`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mariam Shepard', 1, 'Magna fugiat dolorib', 'active', '2026-05-24 01:10:59', '2026-05-24 01:16:25'),
(2, 2, 'Final Interview', 2, 'Final interview with hiring manager', 'active', '2026-05-25 23:22:59', '2026-05-25 23:22:59'),
(3, 2, 'Initial Screening', 1, 'Basic qualification and interest assessment', 'active', '2026-05-25 23:23:42', '2026-05-25 23:23:42');

-- --------------------------------------------------------

--
-- Table structure for table `interview_types`
--

CREATE TABLE `interview_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interview_types`
--

INSERT INTO `interview_types` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Phone Screening', 'Initial phone assessment', 'active', '2026-05-24 00:12:00', '2026-05-24 00:12:00'),
(2, 'Video Interview', 'Remote interview conducted via video conferencing to assess candidate suitability, communication, and overall fit for the role', 'active', '2026-05-24 00:12:48', '2026-05-24 00:12:48'),
(3, 'Technical Interview', 'Technical skills assessment', 'active', '2026-05-24 00:13:05', '2026-05-24 00:13:05'),
(4, 'Behavioral Interview', 'Behavior and culture assessment', 'active', '2026-05-24 00:13:25', '2026-05-24 00:13:25'),
(5, 'Panel Interview', 'Interview with multiple interviewers conducted simultaneously to evaluate candidates from different perspectives and ensure a well-rounded assessment', 'active', '2026-05-24 00:13:46', '2026-05-24 00:14:03');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_categories`
--

CREATE TABLE `job_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_categories`
--

INSERT INTO `job_categories` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Engineering', 'Engineering and technical roles', 'active', '2026-05-20 16:25:31', '2026-05-20 16:26:16'),
(2, 'Customer Service', 'Customer support roles', 'active', '2026-05-20 16:26:34', '2026-05-20 16:26:34'),
(3, 'Operations and Management', 'Operations and management roles', 'active', '2026-05-20 16:27:05', '2026-05-20 16:27:05'),
(4, 'Finance and Accounting', 'Financial and accounting roles including analysts, accountants, auditors, and tax specialists focused on managing finances and ensuring compliance', 'active', '2026-05-20 16:27:28', '2026-05-20 16:27:28'),
(5, 'Human Resources', 'HR and people management roles', 'active', '2026-05-20 16:27:53', '2026-05-20 16:27:53');

-- --------------------------------------------------------

--
-- Table structure for table `job_locations`
--

CREATE TABLE `job_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `remote_work` tinyint(1) NOT NULL DEFAULT 0,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_locations`
--

INSERT INTO `job_locations` (`id`, `name`, `remote_work`, `address`, `city`, `state`, `country`, `postal_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Remote Work - Global', 1, 'Do ut assumenda plac', 'Sint velit eos ulla', 'Consequatur adipisc', 'Eligendi ut vitae ne', 'Natus aliquip nihil', 'active', '2026-05-20 17:49:19', '2026-07-14 07:23:29'),
(2, 'Regional Office - Chennai', 1, 'OMR IT Corridor, Thoraipakkam, Chennai, Tamil Nadu, India', 'Libero laborum Blan', 'Quod aperiam ut porr', 'Et eos ea doloribus', 'Voluptatem officia', 'active', '2026-05-20 17:54:56', '2026-07-14 07:22:00'),
(3, 'Service Center - Hyderabad', 0, 'HITEC City, Madhapur, Hyderabad, Telangana, India', NULL, NULL, 'India', NULL, 'active', '2026-07-14 07:21:03', '2026-07-14 07:21:03'),
(4, 'Tech Hub - Bangalore', 0, 'Electronic City Phase 1, Bangalore, Karnataka, India', NULL, NULL, 'india', NULL, 'active', '2026-07-14 07:22:46', '2026-07-14 07:22:46');

-- --------------------------------------------------------

--
-- Table structure for table `job_postings`
--

CREATE TABLE `job_postings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `job_type_id` bigint(20) UNSIGNED NOT NULL,
  `job_location_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `priority` enum('low','medium','high') NOT NULL DEFAULT 'low',
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`skills`)),
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `job_application` enum('existing_link','custom_link') NOT NULL DEFAULT 'existing_link',
  `application_url` varchar(255) DEFAULT NULL,
  `number_of_positions` tinyint(3) UNSIGNED NOT NULL,
  `featured_job` tinyint(1) NOT NULL DEFAULT 0,
  `min_experience` tinyint(3) UNSIGNED NOT NULL,
  `max_experience` tinyint(3) UNSIGNED NOT NULL,
  `min_salary` decimal(8,2) NOT NULL,
  `max_salary` decimal(8,2) NOT NULL,
  `description` longtext NOT NULL,
  `requirements` longtext NOT NULL,
  `benefits` longtext NOT NULL,
  `gender` tinyint(1) NOT NULL DEFAULT 0,
  `date_of_birth` tinyint(1) NOT NULL DEFAULT 0,
  `cover_letter` tinyint(1) NOT NULL DEFAULT 0,
  `terms_and_conditions` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('draft','published','closed') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_postings`
--

INSERT INTO `job_postings` (`id`, `code`, `name`, `job_type_id`, `job_location_id`, `branch_id`, `department_id`, `priority`, `skills`, `start_date`, `end_date`, `job_application`, `application_url`, `number_of_positions`, `featured_job`, `min_experience`, `max_experience`, `min_salary`, `max_salary`, `description`, `requirements`, `benefits`, `gender`, `date_of_birth`, `cover_letter`, `terms_and_conditions`, `status`, `created_at`, `updated_at`) VALUES
(1, 'job-2026-00001', 'Shana Sutton', 4, 2, 1, 1, 'high', '[\"[\\\"sdsd\\\",\\\"dsdd\\\",\\\"cc\\\"]\"]', '2026-05-24', '2026-05-29', 'existing_link', NULL, 2, 1, 2, 7, 2000.00, 7000.00, 'Eos nulla ex provide', 'Voluptate consequat', 'Sunt doloribus labor', 1, 1, 1, 1, 'published', '2026-05-23 21:20:18', '2026-05-23 22:36:51'),
(2, 'job-2026-00002', 'Elvis Hodge', 2, 1, 2, 1, 'high', '[\"[\\\"c\\\",\\\"d\\\",\\\"s\\\"]\"]', '2026-05-24', '2026-05-27', 'existing_link', NULL, 1, 1, 0, 2, 2000.00, 2999.96, 'Omnis consectetur vo', 'Inventore aut evenie', 'Labore et sed commod', 1, 1, 0, 1, 'published', '2026-05-23 22:05:25', '2026-05-25 23:24:14'),
(3, 'job-2026-00003', 'laravel developer', 2, 1, 1, 2, 'medium', '[\"[\\\"Excepturi culpa nemo\\\",\\\"kkk\\\"]\"]', '2026-05-25', '2026-05-29', 'existing_link', NULL, 1, 1, 1, 5, 1000.00, 4999.99, 'Quaerat eos volupta', 'Cumque dolor ipsum n', 'Qui qui qui incididu', 1, 1, 1, 1, 'published', '2026-05-24 22:25:24', '2026-05-24 22:25:36'),
(4, 'job-2026-00004', 'Hannah Conley', 4, 1, 1, 2, 'high', '[\"[]\"]', '2026-05-25', '2026-05-28', 'existing_link', NULL, 2, 1, 4, 6, 5000.00, 8000.00, 'Ex labore enim et in', 'Odit voluptas ut id', 'Occaecat harum tempo', 1, 1, 1, 1, 'published', '2026-05-24 22:45:12', '2026-05-24 22:45:23');

-- --------------------------------------------------------

--
-- Table structure for table `job_posting_question`
--

CREATE TABLE `job_posting_question` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_posting_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_posting_question`
--

INSERT INTO `job_posting_question` (`id`, `job_posting_id`, `question_id`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2026-05-23 22:05:25', '2026-05-23 22:05:25'),
(2, 2, 3, '2026-05-23 22:05:25', '2026-05-23 22:05:25'),
(3, 3, 1, '2026-05-24 22:25:24', '2026-05-24 22:25:24'),
(4, 3, 2, '2026-05-24 22:25:24', '2026-05-24 22:25:24'),
(5, 3, 3, '2026-05-24 22:25:24', '2026-05-24 22:25:24'),
(6, 3, 4, '2026-05-24 22:25:24', '2026-05-24 22:25:24'),
(7, 4, 1, '2026-05-24 22:45:12', '2026-05-24 22:45:12'),
(8, 4, 2, '2026-05-24 22:45:12', '2026-05-24 22:45:12'),
(9, 4, 3, '2026-05-24 22:45:12', '2026-05-24 22:45:12'),
(10, 4, 4, '2026-05-24 22:45:12', '2026-05-24 22:45:12');

-- --------------------------------------------------------

--
-- Table structure for table `job_types`
--

CREATE TABLE `job_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_types`
--

INSERT INTO `job_types` (`id`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Hybrid', 'Office and remote mix', 'active', '2026-05-20 16:42:12', '2026-05-20 16:42:12'),
(2, 'Remote', 'Work from anywhere', 'active', '2026-05-20 16:42:30', '2026-05-20 16:42:30'),
(3, 'Internship', 'Structured program offering practical work experience for students or recent graduates to develop skills and gain industry exposure', 'active', '2026-05-20 16:42:49', '2026-05-20 16:42:49'),
(4, 'Freelance', 'Project-based independent work', 'active', '2026-05-20 16:43:10', '2026-05-20 16:43:25');

-- --------------------------------------------------------

--
-- Table structure for table `leave_policies`
--

CREATE TABLE `leave_policies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `carry_forward_limit` smallint(6) NOT NULL DEFAULT 0,
  `approval` enum('required','not required') NOT NULL DEFAULT 'required',
  `max_day_per_application` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `min_day_per_application` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_policies`
--

INSERT INTO `leave_policies` (`id`, `name`, `description`, `leave_type_id`, `carry_forward_limit`, `approval`, `max_day_per_application`, `min_day_per_application`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Annual Leave Policy', 'Standard annual leave policy with yearly accrual and carry forward provisions', 1, 5, 'required', 15, 1, 'active', '2026-06-04 11:42:45', '2026-06-04 11:42:45'),
(2, 'Sick Leave Policy', 'Medical leave policy for health-related absences with flexible application', 2, 2, 'not required', 10, 1, 'active', '2026-06-04 11:43:33', '2026-06-04 11:43:33'),
(3, 'Emergency Leave Policy', 'Urgent leave policy for unexpected situations with immediate approval', 3, 0, 'not required', 3, 1, 'active', '2026-06-04 11:44:34', '2026-06-04 11:44:34'),
(4, 'Compensatory Leave Policy', 'Time off policy for overtime work compensation with monthly accrual', 4, 3, 'required', 5, 1, 'active', '2026-06-04 11:45:28', '2026-06-04 11:45:28'),
(5, 'Personal Leave Policy', 'Personal time off policy for individual matters without pay', 5, 0, 'required', 3, 1, 'active', '2026-06-04 11:46:36', '2026-06-04 11:46:36'),
(6, 'Marriage Leave Policy', 'Special leave policy for wedding ceremonies and related celebrations', 6, 0, 'required', 7, 1, 'active', '2026-06-04 11:47:27', '2026-06-04 11:47:27');

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `days_allowed` tinyint(4) NOT NULL DEFAULT 0,
  `carry_forward` tinyint(1) NOT NULL DEFAULT 0,
  `paid_leave` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `name`, `description`, `color`, `days_allowed`, `carry_forward`, `paid_leave`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Annual Leave', 'Manage leave policies and maximum allocated days.', NULL, 21, 1, 1, 'active', '2026-06-04 11:36:20', '2026-06-04 11:36:20'),
(2, 'Sick Leave', 'Medical leave for illness or health-related issues. Ensures employees can recover properly without affecting productivity.', NULL, 10, 1, 1, 'active', '2026-06-04 11:36:51', '2026-06-04 11:36:51'),
(3, 'Emergency Leave', 'Urgent leave for unexpected personal or family emergencies', NULL, 5, 1, 1, 'active', '2026-06-04 11:37:22', '2026-06-04 11:37:22'),
(4, 'Compensatory Leave', 'Time off provided in exchange for overtime or extra working hours. Helps maintain work-life balance after extended or weekend duties.', NULL, 12, 1, 1, 'active', '2026-06-04 11:37:55', '2026-06-04 11:37:55'),
(5, 'Personal Leave', 'Personal time off for individual matters and commitments', NULL, 5, 0, 0, 'active', '2026-06-04 11:38:16', '2026-06-04 11:38:16'),
(6, 'Marriage Leave', 'Special leave granted for wedding ceremonies and related functions. Allows employees to manage personal commitments during important life events.', NULL, 7, 0, 1, 'active', '2026-06-04 11:38:42', '2026-06-04 11:38:42');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_10_231032_create_business_settings_table', 1),
(5, '2026_03_05_142647_create_general_settings_table', 1),
(6, '2026_03_09_211250_create_roles_table', 1),
(7, '2026_04_13_122956_create_currencies_table', 1),
(8, '2026_04_29_160648_create_employees_table', 1),
(10, '2026_04_29_160705_create_designations_table', 1),
(12, '2026_04_29_160727_create_branches_table', 1),
(13, '2026_04_29_161919_create_employee_attachments_table', 1),
(14, '2026_05_03_072900_craete__timesheets_table', 1),
(15, '2026_05_03_145552_create_biometrics_table', 1),
(18, '2026_05_04_075411_create_leave_types_table', 1),
(19, '2026_05_04_104922_create_applications_table', 1),
(20, '2026_05_04_211649_create_leave_policies_table', 1),
(21, '2026_05_05_155013_create_balances_table', 1),
(22, '2026_05_07_220945_create_indicator_categories_table', 1),
(23, '2026_05_08_135219_create_indicators_table', 1),
(24, '2026_05_08_161322_create_goal_types_table', 1),
(25, '2026_05_08_170300_create_goals_table', 1),
(26, '2026_05_09_090536_create_review_cycles_table', 1),
(27, '2026_05_09_165616_create_employee_reviews_table', 1),
(28, '2026_05_11_030054_create_award_types_table', 2),
(29, '2026_05_11_042027_create_awards_table', 3),
(30, '2026_05_11_205903_create_promotions_table', 4),
(32, '2026_05_12_072518_create_transfers_table', 5),
(35, '2026_05_12_213155_create_warnings_table', 6),
(39, '2026_05_13_190823_create_resignations_table', 7),
(42, '2026_05_14_052530_create_terminations_table', 8),
(43, '2026_05_14_171034_create_trips_table', 9),
(47, '2026_05_14_194401_create_expenses_table', 10),
(50, '2026_05_17_060147_create_complaints_table', 11),
(51, '2026_05_18_105008_create_document_types_table', 12),
(52, '2026_05_18_120636_create_holidays_table', 13),
(53, '2026_05_18_202021_create_branch_holiday_table', 13),
(54, '2026_05_19_174102_create_announcements_table', 14),
(55, '2026_05_20_184959_create_job_categories_table', 15),
(56, '2026_05_20_193132_create_job_types_table', 16),
(57, '2026_05_20_194607_create_job_locations_table', 17),
(58, '2026_05_20_205926_create_questions_table', 18),
(60, '2026_05_21_095911_create_job_posting_question_table', 20),
(61, '2026_05_21_092100_create_job_postings_table', 21),
(62, '2026_05_24_014219_create_candidate_sources_table', 22),
(63, '2026_05_24_025042_create_interview_types_table', 23),
(64, '2026_05_24_032018_create_interview_rounds_table', 24),
(67, '2026_05_24_113726_create_candidates_table', 26),
(69, '2026_05_24_130453_create_candidate_question_table', 27),
(70, '2026_05_25_205947_create_candidate_assessments_table', 28),
(72, '2026_05_26_000711_create_interviews_table', 29),
(73, '2026_05_25_233854_create_interview_feedback_table', 30),
(74, '2026_05_26_174438_create_onboarding_checklists_table', 31),
(75, '2026_05_26_182651_create_checklist_items_table', 32),
(76, '2026_05_26_230019_create_candidate_onboardings_table', 33),
(77, '2026_05_31_080018_create_training_types_table', 34),
(79, '2026_05_31_080606_create_department_training_type_table', 35),
(80, '2026_05_31_122956_create_training_programs_table', 36),
(82, '2026_06_01_075410_create_training_assessments_table', 37),
(85, '2026_06_01_104911_create_employee_training_session_table', 38),
(86, '2026_06_01_092822_create_training_sessions_table', 39),
(87, '2026_06_01_123531_create_employee_trainings_table', 40),
(88, '2026_06_02_072420_create_salary_components_table', 41),
(90, '2026_06_03_022937_create_employee_salaries_table', 42),
(91, '2026_06_03_040332_create_employee_salary_salary_component_table', 42),
(92, '2026_06_03_074244_create_payroll_runs_table', 43),
(93, '2026_04_29_160653_create_shifts_table', 44),
(95, '2026_05_03_162405_create_regularizations_table', 45),
(96, '2026_06_04_160626_create_attendnce_records_table', 46),
(98, '2026_05_03_193900_create_policies_table', 47),
(101, '2026_06_10_161419_create_payroll_details_table', 48),
(102, '2026_06_14_065542_create_asset_types_table', 49),
(103, '2026_06_14_072750_create_assets_table', 50),
(104, '2026_06_14_083734_create_asset_assignments_table', 50),
(107, '2026_06_14_083755_create_asset_maintenances_table', 51),
(108, '2026_04_29_160718_create_departments_table', 52);

-- --------------------------------------------------------

--
-- Table structure for table `onboarding_checklists`
--

CREATE TABLE `onboarding_checklists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `default` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `onboarding_checklists`
--

INSERT INTO `onboarding_checklists` (`id`, `name`, `description`, `default`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Standard Employee Onboarding', NULL, 0, 'active', '2026-05-26 15:24:08', '2026-05-26 15:24:08'),
(4, 'Finance Department Onboarding', NULL, 0, 'active', '2026-05-26 15:24:22', '2026-05-26 15:24:22'),
(5, 'Customer Service Onboarding', NULL, 0, 'active', '2026-05-26 15:24:34', '2026-05-26 15:24:34'),
(6, 'Intern Onboarding Program', NULL, 0, 'active', '2026-05-26 15:24:45', '2026-05-26 15:24:45'),
(7, 'Remote Employee Onboarding', NULL, 0, 'active', '2026-05-26 15:24:57', '2026-05-26 15:24:57');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payroll_details`
--

CREATE TABLE `payroll_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payroll_run_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `start_period` date NOT NULL,
  `end_period` date NOT NULL,
  `basic_salary` decimal(8,2) NOT NULL DEFAULT 0.00,
  `component_earnings` decimal(8,2) NOT NULL DEFAULT 0.00,
  `component_deductions` decimal(8,2) NOT NULL DEFAULT 0.00,
  `overtime_amount` decimal(6,2) NOT NULL DEFAULT 0.00,
  `overtime_hours` decimal(6,2) NOT NULL DEFAULT 0.00,
  `working_days` decimal(5,2) NOT NULL DEFAULT 0.00,
  `present_days` decimal(5,2) NOT NULL DEFAULT 0.00,
  `paid_leave` decimal(5,2) NOT NULL DEFAULT 0.00,
  `unpaid_leave` decimal(5,2) NOT NULL DEFAULT 0.00,
  `unpaid_deduction` decimal(5,2) NOT NULL DEFAULT 0.00,
  `lop_days` decimal(5,2) NOT NULL DEFAULT 0.00,
  `lop_deduction` decimal(8,2) NOT NULL DEFAULT 0.00,
  `gross_pay` decimal(10,2) NOT NULL DEFAULT 0.00,
  `net_pay` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('generated','approved','paid') NOT NULL DEFAULT 'generated',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_details`
--

INSERT INTO `payroll_details` (`id`, `payroll_run_id`, `employee_id`, `start_period`, `end_period`, `basic_salary`, `component_earnings`, `component_deductions`, `overtime_amount`, `overtime_hours`, `working_days`, `present_days`, `paid_leave`, `unpaid_leave`, `unpaid_deduction`, `lop_days`, `lop_deduction`, `gross_pay`, `net_pay`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-06-01', '2026-06-30', 5000.00, 78000.00, 54950.00, 700.00, 4.00, 22.00, 3.00, 4.00, 0.00, 0.00, 15.00, 3409.09, 83700.00, 25340.91, 'paid', '2026-06-13 12:09:12', '2026-06-16 05:50:00'),
(2, 1, 2, '2026-06-01', '2026-06-30', 0.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 'generated', '2026-06-13 12:09:12', '2026-06-13 12:09:12'),
(3, 1, 4, '2026-06-01', '2026-06-30', 0.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 'generated', '2026-06-13 12:09:12', '2026-06-13 12:09:12'),
(4, 1, 5, '2026-06-01', '2026-06-30', 0.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 'generated', '2026-06-13 12:09:12', '2026-06-13 12:09:12'),
(5, 1, 6, '2026-06-01', '2026-06-30', 0.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 'generated', '2026-06-13 12:09:12', '2026-06-13 12:09:12'),
(6, 1, 7, '2026-06-01', '2026-06-30', 0.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 'generated', '2026-06-13 12:09:12', '2026-06-13 12:09:12'),
(7, 1, 8, '2026-06-01', '2026-06-30', 0.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 'generated', '2026-06-13 12:09:12', '2026-06-13 12:09:12'),
(8, 1, 10, '2026-06-01', '2026-06-30', 0.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 0.00, 22.00, 0.00, 0.00, 0.00, 'generated', '2026-06-13 12:09:12', '2026-06-13 12:09:12');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_runs`
--

CREATE TABLE `payroll_runs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `payroll_frequency` enum('weekly','bi_weekly','monthly') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `pay_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('draft','completed') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_runs`
--

INSERT INTO `payroll_runs` (`id`, `name`, `payroll_frequency`, `start_date`, `end_date`, `pay_date`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Jun 2026 Payroll', 'monthly', '2026-06-01', '2026-06-30', '2026-07-05', NULL, 'completed', '2026-06-03 06:22:57', '2026-06-13 12:09:12');

-- --------------------------------------------------------

--
-- Table structure for table `policies`
--

CREATE TABLE `policies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `late_grace` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `early_grace` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `overtime_grace` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `overtime_rate` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `policies`
--

INSERT INTO `policies` (`id`, `name`, `late_grace`, `early_grace`, `overtime_grace`, `overtime_rate`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Standard Attendance Policy', 15, 15, 1, 150, 'Default attendance policy with standard grace periods and overtime rates', 'inactive', '2026-06-09 09:17:00', '2026-06-09 09:17:00'),
(2, 'Flexible Attendance Policy', 30, 30, 2, 175, 'Flexible attendance policy with extended grace periods for remote and flexible workers', 'active', '2026-06-09 09:17:42', '2026-06-09 09:17:42');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `old_designation_id` bigint(20) UNSIGNED NOT NULL,
  `new_designation_id` bigint(20) UNSIGNED NOT NULL,
  `promotion_date` date NOT NULL,
  `effective_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `employee_id`, `old_designation_id`, `new_designation_id`, `promotion_date`, `effective_date`, `reason`, `document_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, 3, 2, '2026-05-12', '2026-05-26', 'Sit quia dolorum ut', 'EmployeeLifecycle/Documents/bFaDeSvo75cz8XlapEph4Z5a8SBTSTWhG4h5j5HZ.pdf', 'approved', '2026-05-11 19:56:21', '2026-05-11 19:56:21'),
(2, 1, 1, 3, '2026-07-01', '2026-07-15', NULL, NULL, 'approved', '2026-07-14 05:09:52', '2026-07-14 05:09:52'),
(3, 5, 6, 7, '2026-07-09', '2026-07-30', NULL, 'EmployeeLifecycle/Documents/TXLmwYuy3bQMyL34KBLPtZRc6314QhTwbLebGf6d.png', 'pending', '2026-07-14 05:10:47', '2026-07-14 05:10:47'),
(4, 11, 4, 2, '2026-07-09', '2026-07-23', NULL, NULL, 'approved', '2026-07-14 05:11:13', '2026-07-14 05:11:13'),
(5, 7, 6, 1, '2026-07-08', '2026-07-15', NULL, NULL, 'rejected', '2026-07-14 05:11:39', '2026-07-14 05:11:39'),
(6, 4, 5, 10, '2026-07-02', '2026-07-07', NULL, NULL, 'approved', '2026-07-14 05:12:14', '2026-07-14 05:12:14');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` text NOT NULL,
  `required` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `question`, `required`, `created_at`, `updated_at`) VALUES
(1, 'Do you have any questions about the company culture?', 1, '2026-05-20 18:21:18', '2026-05-20 18:21:18'),
(2, 'Are you willing to relocate for this position?', 1, '2026-05-20 18:22:20', '2026-05-23 21:14:03'),
(3, 'Do you have any certifications relevant to this role?', 1, '2026-05-20 18:22:33', '2026-05-23 21:13:57'),
(4, 'Do you have any previous experience in this field?', 1, '2026-05-20 18:22:44', '2026-05-23 21:13:52');

-- --------------------------------------------------------

--
-- Table structure for table `regularizations`
--

CREATE TABLE `regularizations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `clockin` time NOT NULL,
  `clockout` time NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','reject') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `regularizations`
--

INSERT INTO `regularizations` (`id`, `employee_id`, `date`, `clockin`, `clockout`, `reason`, `status`, `created_at`, `updated_at`) VALUES
(7, 1, '2026-06-03', '08:00:00', '16:00:00', NULL, 'approved', '2026-06-08 01:52:00', '2026-06-08 01:52:09'),
(8, 1, '2026-06-03', '08:00:00', '16:00:00', 'Was at client site for meeting', 'pending', '2026-06-08 01:53:10', '2026-07-13 20:25:06');

-- --------------------------------------------------------

--
-- Table structure for table `resignations`
--

CREATE TABLE `resignations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `resignation_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `last_working_day` date NOT NULL,
  `status` enum('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  `exit_interview` tinyint(1) DEFAULT 0,
  `interview_date` date NOT NULL,
  `exit_feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resignations`
--

INSERT INTO `resignations` (`id`, `employee_id`, `resignation_date`, `reason`, `description`, `document_path`, `last_working_day`, `status`, `exit_interview`, `interview_date`, `exit_feedback`, `created_at`, `updated_at`) VALUES
(1, 4, '2026-05-14', 'Explicabo Voluptas', 'Consequatur sequi ad', NULL, '2026-05-30', 'pending', 1, '2026-05-31', 'Illum temporibus au', '2026-05-13 21:14:13', '2026-05-13 21:14:13'),
(2, 10, '2026-07-14', 'Aut et modi cillum a', 'Dolore velit sed te', NULL, '2026-08-12', 'pending', 0, '2026-07-22', 'Aut eius odio elit', '2026-05-13 21:14:38', '2026-07-14 05:57:52'),
(3, 9, '2026-05-14', 'Quidem veniam ducim', 'Aliquid eos cumque', NULL, '2026-07-01', 'completed', 1, '2026-05-27', 'Facere corrupti qua', '2026-05-13 21:15:24', '2026-05-13 21:15:24'),
(4, 6, '2026-05-14', 'Culpa porro velit e', 'Ullam ad ratione ad', NULL, '2026-08-11', 'rejected', 1, '2026-05-14', 'Libero natus quia no', '2026-05-13 21:16:44', '2026-05-13 21:16:44');

-- --------------------------------------------------------

--
-- Table structure for table `review_cycles`
--

CREATE TABLE `review_cycles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `frequency` enum('monthly','quarterly','semi-annual','annual','one-time') NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `review_cycles`
--

INSERT INTO `review_cycles` (`id`, `name`, `frequency`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Annual Performance Appraisal 2026', 'annual', 'Annual performance review for all staff', 'active', '2026-05-09 20:12:18', '2026-05-10 09:18:35'),
(5, 'Mid-Year Review 2026', 'semi-annual', 'Mid-year performance evaluation', 'active', '2026-05-10 08:28:37', '2026-05-10 09:18:21'),
(6, 'Monthly Performance Review', 'monthly', 'Monthly review', 'active', '2026-07-13 23:21:13', '2026-07-13 23:21:13'),
(7, 'Quarterly Business Review', 'quarterly', 'Comprehensive quarterly assessment of employee performance, goal achievement, and development planning', 'active', '2026-07-13 23:21:38', '2026-07-13 23:21:38'),
(8, 'Probationary Review', 'monthly', 'Project outcome review', 'active', '2026-07-13 23:22:08', '2026-07-13 23:22:08'),
(9, 'Leadership Assessment Cycle', 'semi-annual', 'Leadership effectiveness review', 'active', '2026-07-13 23:22:45', '2026-07-13 23:22:45'),
(10, 'Sales Performance Review', 'quarterly', 'Performance evaluation specifically designed for sales team members focusing on targets and customer relationships', 'active', '2026-07-13 23:23:05', '2026-07-13 23:23:05');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `modules` longtext DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_team_leader` tinyint(4) DEFAULT NULL,
  `retail_pos` tinyint(4) DEFAULT NULL,
  `branch_id` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `modules`, `status`, `is_team_leader`, `retail_pos`, `branch_id`, `created_at`, `updated_at`) VALUES
(1, 'manager', NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL),
(2, 'manager', NULL, NULL, 'active', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `salary_components`
--

CREATE TABLE `salary_components` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('earning','deduction') NOT NULL,
  `calculation_type` enum('fixed','percentage') NOT NULL,
  `fixed_amount` decimal(8,2) DEFAULT NULL,
  `percentage_of_basic` decimal(5,2) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_components`
--

INSERT INTO `salary_components` (`id`, `name`, `description`, `type`, `calculation_type`, `fixed_amount`, `percentage_of_basic`, `status`, `created_at`, `updated_at`) VALUES
(5, 'Loan Deduction', 'Employee loan repayment deduction', 'deduction', 'fixed', 1000.00, NULL, 'active', '2026-06-02 07:11:56', '2026-06-02 07:13:08'),
(6, 'Income Tax (TDS)', 'Tax deducted at source on salary income', 'deduction', 'percentage', NULL, 10.00, 'active', '2026-06-02 07:12:47', '2026-06-02 07:12:47'),
(7, 'Professional Tax', 'Professional tax deduction as per state regulations', 'deduction', 'fixed', 200.00, NULL, 'active', '2026-06-02 07:13:38', '2026-06-02 07:13:38'),
(8, 'Employee State Insurance (ESI)', 'Employee state insurance contribution', 'deduction', 'percentage', NULL, 0.75, 'active', '2026-06-02 07:14:11', '2026-06-02 07:14:11'),
(9, 'Special Allowance', 'Special allowance for additional responsibilities', 'earning', 'fixed', 3000.00, NULL, 'active', '2026-06-02 07:14:59', '2026-06-02 07:14:59'),
(10, 'Dearness Allowance (DA)', 'Dearness allowance to offset inflation impact', 'earning', 'percentage', NULL, 15.00, 'active', '2026-06-02 07:15:32', '2026-06-02 07:15:32'),
(11, 'Provident Fund (PF)', 'Employee provident fund contribution', 'deduction', 'percentage', NULL, 12.00, 'active', '2026-06-03 03:39:41', '2026-06-03 03:39:41'),
(12, 'Medical Allowance', 'Medical allowance for healthcare expenses', 'earning', 'fixed', 1500.00, NULL, 'active', '2026-06-03 03:40:21', '2026-06-03 03:40:21'),
(13, 'Transport Allowance', 'Transportation allowance for commuting expenses', 'earning', 'fixed', 2000.00, NULL, 'active', '2026-06-03 03:40:56', '2026-06-03 03:40:56'),
(14, 'House Rent Allowance (HRA)', 'House rent allowance for accommodation expenses', 'earning', 'percentage', NULL, 40.00, 'active', '2026-06-03 03:41:23', '2026-06-03 03:41:23');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('zG6gVSsgPNVz58mQPCQ9mV3J7OeFiZWEsXn6o9IA', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoiZGZWSUhDVUtTcjk1M3hIQ0JQR3A3SXFhdk5tZXRvQlRwYkpGSmVtOSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovL2hyLnRlc3QvZG9jcy9yZWNydWl0bWVudCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI1OiJodHRwOi8vaHIudGVzdC9kb2NzL2Fzc2V0IjtzOjU6InJvdXRlIjtzOjEwOiJkb2NzLmFzc2V0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo4OiJsYW5ndWFnZSI7YToyOntpOjA7YTozOntzOjQ6ImNvZGUiO3M6MjoiZW4iO3M6NDoibmFtZSI7czo3OiJFbmdsaXNoIjtzOjY6InN0YXR1cyI7aToxO31pOjE7YTozOntzOjQ6ImNvZGUiO3M6MjoiYXIiO3M6NDoibmFtZSI7czo2OiJBcmFiaWMiO3M6Njoic3RhdHVzIjtpOjE7fX1zOjY6ImxvY2FsZSI7czoyOiJlbiI7czo5OiJkaXJlY3Rpb24iO3M6MzoibHRyIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1784088855);

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `from` time DEFAULT NULL,
  `to` time DEFAULT NULL,
  `working_days` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`working_days`)),
  `status` enum('active','inactive') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `name`, `from`, `to`, `working_days`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Morning', '08:00:00', '16:00:00', '[\"sunday\",\"monday\",\"tuesday\",\"wednesday\",\"thursday\"]', 'active', '2026-06-04 20:42:46', '2026-06-04 21:02:20'),
(2, 'after none', '16:00:00', '23:59:00', '[\"sunday\",\"monday\",\"tuesday\",\"wednesday\",\"thursday\"]', 'active', '2026-06-04 20:54:20', '2026-06-04 20:54:20'),
(3, 'Mid-Night', '00:00:00', '08:00:00', '[\"sunday\",\"monday\",\"tuesday\",\"wednesday\",\"thursday\"]', 'active', '2026-06-04 20:55:07', '2026-06-04 20:55:07');

-- --------------------------------------------------------

--
-- Table structure for table `terminations`
--

CREATE TABLE `terminations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `termination_type` enum('voluntary','involuntary','layoff','retirement','contract_completion','probation_failure','misconduct','performance_issues') NOT NULL,
  `notice_date` date NOT NULL,
  `termination_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `status` enum('planned','in_progress','completed') NOT NULL DEFAULT 'planned',
  `exit_interview` tinyint(1) DEFAULT 0,
  `interview_date` date DEFAULT NULL,
  `exit_feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terminations`
--

INSERT INTO `terminations` (`id`, `employee_id`, `termination_type`, `notice_date`, `termination_date`, `reason`, `description`, `document_path`, `status`, `exit_interview`, `interview_date`, `exit_feedback`, `created_at`, `updated_at`) VALUES
(1, 6, 'involuntary', '2026-05-14', '2026-05-31', 'Possimus odio offic', 'Rem excepteur est re', 'EmployeeLifecycle/Documents/YcsaYqUqaOHIIzeC319uTElph2Q3aDmvP7dzNcNA.pdf', 'planned', 1, '2026-05-14', 'Hic dolores eum sunt', '2026-05-14 03:58:09', '2026-05-14 03:58:09'),
(2, 4, 'performance_issues', '2026-05-14', '2026-05-31', 'Ullamco ex ad aut la', 'Pariatur Anim sunt', 'EmployeeLifecycle/Documents/BNBCg5P6DIIPzGUlhn0Tq4JsUoEGo3FNlGzLQvMu.pdf', 'in_progress', 1, '2026-05-14', 'Sunt temporibus maxi', '2026-05-14 04:08:58', '2026-05-14 04:08:58'),
(3, 3, 'voluntary', '2026-05-14', '2026-05-14', 'Velit in incidunt', 'Eum ratione cupidata', NULL, 'planned', 1, '2026-05-14', 'Impedit tempore iu', '2026-05-14 04:17:59', '2026-05-14 04:17:59'),
(4, 1, 'involuntary', '2026-05-14', '2026-05-31', 'Laboris consequatur', 'Velit commodi et of', 'EmployeeLifecycle/Documents/I8vwtkfOk145XF00b8CApSt3s3IkEPcl10W6tuLW.pdf', 'in_progress', 1, '2026-05-14', 'Tenetur in atque ut', '2026-05-14 04:19:00', '2026-05-14 04:19:00'),
(5, 3, 'layoff', '2026-05-14', '2026-05-31', 'Cupiditate iste exer', 'Totam laboriosam op', 'EmployeeLifecycle/Documents/59Jo5vgCwIDGnqgMRreiAxpS99pM1XXZ2OKmDK7Y.pdf', 'planned', 1, '2026-05-14', 'Dolores molestias an', '2026-05-14 04:25:09', '2026-05-14 04:25:09'),
(6, 6, 'voluntary', '2026-05-14', '2026-05-31', 'Incididunt voluptate', 'Modi iste praesentiu', NULL, 'in_progress', 1, '2026-05-14', 'Necessitatibus eum d', '2026-05-14 04:27:11', '2026-05-14 04:27:11'),
(7, 3, 'involuntary', '2026-05-14', '2026-05-31', 'Id tempore aut ad c', 'Consequat Et quos q', 'EmployeeLifecycle/Documents/NbkPRVYBMsr8AJAqLyd0JrtQ3A89ZM9Gc75hcGOm.pdf', 'completed', 1, '2026-05-14', 'Alias ad non minus d', '2026-05-14 04:42:32', '2026-05-14 04:42:32'),
(8, 4, 'involuntary', '2026-05-14', '2026-05-31', 'Consequat Sed iste', 'Quas dolor nihil err', 'EmployeeLifecycle/Documents/SB0NaI6kKCyVtAD5U1NzC14zaQ5EmGdbB7IZShLF.docx', 'planned', 1, '2026-05-14', NULL, '2026-05-14 04:43:10', '2026-05-14 06:17:00'),
(9, 4, 'voluntary', '2026-05-14', '2026-06-04', 'Ex et voluptates aut', 'Dolor adipisicing qu', 'EmployeeLifecycle/Documents/H9bqpGsPOkUcvjgpPxouJ8TM1OvjYfYq7nK1SvTp.pdf', 'in_progress', 1, '2026-05-28', NULL, '2026-05-14 06:01:25', '2026-05-14 06:05:26'),
(10, 7, 'probation_failure', '2026-05-14', '2026-05-29', 'Nisi quibusdam molli', 'Laboriosam aut temp', 'EmployeeLifecycle/Documents/MyjZrPqedfLwkOPKKzfTEk89k7BoCt08PDnh0bic.pdf', 'planned', 1, '2026-05-14', 'Repudiandae aut dist', '2026-05-14 06:11:31', '2026-05-14 06:11:31');

-- --------------------------------------------------------

--
-- Table structure for table `timesheets`
--

CREATE TABLE `timesheets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `hours` decimal(5,2) NOT NULL,
  `project` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('approved','pending','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timesheets`
--

INSERT INTO `timesheets` (`id`, `employee_id`, `date`, `hours`, `project`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-06-03', 8.00, 'Website Redesign', 'e.g. Worked on frontend development and bug fixes...', 'pending', '2026-06-03 03:43:33', '2026-06-03 03:44:25'),
(2, 2, '2026-07-14', 7.50, 'Testing', 'Researched new technologies and best practices', 'pending', '2026-07-13 20:12:54', '2026-07-13 20:12:54'),
(3, 5, '2026-07-14', 6.00, 'Documentation', 'Attended team meetings and project planning sessions', 'pending', '2026-07-13 20:13:52', '2026-07-13 20:13:52'),
(4, 11, '2026-07-14', 8.00, 'Database Optimization', 'Fixed critical bugs and performance issues in the system', 'pending', '2026-07-13 20:14:31', '2026-07-13 20:14:31');

-- --------------------------------------------------------

--
-- Table structure for table `training_assessments`
--

CREATE TABLE `training_assessments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `training_program_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `assessment_type` enum('quiz','practical','presentation') NOT NULL,
  `score` tinyint(3) UNSIGNED NOT NULL,
  `assessment_criteria` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_assessments`
--

INSERT INTO `training_assessments` (`id`, `training_program_id`, `name`, `description`, `assessment_type`, `score`, `assessment_criteria`, `created_at`, `updated_at`) VALUES
(2, 1, 'Coding Skills Assessment', 'Assessment for Advanced Software Development - Coding Skills Assessment', 'quiz', 75, NULL, '2026-06-01 05:55:33', '2026-06-01 05:55:33'),
(3, 2, 'Communication Skills Test', NULL, 'practical', 80, NULL, '2026-06-01 05:55:59', '2026-06-01 05:55:59'),
(4, 2, 'Company Policy Quiz', 'Et voluptas ea illum', 'practical', 93, 'Sunt ea aliquid amet', '2026-06-01 05:56:23', '2026-06-01 05:56:23'),
(5, 2, 'Customer Service Scenarios', NULL, 'practical', 95, NULL, '2026-07-14 20:16:25', '2026-07-14 20:16:25'),
(6, 3, 'Leadership Case Study', NULL, 'presentation', 80, NULL, '2026-07-14 20:16:59', '2026-07-14 20:16:59');

-- --------------------------------------------------------

--
-- Table structure for table `training_programs`
--

CREATE TABLE `training_programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `training_type_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `duration` smallint(5) UNSIGNED NOT NULL,
  `cost` decimal(8,2) DEFAULT NULL,
  `capacity` smallint(5) UNSIGNED NOT NULL,
  `status` enum('draft','active','completed','cancelled') NOT NULL,
  `material_path` varchar(255) DEFAULT NULL,
  `prerequisites` text DEFAULT NULL,
  `enrollment_type` enum('mandatory','self_enrollment') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_programs`
--

INSERT INTO `training_programs` (`id`, `name`, `training_type_id`, `description`, `duration`, `cost`, `capacity`, `status`, `material_path`, `prerequisites`, `enrollment_type`, `created_at`, `updated_at`) VALUES
(1, 'Digital Customer Support', 2, 'Ipsam illo quasi nos', 92, 34999.97, 16, 'draft', NULL, 'Officiis consequatur', 'mandatory', '2026-05-31 10:55:49', '2026-05-31 10:55:49'),
(2, 'Customer Experience Mastery', 2, 'Enim et dolor odio e', 50, 36000.00, 36, 'active', 'training/Documents/BwnD5cKJaMnendlsSfUSgxshspD9DmLiBukhIa5q.pdf', NULL, 'self_enrollment', '2026-05-31 11:04:44', '2026-05-31 11:14:54'),
(3, 'Data Privacy and Security Training', 3, 'Compliance training on data protection, privacy regulations, and cybersecurity best practices', 4, 1000.00, 100, 'active', NULL, NULL, 'mandatory', '2026-07-14 20:12:14', '2026-07-14 20:12:14');

-- --------------------------------------------------------

--
-- Table structure for table `training_sessions`
--

CREATE TABLE `training_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `training_program_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `location_type` enum('physical','virtual') NOT NULL,
  `location` varchar(255) NOT NULL,
  `meeting_link` varchar(255) NOT NULL,
  `status` enum('scheduled','in_progress','completed','cancelled') NOT NULL,
  `notes` text DEFAULT NULL,
  `is_recurring` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_sessions`
--

INSERT INTO `training_sessions` (`id`, `training_program_id`, `name`, `start_date`, `end_date`, `location_type`, `location`, `meeting_link`, `status`, `notes`, `is_recurring`, `created_at`, `updated_at`) VALUES
(1, 1, 'Evening Online Session', '2026-06-01', '2026-06-22', 'physical', 'Zoom Meeting', 'https://zoom.us/j/123456789', 'in_progress', 'Training session for Executive Leadership Program', 0, '2026-06-01 09:12:39', '2026-06-01 09:12:39'),
(2, 3, 'Weekend Intensive Session', '2026-07-15', '2026-07-31', 'physical', 'Conference Hall', 'https://gotomeeting.com/join/session', 'scheduled', NULL, 0, '2026-07-14 20:22:41', '2026-07-14 20:22:41'),
(3, 1, 'Afternoon Session - Batch B', '2026-07-01', '2026-07-15', 'physical', 'Training Room 2', 'https://zoom.us/j/123456789', 'completed', NULL, 0, '2026-07-14 20:43:23', '2026-07-14 20:43:23');

-- --------------------------------------------------------

--
-- Table structure for table `training_types`
--

CREATE TABLE `training_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_types`
--

INSERT INTO `training_types` (`id`, `name`, `description`, `branch_id`, `created_at`, `updated_at`) VALUES
(1, 'Professional Certification', 'Training programs designed to prepare employees for industry-recognized professional certifications and credentials', 1, '2026-05-31 06:19:07', '2026-05-31 06:19:07'),
(2, 'Soft Skills Development', 'Training covering teamwork, problem-solving, time management, adaptability, and other essential workplace soft skills', 3, '2026-05-31 08:16:11', '2026-05-31 08:34:28'),
(3, 'Digital Literacy', NULL, 1, '2026-07-14 19:58:12', '2026-07-14 19:58:12'),
(4, 'Quality Management', NULL, 6, '2026-07-14 19:59:01', '2026-07-14 19:59:01'),
(5, 'Project Management', NULL, 3, '2026-07-14 20:00:04', '2026-07-14 20:00:04');

-- --------------------------------------------------------

--
-- Table structure for table `transfers`
--

CREATE TABLE `transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `from_branch_id` bigint(20) UNSIGNED NOT NULL,
  `from_department_id` bigint(20) UNSIGNED NOT NULL,
  `from_designation_id` bigint(20) UNSIGNED NOT NULL,
  `to_branch_id` bigint(20) UNSIGNED NOT NULL,
  `to_department_id` bigint(20) UNSIGNED NOT NULL,
  `to_designation_id` bigint(20) UNSIGNED NOT NULL,
  `transfer_date` date NOT NULL,
  `effective_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transfers`
--

INSERT INTO `transfers` (`id`, `employee_id`, `from_branch_id`, `from_department_id`, `from_designation_id`, `to_branch_id`, `to_department_id`, `to_designation_id`, `transfer_date`, `effective_date`, `reason`, `document_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 2, 3, 3, '2026-05-12', '2026-05-28', 'sdsdsd', 'EmployeeLifecycle/Documents/BUR8qkd9rCBIl6ORWLyMFZ6VJmzXdiX8KscOXb8E.pdf', 'approved', '2026-05-12 16:38:12', '2026-05-12 18:25:48'),
(2, 2, 1, 1, 1, 6, 1, 7, '2026-07-14', '2026-07-22', NULL, NULL, 'approved', '2026-07-14 05:22:22', '2026-07-14 05:22:22'),
(3, 5, 2, 3, 3, 6, 1, 7, '2026-07-15', '2026-07-28', NULL, NULL, 'pending', '2026-07-14 05:36:14', '2026-07-14 05:36:14'),
(4, 4, 2, 3, 3, 6, 6, 5, '2026-07-09', '2026-07-30', NULL, 'EmployeeLifecycle/Documents/SnxjZA7uvB4kTh9y4NuF6I0zmYVN6hGuUV59W7g9.png', 'rejected', '2026-07-14 05:38:39', '2026-07-14 05:38:39'),
(5, 3, 2, 3, 3, 6, 1, 1, '2026-07-23', '2026-07-31', NULL, 'EmployeeLifecycle/Documents/H9oqrjth8R5bLvPfk7wpllHb89LHzFa8ed7PcDtC.png', 'pending', '2026-07-14 05:39:48', '2026-07-14 05:39:48');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `expected_outcomes` text DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `advance_amount` decimal(8,2) DEFAULT NULL,
  `status` enum('planned','ongoing','completed','cancelled') NOT NULL DEFAULT 'planned',
  `advance_status` enum('requested','approved','paid','reconciled') NOT NULL DEFAULT 'requested',
  `reimbursement_status` enum('pending','approved','paid') DEFAULT NULL,
  `trip_report` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `employee_id`, `purpose`, `destination`, `start_date`, `end_date`, `description`, `expected_outcomes`, `document_path`, `advance_amount`, `status`, `advance_status`, `reimbursement_status`, `trip_report`, `created_at`, `updated_at`) VALUES
(1, 10, 'Praesentium recusand', 'Quisquam culpa natus', '2026-05-15', '2026-05-31', 'Aperiam eaque quasi', 'Nihil sed omnis volu', 'EmployeeLifecycle/Documents/jPLxbB7jSoK4s5Odi1UrCxjCBsG2naRzul7dG0iF.pdf', 27000.00, 'planned', 'requested', NULL, NULL, '2026-05-15 11:47:14', '2026-05-15 11:47:14'),
(2, 4, 'Commodo ipsum tempo', 'Ut aut reprehenderit', '2026-05-15', '2026-05-15', 'Sint consequatur iru', 'Doloremque laudantiu', 'EmployeeLifecycle/Documents/nwQHS73CEvUmhcMzquMkulUxscPrRKAlWSSiLkcu.pdf', 5900.00, 'completed', 'requested', NULL, NULL, '2026-05-15 11:52:56', '2026-05-16 14:36:10'),
(3, 1, 'Site Visit', 'Tokyo, Japan', '2026-07-08', '2026-07-30', NULL, NULL, NULL, 50000.00, 'ongoing', 'requested', NULL, NULL, '2026-07-14 06:20:17', '2026-07-14 06:20:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `username` varchar(255) DEFAULT NULL,
  `modules` longtext DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 0,
  `branch_id` tinyint(4) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `status`, `username`, `modules`, `email_verified_at`, `password`, `pwd`, `role_id`, `branch_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@example.com', NULL, 'active', 'admin', NULL, '2026-05-09 20:11:58', '$2y$12$6AXTLQ.gceZiUhAQDpEv/e/JIqEtPVpn5zQDNvdQmc0nGnsUsgQAO', '12345', 1, NULL, 'Vg0KtVB6W8', '2026-05-09 20:11:59', '2026-05-09 20:11:59');

-- --------------------------------------------------------

--
-- Table structure for table `warnings`
--

CREATE TABLE `warnings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `manager_id` bigint(20) UNSIGNED NOT NULL,
  `warning_type` enum('attendance','performance','conduct','policy_violation','safety','communication','insubordination','confidentiality') NOT NULL,
  `subject` varchar(255) NOT NULL,
  `severity` enum('verbal','written','final') NOT NULL DEFAULT 'verbal',
  `warning_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `has_improvement` tinyint(1) NOT NULL DEFAULT 0,
  `improvement_plan` text DEFAULT NULL,
  `improvement_start_date` date DEFAULT NULL,
  `improvement_end_date` date DEFAULT NULL,
  `status` enum('draft','issued','acknowledged','expired') NOT NULL DEFAULT 'draft',
  `acknowledged_date` date DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warnings`
--

INSERT INTO `warnings` (`id`, `employee_id`, `manager_id`, `warning_type`, `subject`, `severity`, `warning_date`, `description`, `document_path`, `expiry_date`, `has_improvement`, `improvement_plan`, `improvement_start_date`, `improvement_end_date`, `status`, `acknowledged_date`, `reason`, `created_at`, `updated_at`) VALUES
(1, 7, 1, 'safety', 'Dolor sunt officiis', 'verbal', '2026-05-13', 'Perferendis quis con', 'EmployeeLifecycle/Documents/oBA9Y5hzpxwqjBFbECjUeEV24k3TUCQNHCy6L1cV.pdf', '2026-05-13', 1, NULL, NULL, NULL, 'draft', NULL, NULL, '2026-05-13 08:28:38', '2026-05-13 09:09:02'),
(2, 8, 1, 'safety', 'Architecto tempora e', 'written', '2026-05-13', 'Atque assumenda mole', 'EmployeeLifecycle/Documents/bxf9pxDyQNTD0KBT10t0qJj8S17ZxSgeC5RuSuJn.pdf', '2026-05-13', 1, 'Et qui autem aliqua', '2026-05-13', '2026-05-13', 'draft', NULL, NULL, '2026-05-13 08:40:46', '2026-05-13 09:08:29'),
(3, 11, 1, 'performance', 'Missed Deadlines', 'final', '2026-07-07', NULL, 'EmployeeLifecycle/Documents/bFSwEUuWIYnAIBCNDcoNrpFG09ZDU88DgWzvjdAO.png', NULL, 0, NULL, NULL, NULL, 'issued', NULL, NULL, '2026-07-14 05:45:53', '2026-07-14 05:46:19'),
(4, 7, 1, 'attendance', 'Frequent Tardiness', 'written', '2026-07-13', NULL, NULL, NULL, 0, NULL, NULL, NULL, 'issued', NULL, NULL, '2026-07-14 05:47:23', '2026-07-14 05:47:23'),
(5, 1, 1, 'conduct', 'Unprofessional Conduct', 'verbal', '2026-07-08', NULL, NULL, NULL, 1, 'sdssd', '2026-07-15', NULL, 'draft', NULL, NULL, '2026-07-14 05:49:17', '2026-07-14 05:49:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_maintenances`
--
ALTER TABLE `asset_maintenances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_types`
--
ALTER TABLE `asset_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asset_types_name_unique` (`name`);

--
-- Indexes for table `attendnce_records`
--
ALTER TABLE `attendnce_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `award_types`
--
ALTER TABLE `award_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `award_types_name_unique` (`name`);

--
-- Indexes for table `balances`
--
ALTER TABLE `balances`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `biometrics`
--
ALTER TABLE `biometrics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branches_name_unique` (`name`);

--
-- Indexes for table `branch_holiday`
--
ALTER TABLE `branch_holiday`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `business_settings`
--
ALTER TABLE `business_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `business_settings_type_unique` (`type`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `candidate_assessments`
--
ALTER TABLE `candidate_assessments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `candidate_onboardings`
--
ALTER TABLE `candidate_onboardings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `candidate_question`
--
ALTER TABLE `candidate_question`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `candidate_sources`
--
ALTER TABLE `candidate_sources`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `checklist_items`
--
ALTER TABLE `checklist_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `department_training_type`
--
ALTER TABLE `department_training_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `designations_name_unique` (`name`);

--
-- Indexes for table `document_types`
--
ALTER TABLE `document_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_code_unique` (`code`),
  ADD UNIQUE KEY `employees_username_unique` (`username`),
  ADD UNIQUE KEY `employees_email_unique` (`email`),
  ADD UNIQUE KEY `employees_phone_unique` (`phone`);

--
-- Indexes for table `employee_attachments`
--
ALTER TABLE `employee_attachments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_reviews`
--
ALTER TABLE `employee_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_salaries`
--
ALTER TABLE `employee_salaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_salary_salary_component`
--
ALTER TABLE `employee_salary_salary_component`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_trainings`
--
ALTER TABLE `employee_trainings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_training_session`
--
ALTER TABLE `employee_training_session`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `general_settings`
--
ALTER TABLE `general_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `goals`
--
ALTER TABLE `goals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `goals_name_unique` (`name`);

--
-- Indexes for table `goal_types`
--
ALTER TABLE `goal_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `goal_types_name_unique` (`name`);

--
-- Indexes for table `holidays`
--
ALTER TABLE `holidays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `indicators`
--
ALTER TABLE `indicators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `indicators_name_unique` (`name`);

--
-- Indexes for table `indicator_categories`
--
ALTER TABLE `indicator_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `indicator_categories_name_unique` (`name`);

--
-- Indexes for table `interviews`
--
ALTER TABLE `interviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interview_feedback`
--
ALTER TABLE `interview_feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interview_rounds`
--
ALTER TABLE `interview_rounds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interview_types`
--
ALTER TABLE `interview_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_categories`
--
ALTER TABLE `job_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_categories_name_unique` (`name`);

--
-- Indexes for table `job_locations`
--
ALTER TABLE `job_locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_locations_name_unique` (`name`);

--
-- Indexes for table `job_postings`
--
ALTER TABLE `job_postings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_postings_code_unique` (`code`);

--
-- Indexes for table `job_posting_question`
--
ALTER TABLE `job_posting_question`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_types`
--
ALTER TABLE `job_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_types_name_unique` (`name`);

--
-- Indexes for table `leave_policies`
--
ALTER TABLE `leave_policies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leave_policies_name_unique` (`name`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leave_types_name_unique` (`name`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `onboarding_checklists`
--
ALTER TABLE `onboarding_checklists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payroll_details`
--
ALTER TABLE `payroll_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payroll_runs_name_unique` (`name`);

--
-- Indexes for table `policies`
--
ALTER TABLE `policies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `policies_name_unique` (`name`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `questions_question_unique` (`question`) USING HASH;

--
-- Indexes for table `regularizations`
--
ALTER TABLE `regularizations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resignations`
--
ALTER TABLE `resignations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `review_cycles`
--
ALTER TABLE `review_cycles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `review_cycles_name_unique` (`name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary_components`
--
ALTER TABLE `salary_components`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `salary_components_name_unique` (`name`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shifts_name_unique` (`name`);

--
-- Indexes for table `terminations`
--
ALTER TABLE `terminations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `timesheets`
--
ALTER TABLE `timesheets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_assessments`
--
ALTER TABLE `training_assessments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_programs`
--
ALTER TABLE `training_programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_sessions`
--
ALTER TABLE `training_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_types`
--
ALTER TABLE `training_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transfers`
--
ALTER TABLE `transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warnings`
--
ALTER TABLE `warnings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `assets`
--
ALTER TABLE `assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `asset_maintenances`
--
ALTER TABLE `asset_maintenances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `asset_types`
--
ALTER TABLE `asset_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `attendnce_records`
--
ALTER TABLE `attendnce_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `awards`
--
ALTER TABLE `awards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `award_types`
--
ALTER TABLE `award_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `balances`
--
ALTER TABLE `balances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `biometrics`
--
ALTER TABLE `biometrics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `branch_holiday`
--
ALTER TABLE `branch_holiday`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `business_settings`
--
ALTER TABLE `business_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `candidate_assessments`
--
ALTER TABLE `candidate_assessments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `candidate_onboardings`
--
ALTER TABLE `candidate_onboardings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `candidate_question`
--
ALTER TABLE `candidate_question`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `candidate_sources`
--
ALTER TABLE `candidate_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `checklist_items`
--
ALTER TABLE `checklist_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `department_training_type`
--
ALTER TABLE `department_training_type`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `document_types`
--
ALTER TABLE `document_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `employee_attachments`
--
ALTER TABLE `employee_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_reviews`
--
ALTER TABLE `employee_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `employee_salaries`
--
ALTER TABLE `employee_salaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `employee_salary_salary_component`
--
ALTER TABLE `employee_salary_salary_component`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `employee_trainings`
--
ALTER TABLE `employee_trainings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employee_training_session`
--
ALTER TABLE `employee_training_session`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `general_settings`
--
ALTER TABLE `general_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `goals`
--
ALTER TABLE `goals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `goal_types`
--
ALTER TABLE `goal_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `holidays`
--
ALTER TABLE `holidays`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `indicators`
--
ALTER TABLE `indicators`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `indicator_categories`
--
ALTER TABLE `indicator_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `interviews`
--
ALTER TABLE `interviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `interview_feedback`
--
ALTER TABLE `interview_feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `interview_rounds`
--
ALTER TABLE `interview_rounds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `interview_types`
--
ALTER TABLE `interview_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_categories`
--
ALTER TABLE `job_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `job_locations`
--
ALTER TABLE `job_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `job_postings`
--
ALTER TABLE `job_postings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `job_posting_question`
--
ALTER TABLE `job_posting_question`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `job_types`
--
ALTER TABLE `job_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leave_policies`
--
ALTER TABLE `leave_policies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `onboarding_checklists`
--
ALTER TABLE `onboarding_checklists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payroll_details`
--
ALTER TABLE `payroll_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `policies`
--
ALTER TABLE `policies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `regularizations`
--
ALTER TABLE `regularizations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `resignations`
--
ALTER TABLE `resignations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `review_cycles`
--
ALTER TABLE `review_cycles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `salary_components`
--
ALTER TABLE `salary_components`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `terminations`
--
ALTER TABLE `terminations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `timesheets`
--
ALTER TABLE `timesheets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `training_assessments`
--
ALTER TABLE `training_assessments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `training_programs`
--
ALTER TABLE `training_programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `training_sessions`
--
ALTER TABLE `training_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `training_types`
--
ALTER TABLE `training_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transfers`
--
ALTER TABLE `transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `warnings`
--
ALTER TABLE `warnings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
