-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.10.3 to version 0.10.4
-- remark: 
-- Adding foreign key constraints

--
-- Delete orphaned entries from table `projects_kpi`
--
DELETE `projects_kpi`.*
FROM 
   `projects_kpi` LEFT JOIN `projects` AS `pr` ON `projects_kpi`.`projects_id`=`pr`.`id`
WHERE `pr`.`id` IS NULL;

--
-- Delete orphaned entries from table `projects_milestones`
--
DELETE `projects_milestones`.*
FROM 
   `projects_milestones` LEFT JOIN `projects` AS `pr` ON `projects_milestones`.`project_id`=`pr`.`id` 
WHERE `pr`.`id` IS NULL;

--
-- Delete orphaned entries from table `projects_tags`
--
DELETE `projects_tags`.*
FROM 
   `projects_tags` LEFT JOIN `projects` AS `pr` ON `projects_tags`.`projects_id`=`pr`.`id` 
WHERE `pr`.`id` IS NULL;

--
-- Indexes for table `plant_kpi`
--
ALTER TABLE `plant_kpi`
  ADD KEY `kpi_id` (`kpi_id`);

--
-- Constraints for table `it_tools`
--
ALTER TABLE `it_tools`
  ADD CONSTRAINT `it_tools_ibfk_1` FOREIGN KEY (`plants_id`) REFERENCES `plants` (`id`);

--
-- Constraints for table `plant_kpi`
--
ALTER TABLE `plant_kpi`
  ADD CONSTRAINT `plant_kpi_ibfk_1` FOREIGN KEY (`plants_id`) REFERENCES `plants` (`id`),
  ADD CONSTRAINT `plant_kpi_ibfk_2` FOREIGN KEY (`kpi_id`) REFERENCES `kpi` (`id`);

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`);
  
--
-- Constraints for table `projects_kpi`
--
ALTER TABLE `projects_kpi`
  ADD CONSTRAINT `projects_kpi_ibfk_1` FOREIGN KEY (`projects_id`) REFERENCES `projects` (`id`);

--
-- Constraints for table `projects_milestones`
--
ALTER TABLE `projects_milestones`
  ADD CONSTRAINT `projects_milestones_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);

--
-- Constraints for table `projects_milestones`
--
ALTER TABLE `projects_tags`
  ADD CONSTRAINT `projects_tags_ibfk_1` FOREIGN KEY (`projects_id`) REFERENCES `projects` (`id`);

