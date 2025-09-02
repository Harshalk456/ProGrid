-- change the existing database gpr adding new entries in plant_contacts table
-- update the database on version 1.2.6 to version 1.2.9
-- remark:
-- Extended GPR scope, here maximum hours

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
  `modified` date NOT NULL,
  `value` float NOT NULL,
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