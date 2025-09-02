<?php

use Office365\Runtime\Auth\ClientCredential;
use Office365\SharePoint\ClientContext;
use Office365\SharePoint\CamlQuery;

/**
 * Class GPR Service used to handle requests to SharePoint to gather GPR data
 * 
 * learning from using CAML
 * - at least some tag names (such as FieldRef) are case sensitive; many tags start with a capital letter
 * - column names are case censitive (e.g. in FieldRef tag)
 * - FieldRef needs the attribute LookupId="TRUE" to work ... No Idea why
 * - <query> and <RowLimit> is enough but for a <Where> statement <View>-<Query>-<Where> must be nested... strange but works
 * - searching required proper setting on data type
 * 
 * after the getItems() call, one can call functions like top(5) to receive only some items from the list
 * on item level, one can convert list items into json strings with $item->toJson() that returns an array 
 * of key-value pairs of the list (including field names) operations on the list object $lists are executed 
 * on client side, it seems that even a getCount required to download the list and then to determine the size
 * 
 * 
 *  refactor the monolitic sharepoint reader into steps to increase flexibility
 *  major building blocks in new implementation are
 *  - make connection and prepary query, potentially parameterized by Caml
 *  - helpers/templates for generating meaningful Caml (needed as Caml is very sensitive to syntax)
 *  - definition of field names per sharepoint lists (kind of data models)
 *  - handling of sharepoint build-in fields such as Modified, Created, ...
 *  - data extractor mapping list items (sharePoint type) to other types
 *  - data exporting to nested arrays, json files, SQL-sources and mapping to CActiveRecord models
 *  - extraction and exporting potentially subject to chunks/batches/pages when dealing with huge lists
 */
class GprService
{
    public string $insertMode;
    public string $modifiedThreshold;

    /* The configuration setting of the SharePoint page */
    const CONFIG_NAME = 'gpr'; //protected/config/sharepoint/gpr.json';

    public function __construct()
    {
        $this->insertMode = 'sql';      // we have currently only to modes 'sql' anything else; sql goes around CActiveRecord for performance reasons for gprraw data
        $this->modifiedThreshold = 10;  // when comparing modified dates for newer records we allo a small tolerance of 10 sec to cope with imprecise synching. we can set the threshold to negative values to update also equal or older data sets
    }

    /**
     * First refactored reader using the integreated helper functions for table L1Modules
     */
    public function getL1Modules() {
        $items = $this->queryList("L1Modules");
        $res = $this->processItems($items, $this->getGprModel("L1Modules"), ['Modified', 'Created']);
        return $res;
    }
 
    /**
     * Load the manufacturing Layers 
     */
    public function getL4Manufacturing() {
        $items = $this->queryList("L4Manufacturing");
        $res = $this->processItems($items, $this->getGprModel("L4Manufacturing"), ['Modified', 'Created']);
        return $res;
    }

    /**
     * Refactored reader for exchange rates
     */
    public function getExrates() {
        $items = $this->queryListNewest("a_ExRates"); //, '<View><Query><Where><Contains><FieldRef Name="Title" LookupId="TRUE"/><Value Type="Text">2016/05</Value></Contains></Where></Query><RowLimit>50</RowLimit></View>');
        $res = $this->processItems($items, $this->getGprModel("a_ExRates"), ['Modified', 'Created']);
        return $res;
    }

    /**
     * Load the Core Table
     */
    public function getCoreCbi() {
        $items = $this->queryList("CORE_CBI_DB");
        $res = $this->processItems($items, $this->getGprModel("CORE_CBI_DB"), ['Modified', 'Created']);
        return $res;
    }

    /**
     * Refactored reader for exchange rates based on build-in Year-Month filter.
     * Efficient for processing only data for a specific year-month combination but cannot handle large data sets (e.g. full years)
     */
    public function getGprYM($year, $month) {
        $items = $this->queryList("PPR", '<View><Query><Where><Contains><FieldRef Name="Title" LookupId="TRUE"/><Value Type="Text">'.
            "$year/$month".         // sprintf("%04d/%02d",$year, $month).
            '</Value></Contains></Where></Query></View>');
        $res = $this->processItems($items, $this->getGprModel("PPR"), ['Modified', 'Created']);
        return $res;
    }

    public function getGprFull($filename) {
        $items = $this->queryList("PPR");
        $res = $this->processItemsChunk($items, $this->getGprModel("PPR"), ['Modified', 'Created'], 1000, $filename);
        return $res;
    }

    public function getSofi() {
        $items = $this->queryList("SoFi-DB");
        $res = $this->processItems($items, $this->getGprModel("SoFi-DB"), ['Modified', 'Created']);
        return $res;
    }

    public function getSofiraw($year, $month) {
        $items = $this->queryList("SoFi-DB");
        $this->updateSofirawSQL($items, $year, $month);
    }

    /** 
     * Optimized reader to read full years in monthly chunks to balance overhead and data block size
     * Using a query one year/month is efficient in download performance but cannot extract full years
     * because of maximum blocksize on SharePoint side.
     * @param $year the year for which the data from SharePoint is extracted
     * @return all monthly blocks merged into one json array
     * remark: This function is the prefered reader as of 03.12.2021
     */
    public function getGprFullYear($year) {
        // $items = $this->queryList("PPR");
        $res = [];
        foreach (range(1,12) as $month) {
            $month = sprintf("%02d",$month);
            echo "Reading SharePoint/PPR for $year/$month";
            $items = $this->queryList("PPR", '<View><Query><Where><Contains><FieldRef Name="Title" LookupId="TRUE"/><Value Type="Text">'.
                "$year/$month".
                '</Value></Contains></Where></Query></View>');
            echo " | Processing chunk for $year/$month";
            // add the new results to the existing ones
            $res = array_merge($res, $this->processItemsYear($items, $this->getGprModel("PPR"), ['Modified', 'Created'], $year));
            echo " | number of item extracted ".count($res).PHP_EOL;
        }
        return $res;
    }

