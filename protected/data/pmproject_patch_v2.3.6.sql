-- rewrite the department assignment of the usecases
-- update the database on version 2.3.2 to version 2.3.6

-- SQL Migration File
-- Rewrite 18 combinations of usecases into clear structure of departments (without multiple assignment)
UPDATE `usecases` SET `department`='["Plant"]' WHERE `department`='["Machining","Assembly","Testing","Warehouse","Shipping"]';
UPDATE `usecases` SET `department`='["Plant"]' WHERE `department`='["Machining","Assembly","Testing","Warehouse","Planning"]';
UPDATE `usecases` SET `department`='["Plant"]' WHERE `department`='["Machining","Assembly","Warehouse","Planning"]';
UPDATE `usecases` SET `department`='["Plant"]' WHERE `department`='["Machining","Assembly","Testing","Planning"]';
UPDATE `usecases` SET `department`='["Plant"]' WHERE `department`='["Machining","Assembly","Testing","Warehouse","Shipping","Planning"]';
UPDATE `usecases` SET `department`='["Plant"]' WHERE `department`='["Machining","Assembly","Testing"]';
UPDATE `usecases` SET `department`='["Plant"]' WHERE `department`='["Warehouse","Planning"]';
UPDATE `usecases` SET `department`='["Planning"]' WHERE `department`='["Production Planning & Steering"]';
UPDATE `usecases` SET `department`='["Warehouse"]' WHERE `department`='["Logistics"]';
UPDATE `usecases` SET `department`='["Warehouse"]' WHERE `department`='["Supply Chain"]';
UPDATE `usecases` SET `department`='["Warehouse"]' WHERE `department`='["Warehouse","Shipping"]';
UPDATE `usecases` SET `department`='["Warehouse"]' WHERE `department`='["Supply Chain; Logistics"]';
UPDATE `usecases` SET `department`='["Warehouse"]' WHERE `department`='["Warehouse","Shipping","Planning"]';
UPDATE `usecases` SET `department`='["Testing"]' WHERE `department`='["Machining","Testing"]';
UPDATE `usecases` SET `department`='["Assembly"]' WHERE `department`='["Assembly","Testing"]';
UPDATE `usecases` SET `department`='["Other"]' WHERE `department`='[]';
UPDATE `usecases` SET `department`='["Other"]' WHERE `department`='["Supply Chain; Production Planning & Steering"]';
UPDATE `usecases` SET `department`='["Othert"]' WHERE `department`='["Assembly; Production Planning & Steering"]';
