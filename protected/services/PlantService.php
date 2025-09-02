<?php

/**
 * PlantService class
 * 
 * Service class for all PlantService related operations
 */
class PlantService
{
    public const PLANT_DIVISIONS = ['FHT', 'FT', 'LPT', 'MPS', 'SFT', 'RT'];

    /**
     * Process plant data related to a product and returns an array
     * to be used in the view
     *
     * @param int $productId
     *
     * @return array
     */
    public function getPlantData(int $productId): array
    {
        $plantData = [];
        $ids = [];
        $leadingPlantCode = '';

        // Returns collection
        $productPlants = Products::model()->findByPk($productId)->productPlants;

        foreach ($productPlants as $productPlant) {
            $ids['plant'] = $productPlant->plant_id;
            $leadingPlantCode = $productPlant->leading_plant_code;
        }

        $plant = Plants::model()->find('id=' . $ids['plant']);
        $plantData = [
            'ids' => $ids,
            'plant_name' => $plant->name,
            'plant_region' => $plant->region,
            'plant_country' => $plant->country,
            'plant_division' => $plant->divisionname,
            'leading_plant_code' => $leadingPlantCode,
        ];

        return $plantData;
    }

    /**
     * Method used to retrieve all plant ids in each division
     *
     * @return array
     */
    public function getPlantsInDivision(): array
    {
        $result = []; 

        // rewritten loop for v2: we loop over the division objects
        $divisions = Plants::model()->findAll(Plants::filter("all", Plants::division));
        foreach ($divisions as $division) {
            
            $plants = Plants::model()->findAll(Plants::filter($division->name, Plants::plant));
            $result[$division->name] = array_column($plants, 'id');
        }

        return $result;
    }
}
