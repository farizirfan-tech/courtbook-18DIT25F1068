-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 03:54 AM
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
-- Database: `courtbook`
--

-- --------------------------------------------------------

--
-- Table structure for table `courts`
--

CREATE TABLE `courts` (
  `id` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `type` varchar(30) NOT NULL,
  `normalRate` decimal(6,2) NOT NULL,
  `peakRate` decimal(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courts`
--

INSERT INTO `courts` (`id`, `name`, `type`, `normalRate`, `peakRate`) VALUES
('C01', 'Badminton A', 'Badminton', 10.00, 15.00),
('C02', 'Badminton B', 'Badminton', 10.00, 15.00),
('C03', 'Futsal A', 'Futsal', 40.00, 60.00),
('C04', 'Bola Tampar A', 'Bola Tampar', 15.00, 20.00),
('C05', 'Sepak Takraw A', 'Sepak Takraw', 12.00, 18.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `email` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`email`, `name`, `hash`) VALUES
('ali@example.com', 'Ali bin Abu', '$2y$12$57nXYPZ5LOUREmi6tREIp.8ZuJIO0YkOKUIhiMVPZIFKEM4KApMFC'),
('hafiz@example.com', 'Hafiz Rahman', '$2y$12$0vqRrqC15E3IY655tklUSur9nq3gkWjtApbK9zz6FPm8m667ugUlW'),
('siti@example.com', 'Siti Aminah', '$2y$12$VJee3ary7Ns62mxb3vG.uu/QM8l.sQ3wp4AE4FWBSryCjipp7knlu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courts`
--
ALTER TABLE `courts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
