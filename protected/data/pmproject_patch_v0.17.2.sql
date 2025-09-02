-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.17.1 to version 0.17.2
-- remark: 
-- we only insert data into the KPI table; as KPI ID are directly interfaced from
-- code, the insertion is a migration file

-- add the new lean KPI for the lean dashboard
INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES
(144, 'lean_heads', 'Lean Heads', 'total number of workers in the scope of the lean organization. baseline for computing the progress in training', 'lean', 'heads', ''),
(145, 'lean_yb', 'Lean Yellow Belts', 'total number of workers with yellow belt training', 'lean', 'heads', ''),
(146, 'lean_gb', 'Lean Green Belts', 'total number of workers with green belt training', 'lean', 'heads', ''),
(147, 'lean_bb', 'Lean Black Belts', 'total number of workers with yellow belt training', 'lean', 'heads', ''),
(148, 'sfm', 'Shopfloor Management', 'Implementation of shopfloor management in the factory. 0 not at all, 0.5 partially, 1.0 fully implementated', 'lean', '', ''),
(149, 'xmatrix', 'Hoshin Kanri Targets', 'Implementation of X-Matrix according to Hoshin Kanri Target settingin the factory. 0 not at all, 0.5 partially, 1.0 fully implementated', 'lean', '', ''),
(150, 'lean_mgn', 'Lean Manager', 'Lean manager assign for plant. 0 not at all, 0.5 partially, 1.0 fully implementated', 'lean', '', '');

-- for processes and drawings
-- (130, 'quality_engineering_drawings', 'Quality of engineering drawings', '', 'processes_drawings', '', '');

-- version 2 selection; these where identifieid to be missing
INSERT INTO `kpi` (`id`,`shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
('151', 'KFPHc_UvP', 'Utilization', 'Utilization vs. budgeted hours [%]. Formula: Booked hours / Budgeted hours','GPR','%','');
