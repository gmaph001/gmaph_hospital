-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 28, 2026 at 01:14 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gmaph_hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_ID` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `secondname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `password` varchar(100) NOT NULL,
  `photo` varchar(500) NOT NULL,
  `role` varchar(30) NOT NULL,
  `OTP` int(6) DEFAULT NULL,
  `status` varchar(30) NOT NULL,
  `admin_key` int(9) NOT NULL,
  `admin_token` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_ID`, `username`, `firstname`, `secondname`, `lastname`, `email`, `phone`, `password`, `photo`, `role`, `OTP`, `status`, `admin_key`, `admin_token`) VALUES
(1, 'gmaph__001', 'GEORGE', 'GODSON', 'MAPHOLE', 'gmaph001@gmail.com', '0760954889', '$2y$10$wjPaEE8Z8f.O1TzdX6TNMug1gR16QcoFyowtIrz3VQpmWV50Q68m.', 'media/images/prof_pics/wallpaperflare.com_wallpaper (3).jpg', 'Director', NULL, 'Approved', 736084918, 'none'),
(2, 'omz_1', 'OMAR', 'MOHAMMED', 'MATUMBO', 'mapholegeorge@gmail.com', '0612037450', '$2y$10$VWB8uivWrdvmikylJz2iF.HN1PtBj7Q7PKStMZPSCsCVEMmqUjCfu', 'media/images/prof_pics/login.png', 'Doctor', NULL, 'Approved', 311035345, 'none'),
(3, 'eric', 'ERIC', 'HASHIM', 'MLOSO', 'anonymousphamg60@gmail.com', '0748554514', '$2y$10$26pUQnZbBnZ8xsRNo31wuOh8PIfnkwlGObDmLKmV3q5pv0ZIJy1M6', 'media/images/prof_pics/login.png', 'Receptionist', NULL, 'Approved', 632771145, 'none'),
(4, 'muhy', 'MUHADDITHA', 'YUSUPH', 'SULEIMAN', 'gmaphtech@gmail.com', '0626303582', '$2y$10$EK04P5g4UP8XeUVSxX193.3G7FW93kWzQoiNcHa1heupGw8TM7cJ6', 'media/images/prof_pics/login.png', 'Nurse', NULL, 'Approved', 653373312, 'none'),
(5, 'ally_masoud', 'ALLY', 'MASOUD', 'KIPANYA', 'moshaagnes1968@gmail.com', '0712121820', '$2y$10$wTJqGKYrZOhsPhIbK4Fr.uJVC4ULqRovrT4v1uO5nqN9ky45ycimW', 'media/images/prof_pics/login.png', 'Receptionist', NULL, 'Approved', 145313335, 'none'),
(6, 'betty', 'BERTHA', 'ISRAEL', 'MOSHA', 'bettymosha1978@gmail.com', '0712121820', '$2y$10$oi20Mo5P3bsTjjqTRwIk/.k/n1VNxn5efZbjyfCX7wHiZlQeDsbmC', 'media/images/prof_pics/login.png', 'Doctor', NULL, 'Approved', 654511233, 'b3a00aa5d865a18d6a6489741dd431bef78f0a7d5b35fc30e5b74373ea019aca'),
(7, 'therry', 'THERESIA', 'CLAUD', 'MWAKYAMBWALA', 'therry@gmail.com', '0714317940', '$2y$10$blHX5cMvDNLaBtA1HhRa1uwPcuNyp4DRWcbCzz8nWO9mF7lJCQM5W', 'media/images/prof_pics/login.png', 'Doctor', NULL, 'Approved', 128731280, 'none'),
(8, 'john_lusajo', 'JOHN', 'MARTIN', 'LUSAJO', 'john@gmail.com', '0768574563', '$2y$10$7lcGWfnRfb7GRd35JedCxu8KGNhUNNffqOQXIHAw67vrqVQ67g/yu', 'media/images/prof_pics/login.png', 'Doctor', NULL, 'Approved', 224841868, 'd241541acfb0730fa38c75654546550b325bcafacd3905de6f39f27ee57faeba'),
(9, 'joshua_john', 'JOSHUA', 'JOHN', 'MARTIN', 'joshuajohn@gmail.com', '0789678958', '$2y$10$cVcMPJL/7WdqFUYm8XFX5.aWTXUOGktDUPOAdeIjMJKdHqf6wiQpm', 'media/images/prof_pics/login.png', 'Doctor', NULL, 'Approved', 575038642, 'none'),
(10, 'shahadia', 'SHAHADIA', 'NASSOR', 'MUBARAK', 'shahadia@gmail.com', '0768657483', '$2y$10$8iNkdiaYpCg2r/sqWqxk6.p6OAFjkYMh56gHsm4sg7JBQuF3mPW32', 'media/images/prof_pics/login.png', 'Doctor', NULL, 'Approved', 823981378, 'fa18dbfe44b9443a0d9fa7f7fd0ffcf8247d5ae46a1a89c7553d76f83ca7c3d6'),
(11, 'neema', 'NEEMA', 'GODSON', 'MAPHOLE', 'neemagodson@gmail.com', '0612037450', '$2y$10$t3ptRRl.EinhtKgAZh2Ls.lHibnfIK.n4MHY0PwYqSHXHKhMciiPC', 'media/images/prof_pics/login.png', 'Cashier', NULL, 'Approved', 243764338, 'none');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appoint_ID` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `secondname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `address` varchar(500) NOT NULL,
  `doctor` int(9) NOT NULL,
  `department` varchar(30) NOT NULL,
  `appoint_date` date NOT NULL,
  `status` varchar(20) NOT NULL,
  `appoint_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appoint_ID`, `firstname`, `secondname`, `lastname`, `email`, `phone`, `address`, `doctor`, `department`, `appoint_date`, `status`, `appoint_key`) VALUES
(1, 'BERTHA', 'ISRAEL', 'MOSHA', 'bettymosha1978@gmail.com', '0760954889', 'Mbagala, Temeke, Dar es Salaam', 575038642, 'General', '2026-07-29', 'Admitted', 987085632),
(2, 'HAPPYNESS', 'ALBERT', 'LUOGA', 'happyluoga@gmail.com', '0678342789', 'Mbagala, Temeke, Dar es Salaam', 823981378, 'General', '2026-07-29', 'Admitted', 670730245);

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `bill_ID` int(11) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `service` varchar(20) NOT NULL,
  `amount` int(20) NOT NULL,
  `bill_status` varchar(10) NOT NULL,
  `bill_date` varchar(20) NOT NULL,
  `bill_time` varchar(10) NOT NULL,
  `bill_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `billing`
