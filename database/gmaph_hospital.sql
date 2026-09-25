-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 25, 2026 at 01:25 PM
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
  `date_joined` varchar(20) NOT NULL,
  `time_joined` varchar(5) NOT NULL,
  `admin_key` int(9) NOT NULL,
  `admin_token` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_ID`, `username`, `firstname`, `secondname`, `lastname`, `email`, `phone`, `password`, `photo`, `role`, `OTP`, `status`, `date_joined`, `time_joined`, `admin_key`, `admin_token`) VALUES
(1, 'gmaph__001', 'GEORGE', 'GODSON', 'MAPHOLE', 'gmaph001@gmail.com', '0760954889', '$2y$10$swCLcFLk7mlRooQuj6hOreYQ8nu9BlcgkIrham8/qYLXJiVsyMvW6', 'media/images/prof_pics/wallpaperflare.com_wallpaper (3).jpg', 'Director', NULL, 'Approved', '', '', 535007882, 'none'),
(7, 'eric', 'ERIC', 'HASHIM', 'MLOSO', 'ericmloso@gmail.com', '0748554514', '$2y$10$fZChlbUV.Rhti8khD0flFudSd5N.ATAEUB/8LkHyE50XRlJImCoi.', 'media/images/prof_pics/CodeEngineX.jpg', 'Receptionist', NULL, 'Approved', '2026-08-29', '16:44', 249374849, 'none'),
(8, 'fabby', 'FABIAN', 'NALAILA', 'JOSEPH', 'fabby@gmail.com', '0767589877', '$2y$10$Kua9VchxtmjRr86CndtYp.H9bl9lA2iUh2E50oNI3yRSLEzmo0Ama', 'media/images/prof_pics/MacOS Hello 4K.jpeg', 'Receptionist', NULL, 'Approved', '2026-08-29', '16:48', 838342340, 'none'),
(9, 'muhy', 'MUHADDITHA', 'YUSUPH', 'SULEIMAN', 'muhy@gmail.com', '0626303582', '$2y$10$GJMYNqucsiNU1ymrI2TkJ.1hplRRonvtCWNTPzVQxZAVxFVdDUTfG', 'media/images/prof_pics/wallpaperflare.com_wallpaper (25).jpg', 'Cashier', NULL, 'Approved', '2026-08-29', '16:57', 998217753, 'none'),
(10, 'omz', 'OMAR', 'MOHAMMED', 'MATUMBO', 'omar@gmail.com', '0767895876', '$2y$10$Sr1pNBreL3Tw86LbGVUsi.7cQbZIWuBv3RJ9lEc5RTCcsf4aWufy2', 'media/images/prof_pics/1000002793.jpg', 'Doctor', NULL, 'Approved', '2026-08-29', '16:57', 268495864, 'none'),
(11, 'loveness', 'LOVENESS', 'ZAKARIA', 'JOSEPH', 'lovenessjoseph@gmail.com', '0747898767', '$2y$10$qZsm4nsoz7ChCMi1aWr6zeqVYTtiU91WRxLG2bYI4F4KVOeQ5oIka', 'media/images/prof_pics/6bd95900e00ad4aa763bd0c2a401e9e4.png', 'Nurse', NULL, 'Approved', '2026-08-29', '16:58', 524994656, 'none'),
(12, 'ismail', 'ISMAIL', 'SAID', 'KABANDA', 'ismailkabanda@gmail.com', '0745678909', '$2y$10$Wo2QnhDfVBw40ECSEXjslOZPEFFZt7xobUUdbz5s6A1zcNfydMfXi', 'media/images/prof_pics/IMG_20250527_181808_069.jpg', 'Doctor', NULL, 'Approved', '2026-08-29', '17:00', 711965292, 'none'),
(14, 'Glory', 'GLORY', 'GODLISTEN', ' MAKULE', 'makuleglory@gmail.com', '0756789809', '$2y$10$qQVJgXclrDgw8MeZmLjZjutz4KWHhwwXEwXuCL1aryinXlxZ5UdoC', 'media/images/prof_pics/MacOS Hello 4K.jpeg', 'Laboratory', NULL, 'Approved', '2026-09-03', '17:35', 474038472, 'none'),
(15, 'Calvin', 'CALVIN', 'GODLISTEN', 'MAKULE', 'makulecalvin@gmail.com', '0750908980', '$2y$10$tByNJE4AlDXysHUwQyKTOu5zxMGCgL1A6Efrmytk/W4QGE7D6YFrm', 'media/images/prof_pics/login.png', 'Laboratory', NULL, 'Approved', '2026-09-03', '17:36', 215170786, 'none'),
(16, 'bernard', 'BERNARD', 'DEOGRATIUS', 'SENGULE', 'bernardsengule@gmail.com', '0710304050', '$2y$10$zhaTqrW3ws1vgcktNvDqoeU/9fc0MhhzRHvd3n21XC7nKoqB1mYZ6', 'media/images/prof_pics/peakpx (6).jpg', 'Doctor', NULL, 'Approved', '2026-09-11', '15:45', 300657125, '4ae6d6a5c720310e9df87fd036e9e6cad2a1ad1c60ae5378fa7d73121edd5769');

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
(1, 'STELLA', 'ISRAEL', 'MOSHA', 'stellamosha@gmail.com', '0734567890', 'Mbagala, Temeke, Dar es Salaam', 300657125, 'Pediatrician', '2026-10-04', 'Admitted', 741415667);

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `bill_ID` int(11) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `service` varchar(500) NOT NULL,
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
(1, 391505942, 'Admission', 5000, 'paid', '2026-09-22', '16:47', 461720056),
(2, 882639106, 'Admission', 30000, 'paid', '2026-09-22', '16:50', 446972537),
(3, 667740148, 'Admission', 5000, 'paid', '2026-09-22', '16:51', 165638837),
(4, 391505942, 'Full Blood Picture (FBP)', 20000, 'paid', '2026-09-22', '16:55', 432554040),
(6, 882639106, 'Urine Test', 5000, 'paid', '2026-09-22', '17:05', 212577508),
(7, 939400798, 'Admission', 5000, 'paid', '2026-09-23', '10:51', 864397578),
(8, 882639106, 'Fecal Test', 5000, 'paid', '2026-09-25', '13:28', 297342186),
(9, 391505942, 'Re-Admission', 0, 'paid', '2026-09-25', '13:47', 332412225),
(11, 741415667, 'Admission', 40000, 'paid', '2026-09-25', '14:18', 164356392);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `dept_ID` int(11) NOT NULL,
  `dept_title` varchar(100) NOT NULL,
  `dept_name` varchar(100) NOT NULL,
  `dept_head` int(9) DEFAULT NULL,
  `dept_members` int(20) DEFAULT NULL,
  `date_created` varchar(20) NOT NULL,
  `time_created` varchar(5) NOT NULL,
  `dept_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`dept_ID`, `dept_title`, `dept_name`, `dept_head`, `dept_members`, `date_created`, `time_created`, `dept_key`) VALUES
