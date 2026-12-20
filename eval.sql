-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 06:35 AM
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
-- Database: `eval`
--

-- --------------------------------------------------------

--
-- Table structure for table `plants`
--

CREATE TABLE `plants` (
  `p_name` varchar(100) DEFAULT NULL,
  `b_name` varchar(100) DEFAULT NULL,
  `p_category` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `sunrequire` varchar(100) DEFAULT NULL,
  `waterfreq` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `date` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plants`
--

INSERT INTO `plants` (`p_name`, `b_name`, `p_category`, `price`, `quantity`, `sunrequire`, `waterfreq`, `email`, `date`) VALUES
('Rose', 'Rosemary', 'flower', 12000, 5, 'large', 'med', 'tom@gmail.com', 2026),
('Jasmine', 'jasemary', 'flower', 17000, 9, 'med', 'huge', 'harry@gmail.com', 2026),
('sunflower', 'mustard flower', 'plant', 19982, 20, 'huge', 'low', 'peter@gmail.com', 2026),
('lily', 'lilmary', 'flower', 25000, 15, 'large', 'regular', 'james@gmail.com', 2026);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phoneno` int(11) DEFAULT NULL,
  `DOB` int(11) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `accounttype` varchar(100) DEFAULT NULL,
  `prefcontact` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`fullname`, `email`, `password`, `phoneno`, `DOB`, `address`, `city`, `accounttype`, `prefcontact`) VALUES
('Rajveer ', 'rajveerssingh280@gmail.com', '$2y$10$jlyz0vhhJEPd.D4RMJSF0uRDBk9TSnJQuVtktcsCv2E7LlJW/eNcu', 2147483647, 2004, 'Vasant Utsav ,Rakhee F -801,Kandivali East', '', 'fixed', 'father');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
