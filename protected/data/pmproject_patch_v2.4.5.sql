-- change the existing database gpr adding new entries in plant_contacts table
-- update the database on version 2.4.4 to version 2.4.5
-- remark:
-- Add strategic factors for OT rollout, namely the names of the network IDs per plant

INSERT INTO `strategic_factors` (`strategic_factor_id`, `shortname`, `name`, `description`, `category`) VALUES
(15, 'plant_network_id', 'Pant Network ID', 'The network identified of the computer network of the plant as used by GEA IT and used e.g. inside the network refresh project', '');

