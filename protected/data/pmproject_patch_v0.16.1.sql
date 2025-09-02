-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.15.6 to version 0.16.1
-- remark: 
-- Create the new table plant_contacts

-- Create a table for relevant contact persons in plants
CREATE TABLE `plants_contacts` (
  `plants_contacts_id` int NOT NULL,
  `plants_id` int NOT NULL, 
  `email` text NOT NULL, 
  `role` text NOT NULL, 
  `role_leader` boolean NOT NULL DEFAULT "1"
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

-- setup primary key, foreign keys, and contraints
ALTER TABLE `plants_contacts`
  ADD PRIMARY KEY (`plants_contacts_id`),
  ADD KEY `plants_id` (`plants_id`);

ALTER TABLE `plants_contacts`
  MODIFY `plants_contacts_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

ALTER TABLE `plants_contacts`
  ADD CONSTRAINT `projects_contacts_ibfk_1` FOREIGN KEY (`plants_id`) REFERENCES `plants` (`id`);