(1, 'Doctor', 'General', 268495864, 2, '2026-08-29', '13:21', 812054837),
(2, 'Cashier', 'Cashier', 998217753, 1, '2026-08-29', '13:37', 679209493),
(3, 'Nurse', 'Nurse', 524994656, 1, '2026-08-29', '13:38', 523921834),
(4, 'Reception', 'Receptionist', 838342340, 2, '2026-08-29', '13:38', 522482537),
(5, 'Doctor', 'Urologist', NULL, NULL, '2026-09-01', '16:57', 458217475),
(6, 'Doctor', 'Cardiologist', NULL, NULL, '2026-09-01', '17:38', 386209801),
(7, 'Doctor', 'Pediatrician', 300657125, 1, '2026-09-01', '17:38', 955386173),
(8, 'Laboratory', 'Laboratory', 474038472, 2, '2026-09-01', '17:39', 529831672);

-- --------------------------------------------------------

--
-- Table structure for table `medical_officers`
--

CREATE TABLE `medical_officers` (
  `officer_ID` int(11) NOT NULL,
  `admin_key` int(9) NOT NULL,
  `department` varchar(50) NOT NULL,
  `no_commands` int(11) DEFAULT 0,
  `birthdate` varchar(20) NOT NULL,
  `license` varchar(500) NOT NULL,
  `resume` varchar(500) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_officers`
--

INSERT INTO `medical_officers` (`officer_ID`, `admin_key`, `department`, `no_commands`, `birthdate`, `license`, `resume`, `status`) VALUES
(1, 249374849, 'Receptionist', 0, '2005-10-14', 'media/documents/license/license_249374849.pdf', 'media/documents/resume/resume_249374849.pdf', 'Normal'),
(2, 838342340, 'Receptionist', 0, '2005-11-11', 'media/documents/license/license_838342340.pdf', 'media/documents/resume/resume_838342340.pdf', 'HOD'),
(3, 998217753, 'Cashier', 0, '2006-06-06', 'media/documents/license/license_998217753.pdf', 'media/documents/resume/resume_998217753.pdf', 'HOD'),
(4, 268495864, 'General', 2, '2005-07-07', 'media/documents/license/license_268495864.pdf', 'media/documents/resume/resume_268495864.pdf', 'HOD'),
(5, 524994656, 'Nurse', 0, '2003-11-22', 'media/documents/license/license_524994656.pdf', 'media/documents/resume/resume_524994656.pdf', 'HOD'),
(6, 711965292, 'General', 1, '2003-03-26', 'media/documents/license/license_711965292.pdf', 'media/documents/resume/resume_711965292.pdf', 'Normal'),
(8, 300657125, 'Pediatrician', 2, '2004-01-07', 'media/documents/license/license_300657125.pdf', 'media/documents/resume/resume_300657125.pdf', 'HOD'),
(11, 474038472, 'Laboratory', 2, '1993-02-27', 'media/documents/license/license_474038472.pdf', 'media/documents/resume/resume_474038472.pdf', 'HOD'),
(12, 215170786, 'Laboratory', 2, '1996-03-27', 'media/documents/license/license_215170786.pdf', 'media/documents/resume/resume_215170786.pdf', 'Normal');

-- --------------------------------------------------------

--
-- Table structure for table `medical_results`
--

CREATE TABLE `medical_results` (
  `result_ID` int(11) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `opened_by` int(9) DEFAULT NULL,
  `closed_by` int(9) DEFAULT NULL,
  `file_status` varchar(10) NOT NULL DEFAULT 'open',
  `diagnosis` text DEFAULT 'none',
  `symptoms` text DEFAULT 'none',
  `notes` text DEFAULT 'none',
  `result_file` varchar(1000) DEFAULT NULL,
  `result_date` date DEFAULT NULL,
  `result_time` varchar(5) DEFAULT NULL,
  `result_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_results`
--

INSERT INTO `medical_results` (`result_ID`, `patient_key`, `opened_by`, `closed_by`, `file_status`, `diagnosis`, `symptoms`, `notes`, `result_file`, `result_date`, `result_time`, `result_key`) VALUES
(1, 391505942, 268495864, 268495864, 'closed', '2SQPyQIj/w7P6lQDIrijF3j1owYTfWfbhIvJSLBVyawCdXP8EeGl+v2zos20ohFx3LE=', 'qCz8zFUXKMt3+nBbuS6j88Fda78CxTc6MTGqY5ot9DcyvvWQZfJGgj9phpKvuDuNLKllvxDYH0P48Sim9zbaCthox92aNPl0FzPHFHLFG1MEiqif27ZloipDQ1DZQuUezUqt/63NFB1ZNeUYCvwdjeSeunBYyg+Obs7A5mhb9iJI6OVERA==', 'tThHlUZiNpon3lasAAZ0kOIhzyNT/HAQ7Y2D9W+VOt/ZnNPqjR95RNK4cK2REmjVAI9t2g9snQdbZR+kX2ZhIQFPBKBgk70iJOfJ/WMK+jEPOqrsd4E2+7IeJu4NI80/VwIkKZoefJ4mqdY6lvkcRTqmkG7LjRaoEUyQyFPotlUpO2zOEWgKJZctFx9czloFc1Wpy/WFS1a+sY5s3ABOzJP4XrbteVuYygq0BvA0N6Fs7VV4KcQBnOnVYzF6ouMoQaM=', NULL, '2026-09-24', '16:06', 244252294),
(2, 882639106, NULL, NULL, 'open', 'none', 'none', 'none', NULL, NULL, NULL, 272747869),
(3, 667740148, NULL, NULL, 'open', 'none', 'none', 'none', NULL, NULL, NULL, 757712573),
(4, 939400798, NULL, NULL, 'open', 'none', 'none', 'none', NULL, NULL, NULL, 492702542),
(5, 391505942, 300657125, NULL, 'open', 'NRQTMoH4xRdyGe3cohIVctA+bjN0/a4JJY5p2w3hQgfJA56tE1zqbg==', 'z+cnskoIymErAj+yvXVMKAynZgd8WViW3B5UJVF+eootEN6m0WX7J8chx09Q9D2JUxMZ2/pRSzGoi4kANUuyp3uQlzdS89oIVewdat7JCID+cj309dm7RzQ=', 'none', NULL, NULL, NULL, 788690241),
(8, 741415667, NULL, NULL, 'open', 'none', 'none', 'none', NULL, NULL, NULL, 888924406);

-- --------------------------------------------------------

--
-- Table structure for table `medical_tests`
--

CREATE TABLE `medical_tests` (
  `test_ID` int(11) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `admin_key` int(9) NOT NULL,
  `bill_key` int(9) NOT NULL,
  `service_key` int(9) NOT NULL,
  `test` varchar(512) NOT NULL,
  `result` varchar(512) NOT NULL,
  `unit` varchar(512) NOT NULL DEFAULT 'NILL',
  `test_status` varchar(20) NOT NULL,
  `test_date` date NOT NULL,
  `test_time` varchar(5) NOT NULL,
  `test_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_tests`
--

INSERT INTO `medical_tests` (`test_ID`, `patient_key`, `admin_key`, `bill_key`, `service_key`, `test`, `result`, `unit`, `test_status`, `test_date`, `test_time`, `test_key`) VALUES
(1, 391505942, 474038472, 432554040, 571791316, 'k2tWtCK7zvy5H/rmq5fm301zY3cjzK+24xFfYdEhKCnWiIk=', 'UX3ye3ZS+qAbQ4k232FoSsn7BhcjBczSjIKZ0Rbs6S938MoWZA+jK2g6DuNzOs1Oj1Addw==', 'NwUgKWHsHNVdXVElQKOhmFu89nBhUCIZVW8FUrai0MNlPC0=', 'Present', '2026-09-22', '18:24', 159193993),
(2, 391505942, 474038472, 432554040, 571791316, 'Y0hJUkaYMI6MCcXbkkbUkRFeGl8nKt2/O2OSjqxIxXQBIP4=', 'wrpYADYNxRfVKHA5Af7WmOCUC9wQalIoIxsStHIpWcK3ka/XmNcARdNX+d5ZwXNTL/c=', 'NILL', 'Absent', '2026-09-22', '18:25', 169317046),
(3, 391505942, 474038472, 432554040, 571791316, '7dl2MJfyuFNnZfDi65mKu9UNLXgqWzQr9O++PU3X9Q==', 'lwWm3TYsvBuWcBpVOy/BwyW7dRzvbPNJHq/L0z9iK8353WTs/3M=', 'NILL', 'Absent', '2026-09-22', '18:25', 636102637),
(4, 391505942, 474038472, 432554040, 571791316, '+p55O/MZI6Q7PwS/PHjocqi2/YH5ThxCRd/+BTOPIbclTHStwzVbs48zePk=', 'eA7kAFAkzCUhNY9tTYfOk7w84fOyoVUnuWCRUaFZuJz6WkTiCJ1UHNKF1Vf0tX6tY3Q=', 'VhnSQFYpxyd4v6Vrpwh3yLwsBG/lcn4IZCwBqyoGVT8TIRai', 'Present', '2026-09-22', '18:25', 560124231),
(5, 391505942, 474038472, 432554040, 571791316, 'c/pc3qjCoJ2jTll9unbKH2a+zSNR/HVwdG/SKNy32y+JK9XIahzY2A==', '7+hgdwoKQLcj3QOp6ET/D33TOwqRUk45DHd6mo20o3e9WRwWqZtlVNniDIjRaw==', 'NILL', 'Absent', '2026-09-22', '18:26', 654059582),
(6, 391505942, 474038472, 432554040, 571791316, 'GLQ5vz+0IRnB/CFCuwYZ4AITz4NpN0wqnMs6RtyK9N61WONAVQ==', '49zh1HRsEqOTkY7Z2/3fQRwW4E5iuKwPEDm0FaqOPwcXSR5vnIte24IsaAkOKK441I5PSLE=', 'NILL', 'Absent', '2026-09-22', '18:26', 778190020),
(7, 391505942, 474038472, 432554040, 571791316, 'hhiIkvO6Ti03BYZXDnhMbWfa4rxQaKooMx339JSMWA+jcSgR', 'HqBF5cKe6WDu71adnJyz5lgjgx5oYtI4obDnKXeJxB7nsyFGYejh+PFOAoz1neEb62oVSog=', 'NILL', 'Absent', '2026-09-22', '18:27', 832729391),
(8, 391505942, 474038472, 432554040, 571791316, 'cvUQMfctDUxyG27jhcXHRCEDkoTTQQ9wfbqGEcsfrx1+mE5OKoEbeA==', 'WfeuTC9fv5KUITaWVTgX+T3xcVuZQTsg9Mf8DrhKm+Pdyp1x6YPw+T4ci3K1h1Z7LaCjxZy8mjRqJcUvffY=', 'NILL', 'Present', '2026-09-22', '18:27', 933032667),
(9, 882639106, 474038472, 212577508, 539062318, 'P5hYEQTHnP7PrmNG8F3j9pvbQO9bzMvJjqM1rKg7dw==', 'baku0yqCTA15L/KbiX1TZqTsadSbDBc1XgDwEen9SFYOIX87iTYJVVdzVCvbGd/UA2c3tw==', 'W27DV7hIICsq316l39tUtPlsfwschGUI4zJc/WuyEtcNYVY=', 'Present', '2026-09-25', '12:43', 197353694),
(10, 882639106, 474038472, 212577508, 539062318, 'XLLuMHxse3NPjzsLvjWh5hi7Esfl54l2A8r6xgXNZDLWMRWuIyBCd+XN', 'YleBf5f0MTaL5pP7zd7FXPUN2B6pE1s1QdeeT87WBwyGF3NCOe1bsuNXZobp', 'r7vnNPP1LX8AOSRL5FH/A15PIO+HB4bgo5VANL7Mt4Y=', 'Present', '2026-09-25', '13:26', 562965824),
(11, 882639106, 215170786, 212577508, 539062318, '/rbrS1VeO1fVOJiwh0dJYi307iIQT6Jsf51mReuZtdIpRC6ckw==', '+A3TdyC68bPMCJS9nel3joPhHJ32q9zE8v2larDgOPzCDpDhFztQX6/pd2YV5A==', 'j+EHAh2rBLiBYNOU2AeO/EaM+fzjFBWqGCALozycnFU=', 'Absent', '2026-09-25', '13:31', 874383892),
(12, 882639106, 215170786, 297342186, 734174563, 'Ov1E1XEoUStOGbwJKd5acDj19tETGIgIFT1kxVonGczuVDKn', '/98dpq8p7jg1qN7vEhErz8SVQTmLyX3oUFDEnf/UxxPabilmOr4NbGYNphE=', 'C3BkhIPJ3OnZd+fcRoDTaUapADAoEa7fomGw5h01Bx/0+20=', 'Present', '2026-09-25', '13:32', 419355164);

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
(1, 'BERTHA', 'ISRAEL', 'MOSHA', 'Female', '0712121820', '0756473829', '2022-01-14', 'Mbagala, Temeke, Dar es Salaam', 80, 155, '122/82', 'Admitted', '2026-09-22', '16:47', 391505942, 249374849),
(2, 'AGNES', 'ISRAEL', 'MOSHA', 'Female', '0758473829', '0712121820', '2024-03-16', 'Mbagala, Temeke, Dar es Salaam', 68, 145, '119/78', 'Admitted', '2026-09-22', '16:50', 882639106, 249374849),
(3, 'CALVIN', 'GODLISTEN', 'MAKULE', 'Male', '0712384940', '0756473829', '2024-03-28', 'Mbagala, Temeke, Dar es Salaam', 78, 167, '120/80', 'Admitted', '2026-09-22', '16:51', 667740148, 249374849),
(4, 'CAMILLA', 'CALVIN', 'MAKULE', 'Female', '0760908978', '0645890989', '2023-06-08', 'Mbagala, Temeke, Dar es Salaam', 25, 75, '120/80', 'Admitted', '2026-09-23', '10:51', 939400798, 249374849),
(6, 'STELLA', 'ISRAEL', 'MOSHA', 'Female', '0734567890', '0712121820', '1962-07-01', 'Mbagala, Temeke, Dar es Salaam', NULL, NULL, NULL, 'Admitted', '2026-09-25', '14:18', 741415667, 249374849);

-- --------------------------------------------------------

--
-- Table structure for table `patient_history`
--

CREATE TABLE `patient_history` (
  `history_ID` int(11) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `command` varchar(500) NOT NULL,
  `notes` varchar(1000) DEFAULT NULL,
  `issued_by` int(9) NOT NULL,
  `issued_to` int(9) NOT NULL,
  `amount` int(20) NOT NULL,
  `command_date` varchar(20) NOT NULL,
  `command_time` varchar(10) NOT NULL,
  `status` varchar(20) NOT NULL,
  `fulfill_date` varchar(20) DEFAULT NULL,
  `fulfill_time` varchar(10) DEFAULT NULL,
  `bill_key` int(9) NOT NULL,
  `result_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_history`
--

INSERT INTO `patient_history` (`history_ID`, `patient_key`, `command`, `notes`, `issued_by`, `issued_to`, `amount`, `command_date`, `command_time`, `status`, `fulfill_date`, `fulfill_time`, `bill_key`, `result_key`) VALUES
(1, 391505942, 'Admission', NULL, 249374849, 268495864, 5000, '2026-09-22', '16:47', 'fulfilled', '2026-09-22', '16:55', 461720056, 244252294),
(2, 882639106, 'Admission', NULL, 249374849, 300657125, 30000, '2026-09-22', '16:50', 'fulfilled', '2026-09-22', '17:04', 446972537, 272747869),
(3, 667740148, 'Admission', NULL, 249374849, 711965292, 5000, '2026-09-22', '16:51', 'fulfilled', '2026-09-23', '10:53', 165638837, 757712573),
(4, 391505942, 'Full Blood Picture (FBP)', 'No notes posted!', 268495864, 474038472, 20000, '2026-09-22', '16:55', 'fulfilled', '2026-09-22', '17:01', 432554040, 244252294),
(6, 882639106, 'Urine Test', 'Check for Pregnancy, Cyst and any other urinal infections.', 300657125, 474038472, 5000, '2026-09-22', '17:05', 'fulfilled', '2026-09-22', '17:08', 212577508, 272747869),
(7, 939400798, 'Admission', NULL, 249374849, 268495864, 5000, '2026-09-23', '10:51', 'fulfilled', '2026-09-23', '10:54', 864397578, 492702542),
(8, 882639106, 'Fecal Test', 'No notes posted!', 300657125, 215170786, 5000, '2026-09-25', '13:28', 'fulfilled', '2026-09-25', '13:29', 297342186, 272747869),
(9, 391505942, 'Re-Admission', NULL, 249374849, 300657125, 0, '2026-09-25', '13:47', 'fulfilled', '2026-09-25', '13:54', 332412225, 788690241),
(11, 741415667, 'Admission', NULL, 249374849, 300657125, 40000, '2026-09-25', '14:18', 'fulfilled', '2026-09-25', '14:24', 164356392, 888924406);

-- --------------------------------------------------------

--
-- Table structure for table `results_viewers`
--

CREATE TABLE `results_viewers` (
  `view_ID` int(11) NOT NULL,
  `patient_key` int(9) NOT NULL,
  `admin_key` int(9) NOT NULL,
  `view_token` varchar(64) NOT NULL,
  `view_date` date NOT NULL,
  `view_time` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results_viewers`
--

INSERT INTO `results_viewers` (`view_ID`, `patient_key`, `admin_key`, `view_token`, `view_date`, `view_time`) VALUES
(1, 160228726, 215170786, '9ff561dc62d5ccfbf1ff3f1035ecc4e1b34d09ef0e3d3ec89b7fd628d9e873c0', '2026-09-14', '16:02'),
(2, 160228726, 268495864, 'ba7dc4efb6c8740e90d40f31a334cc864b6236761e6c9226921cbe74bbe97a56', '2026-09-14', '16:06'),
(3, 160228726, 215170786, 'd89553f0e771550e3e416724880b1ff06894151c7f60f744575e24e5237b8e82', '2026-09-15', '15:42'),
(4, 187082570, 268495864, '77161db7692559b67efc8096b02b42da5721c36a28152fbb0861b628ddb2585b', '2026-09-22', '15:51'),
(5, 160228726, 268495864, '841e37e8837cd413878f45870b7ea2eeb8beac85e87324bc9e050a1c450e0c6e', '2026-09-22', '15:51'),
(6, 391505942, 474038472, '5b000c24ab2ac5ef7a0d6ffab0fe7171fc3c0b0674ab62c1f900af160613f003', '2026-09-22', '17:01'),
(7, 882639106, 474038472, 'c885c14cc8a1f742043243286b76ed0cc8a1a23b7d4a2e7dda5d3a919eee528e', '2026-09-22', '17:08'),
(8, 391505942, 268495864, 'f670de9a1db30dd23f2226d51db769ff747c5582bf458315da6b1735736a835c', '2026-09-22', '17:25'),
(9, 391505942, 474038472, 'fbe382e26d5ba22a1810d2910bb5453fba6102c46c8ad1f9855bab6a19757acf', '2026-09-22', '18:24'),
(10, 391505942, 268495864, '6cce88ce441e0418ce5826b119cd85fd4d459a3ebd60bd1a25312e29a657ba3f', '2026-09-22', '18:28'),
(11, 391505942, 268495864, '49fa2c00239f5577395acddc76b514cbdbda4cbb4983506ecd81af444271fb16', '2026-09-23', '10:40'),
(12, 882639106, 268495864, '1b028e8d8b5038ca899b9a3e1dcfbd0cb43c5e47d577791da7ca8280275e4f61', '2026-09-23', '10:45'),
(13, 939400798, 268495864, '4d1466561c71f29c2a8f74ce337bae1225641011b54ea7020ce7c4e75ee26f39', '2026-09-23', '10:54'),
(14, 391505942, 268495864, '9f7721b8312a7478a22a67564b4122c5ca60b5b08cc15352f1f8eab478b41bc0', '2026-09-24', '14:27'),
(15, 391505942, 268495864, '602817db8df8a5e69280dc2e4c50200d5467113a9d4dd666e9e0281cea7e2b5f', '2026-09-24', '14:40'),
(16, 391505942, 268495864, '8741360bf0489d1c77508cfc90ac8c1825b7fa2022121b0dcc36a95b6205c0aa', '2026-09-25', '12:29'),
(17, 391505942, 474038472, 'b1d846b9dcbb401e55291645c76a473d94a697528e5929780f1f4ace1e0626e6', '2026-09-25', '12:35'),
(18, 391505942, 474038472, '0d5be33d5c957041d7891b238aba91b6029de42389fff4c5bf14e6233164cd86', '2026-09-25', '12:36'),
(19, 882639106, 474038472, '7fd11e6a746fc2c23f1bbe9ccffe1520c54e33e0f66c02684169ba5cc07763d3', '2026-09-25', '12:43'),
(20, 882639106, 474038472, '3214b971afe9246cf0291de52e16250cce560fc5df614305be1d52a9bfecb5a0', '2026-09-25', '12:44'),
(21, 882639106, 215170786, '9903b1f1ca40c07b8fdf71f164b4b64f70cfcb8003723fb908262f4491d0bf53', '2026-09-25', '13:29'),
(22, 391505942, 300657125, '3a2b00337921001c002221048270377724c5853bb792092d7e14f950e8cd7f2f', '2026-09-25', '13:54');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_ID` int(11) NOT NULL,
  `service_name` varchar(500) NOT NULL,
  `dept_key` int(9) NOT NULL,
  `service_price` int(20) NOT NULL,
  `service_key` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_ID`, `service_name`, `dept_key`, `service_price`, `service_key`) VALUES
