-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.12.1 to version 0.13.1
-- remark: 
-- Modifying machines table

--
-- Add description column
--
ALTER TABLE `machines` ADD COLUMN `description` text(250) NOT NULL DEFAULT "-" AFTER `machine_name`;