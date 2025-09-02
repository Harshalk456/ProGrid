<?php

class AzureService {
    /**
     * Simple upload function to transfer the content of a string into an azure data storage account as a single file
     * @param $storage_account e.g. the name of a storage account "gpdatastorage";
     * @param $filename the filename including path to be created e.g. "zuehlke/iiot/config/machines_auto2.json"; do not use loading '/' in the filename
     * @param $sas_toaken the access token in the following format "sp=racwl&st=2023-10-23T06:26:30Z&se=2025-10-22T14:26:30Z&spr=https&sv=2022-11-02&sr=c&sig=V4Kgjg8KVkjrdd8WhytGVfMGoab8GcP3HJmeaRldqxY%3D";
     * @param $content a string with the content that shall be uploaded. if one wants to upload a file, use file_get_content to read the file adhoc
     */
    static private function uploadStorageAccountEx($storage_account, $filename, $sas_toaken, $content) {

        // build the URL to which we want to upload
        $storageUrl = "https://$storage_account.blob.core.windows.net/$filename?$sas_toaken";

        // init cURL
        $ch = curl_init($storageUrl);

        // Set cURL Options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "x-ms-blob-type: BlockBlob",
            "Content-Length: " . strlen($content)
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $content);

        // run the curl request
        $response = curl_exec($ch);
        
        // check for errors
        if ($response === false) {
            $response = "cURL-Error: " . curl_error($ch);
        } else {
            $response = true;
        }

        // close cURL
        curl_close($ch);

        return $response;
    }

    // this glue code bridges between the actual data transfer function and the centralized storage of credentials
    static public function uploadStorageAccount($storage_account, $filename, $content) {
        // a driver function for the internal function: We look up the credentials for the storage
        if (!isset(Yii::app()->params['azure']['storage_account'][$storage_account]))
            return false;
        $sas_toaken = Yii::app()->params['azure']['storage_account'][$storage_account];
        if (!isset($sas_toaken))
            return false;
        return self::uploadStorageAccountEx($storage_account, $filename, $sas_toaken, $content);
    }

}

?>