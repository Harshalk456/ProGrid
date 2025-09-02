-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.1.7 to version 1.1.8
-- remark:
-- This migration file fixes bug 186, where all business unit ids in products table are saved as 4

UPDATE `products` 
	JOIN `product_plants` ON `products`.`id` = `product_plants`.`product_id`
    JOIN `plants` ON `plants`.`id` = `product_plants`.`plant_id`
    	SET `products`.`business_unit_id` = `plants`.`bu_id`
        WHERE `product_plants`.`plant_id` = `plants`.`id`;