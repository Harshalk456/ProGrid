<?php

/**
 * MachinesService class
 */
class MachinesService
{
    /**
     * Method used to get utilized hours per machine
     *
     * @param array $machines
     *
     * @return array
     */
    public function getUtilizedHoursForChart(array $machines): array
    {
        $dataForChart = [];

        foreach ($machines as $machine) {
            $denom = ($machine['shifts_number'] * $machine['hours_per_shift'] * $machine['yearly_working_days']);
            // we need to test for a division by zero error
            if ($denom != 0)
                $value = ($machine['avg_yearly_use'] / $denom) * 100;
            else
                $value = 0;
            $dataForChart[$machine['machine_name']] = round($value, 2);
        }

        return $dataForChart;
    }

    /**
     * Method used to get the age for all the machines
     * calculated by substraction of fabrication year from
     * current year
     *
     * @param array $machines
     *
     * @return array
     * */
    public function getAgeForChart(array $machines): array
    {
        $dataForChart = [];

        foreach ($machines as $machine) {
            $dataForChart[$machine['machine_name']] = (int) date("Y") - (int) $machine['fabrication_year'];
        }

        return $dataForChart;
    }

    /**
     * Method used to get depreciation value for machines
     *
     * @param array $machines
     *
     * @return array
     */
    public function getDepreciationForChart(array $machines): array
    {
        $dataForChart = [];

        foreach ($machines as $machine) {
            $dataForChart[$machine['machine_name']] = $machine['remaining_booked_value'];
        }

        return $dataForChart;
    }

    /**
     * Method used to get the original capex value for machines
     *
     * @param array $machines
     *
     * @return array
     */
    public function getCapexValueForChart(array $machines): array
    {
        $dataForChart = [];

        foreach ($machines as $machine) {
            $dataForChart[$machine['machine_name']] = $machine['original_capex'];
        }

        return $dataForChart;
    }

    /**
     * Method used to get the average yearly maintenance cost
     *
     * @param array $machines
     *
     * @return array
     */
    public function getMaintenanceForChart(array $machines): array
    {
        $dataForChart = [];

        foreach ($machines as $machine) {
            $dataForChart[$machine['machine_name']] = $machine['avg_yearly_maintenance_cost'];
        }

        return $dataForChart;
    }

    /**
     * Method used to sanitize keys coming from
     * Machines model, and transform them into
     * human readable labels
     *
     * @param array $machineKeys
     *
     * @return array
     */
    public function sanitizeKeysForChart(array $machineKeys): array
    {
        $sanitizedKeys = [];

        foreach ($machineKeys as $machineKey) {
            $newKey = explode('_', $machineKey);
            $newKey = ucwords(implode(' ', $newKey));
            $sanitizedKeys[] = $newKey;
        }

        return $sanitizedKeys;
    }

    /**
     * Metod used to determine the active tab for product chart
     * It returns the key corresponding to the active tab
     * or null if no tab is active
     *
     * @TODO move method in an appropriate helper
     *
     * @param array $tabs
     *
     * @return integer|null
     */
    public function setActiveTab(array $tabs): ?int
    {
        foreach ($tabs as $key => $tab) {
            if (!empty($tab) === true) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Method used to retrieve machine values from the database
     * group them by division, and sum various columns
     *
     * @param string $columnName
     * 
     * @return array
     */
    public function getMachineValuePerDivision(string $columnName): array
    {
        $result = [];

        $plantService = new PlantService;
        $plantsInDivision = $plantService->getPlantsInDivision(); 

        foreach ($plantsInDivision as $key => $plants) {

            $result[$key] = array_sum(array_column(Machines::model()->getMachinesForPlants($plants), $columnName)); 
        }

        return $result;
    }

    /**
     * Get the number of machines per division
     *
     * @return array
     */
    public function getMachinesCountPerDivision(): array
    {
        $result = [];

        $plantService = new PlantService;
        $plantsInDivision = $plantService->getPlantsInDivision(); 

        foreach ($plantsInDivision as $key => $plants) {

            $result[$key] = count(Machines::model()->getMachinesForPlants($plants));
        }

        return $result;
    }

    /**
     * Method used to process machines data before displaying it in chart
     *
     * @param array $queryResult
     * 
     * @return array
     */
    public function processDataForIndexPageChart(array $queryResult): array
    {
        foreach ($queryResult as &$machine) {
            $machine['fabrication_year'] = (int) date("Y") - (int) $machine['fabrication_year'];
        }

        return $queryResult;
    }

    /**
     * Method used to return the query for the original capex value for machines
     * based on the intervals defined in the frontend
     *
     * @param string $originalCapexFilter
     * 
     * @return string
     */
    public function returnOriginalCapexQuery(string $originalCapexFilter): string
    {
        $originalCapexQuery = '';

        // Assigning values to the query according to the intervals defined in frontend
        switch ($originalCapexFilter) {
            case 1:
                $originalCapexQuery = "m.original_capex < 50000";
                break;
            case 2:
                $originalCapexQuery = "m.original_capex BETWEEN 50000 AND 250000";
                break;
            case 3:
                $originalCapexQuery = "m.original_capex BETWEEN 250000 AND 1000000";
                break;
            case 4:
                $originalCapexQuery = "m.original_capex > 1000000";
                break;
        }

        return $originalCapexQuery;
    }
}
