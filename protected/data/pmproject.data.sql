-- phpMyAdmin SQL Dump
-- version 4.7.5
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Erstellungszeit: 11. Mai 2020 um 19:11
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
-- Tabellenstruktur für Tabelle `plants`
--

CREATE TABLE `plants` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `longname` text NOT NULL,
  `division` text NOT NULL,
  `city` text NOT NULL,
  `country` text NOT NULL,
  `ru` text NOT NULL,
  `legacy` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Daten für Tabelle `plants`
--

INSERT INTO `plants` (`id`, `name`, `longname`, `division`, `city`, `country`, `ru`, `legacy`) VALUES
(1, 'Ahaus', '', 'LPT', 'Ahaus', 'Germany', '42036', 'BA-S'),
(2, 'Amendola-Stiavelli/Uzzano', '', 'FHT', 'Amendola-Stiavelli/Uzzano', 'Italy', '43240', 'non'),
(3, 'Bakel', '', 'FHT', 'Bakel', 'Netherlands', '43105', 'BA-E'),
(4, 'Bangalore', '', 'MPS', 'Bangalore', 'India', '42267/43170', 'BA-E'),
(5, 'Berlin', '', 'RT', 'Berlin', 'Germany', '42217', 'BA-E'),
(6, 'Bodenheim', '', 'SFT', 'Bodenheim', 'Germany', '43221', 'BA-E'),
(7, 'Bönen', '', 'FT', 'Bönen', 'Germany', '42264', 'BA-E'),
(8, 'Büchen', '', 'SFT', 'Büchen', 'Germany', '42280', 'BA-E'),
(9, 'Cape Town', '', 'RT', 'Cape Town', 'South Africa', '43215-S', 'BA-S'),
(10, 'Castel Maggiore', '', 'RT', 'Castel Maggiore', 'Italy', '42314', 'BA-S'),
(11, 'Colognola', '', 'FHT', 'Colognola', 'Italy', '43228', 'BA-S'),
(12, 'Den Bosch', '', 'RT', 'Den Bosch', 'Netherlands', '42105', 'BA-E'),
(13, 'Den Bosch', '', 'RT', 'Den Bosch', 'Netherlands', '42110', 'BA-S'),
(14, 'Dijon', '', 'FT', 'Dijon', 'France', '42458', 'BA-E'),
(15, 'Drummondville', '', 'FT', 'Drummondville', 'Canada', '42654', 'BA-E'),
(16, 'Eastleigh', '', 'FHT', 'Eastleigh', 'United Kingdom', '42160', 'BA-S'),
(17, 'Frickenhausen', '', 'RT', 'Frickenhausen', 'Germany', '43090', 'BA-E'),
(18, 'Galesville', '', 'FT', 'Galesville', 'United States', '42477', 'BA-E'),
(19, 'Galliera Veneta', '', 'FHT', 'Galliera Veneta', 'Italy', '43718', 'BA-E'),
(20, 'Halle', '', 'FHT', 'Halle', 'Belgium', '42506', 'BA-S'),
(21, 'Hamilton', '', 'LPT', 'Hamilton', 'New Zealand', '42219', 'BA-S'),
(22, 'Hamilton', '', 'FT', 'Hamilton', 'New Zealand', '43166', 'BA-E'),
(23, 'Hudson', '', 'LPT', 'Hudson', 'United States', '42164', 'BA-S'),
(24, 'Huerth', '', 'FHT', 'Huerth', 'Germany', '42608', 'BA-S'),
(25, 'Jaguariuna', '', 'FT', 'Jaguariuna', 'Brazil', '42461', 'BA-E'),
(26, 'Kempten', '', 'FHT', 'Kempten', 'Germany', '43117', 'BA-E'),
(27, 'Kirchberg', '', 'SFT', 'Kirchberg', 'Switzerland', '43160', 'BA-E'),
(28, 'Kitzingen', '', 'LPT', 'Kitzingen', 'Germany', '42380', 'BA-S'),
(29, 'Klimovsk', '', 'MPS', 'Klimovsk', 'Russia', '42118', 'BA-S'),
(30, 'Kolomna', '', 'FT', 'Kolomna', 'Russia', '43062', 'BA-E'),
(31, 'Koszalin', '', 'MPS', 'Koszalin', 'Poland', '42295', 'BA-E'),
(32, 'Krizevci', '', 'LPT', 'Krizevci', 'Slovenia', '43720', 'BA-S'),
(33, 'Leeuwarden', '', 'FT', 'Leeuwarden', 'Netherlands', '43055', 'BA-E'),
(34, 'Manfredonia', '', 'FHT', 'Manfredonia', 'Italy', '43718', 'BA-E'),
(35, 'Miyun', '', '', 'Miyun', 'China', '43718', 'non'),
(36, 'Niederahr', '', 'SFT', 'Niederahr', 'Germany', '42416', 'BA-E'),
(37, 'Oelde', '', 'SFT', 'Oelde', 'Germany', '42416', 'BA-E'),
(38, 'Oelde-Skids', '', 'SFT', 'Oelde-Skids', 'Germany', '42416', 'non'),
(39, 'Parma', '', 'SFT', 'Parma', 'Italy', '42156', 'BA-E'),
(40, 'Parri-Montoni/Uzzano', '', 'FHT', 'Parri-Montoni/Uzzano', 'Italy', '43240', 'non'),
(41, 'Peveragno', '', 'LPT', 'Peveragno', 'Italy', '43220', 'BA-S'),
(42, 'Prenzlau', '', 'RT', 'Prenzlau', 'Germany', '42639', 'BA-E'),
(43, 'Quinto di Treviso', '', 'FHT', 'Quinto di Treviso', 'Italy', '43718', 'BA-E'),
(44, 'Richmond', '', 'FHT', 'Richmond', 'Canada', '42655', 'BA-S'),
(45, 'Sala Baganza', '', 'LPT', 'Sala Baganza', 'Italy', '42647', 'BA-S'),
(46, 'Shanghai/Shijazhuang', '', 'MPS', 'Shanghai/Shijazhuang', 'China', '43015', 'BA-S'),
(47, 'Soeborg', '', 'LPT', 'Soeborg', 'Denmark', '42141', 'BA-S'),
(48, 'Stribro', '', 'RT', 'Stribro', 'Czech Republic', '43092', 'BA-E'),
(49, 'Suzhou', '', 'RT', 'Suzhou', 'China', '42656', 'BA-S'),
(50, 'Suzhou', '', 'MPS', 'Suzhou', 'China', '43236/43223', 'BA-E'),
(51, 'Svendborg', '', 'LPT', 'Svendborg', 'Denmark', '43209', 'BA-S'),
(52, 'Tianjin', '', 'MPS', 'Tianjin', 'China', '43078', 'BA-E'),
(53, 'Torrebelvicino', '', 'FHT', 'Torrebelvicino', 'Italy', '43216', 'BA-S'),
(54, 'Ullerslev', '', 'FT', 'Ullerslev', 'Denmark', '43077', 'BA-E'),
(55, 'Vadodara', '', 'MPS', 'Vadodara', 'India', '43065', 'BA-S'),
(56, 'Wallau', '', 'FHT', 'Wallau', 'Germany', '43112', 'BA-E'),
(57, 'Weert', '', 'FHT', 'Weert', 'Netherlands', '43107', 'BA-E'),
(58, 'Westmoreland', '', 'FT', 'Westmoreland', 'United States', '42477', 'BA-E'),
(59, 'Wommelgem', '', 'FHT', 'Wommelgem', 'Belgium', '42505', 'BA-S'),
(60, 'York', '', 'RT', 'York', 'United States', '42510', 'BA-S');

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
  `kpi_productivity` text NOT NULL,
  `kpi_leadtime` text NOT NULL,
  `kpi_quality` text NOT NULL,
  `invest_planned` int(11) NOT NULL,
  `invest_realized` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Daten für Tabelle `projects`
--