    /**
     * Read raw gpr data and update the database with the data
     * @param year
     * @param month
     */
    public function getGprraw($year, $month) {
        $items = $this->queryList("PPR", '<View><Query><Where><Contains><FieldRef Name="Title" LookupId="TRUE"/><Value Type="Text">'.
            "$year/$month".         // sprintf("%04d/%02d",$year, $month).
            '</Value></Contains></Where></Query></View>');
        $this->updateGprraw($items);
    }

    /**
     * Use raw data loaded with getExchangeRates and write it into the database
     * @param $data nested array of raw data read from gpr sharepoint list a_exRates
     * @param $updateOnly if set to true, only existing entries are changed
     */
    public function updateExchangeRates($data, $updateOnly=true) {
        // loop through all entries of the list
        foreach ($data as $item) {
            // look up if we have such an entry in our database
            if (!isset($item['Period']) || !isset($item['CurrCode']))
                continue;

            // search for such an entry
            $year = (int)$item['Period'];
            $month = (int)substr($item['Period'], 5, 2);
            $curr = $item['CurrCode'];
            // lookup exchange rate
            $exRate = ExchangeRates::model()->findByAttributes(['year' => $year, 'month' => $month, 'VType' => $item['VType'], 'CurrCode' => $curr]);
            if ($exRate && $updateOnly)
                continue;
            if (!$exRate)
                $exRate = new ExchangeRates;

            // update only if new or overwriting is requested
            $exRate->VType = $item['VType'];
            $exRate->year = $year;
            $exRate->month = $month;
            $exRate->CurrCode = $curr;
            $exRate->AVGY = $item['AVGY'];
            $exRate->AGGM = $item['AVGM'];
            $exRate->PE = $item['PE'];

            // save the data model
            if (!$exRate->save()) {
                // handle errors on saving
                echo "Error while saving Currency Exchange Rate\n";
            }
        }
    }

    /**
     * Get all data from GPR table in raw form to transform them into an SQL INSERT Statement
     * Remark: Incomplete in its current form
     */
    public function updateGprraw(&$items) 
    {
        // all GPR kpis without meta data
        $kpi_columns = [ 
            'CoGDe_Mach', 'KFGDe_Mach', 'KFGDe_HpSh', 'KFGDe_FTEs', 'KFGDe_Days', 'KFAHe_Vaca', 
            'KFAHe_Sick', 'KFAHe_Boro', 'KFAHe_Over', 'KFAHe_Hire', 'KFPHe_Book', 'KFPHe_PrPl', 
            'KFPHe_Budg', 'KFPHe_Maxi', 'KFPHe_Outs', 'KFPOe_Prod', 'KFPOe_Time', 'KFPCe_CCCo', 
            'KFPCe_HrAp', 'KFPCe_MatC', 'KFPCe_Perf', 'KFPCe_CoAb', 'KFQHe_DSTo', 'KFQHe_DSoT', 
            'KFQHe_ClaS', 'KFQHe_ClfS', 'KFQHe_WarC', 'KFQHe_Qual', 'KFQHe_LDAc', 'KFQHe_LDay', 
            'KFPHe_PrPl_1', 'KFPHe_PrPl_2', 'KFPHe_PrPl_3', 'KFPHe_PrPl_4', 'KFPHe_PrPl_5', 
            'KFPHe_PrPl_6', 'KFPHe_Budg_1', 'KFPHe_Budg_2', 'KFPHe_Budg_3', 'KFQHe_Sale', 
            'KFAHc_ThAt', 'KFAHc_norAtte', 'KFAHc_ownAtte', 'KFAHc_Atte', 'KFAHc_FlxH', 
            'KFAHc_Effi', 'KFAHc_FlxP', 'KFAHc_SicP', 'KFPHc_BvP', 'KFPHc_UvP', 'KFPHc_UvM', 
            'KFPOc_Prod', 'KFPOc_CDPP', 'KFPCc_HrCa', 'KFPCc_MC-h', 'KFPCc_Pe-h', 'KFPCc_Pe-a', 
            'KFPCc_CoAb', 'KFQHc_SuDP', 'KFQHc_SCvD', 'KFQHc_WCvS', 'KFQHc_QCvS', 
            'KFPHc_Prod', 'Temps', 'KFGDe_CoWs', ' KFPCe_HrAv', 'KFQHe_Inve', 'KFQHe_WIP', 
            'KFPHe_Plan_1', 'KFPHe_Plan_2', 'KFPHe_Plan_3', 'KFPHe_Plan_4', 'KFPHe_Plan_5', 
            'KFPHe_Plan_6', 'KFGDe_FTHR'            
        ];

        
        $data = $items->getData();
        $item_cnt = count($data);
        
        // some stats
        $skip = 0;
        $new_cnt=0; $existing_cnt=0; $update_cnt=0; $error_cnt=0;
        $start = hrtime(true);
        foreach($items as $idx => $item) {
            $progress = $idx / $item_cnt * 100;
            $remaining_time = (hrtime(true)-$start) * (100-$progress) / ($progress!=0 ? $progress : 1);
            if ($idx % 10 == 0)
                echo "\rProgress: ".number_format($progress,1)."%  ".number_format($remaining_time/1e9,2)."s | New: $new_cnt Existing: $existing_cnt Updated: $update_cnt Errors: $error_cnt skiped: $skip";
        
            // two major steps within the outer foreach loop
            // 1) maps and transform SharePoint data into model records 
            $models = [];
            foreach ($kpi_columns as $column) {
                // access to column names with a minus "-" requires some conversion for mapped and source name
                $column_n = preg_replace('/-/','_', $column);
                $column_s = preg_replace('/-/','_x002d_', $column);

                // populate the model gprraw structure with the data fields- this is the core mapping and 
                // data transformation from SharePoint to model class Gprraw
                $model = new Gprraw;
                $model->year = $item->getProperty('Year');
                $model->month = (int)substr($item->getProperty('Title'),5,2);
                $model->VType = $item->getProperty('VType');
                $model->layer = (int)$item->getProperty('LayerStufe');
                $model->layerid = $item->getProperty('LayerID');
                $model->dirindir = $item->getProperty('DirIndir') ?? "none";
                if ($model->dirindir == "")
                    $model->dirindir = "none";
                $model->Curr = $item->getProperty('Curr');
                $model->modified = $item->getProperty('Modified');
                $model->kpi = $column;
                $model->status = substr($item->getProperty('ReportST') ?? "", 0, 20);

                $model->value = (float)$item->getProperty($column_s);
                $models[] = $model;
            }

            // 2) write the data into the database. We have two writer engines
            // how we have all items of source row in the array $models
            if ($this->insertMode == 'sql') {
                // batchInsert assumes that the database is empty; faster but cannot handle updates
                Gprraw::batchInsert($models);
            }
            else { 
                // second writer: we make full use of CActiveRecord support and lookup firstly if elemets are existing as they need to be updated
                foreach ($models as $model) {
                    // we need to check if this record exists
                    $archiv = Gprraw::model()->findByAttributes(['year' => $model->year, 'month' => $model->month, 'VType' => $model->VType, 'layerid' => $model->layerid, 'dirindir' => $model->dirindir, 'kpi' => $model->kpi]);
                    if ($archiv) {
                        $existing_cnt++;
                        // here we have an advanced issue with datetime, timestamps, and timezones. SharePoint uses timezones (usually by appending a z to the datetime)
                        // timestamps (in seconds) are implicitly related to UTC (universal time, without time zone shift in the reference time zone (+1 for german winter time)
                        // SQL does not store time zones but to make accurate differences we must ask PHP to convert the time from the database into UTC to make a precise 
                        // comparison in UTC. without correction the conversion of the time coming from the database is translated into local time which is in general different
                        // from the time of the sharepoint server.
                        // This means here: We append a "Z" to the datetime coming from the database and we use a threshold (currently 10sec) to compensate for minor async effects
                        if (strtotime($model->modified) - strtotime("{$archiv->modified}Z") > $this->modifiedThreshold) {
                            // newer entry, write an update for value, modification date, and status (all other properties should remain unchanged)
                            $archiv->value = $model->value;
                            $archiv->modified = $model->modified;
                            $archiv->status = $model->status;
                            if (!$archiv->save()) {
                                $error_cnt++;
                                // echo json_encode($model->getErrors());
                                // echo json_encode($item);
                                // return;
                            } else
                                $update_cnt++;
                        }
                        else {
                            $skip++;
                            // we do not have to process the other columns as they have the same date
                            continue 2;
                        }
                    }
                    else {                                    
                        // try to write the model into the database
                        if ($model->value !== null && $model->value !== "") {
                            if (!$model->save()) {
                                $error_cnt++;
                                echo json_encode($model->getErrors());
                                echo json_encode($item);
                                return;
                            }
                        }
                    }
                }
            }
        }
        echo "\n";   // we need to print a newline because of the \r usage in status
    }

