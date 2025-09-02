-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.20.2 to version 0.20.3
-- remark: 

-- New KPI required to import GPR data for quality and warrenty cost
INSERT INTO `kpi` (`id`,`shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(159, '', 'Cost Target', 'Cost target as defined by global production','GPR','Eur','');