-- rewrite the department assignment of the usecases
-- update the database on version 2.4.1 to version 2.4.2

-- SQL Migration File
-- refactor ProjectsTags for the purpose of timestamping approvals, doi changes, and adding more status related information
ALTER TABLE `projects_tags`
  ADD `category` text NOT NULL AFTER `projects_id`,
  ADD `change_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `tag`;

-- onetime migration command for `projects_tags`. Populate the new attribute `category` with `approval`, 
-- because all existing tags of version v2.4.1 relate to the approval catetory
UPDATE `projects_tags` SET 
  `category`="approval",
  `change_date`= CURRENT_TIMESTAMP
WHERE 1;

-- rewrite type formatting; in earlier versions approval tags included a full text but with the clear context of categories, 
-- we restrict the content of the tag field to hold only the doi value i.e. 2 and 5 for existing approval workflows
UPDATE `projects_tags` SET
  `tag`="2"
WHERE `tag`="DoI2 Approval";

UPDATE `projects_tags` SET
  `tag`="5"
WHERE `tag`="DoI5 Approval";