-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.17.2 to version 0.17.3
-- remark: 

-- New KPI required to import GPR data for quality and warrenty cost
INSERT INTO `kpi` (`id`,`shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(152, 'KFQHe_WarC', 'Quality cost production', 'Quality cost accoring to Data imported from SOFI.','GPR','Eur',''), 
(153, 'KFQHe_Qual', 'Warrenty cost production', 'Warrenty cost accoring to Data imported from SOFI.','GPR','Eur',''),
(154, 'KFQHe_Inve', 'Inventory', 'Inventory accoring to Data imported from GPR.','GPR','Eur',''),
(155, 'KFQHe_WIP', 'Work in Progress (WIP)', 'Work in Progress cost accoring to Data imported from GPR.','GPR','Eur',''),
(156, 'KFPOe_Prod', 'Units Producted', 'Total number of products/machines/projects produced','GPR','units',''),
(157, 'KFPOe_Time', 'Units Producted on time)', 'Total number of products/machines/projects produced on time','GPR','units',''),
(158, 'KFPOc_CDPP', 'Customer Delivery Performance', 'Ratio of Units Produced on time over Units Produced','GPR','%','');
