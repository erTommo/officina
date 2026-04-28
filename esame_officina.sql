-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Apr 07, 2026 alle 23:55
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `esame_officina`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `accessorio`
--

CREATE TABLE `accessorio` (
  `codice_articolo` int(11) NOT NULL,
  `descrizione` varchar(150) DEFAULT NULL,
  `costo_unitario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `accessorio`
--

INSERT INTO `accessorio` (`codice_articolo`, `descrizione`, `costo_unitario`) VALUES
(1, 'Set Tappetini in gomma', 25.50),
(2, 'Deodorante per auto', 4.90),
(3, 'Spazzole tergicristallo anteriori', 18.00);

-- --------------------------------------------------------

--
-- Struttura della tabella `autoveicolo`
--

CREATE TABLE `autoveicolo` (
  `targa` varchar(10) NOT NULL,
  `n_telaio` varchar(50) DEFAULT NULL,
  `descrizione` varchar(100) DEFAULT NULL,
  `anno_costruzione` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `autoveicolo`
--

INSERT INTO `autoveicolo` (`targa`, `n_telaio`, `descrizione`, `anno_costruzione`) VALUES
('AB123CD', 'ZFA12345678901234', 'Fiat Panda 1.2', 2015),
('EF456GH', 'WVWZZZ1Z123456789', 'Volkswagen Golf 2.0 TDI', 2018),
('ZA999ZZ', 'WBA1234567890ABCD', 'BMW Serie 3 320d', 2021);

-- --------------------------------------------------------

--
-- Struttura della tabella `dipendente`
--

CREATE TABLE `dipendente` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `dipendente`
--

INSERT INTO `dipendente` (`username`, `password`) VALUES
('dip_anna', 'annapass'),
('dip_marco', 'marcopass');

-- --------------------------------------------------------

--
-- Struttura della tabella `intervento`
--

CREATE TABLE `intervento` (
  `codice` int(11) NOT NULL,
  `data` date DEFAULT NULL,
  `codice_officina` int(11) DEFAULT NULL,
  `targa` varchar(10) DEFAULT NULL,
  `codice_username` varchar(50) DEFAULT NULL,
  `codice_tipo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `intervento`
--

INSERT INTO `intervento` (`codice`, `data`, `codice_officina`, `targa`, `codice_username`, `codice_tipo`) VALUES
(1, '2024-05-10', 1, 'AB123CD', 'm.rossi', 1),
(2, '2024-05-12', 2, 'EF456GH', 'l.verdi', 4),
(3, '2024-05-15', 1, 'ZA999ZZ', 'm.rossi', 2);

-- --------------------------------------------------------

--
-- Struttura della tabella `intervento_accessorio`
--

CREATE TABLE `intervento_accessorio` (
  `codice_intervento` int(11) NOT NULL,
  `codice_articolo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `intervento_accessorio`
--

INSERT INTO `intervento_accessorio` (`codice_intervento`, `codice_articolo`) VALUES
(1, 2),
(3, 3);

-- --------------------------------------------------------

--
-- Struttura della tabella `intervento_pezzo`
--

CREATE TABLE `intervento_pezzo` (
  `codice_intervento` int(11) NOT NULL,
  `codice_pezzo` int(11) NOT NULL,
  `quantita` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `intervento_pezzo`
--

INSERT INTO `intervento_pezzo` (`codice_intervento`, `codice_pezzo`, `quantita`) VALUES
(1, 1, 1),
(1, 2, 4),
(2, 4, 1),
(3, 1, 1),
(3, 2, 5),
(3, 3, 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `intervento_servizio`
--

CREATE TABLE `intervento_servizio` (
  `codice_intervento` int(11) NOT NULL,
  `codice_servizio` int(11) NOT NULL,
  `ore` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `intervento_servizio`
--

INSERT INTO `intervento_servizio` (`codice_intervento`, `codice_servizio`, `ore`) VALUES
(1, 1, 1.50),
(2, 1, 2.00),
(2, 3, 0.50),
(3, 1, 3.00);

-- --------------------------------------------------------

--
-- Struttura della tabella `officina`
--

CREATE TABLE `officina` (
  `codice` int(11) NOT NULL,
  `denominazione` varchar(100) DEFAULT NULL,
  `indirizzo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `officina`
--

INSERT INTO `officina` (`codice`, `denominazione`, `indirizzo`) VALUES
(1, 'Autofficina Roma Nord', 'Via Flaminia 120, Roma'),
(2, 'Garage Milano Centro', 'Via Verdi 15, Milano');

-- --------------------------------------------------------

--
-- Struttura della tabella `officina_accessorio`
--

CREATE TABLE `officina_accessorio` (
  `codice_officina` int(11) NOT NULL,
  `codice_articolo` int(11) NOT NULL,
  `quantita` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `officina_accessorio`
--

INSERT INTO `officina_accessorio` (`codice_officina`, `codice_articolo`, `quantita`) VALUES
(1, 1, 10),
(1, 2, 50),
(1, 3, 20),
(2, 1, 5),
(2, 3, 15);

-- --------------------------------------------------------

--
-- Struttura della tabella `officina_pezzo`
--

CREATE TABLE `officina_pezzo` (
  `codice_officina` int(11) NOT NULL,
  `codice_pezzo` int(11) NOT NULL,
  `quantita` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `officina_pezzo`
--

INSERT INTO `officina_pezzo` (`codice_officina`, `codice_pezzo`, `quantita`) VALUES
(1, 1, 30),
(1, 2, 100),
(1, 3, 15),
(1, 4, 10),
(2, 1, 20),
(2, 2, 80),
(2, 3, 25),
(2, 4, 5);

-- --------------------------------------------------------

--
-- Struttura della tabella `officina_servizio`
--

CREATE TABLE `officina_servizio` (
  `codice_officina` int(11) NOT NULL,
  `codice_servizio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `officina_servizio`
--

INSERT INTO `officina_servizio` (`codice_officina`, `codice_servizio`) VALUES
(1, 1),
(1, 3),
(1, 4),
(2, 1),
(2, 2),
(2, 3);

-- --------------------------------------------------------

--
-- Struttura della tabella `pezzo_ricambio`
--

CREATE TABLE `pezzo_ricambio` (
  `codice_pezzo` int(11) NOT NULL,
  `descrizione` varchar(150) DEFAULT NULL,
  `costo_unitario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `pezzo_ricambio`
--

INSERT INTO `pezzo_ricambio` (`codice_pezzo`, `descrizione`, `costo_unitario`) VALUES
(1, 'Filtro Olio', 12.00),
(2, 'Olio motore 5W30 1L', 15.00),
(3, 'Pastiglie Freni Anteriori (Set)', 45.00),
(4, 'Batteria 12V 60Ah', 85.00);

-- --------------------------------------------------------

--
-- Struttura della tabella `servizio`
--

CREATE TABLE `servizio` (
  `codice` int(11) NOT NULL,
  `descrizione` varchar(150) DEFAULT NULL,
  `costo_orario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `servizio`
--

INSERT INTO `servizio` (`codice`, `descrizione`, `costo_orario`) VALUES
(1, 'Manodopera meccanica generale', 45.00),
(2, 'Manodopera carrozzeria', 55.00),
(3, 'Diagnosi elettronica computerizzata', 40.00),
(4, 'Equilibratura e convergenza', 35.00);

-- --------------------------------------------------------

--
-- Struttura della tabella `tipo_intervento`
--

CREATE TABLE `tipo_intervento` (
  `codice` int(11) NOT NULL,
  `descrizione` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `tipo_intervento`
--

INSERT INTO `tipo_intervento` (`codice`, `descrizione`) VALUES
(1, 'Tagliando base'),
(2, 'Tagliando completo'),
(3, 'Sostituzione pneumatici'),
(4, 'Riparazione guasto meccanico');

-- --------------------------------------------------------

--
-- Struttura della tabella `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `cognome` varchar(50) DEFAULT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `nome` varchar(50) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `users`
--

INSERT INTO `users` (`username`, `cognome`, `nome`, `telefono`, `password`, `tipo`) VALUES
('admin_giulia', 'Bianchi','bianchigiulia@gmail.com', 'Giulia', '3401122334', 'adminpass', 'admin'),
('l.verdi', 'Verdi','verdiluigi@gmail.com', 'Luigi', '3389876543', 'password123', 'cliente'),
('m.rossi', 'Rossi','rossimario@gmail.com', 'Mario', '3331234567', 'password123', 'cliente'),
('t', NULL, NULL, NULL, 'ciao', NULL);

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `accessorio`
--
ALTER TABLE `accessorio`
  ADD PRIMARY KEY (`codice_articolo`);

--
-- Indici per le tabelle `autoveicolo`
--
ALTER TABLE `autoveicolo`
  ADD PRIMARY KEY (`targa`);

--
-- Indici per le tabelle `dipendente`
--
ALTER TABLE `dipendente`
  ADD PRIMARY KEY (`username`);

--
-- Indici per le tabelle `intervento`
--
ALTER TABLE `intervento`
  ADD PRIMARY KEY (`codice`),
  ADD KEY `codice_officina` (`codice_officina`),
  ADD KEY `targa` (`targa`),
  ADD KEY `codice_username` (`codice_username`),
  ADD KEY `codice_tipo` (`codice_tipo`);

--
-- Indici per le tabelle `intervento_accessorio`
--
ALTER TABLE `intervento_accessorio`
  ADD PRIMARY KEY (`codice_intervento`,`codice_articolo`),
  ADD KEY `codice_articolo` (`codice_articolo`);

--
-- Indici per le tabelle `intervento_pezzo`
--
ALTER TABLE `intervento_pezzo`
  ADD PRIMARY KEY (`codice_intervento`,`codice_pezzo`),
  ADD KEY `codice_pezzo` (`codice_pezzo`);

--
-- Indici per le tabelle `intervento_servizio`
--
ALTER TABLE `intervento_servizio`
  ADD PRIMARY KEY (`codice_intervento`,`codice_servizio`),
  ADD KEY `codice_servizio` (`codice_servizio`);

--
-- Indici per le tabelle `officina`
--
ALTER TABLE `officina`
  ADD PRIMARY KEY (`codice`);

--
-- Indici per le tabelle `officina_accessorio`
--
ALTER TABLE `officina_accessorio`
  ADD PRIMARY KEY (`codice_officina`,`codice_articolo`),
  ADD KEY `codice_articolo` (`codice_articolo`);

--
-- Indici per le tabelle `officina_pezzo`
--
ALTER TABLE `officina_pezzo`
  ADD PRIMARY KEY (`codice_officina`,`codice_pezzo`),
  ADD KEY `codice_pezzo` (`codice_pezzo`);

--
-- Indici per le tabelle `officina_servizio`
--
ALTER TABLE `officina_servizio`
  ADD PRIMARY KEY (`codice_officina`,`codice_servizio`),
  ADD KEY `codice_servizio` (`codice_servizio`);

--
-- Indici per le tabelle `pezzo_ricambio`
--
ALTER TABLE `pezzo_ricambio`
  ADD PRIMARY KEY (`codice_pezzo`);

--
-- Indici per le tabelle `servizio`
--
ALTER TABLE `servizio`
  ADD PRIMARY KEY (`codice`);

--
-- Indici per le tabelle `tipo_intervento`
--
ALTER TABLE `tipo_intervento`
  ADD PRIMARY KEY (`codice`);

--
-- Indici per le tabelle `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`);

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `intervento`
--
ALTER TABLE `intervento`
  ADD CONSTRAINT `intervento_ibfk_1` FOREIGN KEY (`codice_officina`) REFERENCES `officina` (`codice`),
  ADD CONSTRAINT `intervento_ibfk_2` FOREIGN KEY (`targa`) REFERENCES `autoveicolo` (`targa`),
  ADD CONSTRAINT `intervento_ibfk_3` FOREIGN KEY (`codice_username`) REFERENCES `users` (`username`),
  ADD CONSTRAINT `intervento_ibfk_4` FOREIGN KEY (`codice_tipo`) REFERENCES `tipo_intervento` (`codice`);

--
-- Limiti per la tabella `intervento_accessorio`
--
ALTER TABLE `intervento_accessorio`
  ADD CONSTRAINT `intervento_accessorio_ibfk_1` FOREIGN KEY (`codice_intervento`) REFERENCES `intervento` (`codice`),
  ADD CONSTRAINT `intervento_accessorio_ibfk_2` FOREIGN KEY (`codice_articolo`) REFERENCES `accessorio` (`codice_articolo`);

--
-- Limiti per la tabella `intervento_pezzo`
--
ALTER TABLE `intervento_pezzo`
  ADD CONSTRAINT `intervento_pezzo_ibfk_1` FOREIGN KEY (`codice_intervento`) REFERENCES `intervento` (`codice`),
  ADD CONSTRAINT `intervento_pezzo_ibfk_2` FOREIGN KEY (`codice_pezzo`) REFERENCES `pezzo_ricambio` (`codice_pezzo`);

--
-- Limiti per la tabella `intervento_servizio`
--
ALTER TABLE `intervento_servizio`
  ADD CONSTRAINT `intervento_servizio_ibfk_1` FOREIGN KEY (`codice_intervento`) REFERENCES `intervento` (`codice`),
  ADD CONSTRAINT `intervento_servizio_ibfk_2` FOREIGN KEY (`codice_servizio`) REFERENCES `servizio` (`codice`);

--
-- Limiti per la tabella `officina_accessorio`
--
ALTER TABLE `officina_accessorio`
  ADD CONSTRAINT `officina_accessorio_ibfk_1` FOREIGN KEY (`codice_officina`) REFERENCES `officina` (`codice`),
  ADD CONSTRAINT `officina_accessorio_ibfk_2` FOREIGN KEY (`codice_articolo`) REFERENCES `accessorio` (`codice_articolo`);

--
-- Limiti per la tabella `officina_pezzo`
--
ALTER TABLE `officina_pezzo`
  ADD CONSTRAINT `officina_pezzo_ibfk_1` FOREIGN KEY (`codice_officina`) REFERENCES `officina` (`codice`),
  ADD CONSTRAINT `officina_pezzo_ibfk_2` FOREIGN KEY (`codice_pezzo`) REFERENCES `pezzo_ricambio` (`codice_pezzo`);

--
-- Limiti per la tabella `officina_servizio`
--
ALTER TABLE `officina_servizio`
  ADD CONSTRAINT `officina_servizio_ibfk_1` FOREIGN KEY (`codice_officina`) REFERENCES `officina` (`codice`),
  ADD CONSTRAINT `officina_servizio_ibfk_2` FOREIGN KEY (`codice_servizio`) REFERENCES `servizio` (`codice`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