    /**
     * Get all data from GPR table in raw form to transform them into an SQL INSERT Statement
     * Remark: Incomplete in its current form
     */
    public function updateLayerraw(&$items) 
    {       
        $item_cnt = 0;
        foreach ($items as $item) {
            $item_cnt++;
        }
        echo "Processing $item_cnt to extract layer names\n";

        // some stats
        $start = hrtime(true);

        foreach($items as $idx => $item) {
            $progress = $idx / $item_cnt * 100;
            $remaining_time = (hrtime(true)-$start) * (100-$progress) / ($progress!=0 ? $progress : 1);
            echo "\rProgress: ".number_format($progress,1)."%  ".number_format($remaining_time/1e9,2)."s";
        
            // access to column names with a minus "-" requires some conversion for mapped and source name
            $model = Layerraw::model()->findByPk($item->getProperty('LayerID'));
            if (!$model) {
                $model = new Layerraw;
                $model->layerraw_id = $item->getProperty('LayerID');
            }
            $level = (int)$item->getProperty('LayerStufe');

            if ($level == 2) {
                $model->name = $item->getProperty('Plant');
            } else if ($level == 3) {
                $model->name = $item->getProperty('L3_x002d_ProdArea');
            } else if ($level == 4) {
                $model->name = $item->getProperty('L4_x002d_Manufacturing');
            } else
                $model->name = "Layer name not found";

            if (!$model->save()) {
                echo "e";
                echo json_encode($model->getErrors());
                echo json_encode($item);
            }            
        }
    }

