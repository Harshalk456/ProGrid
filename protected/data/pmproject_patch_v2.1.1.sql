-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.xx.yyy to version 2.1.1
-- remark:
-- Completely rewrite how the database handles plant GEA orga hierarchy
-- and clean up legacy columns in existing tables

-- new table with the orga levels
CREATE TABLE IF NOT EXISTS `orga_levels` (
    `orga_levels_id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` text NOT NULL,
    `description` text,
    `level` INT(11) UNIQUE NOT NULL,
    PRIMARY KEY(`orga_levels_id`)
) ENGINE=InnoDB;

-- fill the baseline orga structure of GEA
INSERT INTO `orga_levels` (`orga_levels_id`, `name`, `description`, `level`) VALUES
(1, 'enterprise', 'The company as a whole is the top level element to which everything is linked. It also represents the topmost aggregation and selection level', 10),
(2, 'globalfunction', 'Global Functions reflect blocks in the organization', 20),
(3, 'division', 'Divisions are the main structuring layer with respecitve executive boards and P&L responsiblities', 30),
(4, 'BU', 'Business Units (BU) are thematic fields inside the divisions based on customer segmentation and overarching product groups', 40),
(5, 'plant', 'Plants represent the production sites with a specific location. A plant as a factory with e.g. production, machining, assembly, testing, warehousing, etc.', 50),
(6, 'subplant', 'Some plants are split into so-called subplants, either because of size or because of different production lines (multi-purpose plants)', 60),
(7, 'department', 'Departments represent the major organization units of the plant as also specified in the global production report', 70),
(8, 'scregion', 'Supply Chain Regions are a part of the global function supply chain', 25);


-- add the new hierarchy attributes to plants table
ALTER TABLE `plants`
    ADD `purpose` text default 'SPS' AFTER `cost_level`,
    ADD `lft` INT(11) NOT null default '0' AFTER `valid_until`,
    ADD `rgt` INT(11) NOT null default '0' AFTER `lft`,
    ADD `orga_level_id` int(11) NOT NULL DEFAULT 5;

ALTER TABLE `plants` 
    ADD INDEX(`orga_level_id`);

-- declare the relation between plants and orga_level
ALTER TABLE `plants`
  ADD CONSTRAINT `plants_ibfk_4` FOREIGN KEY (`orga_level_id`) REFERENCES `orga_levels` (`orga_levels_id`);
COMMIT;

-- add enterprise, divisions, and BUs to plants table and global function
INSERT INTO `plants` (`id`, `name`, `longname`, `local_currency`, `parent_plants_id`, `active`, `valid_from`, `valid_until`, `lft`, `rgt`, `orga_level_id`, `region`) VALUES 
(70, 'GEA', 'GEA Group AG', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 1, 'global'),
(71, 'SFT', 'Separation and Flow Technologies', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 3, 'global'),
(72, 'FHT', 'Food and Healthcare Technologies', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 3, 'global'),
(73, 'HRT', 'Heat and Refrigeration Technologies', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 3, 'global'),
(74, 'LPT', 'Liquid and Powder Technologies', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 3, 'global'),
(75, 'FT', 'Farm Technologies', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 3, 'global');


