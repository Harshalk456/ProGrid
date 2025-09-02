<?php

/**
 * ProductionTechnologiesService class
 *
 * Service class for all ProductionTechnologies related operations
 */
class ProductionTechnologiesService
{
    const KEY_PRODUCTION_TECHNOLOGY_ID = 'production_technology_id';
    const KEY_PRODUCTION_TECHNOLOGY_NAME = 'name';
    const KEY_PRODUCTION_TECHNOLOGY_DEFINITION = 'definition';

    /**
     * Get production technologies from the database and return them as
     * an array to be used in the product views
     *
     * @return array
     */
    public function productionTechnologiesForHtml(): array
    {
        $productionTechnologiesData = [];
        $productionTechnologies = ProductionTechnologies::model()->findAll(array("order" => "production_activity ASC"));

        foreach ($productionTechnologies as $productionTechnology) {
            $productionTechnologiesData[$productionTechnology->production_activity][$productionTechnology->production_technology_id] = [
                self::KEY_PRODUCTION_TECHNOLOGY_ID => $productionTechnology->production_technology_id,
                self::KEY_PRODUCTION_TECHNOLOGY_NAME => $productionTechnology->activity_name,
                self::KEY_PRODUCTION_TECHNOLOGY_DEFINITION => $productionTechnology->definition,
            ];
        }

        return $productionTechnologiesData;
    }

    /**
     * Method used to sum up the hours per production 
     * activity per plant
     *
     * @param integer $plantId
     * 
     * @return array
     */
    public function getHoursForProductionActivity(int $plantId): array
    {
        $result = [];
        $activities = [];
        $productsData = Products::model()->getProductsTechnologiesForPlant($plantId);

        foreach ($productsData as $productData) {
            $activities[$productData['production_activity']][] = $productData['value'];
        }

        if ($activities) {
            foreach ($activities as $key => $activity) {
                $result[$key] = array_sum($activity);
            }
        }

        return $result;
    }
}
