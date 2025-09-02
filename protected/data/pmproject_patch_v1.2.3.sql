-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.2.2 to version 1.2.3
-- remark:
-- This migration file allocates a different plant for Suzhou LPT/FHT machines

-- Updating the machines which have "LPT/FHT" in their name and shifting them to Suzhou FTH
UPDATE `machines` SET `plant_id` = 64 WHERE `machine_id` IN (290, 291);