    /**
     * This function is a variant of the model based function above that uses low level
     * SQL code to force the data into the database
     * @param $items is the collection object with the GPR data loaded from sharepoint
     * @param $year is the year
     * @param $month is the month
     */
    public function updateGprrawSQL(&$items, $year, $month) {
        // $filename = "gprraw_$year$month.sql";
        $filename = null;
        // all GPR kpis without meta data
        $kpi_columns = [ 
            'CoGDe_Mach', 'KFGDe_Mach', 'KFGDe_HpSh', 'KFGDe_FTEs', 'KFGDe_Days', 'KFAHe_Vaca', 
            'KFAHe_Sick', 'KFAHe_Boro', 'KFAHe_Over', 'KFAHe_Hire', 'KFPHe_Book', 'KFPHe_PrPl', 
            'KFPHe_Budg', 'KFPHe_Maxi', 'KFPHe_Outs', 'KFPOe_Prod', 'KFPOe_Time', 'KFPCe_CCCo', 
            'KFPCe_HrAp', 'KFPCe_MatC', 'KFPCe_Perf', 'KFPCe_CoAb', 'KFQHe_DSTo', 'KFQHe_DSoT', 
            'KFQHe_ClaS', 'KFQHe_ClfS', 'KFQHe_WarC', 'KFQHe_Qual', 'KFQHe_LDAc', 'KFQHe_LDay', 
            'KFPHe_PrPl_1', 'KFPHe_PrPl_2', 'KFPHe_PrPl_3', 'KFPHe_PrPl_4', 'KFPHe_PrPl_5', 
            'KFPHe_PrPl_6', 'KFPHe_Budg_1', 'KFPHe_Budg_2', 'KFPHe_Budg_3', 'KFQHe_Sale', 
            'KFAHc_ThAt', 'KFAHc_norAtte', 'KFAHc_ownAtte', 'KFAHc_Atte', 'KFAHc_FlxH', 
            'KFAHc_Effi', 'KFAHc_FlxP', 'KFAHc_SicP', 'KFPHc_BvP', 'KFPHc_UvP', 'KFPHc_UvM', 
            'KFPOc_Prod', 'KFPOc_CDPP', 'KFPCc_HrCa', 'KFPCc_MC-h', 'KFPCc_Pe-h', 'KFPCc_Pe-a', 
            'KFPCc_CoAb', 'KFQHc_SuDP', 'KFQHc_SCvD', 'KFQHc_WCvS', 'KFQHc_QCvS', 
            'KFPHc_Prod', 'Temps', 'KFGDe_CoWs', ' KFPCe_HrAv', 'KFQHe_Inve', 'KFQHe_WIP', 
            'KFPHe_Plan_1', 'KFPHe_Plan_2', 'KFPHe_Plan_3', 'KFPHe_Plan_4', 'KFPHe_Plan_5', 
            'KFPHe_Plan_6', 'KFGDe_FTHR'            
        ];

        // create a file rather than directly executing the sql statement
        if ($filename !== null)
            file_put_contents($filename,"-- SQL Bulk Insert generated by ProGrid, GprService::updateGprrawSQL\n");

        // if we do not have any records in table gprraw for the year/month combo,
        // we force the raw data into the database
        if (Gprraw::model()->countByAttributes(['year' => $year, 'month' => $month]) == 0) {
            echo "No data for the year/month segment in database. Entering raw batch insert mode. \n";
            foreach ($items as $item) {
                // initialize the SQL direct writing
                $sql = "INSERT INTO `gprraw` (`year`, `month`, `VType`, `layer`, `layerid`, `dirindir`, `Curr`, `kpi`, `modified`, `value`) VALUES ".PHP_EOL;
                $sep = "";
                foreach ($kpi_columns as $column) {
                    // $column_n = preg_replace('/-/','_', $column);
                    $column_s = preg_replace('/-/','_x002d_', $column);

                    // access to column names with a minus "-" requires some conversion for mapped and source name
                    $model = new Gprraw;
                    $model->year = $item->getProperty('Year');
                    $model->month = (int)substr($item->getProperty('Title'),5,2);
                    $model->VType = $item->getProperty('VType');
                    $model->layer = (int)$item->getProperty('LayerStufe');
                    $model->layerid = $item->getProperty('LayerID');
                    $model->dirindir = $item->getProperty('DirIndir') ?? "none";
                    if ($model->dirindir == "")
                        $model->dirindir = "none";
                    $model->Curr = $item->getProperty('Curr');
                    $model->modified = $item->getProperty('Modified');
                    $model->kpi = $column;

                    // we need to skip empty entries. @TODO This needs revision as the casting to float always gives a number
                    $value = $item->getProperty($column_s);
                    if ($value === null || $value === "")
                        continue;
                    $model->value = (float)$item->getProperty($column_s);

                    // this short block prepares the straight SQL writing 
                    $sql.="$sep('$model->year', '$model->month', '$model->VType', '$model->layer', '$model->layerid', '$model->dirindir', '$model->Curr', '$model->kpi', '$model->modified', '$model->value')";
                    $sep = ",\n";
                }
                $sql.="";

                // execute the direct SQL writing either to a file or directly to the database
                if ($filename !== null)
                    file_put_contents($filename, $sql.";\n", FILE_APPEND);
                else
                    Yii::app()->dbgpr->commandBuilder->createSqlCommand($sql)->query();

                echo "w";
            }
        } else {
            echo "SQL direct write mode does not work on populdated tables\n";
        }    
    }

    /**
     * This function is a variant of the updateGprrawSQL function that uses low level
     * SQL code to force the data into the database
     * @param $items is the collection object with the GPR data loaded from sharepoint
     * @param $year is the year
     * @param $month is the month
     * 
     * REMARKS ON IMPLEMENTATION STATUS
     * Function basically works as of 11.02.2022 in that it downloads the kpis from sharepoint
     * and write results to local database. 
     * Not yet compared to figures from 2019 and 2020 in the ppr list. for 2021, no data available in the 
     * ppr list. Conventions, aggregation, and currency conversions needs testing and cross checking.
     * also, end-to-end parameter passing from CLI to this function is not validated.
     */
    public function updateSofirawSQL(&$items, $year, $month) {
        // $filename = "sofiraw_$year$month.sql";
        $filename = null;
        // all GPR kpis without meta data
        $kpi_columns = [ 
            // 'CurrCode',
            // 'AVGMx',
            'KFQHe_Qual_EUR',
            'KFQHe_WarC_EUR',
            'KFQHe_LDAc',
            'KFQHe_LDay',
            'KFQHe_Qual',
            'KFQHe_WarC',
            // 'Total',
            // 'TotalLC',
            'KFQHe_IntQ_EUR',
            'KFQHe_IntF_EUR',
            'KFQHe_QuCo_EUR',
            'KFQHe_IntQ',
            // 'Feld1',
            'KFQHe_QlyC',     
        ];

        // create a file rather than directly executing the sql statement
        if ($filename !== null)
            file_put_contents($filename, "-- SQL Bulk Insert generated by ProGrid, GprService::updateSofirawSQL\n");

        // if we do not have any records in table gprraw for the year/month combo,
        // we force the raw data into the database
        if ($filename != null || Gprraw::model()->countByAttributes(['year' => $year, 'month' => $month]) == 0)
        // if (true)
        {
            echo "No data for the year/month segment in database. Entering raw batch insert mode. \n";
            foreach ($items as $item) {
                // initialize the SQL direct writing
                $sql = "INSERT INTO `gprraw` (`year`, `month`, `VType`, `layer`, `layerid`, `dirindir`, `Curr`, `kpi`, `modified`, `value`) VALUES ".PHP_EOL;
                $sep = "";
                foreach ($kpi_columns as $column) {
                    // $column_n = preg_replace('/-/','_', $column);
                    $column_s = preg_replace('/-/','_x002d_', $column);

                    // access to column names with a minus "-" requires some conversion for mapped and source name
                    $model = new Gprraw;
                    $model->year  = (int)substr($item->getProperty('Period'), 0, 4);
                    $model->month = (int)substr($item->getProperty('Period'), 5, 2);
                    // skip all data this is not related to the given year
                    if ($year != 0 && $model->year != $year)
                        continue;
                    
                    $model->VType = $item->getProperty('VType');
                    $model->layer = 2;
                    $model->layerid = $item->getProperty('LayerID');
                    $model->dirindir = "none";
                    $model->Curr = $item->getProperty('CurrCode');
                    $model->modified = $item->getProperty('Modified');
                    $model->kpi = $column;

                    // we need to skip empty entries. @TODO This needs revision as the casting to float always gives a number
                    $value = $item->getProperty($column_s);
                    if ($value === null || $value === "")
                        continue;
                    $model->value = (float)$item->getProperty($column_s);

                    // this short block prepares the straight SQL writing 
                    $sql.="$sep('$model->year', '$model->month', '$model->VType', '$model->layer', '$model->layerid', '$model->dirindir', '$model->Curr', '$model->kpi', '$model->modified', '$model->value')";
                    $sep = ",\n";
                }
                $sql.="";

                if (strlen($sql) < 130) {
                    echo "s";
                    continue;
                }
                // execute the direct SQL writing either to a file or directly to the database
                if ($filename !== null)
                    file_put_contents($filename, $sql.";\n", FILE_APPEND);
                else
                    Yii::app()->dbgpr->commandBuilder->createSqlCommand($sql)->query();

                echo "w";
            }
        } 
        else {
            echo "SQL direct write mode does not work on populated tables\n";
        }    
    }

