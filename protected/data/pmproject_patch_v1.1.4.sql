-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.14.1 to version 0.15.1
-- remark: 

--
-- Drop  columns in "machines" table
--
ALTER TABLE `machines` DROP COLUMN `usage_projects`;
ALTER TABLE `machines` DROP COLUMN `usage_after_sale`;
ALTER TABLE `machines` DROP COLUMN `usage_prototype`;
ALTER TABLE `machines` DROP COLUMN `usage_repair`;

--
-- Drop "destination_booked_hours" table
--
DROP TABLE `destination_booked_hours`;