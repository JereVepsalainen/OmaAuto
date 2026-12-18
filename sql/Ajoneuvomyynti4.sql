-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Isäntä: db
-- Luontiaika: 16.12.2026 klo 09:21
-- Palvelimen versio: 8.0.46
-- PHP-versio 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Tietokanta: `Ajoneuvomyynti`
--

-- --------------------------------------------------------

--
-- Rakenne taululle `Ajoneuvolajit`
--

CREATE TABLE `Ajoneuvolajit` (
  `AjoneuvolajiID` int NOT NULL,
  `laji` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Vedos taulusta `Ajoneuvolajit`
--

INSERT INTO `Ajoneuvolajit` (`AjoneuvolajiID`, `laji`) VALUES
(1, 'Henkil?auto');

-- --------------------------------------------------------

--
-- Rakenne taululle `Autot`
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
  `julkpaiva` timestamp NOT NULL,
  `maakunta` varchar(50) NOT NULL,
  `kuva` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Vedos taulusta `Autot`
--

INSERT INTO `Autot` (`autoID`, `ajoneuvolaji`, `merkki`, `malli`, `vuosimalli`, `hinta`, `osoite`, `kauppatila`, `kunto`, `vimhuolto`, `omistaja`, `moottoritilavuus`, `mittarilukema`, `vetotapa`, `vari`, `lisatieto`, `vaihteisto`, `julkpaiva`, `maakunta`, `kuva`) VALUES
(1, 1, 1, 1, 2018, 18900.00, NULL, 'myynnissä', 'Hyvä', '2025-08-15', 1, 18, 98000, 'etuveto', 'hopea', 'Luotettava ja hyvin huollettu testiauto.', 'Automaatti', '2026-12-11', 'uusimaa', NULL),
(2, 1, 2, 2, 2020, 32900.00, NULL, 'myynnissä', 'Erinomainen', '2026-03-20', 1, 20, 76000, 'etuveto', 'musta', 'Tilava farmari testik?ytt??n.', 'Automaatti', '2026-12-11', 'pirkanmaa', NULL),
(3, 1, 3, 3, 2016, 12900.00, NULL, 'myynnissä', 'Kohtalainen', '2025-11-02', 1, 14, 142000, 'etuveto', 'sininen', 'Edullinen ja k?yt?nn?llinen testiauto.', 'Manuaali', '2026-12-11', 'varsinais-suomi', NULL);

-- --------------------------------------------------------

--
-- Rakenne taululle `Kayttaja`
--

CREATE TABLE `Kayttaja` (
  `kayttajaID` int NOT NULL,
  `etunimi` varchar(50) NOT NULL,
  `sukunimi` varchar(80) NOT NULL,
  `sahkoposti` varchar(100) NOT NULL,
  `salasana` varchar(255) NOT NULL,
  `rooli` varchar(20) NOT NULL DEFAULT 'kayttaja',
  `aktiivinen` tinyint(1) NOT NULL DEFAULT '1',
  `pfp` varchar(255) NULL,
  `teema` varchar(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Vedos taulusta `Kayttaja`
--

INSERT INTO `Kayttaja` (`kayttajaID`, `etunimi`, `sukunimi`, `sahkoposti`, `salasana`, `rooli`, `aktiivinen`) VALUES
(1, 'Admin', 'Admin', 'admin.ad@gmail.com', '$2y$10$uM3dyp3wSptEiqzB/UDxE.E25bPdAp8HK9.7peJQhTLuHT7hH3YYi', 'admin', 1),
(2, 'pasi', 'pasi', 'pasi@gmail.com', '$2y$10$MGZeghsl.0bK/nCOINvUP.u9c0PRCkZZ9he4gU1jiUhECHztl.ncC', 'kayttaja', 1);

-- --------------------------------------------------------

--
-- Rakenne taululle `Malli`
--

CREATE TABLE `Malli` (
  `malliID` int NOT NULL,
  `malli` varchar(50) NOT NULL,
  `merkki` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Vedos taulusta `Malli`
--

INSERT INTO `Malli` (`malliID`, `malli`, `merkki`) VALUES
(1, 'Corolla', 1),
(2, 'V60', 2),
(3, 'Golf', 3);

-- --------------------------------------------------------

--
-- Rakenne taululle `Merkki`
--

CREATE TABLE `Merkki` (
  `merkkiID` int NOT NULL,
  `merkki` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Vedos taulusta `Merkki`
--

INSERT INTO `Merkki` (`merkkiID`, `merkki`) VALUES
(1, 'Toyota'),
(2, 'Volvo'),
(3, 'Volkswagen');

-- --------------------------------------------------------

--
-- Rakenne taululle `Viestiryhma`
--

CREATE TABLE `Viestiryhma` (
  `viestiID` int NOT NULL,
  `kayttaja1ID` int NOT NULL,
  `kayttaja2ID` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Rakenne taululle `Viestit`
--

CREATE TABLE `Viestit` (
  `viestiID` int NOT NULL,
  `ryhmaID` int NOT NULL,
  `viesti` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `lahettajaID` int DEFAULT NULL,
  `tila` varchar(20) DEFAULT NULL,
  `aika` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indeksit taulukolle `Ajoneuvolajit`
--
ALTER TABLE `Ajoneuvolajit`
  ADD PRIMARY KEY (`AjoneuvolajiID`);

--
-- Indeksit taulukolle `Autot`
--
ALTER TABLE `Autot`
  ADD PRIMARY KEY (`autoID`),
  ADD KEY `omistaja` (`omistaja`),
  ADD KEY `merkki` (`merkki`),
  ADD KEY `malli` (`malli`),
  ADD KEY `ajoneuvolaji` (`ajoneuvolaji`);

--
-- Indeksit taulukolle `Kayttaja`
--
ALTER TABLE `Kayttaja`
  ADD PRIMARY KEY (`kayttajaID`);

--
-- Indeksit taulukolle `Malli`
--
ALTER TABLE `Malli`
  ADD PRIMARY KEY (`malliID`),
  ADD KEY `merkki` (`merkki`);

--
-- Indeksit taulukolle `Merkki`
--
ALTER TABLE `Merkki`
  ADD PRIMARY KEY (`merkkiID`);

--
-- Indeksit taulukolle `Viestiryhma`
--
ALTER TABLE `Viestiryhma`
  ADD PRIMARY KEY (`viestiID`),
  ADD KEY `fk_kayttaja1ID` (`kayttaja1ID`),
  ADD KEY `fk_kayttaja2ID` (`kayttaja2ID`);

--
-- Indeksit taulukolle `Viestit`
--
ALTER TABLE `Viestit`
  ADD PRIMARY KEY (`viestiID`),
  ADD KEY `fk_lahettaja` (`lahettajaID`),
  ADD KEY `fk_ryhma` (`ryhmaID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Ajoneuvolajit`
--
ALTER TABLE `Ajoneuvolajit`
  MODIFY `AjoneuvolajiID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Autot`
--
ALTER TABLE `Autot`
  MODIFY `autoID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Kayttaja`
--
ALTER TABLE `Kayttaja`
  MODIFY `kayttajaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Malli`
--
ALTER TABLE `Malli`
  MODIFY `malliID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Merkki`
--
ALTER TABLE `Merkki`
  MODIFY `merkkiID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Viestiryhma`
--
ALTER TABLE `Viestiryhma`
  MODIFY `viestiID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Viestit`
--
ALTER TABLE `Viestit`
  MODIFY `viestiID` int NOT NULL AUTO_INCREMENT;

--
-- Rajoitteet vedostauluille
--

--
-- Rajoitteet taululle `Autot`
--
ALTER TABLE `Autot`
  ADD CONSTRAINT `Autot_ibfk_1` FOREIGN KEY (`omistaja`) REFERENCES `Kayttaja` (`kayttajaID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `Autot_ibfk_2` FOREIGN KEY (`merkki`) REFERENCES `Merkki` (`merkkiID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `Autot_ibfk_3` FOREIGN KEY (`malli`) REFERENCES `Malli` (`malliID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `Autot_ibfk_4` FOREIGN KEY (`ajoneuvolaji`) REFERENCES `Ajoneuvolajit` (`AjoneuvolajiID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Rajoitteet taululle `Malli`
--
ALTER TABLE `Malli`
  ADD CONSTRAINT `Malli_ibfk_1` FOREIGN KEY (`merkki`) REFERENCES `Merkki` (`merkkiID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Rajoitteet taululle `Viestiryhma`
--
ALTER TABLE `Viestiryhma`
  ADD CONSTRAINT `fk_kayttaja1ID` FOREIGN KEY (`kayttaja1ID`) REFERENCES `Kayttaja` (`kayttajaID`),
  ADD CONSTRAINT `fk_kayttaja2ID` FOREIGN KEY (`kayttaja2ID`) REFERENCES `Kayttaja` (`kayttajaID`);

--
-- Rajoitteet taululle `Viestit`
--
ALTER TABLE `Viestit`
  ADD CONSTRAINT `fk_lahettaja` FOREIGN KEY (`lahettajaID`) REFERENCES `Kayttaja` (`kayttajaID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_ryhma` FOREIGN KEY (`ryhmaID`) REFERENCES `Viestiryhma` (`viestiID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
CREATE TABLE `Kommentit` (
  `kommentti_id` int NOT NULL,
  `kuka_id` int NOT NULL,
  `kenelle_id` int NOT NULL,
  `kommentti` text NOT NULL,
  `arvio` int NOT NULL,
  `aika` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Vedos taulusta `Kommentit`
--

INSERT INTO `Kommentit` (`kommentti_id`, `kuka_id`, `kenelle_id`, `kommentti`, `arvio`, `aika`) VALUES
(1, 2, 1, 'Nopeat vastaukset ja selkeät tiedot autosta, kaupa...', 5, '2026-12-10 14:22:00'),
(2, 1, 2, 'Asiallinen ostaja ja sovitut ajat pitivät täysin p...', 5, '2026-12-16 09:45:00');

--
-- Indexes for dumped tables
--

--
-- Indeksit taulukolle `Kommentit`
--
ALTER TABLE `Kommentit`
  ADD PRIMARY KEY (`kommentti_id`),
  ADD KEY `kenelle_id` (`kenelle_id`),
  ADD KEY `kuka_id` (`kuka_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Kommentit`
--
ALTER TABLE `Kommentit`
  MODIFY `kommentti_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Rajoitteet vedostauluille
--

--
-- Rajoitteet taululle `Kommentit`
--
ALTER TABLE `Kommentit`
  ADD CONSTRAINT `Kommentit_ibfk_1` FOREIGN KEY (`kenelle_id`) REFERENCES `Kayttaja` (`kayttajaID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `Kommentit_ibfk_2` FOREIGN KEY (`kuka_id`) REFERENCES `Kayttaja` (`kayttajaID`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;
