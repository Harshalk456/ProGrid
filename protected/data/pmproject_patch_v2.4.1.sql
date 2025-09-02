-- rewrite the department assignment of the usecases
-- update the database on version 2.3.11 to version 2.4.1

-- SQL Migration File
-- Create new join table to link projects with usecases (partially replace functions of tags)

CREATE TABLE IF NOT EXISTS `projects_usecases` (
  `projects_usecases_id` int(11) NOT NULL AUTO_INCREMENT,
  `projects_id` int(11) NOT NULL,
  `usecases_id` int(11) NOT NULL,
  PRIMARY KEY (`projects_usecases_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 AUTO_INCREMENT=1 ;

ALTER TABLE `projects_usecases`
  ADD KEY `projects_id` (`projects_id`),
  ADD KEY `usecases_id` (`usecases_id`);

ALTER TABLE `projects_usecases`
  ADD CONSTRAINT `projects_usecases_ibfk_2` FOREIGN KEY (`projects_id`) REFERENCES `projects` (`id`);
ALTER TABLE `projects_usecases`
  ADD CONSTRAINT `projects_usecases_ibfk_1` FOREIGN KEY (`usecases_id`) REFERENCES `usecases` (`usecases_id`);

-- populate the usecase table with the lean usecases
INSERT INTO `usecases` (`usecases_id`, `name`, `description`, `department`, `tags`, `related_program`, `digi_stage`, `production_cost`, `time`, `quality`, `flexibility`, `sustainability`, `scope`) VALUES
(157, 'Process Optimization Machining',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(158, 'Process Optimization Assembly',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(159, 'Process Optimization Logistics',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(160, 'Process Optimization Administration',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(161, 'Digitalization',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(162, 'Automation Welding',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(163, 'Automation Others',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(164, 'Quality Optimization',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(165, 'Warehouse Optimization',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(166, 'Continuous Improvement',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(167, '5S',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(168, 'balancing',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(169, 'flow-pull-takt',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(170, 'kanban',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(171, 'layout optimization',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(172, 'robotics',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(173, 'standarization',"Standards form the basis for further improvements too.\nA good example of standardization is the pit stop in Formula 1, where the standardization of all manoeuvres guarantees a minimum lead time.\nStandard check\n- Do standards exist?\n- Are the standards up-to-date?\n- Are employees aware of the standards?\n- Do employees comply with the standards?",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]'),
(174, 'visual management',"This lean activity is used to classify projects.",'["Plant"]','["Lean"]','Productivity', 'L',2,2,0,0,0,'["CTO","ETO","Projects","LC","HC","Lean"]');

-- Create a table to store custom user settings
CREATE TABLE IF NOT EXISTS `user_settings` (
  `user_settings_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `category` text not null,
  `settings` text DEFAULT '[]',
  PRIMARY KEY (`user_settings_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 AUTO_INCREMENT=1 ;

ALTER TABLE `user_settings`
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `user_settings`
  ADD CONSTRAINT `user_settings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

-- add three KPIs for tracking the digital education on site level
INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(237, 'digi_experts', 'Digitalization Shopfloor Experts', 'Number of trained experts for shopfloor digitalization', 'digi', 'heads', ''),
(238, 'digi_manager', 'Digitalization Manager', 'Number of trained digitalization managers regardless of whether they work as digitalization manager', 'digi', 'heads', ''),
(239, 'digi_leader', 'Digitalization Leaders', 'Number of trained leaders for digitalization', 'digi', 'heads', '');