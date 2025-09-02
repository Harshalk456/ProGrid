<?php

/**
 * BookedHoursService class
 *
 * Service class for all BookedHours related operations
 */
class BookedHoursService
{
    /**
     * Get the total booked hours per production technology for
     * specific plant
     *
     * @param $plantId the id of the plant for which to calculate the sum
     * of booked hours for technology activity
     *
     * @return array an array containing the booked hours value sum for coinciding
     *  activities and the name and ids of the activities
     */
    public function getBookedHoursSumForPlant(int $plantId): array
    {
        $bookedHoursModel = new BookedHours;
        $criteria = new CDbCriteria(array(
            'select' => 'production_technology_id, SUM(value) as total_booked_hours',
            'condition' => 'plants_id=:plants_id',
            'group' => 'production_technology_id',
            'params' => array('plants_id' => $plantId),
        ));

        $rows = $bookedHoursModel->dbConnection->commandBuilder->createFindCommand($bookedHoursModel->tableSchema, $criteria)->queryAll();

        // Process the extracted data
        foreach ($rows as $rowKey => $row) {
            foreach ($row as $key => $value) {

                if ($key === 'production_technology_id') {
                    $activity = ProductionTechnologies::model()->findByAttributes(array(
                        'production_technology_id' => $row[$key],
                    ));

                    $row['activity_name'] = $activity->activity_name;
                }

                $rows[$rowKey] = $row;
            }
        }

        return $rows;
    }

    /**
     * Process booked hours to be displayed in updateform
     *
     * @param integer $productId
     *
     * @return array
     */
    public function getProductionTechnologiesForUpdate(int $productId): array
    {
        $hoursForTechnology = [];

        // Get booked hours entries from database based on product id
        $bookedHours = BookedHours::model()->findAll(array(
            'select' => 'id, production_technology_id, year, value',
            'condition' => 'products_id = :products_id',
            'params' => array(':products_id' => $productId),
            'order' => 'production_technology_id ASC',
        ));

        if (isset($bookedHours)) {
            foreach ($bookedHours as $bookedHourEntry) {
                $hoursForTechnology[$bookedHourEntry->productionTechnology->production_activity][$bookedHourEntry->production_technology_id] = [
                    'production_technology_id' => $bookedHourEntry->production_technology_id,
                    'name' => $bookedHourEntry->productionTechnology->activity_name,
                    'definition' => $bookedHourEntry->productionTechnology->definition,
                    'dbValues' => [
                        'booked_hours_id' => $bookedHourEntry->id,
                        'value' => $bookedHourEntry->value,
                        'year' => $bookedHourEntry->year,
                        'checked' => true,
                    ],
                ];
            }
        }

        $productionTechnologiesService = new ProductionTechnologiesService;
        $productionTechnologies = $productionTechnologiesService->productionTechnologiesForHtml();

        foreach ($productionTechnologies as $productionKey => $productionTechnology) {
            foreach ($productionTechnology as $key => $value) {
                $productionTechnology[$key]['dbValues'] = [
                    'booked_hours_id' => 0,
                    'value' => 0,
                    'year' => 0,
                    'checked' => false,
                ];
            }

            $productionTechnologies[$productionKey] = $productionTechnology;
        }
 
        return array_replace_recursive($productionTechnologies, $hoursForTechnology);
    }

    /**
     * Compare the entry provided by the user with the database record
     * to determine if there are changes that need to be updated
     *
     * @param array $technologyValues
     *
     * @return array
     */
    public function compareBookedHoursRecords(array $technologyValues): array
    {
        $bookedHourEntries = [];

        foreach ($technologyValues as $technologyValue) {
            // If entry has a booked hour id
            if (isset($technologyValue['booked'])) {

                // Rename the key so that we can compare the arrays
                $technologyValue['id'] = $technologyValue['booked'];
                unset($technologyValue['booked']);

                // Search the database for the entry with this id
                $dbEntry = BookedHours::model()->find('id=' . $technologyValue['id']);

                // Compare the database version with the one from the user
                if (array_diff($technologyValue, $dbEntry->attributes)) {
                    $bookedHourEntries[] = $technologyValue;
                }

            } else if (!isset($technologyValue['booked'])) {
                // Also add the entries that don't have a booked key as this means they are new
                $bookedHourEntries[] = $technologyValue;
            }
        }

        return $bookedHourEntries;
    }
}
