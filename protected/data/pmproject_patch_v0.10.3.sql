-- update the database from version 0.10.2 to version 0.10.3.
-- remark: 
-- solely insert Master Data for strategic_factors and kpi for plants

INSERT INTO `strategic_factors` (`strategic_factor_id`, `shortname`, `name`, `description`, `category`) VALUES
(11, 'fte_cw_manu_direct', 'Contigency Workers in Production', '', ''),
(12, 'work_process_type', 'Work process type','', 'processes_drawings'),
(13, 'order_process_type', 'Order process type','', 'processes_drawings'),
(14, 'engieneering_production_cooperation', 'Need of engineering & production cooperation','', 'processes_drawings');


INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES
-- for processes and drawings
(130, 'quality_engineering_drawings', 'Quality of engineering drawings', '', 'processes_drawings', '', ''),
(131, 'level_process_documentation', 'Level of process documentation','', 'processes_drawings', '', ''),
-- for overview
(132, 'share_core_activities', 'Share of core activities','', 'site_charter', '', ''),
(133, 'share_outsourcing', 'Share of outsourcing','', 'site_charter', '', ''),
-- from GPR
(134, 'cost_center_cost', 'Cost Centre Costs', '', 'GPR', 'eur', ''),
(135, 'absorption_actual', 'Over-/under absorption (actual)', '', 'GPR', '', ''),
(136, 'total_workshop_inventory', 'Total workshop inventory (year-end)', '', 'GPR', '', ''),
(137, 'hourly_rate', 'Hourly rate (actual)', '', 'GPR', 'eur', ''),
-- workshop performance
(138, 'budgeted_hours', 'Budgeted hours', '', 'GPR', '', ''),
(139, 'booked_internal_hours', 'Booked internal hours', '', 'GPR', '', ''),
(140, 'booked_budget_hours_ratio', 'Booked/budgeted hours', '', 'GPR', '', ''),
(141, 'efficiency_factor', 'Efficiency factor', '', 'GPR', '', ''),
(142, 'performance_variance', 'Performance variance', '', 'GPR', '', ''),
(143, 'performance_per_hours', 'Performance/hrs', '', 'GPR', 'eur', '');