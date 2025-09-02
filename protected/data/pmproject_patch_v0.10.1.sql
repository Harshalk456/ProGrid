-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.9.1 to version 0.10.1.
-- remark: 

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pmproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `machines`
--

CREATE TABLE `machines` (
  `machine_id` int(11) NOT NULL,
  `plant_id` int(11) NOT NULL,
  `production_technology_id` int(11) NOT NULL,
  `machine_name` text NOT NULL,
  `fabrication_year` int(11) NOT NULL,
  `control_type` text NOT NULL,
  `windows_version` text NOT NULL,
  `is_dnc_connected` tinyint(1) NOT NULL,
  `cam_system` text NOT NULL,
  `remaining_depreciation_time` int(11) NOT NULL,
  `remaining_booked_value` int(11) NOT NULL,
  `dimensions` text NOT NULL,
  `yearly_workorders` int(11) NOT NULL,
  `batch_size_range` text NOT NULL,
  `average_batch_size` int(11) NOT NULL,
  `shifts_number` int(11) NOT NULL,
  `operators_per_shift` decimal(10,2) NOT NULL,
  `hours_per_shift` decimal(10,2) NOT NULL,
  `yearly_working_days` int(11) NOT NULL,
  `avg_yearly_use` int(11) NOT NULL,
  `usage_projects` int(11) NOT NULL,
  `usage_after_sale` int(11) NOT NULL,
  `usage_prototype`int(11) NOT NULL,
  `usage_repair` int(11) NOT NULL,
  `avg_yearly_maintenance_cost` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

--
-- Dumping data for table `machines`
--

INSERT INTO `machines` (`machine_id`, `plant_id`, `production_technology_id`, `machine_name`, `fabrication_year`, `control_type`, `windows_version`, `is_dnc_connected`, `cam_system`, `remaining_depreciation_time`, `remaining_booked_value`, `dimensions`, `yearly_workorders`, `batch_size_range`, `average_batch_size`, `shifts_number`, `operators_per_shift`, `hours_per_shift`, `yearly_working_days`, `avg_yearly_use`, `usage_projects`, `usage_after_sale`, `usage_prototype`, `usage_repair`, `avg_yearly_maintenance_cost`, `created_at`, `updated_at`) VALUES
(1, 28, 39, 'PBR Bohrwerk', 1989, 'E.C.S 2100', 'N/A', 1, 'on machine', 0, 0, '8000x8000', 20, '1-5', 2, 1, '0.20', '7.00', 220, 19, 90, 10, 0, 0, 0, '2020-09-24 07:05:00', '2020-09-24 07:05:00'),
(2, 28, 35, 'Union Bohrwerk', 2003, 'Heidenheim', 'N/A', 1, 'N/A', 0, 0, '8000x8000', 70, '1-5', 2, 1, '1.00', '7.00', 220, 68, 90, 10, 0, 0, 2000, '2020-09-24 07:09:09', '2020-09-24 07:09:09');

-- --------------------------------------------------------

--
-- Table structure for table `plant_strategic_factors`
--

CREATE TABLE `plant_strategic_factors` (
  `plant_strategic_factor_id` int(11) NOT NULL,
  `plant_id` int(11) NOT NULL,
  `strategic_factor_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL DEFAULT '0',
  `value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

-- --------------------------------------------------------

--
-- Table structure for table `production_technologies`
--

CREATE TABLE `production_technologies` (
  `production_technology_id` int(11) NOT NULL,
  `production_activity` text NOT NULL,
  `activity_name` text NOT NULL,
  `definition` text
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

--
-- Dumping data for table `production_technologies`
--

INSERT INTO `production_technologies` (`production_technology_id`, `production_activity`, `activity_name`, `definition`) VALUES
(1, 'Assembly', 'Assembly, Components manual (at the workbench, high flexibilization)', 'Assembly of components in batch sizes, modularization and standardization available, minor adjustments to the product are taken into account'),
(2, 'Assembly', 'Assembly, Components manual (U-shapped assembly \"box\", standardized workflow )', 'Assembly of components in batch sizes, modularization and standardization available, minor adjustments to the product are taken into account'),
(3, 'Assembly', 'Assembly, Components hybrid assembly (Human-Machine Cooperation)', 'Parts supplyd to assembly, and/or quality assurance may be supplied  to human or machine, Assembly of components in batch sizes, modularization and standardization available,'),
(4, 'Assembly', 'Assembly, End-Assembly (electrical)', 'Final electrical assembly, working with circuit diagrams, installing electrical hardware. I / O (testing) check not included'),
(5, 'Assembly', 'Assembly, End-Assembly mechanical (manual  line-assembly)', 'Assembling of machines and / or equipment according to customer requirements, modularization available, variance of dimensions of the assembly allows repeatability'),
(6, 'Assembly', 'Assembly, End-Assembly mechanical (manual  at the  Box assembly)', 'Assembling of machines and / or equipment according to customer requirements, modularization available, dimensions of the assembly order-specific, continuous repeatability of the assembly process is not achievable (the oposite of line- production)'),
(7, 'Assembly', 'Assembly, End-Assembly (spares, at the workbench )', 'Assembly of spare parts,'),
(8, 'Assembly', 'Assembly, End-Assembly (spares, u shapped assembly \"box\")', 'Assembly of spare parts,'),
(9, 'Assembly', 'Assembly, welding (components)', 'Assembly of components with welding production technology in batches> 10, modularization and standardization available, minor adjustments to the product are taken into account'),
(10, 'Assembly', 'Assembly, welding (sheet metal work)', 'Assembly of complex structure / machines with welding production technology, main components are made of sheet metal'),
(11, 'Assembly', 'Assembly, welding (skids, piping workflow)', 'Assembly of machines and process skids with welding production technology, main components are pipes and valves'),
(12, 'Testing', 'Balancing', 'symmetrical balancing of axially symmetrical components and assemblies with the aim of uniform weight distribution'),
(13, 'Testing', 'Testing (with test bench)', 'Testing on the test bench, the function of the product is finally checked on the basis of a specification'),
(14, 'Testing', 'Testing (electrical, I/O Check)', 'testing of electrical components'),
(15, 'Testing', 'Non destructive testing (NDT)', '	e.g. Certified personnel for VT, PT, RT, UT, MT, testing of Surfcae-, Cracks-, Welding-Quality '),
(16, 'Testing', 'Testing (generell)', 'Dimensional tests, material tests, leak tests, wall thickness measurements'),
(17, 'Testing', 'Installation Qualification', 'testing acc. Pharma requirements'),
(18, 'Testing', 'Operation Qualification', 'testing documentation acc. Pharma requirements'),
(19, 'metal & plastic forming', 'Bending of pipes', 'Pipe bending including 3D tube bending machines'),
(20, 'metal & plastic forming', 'Bending of profiles', 'Bending of profiles such as square tubes, T-steel, angle steel, according to EN 10365'),
(21, 'metal & plastic forming', 'Deep drawing (2-dimensional, sheets)', 'Deep drawing is a sheet metal forming process in which a sheet metal blank is radially drawn into a forming die by the mechanical action of a punch'),
(22, 'metal & plastic forming', 'Collaring/ Massive cold forming (flow forming)', 'hydraulic or mechanical necking of pipes and fittings to create hygienic connections'),
(23, 'metal & plastic forming', 'Silicon-Forming', 'forming process, raw material plastic'),
(24, 'metal & plastic forming', 'Foam injection, polyurethane', 'Nur In Galliera Veneta (Pavan) 11.675Std'),
(25, 'metal & plastic forming', 'Bending of sheets', 'with roller bending machines or with a folding bench'),
(26, 'Cutting', 'Laser Cutting', 'Cutting of sheets and pipes with Laser'),
(27, 'Cutting', 'Plasma Cutting / Oxy fuel cutting', 'Cutting of sheets and pipes with plasma'),
(28, 'Cutting', 'Cutting (mechanical)', 'cutting general, conventional'),
(29, 'E/P Production', 'Wiring', 'Electro-pneumatic installation of components and assemblies based on a circuit diagram'),
(30, 'E/P Production', 'Electrical cabinet manufacturing', 'Manufacturing of Electrical cabinets'),
(31, 'Welding', 'Manual Welding', 'TIG, MIG / MAG, electrode'),
(32, 'Welding', 'semi mechanised welding', 'at least one axis is moved semi-automatically, e.g. Plasma, laser, TIG, MIG, UP'),
(33, 'Welding', 'Orbital welding', 'Circular weld seams with open or closed rotary welding heads'),
(34, 'Welding', 'Brazing', 'brazing, hard soldering, flame brazing'),
(35, 'CNC Machining', 'CNC Machining - milling/drilling 3-5 achses', 'Three axis milling machine with three linear axes'),
(36, 'CNC Machining', 'CNC Machining - milling/drilling 5-7 achses', 'Three linear and two rotary axes, so that the tool can be moved in any direction relative to the workpiece'),
(37, 'CNC Machining', 'CNC Machining - plastics', 'Milling of plastic components'),
(38, 'CNC Machining', 'CNC Machining - sawing', 'cutting with CNC controlled saws '),
(39, 'CNC Machining', 'CNC Machining - turning/milling multi-spindle machining centers', 'Several spindles with workpieces are stored in a spindle drum and are processed at the same time, up to 20 CNC Axis'),
(40, 'CNC Machining', 'CNC Machining - turning 3 achses', 'Basic operations in turning, flad bed lathe, vertival lathe, swiss type lathe etc.'),
(41, 'CNC Machining', 'CNC Machining - turning > 3 achses', 'Lathes with spindle and counter spindle and / or turret'),
(42, 'CNC Machining', 'CNC Machining - High Speed Cutting, HSC, turning and milling', 'the cutting speed is 5 to 10 times higher than in the conventional range'),
(43, 'Conventional machining', 'Conventional Machining turning', 'Basic operations in turning'),
(44, 'Conventional machining', 'Grinding', 'mechanical grinding e.g. for creating high workpiece fits (whetstone)'),
(45, 'Surface Treatment', 'Polishing', 'mechanical grinding to create a defined surface quality (hygienic requirements)'),
(46, 'Surface Treatment', 'Blasting', 'surface treatment (A pressurised fluid, typically compressed air is used to propel the blasting material '),
(47, 'Surface Treatment', 'Other surface treatments than polishing/blasting', NULL),
(48, 'Surface Treatment', 'Pickling / Passivaiting', 'A solution called pickle liquor, which usually contains acid, is used to remove the surface impurities'),
(49, 'Surface Treatment', 'Laser Hardening', 'the process is particularly suitable for hardening components subject to wear'),
(50, 'Surface Treatment', 'Galvanizing', 'is the process of applying a protective zinc coating to steel or iron, to prevent rusting.'),
(51, 'Surface Treatment', 'Painting', 'is the process of applying a protective paint coating to steel or iron, to prevent rusting.'),
(52, 'Surface Treatment', 'Trovellieren', NULL),
(53, 'Surface Treatment', 'Other coating than painting/galvanizing', NULL),
(54, 'Other', 'Heat treatment', 'Heat treatment involves the use of heating or chilling, normally to extreme temperatures, to achieve the desired result such as hardening or softening of a material.'),
(55, 'Other', 'Insulation', 'mounting of insulation'),
(56, 'Other', 'Additive Manufacturing metal', '3D Printing (SLS, SHS or SLM, EBM printing processes)'),
(57, 'Other', 'Additive Manufacturing plastic', '3D Printing (FDM,FFF,FLM,MJM, or STL, SLA Processes)'),
(58, 'Other', 'Other', NULL),
(59, 'Assembly', 'Assembly hygienic', 'Assembly of products that have special hygienic requirements such as Special hygiene rules EHEDG GMP, ASME BPE, 3A Sanitary, without testing activities');

-- --------------------------------------------------------

--
-- Table structure for table `product_groups`
--

CREATE TABLE `product_groups` (
  `product_group_id` int(11) NOT NULL,
  `product_group_name` text NOT NULL,
  `product_group_description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

--
-- Dumping data for table `product_groups`
--

INSERT INTO `product_groups` (`product_group_id`, `product_group_name`, `product_group_description`) VALUES
(1, 'Aseptic valve units', NULL),
(2, 'Aseptic valves', NULL),
(3, 'Bakery', NULL),
(4, 'Beer & alcoholic beverage', NULL),
(5, 'Bock Compressors', NULL),
(6, 'Cooling', NULL),
(7, 'Crystallization', NULL),
(8, 'Decanter', NULL),
(9, 'Dies', NULL),
(10, 'Extrusion', NULL),
(11, 'Filling & packaging', NULL),
(12, 'Food Solution', NULL),
(13, 'Frozen food', NULL),
(14, 'Grain Handling', NULL),
(15, 'Homogenizer', NULL),
(16, 'Liquid techn.', NULL),
(17, 'Manure/ Manure Pumps', NULL),
(18, 'Milking/ Feeding', NULL),
(19, 'Milling', NULL),
(20, 'Multiple', NULL),
(21, 'Non-alcoholic beverage', NULL),
(22, 'Packaging (Pasta)', NULL),
(23, 'Packaging (Slicing & Packaging)', NULL),
(24, 'Pasta (mixer & blenders)', NULL),
(25, 'Pharma Solid: Granulators, Tablet Presses, Material handling', NULL),
(26, 'Pharma w/o solid: Liquid Dosage; Biopharma, Blood products', NULL),
(27, 'Piston compressor', NULL),
(28, 'Powder handling & packag.', NULL),
(29, 'Product Group', NULL),
(30, 'Pumps', NULL),
(31, 'Screw compressors', NULL),
(32, 'Separators', NULL),
(33, 'Skids', NULL),
(34, 'Skids/ Packages/ Chiller (Components)', NULL),
(35, 'Skids/ Packages/ Chiller (Projects)', NULL),
(36, 'Skids/ Packages/ Chiller (Skids)', NULL),
(37, 'Slicing', NULL),
(38, 'Thermal separation', NULL),
(39, 'Valve units/ block/ matrix', NULL),
(40, 'Valves', NULL);
-- --------------------------------------------------------

--
-- Table structure for table `product_plants`
--

CREATE TABLE `product_plants` (
  `product_plant_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `plant_id` int(11) NOT NULL,
  `leading_plant_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

-- --------------------------------------------------------

--
-- Table structure for table `strategic_factors`
--

CREATE TABLE `strategic_factors` (
  `strategic_factor_id` int(11) NOT NULL,
  `shortname` text NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `category` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

--
-- Changes to `products` table
--

ALTER TABLE `products`
   ADD COLUMN `is_cost_configured` tinyint(1) NOT NULL,
   ADD COLUMN `quantity` int(11) NOT NULL,
	 ADD COLUMN `yearly_booked_hours` int(11) NOT NULL,
	 ADD COLUMN `destination` text NOT NULL,
   DROP COLUMN `business_unit`,
   DROP COLUMN `product_group`;

--
-- Changes to `booked_hours` table
--

ALTER TABLE `booked_hours`
   ADD COLUMN `production_technology_id` int(11) NOT NULL AFTER `products_id`,
   ADD COLUMN `month` int(11) NOT NULL AFTER `year`,
   ADD COLUMN `is_computed` tinyint(1) NOT NULL;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `machines`
--
ALTER TABLE `machines`
  ADD PRIMARY KEY (`machine_id`),
  ADD KEY `plant_id` (`plant_id`),
  ADD KEY `production_technology_id` (`production_technology_id`);

--
-- Indexes for table `plant_strategic_factors`
--
ALTER TABLE `plant_strategic_factors`
  ADD PRIMARY KEY (`plant_strategic_factor_id`),
  ADD KEY `plant_id` (`plant_id`),
  ADD KEY `strategic_factor_id` (`strategic_factor_id`);

--
-- Indexes for table `production_technologies`
--
ALTER TABLE `production_technologies`
  ADD PRIMARY KEY (`production_technology_id`),
  ADD UNIQUE KEY `production_technology_id` (`production_technology_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD KEY `product_group_id` (`product_group_id`),
  ADD KEY `business_unit_id` (`business_unit_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `booked_hours`
  ADD KEY `production_technology_id` (`production_technology_id`);

--
-- Indexes for table `product_groups`
--
ALTER TABLE `product_groups`
  ADD PRIMARY KEY (`product_group_id`);

--
-- Indexes for table `product_plants`
--
ALTER TABLE `product_plants`
  ADD PRIMARY KEY (`product_plant_id`),
  ADD KEY `plant_id` (`plant_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `strategic_factors`
--
ALTER TABLE `strategic_factors`
  ADD PRIMARY KEY (`strategic_factor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `machines`
--
ALTER TABLE `machines`
  MODIFY `machine_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plant_strategic_factors`
--
ALTER TABLE `plant_strategic_factors`
  MODIFY `plant_strategic_factor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `production_technologies`
--
ALTER TABLE `production_technologies`
  MODIFY `production_technology_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `product_groups`
--
ALTER TABLE `product_groups`
  MODIFY `product_group_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_plants`
--
ALTER TABLE `product_plants`
  MODIFY `product_plant_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `strategic_factors`
--
ALTER TABLE `strategic_factors`
  MODIFY `strategic_factor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `machines`
--
ALTER TABLE `machines`
  ADD CONSTRAINT `machines_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`),
  ADD CONSTRAINT `machines_ibfk_2` FOREIGN KEY (`production_technology_id`) REFERENCES `production_technologies` (`production_technology_id`);

--
-- Constraints for table `plant_strategic_factors`
--
ALTER TABLE `plant_strategic_factors`
  ADD CONSTRAINT `plant_strategic_factors_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`),
  ADD CONSTRAINT `plant_strategic_factors_ibfk_2` FOREIGN KEY (`strategic_factor_id`) REFERENCES `strategic_factors` (`strategic_factor_id`);

--
-- Constraints for table `product_plants`
--
ALTER TABLE `product_plants`
  ADD CONSTRAINT `product_plants_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`),
  ADD CONSTRAINT `product_plants_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
  
--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`product_group_id`) REFERENCES `product_groups` (`product_group_id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`business_unit_id`) REFERENCES `business_units` (`id`);

--
-- Constraints for table `booked_hours`
--
ALTER TABLE `booked_hours`
  ADD CONSTRAINT `booked_hours_ibfk_3` FOREIGN KEY (`production_technology_id`) REFERENCES `production_technologies` (`production_technology_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
