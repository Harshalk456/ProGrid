-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.0.4 to version 1.1.5
-- remark: 
-- New KPI to deal with currency consersion

INSERT INTO `kpi` (`id`,`shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(208, 'KFPHe_CCCo_Eur', 'Cost Center Cost Budget', 'The yearly cost Center Costs for the plant converted to Euro', 'GPR', 'eur', '');
