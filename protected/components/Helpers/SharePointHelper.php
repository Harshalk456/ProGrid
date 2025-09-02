<?php

use Office365\Runtime\Auth\ClientCredential;
use Office365\SharePoint\ClientContext;

/**
 * SharePointHelper Class
 * 
 * A class used as a wrapper to connect to SharePoint by receiving a minimum number of parameters
 * 
 */
class SharePointHelper
{
    /**
     * Method used to connect to the SharePoint Service
     * 
     *  @param $sharepoint_name argument for initiating the connection with the name of the cloud crendentials 
     *  under sharepoint->NAME->credential details. The name must exist in cloud.php
     *
     * @return ClientContext or false if the connection could not be established
     */
    static public function connect(string $sharepoint_name): ClientContext
    {
        // check if the entry exists
        if (!isset(Yii::app()->params['azure']['sharepoint'][$sharepoint_name]))
            return false;

        // look up the credentials
        $applicationId = Yii::app()->params['azure']['sharepoint'][$sharepoint_name]['id'];
        $applicationSecret = Yii::app()->params['azure']['sharepoint'][$sharepoint_name]['secret'];
        $applicationUrl = Yii::app()->params['azure']['sharepoint'][$sharepoint_name]['url'];
    
        $credentials = new ClientCredential($applicationId, $applicationSecret);
        $client = (new ClientContext($applicationUrl))->withCredentials($credentials);

        return $client;
    }
}
