-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.14.1 to version 0.15.1
-- remark: 
-- Creating destination_booked_hours table
-- Changing product_plants table
-- Changing products table

CREATE TABLE `destination_booked_hours` (
  `destination_booked_hour_id` int(11) NOT NULL AUTO_INCREMENT,
  `destination` varchar(256) NOT NULL,
  `quantity` int(11) NOT NULL,
  `value` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  PRIMARY KEY (`destination_booked_hour_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

ALTER TABLE `destination_booked_hours`
  ADD KEY `product_id` (`product_id`);

ALTER TABLE `destination_booked_hours`
  ADD CONSTRAINT `destination_booked_hours_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

--
-- Rename leading_plant_id column
--
ALTER TABLE `product_plants` 
    CHANGE `leading_plant_id` `leading_plant_code` INT(11);

--
-- Drop destination column in products table
--
ALTER TABLE `products` DROP COLUMN `destination`;