    /** 
     * Get an array of strings with all lists on this sharepoint site
     */
    public function getLists() {
        // open the connection to gpr site based on the credentials in the file
        $client = SharePointHelper::connect(self::CONFIG_NAME);
        $items = $client->getWeb()->getLists()->get()->executeQuery();
        $lists = $items->toJson();
        return $lists;
    }    

    /** 
     * Get an array of strings with all fields in a given sharepoint list
     * @param listName the name of the sharepoint list which fields shall be extracted
     */
    public function queryFields(string $listName) {
        // load exactly one or zero entries for this list
        $items = $this->queryList($listName, "<Query><RowLimit>1</RowLimit></Query>");
        foreach ($items as $item) {
            return array_keys($item->toJson());
        }
        // no result, empty field list
        return [];
    }    

    /**
     * This is a slightly changed version of queryList that sorts for lately modified items and load the 1000 newest items
     * @param listName string name of the list to load
     * @param $caml CAML query string according to Microsoft SharePoint Caml convention to filter the query on server side
     * @return SPList which can be traversed e.g. with a "foreach ($items as $item)" loop. The data is lazy loaded while iterating
     */
    private function queryListNewest(string $listName, $caml=null) {
        // open the connection to gpr site based on the credentials in the file
        $client = SharePointHelper::connect(self::CONFIG_NAME);

        if (is_null($caml)) {

            $items = $client->getWeb()
                ->getLists()
                ->getByTitle($listName)
                ->getItems()->get()
            //     ->paged(1000, function ($returnType){ print("{$returnType->getPageInfo()} items loaded...\n"); })
            // ->filter($filterExpr)    // with $filterExpr = "Period eq '2013/12'";
                ->orderBy('Modified desc')  // <<--- THIS SEEM TO WORK BUT IS MISPLACED IN THE GENERAL PURPSOE FUNCTION
                ->top(1000)                 // load a maximum of 1000 items
                ->executeQuery();

        }
        else {
            // create a query object for this query
            $camlquery = new CamlQuery;
            $camlquery->ViewXml = "$caml";
            // prepare the query
            $items = $client->getWeb()
                ->getLists()
                ->getByTitle($listName) 
                ->getItems($camlquery)    
                ->executeQuery();
        }

        // the results
        return $items;
    }

    /**
     * This starts as a flat copy of an older function for leading data in chunks but is subject to get a clean and versatile code.
     * This code is still experimental but it already contains a significant improvement over earlier versions
     * - it load in data chunk of given batch size. this means that the user can specific how many rows ($chunkSize) are loaded 
     *   in a single call to sharepoint. this allows also to load large data blocks in batches that cannot be fetched in one piece 
     *   due to system limitations
     * - by using a more elaborated way of forming the query (compared to older version of the queryListX functions), we combine 
     *   sorting with orderBy() e.g. by ID or Modified date with selection with function filter() to get only newer versions 
     *   and a proper limitation with function top(). 
     *   Remark: The latter approach for sorting by modified date seemsto be limited to "new modified" dates such that the number 
     *   of records selected by the filter criterion keeps below 5000 items (at least i guess it is 5000). 
     * 
     * Current concept: Keep the more dump concept of walking through the whole list based on ID (as it seems the be kind of primary key)
     * and refactor the code to implement the "new than date x" function during the data transfer from the raw sharepoint lines into the 
     * return array.
     *   
     * @param $listName the the of the sharepoint list to be loaded; most likely PPR
     * @param $chunkSize the number of rows that are fetched from sharepoint in a single call; it seems that 5000 items is the limit of the sharepoint server
     * @param $mode a string defining the methods to load; current options are 'id' and 'modified'. It reads $chunksSize rows from the 
     *        very beginning and partitions the read through the primary key ID of the sharepoint list. 'modified' applies a filter using $change_date 
     *        as limit to load new data
     * @param $change_date defines the timestamp beginning of which data is filtern from sharepoint in 'modified mode
     * @param $printProzess defines verbosity level. the functions prints progress to the console by default but can be silenced if run headless
     * @param $callbackProcess is an array of strings that must be member function of this class. Such functions must have the for updateX($items) and are
     *        call with the $items loaded from the SharePoint list to process the data. The typical usage is storing the read information in the database
     */
    public function queryListChunks(string $listName, int $chunkSize, string $mode='id', $change_date=null, bool $printProgress=true, array $callbackProcess=[]) {

        // open the connection to gpr site based on the credentials in the file
        $client = SharePointHelper::connect(self::CONFIG_NAME);

        $rescnt = 1;
        $offset = 0;
        while ($rescnt > 0) {
            $list = $client->getWeb()->getLists()->getByTitle($listName);
            // loader 1: load chunks/pages with chunkSize
            if ($mode == 'id') {
                echo "Loading by ID beginning at offset $offset up to $chunkSize items\n";
                $items = $list->getItems()->orderBy("ID asc")->filter("ID gt $offset")->top($chunkSize);    // this query gives the desired results i.e. item 11 to 20 but (i guess) only if column ID is dense and all IDs are existing; however, in a loop one might be able
            } else if ($mode == 'modified') {
                // loader 2: load latest (no more than $chunkSize)
                echo "Loading latest items beginning at offset $change_date up to $chunkSize items\n";
                $items = $list->getItems()->filter("Modified gt '$change_date'")->top($chunkSize);    // this query gives us (without paging) all entries that have been updated since a given date. We have a risk that too much data. a test query in August/2024 have some 800 changed lines within the large month. some testing showed that the time window worked for up to 9 month and some 5000 records.
            } else
                return []; // unknown mode
            // get the last extracted ID and use it as page offset in the next query
            $client->load($items);
            $client->executeQuery();

            // call all callBack Functions for loaded items
            foreach ($callbackProcess as $processor) {
                $this->$processor($items);
            }

            // after processing the items we need to setup the parameters to handle the next page/chunk
            $data = $items->getData();  // not exactly clear how getData() makes the content of query easier to handle but afterwards we can count items
            $rescnt = count($data);

            echo $rescnt.PHP_EOL;
                
            // get the last item
            $last_datum = end($data);
            if (!$last_datum || $mode == "modified") {
                echo "End of the query\n"; break;
            }


            $offset = $last_datum->getProperty('ID');
        }
        return [];
    }


