-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 08, 2026 at 02:57 PM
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
-- Database: `emergancy`
--

-- --------------------------------------------------------

--
-- Table structure for table `emergency side`
--

CREATE TABLE `emergency side` (
  `Id` int(11) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `phone` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency side`
--

INSERT INTO `emergency side` (`Id`, `Name`, `Address`, `phone`) VALUES
(1, 'security threats', 'Ibrahim Al-Khoury Barracks, Adeeb Ishaq Street, Achrafieh, Beirut.', '+961 1 4'),
(2, 'hazardous material releases,', 'Grand Serail (Prime Minister’s Office), Riad El Solh, Beirut.', '+961 1 9'),
(3, 'Fire', 'General Directorate of Civil Defense, Sami el Solh Street, Beirut (near the Palace of Justice).', '175'),
(4, 'Public Health Crises', 'Bir Hassan, Jnah (Next to Ogero), Beirut.', '+961 1 8');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE `request` (
  `Idr` int(11) NOT NULL,
  `Iduser` int(11) NOT NULL,
  `Idemergancy` int(11) NOT NULL,
  `rtype` varchar(11) NOT NULL,
  `Address` varchar(30) NOT NULL,
  `Discription` varchar(100) NOT NULL,
  `Proirity` varchar(10) NOT NULL,
  `Statuse` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `Idus` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(10) NOT NULL,
  `address` varchar(100) NOT NULL,
  `phone` varchar(8) NOT NULL,
  `bloodtype` char(1) NOT NULL,
  `gender` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`Idus`, `username`, `email`, `password`, `address`, `phone`, `bloodtype`, `gender`) VALUES
(5, 'sara@edu.lb', 'sara@gmail.com', '$2y$10$myc', 'Ballbek', '81642103', 'O', 'f'),
(6, 'ali1234', 'ali@gamil.com', '$2y$10$CSK', 'zahleh', '12345678', 'A', 'm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `emergency side`
--
ALTER TABLE `emergency side`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`Idr`),
  ADD KEY `Id user` (`Iduser`),
  ADD KEY `Id emg` (`Idemergancy`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`Idus`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `request`
--
ALTER TABLE `request`
  MODIFY `Idr` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `Idus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `request`
--
ALTER TABLE `request`
  ADD CONSTRAINT `request_ibfk_1` FOREIGN KEY (`Iduser`) REFERENCES `user` (`idus`) ON UPDATE CASCADE,
  ADD CONSTRAINT `request_ibfk_2` FOREIGN KEY (`Idemergancy`) REFERENCES `emergency side` (`Id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
