-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.18.1 to version 0.19.1
-- remark: 
-- create the table for storyboard (implemented by componented YtkStoryboard)

CREATE TABLE IF NOT EXISTS  `storyboard` (
  `storyboard_id` int(10) NOT NULL AUTO_INCREMENT,
  `story_id` int(11) NOT NULL,
  `title` text not null ,
  `text` text not null,
  `url` text not null,
  `sequence` int not null,
  `settings` text not null,
  PRIMARY KEY (`storyboard_id`)
) ENGINE=InnoDB;