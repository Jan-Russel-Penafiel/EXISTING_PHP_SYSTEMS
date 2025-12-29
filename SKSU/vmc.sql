-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2024 at 07:25 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vmc`
--

-- --------------------------------------------------------

--
-- Table structure for table `bsit`
--

CREATE TABLE `bsit` (
  `Num` int(11) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `MiddleInitial` varchar(4) NOT NULL,
  `IDNumber` int(5) NOT NULL,
  `MobileNumber` varchar(15) NOT NULL,
  `Sex` varchar(50) NOT NULL,
  `Age` int(2) DEFAULT NULL,
  `Religion` varchar(40) DEFAULT NULL,
  `Region` varchar(50) DEFAULT NULL,
  `Course_Curriculum` varchar(50) NOT NULL,
  `Remarks` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bsit`
--

INSERT INTO `bsit` (`Num`, `LastName`, `FirstName`, `MiddleInitial`, `IDNumber`, `MobileNumber`, `Sex`, `Age`, `Religion`, `Region`, `Course_Curriculum`, `Remarks`) VALUES
(1, 'Acob', 'Sapaida', 'K.', 29195, '09530716108', 'Female', 191, 'Muslim', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(2, 'Aliawan', 'Princess Kate', 'P.', 29137, '09682410270', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(3, 'Amoguis', 'Jaspherjohn', 'C.', 29110, '09317102542', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(4, 'Asuncion', 'Gremae', 'A.', 29130, '09915381739', 'Male', 19, 'Iglesia Ni Cristo', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(5, 'Bautista', 'Reynalyn', 'D.', 29151, '09187194866', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(6, 'Betita', 'Efren', 'B.', 29039, '09756164794', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(7, 'Cabante', 'Jessa Mae', 'L.', 29141, '09706781051', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(8, 'Cabilitasan', 'Jey Radz', 'C.', 29206, '09206332982', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(9, 'Casa', 'Bricka', 'S.', 29095, '09362470125', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(10, 'Dayoc', 'Teddy John Paul', 'S.', 29128, '09159641834', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(11, 'Decena', 'John', 'F.', 29999, '09999999999', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(12, 'Degamo', 'Renz', 'F.', 29453, '09367503595', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(13, 'Deita', 'Baby Jean', 'K.', 29165, '09654514467', 'Female', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(14, 'Delegencia', 'Rodrigo', 'S.', 29121, '09168444803', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(15, 'Dolormente', 'Alyssandra', 'S.', 29117, '09652058585', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(16, 'Duma-an', 'Christine Joy', 'D.', 29177, '09993050978', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(17, 'Galve', 'Nicholen Grace', 'F.', 29219, '09057275300', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(18, 'Gardose', 'Chady Laurence', 'D.', 29106, '09691875308', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(19, 'Gonzaga', 'Ruvi Kassandra Angela', 'C.', 29224, '09950256679', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(20, 'Jamandre', 'John Lloyd', 'A.', 29187, '09530922428', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(21, 'Lalantacon', 'Jaymar', 'M.', 29129, '09686441005', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(22, 'Lasanas', 'Precious Loraine', 'G.', 29099, '09514691678', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(23, 'Leones', 'ClaiJane', 'H.', 29062, '09570275564', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(24, 'Lusod', 'Mohem', 'H.', 29210, '09758629431', 'Male', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(25, 'Maculada', 'Queencill Joy', 'P.', 29192, '09755789706', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(26, 'Makalma', 'Halima', 'A.', 29167, '09367717059', 'Female', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(27, 'Nobleza', 'Joy Marie', 'S.', 29101, '09091445437', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(28, 'Pagdato', 'Karl Marlou', 'D.', 29140, '09814168290', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(29, 'Peñafiel1', 'Jan Russel', 'E.', 29154, '09677726912', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(30, 'Perez', 'Cherry Mae', 'C.', 29184, '09631461145', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(31, 'Rojas', 'Cezar Ian', 'M.', 29190, '09364332201', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(32, 'Sucaldito', 'Mikyla', 'F.', 29717, '09090739075', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(33, 'Tumanday', 'Mica', 'A.', 29223, '09264997990', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(34, 'Tumanon', 'Ivy Joy', 'C.', 29174, '09069210406', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(35, 'Zacaria', 'Samra', 'U.', 29161, '09754602349', 'Female', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Technology', 'Officially Enrolled'),
(197, 'Russel Peñafiel', 'Jan', 'E', 29154, '09677726912', 'Female', 13, 'Catholic', 'South Cotabato', 'BSIT', 'Enrroled'),
(200, 'Russel Peñafiel', 'Jan', 'adas', 24, '09677726912', '23132', 3213, '131ad', 'South Cotabato', 'ada', 'adsa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bsit`
--
ALTER TABLE `bsit`
  ADD PRIMARY KEY (`Num`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bsit`
--
ALTER TABLE `bsit`
  MODIFY `Num` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
