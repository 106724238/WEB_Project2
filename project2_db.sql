-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 03:31 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `project2_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `project2_db`;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project2_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `member_id` int(10) UNSIGNED NOT NULL,
  `student_id` varchar(15) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `project1_contribution` text NOT NULL,
  `project2_contribution` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`member_id`, `student_id`, `full_name`, `project1_contribution`, `project2_contribution`) VALUES
(1, '106234601', 'Vũ Nhật Minh\r\n', 'Wrote index page.', 'PHP includes and settings.'),
(2, '106724238', 'Phùng Vương Nguyệt Linh', 'Wrote apply page.', 'EOI table and process_eoi.php, about.php, apply.php'),
(3, '106722083', 'Nguyễn Duy Bảo Minh', 'Wrote enhancements page.', 'manage.php and login.'),
(4, '105545344', 'Lê Sỹ An', 'Wrote jobs and about pages.', 'jobs.php, search.');

-- --------------------------------------------------------

--
-- Table structure for table `eoi`
--

CREATE TABLE `eoi` (
  `EOInumber` int(10) UNSIGNED NOT NULL,
  `job_ref` varchar(5) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `street` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `state` enum('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `skills` set('HTML','CSS','JavaScript','Python') DEFAULT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoi`
--

INSERT INTO `eoi` (`EOInumber`, `job_ref`, `first_name`, `last_name`, `dob`, `gender`, `street`, `suburb`, `state`, `postcode`, `email`, `phone`, `skills`, `other_skills`, `status`) VALUES
(1, 'EDU01', 'Linh', 'Phung', '2008-04-09', 'Female', 'Dinh Cong', 'Hoang Mai', 'TAS', '0994', 'linh10@gmail.com', '0915792283', 'CSS,JavaScript', '', 'New');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `job_ref` varchar(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `salary_range` varchar(50) NOT NULL,
  `reports_to` varchar(100) NOT NULL,
  `responsibilities` text NOT NULL,
  `essential_quals` text NOT NULL,
  `preferable_quals` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`job_ref`, `title`, `description`, `salary_range`, `reports_to`, `responsibilities`, `essential_quals`, `preferable_quals`) VALUES
('EDU01', 'Junior Web Developer', 'Help build and improve EdTech online education platforms.', '$60,000 - $75,000', 'Head of Technology', 'Develop website features; make pages responsive; work with designers.', 'Basic HTML and CSS', 'JavaScript or PHP'),
('EDU02', 'Learning Content Assistant', 'Prepare clear learning materials for online courses.', '$55,000 - $65,000', 'Head of Education', 'Organise lesson content; check accuracy; work with educators.', 'Strong writing skills', 'Education background'),
('EDU03', 'Digital Marketing Specialist', 'Promote EdTech learning tools and services.', '$60,000 - $75,000', 'Head of Marketing', 'Prepare campaigns; manage social media; review results.', 'Interest in digital marketing', 'Analytics experience'),
('EDU04', 'Education Account Executive', 'Build relationships with schools and organisations.', '$65,000 - $80,000', 'Head of Sales', 'Talk with customers; explain products; keep follow-up notes.', 'Communication skills', 'Sales experience'),
('EDU05', 'HR Coordinator', 'Support the people and processes of the team.', '$55,000 - $70,000', 'Head of HR', 'Organise interviews; maintain records; assist with onboarding.', 'Organisation skills', 'HR certificate'),
('EDU06', 'Financial Analyst', 'Help EdTech understand and plan its finances.', '$65,000 - $80,000', 'Head of Finance', 'Review financial data; prepare reports; check accuracy.', 'Numeracy skills', 'Accounting degree'),
('EDU07', 'Student Support Agent', 'Help students use the learning platform.', '$50,000 - $60,000', 'Head of Support', 'Answer questions; solve platform issues; escalate problems.', 'Patient communication', 'Customer service experience'),
('EDU08', 'Education Platform Coordinator', 'Coordinate daily work of the learning platform.', '$60,000 - $72,000', 'Head of Operations', 'Coordinate updates; share progress; check tasks.', 'Time-management skills', 'Project coordination'),
('EDU09', 'Learning Experience Researcher', 'Study how people use online learning tools.', '$65,000 - $80,000', 'Head of Research', 'Gather feedback; find patterns; share ideas.', 'Analysis skills', 'Research experience'),
('EDU10', 'UI/UX Designer', 'Design clear experiences for students and educators.', '$65,000 - $85,000', 'Head of Design', 'Plan layouts; create mock-ups; improve accessibility.', 'Design portfolio', 'Figma experience');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `failed_attempts`, `locked_until`) VALUES
(1, 'admin', '$2b$10$w.pMDXWsL62HIP7yEE3Hf.IgSbqHMo4KtYEgipnzh3R70Ekx9pLvW', 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_ref`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `member_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
