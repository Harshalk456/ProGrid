-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.3.9 to version 1.4.0
-- remark:
-- creating a new machine details table and populating it
-- change the existing machine table

-- create a new table called machine_details which will contain the machine columns that change value
CREATE TABLE `machine_details` (
  `machine_details_id` int(11) NOT NULL AUTO_INCREMENT,
  `machines_id` int(11) NOT NULL,
  `remaining_depreciation_time` int(11) NOT NULL,
  `remaining_booked_value` int(11) NOT NULL,
  `yearly_workorders` int(11) NOT NULL,
  `batch_size_range` text NOT NULL,
  `average_batch_size` text NOT NULL,
  `shifts_number` int(11) NOT NULL,
  `operators_per_shift` decimal(10,2) NOT NULL,
  `hours_per_shift` decimal(10,2) NOT NULL,
  `yearly_working_days` int(11) NOT NULL,
  `avg_yearly_use` int(11) NOT NULL,
  `avg_yearly_maintenance_cost` int(11) NOT NULL,
  `year` int(11),
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY `machine_details_id`(`machine_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32;

-- populate the machine_details table with data from our actual machines tables
INSERT INTO `machine_details` (`machines_id`, `remaining_depreciation_time`, `remaining_booked_value`, `yearly_workorders`, `batch_size_range`, `average_batch_size`, `shifts_number`, `operators_per_shift`, `hours_per_shift`, `yearly_working_days`, `avg_yearly_use`, `avg_yearly_maintenance_cost`) SELECT `machine_id`, `remaining_depreciation_time`, `remaining_booked_value`, `yearly_workorders`, `batch_size_range`, `average_batch_size`, `shifts_number`, `operators_per_shift`, `hours_per_shift`, `yearly_working_days`, `avg_yearly_use`, `avg_yearly_maintenance_cost` FROM `machines`;

-- manually update the year for all the data tha we have to 2020
UPDATE `machine_details` SET `year` = 2020;

-- alter the table so that the year column is not nullable
ALTER TABLE `machine_details` MODIFY `year` int(11) NOT NULL;

-- alter table and delete the columns which we already moved
ALTER TABLE `machines` 
    DROP `remaining_depreciation_time`, 
    DROP `remaining_booked_value`, 
    DROP `yearly_workorders`, 
    DROP `batch_size_range`, 
    DROP `average_batch_size`, 
    DROP `shifts_number`, 
    DROP `operators_per_shift`, 
    DROP `hours_per_shift`, 
    DROP `yearly_working_days`, 
    DROP `avg_yearly_use`, 
    DROP `avg_yearly_maintenance_cost`;
