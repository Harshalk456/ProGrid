-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.15.5 to version 0.15.6
-- remark: 
-- Changing roles for some users

UPDATE `user` SET `role` = '["plantmanager"]'
WHERE `email` IN ('massimo.ferrario@gea.com', 'wolfgang.jaeckering@gea.com', 'robert.stroebel@gea.com', 'dariusz.sypka@gea.com', 'karsten.ellehuus@gea.com');
