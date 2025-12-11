-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 03:47 AM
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
-- Database: `nat`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2025_11_19_063154_user_table', 1),
(5, '2025_11_19_065103_supply_items', 1),
(6, '2025_11_19_065104_supplyrequest_form', 1),
(7, '2025_11_19_065107_supply_request_records', 1);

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
-- Table structure for table `request_form`
--

CREATE TABLE `request_form` (
  `formID` bigint(20) UNSIGNED NOT NULL,
  `requesterID` bigint(20) UNSIGNED NOT NULL,
  `itemID` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `request_status` enum('pending','approved','declined','fulfilled','duplicate') DEFAULT 'pending',
  `decline_reason` text DEFAULT NULL,
  `approvedByID` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('BPe4K5Qs1x3SNN8YcwDoMkVyy4K3M4wSPT7xERR0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoibVNLRkxLbHR5N0o4QzRXRjVqWHJrWDYyc05pUDVMdUliakNIRDJKUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NjoidXNlcmlkIjtpOjE7czo4OiJ1c2VybmFtZSI7czozOiJOYXQiO3M6NDoicm9sZSI7czo1OiJhZG1pbiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3JlcXVlc3RzIjt9fQ==', 1764090549);

-- --------------------------------------------------------

--
-- Table structure for table `supplyitems`
--

CREATE TABLE `supplyitems` (
  `itemID` bigint(20) UNSIGNED NOT NULL,
  `adminID` bigint(20) UNSIGNED DEFAULT NULL,
  `itemName` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplyitems`
--

INSERT INTO `supplyitems` (`itemID`, `adminID`, `itemName`, `category`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ballpen (Blue)', 'Office Supplies', 100, '2025-11-24 15:35:13', '2025-12-02 15:47:48'),
(2, 1, 'Ballpen (Black)', 'Office Supplies', 500, '2025-11-24 15:35:13', '2025-11-24 15:35:13'),
(3, 1, 'A4 Paper (Ream)', 'Office Supplies', 100, '2025-11-24 15:35:13', '2025-11-24 15:35:13'),
(4, 1, 'Stapler', 'Office Supplies', 25, '2025-11-24 15:35:13', '2025-11-28 23:20:59'),
(5, 1, 'Folder', 'Office Supplies', 199, '2025-11-24 15:35:13', '2025-12-02 15:50:26'),
(6, 1, 'Laptop', 'IT Equipment', 10, '2025-11-24 15:35:13', '2025-11-27 08:10:06'),
(7, 1, 'Mouse', 'IT Equipment', 11, '2025-11-24 15:35:13', '2025-11-27 10:53:28'),
(8, 1, 'Keyboard', 'IT Equipment', 25, '2025-11-24 15:35:13', '2025-11-24 15:35:13'),
(9, 1, 'Printer Ink (Black)', 'Printer Supplies', 18, '2025-11-24 15:35:13', '2025-12-11 01:49:17');

-- --------------------------------------------------------

--
-- Table structure for table `supply_request`
--

CREATE TABLE `supply_request` (
  `supply_requestID` bigint(20) UNSIGNED NOT NULL,
  `formID` bigint(20) UNSIGNED NOT NULL,
  `itemID` bigint(20) UNSIGNED NOT NULL,
  `quantity_issued` int(11) NOT NULL,
  `issuedByID` bigint(20) UNSIGNED NOT NULL,
  `request_status` enum('pending','approved','declined','fulfilled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userid` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','supplystaff','requester') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userid`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Nat', 'admin123', 'admin', '2025-11-24 15:34:14', '2025-11-24 15:34:14'),
(2, 'earl', 'supply123', 'supplystaff', '2025-11-24 15:34:14', '2025-11-24 15:34:14'),
(4, 'eugene', 'supply123', 'supplystaff', '2025-11-24 15:34:14', '2025-11-24 15:34:14'),
(5, 'eric', 'req123', 'requester', '2025-11-24 15:34:14', '2025-11-24 15:34:14'),
(8, 'yuri', 'yuri123', 'admin', '2025-12-11 01:29:10', '2025-12-11 01:29:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `request_form`
--
ALTER TABLE `request_form`
  ADD PRIMARY KEY (`formID`),
  ADD KEY `request_form_requesterid_foreign` (`requesterID`),
  ADD KEY `request_form_itemid_foreign` (`itemID`),
  ADD KEY `request_form_approvedbyid_foreign` (`approvedByID`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `supplyitems`
--
ALTER TABLE `supplyitems`
  ADD PRIMARY KEY (`itemID`),
  ADD KEY `supplyitems_adminid_foreign` (`adminID`);

--
-- Indexes for table `supply_request`
--
ALTER TABLE `supply_request`
  ADD PRIMARY KEY (`supply_requestID`),
  ADD KEY `supply_request_formid_foreign` (`formID`),
  ADD KEY `supply_request_itemid_foreign` (`itemID`),
  ADD KEY `supply_request_issuedbyid_foreign` (`issuedByID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `request_form`
--
ALTER TABLE `request_form`
  MODIFY `formID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `supplyitems`
--
ALTER TABLE `supplyitems`
  MODIFY `itemID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20251127161442;

--
-- AUTO_INCREMENT for table `supply_request`
--
ALTER TABLE `supply_request`
  MODIFY `supply_requestID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userid` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `request_form`
--
ALTER TABLE `request_form`
  ADD CONSTRAINT `request_form_approvedbyid_foreign` FOREIGN KEY (`approvedByID`) REFERENCES `user` (`userid`) ON DELETE SET NULL,
  ADD CONSTRAINT `request_form_itemid_foreign` FOREIGN KEY (`itemID`) REFERENCES `supplyitems` (`itemID`) ON DELETE CASCADE,
  ADD CONSTRAINT `request_form_requesterid_foreign` FOREIGN KEY (`requesterID`) REFERENCES `user` (`userid`) ON DELETE CASCADE;

--
-- Constraints for table `supplyitems`
--
ALTER TABLE `supplyitems`
  ADD CONSTRAINT `supplyitems_adminid_foreign` FOREIGN KEY (`adminID`) REFERENCES `user` (`userid`) ON DELETE SET NULL;

--
-- Constraints for table `supply_request`
--
ALTER TABLE `supply_request`
  ADD CONSTRAINT `supply_request_formid_foreign` FOREIGN KEY (`formID`) REFERENCES `request_form` (`formID`) ON DELETE CASCADE,
  ADD CONSTRAINT `supply_request_issuedbyid_foreign` FOREIGN KEY (`issuedByID`) REFERENCES `user` (`userid`) ON DELETE CASCADE,
  ADD CONSTRAINT `supply_request_itemid_foreign` FOREIGN KEY (`itemID`) REFERENCES `supplyitems` (`itemID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
