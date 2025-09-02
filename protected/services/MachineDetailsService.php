<?php

/**
 * class MachineDetailsService class
 */
class MachineDetailsService
{
    /**
     * Method used to return the query for the depreciation time for machines
     * based on the intervals defined in the frontend
     *
     * @param string $depreciationTimeFilter
     * 
     * @return string
     */
    public function returnDepreciationTimeQuery(string $depreciationTimeFilter): string
    {
        $depreciationTimeQuery = '';

        // Assigning values to the query according to the intervals defined in frontend
        switch ($depreciationTimeFilter) {
            case 1:
                $depreciationTimeQuery = "md.remaining_depreciation_time = 0";
                break;
            case 2:
                $depreciationTimeQuery = "md.remaining_depreciation_time = 1";
                break;
            case 3:
                $depreciationTimeQuery = "md.remaining_depreciation_time BETWEEN 2 AND 10";
                break;
            case 4:
                $depreciationTimeQuery = "md.remaining_depreciation_time > 10";
                break;
        }

        return $depreciationTimeQuery;
    }

    /**
     * Method used to return the query for the remaining booked value for machines
     * based on the intervals defined in the frontend
     *
     * @param string $bookedValueFilter
     * 
     * @return string
     */
    public function returnBookedValueQuery(string $bookedValueFilter): string
    {
        $bookedValueQuery = '';

        switch ($bookedValueFilter) {
            case 1:
                $bookedValueQuery = "md.remaining_booked_value < 1000";
                break;
            case 2:
                $bookedValueQuery = "md.remaining_booked_value BETWEEN 1000 AND 50000";
                break;
            case 3:
                $bookedValueQuery = "md.remaining_booked_value > 50000";
                break;
        }

        return $bookedValueQuery;
    }

    /**
     * Method used to return the query for the average maintenance cost for machines
     * based on the intervals defined in the frontend
     *
     * @param string $avgMaintenanceCostFilter
     * 
     * @return string
     */
    public function returnAvgMaintenanceCostQuery(string $avgMaintenanceCostFilter): string
    {
        $avgMaintenanceCostQuery = '';

        switch ($avgMaintenanceCostFilter) {
            case 1:
                $avgMaintenanceCostQuery = "md.avg_yearly_maintenance_cost < 1000";
                break;
            case 2:
                $avgMaintenanceCostQuery = "md.avg_yearly_maintenance_cost BETWEEN 1000 AND 10000";
                break;
            case 3:
                $avgMaintenanceCostQuery = "md.avg_yearly_maintenance_cost BETWEEN 50000 AND 100000";
                break;
            case 4:
                $avgMaintenanceCostQuery = "md.avg_yearly_maintenance_cost > 100000";
                break;
        }

        return $avgMaintenanceCostQuery;
    }
}
