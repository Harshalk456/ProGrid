<?php

/**
 *  Class PlantsContactsService
 */
class PlantsContactsService
{
    /**
     * Method used to process the role into a formatted string
     */
    public function displayRoleAsString(string $role): string
    {
        $roleString = '';
        $roleAsArray = json_decode($role, true);

        foreach ($roleAsArray as $role) {
            $roleString .= $role . ', ';
        }
    
        return substr($roleString, 0, -2);
    }
}
