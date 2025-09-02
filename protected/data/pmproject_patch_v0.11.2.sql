-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.11.1 to version 0.112
-- remark: 
-- Add unique key constraints in database user table to prevent duplicate entries in the database on the username or email column

--
-- Add unique constraints in user table
--
ALTER TABLE `user`
ADD UNIQUE
(`username`);

ALTER TABLE `user`
ADD UNIQUE
(`email`);