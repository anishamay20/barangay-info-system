-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 12:01 PM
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
-- Database: `barangay_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `date_posted` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `date_posted`) VALUES
(1, 'Free Anti-Rabies Vaccination', 'The barangay will conduct a free anti-rabies vaccination for pets on Saturday, 8:00 AM at the Barangay Hall. Bring your pets and valid ID.', '2026-12-07 09:15:16'),
(2, 'Barangay Assembly', 'All residents are invited to attend the quarterly Barangay Assembly on Sunday at 3:00 PM. Topics: budget report and upcoming projects.', '2026-12-07 09:15:16'),
(3, 'Road Repair Advisory', 'Main Street will undergo repair from Monday to Wednesday. Please use alternate routes.', '2026-12-07 09:15:16');

-- --------------------------------------------------------

--
-- Table structure for table `hotlines`
--

CREATE TABLE `hotlines` (
  `id` int(11) NOT NULL,
  `agency` varchar(100) NOT NULL,
  `number` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hotlines`
--

INSERT INTO `hotlines` (`id`, `agency`, `number`, `description`, `created_at`) VALUES
(1, 'Barangay Hall', '(02) 8123-4567', 'Main barangay office', '2026-12-07 09:15:16'),
(2, 'Emergency (PNP)', '911', 'Police emergency hotline', '2026-12-07 09:15:16'),
(3, 'Fire Department', '(02) 8426-0219', 'Bureau of Fire Protection', '2026-12-07 09:15:16'),
(4, 'Red Cross', '143', 'Philippine Red Cross', '2026-12-07 09:15:16'),
(5, 'Barangay Health Center', '(02) 8123-4568', 'Local health services', '2026-12-07 09:15:16');

-- --------------------------------------------------------

--
-- Table structure for table `officials`
--

CREATE TABLE `officials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `officials`
--

INSERT INTO `officials` (`id`, `name`, `position`, `contact`, `created_at`) VALUES
(1, 'Hon. Juan Dela Cruz', 'Barangay Captain', '09171234567', '2026-12-07 09:15:16'),
(2, 'Hon. Maria Santos', 'Barangay Kagawad', '09171234568', '2026-12-07 09:15:16'),
(3, 'Hon. Pedro Reyes', 'Barangay Kagawad', '09171234569', '2026-12-07 09:15:16'),
(4, 'Ana Lopez', 'Barangay Secretary', '09171234570', '2026-12-07 09:15:16'),
(5, 'Mark Villanueva', 'Barangay Treasurer', '09171234571', '2026-12-07 09:15:16');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `requirements` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `requirements`, `created_at`) VALUES
(1, 'Barangay Clearance', 'Official clearance issued by the barangay for employment, business, or other legal purposes.', 'Valid ID, Cedula, 1x1 ID picture', '2026-12-07 09:15:16'),
(2, 'Certificate of Residency', 'Proof that a person is a resident of the barangay.', 'Valid ID, Proof of billing', '2026-12-07 09:15:16'),
(3, 'Business Permit', 'Permit required to operate a business within the barangay.', 'DTI Registration, Lease contract, Valid ID', '2026-12-07 09:15:16'),
(4, 'Indigency Certificate', 'Certificate issued to indigent residents for medical or financial assistance.', 'Valid ID, Barangay certificate', '2026-12-07 09:15:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('resident','admin') DEFAULT 'resident',
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `username`, `password`, `role`, `address`, `contact`, `created_at`) VALUES
(1, 'Barangay Admin', 'admin@barangay.gov.ph', 'admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdB2vJ0m1HqE8FvGe', 'admin', NULL, NULL, '2026-12-07 09:15:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotlines`
--
ALTER TABLE `hotlines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `officials`
--
ALTER TABLE `officials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hotlines`
--
ALTER TABLE `hotlines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `officials`
--
ALTER TABLE `officials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