    /**
     * Prepare loading of a sharePoint list with
     * @param listName string name of the list to load
     * @param $caml CAML query string according to Microsoft SharePoint Caml convention to filter the query on server side
     * @return SPList which can be traversed e.g. with a "foreach ($items as $item)" loop. The data is lazy loaded while iterating
     */
    private function queryList(string $listName, $caml=null) {
        // open the connection to gpr site based on the credentials in the file
        $client = SharePointHelper::connect(self::CONFIG_NAME);

        if (is_null($caml)) {
            // load the data without query options
            $items = $client->getWeb()
                ->getLists()
                ->getByTitle($listName) 
                ->getItems()
                ->get()
                ->executeQuery();
        }
        else {
            // create a query object for this query
            $camlquery = new CamlQuery;
            $camlquery->ViewXml = "$caml";
            // prepare the query
            $items = $client->getWeb()
                ->getLists()
                ->getByTitle($listName) 
                ->getItems($camlquery)    
                ->executeQuery();
        }

        // the results
        return $items;
    }

    /**
     * Core data processes for a single row. Use the column name list in $columns on the 
     * current $item to extract the data into a key-value pair in $row
     * The function handles the naming conventions with "_" and "-" mapping a "-" in column 
     * names to a either _x002d_ on sharepoint side and "_" on the output side
     * 
     * @TODO: This function can (most likely) be refactored to use strtr which makes a more elegant
     *        syntax
     */
    private function processRow($item, $columns, &$row) {
        // walk through all columns
        foreach ($columns as $column) {
            // access to column names with a minus "-" requires some conversion for mapped and source name
            $column_n = preg_replace('/-/','_', $column);
            $column_s = preg_replace('/-/','_x002d_', $column);
            $column_s = preg_replace('/ /','_x0020_', $column_s);
            $column_s = preg_replace('/#/','_x0023_', $column_s);
            $row[$column_n] = $item->getProperty($column_s);
        }
        return $row;
    }

    /**
     * Execute data extraction for optional columns. These columns are part
     * of sharepoints default column names with meta data. Currently we support only
     * Modified (date of last changed) and Created (date when row was added).
     */
    private function processOptionalColumns($item, $optional_columns, &$row) {
        if (in_array('Modified', $optional_columns)) {
            $row['Modified'] = $item->getProperty('Modified');
            $row['Modifiedts'] = strtotime($item->getProperty('Modified'));
        }
        if (in_array('Created', $optional_columns)) {
            $row['Created'] = $item->getProperty('Created');
            $row['Createdts'] = strtotime($item->getProperty('Created'));
        }
    }

    /**
     * iterate through the list and return the data
     * @param $items to be worked on, e.g. as return by queryList()
     * @param $columns the columns to walk through, e.g. as return by getGprModel()
     */
    private function processItems($items, $columns, $optional_columns) {
        // loop through the results to process them
        $cnt = 1;
        $newItems = [];
        foreach($items as $item) {
            $row = ['id' => $cnt];
            // map the fields for the current row
            $this->processRow($item, $columns, $row);

            // process optional columns (such as build-in fields modified)
            $this->processOptionalColumns($item, $optional_columns, $row);

            // append the row to the data set
            $newItems[] = $row;
            $cnt++;
        }

        return $newItems;
    }

    private function processItemsYear($items, $columns, $optional_columns, $year) {
        // loop through the results to process them
        $cnt = 1;
        $newItems = [];
        foreach($items as $item) {
            // brute force filter for years
            if ($item->getProperty('Year') != $year)
                continue;

            $row = ['id' => $cnt];
            // map the fields for the current row
            $this->processRow($item, $columns, $row);

            // process optional columns (such as build-in fields modified)
            $this->processOptionalColumns($item, $optional_columns, $row);

            // append the row to the data set
            $newItems[] = $row;
            $cnt++;
        }

        return $newItems;
    }

    /**
     * iterate through the list and return the data
     * @param $items to be worked on, e.g. as return by queryList()
     * @param $columns the columns to walk through, e.g. as return by getGprModel()
     */
    private function processItemsChunk($items, $columns, $optional_columns, $chunk_size=0, $filename=null) {
        // loop through the results to process them
        $cnt = 1;
        $chunk = 1;
        $newItems = [];
        foreach($items as $item) {
            $row = ['id' => $cnt];
            // map the fields for the current row
            $this->processRow($item, $columns, $row);

            // process optional columns (such as build-in fields modified)
            $this->processOptionalColumns($item, $optional_columns, $row);

            // append the row to the data set
            $newItems[] = $row;
            $cnt++;

            // optional code: allows to split results in chunk files
            if ($chunk_size > 0 && $cnt > $chunk_size * $chunk) {
                if (!is_null($filename))
                    file_put_contents("$filename$chunk.json", json_encode($newItems));
                echo "Chunk $chunk written".PHP_EOL;
                $newItems = [];
                $chunk++;
            }
        }

        return $newItems;
    }

