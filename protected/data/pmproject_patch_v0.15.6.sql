-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.15.5 to version 0.15.6
-- remark: 
-- Changing roles for some users

INSERT INTO `product_plants` (`product_id`, `plant_id`, `leading_plant_code`) VALUES
(4, 1, 123456), (5, 1, 123456), (6, 1, 123456);