--

INSERT INTO `billing` (`bill_ID`, `patient_key`, `service`, `amount`, `bill_status`, `bill_date`, `bill_time`, `bill_key`) VALUES
(1, 706630439, 'Admission', 5000, 'paid', '2026-07-28', '13:52', 911549768),
(2, 970219207, 'Admission', 5000, 'paid', '2026-07-28', '13:52', 413421789),
(3, 987085632, 'Admission', 5000, 'paid', '2026-07-28', '13:53', 834212627),
(4, 772261018, 'Admission', 5000, 'paid', '2026-07-28', '13:54', 467298611),
(5, 267292091, 'Admission', 5000, 'paid', '2026-07-28', '13:55', 510774012),
(6, 389213718, 'Admission', 5000, 'paid', '2026-07-28', '13:55', 678977769),
(7, 287571894, 'Admission', 5000, 'paid', '2026-07-28', '13:56', 980062761),
(8, 127609855, 'Admission', 5000, 'paid', '2026-07-28', '13:57', 328660338),
(9, 987085632, 'Re-Admission', 0, 'paid', '2026-07-28', '14:03', 897619845),
(10, 670730245, 'Admission', 5000, 'paid', '2026-07-28', '14:07', 712645375);

-- --------------------------------------------------------

--
-- Table structure for table `medical_officers`
--

