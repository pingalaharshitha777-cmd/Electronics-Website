-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 04, 2024 at 10:41 AM
-- Server version: 10.11.8-MariaDB-cll-lve
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u427760526_udayan`
--

-- --------------------------------------------------------

--
-- Table structure for table `phonepe`
--

CREATE TABLE `phonepe` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `transaction_id` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phonepe`
--

INSERT INTO `phonepe` (`id`, `fullname`, `phone`, `address`, `amount`, `payment_date`, `transaction_id`) VALUES
(1, 'RAAM', 'RAAM', 'RAAM', 120, '2024-08-15 13:34:13', 'T2408151333575687563910'),
(2, 'SHIB', '9239412412', 'ANDUL', 1, '2024-08-15 13:47:07', 'T2408151346463267563418'),
(3, 'Rajesh', '1231', 'a@gmail.com', 1, '2024-08-15 18:57:10', 'T2408151852402967563486'),
(4, 'Rajesh', '1231', 'a@gmail.com', 1, '2024-08-15 18:58:05', 'T2408151852402967563486'),
(5, 'MANDIRA MANDAL', '9903804237', 'Howrah', 1, '2024-08-15 23:05:12', 'T2408152304177107563026'),
(6, 'Harshitha Pingala', '9163939427', 'howrah', 120, '2024-08-18 19:54:00', 'T2408181952535377563080'),
(7, 'Tutul Sen', 'Ttt', '31/32 BOTANICALB GARDEN ROAD,SIBPUR,HOWRAH-711103', 99, '2024-08-27 23:11:30', 'T2408272310539304941649');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `phonepe`
--
ALTER TABLE `phonepe`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `phonepe`
--
ALTER TABLE `phonepe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
