-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 09, 2025 at 04:01 PM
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
-- Database: `san_rafael_cave_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `booking_reference` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `expedition_id` int(11) NOT NULL,
  `tour_guide_id` int(11) DEFAULT NULL,
  `tour_date` date NOT NULL,
  `person1_name` varchar(100) NOT NULL,
  `person2_name` varchar(100) DEFAULT NULL,
  `person3_name` varchar(100) DEFAULT NULL,
  `contact_email` varchar(100) NOT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `payment_proof` varchar(500) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `booking_status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `special_requests` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `booking_reference`, `user_id`, `expedition_id`, `tour_guide_id`, `tour_date`, `person1_name`, `person2_name`, `person3_name`, `contact_email`, `contact_phone`, `payment_proof`, `total_amount`, `booking_status`, `special_requests`, `created_at`, `updated_at`) VALUES
(1, 'SRC-202509-0001', 13, 1, NULL, '2025-09-15', 'Josh McDowell', 'Josh', 'Dowell', 'joshmcdowelltrapal@gmail.com', NULL, 'uploads/payment_proofs/payment_68c02c64e36bc_1757424740.jpg', 405.00, 'confirmed', NULL, '2025-09-09 13:32:20', '2025-09-09 13:49:49');

-- --------------------------------------------------------

--
-- Table structure for table `cave_explorations`
--

CREATE TABLE `cave_explorations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cave_explorations`
--

INSERT INTO `cave_explorations` (`id`, `name`, `price`, `image`, `created_at`, `updated_at`) VALUES
(1, '[Basic Cave Explorations]', 0.00, '[value-4]', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `purpose` enum('signup','login','password_reset') NOT NULL DEFAULT 'signup',
  `expires_at` datetime NOT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tour_guides`
--

CREATE TABLE `tour_guides` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','tour_guide','admin') NOT NULL DEFAULT 'customer',
  `profile_picture` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `username`, `password`, `role`, `profile_picture`, `created_at`, `updated_at`) VALUES
(1, 'Test Customer', 'customer@test.com', NULL, '$2y$10$b.UhMKM2x.Ud/MTaOaPmouq3fbSUmkFSVnNX9kdI5IezbzuX5eSUW', 'customer', NULL, '2025-09-09 12:52:00', '2025-09-09 12:52:00'),
(5, 'Josh McDowell Trapal', 'student.joshmcdowelltrapal@gmail.com', NULL, '$2y$10$kZTjrs/q7Y59Lawr6mJIRuRcaLwBJpsLe.Wwt/Qfyt51AEHK7sdCe', 'customer', NULL, '2025-09-09 13:14:33', '2025-09-09 13:14:33'),
(6, 'AJ Nicole Salamente', 'ajsalamente@gmail.com', NULL, '$2y$10$QBY2mkgc.tquLbTpqefFzuvE4WmsS7u6um1u7fOeOK6.EMxgoEYJe', 'customer', NULL, '2025-09-09 13:16:37', '2025-09-09 13:16:37'),
(7, 'AJ Nicole Salamente', 'ajsalamenwqerte@gmail.com', NULL, '$2y$10$KNHEx1PQQc7yQeNp1po76.It41bbXvicc3vWzSRvhHRTqceA8rQqC', 'customer', NULL, '2025-09-09 13:17:35', '2025-09-09 13:17:35'),
(8, 'Anica', 'anicasalamente@gmail.com', NULL, '$2y$10$z97lLdOP4bkff9nvq4MNxeTeyE5r2.hTP/uG9rk1tbQHhnBb2kSlG', 'customer', NULL, '2025-09-09 13:21:16', '2025-09-09 13:21:16'),
(9, 'Josh McDowell Trapal', 'joshmcdowelltrapal@gmail.com', NULL, '$2y$10$ceZ3j4F83KumopKsSqDPnOk4X9QwgDT9aHww8A7.eMB7j34y0JoKa', 'customer', '../uploads/profiles/profile_9_1757425062.jpg', '2025-09-09 13:21:54', '2025-09-09 13:37:42'),
(10, 'test', 'test@test.com', NULL, '$2y$10$v0MDevHBM6OcJPbDLlm4neVFFfxawRC3nvopm03Pxr7XFeE.hoWZm', 'customer', NULL, '2025-09-09 13:23:38', '2025-09-09 13:23:38'),
(11, 'test', 'test@gmail.com', NULL, '$2y$10$qWKbnxowXjP.G4cJ6/m5/.9KhgvTqJ1Uh7R8v7nmyMSs35fRsBts2', 'customer', NULL, '2025-09-09 13:28:30', '2025-09-09 13:28:30'),
(12, 'testign1', 'qweioruwe@gmail.com', NULL, '$2y$10$leo9GRdUNv6T/smgwGVsLu4We3j/ISIRlFlv.D8hBV2VkhiyTBPoW', 'customer', NULL, '2025-09-09 13:29:20', '2025-09-09 13:29:20'),
(13, 'qwrqw', 'cr3@gmail.com', NULL, '$2y$10$YOa618S.FrCXcVG15zDKde48BVs7kjtlDjBYwjkiHo5c234cuyXVG', 'customer', NULL, '2025-09-09 13:30:08', '2025-09-09 13:30:08'),
(14, 'System Administrator', 'admin@sanrafaelcave.com', NULL, '$2y$10$zHO3EqhEMwtil9wGnBrHYeLmOsncy.mZliMUwUyhVHNOU/f2Dm8qy', 'admin', NULL, '2025-09-09 13:42:25', '2025-09-09 13:42:25'),
(15, 'Tour Guide', 'tourguide@sanrafaelcave.com', 'tourguide', '$2y$10$EFDZhwmxQV7ULuKdSAsl5efPfCocquwX4ZN33exTu5bVW12V27LAm', 'tour_guide', NULL, '2025-09-09 14:00:22', '2025-09-09 14:00:22');

-- --------------------------------------------------------

--
-- Table structure for table `user_sessions`
--

CREATE TABLE `user_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_sessions`
--

INSERT INTO `user_sessions` (`id`, `user_id`, `session_token`, `expires_at`, `created_at`) VALUES
(1, 5, 'fe15290ab038a7dd10c18ff5c0d195adb280b479e9c4f40c10f8026e0b3f111a', '2025-10-09 15:25:09', '2025-09-09 13:25:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD KEY `expedition_id` (`expedition_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bookings_tour_guide_fk` (`tour_guide_id`);

--
-- Indexes for table `cave_explorations`
--
ALTER TABLE `cave_explorations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `expires_at` (`expires_at`);

--
-- Indexes for table `tour_guides`
--
ALTER TABLE `tour_guides`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cave_explorations`
--
ALTER TABLE `cave_explorations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tour_guides`
--
ALTER TABLE `tour_guides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_sessions`
--
ALTER TABLE `user_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`expedition_id`) REFERENCES `cave_explorations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `bookings_tour_guide_fk` FOREIGN KEY (`tour_guide_id`) REFERENCES `tour_guides` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tour_guides`
--
ALTER TABLE `tour_guides`
  ADD CONSTRAINT `tour_guides_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_sessions`
--
ALTER TABLE `user_sessions`
  ADD CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
