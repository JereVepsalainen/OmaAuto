-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Generation Time: Dec 06, 2026 at 05:16 PM
-- Server version: 8.0.46
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Ajoneuvomyynti`
--

-- --------------------------------------------------------

--
-- Table structure for table `Ajoneuvolajit`
--

CREATE TABLE `Ajoneuvolajit` (
  `AjoneuvolajiID` int NOT NULL,
  `laji` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Autot`
--

CREATE TABLE `Autot` (
  `autoID` int NOT NULL,
  `ajoneuvolaji` int NOT NULL,
  `merkki` int NOT NULL,
  `malli` int DEFAULT NULL,
  `vuosimalli` int NOT NULL,
  `hinta` double(10,2) NOT NULL,
  `osoite` varchar(100) DEFAULT NULL,
  `kauppatila` varchar(25) NOT NULL,
  `kunto` varchar(25) NOT NULL,
  `vimhuolto` date DEFAULT NULL,
  `omistaja` int NOT NULL,
  `moottoritilavuus` int NOT NULL,
  `mittarilukema` int NOT NULL,
  `vetotapa` varchar(30) NOT NULL,
  `vari` varchar(30) NOT NULL,
  `lisatieto` varchar(255) NOT NULL,
  `vaihteisto` varchar(30) NOT NULL,
  `julkpaiva` date NOT NULL,
  `maakunta` varchar(50) NOT NULL,
  `kuva` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Kayttaja`
--

CREATE TABLE `Kayttaja` (
  `kayttajaID` int NOT NULL,
  `etunimi` varchar(50) NOT NULL,
  `sukunimi` varchar(80) NOT NULL,
  `sahkoposti` varchar(100) NOT NULL,
  `salasana` varchar(255) NOT NULL,
  `rooli` varchar(20) NOT NULL DEFAULT 'kayttaja',
  `aktiivinen` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Kayttaja`
--

INSERT INTO `Kayttaja` (`kayttajaID`, `etunimi`, `sukunimi`, `sahkoposti`, `salasana`, `rooli`, `aktiivinen`) VALUES
(1, 'Admin', 'Admin', 'admin.ad@gmail.com', '$2y$10$uM3dyp3wSptEiqzB/UDxE.E25bPdAp8HK9.7peJQhTLuHT7hH3YYi', 'admin', 1);

-- --------------------------------------------------------

--
-- Table structure for table `Malli`
--

CREATE TABLE `Malli` (
  `malliID` int NOT NULL,
  `malli` varchar(50) NOT NULL,
  `merkki` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Merkki`
--

CREATE TABLE `Merkki` (
  `merkkiID` int NOT NULL,
  `merkki` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Ajoneuvolajit`
--
ALTER TABLE `Ajoneuvolajit`
  ADD PRIMARY KEY (`AjoneuvolajiID`);

--
-- Indexes for table `Autot`
--
ALTER TABLE `Autot`
  ADD PRIMARY KEY (`autoID`),
  ADD KEY `omistaja` (`omistaja`),
  ADD KEY `merkki` (`merkki`),
  ADD KEY `malli` (`malli`),
  ADD KEY `ajoneuvolaji` (`ajoneuvolaji`);

--
-- Indexes for table `Kayttaja`
--
ALTER TABLE `Kayttaja`
  ADD PRIMARY KEY (`kayttajaID`);

--
-- Indexes for table `Malli`
--
ALTER TABLE `Malli`
  ADD PRIMARY KEY (`malliID`),
  ADD KEY `merkki` (`merkki`);

--
-- Indexes for table `Merkki`
--
ALTER TABLE `Merkki`
  ADD PRIMARY KEY (`merkkiID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Ajoneuvolajit`
--
ALTER TABLE `Ajoneuvolajit`
  MODIFY `AjoneuvolajiID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Autot`
--
ALTER TABLE `Autot`
  MODIFY `autoID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Kayttaja`
--
ALTER TABLE `Kayttaja`
  MODIFY `kayttajaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Malli`
--
ALTER TABLE `Malli`
  MODIFY `malliID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Merkki`
--
ALTER TABLE `Merkki`
  MODIFY `merkkiID` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Autot`
--
ALTER TABLE `Autot`
  ADD CONSTRAINT `Autot_ibfk_1` FOREIGN KEY (`omistaja`) REFERENCES `Kayttaja` (`kayttajaID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `Autot_ibfk_2` FOREIGN KEY (`merkki`) REFERENCES `Merkki` (`merkkiID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `Autot_ibfk_3` FOREIGN KEY (`malli`) REFERENCES `Malli` (`malliID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `Autot_ibfk_4` FOREIGN KEY (`ajoneuvolaji`) REFERENCES `Ajoneuvolajit` (`AjoneuvolajiID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `Malli`
--
ALTER TABLE `Malli`
  ADD CONSTRAINT `Malli_ibfk_1` FOREIGN KEY (`merkki`) REFERENCES `Merkki` (`merkkiID`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