INSERT INTO `plants` (`id`, `name`, `local_currency`, `parent_plants_id`, `active`, `valid_from`, `valid_until`, `lft`, `rgt`, `orga_level_id`, `region`) VALUES 
(76, 'Separators', 'EUR', 71, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(77, 'Homogenizer', 'EUR',71, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(78, 'Valves & Pumps', 'EUR', 71, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(79, 'Liquid & Filling Technologies', 'EUR', 74, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(80, 'LPT Execution - NAM / LAM', 'EUR', 74, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(81, 'Powder & Thermal Separation Technologies', 'EUR', 74, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(82, 'LPT Execution - APAC & China', 'EUR', 74, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(83, 'Pasta, Extrusion & Milling', 'EUR', 72, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(84, 'Bakery', 'EUR', 72, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(85, 'Slicing & Packaging', 'EUR', 72, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(86, 'Food Solutions', 'EUR', 72, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(87, 'Frozen Food', 'EUR', 72, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(88, 'Pharma & Healthcare','EUR', 72, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(89, 'Components','EUR', 73, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(90, 'Projects','EUR', 73, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(91, 'Skids','EUR', 73, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global'),
(92, 'Farm Technologies','EUR', 75, 1, '1900-01-01', '2100-12-31', 0, 0, 4, 'global');

INSERT INTO `plants` (`id`, `name`, `longname`, `local_currency`, `parent_plants_id`, `active`, `valid_from`, `valid_until`, `lft`, `rgt`, `orga_level_id`, `region`) VALUES 
(93, 'GP', 'Global Production', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 2, 'global'),
(94, 'GSC', 'Global Supply Chain', 'EUR', 70, 1, '1900-01-01', '2100-12-31', 0, 0, 2, 'global');

INSERT INTO `plants` (`id`, `name`, `longname`, `local_currency`, `parent_plants_id`, `active`, `valid_from`, `valid_until`, `lft`, `rgt`, `orga_level_id`, `region`) VALUES 
(95, 'SC NAM', 'Supply Chain North America', 'EUR', 94, 1, '1900-01-01', '2100-12-31', 0, 0, 8, 'NAM'),
(96, 'SC India', 'Supply Chain India', 'EUR', 94, 1, '1900-01-01', '2100-12-31', 0, 0, 8, 'NAM'),
(97, 'SC China', 'Supply Chain China', 'EUR', 94, 1, '1900-01-01', '2100-12-31', 0, 0, 8, 'NAM');


-- complete master data, fill empty values with generic values and extend longname for BUs
UPDATE `plants` SET division="N/A", city="N/A", country="N/A", ru="0", legacy="N/A" WHERE division="";
UPDATE `plants` SET `longname`=`name` WHERE `longname`="";

-- rewrite the existing BU assignment to the new hierarchy 
UPDATE `plants` SET `parent_plants_id`=76 WHERE bu_id=1;
UPDATE `plants` SET `parent_plants_id`=77 WHERE bu_id=2;
UPDATE `plants` SET `parent_plants_id`=78 WHERE bu_id=3;
UPDATE `plants` SET `parent_plants_id`=79 WHERE bu_id=4;
UPDATE `plants` SET `parent_plants_id`=80 WHERE bu_id=5;
UPDATE `plants` SET `parent_plants_id`=81 WHERE bu_id=6;
UPDATE `plants` SET `parent_plants_id`=82 WHERE bu_id=7;
UPDATE `plants` SET `parent_plants_id`=83 WHERE bu_id=8;
UPDATE `plants` SET `parent_plants_id`=84 WHERE bu_id=9;
UPDATE `plants` SET `parent_plants_id`=85 WHERE bu_id=10;
UPDATE `plants` SET `parent_plants_id`=86 WHERE bu_id=11;
UPDATE `plants` SET `parent_plants_id`=87 WHERE bu_id=12;
UPDATE `plants` SET `parent_plants_id`=88 WHERE bu_id=13;
UPDATE `plants` SET `parent_plants_id`=89 WHERE bu_id=14;
UPDATE `plants` SET `parent_plants_id`=90 WHERE bu_id=15;
UPDATE `plants` SET `parent_plants_id`=91 WHERE bu_id=16;
UPDATE `plants` SET `parent_plants_id`=92 WHERE bu_id=17;

-- insert the MPS Setting into the plants table for the known multi-purpose sites
UPDATE `PLANTS` SET `purpose`='MPS' WHERE `id` IN (4, 29, 31, 46, 50, 52, 55, 62, 63, 64, 65, 66, 67, 68);

-- now we can drop the old columns for hierarchy, i.e. bu, division, and legacy
-- this works but is disabled 
ALTER TABLE `plants` 
    DROP COLUMN `bu_id`,
    DROP COLUMN `legacy`,
    DROP COLUMN `division`;

-- remove the foreign key constrain for the business units in products
-- and drop the respective 
ALTER TABLE `products` DROP FOREIGN KEY products_ibfk_2;

ALTER TABLE `products` 
    DROP COLUMN `business_unit_id`;

DROP TABLE `business_units`;


-- new table with the project types
CREATE TABLE IF NOT EXISTS `projects_types` (
    `projects_types_id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` text NOT NULL,
    `description` text,
    PRIMARY KEY(`projects_types_id`)
) ENGINE=InnoDB;

-- fill the initial list of project types
INSERT INTO `projects_types` (`projects_types_id`, `name`, `description`) VALUES
(1, 'Productivity', 'Project from the performance initiative organized by the global production Operational Excellence team'),
(2, 'Automation', 'Project on production automation, production technologies, and robots in the Factory of the Future program'),
(3, 'Digitalization', 'Computerization and digitalization projects in the Factory of the Future program'),
(4, 'Sustainability', 'Projects to foster sustainable production in the Factory of the Future program'),
(5, 'Supply Chain', 'Projects organized by Global Supply Chain organization'),
(6, 'Engineering', 'Projects in the field of Engineering Excellence'),
(7, 'Cost Center', 'Projects in plants targeting a reduction in cost center costs');

-- add a respecitve foreign key column to `projects`
ALTER TABLE `projects`
    ADD `projects_types_id` INT(11) NOT null AFTER `type`;

-- normalized the values 
UPDATE `projects`
    SET `projects_types_id`=1 WHERE `type`='QuickWin/sinlge measure';
UPDATE `projects`
    SET `projects_types_id`=1 WHERE `type`='Productivity';
UPDATE `projects`
    SET `projects_types_id`=2 WHERE `type`='Automation';
UPDATE `projects`
    SET `projects_types_id`=3 WHERE `type`='Digitalization';
UPDATE `projects`
    SET `projects_types_id`=4 WHERE `type`='Sustainability';
UPDATE `projects`
    SET `projects_types_id`=5 WHERE `type`='Supply Chain';

ALTER TABLE `projects` 
    ADD INDEX(`projects_types_id`);

ALTER TABLE `projects`
    ADD FOREIGN KEY (`projects_types_id`) REFERENCES `projects_types`(`projects_types_id`) ON DELETE RESTRICT ON UPDATE RESTRICT; 

-- Eventually drop this non-normalized column
ALTER TABLE `projects`
    DROP COLUMN `type`;

-- remove long deprecated columns from projects
ALTER TABLE `projects`
    DROP COLUMN `kpi_productivity`,
    DROP COLUMN `kpi_leadtime`,
    DROP COLUMN `kpi_quality`,
    DROP COLUMN `inventory_target`,
    DROP COLUMN `inventory_actual`;

-- add a new KPI into the database to handle/compute yearly saving progress based on the baseline of savings at the end of the year
INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(213, 'savings_achievement', 'Productivity Actual Savings', 'Cumulative savings (p.a.) in Euro from productivity program at the end of the year. This value is stored as reference value to compute saving progess in the sense of savings since a given year.', 'targets', 'eur', '');

-- insert of last year's saving achievements as provided by Georg on 01.09.2022
INSERT INTO `plant_kpi` (`plants_id`, `year`, `month`, `kpi_id`, `value`) VALUES
(1,2021,0,213,210613),
(3,2021,0,213,262217),
(4,2021,0,213,63418),
(63,2021,0,213,0),
(5,2021,0,213,262329),
(6,2021,0,213,0),
(7,2021,0,213,1238045),
(8,2021,0,213,338687),
(11,2021,0,213,209285),
(12,2021,0,213,120705),
(15,2021,0,213,481700),
(16,2021,0,213,43000),
(18,2021,0,213,266396),
(19,2021,0,213,117500),
(20,2021,0,213,134528),
(21,2021,0,213,70760),
(22,2021,0,213,161994),
(23,2021,0,213,151864),
(24,2021,0,213,96307),
(26,2021,0,213,85372),
(27,2021,0,213,83002),
(28,2021,0,213,2300),
(29,2021,0,213,34123),
(31,2021,0,213,79868),
(32,2021,0,213,7356),
(34,2021,0,213,3445),
(36,2021,0,213,977819),
(37,2021,0,213,1115075),
(38,2021,0,213,50138),
(39,2021,0,213,172011),
(41,2021,0,213,43396),
(42,2021,0,213,115930),
(43,2021,0,213,25715),
(44,2021,0,213,131589),
(45,2021,0,213,239338),
(46,2021,0,213,23949),
(62,2021,0,213,51438),
(47,2021,0,213,26666),
(50,2021,0,213,151804),
(64,2021,0,213,14330),
(65,2021,0,213,106021),
(51,2021,0,213,127196),
(67,2021,0,213,0),
(66,2021,0,213,0),
(52,2021,0,213,214860),
(53,2021,0,213,175839),
(54,2021,0,213,0),
(40,2021,0,213,105000),
(2,2021,0,213,194098),
(55,2021,0,213,148698),
(68,2021,0,213,12933),
(56,2021,0,213,707785),
(57,2021,0,213,434865),
(59,2021,0,213,38389),
(60,2021,0,213,126629);
