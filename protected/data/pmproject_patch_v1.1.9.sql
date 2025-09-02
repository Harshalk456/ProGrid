-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.1.8 to version 1.1.9
-- remark:
-- This migration file insert a new production technology entry in the production_technologies table


INSERT INTO `production_technologies`(`production_activity`, `activity_name`, `definition`) VALUES ("Conventional machining", "Conventional machining honing", "Basic operations in honing");