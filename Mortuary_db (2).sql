-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 01:48 PM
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
-- Database: `mortuary_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` int(11) NOT NULL,
  `tag_id` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `timestamp` datetime DEFAULT NULL,
  `details` text DEFAULT NULL,
  `resolved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `message` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `tag_id`, `type`, `timestamp`, `details`, `resolved`, `created_at`, `message`) VALUES
(1, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:38:15', 'Temperature:  at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(2, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:40:17', 'Temperature:  at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(3, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:41:16', 'Temperature:{ } at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(4, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:41:17', 'Temperature:{ } at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(5, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:41:17', 'Temperature:{ } at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(6, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:41:17', 'Temperature:{ } at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(7, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:41:18', 'Temperature:{ } at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(8, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:41:21', 'Temperature:{ } at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(9, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:42:45', 'Temperature:{ 10}°C at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(10, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 12:45:19', 'Temperature:{ 10}°C at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(11, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 13:05:00', 'Temperature:{ 12}°C at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(12, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 14:22:10', 'Temperature:{ 9}°C at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(13, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 14:22:23', 'Temperature:{ 10}°C at FRIDGE-1', 0, '2025-11-03 14:07:46', ''),
(14, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 15:10:26', 'Temperature:{ 12}°C at FRIDGE-1', 0, '2025-11-03 14:10:26', ''),
(15, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 15:46:26', 'Temperature:{ 12}°C at FRIDGE-1', 0, '2025-11-03 14:46:26', ''),
(16, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 15:53:38', 'Temperature:{ 12}°C at FRIDGE-1', 0, '2025-11-03 14:53:38', ''),
(17, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 15:54:52', 'Temperature:{ 9}°C at FRIDGE-1', 0, '2025-11-03 14:54:52', ''),
(18, 'TAG-1001', 'TEMP_BREACH', '2025-11-03 16:06:10', 'Temperature:{ 11}°C at FRIDGE-1', 0, '2025-11-03 15:06:10', ''),
(19, 'TAG-1001', 'TEMP_BREACH', '2025-11-02 01:35:13', 'Temperature:{ 10}°C at FRIDGE-1', 0, '2025-11-02 00:35:13', ''),
(20, 'TAG-1001', 'TEMP_BREACH', '2025-11-04 06:42:25', 'Temperature:{ 11}°C at FRIDGE-1', 0, '2025-11-04 05:42:25', ''),
(21, 'TAG-1001', 'TEMP_BREACH', '2025-11-04 12:31:56', 'Temperature:{ 9}°C at FRIDGE-1', 0, '2025-11-04 11:31:56', '');

-- --------------------------------------------------------

--
-- Table structure for table `corpses`
--

CREATE TABLE `corpses` (
  `id` int(11) NOT NULL,
  `rfid_code` varchar(200) NOT NULL,
  `name` varchar(100) DEFAULT 'Unknown',
  `gender` enum('Male','Female','Unknown') DEFAULT 'Unknown',
  `date_received` date NOT NULL,
  `location` varchar(100) NOT NULL,
  `status` enum('Stored','Released','Transferred') DEFAULT 'Stored',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rfid_tag` varchar(255) DEFAULT NULL,
  `max_storage_days` int(11) DEFAULT 7,
  `last_location` varchar(100) DEFAULT '',
  `temperature` float DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `corpses`
--

INSERT INTO `corpses` (`id`, `rfid_code`, `name`, `gender`, `date_received`, `location`, `status`, `created_at`, `rfid_tag`, `max_storage_days`, `last_location`, `temperature`) VALUES
(1, 'RFIDB9B609A71AA4', 'Beatrice', 'Female', '2024-07-12', '10', 'Released', '2025-10-06 10:24:25', 'RFIDB9B609A71AA4', 7, '10', 5),
(6, 'RFID7377B0AC1F10', 'Kei', 'Male', '2023-10-12', '11', 'Stored', '2025-11-01 11:58:25', 'RFID7377B0AC1F10', 7, '11', 5),
(7, 'RFIDD414C6A9311D', 'Lona', 'Female', '2024-02-11', '7', 'Stored', '2025-11-01 12:49:37', 'RFIDD414C6A9311D', 7, '7', 5),
(8, 'RFID01B01C1CB906', 'Kim', 'Male', '2024-04-07', '1', 'Stored', '2025-11-01 13:53:40', 'RFID01B01C1CB906', 7, '1', 5),
(9, 'RFIDD16773E5CD9B', 'mkuu', 'Male', '2023-10-10', '12', 'Stored', '2025-11-04 05:45:37', 'RFIDD16773E5CD9B', 7, '', 5);

