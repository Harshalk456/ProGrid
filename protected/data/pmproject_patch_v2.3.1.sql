-- change the existing database gpr changing the data type of the 
-- modified fields to a timestamp to have second precision
-- update the database on version 2.2.5 to version 2.3.1
-- remark:
-- Extension of the plant database with the hygiene plants of division FT where the hygiene plants are only partially elements of global production (as of August/2023)

-- add BU Hygiene with its plants to the database
INSERT INTO `plants` (`id`,`name`,`longname`,`region`,`city`,`country`,`country_code`,`local_currency`,`order_type`,`cost_level`,`purpose`,`latitude`,`longitude`,`ru`,`parent_plants_id`,`L2ID`,`active`,`valid_from`,`valid_until`,`lft`,`rgt`,`orga_level_id`) VALUES
('98', 'FT Hygiene', 'Hygiene', 'global', 'N/A', 'N/A', '', 'EUR', '', '', 'SPS', 0,0, '0', '75', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '4'),
('99', 'Buenos Aires', 'GEA Farm Technologies Argentina S.R.L. ', 'Americas', 'Buenos Aires', 'Argentina', 'AR', 'ARS', 'CTO', 'HC', 'SPS', -34.46666718, -58.75, '42444', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('100', 'Bydgoszcz', 'GEA Farm Technologies Sp. z o.o. ', 'EMEA', 'Bydgoszcz', 'Poland ', 'PL', 'PLN', 'CTO', 'LC', 'SPS', 53.14764786, 17.90599632, '42387', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('101', 'Dexter', 'GEA Farm Technologies Inc. Wilmington Delaware', 'Americas', 'Dexter', 'United States', 'US', 'USD', 'CTO', 'HC', 'SPS', 33.28599540331822, -104.43929815111842, '42477', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('102', 'Enterprise Dr', 'GEA Farm Technologies Inc. Wilmington Delaware', 'Americas', 'Romeoville', 'United States', 'US', 'USD', 'CTO', 'HC', 'SPS', 41.66302993243341, -88.07592581093688, '42477', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('103', 'Fresno', 'GEA Farm Technologies Inc. Wilmington Delaware', 'Americas', 'Fresno', 'United States', 'US', 'USD', 'CTO', 'HC', 'SPS', 36.703033963771695, -119.76657117392233, '42477', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('104', 'Jaguariuna', 'GEA Equipamentos e Soluções Ltda. ', 'Americas', 'Jaguariúna', 'Brazil', 'BR', 'BRL', 'CTO', 'HC', 'SPS', -22.68220901, -47.00160599, '42461', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('105', 'Mount Maunganui', 'Farmers Industries Ltd. ', 'APAC', 'Mount Maunganui', 'New Zealand', 'NZ', 'NZD', 'CTO', 'HC', 'SPS', -37.658535, 176.1950226, '43081', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('106', 'Osorno', 'GEA Farm Technologies Chile SpA ', 'Americas', 'Osorno', 'Chile', 'CL', 'CLP', 'CTO', 'HC', 'SPS', -40.57395, -73.13348, '42422', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('107', 'Plainfeld', 'GEA Austria GmbH ', 'EMEA', 'Plainfeld', 'Austria ', 'AT', 'EUR', 'CTO', 'HC', 'SPS', 47.8334969, 13.1770593, '42239', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('108', 'Tianjin-HYG', 'GEA (Tianjin) Farm Technology Co.,Ltd. ', 'APAC', 'Tianjin ', 'China ', 'CN', 'RMB', 'CTO', 'LC', 'SPS', 39.33333, 117.33333, '43287', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('109', 'Tula', 'OOO GEA Farm Technologies Rus ', 'EMEA', 'Tula', 'Russia', 'RU', 'RUB', 'CTO', 'HC', 'SPS', 53.9847, 38.1706, '42521', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('110', 'Warminster', 'GEA Farm Technologies (UK) Ltd. ', 'EMEA', 'Warminster', 'United Kingdom', 'GB', 'GBP', 'CTO', 'HC', 'SPS', 51.1926432, -2.148483, '42580', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5'),
('111', 'Weber Rd', 'GEA Farm Technologies Inc. Wilmington Delaware', 'Americas', 'Romeoville', 'United States', 'US', 'USD', 'CTO', 'HC', 'SPS', 41.667170666422074, -88.12314189458664, '42477', '98', '0', '1', '2023-04-01', '2100-12-31', '193', '194', '5');

-- Excel Macro as Insert Helper for Table2SQL
-- 22 clumns in data table from column A to V
-- = ""
--   & "("
--   & "'" & A13 & "', "
--   & "'" & B13 & "', "
--   & "'" & C13 & "', "
--   & "'" & D13 & "', "
--   & "'" & E13 & "', "
--   & "'" & F13 & "', "
--   & "'" & G13 & "', "
--   & "'" & H13 & "', "
--   & "'" & I13 & "', "
--   & "'" & J13 & "', "
--   & "'" & K13 & "', "
--   & L13 & ", "
--   & "'" & N13 & "', "
--   & "'" & O13 & "', "
--   & "'" & P13 & "', "
--   & "'" & Q13 & "', "
--   & "'" & R13 & "', "
--   & "'" & S13 & "', "
--   & "'" & T13 & "', "
--   & "'" & U13 & "', "
--   & "'" & V13 & "'"
--   & "),"
