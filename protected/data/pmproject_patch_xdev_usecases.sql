-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.x.x to version 1.x.x
-- remark: evolve digital usecases data model

-- Extend existing table accorind to FoF alignment July/2021
ALTER TABLE `Usecases`
    ADD `tags` text DEFAULT '' AFTER `department`,
    ADD `sustainability` int(11) DEFAULT '0' NOT NULL AFTER `business_value`,
    ADD `flexibility` int(11) DEFAULT '0' NOT NULL AFTER `business_value`,
    ADD `quality` int(11) DEFAULT '0' NOT NULL AFTER `business_value`,
    ADD `time` int(11) DEFAULT '0' NOT NULL AFTER `business_value`,
    ADD `production_cost` int(11) DEFAULT '0' NOT NULL AFTER `business_value`,
    ADD `business_effort` text DEFAULT '' AFTER `business_value`;
