-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.15.2 to version 0.15.3
-- remark: 
-- Properly set auto increment on primary key in table digiprojects

ALTER TABLE `digiprojects`
  MODIFY `digiprojects_id` int(11) NOT NULL AUTO_INCREMENT;