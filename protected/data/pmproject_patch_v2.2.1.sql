-- change the existing database by adding new tables and changes existing ones
-- update the database on version 2.1.1 to version 2.2.1
-- remark:
-- Add the new KPIs for the Lean Audit 2022

-- add the new lean KPI for the lean dashboard
INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES
(214, 'lean_warehouse', 'Warehouse and Shipping', 'Warehouse and Shipment covers all basic processes in the warehouse like booking of incoming goods; storage structure; picking and shipping processes.', 'lean', '', ''),
(215, 'lean_planning', 'Production Planning', 'Production Planning covers the granularity of production planning balanced with the available capacity; Visualization of order documents on workplace and the system of order booking. Review of boked hours with planned hours as well the adherence of production plan are part of this category ', 'lean', '', '');