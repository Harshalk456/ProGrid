-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.10.1 to version 0.10.2.
-- remark: 
-- Insert Master Data for Strategic Factors

INSERT INTO `strategic_factors`(`strategic_factor_id`, `shortname`, `name`, `description`, `category`) VALUES
(1, 'shift_model', 'shift model', '', 'site_charter'),
(2, 'ownership', 'Ownership', '', 'CREM'),
(3, 'lease_contract_expiration_date', 'Expiration of lease contract', '', 'CREM'),
(4, 'key_product_line_1', 'Key product (lines) 1', '', 'site_products'),
(5, 'key_product_line_2', 'Key product (lines) 2', '', 'site_products'),
(6, 'key_product_line_3', 'Key product (lines) 3', '', 'site_products'),
(7, 'core_activity_1', 'Core activites 1', '', 'site_products'),
(8, 'core_activity_2', 'Core activites 2', '', 'site_products'),
(9, 'core_activity_3', 'Core activites 3', '', 'site_products'),
(10, 'strategic_factors', 'Strategic factors & need to produce local for local', '', 'site_products');