-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2025 at 06:54 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `geonails_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `service` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `service`, `date`, `time`) VALUES
(1, '', '', '', '0000-00-00', '00:00:00'),
(2, '', '', '', '0000-00-00', '00:00:00'),
(3, 'Georgiana', 'georgianacozma54@yahoo.com', 'Gel Nails', '2025-09-25', '15:25:00'),
(4, 'Georgiana', 'georgianacozma54@yahoo.com', 'Gel Nails', '2025-09-25', '15:25:00'),
(5, 'Georgiana', 'georgianacozma54@yahoo.com', 'Gel Nails', '2025-09-25', '15:25:00'),
(6, 'Georgiana', 'georgianacozma54@yahoo.com', 'Gel Nails', '2025-09-25', '14:39:00'),
(7, 'Amalia', 'amalia.19@yahoo.com', 'Infill', '2025-09-24', '19:23:00'),
(8, 'Gabriela', 'gabriela22@yahoo.com', 'Gel Nails', '2025-09-30', '19:06:00'),
(9, 'Ana', 'anamaria17@yahoo.com', 'Gel Nails', '2025-09-24', '20:03:00'),
(10, 'geo', 'sadsf@gmail.com', 'Infill', '2025-09-24', '19:40:00'),
(11, 'Cristina', 'dgfg@gmail.com', 'Gel Nails', '2025-09-27', '21:06:00'),
(12, 'Georgiana', 'georgianacozma54@yahoo.com', 'Nail Art', '2025-10-08', '04:21:00'),
(13, 'Amalia', 'amalia.19@yahoo.com', 'Infill', '2025-09-27', '04:26:00'),
(14, 'geo', 'sadsf@gmail.com', 'Gel Nails', '2025-10-07', '03:31:00'),
(15, 'geo', 'georgianacozma54@yahoo.com', 'Gel Nails', '2025-10-12', '17:46:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
