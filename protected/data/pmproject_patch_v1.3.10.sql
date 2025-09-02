-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.3.9 to version 1.3.10
-- remark:
-- Add two tables to support IIoT database with machine tags and iiot data records for machines

-- a simple tagging machanism for machines such that can be grouped arbitrarily, e.g. by buildings, lines, type, etc.
CREATE TABLE `machines_tags` (
  `machines_tags_id` int(11) NOT NULL AUTO_INCREMENT,
  `machines_id` int(11) NOT NULL,
  `key` text(50) NOT NULL,
  `value` text(50) NOT NULL,
  PRIMARY KEY (`machines_tags_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Constraints for table `machines_tags`
--
ALTER TABLE `machines_tags`
  ADD CONSTRAINT `machines_tags_ibfk_1` FOREIGN KEY (`machines_id`) REFERENCES `machines` (`machine_id`);


-- add the user policy table
CREATE TABLE `user_policies` (
  `user_policies_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `assets` text COLLATE utf8_unicode_ci DEFAULT "{}",
  `data` text COLLATE utf8_unicode_ci DEFAULT '[]',
  PRIMARY KEY (`user_policies_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Indexes for table `user_policies`
--
ALTER TABLE `user_policies`
  ADD KEY `user_policies_ibfk_1` (`user_id`);

--
-- Constraints for table `user_policies`
--
ALTER TABLE `user_policies`
  ADD CONSTRAINT `user_policies_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);
COMMIT;
