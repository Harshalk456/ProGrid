-- change the existing database gpr adding new entries in plant_contacts table
-- update the database on version 2.5.1 to version 2.6.1
-- remark:
-- Create the data structure for OpenAI enabled AI functions


-- CREATE THE KnowledgeBase, basically a kind of vectordatabase with relation to the ProGrid data model

CREATE TABLE IF NOT EXISTS `knowledgebase` (
  `knowledgebase_id` int(11) NOT NULL AUTO_INCREMENT,
  `model` TEXT NOT NULL,
  `src_id` int NOT NULL,
  `embedding_model` TEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `embedding` BLOB DEFAULT NULL,
  PRIMARY KEY (`knowledgebase_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 AUTO_INCREMENT=1 ;

ALTER TABLE `knowledgebase`
  ADD KEY `model` (`model`),
  ADD KEY `src_id` (`src_id`);