INSERT INTO `projects` (`id`, `plant_id`, `name`, `type`, `change_date`, `start_date`, `end_date`, `desc_initial`, `desc_approach`, `desc_objectives`, `data_url`, `kpi_productivity`, `kpi_leadtime`, `kpi_quality`, `invest_planned`, `invest_realized`) VALUES
(1, 4, 'Automation of Welding Process using Robots\r\n', 'Project', '0000-00-00', '2020-02-01', '0000-00-00', '\"•Manual welding of scroll Body-Blade welding is done.\r\n•Time taken to completely weld 1 scroll on average is around 12 hrs.\r\n•Due to intermittent stoppages, weld bead quality is not consistent for all scrolls.\r\n•Even though there are no rejections/scrap because of welding quality, there is 0.02% of rework because of the above inconsistency.\r\n•Considering the demand as 275 Decanters + 120 TL scrolls, 5 welders are needed as per the current welding cycle times.\r\n•Currently overtime is being allocated to meet the demand\r\n\"\r\n', '\"•Usage of Robot for welding of scroll Blade to Body is proposed.\r\n•Also, Cone-Cylinder welding also can be done on the Robot.\r\n•Process time reduction by ~30-35%\r\n•ROI < 1 year considering demand of atleast 300 scrolls\"\r\n', '\"•Automated welding process of Scroll Body- Blade welding\r\n•Reduction in cycle time for welding leads to enhanced welding capacity\r\n•Improved Quality performance\"\r\n', '', '\"reduction of 2 workers\r\nreduction of 8,5 h process time per scroll\"\r\n', 'instead of 2 now 3 scroll per day\r\n', '', 75000, 0),
(2, 4, 'Traceability of Materials using bar code system\r\n', 'Project', '0000-00-00', '2001-08-20', '0000-00-00', '\"1.Complete value stream data collection and entry is happening manually\r\n2.For each machine the data entry time is approximately 120 min \"\r\n', '•Implementing Bar code system for automatic data entry.\r\n', '\"•To improve productivity and efficiency in the system\r\n•To ease and eliminate manual data entry to ERP system\r\n•To have cost savings by saving the time\"\r\n', '', 'reduction of 120 minutes data entry per machine\r\n', '', '', 0, 0),
(3, 31, 'Change of location of Brinkmanns', 'Project', '2020-05-06', '2020-02-01', '2020-02-14', '•Not enough space for europalletes with material.\n•Disorders of the material flow direction\nLimiting the packing area, preparing shipments', '•New layout made enough space for material;\n•The employee can move freely in the work area;\nWork in the shipment preparation area is no longer disturbed;', '•Rearrange machines layouts: Replacing machines should ensure better material flow in the work area. Easier access to the machine.', '', 'Saving 600 PLN / DAY  = 130,- € / DAY', '', '', 0, 0),
(4, 52, 'Decanter flow production', 'Project', '2020-05-06', '2020-06-01', '2020-11-30', '•Station production \nTransportation by crane \nLow flexibility \nMoving by 5-6 persons together \nLoad/unload by crane between process', '•Tow train drive for all transportation All works will be done on assembly/transportation trolley One time load/unload on testing process', '•Achieve flow production \nIncrease capacity \nLeadtime reduction-From 10 days to 9 days \nProcess time reduction-From 1926 mins to 1898 mins', '', 'Process time reduction from 1926 min down to 1898 min. Saving 28 min per Decanter', 'Decanter Leadtime reduction from 10 to 9 days', '', 0, 0),
(5, 52, 'Painting booth flow production', 'Project', '2020-05-06', '2020-05-01', '2020-10-31', 'Batch production \nMaterials moving by manual forklift \nWaiting time during curing and cooling down \nMore WIP \nCleaning and degreasing manually \nDischarge controlled by filter and activated carbon', '•Spray cleaning and drying \nTop rail solution for small parts/Ground rail solution for big parts \nVOC treatment', 'Achieve one piece flow for all products \nLeadtime reduction-From 400 mins to 220 mins \nProcess time reduction-From 128 mins to 100 mins', '', 'Process time reduction from 128 min down to 100 min per part', 'Lead time reduction from 400 min down to 220 min. per part', '', 0, 0),
(6, 52, 'AviX analysis for Decanter PRO 6000', 'Project', '2020-05-06', '2019-01-31', '2020-07-15', '•Assembly picking up waste\n•Material defect', '•PRO 6000 standard time improvement \n•Waste elimination', '•Improvement the standard time for PRO 6000', '', '', 'Lead time reduction from 43h down to 40h per Decanter PRO 6000', '', 0, 0),
(7, 52, 'Reduce Cycle Time', 'Project', '2020-05-06', '2019-12-09', '2019-12-31', '•The overall working hours of the target workpiece are more than 140% compared with that of the German factory', '•Reduce processing times by optimizing the program \nShort set-up times by optimizing fixture \nReduce the wasted times by human actions', '•The overall working hours of the Workpieces produced by Tianjin factory in 2020 are reduced to within 110% compared with that of the German factory', '', 'Reduce process time from 132% compared to Germa production down to 110%. Saving 770000 sec. (214 h)', '', '', 0, 0),
(8, 52, 'Setup pull system for high runner part', 'Project', '2020-05-06', '2020-05-01', '2020-12-31', '•Have no value stream mapping ', '•Stabilize OSE5, 10 ,20 machining process and get fixed cycle time\n•Based on real consumption setup safety stock and feeding frequency.', '•Setup pull system for high runner part link assembly ,machining and warehouse. Create value stream map for CNC dept for high runner bowl bottom.', '', '', 'Lead time reduction from 21 days down to 5 days for OSE 5, 10 and 20 bowl bottom', '', 0, 0),
(9, 55, 'Reduce rework hours by 75% of booked against rework in Vibro Fluidizer', 'Project', '2020-05-06', '2019-09-10', '2020-06-30', 'Re Work hours observed are 11% average of 4 major Quality and overrun affected VF from 2015 to 2019?\nOverrun  hours observed are 81% average of 4 major Quality and overrun affected VF from 2015 to 2019?\nDeformation observed at lower and upper part joint with middle box?\nMany Quality points observed while PDI?\nOverrun Observed  51% average of VF from 2015 to 2019?', 'Re Work hours observed 5% of total hours?\nNo Deformation observed at critical joints?\nOverrun Observed 44%?\nSaving for Current Job against Previous ones : ?\nRework Hours Reduce by 2%?\nOverrun Reduce by 61%?\nTotal Saving = 431hrs = 4,31,000?\nPossible yearly Saving = 4,31,000 X 4 = 17,24,000?', 'Currently : Rework hours to be reduced to 50% \nReduce Deformation at Lower and upper part to middle box joint Increase the quality of equipment Reduce the Over run?', '', 'Reduce Rework hours', '', '', 0, 0),
(10, 46, 'Efficiency improvement for wood box weighting?', 'Project', '2020-05-06', '2019-11-20', '2020-06-30', 'All wood boxes need weight and wright down to packing list before delivery, 2 FETs needed for get lifting belt, move crane and weighting by electric weightier.?', 'Based on analysis, majority of wood boxes are less than 2000 kilo, so we can use hydraulic jack which has weighing function. Can quickly weighting and moving box around for shipping.', 'Minimize the NVA time of wood box weighting. ?', '', 'Reduce Process time from 30 min. down to 5 min. Reduce worker needed from 2 to 1.', '', '', 0, 0),
(11, 46, 'Process improvement for bevelling making?', 'Project', '2020-05-06', '2020-03-10', '2020-12-31', 'Welding bevel needed for shell’s welding if thickness are greater than 6mm,?\nIt takes 2 FTE and 2 hours for every shell bevel grinding(230 shells per year required totally).', 'Clarify the welding requirement for thick shells beforehand, if beveling needed, it should be done before rolling and by beveling machine in order to reduce process time and contamination.?', 'Reduce grinding time and the number of FTE by 50%;', '', 'Reduce process time from 2h/unit down to 0,5h/unit.\nReduce worker needed from 2 to 1.', '', '', 3800, 0),
(12, 46, 'Process optimation for components polishing', 'Project', '2020-05-06', '2020-06-20', '2021-06-30', 'Approximately 10% of labour hours per year consumed for Components polishing work.(22k hours)?\nLots of waiting time occurred from downstream process.?\nComplex polish process and frequent changeover generate variance wastes.(short break, safety hazards)?', 'Divided components polish process into 3 or 4 subprocesses;?\nRearrange work schedule of components polish area, change individual work module into flow.(U shape line)?', 'Improve efficiency and shorten 10% cycle time  ?\nReduce change over time and balance pace of each process.?', '', 'Reduce cycle time per unit from 2h down to 1,5 h. ', 'Reduce waiting time from 4 h down to 1 h / unit.', '', 0, 0),
(13, 46, 'Cost reduction of Dc’s coils manufacturing?', 'Project', '2020-05-06', '2020-01-30', '2020-04-30', 'The coil which is the subassembly was the over cost in each project. E.g.: The total budget for 1xDC1203’s coils was almost 65,077 €. But the actual cost was almost 71,329 €. The extra cost was almost 6,252 €.?\nThe coils project with same structure will be almost 5 sets/year.', 'Use DMAIC methodology, define problems into 3 categories: labour, material, and outsourcing. Then collect data, highlight and quantify impacts, make improvement activities based on impact effort analysis.?', 'Reduce the cost about the coils without degradation of quality. The total reduction will be approx.10%?7,133 €/set? about the actual cost.?', '', '', '', '', 0, 0),
(14, 46, 'process optimation for heating plate?', 'Project', '2020-05-06', '2020-01-20', '2020-04-01', 'Stiffer bar of heating plate has to be completely inserted into base plate which has 20 teeth for welding.?\nLong installation time for teeth insert.?\nStiffer bar easily deformed after welding because too much teeth which cause uncertain stress.?', 'Analysis root causes of low efficiency of heating plate fabrication, and give feedback to LPT Demark engineer, teeth bar now changed from 1 20 teeth bar to 2 10 teeth bar.?', 'Reduce labour hours for teeth bar installation;?\nAvoid welding deforming therefore no rework hours happen.?', '', 'Reduce labour hour work teeth bar installation from 4 down to 3 hours. Reduce rework hours from 1,5 down to 0,5 h. Reduce worker from 2 to 1', '', '', 0, 0),
(15, 46, 'Process optimation for tanks design work?', 'Project', '2020-05-06', '2020-06-01', '2020-12-01', 'Almost all LPT tank\'s project are very short delivery time, and lots of communication work needed between LPT project engineers and production technical team, such as orientation, size of pipes / inlet/outlet. design work is the bottle neck of whole project.?', 'serial countermeasure planned: A. Design a datasheet for LPT engineers(volume,height,diametre,orentation etc.), save time for communication. 2.Dedicated engineer allocated for information sorting for design and procurement; 3.drawing templet designed for fabrication drawings, efficiency improved by standalisation.?', 'Try to minimize the time schedule for design work, make more time for material purchasing, ensure the whole project on time delivery.?', '', '', 'Lead time reduction for drawings from 3 to 2 weeks. Reduction for procurement from 3 to 2 weeks. Reduction for fabrication from 5 down to 4 weeks', '', 0, 0),
(16, 7, 'Takted flow production Supply Unit', 'Project', '2020-05-06', '2019-09-20', '2020-04-03', 'Jobshop production.\n2 workstations with 1 employee each.\nThroughput time: 993 mins.\nPackaging time:\n5760 mins.\nTakt time: N/A', 'Takted flow production.\nPackaging in line.', 'Throughput time reduction.\nReduction of transport and handling.\nElimination of external packaging process.', '', 'Packaging time: \n20 mins.\nTakt time:\n120 mins.', 'Throughput time:\n480 mins.\n', '', 20000, 20000),
(17, 7, 'Optimization takted flow production Dairy Robot 9500', 'Project', '2020-05-06', '2020-03-02', '2020-08-06', 'Change of part spectrum.\nTakt time to be checked.\nThroughput time:\n1155 mins.\nTakt time:\n165 mins.\nHours used:\n2310 mins.', 'Allocation of new parts to work stations.\nRevision of leveling for takted flow line.\nTime measurement.\nImplementation of new takt time.', 'Process optimization.\nThroughput time reduction.\nProcess time reduction.', '', 'Takt time:\n150 mins.\nHours used:\n2100 mins.', 'Throughput time:\n1050 mins.\n', '', 0, 0),
(18, 7, 'Reevaluation of welded assemblies', 'Project', '2020-05-06', '2020-07-01', '2020-12-31', 'Revision of welded assemblies to be done with engineering department', 'Identification of high runners.\nRevision of parts.\nImplement new standard procedure.\nConduct time measuements.', 'Process optimization. Throughput time reduction.\nProcess time reduction.\n', '', '', '', '', 0, 0),
(19, 7, 'Flow production Pulsator', 'Project', '2020-05-06', '2019-09-20', '2020-10-07', 'Jobshop production.\nLayout to be redesigned.\n1 employee on 1-shift base.\nProcess time:\n8.6 mins.\nSpace: 26.52 m²', 'Flow production.\nStandardized setup.\nReduced space.\n2 employees on 1-shift base.\nTime measurement.', 'Process time reduction.\nStandardization.\nSpace reduction.\n', '', 'Process time: \n7.9 mins.\nSpace: 22.0 m²', '', '', 8000, 0),
(20, 7, 'Multi order picking', 'Project', '2020-05-06', '2020-03-03', '2020-12-31', 'Forklift in ground commissioning area can only handle one transport order at a time.\nDistance per transport order: 136 m\nProcess time: \n98 sec.', 'Utilization of forklift able to handle 2 transport orders at once.\nLayout optimization.', 'Reduction of transport distances.\nProcess time reduction.', '', 'Distance per transport order: \n87 m\nProcess time: \n39 sec.', '', '', 3200, 3200),
(21, 7, 'Reorganization of goods receipt', 'Project', '2020-05-06', '2019-06-03', '2020-08-05', 'Bottlenecks in goods receipt due to layout.\nLack of standardized visualization.\nThroughput time order handling:\n574 mins.\nProcess time order papers: 180 mins.\nWalk ways:\n357 km', 'New layout design.\nImplementation of new visual standards.\nElimination of manual order paper handling process.', 'Process time reduction.\nVisualization.\nDigitaliszation.\n', '', 'Process time order papers: 0 mins.\nWalk ways: 267 km', 'Throughput time order handling:\n364 mins.\n', '', 9000, 8500),
(22, 15, 'Robot welding #4', 'Project', '2020-05-06', '2018-09-30', '2020-01-30', 'Welding department is a bottleneck in productionflow.\nProcess time vs. Max capacity: 4.300 hours\nProductivity arc per welder: 18%\nWelders in process:\n7,3 workers', 'Replace manual welding processes with robotic welding process', 'Transfer parts welding assembly from manual welding to robotic welding.\nProcess time reduction.\nMax hours utilized to be reduced.', '', 'Process time vs max capacity hours: 2.900 hours\nProductivity arc per welder: 40%\nWelders in process: 4,68 workers', '', '', 350000, 0),
(23, 15, 'Robotic welding big parts', 'Project', '2020-05-06', '2019-01-15', '2020-06-30', 'Piston pumps, liquid manure spreader accessories, pumps accessories, cable drive units and alley scrapers are welded manually on a daily base.\nWelders in process:\n7\nProcess time:\n50 h/day', 'Replace manual welding processes with robotic welding process', 'Design and install a robotic production cell able to weld bigger parts and equipment on a pull system.\nProcess time reduction.', '', 'Welders in process: 4\n', 'Process time:\n28.5 h/day', '', 250000, 0),
(24, 15, 'Drive shaft fabrication', 'Project', '2020-05-06', '2020-06-24', '2020-12-14', 'Customers must reduce RPM of pumps because of vibration, with the effect of reducing performance.\nWarranty costs:\n39.000 €', 'Increase the quality of drive shaft by having a final product with low vibration and get maximum performance of PTO pumps.', 'Replace equipment by a new one made for assembly, welding of end yokes and balancing.\nDetermine with service and engineering our balancing tolerances on drive shafts.\nWarranty costs reduction.', '', '', '', 'Warranty costs:\n13.000 €', 0, 0),
(25, 15, 'Digital control of parts washing system', 'QuickWin/sinlge measure', '2020-05-06', '2019-10-01', '2020-09-25', 'Measurements are taken manually during night shift by an employee.\nWaste water rejects are done in batch by flushing the complete tub contain.\nProcess time:\n4 h/day ', 'Install digital instruments to manage and monitor water and chemicals in the pre-treatment system to clean parts before painting operation?\n', 'Install probs connected to an electronic control witch will also control valves and flowmeters.\nLess rinse contamination and usage of chemicals.\nProcess time reduction. ', '', '', 'Process time:\n1 h/day', '', 2000, 0),
(26, 18, 'Optimization warranty handling process', 'Project', '2020-05-06', '2019-08-19', '2020-04-27', 'Missing KPIs.\nBottlenecks unidentified.\nLarge backlog of parts returned.\nLead time: 69 days\nProcess time:\n78 mins.', 'Standard warranty report.\nReorganization of work areas.', 'Lead time reduction.\nProcess time reduction.', '', 'Process time:\n54 mins.', 'Lead time: 19 days\n', '', 0, 0),
(27, 22, 'Engineering welding robotics', 'Project', '2020-05-06', '2019-05-10', '2020-05-29', 'Space could be utilized better.\nMultiple jigs required.\n3 operators.\nLead times:\n45 - 55 mins.', 'Implementation of robotic welding cell', 'Shorten lead times.\nIncrease throughput of production jobs.\nOptimize space utilization.', '', '', 'Lead times: \n12 - 15 mins.\n', '', 167000, 0),
(28, 25, 'Lean in picking and conference', 'Project', '2020-05-06', '2020-02-19', '2020-05-29', 'Picking process to be optimized.\nPicking process time: 10:10?\nPicking FTE movement distance: 360 meters?\nConference process time: 15:30 mins.\n', 'Reduce movement in picking process by 20%?.\nReduce conference process time by 20%?.\nMap the processes to identify opportunities.\n', 'Shorten lead times.\nShorten movement distances.', '', 'Picking process time: 05:40?\nPicking FTE movement distance: 190 meters?\nConference process time: 12:14 mins.', '', '', 0, 0),
(29, 6, 'Flow Assembly NOVALOBE', 'Project', '2020-05-07', '2019-04-17', '2020-05-06', '•NOVALOBE pumps production via box assembly system \n•Planned throughput time for NOVALOBE assembly (basis: production order) will be exceeded\n•„Flow-Pull-Takt“ principle realized for small pump assembly in 2019 as a 1st step\n•Interface activities (big pump assembly ó shipping) are not transparent and standardized\n', '•Provision of an overall value stream analysis (end2end) for NOVALOBE pumps\n•Preparation of quick-win activities for NOVALOBE pump assembly\n•Development of future concept: flow assmebly NOVALOBE\n•Transfer of pump cover production to GEA site in Koszalin\n•Realization of NOVALOBE flow assembly based on future concept, incl. update of process- and system-landscape\n', '•Total resolution of NOVALOBE box assembly system\n•Realization of pre-assembly for NOVALOBE gears \n•Reduction of troughput time for NOVALOBE assembly due to waste reduction\n•Standardized NOVALOBE assembly and shipping process\n', '', '25% increase in productivity', 'Reduction of the throuput time by 80%', '', 0, 0),
(30, 36, ' Implementation    vibratory grinding', 'Project', '2020-05-07', '2019-08-30', '0000-00-00', '•Components in contact with the product with high demands on the surface quality are currently ground manually with hand grinders, which is a time-consuming process\n•A post-process for surface treatment is necessary on a large part of the components \n•High costs and long process times result from the method used\n•The reproducibility of the process results is low', '•Manual grinding is substituted by the manufacturing process \"vibratory grinding\" with reference to test trials.\n•The process processes components clamped in a vibrating container with abrasive material as bulk material\n•Manufacturing costs can be greatly reduced, process times can be cut and process uncertainties can be avoided\n', '•Reduction of manufacturing costs for loop-intensive separator components\n•Adaptation of surface finishing by modern production technology\n•Reduction of process times\n•Reduction of personnel costs', '', 'Reduction of process time of- 45%', '', '', 0, 0),
(31, 27, 'Digitalization  Housings / Valves / Acctuators', 'QuickWin/sinlge measure', '2020-05-07', '2019-11-01', '2020-01-15', '•All lists are filled in by hand\n•Control of tolerances only manually by employees\n•Measurements with calliper\n•Maintaining and scanning the archive', '•Compliance with the tolerances is visually supported by coloured entries. \n•Dimension transmission via bluetooth', '', '', 'Reduction of process time ', '', '', 0, 0),
(32, 36, 'Restructuring of the gripper production', 'Project', '2020-05-07', '2019-04-01', '2021-03-01', '•No separation between main & sub components\n•Crossing value streams \n•High lot sizes for subcomponents\n•Frequent deadline risks \n•Manufacturing in different production halls \n•High circulation and stock levels', '•Component-oriented manufacturing by Geifer & GKD \n•Demand-oriented production for the reduction of current stocks \n•Reduction of throughput times\n•Reduction of the processing time by establishing new manufacturing technologies \n•Implementation of a production island with optimized material flow', '', '', 'Reduction of Process time of ?-40 %', 'Reduction of the throuput time by -60%', '', 0, 0),
(33, 39, 'Automation of Compression Head Polishing', 'Project', '2020-05-05', '2019-02-04', '2020-09-30', 'Today, the entire polishing process of the compression head is entrusted to the manual processing of the workers involved, so the final quality of the product depends very much on the experience of the worker. This causes the impossibility to have a repeatability of the finishing between these components.\nThe polishing department is structured by maximum of 2 workers who have to process the compression heads. The department is now open 1 shift considering that all the operations are completely manual and very tiring.\nThe maximum output of compression head ready for the assembly is about 5 pieces per day if the workers are dedicated only on the polishing of this kind of product.', 'The introduction of the robotic technology would allow transferring the polishing process of the compression heads from manual work to an automated process (except for the final washing; about 10 min), guaranteeing a fixed output on time and with standard quality. This technology will work in 2 shifts with the possibility to take advantage of the ghost shift.\nThe manual saved hours would be replaced in the welding department, increasing its booked hours which would allow doing insourcing of one of our core components, that for production limits are partly realized by an external supplier.', 'Transferring manual work hours to a robotized polished process, the man-hours saved will be reallocated into the welding department to improve its output and reduce the manifolds’ outsourcing;\nImproving the safety of workers thanks to the transfer of this strenuous activity to a robot;\nImproving the repeatability of product quality.', '', 'Insourcing of one of our core components, manifold, that for production limits are partly realized by an external supplier. The cost of internal production is lower than the cost of external production (by outsourcing).', '', '', 115000, 115000),
(34, 39, 'Automation in the Welding Department', 'QuickWin/sinlge measure', '2020-05-05', '2019-07-15', '2020-05-22', 'The welding operation on the spindle is characterized by wasted time related to the capping of the holes with the paper tape and by a poorly ergonomic position that the operator must assume;\nAlso, there is a highly specialized resource in the department, while the other one is following a training course so there is a need to make welding operations less specialized;\nThe delivery performance of the department is low compared to the standards due to the high saturation of the department.', 'Installation of a new bench with relative equipment to automate the welding of components on the spindle.', 'Reducing the welding cycle time on the spindle by 30%;\nImproving the Delivery Performance of the department;\nGiving the department a suitable saturation level;\nMaking welding operations repeatable and less specialized;\nImproving work ergonomics.', '', 'Reducing the welding cycle time on the spindle by 30%.', '', '', 16000, 16000),
(35, 39, 'CAM software introduction', 'Project', '2020-05-05', '2019-02-04', '2020-06-12', 'A large number of programs, which in case of emergencies determine a machine stopped due to the waiting of the program;\nDifficulty in optimizing movements and trigonometric realization of the course;\nMachine tests and program revisions cause a considerable loss of productivity.', 'CAM software will allow an annual programming time saving of about 700 h, which will be used to review the \"old\" prog. and other value-based activities (e.g. change of routings, analysis of new equipment, maintenance), this will also allow a lower downtime due to the revision or lack of work programs and technical tests for a total of 333 h machine.', 'Machine downtime reduction for technical tests.\nReduction of programming time;\nOptimization of routes and processing movements.', '', 'Machine downtime reduction for technical tests: around 333h', '', '', 25000, 25000),
(36, 11, 'Efficiency increase in dept.15', 'Project', '2020-05-05', '2020-01-10', '2020-10-10', 'No visibility on planning:\nNo KPIs;\nOperators have no targets to respect;\nResistance to change.', 'Introduction of production board to share targets and to bring out critical issues;\nIntroduction of KPIs;\nMonthly report and alignment with team leaders.', 'Reduce assembly time (-5%);\nReduce production cost;\nStabilize production performance;\nImprove the forecasting capacity of the planning.', '', 'Reduce assembly time by 5%', '', '', 0, 0),
(37, 11, 'Locking ring recovery improvement', 'QuickWin/sinlge measure', '2020-05-05', '2019-11-01', '2020-01-31', 'A supplier provides cylinders with locking rings (no pay for them);\nAssembly dept throws away locking rings (different brand).\n\n', 'After checking with engineering dept, locking rings can be recovered;\nmanagement of locking rings in Kanban system with new supplier.', 'No rework for disassembly and reassembly (30 sec/piece);\nEstimated cost reduction for recovery: 4000 €/year.', '', 'Saving for recovery of locking rings', 'Saving fr kanban management', '', 0, 0),
(38, 11, 'Service packaging relayout', 'QuickWin/sinlge measure', '2020-05-05', '2019-12-15', '2020-02-28', '3 different areas to stock materials: one for small components, one for big components and one for crates;\nStock areas are far from packaging area;\nWarehouse operator needs to run about 300 meters to pick up materials.', 'New layout;\nBig components and crates are positioned close to point of use;\nPackaging area is near to central warehouse;\nRecovery about 50 square meters.', 'Time reduction to pick up service materials (-30%).', '', 'Pick up Time reduction', '', '', 0, 0),
(39, 11, 'Check painting subcontracting', 'QuickWin/sinlge measure', '2020-05-05', '2020-02-01', '2020-03-30', 'A production employee puts the drawings in alphabetical order when he creates the subcontracting order;\nA production employee manually compares the drawings on the delivery note when he receives the subcontracting order;\nA production employee manually compares the quantity of each code in the order on the quantity of same code in the delivery note when he receives the subcontracting order.', 'Implementation of an excel file to scan the barcode of drawings and to automatically compare drawings on the subcontracting order;\nAlphabetical order of the drawings isn’t needed;\nQuantity check isn’t needed in office.', 'Time reduction to manage painting subcontracting in production office', '', 'Time reduction to manage painting subcontracting', '', '', 0, 0),
(40, 11, 'Review of gas pipes', 'QuickWin/sinlge measure', '2020-05-05', '2019-09-01', '2020-01-31', 'Length of gas pipes is about 6 meters;\nHeavy to handle;\nRisk of damage;\nDifficult to transport;\nTwo operators are needed.', 'Review of gas pipes;\nLength of gas pipes is about 3 meters;\nSaving 1 hour/order during material receiving;\nSaving 0,5 hour/order during material packaging.', 'Improve handling of gas pipes;\nIncrease safety;\nEase transport.', '', 'Time reduction for reciving and packing process', '', '', 0, 0),
(41, 11, 'Cantilever for wooden crates', 'QuickWin/sinlge measure', '2020-05-05', '2019-09-01', '2020-01-31', 'Wooden crates are piled up and mixed;\nIt’s difficult to pick up a specific crate in one touch;\nExternal area is messy;\nAverage time to pick up a crate: 4,5 min.', 'Wooden crates are stored by order;\nIt’s easy to find and to pick up a specific crate in one touch;\nExtern area is ordered;\nAverage time to pick up a crate: 2,4 min.', 'Time reduction to find and to pick up a wooden crate;\nSpace reduction for wooden crates;\nRisk reduction to damage wooden crates.', '', 'Time reduction to pick up crates', '', '', 0, 0),
(42, 11, 'One piece flow for oven module', 'Project', '2020-05-05', '2019-10-01', '2020-12-31', 'Batch production;\n200 square meters occupied to assembly modules;\nLack of control;\nLack of standard works;\nDetection of errors at an advanced stage of assembly;\nFrequent reworks.', 'Assembly analysis for every kind of module and standard works definition;\nMaterials analysis for every stage of assembly;\nOne piece flow production;\nAssembly in 100 square meters;\nSaving 44 hours in prototype order.', 'Time reduction to assembly an oven module (-20%);\nSpace reduction (-50%);\nStandard works implementation;\nStable performance.', '', 'Time reduction to assembly an oven’s module', '', '', 0, 0),
(43, 2, 'Uzzano 1 - Assembly flow line for model SO', 'Project', '2020-05-05', '2019-01-07', '2020-02-03', 'Process time: 12 weeks for the assembly of the model “SO”;\nCicle Time (Assembly + Testing):  250 h per machine “SO”;\nLack of space: the machines are assembled in batch, ten machine per times;\nMaterials Flow: Components were brought to the assembly area in a disorderly way and stacked. The operator had to look for the material;\nLow Delivery Performance.', 'Assembly line with 3 stations:\n-First mechanical assembly and electrical pre-installation\n-Second station: electrical assembly\n-Third station + “Doctoring area”: Testing;\nComponents are brought to the stations according to the assembly sequence. Create standards for assembly;\nNew workbenches.', 'Obtain 240m2 in assembly area ; Process time reduction from 12 weeks to 2 weeks, reduce cycle time by 50%, Create standards for assembly; Improve Delivery Performance.', '', 'Reduction of assembly cycle time for model SO by 50 %', '', '', 25000, 10000),
(44, 2, 'Uzzano 1 - Assembly Line Multihead Weighter', 'Project', '2020-05-05', '2020-06-01', '2020-12-31', 'Lack of space: the machines were assembled in batch, 5 / 6 machines per time;\nPortfolio 2019: 18 machines;\nCycle Time 184 h per machine;\nProcess time: Lead Time was 12 week.\n', 'Define a new area to assembly machines;\nWe want to define takt time, number of workstations;\nDefine material flow, assembly sequence.', 'Reduce cycle time x machine (Multihead Weighter) by 25%;\nObtain 30 m2;\nLead time reduction from 12 weeks to 10 work days.', '', 'Reduction of assembly cycle time for model Multihead Weighter by 25 %', '', '', 0, 0),
(45, 2, 'Uzzano 2 - New manual Press', 'Project', '2020-05-05', '2020-03-15', '2020-10-30', 'The assembly process of the bushings is very tiring and long;\nThe technology now available for the operators is old and not performing (old manual press).', 'Implementation of a new semi automatic press will improve the process.', 'Time reduction in the assembly process of the bushings;\nDecrease the operator\'s effort during this job.', '', 'Reduction of assembly process time', '', '', 5900, 0),
(46, 41, 'Changes of the manufacturing process of moulding parts', 'Project', '2020-05-05', '2019-04-01', '2020-02-28', '2 joints welded for each moulding part;\n2 metal sheets for each moulding part;\nneeds to have the two metal sheets perfectly symmetrical.', 'Improve the manufacturing technology currently used for the moulding\nparts;\nReduce the number of weldings by 50%;\nReduce human error by 50% (only 1 welding for each moulding part instead of 2).', 'Reduction of work time;\nSaving cost of manpower.', '', 'Time reduction of welding and polishing activities for model Prater 80s Ø2100', '', '', 0, 0),
(47, 41, 'Changes to the\nmanufacturing process of\nmixing arms', 'Project', '2020-05-05', '2019-05-06', '2020-01-31', 'Mixing arms are components that we use to cut the curd in the stretching\nmachine;\nThe mixing arms main structure is in two pieces, which are then welded\ntogether;\nWelding of the 2 parts causes possible breakage problems use improve;\nLong lead time.', 'Lower cost;\nNo welding parts;\nNoticeable increase of resistance;\nLife cycle: nearly endless.\n', 'Change our mixing arms by manufacturing them out of just one piece;\nHigh increase of component lifespan.\n', '', 'Time reduction in the creation process of mixing arms', '', '', 0, 0),
(48, 41, 'New manufacturing process of\nexpulsion drum mould', 'QuickWin/sinlge measure', '2020-05-05', '2020-03-05', '2020-05-20', 'The forming drums are components which are used to give shape to mozzarella;\nFor very small mozzarella (1 gr.) an expulsion system in the drum is required;\nThis expulsion system is very complicated to make for our biggest machine;\nExpulsion system (now), see the next slide:\n-Step1: radial holes;\n-Step2: axial holes (very expensive).', 'Reverse the sequence work between step 1 and 2.', 'Change assembly sequence of H6XM expulsion drum mould;\nReduction of lead time;\nReduction of drum production cost.', '', 'Cycle time reduction', '', '', 0, 0),
(49, 53, 'Cable Coils Storage Improvement', 'Project', '2020-05-05', '2020-01-30', '2020-03-30', 'Unorganized stock area;\nNo training for the users for the stock management tools;\nHigh costs / high safety stock due to frequent wrong stocks.\n\nAverage 58.000€ of stock (2019)\nAverage of 6 min picking time:\n30 picking / day', 'Stock area for cable coils reorganization;\nAll users have been trained on how to pick cables for projects;\nLower safety stocks;\nObsolete cable types has been removed.', 'Remove old and unused cablecoils; \nDecrese the possibility of wrong stock quantities', '', 'Time reduction of picking time', 'Stock reduction', '', 0, 0),
(50, 53, 'Carpentry Department Reorganization', 'QuickWin/sinlge measure', '2020-05-05', '2020-01-01', '2020-03-01', 'Unsafe soldering station and equipment;\nTools are missing due to an unorganized workbench;\nNo dedicated person who keep order on the department.\n\nAverage 10 min/day spent for missing tools / equipment;\n10 FTE allowed who can use the carpentry area;\nHourly rate 44 €/-->  0,73€/min', 'We have changed the layout of the carpentry area;\nWe have installed soldering protection clothes;\n5s on the area and tool carts;\nReduced the number of FTE from 10 to 5\nFast training of the users to keep the space organized.', 'Productivity Increase;\n5s;\nSafer Operations.', '', '', '', 'Time reduction spent for missing tools ', 0, 0),
(51, 53, 'Lifting Straps Storage', 'QuickWin/sinlge measure', '2020-05-05', '2020-02-15', '2020-02-20', 'No dedicated storage for lifting straps;\nHard maintenance caused by lost straps;\nTime wasted searching for straps.\n\nAverage 5 mins / day to search for straps \n10 FTE;\nHourly rate 44 €/h-->  0,73€/min', 'Implement a dedicated mobile cart to stock Lifting Straps.', 'Dedicated and mobile stock area for Lifting Straps;\nNo more lost straps;\n5s.', '', '', '', 'Time reduction spent for searching straps ', 0, 0),
(52, 53, 'Time reduction for manufacturing security panels', 'QuickWin/sinlge measure', '2020-05-05', '2020-01-01', '2020-02-01', 'Several operations needed to build a protection part;\nTime heavy operations are needed to build a single item;\nGood training and tools are needed for the production;\nAverage working time of 20 minutes for every threaded insert or threaded rod.\n\nAverage of 1800 item/year need this operations ;\n20 min working time needed per item; \nHourly rate 43,5€/h-->  0,73€/min', 'We bought an air compressed gun and an electrowelding gun to reduce the time needed and to remove some of the tools previously needed ;\nWe can now fix the threaded insert without welding;\nWe don’t need surface treatments anymore;\nLow training time needed for new employees;\nAverage working time of 2 minutes for every threaded insert or threaded rod.', 'Production Times reduction;\nIncrease in Productivity.\n', '', 'Cycle time reduction ', '', '', 0, 0),
(53, 53, 'Air Fittings Brand Change', 'QuickWin/sinlge measure', '2020-05-05', '2020-01-01', '2020-03-01', 'Unsafe soldering station and equipment;\nTools are missing due to an unorganized workbench;\nNo dedicated person who keep order on the department;\nAverage stock around 43K€.', 'Analysis fo the Stock level and implementation of standards procedures.', 'Lower warehouse stock value for air fittings;\nBetter performance.', '', '', '5% stock decrease', '', 0, 0),
(54, 32, 'Improving productivity with traceability', 'Project', '2020-05-05', '2020-09-02', '2020-09-30', 'Assembly of filling blocks is delayed by up to 4 weeks per project due to late or incorrect parts from in-house or external supply. This results in up to 400 overtime hours (12.000€) in assembly per project.\n\nPoor traceability of components located in the GEA Vipoll facility results in parts missing from bill of materials (BOM) and delivered to assembly with delay up to 2 weeks. ', 'In order to evaluate the efficiency of our mechanical assembly, we analised the hours estimated to be needed for assembly, with the help of experienced workshop managers. We then compared them to actual hours booked on projects.\n\nAfter start of implementation for the imporvement solutions, we compared the previous results with the 2 projects leaving the assembly workshop in this time.', 'Reduce the delay and overhours in assembly by 50% (maximum 2 weeks), by increasing the time available for processing orders to external suppliers and in-house manufacturing in order to recieve the most favorable offers by 30.9.2020.\n\nImplement a system for tracking of parts in manufacturing processes.', '', 'Average efficiency in mechanical assembly has increased by 6%, from 62% to 68%. That means we achieved  16% of our 50% planned overhours reduction. In 2019 we booked around 22500 hours in mechanical assembly', '', '', 0, 0),
(55, 19, '5S in productive plant', 'QuickWin/sinlge measure', '2020-05-05', '2019-12-01', '2020-04-30', 'Materials lays in the shopfloor for several days, without being available for other demands;\nOften shopfloor areas are occupied by materials;\nMaterials and finished products lays in the same area;\nWorkstation are full of dirty and unusued tools;\nWorkstation equipment is old and damaged;\nSome safety issues are present due to old equipment and wrong work conditions;\nOngoing customer orders are not recognizable easily.', 'Activities started in the pilot shopfloor (Filter unit), all workstreams involved from CEO to shipping, new assembly layout in place.\nBasic 5S sorting, reordering and cleaning activities in place since December 2019. One mandatory hour of 5S in place for all assembly shopfloor.\nNew workstations layout started to be defined and labeled.', 'Inventory Outstanding reduction;\nArea usage reduction;\nIntroduction of standard works;\nIncrease of safety conditions;\nIncrease of cleaness;\nCreation of a materials flow.', '', '', 'Decreasing of inventory that are unused due to the separation , selection and analisys in cooperation with enginerring department. We did not buy new material dedicated to the assembly of new orders but we starts to utilize this unused residual stock.', '', 0, 0),
(56, 19, 'Warehouse relayout', 'Project', '2020-05-05', '2019-12-01', '2020-12-31', 'Warehouse locations are placed everywhere in the productive plant, often materials that are picked together are not stored near each others.\nWarehouse shelves are concentrated in two main areas, but many others are placed inside assembly shopfloors. Many WIP materials lays in front of warehouse shelves so loading of stock on the shelves sometimes is not possible.\nWarehouse shelves are just behind shopfloor workstations so shelves are used also from active workers for WIP materials and equipments. This cause mix of goods on the warehouse shelves, some are on stock, some other no.\nOften stock materials are placed where people find free space, only few materials have fixed location. High rotating materials could lay near low rotating ones.\nVertical system Modula is used for small parts. Specific policy for materials stored inside Modula are not well defined (high rotating ones). Bins inside Modula are not standardized, hundreds of bins dimensions are used, so operator needs to search through all the drawers for a free one.\nLot of materials which are physically stock are not virtually loaded in the warehouse to not increase economic value of “anonymous stock”\nSome shelves are damaged and needs to be unloaded and repaired.', 'Two warehouse areas has been refurbished with new shelves so now goods are stored in height instead of lay on the ground. Picking is easier and we create new space for warehousing.\nNew shelves has been designed to maximize warehousing capacity, so warehouse operators can no more put material without considering dimensions. New shelves has been placed distanced by 3,1 meters so it makes difficult to leave unmanaged goods in between.\nFor SAP WMS purposes (wifi coverage) we need to concentrate whole virtual stock in two main areas. This forces us to move stock away from assembly shopfloors.\nAfter emptied warehouse shelves in the assembly shopfloors, parts can be used for repairing remaining shelves reducing cost for new materials.\nUnsued shelves at the end can be placed with a new layout in the shopfloor to store only WIP materials and equipments.\nFor SAP WMS purposes, standard dimensions for Modula bins have been defined. Relayout of the whole Modula will harmonize bins type per drawer.', 'Reduce time to picking and deployment;\nReduce waste of space in warehouse;\nShorten movement paths for warehouse goods;\nImprove productive plant cleanliness and safety conditions;\nCreate specific warehouse area for spare parts stock.', '', '', '', '', 0, 0),
(57, 45, 'Assembly plan', 'Project', '2020-05-05', '2020-01-07', '2020-08-31', 'Manufacturing Plans are not updated;\nNew Manufacturing Plans are created starting from already existing similar line;\nEfficiency is calculated every week considering the whole project (not detailed).', 'Creation of Assembly Plan starting from single mechanical groups;\nTracking of progress and efficiency based on single groups.', 'Creation of Assembly Plan starting from single mechanical groups.\nThanks to a prior analysis of groups and a precise tracking, there is an evaluation of 2% decrease on assembly bloc hours (saving is calculated on 2019 hours’ projects, based on a 2% on 50736 hours and an hourly rate of 50,00 €/h).', '', 'Time reduction on assembly bloc hours by 2%', '', '', 0, 0),
(58, 19, 'Balancing rotors and assembly fans improvement', 'Project', '2020-05-05', '2037-04-20', '2020-09-30', 'The operator is working in an isolated area: to balance the rotors and assembly the fans (1 fan= assembly of 2 balanced rotors);\nThe operator will retire into 2 years;\nA lot of movements between supplier of components (x fan cycle) and Pavan (x Assembly fan);\nThe machines to balance rotors is obsolete (production could stop at any time).', 'Evaluation make/buy – Evaluation of the investment (now we have an old machine);\nBuy machine to balance the shafts and eliminate the supplier not qualificated; \nGive the machine to the components‘supplier (x fan cycle) that collaborate with us for a part of the process: to balance the rotors and fans\nRepositioning of operator that in 2 years will retire; \nImprove: kick-off meeting', 'With selection of new supplier and new technology , all the process regarding the balancing and assembly of fans is outsourced. \n\n1500 of internal assembly work hour will be outsourced : 73€/h (internal) - 30€/h (external) X 1500 = 64,5K€;\nObtain 300 m^2 in assembly area; Improve Delivery Performance; payback period 1.3 years;', '', 'complete outsourcing of Balancing rotors and assembly fans', '', '', 70000, 0),
(59, 19, 'Kanban for screws', 'QuickWin/sinlge measure', '2020-05-05', '2019-11-01', '2020-06-30', 'Around 300 hours/year lost to organize the screws (dedicated direct operator);\nShelf with a lot of screws, without standardization and logic organization;\nNo data for the quantity of the screws in the warehouse;\nA lot of screws lost and no longer used.', 'Analysis of the movements to buy the screws, into 3 last years;\nMake a list of the screws with high consumption; \nComparison of 3 different suppliers; \nClear the old area dedicated for assembly; \nImprove kanban shelves;\nKick-off meeting.', 'Save 300 h/year to manage screws (an operator free to do another job with value added), reduction of the cost for the screws, reduce the space dedicated for the screws in the assembly area.', '', 'Save direct 300 h/year to manage screws', '', '', 20000, 0),
(60, 19, 'Outsourcing: welding of the system for wet air', 'Project', '2020-05-05', '2019-11-01', '2020-01-30', 'The welding of the tubes (system for wet air) was done by a dedicated operator: 120h per order , in total 1760 h/year – 73€/h (internal hourly rate);\nThe operator will retire in 1 month;\nDifficult to learn to another operator this dedicated activity; \nSome hours dedicated only to welding.', 'Analyse the possibility of outsourcing;\nLooking for the supplier;\nOrganize a process chart to standardize the welding (in outsourcing).', 'Welding of the system for wet air completly outsourced, reduce the non value added activity, reduce the raw materials in the warehouse for the tubes, no cost of training for new internal employee dedicated on this activity.', '', 'complete outsourcing of the system for wet air ', '', '', 0, 0),
(61, 19, 'Outsourcing: light carpentry', 'Project', '2020-05-05', '2020-02-01', '2020-06-30', 'The welding of light carpentry was done by an dedicated operator operator: in total 1760 h/year – 73€/h (internal hourly rate);\nThe operator will retire in 1 month;\nDifficult to learn to another new operator this dedicated activity;\nSome hours dedicated only to welding (no value added). ', 'Analyse the possibility of outsourcing;\nLooking for the supplier;\nOrganized a process chart to standardize the welding.', 'welding of the light carpentry activity completly outsourced, reduce the non value added activity, reduce the raw materials in the warehouse for the tubes, no cost of training for new internal employee dedicated on this activity, Space Reduction by 15m^2.', '', 'complete outsourcing of the welding of light carpentry', '', '', 0, 0),
(62, 41, 'Milling process time reduction with new tool', 'Project', '2020-05-05', '2020-03-16', '2020-09-05', 'Cycle time = 40 min per piece;\nLong setup of machine tool;\nReduced machine availability for other processes (due to high cycle time per piece).', 'Try to standardize the process;\nTry to use the same tool for different mechanical processing;\nFind a new tool for:\n-Increase the feed speed;\n-Reduce cycle time.', 'With a small investment (a new tool) we can get a net cycle time reduction;\nCycle time reduction =  strong saving.', '', 'Cycle time reduction', '', '', 70, 50),
(63, 10, 'Wharehouse progress monitoring', 'Project', '2020-05-05', '2020-01-28', '2020-04-30', 'Lack of efficient management of inbound material to the warehouse and storage;\nLack of inbound material management planning;\nHigh handling, with operations repeated several times by employees with increased costs of running the warehouse;\nDifficulty in tracing the material once stored on the shelf;\nDiscrepancy between material quantities in warehouse management and the actual status of inventory.', 'Two documents have been inserted for planning: 1)Incoming Control program (where all items waiting for check are collected in order of arrival date); 2)Picking Fulfillment Program (all picks are collected in order of fulfillment request date.\n\nThe progress of the material is guaranteed by numbered pins placed on the material waiting for inspection linked to the documentation in the necessary Office to carry out the check.  ', 'Reduce warehouse running costs with significant reductions in handling and incoming control times;\nReduce the time that material is in stock;\nImprove the planning of incoming control and warehouse activities.', '', 'Time reductions in handling and incoming control times', '', '', 0, 0),
(64, 51, 'Digital Order Folders', 'Project', '2020-05-05', '2019-08-05', '2020-09-01', 'We spend 53,65 hours/year looking for folders in archive.\nWe spend 53,65 hours/year bringing the folders back into the archive. \nWe spend 332 hours/year on transportation folders between our two locations. \nWe need a fourth location for new archive if we continue having physical cardboard folders.\nWe waste time looking for missing folders. ', 'Organize ‘new’ order folders in digital format (starting from October 2019). \n A business case for ways to implement digital order folders in our two locations is to be created by November 2019.\n Repeat the process to gain the benefits of the full Lean effect for the Service department by October 2020.', 'Eliminate time wasted looking for missing folders.\nEliminate the need for transportating order folder between our two locations.\nEasy and fast access to informations from excisting order folders.\nAftersales are able to give a faster service to our customers.. ', '', 'process time reduction for creating and handling order folders', '', '', 0, 0);
INSERT INTO `projects` (`id`, `plant_id`, `name`, `type`, `change_date`, `start_date`, `end_date`, `desc_initial`, `desc_approach`, `desc_objectives`, `data_url`, `kpi_productivity`, `kpi_leadtime`, `kpi_quality`, `invest_planned`, `invest_realized`) VALUES
(65, 51, 'Alternative Surface Treatment', 'Project', '2020-05-05', '2020-01-01', '2020-12-31', 'We currently spend 312.470 Euros annually for surface finishing on our machines today.\nThese costs has many wastes and current process expenses that could be eliminated with alternate processes, annually spends identified: Environmental material waste 9.562 Euro, and cost for processing acid of 20.142 Euro.\nSome customers are not satisfied with the currently exterior surface treatment.  ', 'Implement an alternative surface treatment at our location.', 'Alternative treatment can replace 1-2 steps in the surface treatment process.\nReduce the use and handling of environmental hazardous material and equipment.\nReduce lead time.', '', 'Time reduction', '', '', 265000, 0),
(66, 5, 'New Test rig for series compressor P2', 'Project', '2020-05-05', '2019-01-01', '2020-04-30', ' - separated test rig fare away from assembly\n- Two existing test rigs\n- Separated test rig team\n- Outdated technology from 1996', '´- Creating 2. test line for series CM/NM in combination with assembly\n- Flow production of medium compressors', 'Improvement of test run throughput ', '', 'Reduction of process time -1h', 'Reduction of Lead time -1d', '', 0, 0),
(67, 5, 'Doubling the number of rotors with constant area', 'Project', '2020-05-05', '2019-03-01', '2020-05-31', '´- inappropriate layout and machine equipment', '´- Design  a line production for rotor machining\n- Reduction of lead time and material stock', '´- Shortening the machining time and lead time of XL rotors', '', 'Reduction of process time -4h / rotor', 'Reduction of Lead time -3 working day', '', 0, 0),
(68, 5, 'Remodeling washing and burring station', 'QuickWin/sinlge measure', '2020-05-05', '2019-05-01', '2019-12-10', '´- Insufficient work space for transportation conditions', '´- Replacing a washing machine and layout optimization', '´- Reduction of transport time, Improve of cleaning quality', '', 'Reduction of process time -1h/compressor', 'Reduction of Lead time -0,3 working day', 'Reduction of rework time', 0, 0),
(69, 5, 'Move XL-Assembly', 'QuickWin/sinlge measure', '2020-05-05', '2019-06-01', '2020-01-31', '´- Assembly team operates in different buildings\n- Test rig team is fragmented\n- Long foot- and driveways', '´- Placing whole assembly team in the same building\n- Improvement of economics at workplace', '´- Elimination of dead time\n- Improvement of disassembly throughput', '', 'Reduction of process time -1h/compressor', 'Reduction of Lead time -2h', '', 0, 0),
(70, 12, 'Implementation new Crankshaft production line', 'Project', '2020-05-05', '2019-03-01', '2020-12-31', '´- Long throughput time due to obsolete machine setup', '´- Reduction of Setup, Process and Throughput time', '´- Reduction of work in progress and intermediate stock.', '', 'Reduction of process time -1,5h/piece', 'Reduction of Lead time -2,5 days', '', 0, 0),
(71, 12, 'Optimizing welding in flow', 'Project', '2020-05-05', '2020-02-01', '2020-12-31', '´- Waiting times occur between stations because of unbalanced process steps', '´- Bring more welding hours to the welding robot', '´- Reduction of manual hours of final welding by transferring work to the\nwelding robot', '', 'Reduction of process time -0,6 h/compressor', 'Reduction of Lead time  -1,5days', 'Reduction of rework time -18% (0,5h/piece)', 0, 0),
(72, 12, 'Pull and Takt in Assembly Line', 'Project', '2020-05-05', '2020-02-01', '2020-12-31', '´- Assembly line is not balanced with machining department ', '´- Visual management implemented in the assembly line', '´- Implemented Takt system in Assembly line', '', 'Delivery performance from 78% to >95%', 'Reduction of WIP     -53k€', '', 0, 0),
(73, 60, 'Paint Prep and Usage – Standard Product', 'QuickWin/sinlge measure', '2020-05-05', '2020-01-30', '2020-06-30', '´-Paint must be mixed in certain quantity, no matter of volume needed for production. \n - Unused paint cannot be reused and must be discarded.', '´- Convert paint preparation process from hand mixing to a meter, mix  and dispensing system', '´- Investigate Options for paint systems', '', 'Reduction of process time -40 min / batch', '', '', 0, 0),
(74, 60, 'Paint Rework –Standard Product', 'QuickWin/sinlge measure', '2020-05-05', '2019-10-01', '2020-03-31', '´- Paint defects require touch up (rework) before unit can move to next stage of production.\n- Lack of documented inspection process leads to Quality Control inspecting unit more than once', '´- Implemented cosmetic standards for unit surfaces.\n- Engineering changed bracket to allow painter access to area\n- Proper paint prep on components', '´- Reduce rework required on painted units\n- Reduce pre-paint prep time (component masking)\n- Reduce post-paint time (removing component masking)', '', 'Reduction of process time -30 min / pice', '', 'Reduction of rework time (0,5h/piece)', 0, 0),
(75, 42, 'Conversion to more efficient welding processes', 'QuickWin/sinlge measure', '2020-05-06', '2020-01-15', '2020-04-30', '´- Welding processes are one of the bottlenecks in manufacturing\n- Previous TIG welding processes have reached their capacity limits', '`- Studies on suitable new welding processes\n- Invest in new TIP TG welding machine', '´- Implementation of welding machine with more efficient process time +25%', '', 'Reduction of process time -10% of welding hours per day ', '', '', 0, 0),
(76, 57, 'Standardize & automate Form Tube welding process', 'Project', '2020-05-05', '2019-10-16', '2020-04-13', 'No standardization:\nEach welder uses own workplace, own tools and own method of set up & welding (workorder)\n\nImportant for business:\nWelding form tubes takes up approx. a quarter of all welding done within GEA Weert', 'Dedicated welding flow line with automated tools: \n - logistically improved flow\n - more flexibility, non advanced welders can complete the task with great quality\n - setup time has been shortened -> enhanced process time', 'Standardization & automation of welding process of a Form Tube:\n - decreasing the process time by eliminating waste\n - higher quality standard by standardizing & automating tools \n - higher level of 5S, making process more transparent with better flow', '', 'Process time has been reduced from 2,78 hrs to 1,083 hrs per tube:\nsaving per tube = 1,697 hrs.\n\n138 tubes p.a. lead to total time saving of 234 hrs p.a.\n\nHourly rate of 122,67 EUR/hr gives saving of 28.704 EUR p.a.', '', '', 0, 0),
(77, 57, 'Constructing aluminum tools: the fast and easy way ', 'Project', '2020-05-05', '2020-01-02', '2020-04-01', 'Tools are designed with pencil drafts or with difficult engineering software:\n- Mistakes are easily made\n- Can take up a long time\nConstruction without guidance, technical people only can assemble the tools:\n- Rework in the assembly process, extra costs caused by mistakes\nNo or little insight in purchase costs, no clear list available at the moment of design\nApprox. 26 cabinet designs / year', 'Using Item engineering tool: it is easier to design a prototype, almost everyone can easily learn it\nClear visual output of the result before purchase\nClear overview of products, sawing list and costs\nAssembly guide with a push of a button: less mistakes, less rework in assembly\nImproved production time', 'Improve the speed of execution for designing and constructing tools and cabinets with aluminum profile\nCreate a clear and well designed prototype\nRemove mistakes, reduce costs \nMake the design and assemble process more user friendly', '', 'Process (design and assemble) time has been reduced from avg. 32 hrs to avg. 16 hrs:\nsaving per design = 16 hrs.\n\n26 designs p.a. lead to total time saving of 416 hrs p.a.\n\nHourly rate of 60 EUR/hr gives saving of 24.960 EUR p.a.', 'Lead time (incl. 2 weeks delivery) reduced from avg. 4 wks to avg. 2,5 wks', '', 0, 0),
(78, 56, 'Optimization of CutMaster Assembly', 'Project', '2020-05-07', '2019-01-01', '2020-06-30', 'In the CutMaster assembly the runner types are assembled in an assembly line (abt. 50%) and the special types are assembled in boxes. ?\nThe assembly hours vary for the different machine types between 200 and 280 hours. The average value is almost constant in the last years.', ' - Process analysis (ECRS) CutMaster\n - Process analysis (ECSR) vacuum and knife cover\n - Implementation of results of ECRS analysis\n - Simplify assembly by design changes\n - Implementation of assembly devices', ' - Increase productivity (reduction of assembly hours per machine)\n - Improve work safety', '', 'Avr. hrs for assembly to be reduced from 253 to 240 hrs\n\nSavings [EUR] = 60 (number of CutMaster assembled in 2019) x 13 (h saving/machine) x 45 (€/hour) = 35.100€', '', '', 9200, 9200),
(79, 56, 'Material Supply Assembly', 'Project', '2020-05-07', '2019-05-13', '2020-05-31', 'Material is supplied currently by a commissioner with a fork lift.\nInput and output locations are not completely defined. \nMaterial for Thermoformer assembly is stored at different intermediate storage placed („Stage Kitting areas“)\nBad ergonomics in the assembly area as material is stored on pallets on the ground\n2 employees (+ 1 substitutes) are engaged in internal transport', 'Material supply via milk run with logistic train (i.e. pallets on wagons)\nAll departments have defined input and output stations. \nLogistic train operate for TF- and CM assembly at different stations\nProcesses defined, time schedule available', 'Efficiency increase in internal logistics\nMaterial is just-in-time available at the stations resp. in the assembly boxes (pull principle)\nFork lift traffic in the assembly area only as an exception (increase of work safety)', '', 'Savings Warehouse [EUR] = 250 [working days]  x 3,27 [h saving/day] x 45 [€/hour] = 36.800€\nSavings Assembly [EUR] = 250 [working days] x 5 [minute/boxes] x 25 [assembly boxes] x 45 [€/hour] = 23.450€\nReduction fork lift (rental cost) [EUR] = 1x 1000€/year', '', '', 0, 0),
(80, 56, 'Roll out increase level of digitalization', 'Project', '2020-05-07', '2020-03-01', '2021-02-28', 'Digital handling of production orders started in pilot area.\nIn Unit Assemlby and Assembly of Support Rails:\n- Production orders, BOMs and drawings are printed \n- All documents are sorted and distributed to the production departments manually (14 days ahead)\n- In the production departments the order sequence is finetuned according workload and material availability\n- After printing the production orders they cannot be steered centrally any more (deferment of dates)', 'Orders finally planned in ERPLn (in more detail)\nShort-term release of orders (+7 days)\nPaperless distribution of orders\nOrder back log per department per day in ERP\nDrawings and BOMs online available\nImplementation in Unit Assembly, Assembly Support Rails', 'Roll out of digital handling of production orders in Unit Assembly and Assembly Support Rails', '', 'Manual handling time of production orders leads to cost of 5€ per production order. \n\nSavings [EUR] = \n = 1500 [Production order] x 5€ [process] =  7500€', '', '', 0, 0),
(81, 56, 'Reduction Lead Time Assembly', 'Project', '2020-05-07', '2019-10-07', '2020-06-30', 'Pre-assemblies for the Thermoforming department are carried out in the Unit Assembly. These are brought into the assembly box for final assembly upon request\nIn the CutMaster department, the pre-assembly of the modules is carried out during final assembly.\nIn the Marking & Coding department, previous months are processed via warehouse orders', 'Identification of further Thermoforming assemblies for the unit assembly.\nIdentification of CutMaster assemblies that can be assembled in the unit assembly.\nRedesign of the layout Unit Assembly\nOptimization of Unit Assembly.\n ', 'Increase efficiency of\nproduction due to pre-assembly by 3%.\nIntroduction of quality gates.', '', 'In departments affected by the project 64.000 production hrs are done p.a.\n\nSavings [EUR] = \n = 64.000 [assembly hours] x 3% [increase productivity] x 45 [€/h)=  86.400€    ', '', '', 0, 0),
(82, 26, 'Implementation flow assembly UniSlicer', 'Project', '2020-05-07', '2020-01-08', '2020-05-29', 'UniSlicer is assembled in classical box assembly.\nAverage lead time for assembly(mechanic + electric) 8 + 4 = 12 days.\nAverage booked hours for assembly : 130  hrs. \nMaterial supply: parts are supplied at the beginning of the assembly process.', 'Change UniSlicer Assembly from box assembly to flow assembly.\nC-Part and 5S at all workstations.\nDesign and implement JIT logistic structures.', 'Assembly line with 5 work stations. Pre-assembly on 3 stations lead time 1.5 days per pre-assembly station. Final assembly on one station in 3.5 days and electric with 4 days.\n\nReduction of assembly time to 110 h in average (- 20 h) ', '', 'Savings [EUR] = 10 (number of Unislicers) x 20 (h saving/machine) x 40 (€/hour) = 8.000€', 'Lead time in assembly reduced from 12 days to 9 days', '', 0, 0),
(83, 26, 'Process time reduction within incoming goods inspection', 'Project', '2020-05-07', '2019-06-03', '2020-05-29', 'Quality issues at supplier parts and groups often lead to scheduling problems and extra effort.\n1 of 3 points in supply chain are used by a clear process to record quality issues at parts\n - Shop Floor (Used)\n - Goods Receiving / Quality\n - Assurance (unorganized)\n\nQuality Assurance at the supplier (missing process)\n\nNo standard process defined for preventive quality assurance', 'Implementation of a new Tool for monitoring, processing and documentation\nClean up amount of marked items for Quality Assurance (QA)', 'Clear role and workflow for quality checks\nClear monitoring of items to be added /deleted from list of marked items for QA\nBelow 400 parts are marked as critical\nDocumentation of plans and results\nReduce time of checks and number of transports by 50%', '', 'Reducing effort for quality checks:\n19.500 € p.a.\n\nReducing effort for transports:\n2.500 € p.a.', '', '', 0, 0);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `projects_loi`
--