(3, 'Full Blood Picture (FBP)', 529831672, 20000, 571791316),
(4, 'Malaria Test', 529831672, 3000, 316325006),
(5, 'HIV Test', 529831672, 5000, 435363877),
(6, 'Urine Test', 529831672, 5000, 539062318),
(7, 'Fecal Test', 529831672, 5000, 734174563),
(8, 'Child Consultation', 955386173, 30000, 432930604),
(9, 'Women Consultation', 955386173, 40000, 312518012),
(10, 'Admission', 386209801, 50000, 587827238),
(11, 'Admission', 812054837, 5000, 925932288),
(12, 'Re-Admission', 812054837, 0, 446968204),
(13, 'Admission', 955386173, 30000, 328563080),
(14, 'Admission', 458217475, 40000, 121307739);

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
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`dept_ID`);

--
-- Indexes for table `medical_officers`
--
ALTER TABLE `medical_officers`
  ADD PRIMARY KEY (`officer_ID`);

--
-- Indexes for table `medical_results`
--
ALTER TABLE `medical_results`
  ADD PRIMARY KEY (`result_ID`);

--
-- Indexes for table `medical_tests`
--
ALTER TABLE `medical_tests`
  ADD PRIMARY KEY (`test_ID`);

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
-- Indexes for table `results_viewers`
--
ALTER TABLE `results_viewers`
  ADD PRIMARY KEY (`view_ID`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appoint_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `bill_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `dept_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `medical_officers`
--
ALTER TABLE `medical_officers`
  MODIFY `officer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `medical_results`
--
ALTER TABLE `medical_results`
  MODIFY `result_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `medical_tests`
--
ALTER TABLE `medical_tests`
  MODIFY `test_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patient_history`
--
ALTER TABLE `patient_history`
  MODIFY `history_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `results_viewers`
--
ALTER TABLE `results_viewers`
  MODIFY `view_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
