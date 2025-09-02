-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.15.3 to version 0.15.4
-- remark: 
-- Inserting a temporary user in the database

ALTER TABLE `machines` MODIFY `average_batch_size` text;
ALTER TABLE `machines` MODIFY `shifts_number` text;

UPDATE `machines` SET `average_batch_size` = '1-10'
WHERE `average_batch_size` IN ('1', '2', '3', '4', '6', '9');

UPDATE `machines` SET `average_batch_size` = '100-1000'
WHERE `average_batch_size` IN ('228', '296');

UPDATE `machines` SET `average_batch_size` = '10-50'
WHERE `average_batch_size` = '14';