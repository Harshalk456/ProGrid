<?php

/** This class implements function related to the GPR SharePoints site, namely
 *  to download data dumps from GPR, CORE, and SOFI into json files, to process
 *  such downloads, and to import the downloaded data as KPIs into ProGrid's 
 *  database.
 */

class GprCommand extends CConsoleCommand
{

    public function actionIndex()
    {
        echo "\e[0;32;40mProGrid Command Line Tools\e[0m, v".Yii::app()->params['versionString']."\n";
        echo 
            "This command reads data from SharePoint, processes such data files in JSON format, and imports JSON files into the database\n".
            $this->getHelp().PHP_EOL;
    }

    /**
     * Convert the input excel file to a json representation. If the input file is properly
     * formated, the converted json file holds the same data as key value pairs. Althrough
     * the json file is much larger, PHP can process it roughly 10-20 times faster
     * @param input filename and path to the excel file
     * @param output filename and path to the json file to be generated
     */
    public function actionExcel2Json($input, $output) {
        $loader = new GprLoader();
        if (!$loader->loadXlsxGpr($input)) {
            echo "ERROR: Failed to load or parse $input\n";
            return;
        }
        $loader->saveJsonGpr($output);
    }

    public function actionExcel2JsonCORE($input, $output) {
        $loader = new GprLoader();
        if (!$loader->loadXlsxCORE($input)) {
            echo "ERROR: Failed to load or parse $input\n";
            return;
        }
        $loader->saveJsonGpr($output);
    }

    /**
     * Execute the main steps for importing GPR data from buffered json file
     * By default all import and importing steps from GprLoader are executed
     * and all existing entries in PlantKpi are overwritten with new data
     * 
     * @param filename name and path of the json GPR representation
     */
    public function actionJsonImport($filename) {
        Yii::log("GprCommand/JsonImport: started for filename $filename",'info');

        // try to load the GPR data dump file with all its many data
        $start = time();
               
        // create an instance of our loader service
        $loader = new GprLoader();
        $loader->loadJsonGpr($filename);
        $years = $loader->getYears();
        echo "Found data for year(s): ".implode(", ", $years).". Now looping through these years:".PHP_EOL;
        foreach ($years as $year) {
            // we need to reset the lists before parsing; otherwise parameter are
            // aggregated over years
            $loader->resetLists();
            echo "Extracting data for year $year\n";
            echo "-----------------------------\n";
            $loader->parse($year);
            $loader->computeKpi();
            echo "Writing data to database\n";
            $loader->writeKpi($year);

            echo "Completed year $year\n";
        }
        
        echo "Paring json file and processing its content took us ".(time()-$start). " seconds\nImport completed\n";
    }

    /**
     * download GPR-raw data from GPR-sharepoint and save the data page for $year into a json file name $output
     * The build-in slicing to years is required to limit the size saved data to be handled by typical
     * memory settings of PHP
     * This function is the core download function to prepare aggregated GPR data by firstly dumping raw GPR 
     * data in yearly slides and secondly insert these data into ProGrids PlantKpi database.
     */    
    public function actionSp2Json($year=2019, $output="sp2Json.json") {
        Yii::log("GprCommand/Sp2Json: started for year $year, output $output",'info');

        $start_time = microtime(true);
        
        $gprService = new GprService;
        $data = $gprService->getGprFullYear($year);

        file_put_contents($output, json_encode($data));        

        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
        Yii::log("GprCommand/Sp2Json: Successded",'info');
    }

    /**
     * download CORE data from GPR-sharepoint and save the data into a json file name $output
     * In contrast to GPR/PPR data, the data block size of CORE is much smaller thus allowing to
     * extract all data into a single file
     */  
    public function actionCoreCbi2Json($output) {
        Yii::log("GprCommand/CoreCbi2Json: started for filename $output",'info');

        $start_time = microtime(true);
        
        $gprService = new GprService;
        $data = $gprService->getCoreCbi();

        foreach ($data as &$row) {
            // emulate the data from SharePoint to confirm with the format used in GprLoader
            $row['LayerStufe'] = 2;
            $row['sourceType'] = 'CORE';   // this is needed for CORE to process CORE daat different than GPR data
            $row['Year'] = $row['Fiscal year'] ?? "";
        }

        file_put_contents($output, json_encode($data));        

        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
    }

    /**
     * download ex-rates from GPR-sharepoint and write the data into the database
     */
    public function actionUpdateExRates() {
        Yii::log("GprCommand/UpdateExRates: started", 'info');
        echo "Loading exchange rates from sharepoint...\n";
        $gprService = new GprService;
        $data = $gprService->getExRates();
        echo "Received ".count($data)." exrate entries\n";
        echo "Updating  exchange rates in database...\n";
        $gprService->updateExchangeRates($data);
    }