-- --------------------------------------------------------

--
-- Table structure for table `deceased`
--

CREATE TABLE `deceased` (
  `id` int(11) NOT NULL,
  `tag_id` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `cause_of_death` varchar(255) DEFAULT NULL,
  `next_of_kin` varchar(100) DEFAULT NULL,
  `regulatory_info` text DEFAULT NULL,
  `allowed_locations` text DEFAULT NULL,
  `storage_start` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_addr` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `next_of_kin`
--

CREATE TABLE `next_of_kin` (
  `id` int(11) NOT NULL,
  `corpse_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `contact` varchar(100) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `next_of_kin`
--

INSERT INTO `next_of_kin` (`id`, `corpse_id`, `name`, `full_name`, `relationship`, `contact`, `phone_number`, `address`) VALUES
(1, 1, 'patrick', '', 'husband', '07222222', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `status` enum('Unread','Read') DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `message`, `status`, `created_at`, `date_created`) VALUES
(1, 'hello', 'Unread', '2025-10-19 12:16:03', '2025-10-19 15:16:03');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `read_events`
--

CREATE TABLE `read_events` (
  `id` int(11) NOT NULL,
  `tag_id` varchar(50) DEFAULT NULL,
  `timestamp` datetime DEFAULT NULL,
  `location` varchar(50) DEFAULT NULL,
  `temperature` float DEFAULT NULL,
  `battery` int(11) DEFAULT NULL,
  `event_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `read_events`
--

INSERT INTO `read_events` (`id`, `tag_id`, `timestamp`, `location`, `temperature`, `battery`, `event_type`) VALUES
(1, 'TAG-1001', '2025-11-03 12:38:15', 'FRIDGE-1', 10, 46, 'READ'),
(2, 'TAG-1001', '2025-11-03 12:40:17', 'FRIDGE-1', 10, 35, 'READ'),
(3, 'TAG-1001', '2025-11-03 12:41:16', 'FRIDGE-1', 10, 88, 'READ'),
(4, 'TAG-1001', '2025-11-03 12:41:17', 'FRIDGE-1', 10, 98, 'READ'),
(5, 'TAG-1001', '2025-11-03 12:41:17', 'FRIDGE-1', 10, 34, 'READ'),
(6, 'TAG-1001', '2025-11-03 12:41:17', 'FRIDGE-1', 10, 78, 'READ'),
(7, 'TAG-1001', '2025-11-03 12:41:18', 'FRIDGE-1', 10, 36, 'READ'),
(8, 'TAG-1001', '2025-11-03 12:41:21', 'FRIDGE-1', 10, 21, 'READ'),
(9, 'TAG-1001', '2025-11-03 12:42:45', 'FRIDGE-1', 10, 41, 'READ'),
(10, 'TAG-1001', '2025-11-03 12:45:19', 'FRIDGE-1', 10, 52, 'READ'),
(11, 'TAG-1001', '2025-11-03 13:05:00', 'FRIDGE-1', 12, 69, 'READ'),
(12, 'TAG-1001', '2025-11-03 14:22:10', 'FRIDGE-1', 9, 31, 'READ'),
(13, 'TAG-1001', '2025-11-03 14:22:19', 'FRIDGE-1', 6, 35, 'READ'),
(14, 'TAG-1001', '2025-11-03 14:22:23', 'FRIDGE-1', 10, 72, 'READ'),
(15, 'TAG-1001', '2025-11-03 14:47:58', 'FRIDGE-1', 6, 50, 'READ'),
(16, 'TAG-1001', '2025-11-03 15:04:49', 'FRIDGE-1', 3, 30, 'READ'),
(17, 'TAG-1001', '2025-11-03 15:10:26', 'FRIDGE-1', 12, 61, 'READ'),
(18, 'TAG-1001', '2025-11-03 15:20:36', 'FRIDGE-1', 3, 60, 'READ'),
(19, 'TAG-1001', '2025-11-03 15:36:05', 'FRIDGE-1', 6, 54, 'READ'),
(20, 'TAG-1001', '2025-11-03 15:46:26', 'FRIDGE-1', 12, 38, 'READ'),
(21, 'TAG-1001', '2025-11-03 15:51:00', 'FRIDGE-1', 3, 60, 'READ'),
(22, 'TAG-1001', '2025-11-03 15:53:38', 'FRIDGE-1', 12, 71, 'READ'),
(23, 'TAG-1001', '2025-11-03 15:54:52', 'FRIDGE-1', 9, 87, 'READ'),
(24, 'TAG-1001', '2025-11-03 16:06:10', 'FRIDGE-1', 11, 74, 'READ'),
(25, 'TAG-1001', '2025-11-03 16:07:33', 'FRIDGE-1', 3, 86, 'READ'),
(26, 'TAG-1001', '2025-11-02 01:35:13', 'FRIDGE-1', 10, 50, 'READ'),
(27, 'TAG-1001', '2025-11-04 06:42:25', 'FRIDGE-1', 11, 68, 'READ'),
(28, 'TAG-1001', '2025-11-04 07:18:49', 'FRIDGE-1', 7, 33, 'READ'),
(29, 'TAG-1001', '2025-11-04 07:54:13', 'FRIDGE-1', 7, 93, 'READ'),
(30, 'TAG-1001', '2025-11-04 12:31:56', 'FRIDGE-1', 9, 55, 'READ');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','user') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(100) DEFAULT NULL,
  `theme` enum('dark','light') NOT NULL DEFAULT 'dark',
  `notifications_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `corpse_id` int(11) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`, `email`, `theme`, `notifications_enabled`, `corpse_id`, `reset_token`, `reset_expires`) VALUES
(3, 'admin', '$2y$10$E1WRBkPdoIdMpB2kXc3EHOkX4/ynmM2SZyh35pTWTM05eURLlgpBO', 'admin', '2025-10-01 09:59:21', 'admin@gmil.com', 'dark', 1, NULL, NULL, NULL),
(4, 'admin2', '$2y$10$Csmg92f4o.d/QxbSupZuO.r1TBWbvlWuczAknxMyFQ7lurY6G8Y.i', 'admin', '2025-10-06 08:56:54', NULL, 'dark', 1, NULL, NULL, NULL),
(5, 'staff', '$2y$10$cLf40cW12dTDUpgdlhMH5u1zgkd0MMmo/jKKrFb04TVlCLumVrJx.', 'staff', '2025-10-27 15:29:23', NULL, 'dark', 1, NULL, NULL, NULL),
(6, 'RFID5677', '$2y$10$M6c6VUs6qkq0Y4IXwXb6.eXcEw0m7j6z4rVdHgZqQw9f5bCqu7MP6', 'user', '2025-11-01 09:17:07', NULL, 'dark', 1, 1, NULL, NULL),
(7, 'RFIDD414C6A9311D', '$2y$10$hI8f2EMfsAlUWz/GtisL6uO1qYs0SQ3LdcZJxw/IbzN8VWIozxEdC', 'user', '2025-11-01 12:49:37', NULL, 'dark', 1, NULL, NULL, NULL),
(8, 'RFID01B01C1CB906', '$2y$10$Qr97N/nNihEDX9E2y3tyx.JLD.cgB0doT.CcNjYZHHqKWLT47ZkWa', 'user', '2025-11-01 13:53:40', NULL, 'dark', 1, NULL, NULL, NULL),
(9, 'RFIDD16773E5CD9B', '$2y$10$1akwQC.YBRywgzsg3WbwQOgqnMLi2ETms827C1DahJFL8K8vN/MS.', '', '2025-11-04 05:45:37', NULL, 'dark', 1, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `corpses`
--
ALTER TABLE `corpses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rfid_code` (`rfid_code`),
  ADD UNIQUE KEY `rfid_code_2` (`rfid_code`);

--
-- Indexes for table `deceased`
--
ALTER TABLE `deceased`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tag_id` (`tag_id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `next_of_kin`
--
ALTER TABLE `next_of_kin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `corpse_id` (`corpse_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `read_events`
--
ALTER TABLE `read_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_user_corpse` (`corpse_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `corpses`
--
ALTER TABLE `corpses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `deceased`
--
ALTER TABLE `deceased`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `next_of_kin`
--
ALTER TABLE `next_of_kin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `read_events`
--
ALTER TABLE `read_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `next_of_kin`
--
ALTER TABLE `next_of_kin`
  ADD CONSTRAINT `next_of_kin_ibfk_1` FOREIGN KEY (`corpse_id`) REFERENCES `corpses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_corpse` FOREIGN KEY (`corpse_id`) REFERENCES `corpses` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
