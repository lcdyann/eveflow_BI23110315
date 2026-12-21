-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2026 at 02:25 PM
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
-- Database: `eveflow_bi23110315`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `organizer` varchar(255) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time NOT NULL,
  `mode` enum('Physical','Online','Hybrid') DEFAULT NULL,
  `registration_close_date` date DEFAULT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `fee` decimal(8,2) NOT NULL DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `poster_path` varchar(100) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `visibility` enum('public','private') NOT NULL DEFAULT 'public'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `event_name`, `description`, `organizer`, `contact_person`, `contact_no`, `category_id`, `venue`, `event_date`, `event_time`, `mode`, `registration_close_date`, `max_participants`, `fee`, `remarks`, `poster_path`, `created_by`, `created_at`, `is_approved`, `visibility`) VALUES
(1, 'Painting', 'Workshop', 'UMS Arts Club', 'Mr Artsy', NULL, 1, 'ASTIF', '2026-10-29', '09:00:00', 'Physical', '2026-10-26', NULL, 0.00, 'Bring your own art supplies', 'art.jpeg', 2, '2025-10-09 17:01:39', 1, 'public'),
(2, 'Badminton', 'Annual Sport UMS', 'UMS Sports Club', 'Mr Michael', '013 3569732', 5, 'Badminton Court UMS', '2026-10-29', '09:00:00', 'Physical', '2026-10-26', NULL, 0.00, 'Bring your own racket', 'badminton.jpeg', 3, '2025-10-09 17:04:28', 1, 'public'),
(3, 'Malam Galau', 'Konsert Malam Galau bersama Live Band', 'UMS Cultural Club', 'Miss Farah', '012 3465798', 4, 'Padang Kawad', '2026-10-30', '09:00:00', 'Physical', '2026-10-27', NULL, 0.00, 'Sempena Festival Cashless', 'konsert.jpeg', 3, '2025-10-09 17:08:30', 1, 'public'),
(4, 'Volleyball', 'Beach Volleyball Activity', 'UMS Volley Club', 'Mr Hinata', '0198765432', 5, 'ODEC Beach', '2025-11-08', '09:00:00', 'Physical', '2025-11-05', NULL, 0.00, 'Wear sports attire', 'volley.jpeg', 2, '2025-10-09 17:15:51', 1, 'public'),
(5, 'Mobile Legend Arena', 'E-sport Competition', 'UMS E-sport Club', 'Mr Sekys', '0145768901', 3, 'DKP 18 & 19', '2026-10-31', '09:00:00', 'Physical', '2025-10-28', 40, 35.00, 'A team has to consist 5 person and switch are not allowed', 'ML.jpeg', 3, '2026-10-13 19:42:11', 1, 'public'),
(27, 'Bina Aplikasi Web Dengan Generative AI', 'Bina Aplikasi Web Dengan Generative AI by HRD Corp Certified TTT Puan Siti Hasna', 'HRD Corp', 'Miss Elly', '+60 132109876', 1, '0', '2026-11-08', '09:00:00', 'Online', '2026-11-05', 300, 30.00, '0', '1767249717_binaapplikasiweb.jpeg', 2, '2026-01-01 06:41:57', 0, 'public');

-- --------------------------------------------------------

--
-- Table structure for table `event_category`
--

CREATE TABLE `event_category` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `categoryName` varchar(100) NOT NULL,
  `categoryDesc` varchar(100) NOT NULL,
  `createDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_category`
--

