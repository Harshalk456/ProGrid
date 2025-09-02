-- change the existing database adding new entries in plant_contacts table
-- update the database on version 1.2.6 to version 1.2.9
-- remark:
-- Extended GPR KPI scope, here maximum hours

INSERT INTO `kpi` (`id`,`shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(209, 'KFPHe_Maxi', 'Maximum hours', 'Manual departments Formula: Work places x working days in the period x working hours shift x 2 (Work places is the number of persons that can sensibly be utilized during one shift for maximum output. Manual departments are defined to be at their maximum with a 2-shift per day operation working in maximum load. Internal and surrounding limitations are to be ignored.) Machining departments Formula: No. of machines x hours per shift x 3 x working days in the period x 0.8 (Machining departments are defined to be at their maximum with a 3-shift per day operation. This is multiplied with an availability factor of 0.8. Bottleneck situations where not all machines can be fully loaded and surrounding limitations are to be ignored.) For monthly reporting please use a constant number throughout the year as 1/12th of the annual value.', 'GPR', 'h', '');