    /**
     * return the data field list (i.e. the column names) for the named GPR list. 
     * Remark: The data is manuelly imported by inspecting SharePoint list with other tools. Last update of list names from 21.11.2021
     * @param $name is the name of the SharePoint list in the GPR sharepoint site
     * @return an array of strings with the field names or an empty array if the list name was not recognized
     */
    public function getGprModel($name) {
        if ("PPR" == $name) {
            return [
                'DBKey',
                'Year',
                'Title',
                'VType',
                'Plant',
                'LayerID',
                'LayerStufe',
                'DirIndir',
                'Curr',
                'L2ID',
                'L3ID',
                'L4ID',
                'CheckSumGP',
                'Valid',
                'ValidTo',
                'ValidFrom',
                'L4ID_c',
                'L3ID_c',
                'L2ID_c',
                'LID',
                'CheckSum',
                'L3-ProdArea',
                'L4-Manufacturing',
                'ReportST',
                'CoGDe_Mach',
                'KFGDe_Mach',
                'KFGDe_HpSh',
                'KFGDe_FTEs',
                'KFGDe_Days',
                'KFAHe_Vaca',
                'KFAHe_Sick',
                'KFAHe_Boro',
                'KFAHe_Over',
                'KFAHe_Hire',
                'KFPHe_Book',
                'KFPHe_PrPl',
                'KFPHe_Budg',
                'KFPHe_Maxi',
                'KFPHe_Outs',
                'KFPOe_Prod',
                'KFPOe_Time',
                'KFPCe_CCCo',
                'KFPCe_HrAp',
                'KFPCe_MatC',
                'KFPCe_Perf',
                'KFPCe_CoAb',
                'KFQHe_DSTo',
                'KFQHe_DSoT',
                'KFQHe_ClaS',
                'KFQHe_ClfS',
                'KFQHe_WarC',
                'KFQHe_Qual',
                'KFQHe_LDAc',
                'KFQHe_LDay',
                'KFPHe_PrPl_1',
                'KFPHe_PrPl_2',
                'KFPHe_PrPl_3',
                'KFPHe_PrPl_4',
                'KFPHe_PrPl_5',
                'KFPHe_PrPl_6',
                'KFPHe_Budg_1',
                'KFPHe_Budg_2',
                'KFPHe_Budg_3',
                'KFQHe_Sale',
                'KFAHc_ThAt',
                'KFAHc_norAtte',
                'KFAHc_ownAtte',
                'KFAHc_Atte',
                'KFAHc_FlxH',
                'KFAHc_Effi',
                'KFAHc_FlxP',
                'KFAHc_SicP',
                'KFPHc_BvP',
                'KFPHc_UvP',
                'KFPHc_UvM',
                'KFPOc_Prod',
                'KFPOc_CDPP',
                'KFPCc_HrCa',
                'KFPCc_MC-h',
                'KFPCc_Pe-h',
                'KFPCc_Pe-a',
                'KFPCc_CoAb',
                'KFQHc_SuDP',
                'KFQHc_SCvD',
                'KFQHc_WCvS',
                'KFQHc_QCvS',
                'PlantPeriodVType',
                'CurrPeriodVType_c',
                'KFPHc_Prod',
                'Temps',
                'KFGDe_CoWs',
                'KFPCe_HrAv',
                'KFQHe_Inve',
                'KFQHe_WIP',
                'KFPHe_Plan_1',
                'KFPHe_Plan_2',
                'KFPHe_Plan_3',
                'KFPHe_Plan_4',
                'KFPHe_Plan_5',
                'KFPHe_Plan_6',
                'KFGDe_FTHR'
            ];
        }
        if ("SoFi-DB" == $name) {
            return [
                'CurrCode',
                'AVGMx',
                'KFQHe_Qual_EUR',
                'KFQHe_WarC_EUR',
                'KFQHe_LDAc',
                'KFQHe_LDay',
                'KFQHe_Qual',
                'KFQHe_WarC',
                'Total',
                'TotalLC',
                'KFQHe_IntQ_EUR',
                'KFQHe_IntF_EUR',
                'KFQHe_QuCo_EUR',
                'KFQHe_IntQ',
                'Feld1',
                'KFQHe_QlyC',
            ];
        }
        if ("L1Modules" == $name) {
            return [
                'id',
                'Title',
                'Modul_short',
                'Modul_long', 
                'ModulLeadId', 
                'ModulLeadStringId',
                'ModulControllerId',
                'ModulControllerStringId'
            ];
        }
        if ("L4Manufacturing" == $name) {
            return [
                'LayerID',
                'Layer',
                'Title',
                'User1Id',
                'User1StringId',
                'User2Id',
                'User2StringId',
                'Site-LookupId',
                'L2-LookupId',
                'L3-ProdArea',
                'L2-Plant',
                'L2-Site',
                'Valid',
                'ValidFrom',
                'ValidTo',
                'Divestment',
            ];
        }
        if ("a_ExRates" == $name) {
            return [
                'id',
                'Title',
                'ComplianceAssetId',
                'Period',
                'VType',
                'CurrCode',
                'AVGY',
                'AVGM',
                'PE',
                'Land_',
                'AVGYx',
                'AVGMx',
                'PEx',
                'CurrPeriodVType_c',
            ];
        }
        if ("CORE_CBI_DB" == $name) {
            return [
                'DBKey',
                'Period',
                'VType',
                'LayerID',
                'L2ID',
                'DBKeyConsUnit',
                'ConsUnit_',
                'ConsUnit',
                'CompCode',
                'Title',
                'Fiscal year',
                'Posting period',
                'Struct#',
                'LID',
                'Plant',
                'CurrCode',
                'Comment',
                'KF1_OI',
                'KF1_GP',
                'KF1_TotPer',
                'KF1_MatCo',
                'KF1_Sales',
                'KF1_Capex',
                'KF5_CoGS',
                'KF5_CoGS bf# r',
                'KF1_OoH',
                'KF1_OoH_cy',
                'KF3_RawMat',
                'KF3_FinGoods',
                'KF3_AdvPay',
                'KF3_Merchand',
                'KF4_WiP',
                'KF5_Inventories',
                'Key',
                'Valid',
                'ValidFrom',
                'ValidTo',
                'Feld1',
                'Feld10',
                'Feld11',
                'Feld12',
                'Feld13',
                'Feld113',
                'Feld14',
                'Feld15',
                'Feld16',
                'Feld17',
                'Feld18',
                'Feld19',
                'Feld110',
                'KF3_Merchand_GC',
                'Feld111',
                'Feld112'
            ];
        }

        // not recognized name; return an empty array
        return [];
    }

