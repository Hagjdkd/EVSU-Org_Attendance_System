-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2024 at 09:30 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `qr_att_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `p_history`
--

CREATE TABLE `p_history` (
  `datep` date NOT NULL DEFAULT current_timestamp(),
  `student_id` varchar(15) NOT NULL,
  `type` text NOT NULL,
  `points` int(15) NOT NULL,
  `action` text NOT NULL,
  `history_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `p_history`
--

INSERT INTO `p_history` (`datep`, `student_id`, `type`, `points`, `action`, `history_id`) VALUES
('2024-08-06', '00-00-00000', 'add', 100, 'Waray la', 56),
('2024-08-06', '00-00-00000', 'add', 100, 'Waray la', 57),
('2024-08-08', '23-74-83948', 'add', 10, 'attendance', 58),
('2024-08-07', '00-00-00000', 'subtract', 50, 'Sanctions', 60);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attendance`
--

CREATE TABLE `tbl_attendance` (
  `attendance_date` date NOT NULL DEFAULT current_timestamp(),
  `attendance_id` int(15) NOT NULL,
  `student_id` varchar(15) NOT NULL,
  `attendance_time` varchar(6) NOT NULL,
  `att_point` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_attendance`
--

INSERT INTO `tbl_attendance` (`attendance_date`, `attendance_id`, `student_id`, `attendance_time`, `att_point`) VALUES
('2024-08-08', 62, '23-74-83948', '13:01', -40);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `student_id` varchar(15) NOT NULL,
  `fname` varchar(250) NOT NULL,
  `lname` varchar(250) NOT NULL,
  `mname` varchar(250) NOT NULL,
  `reg_date` date NOT NULL DEFAULT current_timestamp(),
  `section` text NOT NULL,
  `year` int(15) NOT NULL,
  `department` text NOT NULL,
  `generated_code` varchar(15) NOT NULL,
  `student_payment` int(20) NOT NULL,
  `index_id` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`student_id`, `fname`, `lname`, `mname`, `reg_date`, `section`, `year`, `department`, `generated_code`, `student_payment`, `index_id`) VALUES
('23-74-83948', 'Rommel', 'Del Rosario', 'Mesares', '2024-08-01', '074', 3, 'CTEAS', 'MpblRgpXUv', 50, 8),
('04-34-09485', 'Divine', 'Tenoc', 'Grace', '2024-08-01', 'B', 3, 'CTEAS', 'FoFsLpQjE1', 100, 9),
('34-95-34345', 'Carlo', 'Cabaobao', '', '2024-08-01', 'C', 1, 'CTEAS', 'El9t2SOipG', 100, 10),
('12-34-56789', 'Rommel', 'Tenoc', 'Grace', '2024-08-02', 'B', 1, 'CTEAS', 'Shc6SNcI4I', 100, 11),
('32-57-03945', 'Divine', 'Tenoc', 'Mesares', '2024-08-02', 'B', 3, 'CTEAS', 'ziMXMZfumY', 100, 12),
('84-03-84950', 'Mel', 'Del Rosario', 'Mesares', '2024-08-02', 'B', 4, 'CTEAS', 'qMEwkZmr06', 100, 13),
('83-21-04956', 'Rom', 'Villamor', 'Grace', '2024-08-02', 'B', 2, 'CTEAS', '6ZK02K70fp', 100, 14),
('57-93-01923', 'Divine', 'Del Rosario', 'Mesares', '2024-08-02', '3', 1, 'CTEAS', 'M5DU87X1Ry', 100, 15),
('94-03-23049', 'Rommel', 'Tenoc', 'Grace', '2024-08-02', 'D', 1, 'CTEAS', 'hAU92PGuKz', 100, 16),
('00-30-29304', 'Carlo', 'Villamor', 'Del Gado', '2024-08-02', 'D', 1, 'CTEAS', 'BMiFrPk5j8', 50, 17),
('19-02-39458', 'Carlo', 'Del Rosario', 'Mesares', '2024-08-02', 'C', 3, 'CTEAS', 'TQyZLYtDR2', 100, 18),
('20-22-63047', 'Jessica', 'Manacpo', 'Gacita', '2024-08-05', '074', 3, 'CTEAS', 'pTVs0E9VH1', 100, 19),
('20-26-30430', 'Reymark', 'Eguia', 'Badion', '2024-08-07', '234', 3, 'CTEAS', 'a476zc3lPJ', 100, 20),
('12-24-56543', 'Rom', 'Eguia', 'Mesares', '2024-08-07', '1234', 1, 'CTEAS', 'OKy6uGOX6R', 100, 21),
('34-34-22344', 'Rom', 'Eguia', 'Badion', '2024-08-07', '075', 4, 'CTEAS', 'PG6t9C48Hu', 100, 22),
('34-34-36323', 'Reymark', 'Ortiz', 'Gacita', '2024-08-07', '075', 3, 'CTEAS', '70buWEKgSa', 100, 23),
('23-32-44352', 'Rommel', 'Ortiz', 'Mesares', '2024-08-07', '075', 3, 'CTEAS', 'OyRmv9QXR5', 50, 24),
('34-23-42343', 'Sample', 'Sample', 'Sample', '2024-08-07', '647', 4, 'CTEAS', 'kF6kLkh2rz', 50, 25);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `type` text NOT NULL,
  `username` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`type`, `username`, `password`, `id`) VALUES
('admin', 'mel2004', '1234', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `p_history`
--
ALTER TABLE `p_history`
  ADD UNIQUE KEY `history_id` (`history_id`),
  ADD UNIQUE KEY `history_id_2` (`history_id`);

--
-- Indexes for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `attendance_id` (`attendance_id`),
  ADD UNIQUE KEY `attendance_id_2` (`attendance_id`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD UNIQUE KEY `index_id` (`index_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `p_history`
--
ALTER TABLE `p_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  MODIFY `attendance_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `index_id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
