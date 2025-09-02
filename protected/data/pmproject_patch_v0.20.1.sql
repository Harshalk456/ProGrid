-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.19.1 to version 0.20.1
-- remark: 

-- creating table `capex_projects`
CREATE TABLE `capex_projects` (
  `capex_project_id` int(11) NOT NULL AUTO_INCREMENT,
  `plant_id` int(11) NOT NULL,
  `project_internal_id` text(150) NOT NULL,
  `project_description` text(256) NOT NULL,
  `status` text(150) NOT NULL,
  `approval_status` text(50) NOT NULL,
  `category` text(150) NOT NULL,
  `eapproval_number` int(11) NULL,
  `project_volume` int (11) NOT NULL,
  `area` text(256) NULL,
  `cost_center` int(11) NULL,
  `comment` text(256) NULL,
  `documentation_url` text(256) NULL,
  `priority` text(256) NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`capex_project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Constraints for table `capex_projects`
--
ALTER TABLE `capex_projects`
  ADD CONSTRAINT `capex_projects_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`);

-- creating table `capex_budgets`
CREATE TABLE `capex_budgets` (
  `capex_budget_id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `month` int(11) NULL,
  `year` int(11) NOT NULL,
  `estimated` int(11) NOT NULL,
  `actual` int(11) NULL,
  `committed` int(11) NULL,
  `budgeted` int(11) NULL,
  PRIMARY KEY (`capex_budget_id`)
);

--
-- Constraints for table `capex_budgets`
--
ALTER TABLE `capex_budgets`
  ADD CONSTRAINT `capex_budgets_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `capex_projects` (`capex_project_id`);