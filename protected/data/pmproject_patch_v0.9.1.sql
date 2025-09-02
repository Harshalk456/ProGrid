-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.8.1 to version 0.9.1.
-- remark: This patch was used on live database on 28.08.2020, 16:00h to patch it to 
--         It works smoothly when started using phpmyadmin. 

CREATE TABLE `business_units` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `division` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- insert the initial BU data to the table
INSERT INTO `business_units` (`id`, `name`, `division`) VALUES
(1, 'Separators', 'SFT'),
(2, 'Homogenizer', 'SFT'),
(3, 'Valves & Pumps', 'SFT'),
(4, 'Liquid Technologies', 'LPT'),
(5, 'Beverage & Filling Technologies', 'LPT'),
(6, 'Powder Technologies', 'LPT'),
(7, 'Chemical Technologies', 'LPT'),
(8, 'Pasta, Extrusion & Milling', 'FHT'),
(9, 'Bakery', 'FHT'),
(10, 'Slicing & Packaging', 'FHT'),
(11, 'Food Solutions', 'FHT'),
(12, 'Frozen Food', 'FHT'),
(13, 'Pharma & Healthcare', 'FHT'),
(14, 'Components', 'RT'),
(15, 'Projects', 'RT'),
(16, 'Skids', 'RT'),
(17, 'Farm Technologies', 'FT');

-- add the datafield `bu_id` to plants
ALTER TABLE `plants` ADD `bu_id` int(11) NOT NULL AFTER `division`;

-- set the new datafield `bu_id` to 1 (to have a valid foreign key at start)
UPDATE `plants` SET `bu_id`=1;

-- add the datafield `active` to projects
ALTER TABLE `projects` ADD `active` int(11) NOT NULL AFTER `notes`;

-- set all project to active
UPDATE `projects` SET `active`=1;

-- add primary key to `business_units`
ALTER TABLE `business_units` ADD PRIMARY KEY (`id`);

-- add (foreign-key) to plants
ALTER TABLE `plants`  ADD KEY `bu_id` (`bu_id`);

-- Add auto increment to business_unit
ALTER TABLE `business_units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
