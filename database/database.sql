-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 22, 2026 at 04:31 PM
-- Server version: 5.7.44
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test_eannovate`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@mail.com', '$2y$10$x9JanZabk69.KgdIkjhDr.0afduhWD1t8QvrHkxMBwsgubXkJKRa2', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `major` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`id`, `name`, `major`, `created_date`, `modified_date`) VALUES
(1, 'XII-MM-1', 'Multimedia', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(2, 'XI-RPL-1', 'Software Engineering', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(3, 'XI-TKJ-2', 'Network', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(4, 'XI-RPL-1', 'Multimedia', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(5, 'XI-RPL-1', 'Network', '2026-02-22 16:23:32', '2026-02-22 16:23:32');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2026_02_19_074011_create_admin_table', 1),
(5, '2026_02_19_212153_student', 1),
(6, '2026_02_19_212545_class_table', 1),
(7, '2026_02_19_212600_student_class_table', 1),
(8, '2026_02_22_142805_add_api_token_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` int(11) NOT NULL,
  `phone_number` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture` text COLLATE utf8mb4_unicode_ci,
  `created_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `username`, `email`, `age`, `phone_number`, `picture`, `created_date`, `modified_date`) VALUES
(1, 'mitchell.quinton', 'stehr.claudine@example.org', 17, '085837939336', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(2, 'federico54', 'glenda79@example.com', 19, '089051604734', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(3, 'xjast', 'buckridge.caroline@example.org', 19, '080773606519', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(4, 'spencer.tyson', 'jermain22@example.org', 18, '081642598274', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(5, 'jrutherford', 'haleigh.kozey@example.com', 17, '084727485057', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(6, 'quentin18', 'wiza.wava@example.org', 17, '088068883588', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(7, 'cleve79', 'rohan.xander@example.org', 20, '086915343917', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(8, 'rmann', 'bahringer.lurline@example.net', 15, '082406122127', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(9, 'bernhard.hettie', 'shayne59@example.com', 15, '081763671359', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(10, 'gmills', 'bailee15@example.com', 17, '080049568846', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(11, 'crystal83', 'ritchie.lee@example.net', 20, '082662365139', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(12, 'lisa.yost', 'wschultz@example.com', 19, '089205378709', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(13, 'kobe50', 'kub.richmond@example.com', 20, '083231640741', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(14, 'adibbert', 'smosciski@example.com', 15, '081597420594', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(15, 'parisian.ephraim', 'nfadel@example.com', 18, '087773203156', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(16, 'kenyatta.rolfson', 'enolan@example.org', 20, '080239243608', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(17, 'leta78', 'greg76@example.org', 17, '080911970799', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(18, 'jalen.lowe', 'kilback.devonte@example.net', 18, '081835878579', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(19, 'jbecker', 'wilfred.simonis@example.org', 17, '082856658696', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32'),
(20, 'nicolas.lurline', 'mkrajcik@example.org', 19, '083269033303', 'default.png', '2026-02-22 16:23:32', '2026-02-22 16:23:32');

-- --------------------------------------------------------

--
-- Table structure for table `student_class`
--

CREATE TABLE `student_class` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `major` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_class`
--

INSERT INTO `student_class` (`id`, `student_id`, `class_id`, `major`, `created_date`, `modified_date`) VALUES
(1, 1, 1, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(2, 2, 5, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(3, 3, 1, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(4, 4, 1, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(5, 5, 4, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(6, 6, 4, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(7, 7, 2, 'Software Engineering', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(8, 8, 3, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(9, 9, 5, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(10, 10, 2, 'Software Engineering', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(11, 11, 5, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(12, 12, 1, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(13, 13, 3, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(14, 14, 1, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(15, 15, 3, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(16, 16, 4, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(17, 17, 3, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(18, 18, 3, 'Network', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(19, 19, 1, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32'),
(20, 20, 1, 'Multimedia', '2026-02-22 09:23:32', '2026-02-22 09:23:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `api_token` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `api_token`) VALUES
(1, 'admin', 'admin@email.com', NULL, '$2y$10$asvHBYUK1PmCvuRy1JSN6OKDIvii.fAzkdBARRVSXY5EyeY4nQMQ2', NULL, '2026-02-22 09:23:32', '2026-02-22 09:23:32', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_username_unique` (`username`),
  ADD UNIQUE KEY `admin_email_unique` (`email`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_username_unique` (`username`),
  ADD UNIQUE KEY `student_email_unique` (`email`);

--
-- Indexes for table `student_class`
--
ALTER TABLE `student_class`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_class_student_id_foreign` (`student_id`),
  ADD KEY `student_class_class_id_foreign` (`class_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_api_token_unique` (`api_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `student_class`
--
ALTER TABLE `student_class`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `student_class`
--
ALTER TABLE `student_class`
  ADD CONSTRAINT `student_class_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `class` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_class_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
