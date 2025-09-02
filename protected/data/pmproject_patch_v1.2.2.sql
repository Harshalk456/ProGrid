-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.2.1 to version 1.2.2
-- remark:
-- This migration file allocates a different plant for Suzhou LPT/FHT products

-- Updating the products which have "LPT/FHT" in their name and shifting them to Suzhou LPT
UPDATE `product_plants` SET `plant_id` = 64 WHERE `product_id` IN (107, 108, 109, 110, 111, 112, 113, 114, 115);

-- Updating the products which have "LPT/FHT" in their name and shifting them to Suzhou LPT
UPDATE `booked_hours` SET `plants_id` = 64 WHERE `products_id` IN (107, 108, 109, 110, 111, 112, 113, 114, 115);