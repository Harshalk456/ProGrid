-- phpMyAdmin SQL Dump
-- version 4.7.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Erstellungszeit: 25. Aug 2020 um 12:14
-- Server-Version: 5.6.34
-- PHP-Version: 7.1.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `pmproject`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `booked_hours`
--

CREATE TABLE `booked_hours` (
  `id` int(11) NOT NULL,
  `plants_id` int(11) NOT NULL,
  `products_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `value` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `business_units`
--

CREATE TABLE `business_units` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `division` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `it_tools`
--

CREATE TABLE `it_tools` (
  `id` int(11) NOT NULL,
  `plants_id` int(11) NOT NULL,
  `name` text NOT NULL COMMENT 'compact name of tool',
  `longname` text NOT NULL COMMENT 'full product name including version number',
  `category` text NOT NULL COMMENT 'it tool category ERP, MES, ODA, MDA, etc.',
  `erp_connected` int(11) NOT NULL COMMENT 'level of integrtaion with erp. 0 not at all, 1 data exchange, 2 part of erp',
  `updated` int(11) NOT NULL COMMENT 'last change of dataset'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `kpi`
--

CREATE TABLE `kpi` (
  `id` int(11) NOT NULL,
  `shortname` text NOT NULL COMMENT 'abbtribvation of the KPI',
  `name` text NOT NULL COMMENT 'name as defined as table header',
  `description` text NOT NULL COMMENT 'definition and description of KPI',
  `category` text NOT NULL COMMENT 'organizational category, domain where the KPI belongs to',
  `unit` text NOT NULL COMMENT 'unit in SI system or currency',
  `type` text NOT NULL COMMENT 'KPI category in a semantic (not organizational) sense'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `plants`
--

CREATE TABLE `plants` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `longname` text NOT NULL,
  `division` text NOT NULL,
  `bu_id` int(11) NOT NULL,
  `region` text NOT NULL,
  `city` text NOT NULL,
  `country` text NOT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL,
  `ru` text NOT NULL,
  `legacy` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `plant_kpi`
--

CREATE TABLE `plant_kpi` (
  `id` int(11) NOT NULL,
  `plants_id` int(11) NOT NULL,
  `kpi_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL DEFAULT '0',
  `value` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `production_process`
--

CREATE TABLE `production_process` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `category` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `product_group` text NOT NULL,
  `product_group_id` int(11) NOT NULL,
  `business_unit` text NOT NULL,
  `business_unit_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `plant_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `type` text NOT NULL,
  `change_date` date NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `desc_initial` text NOT NULL,
  `desc_approach` text NOT NULL,
  `desc_objectives` text NOT NULL,
  `data_url` text NOT NULL,
  `cost_target` int(11) NOT NULL,
  `cost_actual` int(11) NOT NULL,
  `inventory_target` int(11) NOT NULL,
  `inventory_actual` int(11) NOT NULL,
  `doi` int(11) NOT NULL,
  `kpi_productivity` text NOT NULL,
  `kpi_leadtime` text NOT NULL,
  `kpi_quality` text NOT NULL,
  `invest_planned` int(11) NOT NULL,
  `invest_realized` int(11) NOT NULL,
  `notes` text NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `projects_kpi`
--

CREATE TABLE `projects_kpi` (
  `id` int(11) NOT NULL,
  `projects_id` int(11) NOT NULL,
  `kpi` text NOT NULL,
  `initial` text NOT NULL,
  `target` text NOT NULL,
  `achieved` text NOT NULL,
  `updated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `projects_milestones`
--

CREATE TABLE `projects_milestones` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `milestone_no` int(11) NOT NULL,
  `deliverables` text NOT NULL,
  `target` date NOT NULL,
  `expected` date NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `changed` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `projects_tags`
--

CREATE TABLE `projects_tags` (
  `id` int(11) NOT NULL,
  `projects_id` int(11) NOT NULL,
  `tag` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(128) COLLATE latin1_german1_ci NOT NULL,
  `password` varchar(128) COLLATE latin1_german1_ci NOT NULL,
  `email` varchar(128) COLLATE latin1_german1_ci NOT NULL,
  `role` text COLLATE latin1_german1_ci NOT NULL,
  `settings` text CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_german1_ci;

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `booked_hours`
--
ALTER TABLE `booked_hours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plants_id` (`plants_id`),
  ADD KEY `products_id` (`products_id`);

--
-- Indizes für die Tabelle `business_units`
--
ALTER TABLE `business_units`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `it_tools`
--
ALTER TABLE `it_tools`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plants_id` (`plants_id`);

--
-- Indizes für die Tabelle `kpi`
--
ALTER TABLE `kpi`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bu_id` (`bu_id`);

--
-- Indizes für die Tabelle `plant_kpi`
--
ALTER TABLE `plant_kpi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plant_id` (`plants_id`);

--
-- Indizes für die Tabelle `production_process`
--
ALTER TABLE `production_process`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plant_id` (`plant_id`);

--
-- Indizes für die Tabelle `projects_kpi`
--
ALTER TABLE `projects_kpi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_id` (`projects_id`);

--
-- Indizes für die Tabelle `projects_milestones`
--
ALTER TABLE `projects_milestones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`) USING BTREE;

--
-- Indizes für die Tabelle `projects_tags`
--
ALTER TABLE `projects_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `booked_hours`
--
ALTER TABLE `booked_hours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `business_units`
--
ALTER TABLE `business_units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT für Tabelle `it_tools`
--
ALTER TABLE `it_tools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT für Tabelle `kpi`
--
ALTER TABLE `kpi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT für Tabelle `plants`
--
ALTER TABLE `plants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT für Tabelle `plant_kpi`
--
ALTER TABLE `plant_kpi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7023;

--
-- AUTO_INCREMENT für Tabelle `production_process`
--
ALTER TABLE `production_process`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT für Tabelle `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT für Tabelle `projects_kpi`
--
ALTER TABLE `projects_kpi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT für Tabelle `projects_milestones`
--
ALTER TABLE `projects_milestones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT für Tabelle `projects_tags`
--
ALTER TABLE `projects_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT für Tabelle `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `booked_hours`
--
ALTER TABLE `booked_hours`
  ADD CONSTRAINT `booked_hours_ibfk_1` FOREIGN KEY (`plants_id`) REFERENCES `plants` (`id`),
  ADD CONSTRAINT `booked_hours_ibfk_2` FOREIGN KEY (`products_id`) REFERENCES `products` (`id`);

--
-- Constraints der Tabelle `it_tools`
--
ALTER TABLE `it_tools`
  ADD CONSTRAINT `it_tools_ibfk_1` FOREIGN KEY (`plants_id`) REFERENCES `plants` (`id`);

--
-- Constraints der Tabelle `plant_kpi`
--
ALTER TABLE `plant_kpi`
  ADD CONSTRAINT `plant_kpi_ibfk_1` FOREIGN KEY (`plants_id`) REFERENCES `plants` (`id`);

--
-- Constraints der Tabelle `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`);

--
-- Constraints der Tabelle `projects_kpi`
--
ALTER TABLE `projects_kpi`
  ADD CONSTRAINT `projects_kpi_ibfk_1` FOREIGN KEY (`projects_id`) REFERENCES `projects` (`id`);

--
-- Constraints der Tabelle `projects_milestones`
--
ALTER TABLE `projects_milestones`
  ADD CONSTRAINT `projects_milestones_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
