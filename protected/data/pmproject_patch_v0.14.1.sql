-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.13.1 to version 0.14.1
-- remark: 
-- Creating  temporary_users table

--
-- Table structure for table `temporary_users`
--

CREATE TABLE `temporary_users` (
  `temporary_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` text NOT NULL,
  `token` text NOT NULL,
  `role` text NOT NULL,
  `accessed` tinyint NOT NULL DEFAULT 0,
  `expiration_date` date NOT NULL,
  `settings` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (temporary_user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf32;