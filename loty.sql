-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2025 at 02:11 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `loty`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `kontakt`
--

CREATE TABLE `kontakt` (
  `id_wiadomosci` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `temat` varchar(255) NOT NULL,
  `wiadomosc` varchar(255) NOT NULL,
  `dataWyslania` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `kontakt`
--

INSERT INTO `kontakt` (`id_wiadomosci`, `email`, `temat`, `wiadomosc`, `dataWyslania`) VALUES
(1, 'hades@gmail.com', 'TEST', 'mjnhbgytfghjsdnchb uhxjkmndhyusgd sjkzdnhbyugctfsbcyuh h deucahsjzkndhbyug7tsc cdsjhbuyvt7sbyu iucdybsdvtybuh', '2025-04-21 14:10:16');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `loty`
--

CREATE TABLE `loty` (
  `id_lotu` int(11) NOT NULL,
  `numerLotu` varchar(255) NOT NULL,
  `numerSamolotu` varchar(255) NOT NULL,
  `kraj1` varchar(255) NOT NULL,
  `miasto1` varchar(255) NOT NULL,
  `kraj2` varchar(255) NOT NULL,
  `miasto2` varchar(255) NOT NULL,
  `odleglosc` float NOT NULL,
  `lotniskoWylotu1` varchar(255) NOT NULL,
  `lotniskoPrzylotu1` varchar(255) NOT NULL,
  `lotniskoWylotu2` varchar(255) NOT NULL,
  `lotniskoPrzylotu2` varchar(255) NOT NULL,
  `dataWylotu1` date NOT NULL,
  `dataWylotu2` date NOT NULL,
  `czasWylotu1` time NOT NULL,
  `czasPrzylotu1` time NOT NULL,
  `czasWylotu2` time NOT NULL,
  `czasPrzylotu2` time NOT NULL,
  `czasLotu` time NOT NULL,
  `id_statusuLotu` int(11) NOT NULL,
  `wolneMiejsca1` int(11) NOT NULL,
  `wolneMiejsca2` int(11) NOT NULL,
  `cenaKlasaEkonomiczna` decimal(10,2) NOT NULL,
  `cenaKlasaBiznesowa` decimal(10,2) NOT NULL,
  `cenaPierwszaKlasa` decimal(10,2) NOT NULL,
  `cenaJednaStrona` decimal(10,2) NOT NULL DEFAULT 1.00,
  `cenaDwieStrony` decimal(10,2) NOT NULL DEFAULT 1.70,
  `imageUrl` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `loty`
--

INSERT INTO `loty` (`id_lotu`, `numerLotu`, `numerSamolotu`, `kraj1`, `miasto1`, `kraj2`, `miasto2`, `odleglosc`, `lotniskoWylotu1`, `lotniskoPrzylotu1`, `lotniskoWylotu2`, `lotniskoPrzylotu2`, `dataWylotu1`, `dataWylotu2`, `czasWylotu1`, `czasPrzylotu1`, `czasWylotu2`, `czasPrzylotu2`, `czasLotu`, `id_statusuLotu`, `wolneMiejsca1`, `wolneMiejsca2`, `cenaKlasaEkonomiczna`, `cenaKlasaBiznesowa`, `cenaPierwszaKlasa`, `cenaJednaStrona`, `cenaDwieStrony`, `imageUrl`) VALUES
(1, 'MM1001', 'M001', 'Polska', 'Warszawa', 'Korea Południowa', 'Seul', 7740, 'Lotnisko Chopina', 'Incheon International Airport', 'Incheon International Airport', 'Lotnisko Chopina', '2025-06-09', '2025-06-23', '15:20:00', '08:50:00', '15:20:00', '18:50:00', '10:30:00', 1, 299, 302, 3124.00, 10898.00, 22263.00, 999.99, 999.99, 'https://www.cestee.pl/images/41/11/14111-1200.jpg'),
(2, 'MM1002', 'M002', 'Polska', 'Warszawa', 'Australia', 'Sydney', 16000, 'Lotnisko Chopina', ' Sydney Kingsford Smith Airport', ' Sydney Kingsford Smith Airport', 'Lotnisko Chopina', '2025-08-04', '2025-08-25', '20:00:00', '15:30:00', '15:20:00', '18:50:00', '23:00:00', 2, 302, 303, 8185.00, 17634.00, 25923.00, 999.99, 8185.00, 'https://www.hilton.com/im/en/NoHotel/18167842/shutterstock-523437463.jpg?impolicy=crop&cw=4200&ch=2800&gravity=NorthWest&xposition=0&yposition=0&rw=1280&rh=856');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `pracownicy`
--

CREATE TABLE `pracownicy` (
  `id_pracownika` int(11) NOT NULL,
  `imie` text NOT NULL,
  `nazwisko` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `haslo` varchar(255) NOT NULL,
  `dataZatrudnienia` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `pracownicy`
--

INSERT INTO `pracownicy` (`id_pracownika`, `imie`, `nazwisko`, `email`, `haslo`, `dataZatrudnienia`) VALUES
(1, 'Etos', 'Eros', 'etos@gmail.com', '$2y$10$3xI.79tLnPaXY8Hg8XbqQuC7CY1fWJqbYlTmkbEwx06oUz.vUTS36', '2025-04-18');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `rezerwacje`
--

CREATE TABLE `rezerwacje` (
  `id_rezerwacji` int(11) NOT NULL,
  `id_lotu` int(11) NOT NULL,
  `imie` text NOT NULL,
  `nazwisko` text NOT NULL,
  `dataUrodzenia` date NOT NULL,
  `pochodzenie` text NOT NULL,
  `adres` varchar(255) NOT NULL,
  `pesel` varchar(255) NOT NULL,
  `numerPaszportu` varchar(255) NOT NULL,
  `telefon` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL DEFAULT current_timestamp(),
  `id_uzytkownika` int(11) NOT NULL,
  `klasa` enum('klasa ekonomiczna','klasa biznesowa','pierwsza klasa','') NOT NULL,
  `dataRezerwacji` datetime NOT NULL DEFAULT current_timestamp(),
  `strona` enum('jedna strona','dwie strony','','') NOT NULL,
  `cena` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `rezerwacje`
--

INSERT INTO `rezerwacje` (`id_rezerwacji`, `id_lotu`, `imie`, `nazwisko`, `dataUrodzenia`, `pochodzenie`, `adres`, `pesel`, `numerPaszportu`, `telefon`, `email`, `id_uzytkownika`, `klasa`, `dataRezerwacji`, `strona`, `cena`) VALUES
(1, 2, 'Ts', 'Pmo', '2025-04-19', 'Nigeria', 'Portugalia', '1', '1', '1', 'tspmo@gmail.com', 2, 'klasa ekonomiczna', '2025-04-19 20:02:42', 'jedna strona', 999.99),
(2, 1, 'Herakles', 'Herkules', '2025-04-19', 'Portugalia', 'Nigeria', '245987651', '245987651', '245987651', 'herakles@gmail.com', 3, 'pierwsza klasa', '2025-04-20 12:49:34', 'dwie strony', 22263.00),
(3, 1, 'Ares', 'M', '2025-04-19', 'Portugalia', 'Nigeria', '456789876', '456789876', '456789876', 'herakles@gmail.com', 3, 'pierwsza klasa', '2025-04-20 12:49:34', 'dwie strony', 22263.00),
(4, 1, 'Test', 'Ytfvgehbcj', '2025-04-19', 'Polska', 'Mińska 25', '456986143', '456986143', '456986143', 'test@gmail.com', 4, 'klasa ekonomiczna', '2025-04-20 12:56:56', 'dwie strony', 3124.00),
(5, 1, 'Ts', 'Pmo', '2025-04-19', 'Nigeria', 'Portugalia', '1', '1', '1', 'tspmo@gmail.com', 2, 'klasa ekonomiczna', '2025-04-20 13:08:39', 'jedna strona', 999.99);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `statuslotu`
--

CREATE TABLE `statuslotu` (
  `id_statusuLotu` int(11) NOT NULL,
  `status` enum('zaplanowany','opóźniony','odwołany','w powietrzu','wylądował') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `statuslotu`
--

INSERT INTO `statuslotu` (`id_statusuLotu`, `status`) VALUES
(1, 'zaplanowany'),
(2, 'zaplanowany');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `uzytkownicy`
--

CREATE TABLE `uzytkownicy` (
  `id_uzytkownika` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `haslo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_polish_ci;

--
-- Dumping data for table `uzytkownicy`
--

INSERT INTO `uzytkownicy` (`id_uzytkownika`, `email`, `haslo`) VALUES
(1, 'admin@admin.com', 'admin'),
(2, 'tspmo@gmail.com', '$2y$10$VbsWj9SQbId2IIeLeFcIG.cnWsp7buJ3zFOAdKp8kvueaRoLU.izi'),
(3, 'herakles@gmail.com', '$2y$10$AjD3ytTR.jhvKksHnZflnOekPfo.Y2yk/hQnLOqdoPu0RwIPYH5kO'),
(4, 'test@gmail.com', '$2y$10$NGmCfbBWHjPRBWkLRAeB6etoHMvZQ3dTdcgn/Lc5Vk2OFV/QXB.Ce');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `kontakt`
--
ALTER TABLE `kontakt`
  ADD PRIMARY KEY (`id_wiadomosci`);

--
-- Indeksy dla tabeli `loty`
--
ALTER TABLE `loty`
  ADD PRIMARY KEY (`id_lotu`);

--
-- Indeksy dla tabeli `pracownicy`
--
ALTER TABLE `pracownicy`
  ADD PRIMARY KEY (`id_pracownika`);

--
-- Indeksy dla tabeli `rezerwacje`
--
ALTER TABLE `rezerwacje`
  ADD PRIMARY KEY (`id_rezerwacji`);

--
-- Indeksy dla tabeli `statuslotu`
--
ALTER TABLE `statuslotu`
  ADD PRIMARY KEY (`id_statusuLotu`);

--
-- Indeksy dla tabeli `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  ADD PRIMARY KEY (`id_uzytkownika`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kontakt`
--
ALTER TABLE `kontakt`
  MODIFY `id_wiadomosci` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `loty`
--
ALTER TABLE `loty`
  MODIFY `id_lotu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pracownicy`
--
ALTER TABLE `pracownicy`
  MODIFY `id_pracownika` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rezerwacje`
--
ALTER TABLE `rezerwacje`
  MODIFY `id_rezerwacji` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `uzytkownicy`
--
ALTER TABLE `uzytkownicy`
  MODIFY `id_uzytkownika` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
