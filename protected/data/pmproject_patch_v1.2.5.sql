-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.2.4 to version 1.2.5
-- remark:
-- This migration file implements further changes to products business units association

-- change plant Suzhou FLC name to Suzhou V&P
UPDATE `plants` SET `name` = 'Suzhou V&P' WHERE `id` = 50;


-- change the business_unit_id for products which were already inserted in the database
-- Shijiazhuang-FHT => Pharma & Healthcare
UPDATE `products` JOIN `product_plants` ON `products`.`id` = `product_plants`.`product_id` SET `products`.`business_unit_id` = 13 WHERE `product_plants`.`plant_id` = 46;

-- Ahaus, Kitzingen, Krizevci, Peveragno, Sala Baganza, => 	Liquid & Filling Technologies 
UPDATE `products` JOIN `product_plants` ON `products`.`id` = `product_plants`.`product_id` SET `products`.`business_unit_id` = 4 WHERE `product_plants`.`plant_id` IN (1, 28, 32, 41, 45);

-- Hudson => LPT Execution - NAM / LAM 
UPDATE `products` JOIN `product_plants` ON `products`.`id` = `product_plants`.`product_id` SET `products`.`business_unit_id` = 5 WHERE `product_plants`.`plant_id` = 23;

-- Hamilton (Avapac), Soeborg, Svendborg => Powder & Thermal Separation Technologies
UPDATE `products` JOIN `product_plants` ON `products`.`id` = `product_plants`.`product_id` SET `products`.`business_unit_id` = 6 WHERE `product_plants`.`plant_id` IN (24, 47, 51);

-- Shijiazhuang-LPT, Suzhou-LPT, Vadodara-LPT, => LPT Execution - APAC & China
UPDATE `products` JOIN `product_plants` ON `products`.`id` = `product_plants`.`product_id` SET `products`.`business_unit_id` = 7 WHERE `product_plants`.`plant_id` IN (62, 65, 68);