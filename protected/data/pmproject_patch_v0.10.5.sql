-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.10.4 to version 0.10.5
-- remark: 
-- Modifying machine table

--
-- Delete dimensions column
--
ALTER TABLE `machines` DROP COLUMN `dimensions`;

--
-- Add width column
--
ALTER TABLE `machines` ADD `width` int(11) NOT NULL DEFAULT 0 AFTER `remaining_booked_value`;

--
-- Add length column
--
ALTER TABLE `machines` ADD `length` int(11) NOT NULL DEFAULT 0 AFTER `width`;

--
-- Add original_capex column
--
ALTER TABLE `machines` ADD `original_capex` int(11) NOT NULL DEFAULT 0 AFTER `remaining_booked_value`;