CREATE TABLE `medical_officers` (
  `officer_ID` int(11) NOT NULL,
  `admin_key` int(9) NOT NULL,
  `department` varchar(50) NOT NULL,
  `birthdate` varchar(20) NOT NULL,
  `license` varchar(500) NOT NULL,
  `resume` varchar(500) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_officers`
--

INSERT INTO `medical_officers` (`officer_ID`, `admin_key`, `department`, `birthdate`, `license`, `resume`, `status`) VALUES
(1, 311035345, 'Surgery', '2005-01-30', 'media/documents/license/license_311035345.pdf', 'media/documents/resume/resume_311035345.pdf', 'HOD'),
(2, 632771145, 'Receptionist', '2006-11-13', 'media/documents/license/license_632771145.pdf', 'media/documents/resume/resume_632771145.pdf', 'HOD'),
(3, 653373312, 'Nurse', '2004-07-23', 'media/documents/license/license_653373312.pdf', 'media/documents/resume/resume_653373312.pdf', 'HOD'),
(4, 145313335, 'Receptionist', '2007-02-14', 'media/documents/license/license_145313335.pdf', 'media/documents/resume/resume_145313335.pdf', 'HOD'),
(5, 654511233, 'Neurology', '1978-08-12', 'media/documents/license/license_654511233.pdf', 'media/documents/resume/resume_654511233.pdf', 'HOD'),
(6, 128731280, 'Cardiology', '2006-11-13', 'media/documents/license/license_128731280.pdf', 'media/documents/resume/resume_128731280.pdf', 'HOD'),
(7, 224841868, 'Surgery', '1990-10-14', 'media/documents/license/license_224841868.pdf', 'media/documents/resume/resume_224841868.pdf', 'Normal'),
(8, 575038642, 'General', '2005-02-14', 'media/documents/license/license_575038642.pdf', 'media/documents/resume/resume_575038642.pdf', 'HOD'),
(9, 823981378, 'General', '2003-06-08', 'media/documents/license/license_823981378.pdf', 'media/documents/resume/resume_823981378.pdf', 'Normal'),
(10, 243764338, 'Cashier', '2005-03-26', 'media/documents/license/license_243764338.pdf', 'media/documents/resume/resume_243764338.pdf', 'HOD');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_ID` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `secondname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `emergency_contact` varchar(10) NOT NULL,
  `birthdate` date NOT NULL,
  `address` varchar(500) NOT NULL,
  `weight` int(3) DEFAULT NULL,
  `height` int(4) DEFAULT NULL,
  `blood_pressure` varchar(10) DEFAULT NULL,
  `patient_status` varchar(30) NOT NULL,
  `date_attended` varchar(20) NOT NULL,
  `time_attended` varchar(20) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `admin_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_ID`, `firstname`, `secondname`, `lastname`, `gender`, `phone`, `emergency_contact`, `birthdate`, `address`, `weight`, `height`, `blood_pressure`, `patient_status`, `date_attended`, `time_attended`, `patient_key`, `admin_key`) VALUES
(1, 'GEORGE', 'GODSON', 'MAPHOLE', 'Male', '0760954889', '0748554514', '2020-02-14', 'Mbagala, Temeke, Dar es Salaam', 78, 145, '120/79', 'Admitted', '2026-07-28', '13:52', 706630439, 632771145),
(2, 'ISMAIL', 'SAID', 'KABANDA', 'Male', '0756342312', '0789452671', '2020-02-14', 'Mbagala, Temeke, Dar es Salaam', 66, 145, '120/80', 'Admitted', '2026-07-28', '13:52', 970219207, 632771145),
(3, 'BERTHA', 'ISRAEL', 'MOSHA', 'Female', '0712121820', '0722334455', '2022-02-10', 'Mbagala, Temeke, Dar es Salaam', 79, 145, '125/85', 'Admitted', '2026-07-28', '13:53', 987085632, 632771145),
(4, 'AGNES', 'ISRAEL', 'MOSHA', 'Female', '0756782323', '0612345678', '2023-02-08', 'Mbagala, Temeke, Dar es Salaam', 83, 134, '120/80', 'Admitted', '2026-07-28', '13:54', 772261018, 632771145),
(5, 'JOHN', 'MATHIAS', 'KASONGELO', 'Male', '0789345672', '0789232321', '2020-02-06', 'Mbagala, Temeke, Dar es Salaam', 90, 150, '130/90', 'Admitted', '2026-07-28', '13:55', 267292091, 632771145),
(6, 'ALBERT', 'DENIS', 'KAYOMBO', 'Male', '0626364789', '0756342312', '2013-02-08', 'Mbagala, Temeke, Dar es Salaam', 78, 123, '120/80', 'Admitted', '2026-07-28', '13:55', 389213718, 632771145),
(7, 'ROSE', 'PETER', 'MARTIN', 'Female', '0756432312', '0612345678', '2006-02-10', 'Mbagala, Temeke, Dar es Salaam', 67, 134, '119/89', 'Admitted', '2026-07-28', '13:56', 287571894, 632771145),
(8, 'JOHN', 'MARTIN', 'RICHARD', 'Male', '0722334455', '0755664433', '2019-02-09', 'Mbagala, Temeke, Dar es Salaam', 56, 134, '125/80', 'Admitted', '2026-07-28', '13:57', 127609855, 632771145),
(9, 'HAPPYNESS', 'ALBERT', 'LUOGA', 'Female', '0678342789', '0712121820', '2018-06-29', 'Mbagala, Temeke, Dar es Salaam', 89, 140, '130/90', 'Admitted', '2026-07-28', '14:07', 670730245, 632771145);

-- --------------------------------------------------------

--
-- Table structure for table `patient_history`
--

CREATE TABLE `patient_history` (
  `history_ID` int(11) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `command` varchar(20) NOT NULL,
  `notes` varchar(200) DEFAULT NULL,
  `issued_by` int(9) NOT NULL,
  `issued_to` int(9) NOT NULL,
  `amount` int(20) NOT NULL,
  `command_date` varchar(20) NOT NULL,
  `command_time` varchar(10) NOT NULL,
  `status` varchar(20) NOT NULL,
  `fulfill_date` varchar(20) DEFAULT NULL,
  `fulfill_time` varchar(10) DEFAULT NULL,
  `bill_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_history`
--

INSERT INTO `patient_history` (`history_ID`, `patient_key`, `command`, `notes`, `issued_by`, `issued_to`, `amount`, `command_date`, `command_time`, `status`, `fulfill_date`, `fulfill_time`, `bill_key`) VALUES
(1, 706630439, 'Admission', NULL, 632771145, 575038642, 5000, '2026-07-28', '13:52', 'fulfilled', '2026-07-28', '14:02', 911549768),
(2, 970219207, 'Admission', NULL, 632771145, 823981378, 5000, '2026-07-28', '13:52', 'fulfilled', '2026-07-28', '14:03', 413421789),
(3, 987085632, 'Admission', NULL, 632771145, 575038642, 5000, '2026-07-28', '13:53', 'fulfilled', '2026-07-28', '14:02', 834212627),
(4, 772261018, 'Admission', NULL, 632771145, 823981378, 5000, '2026-07-28', '13:54', 'fulfilled', '2026-07-28', '14:03', 467298611),
(5, 267292091, 'Admission', NULL, 632771145, 575038642, 5000, '2026-07-28', '13:55', 'fulfilled', '2026-07-28', '14:02', 510774012),
(6, 389213718, 'Admission', NULL, 632771145, 823981378, 5000, '2026-07-28', '13:55', 'fulfilled', '2026-07-28', '14:03', 678977769),
(7, 287571894, 'Admission', NULL, 632771145, 575038642, 5000, '2026-07-28', '13:56', 'fulfilled', '2026-07-28', '14:02', 980062761),
(8, 127609855, 'Admission', NULL, 632771145, 823981378, 5000, '2026-07-28', '13:57', 'fulfilled', '2026-07-28', '14:03', 328660338),
(9, 987085632, 'Re-Admission', NULL, 632771145, 575038642, 0, '2026-07-28', '14:03', 'fulfilled', '2026-07-28', '14:04', 897619845),
(10, 670730245, 'Admission', NULL, 632771145, 823981378, 5000, '2026-07-28', '14:07', 'fulfilled', '2026-07-28', '14:09', 712645375);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_ID`),
  ADD UNIQUE KEY `admin_key` (`admin_key`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appoint_ID`);

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`bill_ID`);

--
-- Indexes for table `medical_officers`
--
ALTER TABLE `medical_officers`
  ADD PRIMARY KEY (`officer_ID`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_ID`),
  ADD UNIQUE KEY `patient_key` (`patient_key`);

--
-- Indexes for table `patient_history`
--
ALTER TABLE `patient_history`
  ADD PRIMARY KEY (`history_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appoint_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `bill_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `medical_officers`
--
ALTER TABLE `medical_officers`
  MODIFY `officer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `patient_history`
--
ALTER TABLE `patient_history`
  MODIFY `history_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
