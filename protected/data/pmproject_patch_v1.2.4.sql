-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.2.3 to version 1.2.4
-- remark:
-- This migration file implements further changes 

-- Products
-- Trimming the differentiator name from the products
UPDATE `products` SET `name` = TRIM(LEADING 'Suzhou LPT/FHT - ' FROM `name`) WHERE `name` like '%Suzhou LPT/FHT%';
UPDATE `products` SET `name` = TRIM(LEADING 'Suzhou V&P - ' FROM `name`) WHERE `name` like '%Suzhou V&P%';

-- Changing the plant to Suzhou FHT for all products in the NOT LIKE condition
UPDATE `product_plants` JOIN `products` ON `products`.`id` = `product_plants`.`product_id` SET `product_plants`.`plant_id` = 65 WHERE `name` NOT LIKE '%IBC%' AND `name` NOT LIKE '%FBD&PMA%' AND `product_plants`.`plant_id` = 64;

-- Changing the plant for the booked hours entries which correspond to the previous products
UPDATE `booked_hours` SET `plants_id` = 65 WHERE `products_id` IN (107, 108, 109, 111, 112, 113, 115);

-- Machines
-- Trimming the differentiator nam from machines
UPDATE `machines` SET `machine_name` = TRIM(LEADING 'Suzhou LPT/FHT - ' FROM `machine_name`) WHERE `machine_name` LIKE '%Suzhou LPT/FHT%';
UPDATE `machines` SET `machine_name` = TRIM(LEADING 'Suzhou V&P - ' FROM `machine_name`) WHERE `machine_name` LIKE '%Suzhou V&P%';

-- Moving macines from Suzhou LPT to Suzhou FHT
UPDATE `machines` SET `plant_id` = 65 WHERE `plant_id` = 64;

-- Plant contacts
-- Inserting plant contacts for Suzhou
INSERT INTO `plants_contacts` (`plants_id`, `email`, `role`, `role_leader`) VALUES
(64, 'jiaping.xu@gea.com', 'machine representative', 0),
(65, 'jiaping.xu@gea.com', 'machine representative', 0),
(50, 'kane.zhu@gea.com', 'machine representative', 0);

-- Associating plant contact with correct plant
UPDATE `plants_contacts` SET `plants_id` = 50 WHERE `email` like '%Jessie.huang%';