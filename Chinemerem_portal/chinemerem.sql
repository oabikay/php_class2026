-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 02:50 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chinemerem`
--

-- --------------------------------------------------------

--
-- Table structure for table `chinemerem`
--

CREATE TABLE `chinemerem` (
  `id` int(10) NOT NULL,
  `firstname` varchar(80) NOT NULL,
  `lastname` varchar(80) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `state` varchar(50) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `username` varchar(80) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chinemerem`
--

INSERT INTO `chinemerem` (`id`, `firstname`, `lastname`, `email`, `phone`, `state`, `gender`, `dob`, `username`, `password`) VALUES
(1, 'Chinemerem', 'Ogbonna', 'schinemerem173@gmail.com', '080372362632', 'Lagos', 'Male', '2026-12-16', 'chinemerem', ''),
(2, 'Chinemerem', 'Ogbonna', 'schinemerem173@gmail.com', '080372362632', 'Lagos', 'Male', '2026-12-16', 'chinemerem', 'Ogbonna&Chinemerem');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chinemerem`
--
ALTER TABLE `chinemerem`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chinemerem`
--
ALTER TABLE `chinemerem`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
