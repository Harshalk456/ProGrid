-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.11.1 to version 0.12.1
-- remark: 
-- Modifying booked_hours table

--
-- Delete month column
--
ALTER TABLE `booked_hours` DROP COLUMN `month`;