-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.3.7 to version 1.3.8
-- remark:
-- Insert new KPI for saving targets as well as respective planning values for 2022 to 2026
-- As the value represent divisional targets, we add them as values for the divisional lead plants

INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(210, 'fof_target', 'Target Saving Factory of the Future', 'Savings targets of the Factory of the Future program. Initally, the targets are defined per division for the years from 2022 to 2026 under the mission26.', 'targets', 'eur', '');

-- some tables are stored in single precision but we need double precision in the whole database
ALTER TABLE `plant_kpi` 
    CHANGE `value` `value` DOUBLE NOT NULL; 

ALTER TABLE `exchange_rates` 
    CHANGE `AVGY` `AVGY` DOUBLE NULL DEFAULT NULL, 
    CHANGE `AGGM` `AGGM` DOUBLE NULL DEFAULT NULL, 
    CHANGE `PE` `PE` DOUBLE NULL DEFAULT NULL; 

ALTER TABLE `booked_hours`
    CHANGE `value` `value` DOUBLE NOT NULL; 

-- insert zero target values for the five leanding plants for the year 2022 to 2026,
-- where the lead plants are boenen (7), oelde (37), berlin (5), halle (20), and soeburg (47).
-- for the sake of completeness we also add Tanjian as leading MPS plant
-- the plants selected randomly by being the homebase of the divisional prodction head
INSERT INTO `plant_kpi` (`plants_id`, `year`, `month`, `kpi_id`, `value`) VALUES
(7, 2022, 0, 210, 0),
(7, 2023, 0, 210, 0),
(7, 2024, 0, 210, 0),
(7, 2025, 0, 210, 0),
(7, 2026, 0, 210, 0),
(37, 2022, 0, 210, 0),
(37, 2023, 0, 210, 0),
(37, 2024, 0, 210, 0),
(37, 2025, 0, 210, 0),
(37, 2026, 0, 210, 0),
(5, 2022, 0, 210, 0),
(5, 2023, 0, 210, 0),
(5, 2024, 0, 210, 0),
(5, 2025, 0, 210, 0),
(5, 2026, 0, 210, 0),
(20, 2022, 0, 210, 0),
(20, 2023, 0, 210, 0),
(20, 2024, 0, 210, 0),
(20, 2025, 0, 210, 0),
(20, 2026, 0, 210, 0),
(47, 2022, 0, 210, 0),
(47, 2023, 0, 210, 0),
(47, 2024, 0, 210, 0),
(47, 2025, 0, 210, 0),
(47, 2026, 0, 210, 0),
(52, 2022, 0, 210, 0),
(52, 2023, 0, 210, 0),
(52, 2024, 0, 210, 0),
(52, 2025, 0, 210, 0),
(52, 2026, 0, 210, 0);
