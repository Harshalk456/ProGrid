-- rewrite the department assignment of the usecases
-- update the database on version 2.3.7 to version 2.3.8

-- SQL Migration File
-- Introduce the new KPIs that are requested during 2024 progrid master data update

INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES
(222, 'pa_machining', 'PA Machining', 'Machining includes all chip building processes such as milling, drilling, turning, grinding, sawing', 'production_activity', 'percent', ''),
(223, 'pa_assembly', 'PA Assembly', 'Assembly includes all production tasks for joining part into components and machines, including mechanical assembly, electrical assemlly, pneumatic assembly', 'production_activity', 'percent', ''),
(224, 'pa_welding', 'PA Welding', 'Share of welding activities such as MIG/MAG welding, WIG welding, laser welding, friction welding', 'production_activity', 'percent', ''),
(225, 'pa_sheet_metal', 'PA Sheet Metal', 'Sheet metal work workshop with laser/plasma/water stream cutting, bending, ', 'production_activity', 'percent', ''),
(226, 'pa_testing', 'PA Testing', 'Share of work related to quality assurancy and function testing (e.g. leakage testing, stability tests, ', 'production_activity', 'percent', ''),
(227, 'pa_warehousing', 'PA Warehousing and Intralogistics', 'Share of working hours for incoming goods, commisining, distribution and transport in the factory, packaging and shipping', 'production_activity', 'percent', ''),
(228, 'pa_surface', 'PA Surface Treatment', 'Surface treatment collects all processes like painting, galvanic coating, chemical treatment, electro polishing, and dedicated mechanical surface treatment ', 'production_activity', 'percent', ''),
(229, 'pa_other', 'PA Other', 'Summarize all other production activiites here to fill to 100% that do not fit to the categories above', 'production_activity', 'percent', ''),

(230, 'vc_engineering', 'VC Engineering', 'Give share cost share for engineering efforts done by GEA on the overall annual sales. ', 'value_chain', 'percent', ''),
(231, 'vc_subcontracting', 'VC Subcontracting', 'Share of cost that is passed through to subcontracting of work or outsourcing of major activities', 'value_chain', 'percent', ''),
(232, 'vc_material', 'VC Material cost', '	Share of cost for procurement of material and components', 'value_chain', 'percent', ''),
(233, 'vc_production', 'VC Production Cost', 'Share of cost for running the own production (without material cost) – this share is the 100% basis for the breakdown of activities in the table below', 'value_chain', 'percent', ''),
(234, 'vc_onsite', 'VC On-Site Construction', 'If applicable cost for on-site work to build and initially operate the machine/line/factory at the customers site (if applicable)', 'value_chain', 'percent', ''),
(235, 'vc_aftersales', 'VC Aftersales and Service', 'Share of cost for after sales and service', 'value_chain', 'percent', ''),
(236, 'vc_other', 'VC Other', 'If other cost are relevant, use this field to fill up to 100%.', 'value_chain', 'percent', '');

-- create a new table for storing the iiot machine data and link it to the machines tables
CREATE TABLE IF NOT EXISTS `machines_iiot` (
    `machines_iiot_id` INT(11) NOT NULL AUTO_INCREMENT,
    `machines_id` INT(11) NOT NULL,
    `department` text COMMENT 'The name of the department to which the machines belongs; same names are used for grouping machines',
    `building` text COMMENT 'The building name (often just a number) to group machines within a site',
    `iiotDeviceId` text,
    `displayName` text NOT NULL COMMENT 'The name shown for the machine in IIoT context',
    `iiotConnectivityType` text COMMENT 'Specify the type of the connector for the machine, e.g. 840D',
    `iiotTopic` text COMMENT 'Classification of iiot device, e.g. MDA, Energy, Welding',
    `iiotVirtualDevice` boolean,
    `iiotMAC` text COMMENT 'The network MAC adress of the IIoT device',
    `iiotIp` text COMMENT 'The assigned IP adress',
    `iiotVlan` text COMMENT 'specification of the used Vlan',
    `iiotIsConnected` boolean,
    `iiotIsAvailable` boolean,
    `iiotIsIpReserved` boolean,
    `updated` int(11) COMMENT 'Timestamp of the last change of this record',
    PRIMARY KEY(`machines_iiot_id`)
) ENGINE=InnoDB;

ALTER TABLE `machines_iiot` 
    ADD INDEX(`machines_id`);

-- declare the relation between plants and orga_level
ALTER TABLE `machines_iiot`
  ADD CONSTRAINT `machines_iiot_ibfk_1` FOREIGN KEY (`machines_id`) REFERENCES `machines` (`machine_id`);
COMMIT;