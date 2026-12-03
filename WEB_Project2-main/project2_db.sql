-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 07, 2026 at 05:12 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

CREATE DATABASE IF NOT EXISTS `project2_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `project2_db`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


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
(2, '106724238', 'Phùng Vương Nguyệt Linh', 'Wrote apply page.', 'EOI table and process_eoi.php.'),
(3, '106722083', 'Nguyễn Duy Bảo Minh', 'Wrote enhancements page.', 'manage.php and login.'),
(4, '105545344', 'Lê Sỹ An', 'Wrote jobs and about pages.', 'jobs.php, search, about.php.');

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
('NW102', 'Network Administrator', 'Maintain the company network.', '$65,000 - $80,000', 'IT Manager', 'Monitor network; manage security.', 'Networking certificate', 'Cloud experience'),
('WD101', 'Web Developer', 'Build and maintain company websites.', '$70,000 - $85,000', 'Head of IT', 'Develop pages; fix bugs; work with designers.', 'HTML, CSS, PHP, MySQL', 'JavaScript experience'),
('EDU01', 'Junior Web Developer', 'Help build and improve EdTech online learning platforms.', 'Competitive', 'Technology Manager', 'Develop website features; improve responsive layouts; collaborate with designers.', 'Basic HTML and CSS; communication and problem-solving skills.', 'Interest in accessible websites.'),
('EDU02', 'Learning Content Assistant', 'Prepare clear and useful learning materials for online courses.', 'Competitive', 'Education Manager', 'Organise course materials; review content; support educators.', 'Strong writing and attention to detail.', 'Interest in education and online learning.'),
('EDU03', 'Digital Marketing Specialist', 'Help students and educators discover EdTech learning tools.', 'Competitive', 'Marketing Manager', 'Prepare campaign content; manage social media; review campaign results.', 'Communication and writing skills.', 'Experience with digital marketing.'),
('EDU04', 'Education Account Executive', 'Build relationships with schools and organisations.', 'Competitive', 'Sales Manager', 'Understand customer needs; present products; organise follow-ups.', 'Communication and relationship-building skills.', 'Interest in education technology.'),
('EDU05', 'HR Coordinator', 'Support the people and processes that help EdTech succeed.', 'Competitive', 'HR Manager', 'Organise interviews; maintain staff records; assist with communications.', 'Organisation and communication skills.', 'Experience supporting a team.'),
('EDU06', 'Financial Analyst', 'Review financial information and support responsible planning.', 'Competitive', 'Finance Manager', 'Review financial data; prepare reports; check figures.', 'Numeracy and attention to detail.', 'Experience with spreadsheets.'),
('EDU07', 'Student Support Agent', 'Help students use EdTech online learning platforms.', 'Competitive', 'Support Manager', 'Respond to student questions; resolve basic issues; escalate technical problems.', 'Patient communication and problem-solving skills.', 'Customer support experience.'),
('EDU08', 'Education Platform Coordinator', 'Coordinate daily work that keeps the learning platform organised.', 'Competitive', 'Operations Manager', 'Coordinate updates; share progress; track platform tasks.', 'Organisation and time-management skills.', 'Interest in online education.'),
('EDU09', 'Learning Experience Researcher', 'Study how people use online learning tools and improve their experience.', 'Competitive', 'Research Manager', 'Gather feedback; analyse patterns; share improvement ideas.', 'Listening, writing, and analysis skills.', 'Experience with user research.'),
('EDU10', 'UI/UX Designer', 'Design clear and engaging experiences for EdTech products.', 'Competitive', 'Design Manager', 'Plan layouts; create mock-ups; improve accessibility and usability.', 'Interest in digital design and accessibility.', 'Experience with UI/UX design.')
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `description` = VALUES(`description`),
  `salary_range` = VALUES(`salary_range`),
  `reports_to` = VALUES(`reports_to`),
  `responsibilities` = VALUES(`responsibilities`),
  `essential_quals` = VALUES(`essential_quals`),
  `preferable_quals` = VALUES(`preferable_quals`);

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
  MODIFY `EOInumber` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
