-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.20.1 to version 0.20.2
-- remark: 

-- changing the default value for `project_internal_id` column
ALTER TABLE `capex_projects` CHANGE `project_internal_id` `project_internal_id` TEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL;