-- change the existing database gpr adding new entries in plant_contacts table
-- update the database on version 2.4.2 to version 2.4.3
-- remark:
-- Extended GPR scope. This migration file is somehow different from the other files as it 
-- Works with a second database on the save server. As the GPR data space is heavy in items
-- (approx. 10-50 times larger than the ProGrid set), we store it in a distinct database
-- to not interfer with the progrid database backups. 

use gpr;

-- Experimental Data model for buffering gprdata
CREATE TABLE `gprraw` (
  `gprraw_id` int(11) NOT NULL AUTO_INCREMENT, 
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `VType` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `layer` int(11) NOT NULL,
  `layerid` int(11) NOT NULL,
  `dirindir` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `Curr` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `kpi` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci,
  `modified` datetime NOT NULL,
  `value` double NOT NULL,
  PRIMARY KEY (`gprraw_id`),
  KEY `year` (`year`),
  KEY `month` (`month`),
  KEY `VType` (`VType`(20)),
  KEY `layerid` (`layerid`),
  KEY `dirindir` (`dirindir`(20)),
  KEY `kpi` (`kpi`(20))
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- make entries to this table unique such that the combination can only occur one
ALTER IGNORE TABLE `gprraw` 
  ADD UNIQUE (`year`, `month`, `VType`, `layerid`, `dirindir`, `kpi`);

-- incoming meta data on layers
CREATE TABLE `layerraw` (
  `layerraw_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  PRIMARY KEY (`layerraw_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- consolidated table design and considerations on data fields
-- - there are only two VTypes (Actual and Budget) --> could be binary data type | an alterntive can be assigning an artifical month number (e.g. 13) to as there is only a yearly budget as of now. could also be something like month 112 (for budget month 12 budget + 100)
-- - there are only 14 different currencies; to be analyzed if a table is required three letter code might be enough; even better, the currency type should be deduced from the plant's currency type
-- - kpi --> there are in gpr-ppr table currently 75 different kpis; more come from SOFI and CoreCbi --> join table by kpi_id for details, performance, functionality
-- - layer only three values (2,3,4)
-- - the layer code is redundant with master data information of the layer
-- - dirindir has only three values: Dir, Ind, none --> isn't dirindir also a result from the layer master data
-- - layerid: there are totally 527 layers; perhaps the most difficult design. full normalization 
--            create layers that belong to plants. thereby plant information is only indirectly 
--            correct to records. therefore, look-up of e.g. currency code would cascase two SQL 
--            queries. however, normal search scenarios are driven by organization, e.g. joining 
--            would be identification of the respective division/bu/plants/layer first, and secondly 
--            collected all related data.
--

-- Frist design draft taking into account above said info
CREATE TABLE `gpr` (
  `gpr_id` int(11) NOT NULL AUTO_INCREMENT, 
  `layer_id` int(11) NOT NULL,
  `gprkpi_id` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL, -- we include yearly values under month 0, year budget as month "100", and as future extension 101-112 if monthly budget values become relevant
  `modified` datetime NOT NULL,
  `value` DOUBLE NOT NULL,
  PRIMARY KEY (`gpr_id`),
  KEY `layer_id` (`layer_id`),
  KEY `gprkpi_id` (`gprkpi_id`),
  KEY `year` (`year`),
  KEY `month` (`month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE `layer` (
    `layer_id` int(11) NOT NULL AUTO_INCREMENT,
    `name` text,
    `plants_id` int(11) NOT NULL,
    `level` int(11) NOT NULL,
    `dirindir` varchar(1) COLLATE utf8_unicode_ci NOT NULL,
    `valid_from` date NOT NULL DEFAULT "1900-01-01",
    `valid_until` date NOT NULL DEFAULT "2100-12-31",
    -- layer needs one or two some more fields to express hiearchy amonst layers, especially to model aggregation from layer 4->3->2
    PRIMARY KEY (`layer_id`),
    KEY `plants_id` (`plants_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE `gprkpi` (
    `gprkpi_id` int(11) NOT NULL AUTO_INCREMENT,
    `name` text NOT NULL,
    `longname` text,
    `description` text,
    `unit` text,
    PRIMARY KEY (`gprkpi_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- add the relations to table gpr with foreign key in layer and gprkpi
ALTER TABLE `gpr` ADD FOREIGN KEY (`layer_id`) REFERENCES `layer`(`layer_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

ALTER TABLE `gpr` ADD FOREIGN KEY (`gprkpi_id`) REFERENCES `gprkpi`(`gprkpi_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;


-- storage for delete statement neede to clean the database
-- DELETE FROM `gpr` WHERE 1;
-- DELETE FROM `layer` WHERE 1;
-- DELETE FROM `gprkpi` WHERE 1;
-- DELETE FROM `gprraw` WHERE 1;
-- DELETE FROM `layerraw` WHERE 1;