INSERT INTO `event_category` (`category_id`, `categoryName`, `categoryDesc`, `createDate`) VALUES
(1, 'Workshop', 'F2F/Online course or hands-on as workshop', '2025-10-14 23:08:40'),
(2, 'Seminar', 'F2F/Online seminar, presentation, etc.', '2025-10-14 23:09:33'),
(3, 'Competition', 'Competition event', '2025-10-14 23:09:33'),
(4, 'Festival', 'All festival event', '2025-10-14 23:09:33'),
(5, 'Sport', 'All types of sport events', '2025-10-14 23:09:33'),
(6, 'Course', 'All types of educational course events', '2025-10-14 23:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `event_feedback`
--

CREATE TABLE `event_feedback` (
  `feedback_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `feedback` text NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_feedback`
--

INSERT INTO `event_feedback` (`feedback_id`, `event_id`, `user_id`, `feedback`, `rating`, `created_at`) VALUES
(1, 5, 6, 'make it cheaper', 4, '2026-01-07 22:22:12');

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `registered_at` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `attendance` tinyint(1) DEFAULT 0,
  `attendance_recorded_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Dumping data for table `event_registrations`
--

INSERT INTO `event_registrations` (`id`, `user_id`, `event_id`, `registered_at`, `status`, `attendance`) VALUES
(1, 2, 5, '2026-01-01 15:45:05', 'approved', 0),
(2, 4, 5, '2026-01-01 18:26:49', 'pending', 0),
(3, 3, 4, '2026-01-01 18:33:42', 'approved', 0),
(4, 5, 1, '2026-01-07 09:11:42', 'approved', 0),
(5, 7, 3, '2026-01-07 17:33:40', 'rejected', 0),
(6, 5, 3, '2026-01-07 22:06:32', 'pending', 0),
(7, 6, 5, '2026-01-07 22:19:48', 'approved', 0),
(8, 9, 3, '2026-01-08 08:45:25', 'pending', 0),
(9, 9, 1, '2026-01-08 08:51:12', 'pending', 0),
(10, 6, 2, '2026-01-09 13:43:51', 'pending', 0),
(11, 6, 3, '2026-01-09 13:47:37', 'pending', 0);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `type` enum('event_update','approval','cancellation','reminder','announcement','message') NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `category` enum('Staff','Student','Public') NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','User') NOT NULL DEFAULT 'User',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `category`, `name`, `email`, `phone`, `organization`, `password`, `role`, `created_at`) VALUES
(1, 'Staff', 'admin', 'admin@eveflow.com', '0123456789', NULL, 'admin123', 'Admin', '2025-10-09 15:14:20'),
(2, 'Staff', 'Staff', 'staff@eveflow.com', '+60 183473678', 'UMS Staff', 'staff123', 'User', '2025-12-28 16:06:21'),
(3, 'Staff', 'Staff01', 'staff01@eveflow.com', '+60 123498765', 'UMS Staff', 'staff123', 'User', '2026-01-01 07:33:35'),
(4, 'Staff', 'Staff02', 'staff02@eveflow.com', '+60 12341234', 'UMS Staff', 'staff123', 'Admin', '2026-01-01 10:20:08'),
(5, 'Student', 'Student', 'student@eveflow.com', '+60 12341234', 'UMS Student', 'student123', 'User', '2026-01-07 00:43:09'),
(6, 'Public', 'Public01', 'public01@eveflow.com', '+60 183473678', 'public', 'public123', 'User', '2026-01-07 01:23:21'),
(7, 'Public', 'Public', 'public@eveflow.com', '+60 198675423', 'public', 'public123', 'User', '2026-01-07 07:56:45'),
(8, 'Public', 'Public02', 'public02@eveflow.com', '+60 12341234', 'public', 'public123', 'User', '2026-01-07 14:29:16'),
(9, 'Student', 'Student01', 'student01@eveflow.com', '+60 183473678', 'UMS Student', 'student123', 'User', '2026-01-07 14:35:09'),
(10, 'Student', 'Student02', 'student02@eveflow.com', '+60 183473678', 'UMS Student', 'student123', 'User', '2026-01-07 14:43:46'),
(11, 'Student', 'Student0', 'student03@eveflow.com', '+60 183473678', 'UMS Student', 'student123', 'User', '2026-01-07 14:48:21');

-- --------------------------------------------------------

--
-- Table structure for table `user_event_recommend`
--

CREATE TABLE `user_event_recommend` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `categoryName` varchar(255) DEFAULT NULL,
  `old_event_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `fk_events_createdby` (`created_by`);

--
-- Indexes for table `event_category`
--
ALTER TABLE `event_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `event_feedback`
--
ALTER TABLE `event_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_event` (`user_id`,`event_id`),
  ADD KEY `er_fk_event` (`event_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_event_recommend`
--
ALTER TABLE `user_event_recommend`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`old_event_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `event_category`
--
ALTER TABLE `event_category`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_feedback`
--
ALTER TABLE `event_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user_event_recommend`
--
ALTER TABLE `user_event_recommend`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `event_category` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_events_createdby` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `event_feedback`
--
ALTER TABLE `event_feedback`
  ADD CONSTRAINT `ef_fk_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ef_fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD CONSTRAINT `er_fk_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `er_fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `pr_fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_event_recommend`
--
ALTER TABLE `user_event_recommend`
  ADD CONSTRAINT `fk_uer_event` FOREIGN KEY (`old_event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_uer_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