    /**
     * Get data from Sharepoint List. This original implemenation serves as repo for code fragments but is subject to be removed in productive version
     * We seal the function by making it private
     */
    private function getGprData() 
    {
        $client = SharePointHelper::connect(self::CONFIG_NAME);

        $caml = new CamlQuery;
        $caml->ViewXml = "";
        // $caml->ViewXml = "<Query><RowLimit>1</RowLimit></Query>";   // this one works!!!
        // $caml->ViewXml = '<View><Query><Where><Eq><FieldRef Name="Title" LookupId="TRUE"/><Value Type="Text">APAC</Value></Eq></Where></Query></View>'; // this one works as well... but why? a user name that LookupId is important...


        // $caml->ViewXml = '<View><Query><Where><Eq><FieldRef Name="Modul_short" LookupId="TRUE"/><Value Type="Text">APAC</Value></Eq></Where></Query></View>';
        // $caml->ViewXml = '<View><Query><Where><Contains><FieldRef Name="Modul_short" LookupId="TRUE"/><Value Type="Text">A</Value></Contains></Where></Query></View>';      // search a field different from 
        // $caml->ViewXml = '<View><Query><Where><Contains><FieldRef Name="Modul_short" LookupId="TRUE"/><Value Type="Text">A</Value></Contains></Where></Query><RowLimit>2</RowLimit></View>'; // condition and row limit in one query
        // $caml->ViewXml = '<View><Query><Where><Contains><FieldRef Name="Title" LookupId="TRUE"/><Value Type="Text">2022</Value></Contains></Where></Query><RowLimit>20</RowLimit></View>'; // condition and row limit in one query

        // this query works with thable PPR (i.e. GPR data) and allows to filter all entries for a given year/month. making such filtering, we shell efficently slide data packages from source
        // $caml->ViewXml = '<View><Query><Where><Contains><FieldRef Name="Title" LookupId="TRUE"/><Value Type="Text">2020/01</Value></Contains></Where></Query></View>'; // condition and row limit in one query
        
        // $caml->ViewXml = '<View><Query><Where><Geq><FieldRef Name="Modified" LookupId="TRUE"/><Value Type="DateTime">2019-11-21T12:50:16</Value></Geq></Where></Query></View>'; // condition and row limit in one query


        $items = $client->getWeb()
                ->getLists()
                ->getByTitle("L1Modules") 
                ->getItems()//$caml)    // here one can pass a CamlQuery object to configure filtering but not yet successful
                // ->skip(3)    // skipping does not work
                ->top(5)    // works

                // ->orderBy('ModulControllerId')
                ->get()           // Caml query work if this line is removed
                ->executeQuery();

        // $timequery = new ChangeLogItemQuery;
        // $timequery->ChangeToken = "1;3;eee4c6d5-f88a-42c4-8ce1-685122984870;634397182229400000;3710";

        // $web = $client->getWeb();
        // $list = $web->getLists()->getByTitle("L1Modules"); //init List resource
        // // $items = $list->getItems($caml);  //prepare a query to retrieve from the 
        // $items = $list->getListItemChangesSinceToken($timequery);
        // $client->load($items);  //save a query to retrieve list items from the server 
        // $client->executeQuery(); //submit query to SharePoint server

        // ************************************************************************************************
        // try: function getListItemChangesSinceToken instead of getItems from file SPList.php
        // ************************************************************************************************

        $columns = [
            'id',
            'Title',
            'Modul_short',
            'Modul_long', 
            'ModulLeadId', 
            'ModulLeadStringId',
            'ModulControllerId',
            'ModulControllerStringId',
            'Modified'
        ];
        /** @var ListItem $item */
        $cnt = 1;
        $newItems = [];
        foreach($items as $item) {
            $line = [];
            foreach ($columns as $column) {
                $line[$column] = $item->getProperty($column);

                // $item->toJson() returns an array of key value pairs of the list

                // we can parse the sharepoint standard column "Modified" to give us a time-stamp of the latest change
                if ($column == "Modified")
                    $line[$column.'x'] = strtotime($item->getProperty($column));
            }
            $newItems[] = $line;
        }

        return $newItems;
    }

    /* Same as function above */
    private function test() {       
        $client = SharePointHelper::connect(self::CONFIG_NAME);

        $caml = new CamlQuery;
        $caml->ViewXml = "<Query><RowLimit>1</RowLimit></Query>";   // this one works!!!

        $web = $client->getWeb();
        $list = $web->getLists()->getByTitle("L1Modules"); //init List resource
        // $items = $list->getItems($caml);  //prepare a query to retrieve from the 
        // $items = $list->getItemById("1");
        $items = $list->getItems($caml);
        $client->load($items);  //save a query to retrieve list items from the server 
        $client->executeQuery(); //submit query to SharePoint server

        $columns = $this->getGprModel("L1Modules");
        $columns[] = 'Modified';

        /** @var ListItem $item */
        $newItems = [];
        $cnt = 1;
        foreach($items as $item) {
            $line = [];
            foreach ($columns as $column) {
                $line[$column] = $item->getProperty($column);
                // we can parse the sharepoint standard column "Modified" to give us a time-stamp of the latest change
                if ($column == "Modified")
                    $line[$column] = strtotime($item->getProperty($column));
            }
            $newItems[] = $line;
        }

        return $newItems;
    }
}
