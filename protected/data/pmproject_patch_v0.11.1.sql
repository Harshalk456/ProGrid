-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.10.5 to version 0.11.1
-- remark: 
-- create a new table for mirroring the digi Projects from MS planner 

CREATE TABLE `digiprojects` (
  `digiprojects_id` int(11) NOT NULL,
  `planner_id` text NOT NULL,
  `name` text NOT NULL,
  `desc` text NOT NULL,
  `doi` int(11) NOT NULL,
  `plants_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

ALTER TABLE `digiprojects`
  ADD PRIMARY KEY (`digiprojects_id`),
  ADD KEY `plants_id` (`plants_id`);

ALTER TABLE `digiprojects`
  ADD CONSTRAINT `digiprojects_ibfk_1` FOREIGN KEY (`plants_id`) REFERENCES `plants` (`id`);
COMMIT;