    /**
     * Download and update raw GPR data for given year/month. When month is omitted
     * the system works in full year mode walking through all 12 month to process the
     * data in monthly batches.
     * This function is the main entry point to mirror ProGrid's cached full-copy of 
     * the GPR source data.
     */
    public function actionLoadGprraw(string $year, string $month="") {
        Yii::log("GprCommand/LoadGprraw: started for year $year and month $month",'info');
        $start_time = microtime(true);
        
        echo "Loading raw GPR data for $year/$month from sharepoint...\n";
        $gprService = new GprService;
        if ($month != "")
            $data = $gprService->getGprraw($year, $month);
        else {
            echo "Full year mode for $year, looping through all month".PHP_EOL;
            foreach (range(1, 12) as $month) {
                $month = sprintf("%02d", $month);
                $data = $gprService->getGprraw($year, $month);
                echo "Runtime for month $month ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;        
            }
        }

        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;        
    }

    /**
     * Download and update raw GPR data for given year/month. When month is omitted
     * the system works in full year mode walking through all 12 month to process the
     * data in monthly batches.
     * This function is the main entry point to mirror ProGrid's cached full-copy of 
     * the GPR source data.
     */
    public function actionLoadSofiraw(string $year, string $month="") {
        Yii::log("GprCommand/LoadSofiraw: started for year $year and month $month",'info');
        $start_time = microtime(true);
        
        echo "Loading raw Sofi data for $year/$month from sharepoint...\n";
        echo "This Function is in beta status\n";

        $gprService = new GprService;
        if ($month != "")
            $data = $gprService->getSofiraw($year, $month);
        else {
            echo "Full year mode for $year, looping through all month".PHP_EOL;
            $data = $gprService->getSofiraw(2021, 1);
            echo "Runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;        
        }

        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;        
    }

    /**
     * download CORE data from GPR-sharepoint and save the data into a json file name $output
     * In contrast to GPR/PPR data, the data block size of CORE is much smaller thus allowing to
     * extract all data into a single file
     */  
    public function actionSofi2Json($output) {
        Yii::log("GprCommand/Sofi2Json: started for filename $output",'info');
        $start_time = microtime(true);
        
        $gprService = new GprService;
        $data = $gprService->getSofi();

        foreach ($data as &$row) {
            // emulate the data from SharePoint to conform with the format used in GprLoader
            $row['LayerStufe'] = 2;
            $row['sourceType'] = 'SOFI';   // this is needed for CORE to process CORE daat different than GPR data
            $row['Year'] = $row['Fiscal year'] ?? "";
        }

        file_put_contents($output, json_encode($data));        

        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
    }


    /** new experimental GPR services with relational data model  */
    public function actionGprChunked($start=null) {
        Yii::log("GprCommand/GprChunked: started", 'info');
        $start_time = microtime(true);
        echo "Number of records in Raw Zone       ".Gprraw::model()->count()."\t| Latest Change: ".date("Y-m-d H:i:s", Gprraw::model()->getLatestUpdate()).PHP_EOL;
        echo "Loading GPR records from sharepoint...\n";
        if ($start == null) {
            $start = date("Y-m-d H:i:s", Gprraw::model()->getLatestUpdate());
            echo "Using latest change ($start) in the raw zone as start...\n";
        }
        $gprService = new GprService;
        $data = $gprService->queryListChunks('PPR', 2500, 'id', "2024-05-01", true, ["updateGprraw", "updateLayerraw"]);
        echo "Received ".count($data)."  entries\n";
        Yii::log("GprCommand/GprChunked: ended", 'info');
        echo "\nTotal runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
    }
    
    public function actionBuildLayer() {
        $start_time = microtime(true);
        $transformer = new GprTransformer();
        $transformer->buildLayer();
        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
    }

    public function actionBuildLayerNames() {
        $start_time = microtime(true);
        $transformer = new GprTransformer();
        $transformer->buildLayerNames();
        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
    }

    public function actionBuildKpi() {
        $start_time = microtime(true);
        $transformer = new GprTransformer();
        $transformer->buildKpi();
        echo "Total runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
    }

    public function actionBuildValues($start=null) {
        $start_time = microtime(true);
        echo "Database information for transformation\n";
        echo "Number of records in Raw Zone       ".Gprraw::model()->count()."\t| Latest Change: ".date("Y-m-d H:i:s", Gprraw::model()->getLatestUpdate()).PHP_EOL;
        echo "Number of records in Structure Zone ".Gpr::model()->count()."\t| Latest Change: ".date("Y-m-d H:i:s", Gpr::model()->getLatestUpdate()).PHP_EOL;
        if ($start == null) {
            $start = date("Y-m-d H:i:s", Gpr::model()->getLatestUpdate());
            echo "Using latest change ($start) in the structure zone as start...\n";
        }
        $transformer = new GprTransformer();
        $transformer->buildGpr($start);
        echo "\nTotal runtime ".number_format(microtime(true) - $start_time, 2)." seconds".PHP_EOL;
    }

}   
?>