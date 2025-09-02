-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.15.1 to version 0.15.2
-- remark: 
-- Inserting a temporary user in the database

INSERT INTO `temporary_users` (`username`, `token`, `role`, `accessed`, `expiration_date`, `settings`) VALUES
('erwin', '', '["temporary"]', 0, '2021-06-01', '{"page":"projects"}');