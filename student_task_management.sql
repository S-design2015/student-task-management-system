-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2026 at 06:23 PM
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
-- Database: `student_task_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'Admin', '$2y$10$UyMs2LFk8MWJLetiCIkj3e5ZgJSKNYjwRhjPOl0VDpPBU7hRxAsei');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `email`, `created_at`) VALUES
(1, 'John Doe', 'john@gmail.com', '2026-09-17 11:10:21'),
(3, 'Virat Kohli', 'virat@gmail.com', '2026-09-17 11:16:48'),
(14, 'Varun Singh', 'varun@gmail.com', '2026-09-17 13:43:02'),
(15, 'Bobby Doe', 'bobby@gmail.com', '2026-09-17 13:43:02'),
(16, 'Alice Johnson', 'alice@gmail.com', '2026-09-17 13:43:02'),
(17, 'Bob Smith', 'bob@gmail.com', '2026-09-17 13:43:02'),
(18, 'Charlie Brown', 'charlie@gmail.com', '2026-09-17 13:43:02');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date NOT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `student_id`, `title`, `description`, `due_date`, `status`, `created_at`) VALUES
(35, 1, 'Math Homework', 'Complete algebra exercises from chapter 3', '2026-09-20', 'Pending', '2026-09-17 13:48:43'),
(36, 3, 'Science Project', 'Prepare a model of the solar system', '2026-09-22', 'In Progress', '2026-09-17 13:48:43'),
(37, 14, 'English Essay', 'Write an essay on climate change', '2026-09-25', 'Completed', '2026-09-17 13:48:43'),
(38, 15, 'History Assignment', 'Research World War II events', '2026-09-21', 'Pending', '2026-09-17 13:48:43'),
(39, 16, 'Computer Lab', 'Build a simple PHP CRUD app', '2026-09-23', 'In Progress', '2026-09-17 13:48:43'),
(40, 17, 'Sports Practice', 'Attend football training at 5 PM', '2026-09-24', 'Pending', '2026-09-17 13:48:43'),
(41, 18, 'Art Project', 'Create a painting on nature theme', '2026-09-26', 'Completed', '2026-09-17 13:48:43'),
(42, 1, 'Music Class', 'Practice guitar chords', '2026-09-27', 'Pending', '2026-09-17 13:48:43'),
(43, 3, 'Group Discussion', 'Prepare notes for debate competition', '2026-09-28', 'In Progress', '2026-09-17 13:48:43'),
(44, 14, 'Final Exam Prep', 'Revise all subjects for upcoming exams', '2026-09-29', 'Pending', '2026-09-17 13:48:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tasks_student` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `fk_tasks_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
