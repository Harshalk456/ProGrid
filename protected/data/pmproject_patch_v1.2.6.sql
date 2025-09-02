-- change the existing database adding new entries in plant_contacts table
-- update the database on version 1.2.5 to version 1.2.6
-- remark:
-- This migration file implements further changes

UPDATE `plants_contacts` SET `role` = CONCAT('["', `role`, '"]');