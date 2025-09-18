-- Restaurant Table Booking System (RTBS)
-- SQL Database Setup File
-- Generation Time: Sep 17, 2025
-- A clean and robust script for creating the necessary database and tables.

-- Set server configurations for compatibility
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rtbs_db`
--
CREATE DATABASE IF NOT EXISTS `rtbs_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rtbs_db`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
-- Stores login credentials for administrators.
--
CREATE TABLE IF NOT EXISTS `admin` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) UNIQUE DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Password` varchar(200) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping default data for table `admin`
-- This creates a default administrator so you can log in for the first time.
-- Username: admin
-- Password: test
--
INSERT INTO `admin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'Admin', 'admin', 1234567890, 'admin@test.com', 'f925916e2754e5e03f75dd58a5733251', '2025-09-17 12:00:00')
ON DUPLICATE KEY UPDATE `AdminName`='Admin', `UserName`='admin', `Password`='f925916e2754e5e03f75dd58a5733251';


-- --------------------------------------------------------

--
-- Table structure for table `bookings`
-- Stores all customer booking information.
--
CREATE TABLE IF NOT EXISTS `bookings` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `booking_no` varchar(100) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` bigint(10) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `no_of_adults` int(11) DEFAULT NULL,
  `no_of_children` int(11) DEFAULT NULL,
  `posting_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'New',
  `remark` varchar(255) DEFAULT NULL,
  `updation_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`ID`),
  KEY `booking_no` (`booking_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tables`
-- Stores the list of available restaurant tables.
--
CREATE TABLE IF NOT EXISTS `tables` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `table_no` varchar(100) DEFAULT NULL,
  `added_by` varchar(100) DEFAULT 'Admin',
  `creation_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Finalizing the transaction
--
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
