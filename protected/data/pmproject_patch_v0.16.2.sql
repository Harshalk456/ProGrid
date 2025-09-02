-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.16.1 to version 0.16.2
-- remark: 
-- Add most site controller to database

-- Create site controller role for a number (yet not all) plants
-- The current list was manually generated from the GPR master data 
-- (contacts) as of 17.02.2021
INSERT INTO `plants_contacts` (`plants_id`, `email`, `role`) VALUES

(19, 'alberto.rigoni@gea.com', 'site controller'),
(34, 'alberto.rigoni@gea.com', 'site controller'),
(43, 'alberto.rigoni@gea.com', 'site controller'),
(26, 'robert.endras@gea.com', 'site controller'),
(56, 'juergen.becker@gea.com', 'site controller'),
(57, 'rene.tissen@gea.com', 'site controller'),
(20, 'johan.vanpraet@gea.com', 'site controller'),
(59, 'ludo.peeters@gea.com', 'site controller'),
(44, 'devang.shah@gea.com', 'site controller'),
(24, 'jennifer.korte@gea.com', 'site controller'),
(11, 'caterina.bestetti@gea.com', 'site controller'),
(53, 'giulia.frigo@gea.com', 'site controller'),
(16, 'susie.reynell@gea.com', 'site controller'),
(14, 'abdellatif.bilal@gea.com', 'site controller'),
(1 , 'sven.osterhof@gea.com', 'site controller'),
(28, 'ralf.kamisek@gea.com', 'site controller'),
(47, 'bentmoeller.rasmussen@gea.com', 'site controller'),
(51, 'kate.pedersen@gea.com', 'site controller'),
(41, 'roberto.colleoni@gea.com', 'site controller'),
(45, 'rita.cotti@gea.com', 'site controller'),
(32, 'detlef.engler@gea.com', 'site controller'),
(23, 'devang.shah@gea.com', 'site controller'),
(4 , 'neelima.pothukuchi@gea.com', 'site controller'),
(31, 'wojciech.matysiak@gea.com', 'site controller'),
(46, 'kathy.ma@gea.com', 'site controller'),
(55, 'michael.niese@gea.com', 'site controller'),
(29, 'daria.khobot@gea.com', 'site controller'),
(17, 'hatun.guemues@gea.com', 'site controller'),
(48, 'david.taborsky@gea.com', 'site controller'),
(60, 'devang.shah@gea.com', 'site controller'),
(6 , 'alina.vonhemm@gea.com', 'site controller'),
(27, 'cedric.grichting@gea.com', 'site controller');

-- Inserting product plants entries for orphaned products
-- Setting plant_id 28 for some entries

INSERT INTO `product_plants` (`product_id`, `plant_id`, `leading_plant_code`) VALUES
(7, 28, 123456), (8, 28, 123456);

UPDATE `product_plants` SET `plant_id` = 28
WHERE `product_id` IN (4, 5, 6);
