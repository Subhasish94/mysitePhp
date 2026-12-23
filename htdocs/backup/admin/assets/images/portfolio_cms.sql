-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2025 at 04:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portfolio_cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `fields`
--

CREATE TABLE `fields` (
  `id` int(10) UNSIGNED NOT NULL,
  `section_id` int(10) UNSIGNED NOT NULL,
  `field_type` varchar(50) NOT NULL,
  `field_name` varchar(100) NOT NULL,
  `field_value` text DEFAULT NULL,
  `is_required` tinyint(1) DEFAULT 0,
  `validation_rules` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fields`
--

INSERT INTO `fields` (`id`, `section_id`, `field_type`, `field_name`, `field_value`, `is_required`, `validation_rules`) VALUES
(1, 1, 'RichText', 'new field', '<p>hj bj h h v h</p><h2>nkjnkllbh</h2>', 0, NULL),
(2, 1, 'Text', 'new top', '<p>jhb j hg jh&nbsp;</p>', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `template` varchar(100) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `page_status` tinyint(5) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `template`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`, `status`, `page_status`) VALUES
(1, 'home', 'home', NULL, 'home Meta Title', 'Meta Title Meta Tdes', 'home Meta key', '2025-12-16 17:31:50', '2025-12-16 21:19:23', 'published', 1),
(2, 'about', 'about', NULL, 'nihbhub', 'buhbhubv', 'uvvgv', '2025-12-17 00:13:01', '2025-12-17 00:13:01', 'draft', 1);

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(10) UNSIGNED NOT NULL,
  `url_path` varchar(255) NOT NULL,
  `page_id` int(10) UNSIGNED NOT NULL,
  `method` varchar(20) DEFAULT 'GET',
  `middleware` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_id` int(10) UNSIGNED NOT NULL,
  `section_type` varchar(100) NOT NULL,
  `position` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `settings` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `page_id`, `section_type`, `position`, `created_at`, `updated_at`, `settings`) VALUES
(1, 1, 'Hero', 3, '2025-12-16 22:19:55', '2025-12-16 22:19:55', '[{\\\"name\\\":\\\"heading\\\",\\\"type\\\":\\\"text\\\",\\\"value\\\":\\\"\\\"},{\\\"name\\\":\\\"heading\\\",\\\"type\\\":\\\"text\\\",\\\"value\\\":\\\"\\\"}]'),
(2, 1, 'Gallery', 1, '2025-12-16 22:25:00', '2025-12-16 22:25:00', '[]'),
(3, 2, 'Hero', 1, '2025-12-17 00:13:37', '2025-12-17 00:13:37', '[]'),
(4, 2, 'ContentImageRight', 1, '2025-12-17 00:47:09', '2025-12-17 00:47:09', '[]'),
(5, 1, 'Gallery', 5, '2025-12-18 15:14:08', '2025-12-18 15:14:08', '[]');

-- --------------------------------------------------------

--
-- Table structure for table `userpermission`
--

CREATE TABLE `userpermission` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_role` varchar(255) NOT NULL,
  `permission` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userpermission`
--

INSERT INTO `userpermission` (`id`, `user_role`, `permission`, `created_at`) VALUES
(1, 'aaaaa', '[\"aaaaa\"]', '2025-12-11 19:22:03'),
(3, 'aasas_ssad', '[\"aaaaa\",\"bbbbbb\",\"ddd\"]', '2025-12-11 21:15:52'),
(52, 'super_admin', '[\"aaaaa\",\"/bbbbb\"]', '2025-12-11 19:38:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `usermobile` varchar(20) DEFAULT NULL,
  `useremail` varchar(255) DEFAULT NULL,
  `userpassword` varchar(255) NOT NULL,
  `role_id` varchar(100) DEFAULT NULL,
  `userblock` tinyint(1) DEFAULT 0,
  `userphoto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `usermobile`, `useremail`, `userpassword`, `role_id`, `userblock`, `userphoto`, `created_at`) VALUES
(1, 'subhasish', 'User Phone Number', 'User Email Address', '$2y$10$WK.0xlNc0Eu.6.nRvHo0Fe21TyNwmU1UIPTujk/g5BHvNF4CsKDPS', '1', 0, '1766141605_FB_IMG_1694788291090.jpg', '2025-12-19 10:49:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fields`
--
ALTER TABLE `fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `userpermission`
--
ALTER TABLE `userpermission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_role` (`user_role`),
  ADD KEY `idx_permission` (`permission`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `useremail` (`useremail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fields`
--
ALTER TABLE `fields`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `userpermission`
--
ALTER TABLE `userpermission`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fields`
--
ALTER TABLE `fields`
  ADD CONSTRAINT `fields_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `routes`
--
ALTER TABLE `routes`
  ADD CONSTRAINT `routes_ibfk_1` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`);

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_ibfk_1` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
