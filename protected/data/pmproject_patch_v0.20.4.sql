-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.20.3 to version 0.20.4
-- remark: 

-- New KPI required to import GPR data for quality and warrenty cost
INSERT INTO `kpi` (`id`,`shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(160, 'KFPHe_Maxi', 'Maximum Hours', 'Maximum capacity of the plant','GPR','h',''),
(161, '', 'Loss day frequency rate (LDFR)', 'Lost day accidents * 1.000.000 / Working hours','Organisation','',''),
(162, '', 'WIP rotation days', 'WIP / order backlog','','Days',''),

-- SAS means Site Assessment Score; in 16 Categories
(163, 'SAS_Perf_UvM', 'Utilization vs max. capacity', '', 'SAS', 'score10', ''),
(164, 'SAS_Perf_UvB', 'Utilization of budgeted capacity', '', 'SAS', 'score10', ''),
(165, 'SAS_Perf_CDP', 'Customer delivery performance', '', 'SAS', 'score10', ''),
(166, 'SAS_Perf_EDA', 'Efficiency of direct attendance', '', 'SAS', 'score10', ''),
(167, 'SAS_Cost_CTC', 'Cost center cost in k€ / Target cost', '', 'SAS', 'score10', ''),
(168, 'SAS_Cost_HR',  'Hourly rate', '', 'SAS', 'score10', ''),
(169, 'SAS_Cost_WRD', 'WIP rotation days', '', 'SAS', 'score10', ''),
(170, 'SAS_Cost_DIO', 'Days inventory outstanding', '', 'SAS', 'score10', ''),
(171, 'SAS_Qual_QC',  'Quality cost w/o warranty / Performance', '', 'SAS', 'score10', ''),
(172, 'SAS_Qual_WC',  'Warranty cost / Performance', '', 'SAS', 'score10', ''),
(173, 'SAS_Qual_OEP', 'Organizational excellence of production', '', 'SAS', 'score10', ''),
(174, 'SAS_Qual_LSP', 'Lean score performance', '', 'SAS', 'score10', ''),
(175, 'SAS_Orga_SIN', 'Share of indirect FTE', '', 'SAS', 'score10', ''),
(176, 'SAS_Orga_FLEX','Flexibility', '', 'SAS', 'score10', ''),
(177, 'SAS_Orga_SL',  'Sick leave', '', 'SAS', 'score10', ''),
(178, 'SAS_Orga_LDFR','Loss day frequency rate (LDFR)', '', 'SAS', 'score10', ''),

(179, 'KFAHe_Sick', 'Sick Leave hours', 'Sick leave hours of GEA FTE.', 'GPR', 'h', ''),
(180, 'KFAHc_SicP', 'Sick Leave percent', 'Formula: Sick leave hours / Theoretical attendance' , 'GPR', '%', ''),
(181, 'KFGDe_HpSh', 'Hours per shift', 'Duration of a shift in the respective department according to regular working time; without any effects from overtime.','GPR', 'h', ''),
(182, 'KFGDe_Days', 'Workingdays for FTE per year', 'Official working days of the site, usually Mon-Fri less public holidays. Additional extraordinary official working days (e.g. on the week-end) have to be included (if any).','GPR', 'units', ''),
(183, 'KFAHc_ThAt', 'Theoretical attendence', 'Theoretical attendence is FTE times hours/shift times working days in the month/year', 'GPR', 'h', ''),
(184, 'KFAHc_Effi', 'Efficiency of attendence', 'Formula: Booked hours / Attendance (In cases of multiple-machine operation, where process or machining hours are booked, this ratio may well exceed 100%.)', 'GPR', '%', ''),
(185, 'CBI_OI', 'Order Intake', 'Order Intake', 'CORE', 'LC', ''),
(186, 'CBI_OB', 'Order Backlog', 'Order Backlog', 'CORE', 'LC', ''),
(187, 'KF3_FinGoods', 'Finished Goods', 'Finished Goods', 'CORE', 'LC', ''),
(188, 'KF3_CoGS_bf_r', 'Costs of Goods sold bf# r', 'Costs of Goods sold before Restructuring', 'CORE', 'LC', ''),
(189, 'KFAHc_FlxP', 'Flexibility [%]', 'Formula: Flexibility hours / (Attendance + Outsourced hours)', 'GPR', '%', ''),
(190, 'KFPCe_Perf', 'Performance', 'This value describes the output of the relevant production area in terms of manufacturing cost in local currency units. Similarly to the material cost consumed in production work-arounds are allowed in order to arrive at a value (e.g. from post calculation of sold products). On intermediate and total production level double counting of this measure of output from different production levels must be avoided. ', 'GPR', 'LC', ''),
(191, 'Attend_h', 'Attendence [h]', 'Attendence hours computed according to GPR from ThAt+Vaca+Sick+Boro+Over+Hire', 'GPR', 'h', ''),
(192, 'KFQHe_LDAc', 'Lost days accidents [#]', 'Lost days accidents. Please refer to the relevant guideline. Data will be imported from SOFI.', 'GPR', 'Units', '');
