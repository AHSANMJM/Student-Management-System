-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2024 at 07:55 PM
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
-- Database: `sms`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `batch` varchar(10) DEFAULT NULL,
  `project_id` varchar(10) NOT NULL,
  `course_id` varchar(10) DEFAULT NULL,
  `attendance` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `date`, `batch`, `project_id`, `course_id`, `attendance`) VALUES
(6, '2018-08-09', '2015', 'PICTE01', 'ICT01', '1,2,4,');

-- --------------------------------------------------------

--
-- Table structure for table `branch`
--

CREATE TABLE `branch` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(10) NOT NULL,
  `branch_name` varchar(15) DEFAULT NULL,
  `branch_place` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `branch`
--

INSERT INTO `branch` (`id`, `branch_id`, `branch_name`, `branch_place`) VALUES
(1, 'BT01', 'ABC', 'Batticaloa'),
(2, 'BT02', 'ABC', 'Kallady'),
(3, 'AM01', 'VTA', 'Amparai'),
(4, 'KY01', 'Tec', 'Kandy'),
(5, 'eeew', 'sssssssssss', 'kkkk');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `id` int(11) NOT NULL,
  `course_id` varchar(10) NOT NULL,
  `course_name` varchar(40) DEFAULT NULL,
  `course_type` varchar(15) DEFAULT NULL,
  `fee` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`id`, `course_id`, `course_name`, `course_type`, `fee`) VALUES
(1, 'ICT01', 'Certificate In ICT', 'Level II', 20000),
(2, 'ICT02', 'Diploma in ICT', 'Level II', 40000),
(3, 'ICT03', 'Degree in ICT', 'Level III', 150000),
(4, 'BST01', 'Certtificate in Building Services', 'Level I', 10000),
(6, 'e3456', 'A', 'Grade 10', 2500);

-- --------------------------------------------------------

--
-- Table structure for table `courseprojects`
--

CREATE TABLE `courseprojects` (
  `id` int(11) NOT NULL,
  `course_id` varchar(10) DEFAULT NULL,
  `project_id` varchar(10) DEFAULT NULL,
  `duration` int(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `courseprojects`
--

INSERT INTO `courseprojects` (`id`, `course_id`, `project_id`, `duration`) VALUES
(1, 'ICT01', 'PICTE01', 1),
(2, 'ICT01', 'PICTS01', 2),
(3, 'BST01', 'PBSTB01', 2);

-- --------------------------------------------------------

--
-- Table structure for table `parent`
--

CREATE TABLE `parent` (
  `id` int(11) NOT NULL,
  `parent_fname` varchar(20) DEFAULT NULL,
  `parent_lname` varchar(20) DEFAULT NULL,
  `parent_address` varchar(40) DEFAULT NULL,
  `parent_phone` int(10) DEFAULT NULL,
  `parent_email` varchar(30) DEFAULT NULL,
  `student_id` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `id` int(11) NOT NULL,
  `project_id` varchar(10) NOT NULL,
  `project_name` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`id`, `project_id`, `project_name`) VALUES
(1, 'PICTE01', 'Employee Management Sysem'),
(2, 'PICTS01', 'School Management System'),
(3, 'PBSTB01', 'Building Project');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `first_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `gender` varchar(6) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `address` varchar(40) DEFAULT NULL,
  `city` varchar(20) DEFAULT NULL,
  `phone_no` int(10) DEFAULT NULL,
  `email_id` varchar(30) DEFAULT NULL,
  `parent_fname` varchar(20) DEFAULT NULL,
  `blood_group` varchar(3) DEFAULT NULL,
  `batch` varchar(10) DEFAULT NULL,
  `branch_id` varchar(10) DEFAULT NULL,
  `course_id` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `first_name`, `last_name`, `gender`, `birthday`, `address`, `city`, `phone_no`, `email_id`, `parent_fname`, `blood_group`, `batch`, `branch_id`, `course_id`) VALUES
(1, 'ICT/2015/B1/01', 'Kiri', 'Shanth', 'Male', '1991-12-12', 'Kiri', 'Batticaloa', 123456789, 'kiri@gmail.com', 'AR', 'B+', '2015', 'BT01', 'ICT01'),
(2, 'ICT/2015/B1/02', 'Vic', 'Lesli', 'Male', '1993-03-31', 'Jaffna', 'Jaffna', 987654321, 'vic@gmail.com', 'LVC', 'A-', '2015', 'BT01', 'ICT01'),
(3, 'BST/2015/B1/01', 'Sachin', 'Shan', 'Male', '1990-02-09', 'Sachin', 'Badulla', 1234554321, 'Sachin@gmail.com', 'Wicky', 'A+', '2015', 'AM01', 'BST01'),
(4, 'ICT/2015/B1/03', 'Nick', 'Johnas', 'Male', '1988-02-03', 'Nick', 'Colombo', 98765678, 'nick@gmail.com', 'John', 'A+', '2015', 'BT01', 'ICT01'),
(5, '212', 'thanush', '', '', '0000-00-00', '', '', 0, '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `id` int(11) NOT NULL,
  `teacher_id` varchar(10) NOT NULL,
  `teacher_fname` varchar(20) DEFAULT NULL,
  `teacher_lname` varchar(20) DEFAULT NULL,
  `teacher_address` varchar(40) DEFAULT NULL,
  `teacher_phone` int(10) DEFAULT NULL,
  `teacher_email` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teaching`
--

CREATE TABLE `teaching` (
  `id` int(11) NOT NULL,
  `teacher_id` varchar(10) NOT NULL,
  `project_id` varchar(10) DEFAULT NULL,
  `course_id` varchar(10) DEFAULT NULL,
  `branch_id` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(15) DEFAULT NULL,
  `password` varchar(40) DEFAULT NULL,
  `role` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin'),
(2, 'user', 'ee11cbb19052e40b07aac0ca060c23ee', 'user'),
(4, '11', 'c20ad4d76fe97759aa27a0c99bff6710', 'user'),
(5, 'rohi', '44f437ced647ec3f40fa0841041871cd', 'user'),
(6, 'rrr', '44f437ced647ec3f40fa0841041871cd', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branch`
--
ALTER TABLE `branch`
  ADD PRIMARY KEY (`id`,`branch_id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id`,`course_id`);

--
-- Indexes for table `courseprojects`
--
ALTER TABLE `courseprojects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent`
--
ALTER TABLE `parent`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`id`,`project_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`,`student_id`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`id`,`teacher_id`);

--
-- Indexes for table `teaching`
--
ALTER TABLE `teaching`
  ADD PRIMARY KEY (`id`,`teacher_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `branch`
--
ALTER TABLE `branch`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `courseprojects`
--
ALTER TABLE `courseprojects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parent`
--
ALTER TABLE `parent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teaching`
--
ALTER TABLE `teaching`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
