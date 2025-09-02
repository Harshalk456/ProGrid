<?php

/**
 * PlantHelper Class
 * 
 * A Helper class for methods that process plant data
 * and that can be reused throughout the project
 * 
 */
class PlantHelper
{
    /**
     * Method used to get site controller data for certain plant
     *
     * @param integer $plantId
     * 
     * @return object|null
     */
    public function getSiteControllerData(int $plantId): ?object
    {
        // Initially, we look for the representatives with role machine representatives
        $representative = PlantsContacts::model()->find('plants_id = :plantId AND role LIKE :role', [
            ':plantId' => $plantId,
            ':role' => '%machine representative%',
        ]);  

        // If there are no machine representatives, we look for site controller leaders
        if (!$representative) {
            $representative = PlantsContacts::model()->find('plants_id = :plantId AND role LIKE :role ORDER BY role_leader DESC', [
                ':plantId' => $plantId,
                ':role' => '%site controller%',
            ]);
        }

        // We return either an object or null
        return $representative;
    }
}
