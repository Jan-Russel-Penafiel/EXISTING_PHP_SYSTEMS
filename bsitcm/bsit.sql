-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2024 at 07:24 AM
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
-- Database: `bsit`
--

-- --------------------------------------------------------

--
-- Table structure for table `bsit`
--

CREATE TABLE `bsit` (
  `Num` varchar(11) DEFAULT NULL,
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
('0', 'ACOB', 'SAPAIDA', 'K.', 29195, '09530716108', 'Female', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'ALIAWAN', 'PRINCESS KATE', 'P.', 29137, '09682410270', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'AMOGUIS', 'JASPHERJOHN', 'C.', 29110, '09317102542', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'ASUNCION', 'GREMAE', 'A.', 29130, '09915381739', 'Male', 19, 'Iglesia Ni Cristo', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'BAUTISTA', 'REYNALYN', 'D.', 29151, '09187194866', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'BETITA', 'EFREN', 'B.', 29039, '09756164794', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'CABANTE', 'JESSA MAE', 'L.', 29141, '09706781051', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'CABILITASAN', 'JEY RADZ', 'C.', 29206, '09206332982', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'CASA', 'BRICKA', 'S.', 29095, '09362470125', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'CHIVA', 'KYSHA OLEN', 'L.', 29560, '09512621409', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'DAYOC', 'TEDDY JOHN PAUL', 'S.', 29128, '09159641834', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'DEGAMO', 'RENZ', 'F.', 29453, '09367503595', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'DECENA', 'JOHN', 'F.', 29999, '09999999999', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'DEITA', 'BABY JEAN', 'K.', 29165, '09654514467', 'Female', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'DELEGENCIA', 'RODRIGO', 'S.', 29121, '09168444803', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'DOLORMENTE', 'ALYSSANDRA', 'S.', 29117, '09652058585', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'DUMA-AN', 'CHRISTINE JOY', 'D.', 29177, '09993050978', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'GALVE', 'NICHOLEN GRACE', 'F.', 29219, '09057275300', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'GARDOSE', 'CHADY LAURENCE', 'D.', 29106, '09691875308', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'GONZAGA', 'RUVI KASSANDRA ANGELA', 'C.', 29224, '09950256679', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'JAMANDRE', 'JOHN LLOYD', 'A.', 29187, '09530922428', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'LALANTACON', 'JAYMAR', 'M.', 29129, '09686441005', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'LASANAS', 'PRECIOUS LORAINE', 'G.', 29099, '09514691678', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'LEONES', 'CLAIJANE', 'H.', 29062, '0957027556429', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'LUSOD', 'MOHEM', 'H.', 29210, '09758629431', 'Male', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'MACULADA', 'QUEENCILL JOY', 'P.', 29192, '09755789706', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'MAKALMA', 'HALIMA', 'A.', 29167, '09367717059', 'Female', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'NOBLEZA', 'JOY MARIE', 'S.', 29101, '09091445437', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'PAGDATO', 'KARL MARLOU', 'D.', 29140, '09814168290', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'PEREZ', 'CHERRY MAE', 'C.', 29184, '09631461145', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'PEÑAFIEL', 'JAN RUSSEL', 'E.', 29154, '09677726912', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'ROJAS', 'CEZAR IAN', 'M.', 29190, '09364332201', 'Male', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'SUCALDITO', 'MIKYLA', 'F.', 29717, '09090739075', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'TUMANDAY', 'MICA', 'A.', 29223, '09264997990', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'TUMANON', 'IVY JOY', 'C.', 29174, '09069210406', 'Female', 19, 'Catholic', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
('0', 'ZACARIA', 'SAMRA', 'U.', 29161, '09754602349', 'Female', 19, 'Muslim', 'Region XII', 'Bachelor of Science in Information Techanology', 'Officially Enrolled'),
(NULL, 'Russel Peñafiel', 'Jan', '', 0, '09677726912', '', 0, '', 'South Cotabato', '', ''),
(NULL, 'Russel Peñafiel', 'Jan', '', 0, '09677726912', '', 0, '', 'South Cotabato', '', '');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