CREATE TABLE `projects_loi` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `remark` text NOT NULL,
  `subtype` text NOT NULL,
  `cost_target` int(11) NOT NULL,
  `cost_level1` int(11) NOT NULL,
  `cost_level2` int(11) NOT NULL,
  `cost_level3` int(11) NOT NULL,
  `cost_level4` int(11) NOT NULL,
  `cost_level5` int(11) NOT NULL,
  `cost_result` int(11) NOT NULL,
  `pl_date` date NOT NULL,
  `updated` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Daten für Tabelle `projects_loi`
--

INSERT INTO `projects_loi` (`id`, `project_id`, `remark`, `subtype`, `cost_target`, `cost_level1`, `cost_level2`, `cost_level3`, `cost_level4`, `cost_level5`, `cost_result`, `pl_date`, `updated`) VALUES
(1, 3, '', 'c', 28000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(2, 5, '', 'c', 23000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(3, 7, '', 'c', 4280, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(4, 9, '', 'c', 5400, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(5, 10, '', 'c', 4240, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(6, 11, '', 'c', 3200, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(7, 12, '', 'c', 40700, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(8, 13, '', 'c', 13896, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(9, 14, '', 'c', 6000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(10, 16, '', 'c', 69500, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(11, 17, '', 'c', 132000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(12, 18, '', 'c', 20000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(13, 19, '', 'c', 18000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(14, 20, '', 'c', 50000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(15, 21, '', 'c', 80000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(16, 22, '', 'c', 107000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(17, 23, '', 'c', 115000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(18, 24, '', 'c', 26000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(19, 25, '', 'c', 15000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(20, 26, '', 'c', 43000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(21, 27, '', 'c', 42000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(22, 28, '', 'c', 13000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(23, 29, '', 'c', 26100, 0, 0, 0, 0, 0, 0, '2020-06-16', '0000-00-00'),
(24, 30, '', 'c', 643000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(25, 31, '', 'c', 9672, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(26, 32, '', 'c', 752146, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(27, 32, '', 'i', 293173, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(28, 33, '', 'c', 50166, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(29, 34, '', 'c', 4000, 0, 0, 0, 0, 4000, 0, '0000-00-00', '0000-00-00'),
(30, 35, '', 'c', 19140, 0, 0, 19140, 0, 0, 0, '0000-00-00', '0000-00-00'),
(31, 36, '', 'c', 42017, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(32, 37, '', 'c', 8411, 0, 0, 0, 0, 8411, 0, '0000-00-00', '0000-00-00'),
(33, 37, '', 'i', 6628, 0, 0, 0, 0, 6628, 0, '0000-00-00', '0000-00-00'),
(34, 38, '', 'c', 3276, 0, 0, 0, 0, 3276, 0, '0000-00-00', '0000-00-00'),
(35, 39, '', 'c', 9055, 0, 0, 0, 0, 9055, 0, '0000-00-00', '0000-00-00'),
(36, 40, '', 'c', 1215, 0, 0, 0, 0, 1215, 0, '0000-00-00', '0000-00-00'),
(37, 41, '', 'c', 2772, 0, 0, 0, 0, 2772, 0, '0000-00-00', '0000-00-00'),
(38, 42, '', 'c', 99534, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(39, 43, '', 'c', 292000, 0, 0, 0, 0, 234000, 0, '0000-00-00', '0000-00-00'),
(40, 44, '', 'c', 47520, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(41, 45, '', 'c', 7696, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(42, 46, '', 'c', 4301, 0, 0, 0, 0, 4301, 0, '0000-00-00', '0000-00-00'),
(43, 47, '', 'c', 7352, 0, 0, 0, 0, 7352, 0, '0000-00-00', '0000-00-00'),
(44, 48, '', 'c', 834, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(45, 49, '', 'c', 10512, 0, 0, 0, 0, 10512, 0, '0000-00-00', '0000-00-00'),
(46, 49, '', 'i', 19000, 0, 0, 0, 0, 19000, 0, '0000-00-00', '0000-00-00'),
(47, 50, '', 'c', 7008, 0, 0, 0, 0, 7008, 0, '0000-00-00', '0000-00-00'),
(48, 51, '', 'c', 5256, 0, 0, 0, 0, 5256, 0, '0000-00-00', '0000-00-00'),
(49, 52, '', 'c', 19710, 0, 0, 0, 0, 19710, 0, '0000-00-00', '0000-00-00'),
(50, 53, '', 'i', 2150, 0, 0, 0, 2150, 0, 0, '0000-00-00', '0000-00-00'),
(51, 54, '', 'c', 40203, 0, 0, 0, 0, 7356, 0, '0000-00-00', '0000-00-00'),
(52, 55, '', 'i', 65000, 0, 0, 0, 0, 65000, 0, '0000-00-00', '0000-00-00'),
(53, 57, '', 'c', 50000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(54, 58, '', 'c', 64500, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(55, 59, '', 'c', 12000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(56, 60, '', 'c', 82000, 0, 0, 0, 0, 30000, 0, '0000-00-00', '0000-00-00'),
(57, 61, '', 'c', 82000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(58, 62, '', 'c', 6204, 0, 0, 2086, 0, 0, 0, '0000-00-00', '0000-00-00'),
(59, 63, '', 'c', 4039, 0, 0, 0, 0, 4039, 0, '0000-00-00', '0000-00-00'),
(60, 64, '', 'c', 17952, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(61, 65, '', 'c', 29704, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(62, 66, '', 'c', 50400, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(63, 67, '', 'c', 131040, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(64, 68, '', 'c', 151200, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(65, 69, '', 'c', 17136, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(66, 70, '', 'c', 120750, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(67, 70, '', 'i', 10000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(68, 71, '', 'c', 75900, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(69, 72, '', 'c', 10000, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(70, 72, '', 'i', 53500, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(71, 73, '', 'c', 23232, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(72, 74, '', 'c', 35200, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(73, 75, '', 'c', 13709, 0, 0, 0, 0, 0, 0, '0000-00-00', '0000-00-00'),
(74, 76, '', 'c', 28704, 0, 0, 28704, 0, 0, 0, '2020-07-01', '0000-00-00'),
(75, 77, '', 'c', 24960, 0, 0, 24960, 0, 0, 0, '2020-07-01', '0000-00-00'),
(76, 78, '', 'c', 35100, 0, 0, 35100, 0, 0, 0, '2020-07-01', '0000-00-00'),
(77, 79, '', 'c', 51250, 0, 0, 0, 51250, 0, 0, '2020-07-01', '0000-00-00'),
(78, 80, '', 'c', 7500, 0, 0, 7500, 0, 0, 0, '2021-01-01', '0000-00-00'),
(79, 81, '', 'c', 86400, 0, 0, 86400, 0, 0, 0, '2020-07-01', '0000-00-00'),
(80, 82, '', 'c', 8000, 0, 0, 0, 8000, 0, 0, '2020-07-01', '0000-00-00'),
(81, 83, '', 'c', 22000, 0, 0, 0, 22000, 0, 0, '2020-07-01', '0000-00-00');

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
  `changed` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Daten für Tabelle `projects_milestones`
--

INSERT INTO `projects_milestones` (`id`, `project_id`, `milestone_no`, `deliverables`, `target`, `expected`, `changed`) VALUES
(1, 33, 1, 'Project Charter: targets setting', '2019-02-15', '2019-02-15', '0000-00-00'),
(2, 33, 2, 'Measure Phase: process timing detection (on Gemba)', '2019-03-22', '2019-03-22', '0000-00-00'),
(3, 33, 3, 'Analyse Phase: critical operations pointed out', '2019-03-29', '2019-03-29', '0000-00-00'),
(4, 33, 4, 'Analyse Phase: supplier screening', '2019-07-09', '2019-07-09', '0000-00-00'),
(5, 33, 5, 'Analyse Phase: solution evaluation and selection', '2019-07-30', '2019-07-30', '0000-00-00'),
(6, 33, 6, 'Improve Phase: further tests with the selected supplier', '2019-11-14', '0000-00-00', '0000-00-00'),
(7, 33, 7, 'Improve Phase: robotized polished area installation', '2019-12-19', '2019-12-19', '0000-00-00'),
(8, 33, 8, 'Improve Phase: final tests and programming finalization', '2019-04-03', '2020-09-30', '0000-00-00'),
(9, 34, 1, ' Project Charter: targets setting ', '2019-07-25', '2019-07-25', '0000-00-00'),
(10, 34, 2, 'Measure Phase: components database creation', '2019-08-02', '2019-08-02', '0000-00-00'),
(11, 34, 3, 'Measure Phase: process timing detection (on Gemba)', '2019-09-06', '2019-09-06', '0000-00-00'),
(12, 34, 4, 'Analyse Phase: supplier screening', '2019-11-19', '2019-11-19', '0000-00-00'),
(13, 34, 5, 'Analyse Phase: solution evaluation and selection', '2019-12-09', '2019-12-09', '0000-00-00'),
(14, 34, 6, 'Improve Phase: new equipment installation', '2020-02-07', '0000-00-00', '0000-00-00'),
(15, 34, 7, 'Improve Phase: tests and training with the new technology', '2020-04-30', '0000-00-00', '0000-00-00'),
(16, 34, 8, 'Control Phase: change of routings time on SAP', '2020-05-22', '0000-00-00', '0000-00-00'),
(17, 42, 1, ' Targets definition ', '2019-10-07', '2019-10-07', '0000-00-00'),
(18, 42, 2, 'Assembly study for every oven’s family ', '2019-10-30', '2019-11-15', '0000-00-00'),
(19, 42, 3, 'Standard works definition and study of the layout of the assembly line', '2019-11-22', '2019-11-22', '0000-00-00'),
(20, 42, 4, 'Assembly an oven in “one piece flow” mode', '2019-12-31', '2019-12-31', '0000-00-00'),
(21, 42, 5, 'Assembly for every oven’s family  in “one piece flow” mode', '2020-04-30', '0000-00-00', '0000-00-00'),
(22, 42, 6, 'Improve: visual management (lines on the floor, OPL,…)', '2020-05-31', '0000-00-00', '0000-00-00'),
(23, 42, 7, 'Improve: interface with purchase dept for the packaging of materials and with engineering dept for design changes', '2020-06-30', '0000-00-00', '0000-00-00'),
(24, 42, 8, 'Control: check results', '2020-12-31', '0000-00-00', '0000-00-00'),
(25, 43, 1, ' Targets setting ', '2019-01-18', '2019-02-08', '0000-00-00'),
(26, 43, 2, 'Measure, process timing detection and analysis of the production volume', '2019-03-15', '2019-04-03', '0000-00-00'),
(27, 43, 3, 'Analyse Phase: creation of the SOPs', '2019-05-16', '2019-05-16', '0000-00-00'),
(28, 43, 4, 'Analyse Phase: new line layout solution ', '2019-05-31', '2019-05-31', '0000-00-00'),
(29, 43, 5, 'Analyse Phase: creation of new scheduling method', '2019-06-14', '2019-06-14', '0000-00-00'),
(30, 43, 6, 'Improve Phase: realization new line layout', '2019-07-01', '0000-00-00', '0000-00-00'),
(31, 43, 7, 'Improve: kick off', '2019-08-24', '2019-08-24', '0000-00-00'),
(32, 43, 8, 'Control phase: check results', '2020-02-03', '2020-02-03', '0000-00-00'),
(33, 58, 1, ' Targets setting  ', '2020-04-28', '2020-04-28', '0000-00-00'),
(34, 58, 2, 'Analysis of pros and cons', '2020-05-06', '2020-05-06', '0000-00-00'),
(35, 58, 3, 'Analyse the different offers to buy the machine', '2020-05-18', '2020-05-18', '0000-00-00'),
(36, 58, 4, 'Organization of the process standards with new supplier ', '2020-06-06', '0000-00-00', '0000-00-00'),
(37, 58, 5, 'Improve: realization of the project ', '2020-07-20', '0000-00-00', '0000-00-00'),
(38, 58, 6, 'Improve: kick off ', '2020-09-10', '0000-00-00', '0000-00-00'),
(39, 59, 1, ' Targets setting  ', '2019-12-20', '2019-12-20', '0000-00-00'),
(40, 59, 2, 'Analysis of the movements of the screws', '2020-01-30', '2020-01-30', '0000-00-00'),
(41, 59, 3, 'Evaluation of 3 different suppliers', '2020-03-01', '2020-05-01', '0000-00-00'),
(42, 59, 4, 'Clear area from old screws and from shelf dedicated', '2020-06-01', '0000-00-00', '0000-00-00'),
(43, 59, 5, 'Improve: Positioning of the new Kanban’s shelves ', '2020-06-15', '0000-00-00', '0000-00-00'),
(44, 59, 6, 'Improve: Kick-off meeting', '2020-07-01', '0000-00-00', '0000-00-00'),
(45, 60, 1, ' Targets setting  ', '2019-11-10', '2019-11-10', '0000-00-00'),
(46, 60, 2, 'Analyse the possibility of outsourcing ', '2019-11-30', '2019-11-30', '0000-00-00'),
(47, 60, 3, 'Looking for the supplier', '2020-01-09', '2020-01-09', '0000-00-00'),
(48, 60, 4, 'Organize a process chart to standardize the activity ', '2020-01-27', '2020-02-20', '0000-00-00'),
(49, 60, 5, 'Improve : kick-off meeting ', '2020-02-24', '2020-02-24', '0000-00-00'),
(50, 61, 1, ' Targets setting  ', '2020-02-05', '2020-02-05', '0000-00-00'),
(51, 61, 2, 'Analyse the possibility of outsourcing ', '2020-02-24', '2020-02-24', '0000-00-00'),
(52, 61, 3, 'Looking for the supplier ', '2020-03-16', '2020-03-16', '0000-00-00'),
(53, 61, 4, 'Improve : kick-off meeting', '2020-06-30', '0000-00-00', '0000-00-00'),
(54, 62, 1, ' Targets setting ', '2020-03-23', '2020-03-23', '0000-00-00'),
(55, 62, 2, 'Measure, process timing detection and analysis cycle time for the first moulding prater sector', '2020-04-07', '2020-04-07', '0000-00-00'),
(56, 62, 3, 'Measure, process timing detection and analysis cycle time for the second moulding prater sector', '2020-04-09', '2020-04-14', '0000-00-00'),
(57, 62, 4, 'Analyse Phase and dentify a and buy new tool', '2020-04-15', '2020-04-27', '0000-00-00'),
(58, 62, 5, 'Improve Phase: Use the new tool for the work cycle', '2020-04-29', '2020-04-29', '0000-00-00'),
(59, 62, 6, 'Improve Phase: kick off', '2020-05-04', '0000-00-00', '0000-00-00'),
(60, 62, 7, 'Control Phase: check results for the first sector', '2020-05-05', '2020-05-05', '0000-00-00'),
(61, 62, 8, 'Control Phase: check results for the next sectors', '2020-09-05', '0000-00-00', '0000-00-00'),
(62, 64, 1, ' Target setting for business case of ways to implement digital order folders in our two locations. ', '2019-08-23', '2019-09-01', '0000-00-00'),
(63, 64, 2, 'Pilot project start', '2019-10-22', '2019-10-30', '0000-00-00'),
(64, 64, 3, 'Evaluation of pilot project', '2020-05-14', '0000-00-00', '0000-00-00'),
(65, 64, 4, 'Implementation of Digital Orders as standard', '2020-06-01', '0000-00-00', '0000-00-00'),
(66, 64, 5, 'Analyze improvements', '2020-08-17', '0000-00-00', '0000-00-00'),
(67, 64, 6, 'Start next phase of fully digital order handling', '2020-09-01', '0000-00-00', '0000-00-00'),
(68, 78, 1, ' Process analysis (ECRS) CutMaster ', '2019-04-30', '2019-04-12', '0000-00-00'),
(69, 78, 2, 'Process analysis (ECRS) for vacuum', '2019-12-31', '2019-12-02', '0000-00-00'),
(70, 78, 3, 'Process analysis (ECRS) for knife cover', '2019-06-30', '2019-07-04', '0000-00-00'),
(71, 78, 4, 'Implementation of results of ECRS analysis', '2020-06-30', '2020-06-30', '0000-00-00'),
(72, 78, 5, 'Implementation of assembly devices', '2020-02-28', '2020-01-31', '0000-00-00'),
(73, 78, 6, 'Simplify assembly by design changes', '2020-06-30', '2044-01-02', '0000-00-00'),
(74, 78, 7, 'Reduction of standard time', '2020-06-30', '2020-06-30', '0000-00-00'),
(75, 79, 1, ' Material supply via milk run with logistic train (i.e. pallets on wagons) ', '2020-05-31', '2020-05-31', '0000-00-00'),
(76, 79, 2, 'Set up stage kitting', '2019-12-31', '2019-12-08', '0000-00-00'),
(77, 79, 3, 'All departments have defined input and output stations', '2019-10-31', '2019-12-01', '0000-00-00'),
(78, 79, 4, 'Logistic train operate for TF- and CM assembly at different stations', '2020-01-31', '2019-12-01', '0000-00-00'),
(79, 79, 5, 'Processes defined, time schedule available', '2019-06-30', '2019-06-30', '0000-00-00'),
(80, 80, 1, ' Orders finally planned in ERPLn (in more detail) ', '2020-04-30', '2020-04-30', '0000-00-00'),
(81, 80, 2, 'Short-term release of orders (+7 days)', '2020-04-30', '2020-04-30', '0000-00-00'),
(82, 80, 3, 'Paperless distribution of orders', '2020-04-30', '2020-04-30', '0000-00-00'),
(83, 80, 4, 'Order back log per department per day in ERP', '2020-04-30', '2020-04-24', '0000-00-00'),
(84, 80, 5, 'Drawings and BOMs online available', '2020-04-30', '2020-04-30', '0000-00-00'),
(85, 80, 6, 'Implementation in Unit Assembly, Assembly Support Rails', '2021-02-28', '2044-07-04', '0000-00-00'),
(86, 81, 1, ' Identification of further Thermoforming assemblies for the unit assembly ', '2020-02-28', '2020-03-05', '0000-00-00'),
(87, 81, 2, 'Identification of CutMaster assemblies that can be assembled in the unit assembly', '2020-02-28', '2020-03-24', '0000-00-00'),
(88, 81, 3, 'Redesign of the layout Unit Assembly', '2020-06-30', '2020-06-30', '0000-00-00'),
(89, 81, 4, 'Optimization of Unit Assembly', '2020-06-30', '2020-06-30', '0000-00-00'),
(90, 82, 1, ' Process timing detection and analysis of the production volume ', '2020-01-08', '2020-01-08', '0000-00-00'),
(91, 82, 2, 'Analyse Phase: creation of the SOPs', '2020-01-31', '2020-04-30', '0000-00-00'),
(92, 82, 3, 'New layout solution integration into MegaSlicer ', '2020-01-31', '2020-01-02', '0000-00-00'),
(93, 82, 4, 'Definition of workflow within flow assembly (stations)', '2020-02-15', '2020-02-22', '0000-00-00'),
(94, 82, 5, 'Realization new line layout and implementation', '2020-03-30', '2020-03-30', '0000-00-00'),
(95, 82, 6, 'Testing phase – prototyping ', '2020-04-30', '0000-00-00', '0000-00-00'),
(96, 82, 7, 'Control phase - check results', '2020-05-29', '0000-00-00', '0000-00-00'),
(97, 82, 8, 'Verification process time and production volume', '2020-05-29', '0000-00-00', '0000-00-00'),
(98, 83, 1, ' Define process and its role in general quality assurance ', '2019-06-17', '2019-06-17', '0000-00-00'),
(99, 83, 2, 'Create tool monitoring', '2019-08-30', '2019-08-27', '0000-00-00'),
(100, 83, 3, 'Add material flow information to marked items', '2019-10-01', '2019-10-01', '0000-00-00'),
(101, 83, 4, 'Clean up data base', '2019-10-01', '2019-10-01', '0000-00-00'),
(102, 83, 5, 'SAP: Implementation of Interface', '2019-12-31', '2020-05-06', '0000-00-00'),
(103, 83, 6, 'Upgrade to new computers / Windows 10', '2019-12-31', '0000-00-00', '0000-00-00'),
(104, 83, 7, 'Implementation of new process and tool', '2019-12-31', '2020-02-05', '0000-00-00'),
(105, 83, 8, 'Control phase and check results', '2020-05-29', '0000-00-00', '0000-00-00');

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plant_id` (`plant_id`);

--
-- Indizes für die Tabelle `projects_loi`
--
ALTER TABLE `projects_loi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indizes für die Tabelle `projects_milestones`
--
ALTER TABLE `projects_milestones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`) USING BTREE;

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `plants`
--
ALTER TABLE `plants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT für Tabelle `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT für Tabelle `projects_loi`
--
ALTER TABLE `projects_loi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT für Tabelle `projects_milestones`
--
ALTER TABLE `projects_milestones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`);

--
-- Constraints der Tabelle `projects_loi`
--
ALTER TABLE `projects_loi`
  ADD CONSTRAINT `projects_loi_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

--
-- Constraints der Tabelle `projects_milestones`
--
ALTER TABLE `projects_milestones`
  ADD CONSTRAINT `projects_milestones_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
