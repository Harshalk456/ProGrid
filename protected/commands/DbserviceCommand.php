<?php

/* This class implements the commands that can be access through the console mode
 * from command line. Depending PHP runtime configuration, one can start the 
 * console mode from the projects root diretory with
 * 
 *      php.exe protected\yiic Dbservice Index --type=123
 * 
 * To call the function actionIndex and the parameter type=123
 * Simiar to controllers, we can create more instances of commands and actions
 * with proper naming scheme to add both commands, functions, and parameters to 
 * be called from the command line.
 */

use Shuchkin\SimpleXLSXGen;

class DbserviceCommand extends CConsoleCommand
{
    private function printVersionInfo() {
        // echo "ProGrid Command Line Tools, v".Yii::app()->params['versionString']."\n";
        echo "\e[0;32;40mProGrid Command Line Tools\e[0m, v".Yii::app()->params['versionString']."\n";
    }

    /**
     * write the $table with the given name to the $filename on disk
     */
    private function saveTable($table, $filename, $format="csv", $columns=null) {
        $ex = new YtkExport();
        $ex->fileformat = $format;
        $ex->dataProvider = new CActiveDataProvider($table);
        $ex->maxSize = 2000;
        if ($columns)
            $ex->columns = $columns;

        if ($format == "csv") {
            file_put_contents($filename, $ex->writeCsvFromArray($ex->transformArray()));        
            return;
        }
        if ($format == "json") {
            // a little bit hacky here but should work to prepare the table as json key-value pairs
            $data = $ex->transformArray();
            $json = [];
            foreach ($data as $id => $line) {
                if ($id === 0)
                    $keys = $line;
                else {
                    $json[] = array_combine($keys, $line);
                }

            }
            file_put_contents($filename, json_encode($json));        
            return;
        }
        if ($format == "xlsx") {
            $items = $ex->transformArray();
                
            // create the object for file generation
            $xlsx = SimpleXLSXGen::fromArray( $items );
                
            // offer the file as a download
            if (!$xlsx->saveAs($filename))
                echo "Error while saving $filename";
            return;        
        }
    }

    /* a simple command to export all plants of the database into a csv file
     */
    public function actionExportPlants($filename='plants.csv') {
        self::saveTable('Plants', $filename);
    }

    /**
     *  a simple command to export all plant contancts of the database into a csv file
     */
    public function actionExportPlantContacts($filename='plantsContacts.csv') {
        self::saveTable('PlantsContacts', $filename);
    }

    /**
     *  a simple command to export all KPI of the database into a csv file
     */
    public function actionExportKpi($filename='kpi.csv') {
        self::saveTable('Kpi', $filename);
    }

    /**
     * Export a number of tables based on a JSON configuration
     * The JSON file $config contains a description of the data to be exported.
     * Example of JSON syntax; multiple entries can be listed in the tables [] part
     *  {
     *      "tables": [
     *          {
     *              "name": "Projects",
     *              "format": "csv",
     *              "columns": "id, name",
     *              "filename": "Projects.csv"
     *          }
     *      ]
     *  }
     * 
     * Remarks on data fields
     * - name is the model name of the table to be exported. it is checked case-sensitive
     * - format: currently either csv, xlsx, json
     * - column: comma-separated names of the columns. related model data can be used with dot notation e.g. plant.name
     * - filename: the file to write the data to. make sure to specifiy the format extensions (such as names.csv)
     */
    public function actionExportTable($config) {
        $this->printVersionInfo();

        if (!file_exists($config)) {
            echo "Cannot find config file $config\n";
            return;
        }
        $temp = file_get_contents($config);

        $settings = json_decode($temp, true);

        if (!isset($settings['tables'])) {
            echo "Format of json file is improper\n";
            return;
        }

        // get a list of all data tables
        $validModels = YtkUtil::getAllModel();

        // loop through all entries of the config file
        foreach ($settings['tables'] as $table)
        {
            // table name is mandatory
            if (!isset($table['name']))
                continue;
            if (!in_array($table['name'], $validModels)) {
                echo "Cannot find table name=".$table['name'].". It will be skipped.\n";
                continue;
            }

            $dataProvider = new CActiveDataProvider($table['name']);
            $anz = $dataProvider->totalItemCount;
            echo "#Items in ".$table['name'].": $anz\n";
            if (isset($table['filename']) && $table['filename']!="")
                $filename = $table['filename'];
            else
                $filename = $table['name'].".csv";
            // @todo Read the names of the tables to be exported
            $columns = null;
            if (isset($table['columns'])) {
                $col = $table['columns'];
                $col = preg_replace('/ /', '', $col);
                $columns = explode(',', $col);
            }
            // @todo Read the file format to be used for export
            $format = "csv";
            if (isset($table['format']))
                $format = $table['format'];

            // use the existing writer function
            self::saveTable($table['name'], $filename, $format, $columns);
        }
    }

    /** 
     * An excel Exporter for a specific query on savings. Compared to csv export, we use
     * the advanced features to write data as xlsx file.
     * @todo Refactor the data writing and the filtering in to functions such that all
     * exporter can save as csv or xlsx (and perhaps also as JSON)
     */
    public function actionExportSavingTargets($filename='savingTargets.xlsx') {
        $this->printVersionInfo();
        $savingKpiId = Kpi::saving_target;
        $maxValueCount = 5000;
        
        // prepare the query using activeDataProvider with filtering
        $dataProvider = new CActiveDataProvider('PlantKpi', array(
            'pagination' => array('pageSize' => $maxValueCount),
            'criteria' => array(
                'condition' => "kpi_id=$savingKpiId",       // add/modify other filters here if requires, e.g. on years, plants, etc.
            ),
        ));
        
        // select the columns we want to write into the table
        $mycols = array(
            'id',
            'plants.name',
            'plants.division.name',
            'plants.L2ID',
            'month',
            'year',
            'value',
        );
              
        // after generating the data, we provide it as download
        $ex = new YtkExport();
        $ex->dataProvider = $dataProvider;
        $ex->columns = $mycols;
        $plants = $ex->transformArray();
              
        // create the object for file generation
        $xlsx = SimpleXLSXGen::fromArray( $plants ); //$books );
               
        // offer the file as a download
        if (!$xlsx->saveAs($filename))
            echo "Error while saving";
        echo "Thats all. Done";
    }

    public function actionPlantsBuildLR() {
        $this->printVersionInfo();
        echo "Regenerating Plant L-R Hierarchy Tree".PHP_EOL;
        Plants::buildLR($this);
        echo "Completed".PHP_EOL;
    }

    /**
     * Same operation as userPolicies/download: Export the json file with the 
     * user policies to a textfile, e.g. for configuring the access to the MDA dashboard
     * o
     */
    public function actionExportUserPolicies($filename = 'userPolicies.json') {
        Yii::log("actionExportUserPolicies: Starting export of user policies to $filename", "info");
        $data = UserPolicies::generateUserPolicies();
        file_put_contents($filename, json_encode($data));
    }

    /**
     * Same operation as userPolicies/download: Export the json file with the 
     * user policies to a textfile, e.g. for configuring the access to the MDA dashboard
     * This function is a plain copy of the source from machines/download. 
     */
    public function actionExportMachinesTag($filename = 'machines.json') {
        Yii::log("actionExportMachinesTag: Starting export of machines tags to $filename", "info");
        $dataProvider = new CActiveDataProvider('Machines', [
            'pagination' => ['pageSize' => 1000],
        ]);
        $json = Machines::getMachineTags($dataProvider);
        file_put_contents($filename, json_encode($json));
        Yii::log("actionExportMachinesTag: Completed.", "info");
    }

    public function actionUploadIIoT() {
        Yii::log("actionUploadIIoT: Starting upload of user policies and machine tags to storage account gpdatastorage", "info");
        // generate the user policies and upload it
        $data = UserPolicies::generateUserPolicies();
        if (AzureService::uploadStorageAccount("gpdatastorage", "zuehlke/iiot/config/user-policies.dev.json", json_encode($data)))
            Yii::log("actionUploadIIoT: Upload of user policies successful", "info");

        // generte the machine tags and upload it
        $dataProvider = new CActiveDataProvider('Machines', [
                'pagination' => ['pageSize' => 1000],
            ]);
        $json = Machines::getMachineTags($dataProvider);
        if (AzureService::uploadStorageAccount("gpdatastorage", "zuehlke/iiot/config/machines.dev.json", json_encode($json)))
            Yii::log("actionUploadIIoT: Upload of machines tags successful", "info");
    }

    public function actionPasswordGenerator(int $number=1) {
        $this->printVersionInfo();
        echo "Password Generator\n";
        for ($i=0; $i<$number; $i++) {
            $salt = sprintf("thisgeasalt%d", time()*$i);
            echo substr(crypt(sha1($salt),"salt"), 2, 8)."\n";
        }
        echo "Generation finished";
        
    }

    /* This is a one-time code to create all missing tags for the database
     * This script is required to update the database once the new tags and approval 
     * procedure is introduced to give approval to existing data.
     * 
     * It goes through all projects and generates approval Tags on Doi2 if current
     * DoI is 3 or more and the Doi5 Tag, if the project's doi is already 5.
     */
    public function actionApprovalTagGenerator($confirm = false) {
        $this->printVersionInfo();
        if (!$confirm) {
            echo "Tag Generator: To prevent unintended use of this function, you must set the confirm flag to true in order to force execution\n";
            return;
        }

        // get all projects
        $projects = Projects::model()->findAll();
        // for each projects
        foreach ($projects as $p) {
            // we rely on the uniqueness validation rule to prevent dublicates
            if ($p->doi>2) {
                $tag = new ProjectsTags;
                $tag->projects_id = $p->id;
                $tag->tag = "DoI2 Approval";
                if (!$tag->save())
                    echo "Project $p->id has already a DoI2 tag\n";
            }
            if ($p->doi == 5) {
                $tag = new ProjectsTags;
                $tag->projects_id = $p->id;
                $tag->tag = "DoI5 Approval";
                if (!$tag->save())
                    echo "Project $p->id has already a DoI5 tag\n";
            }
        }

        echo "Tag Generation Completed.\n";
    }

    /* This functions executes a database and logfile dump to Azure Data Lake.
     * The current version of the function is experimental as the core upload function azsrv
     */
    public function actionDumpdatabase() {
        $this->printVersionInfo();

        echo "Dumping database.\n";
        $filename = 'protected/runtime/dbdump.'.time().'.sql';
        exec("c:/xampp/mysql/bin/mysqldump -u root pmproject > $filename");

        echo "Uploading backup to Azure Data Lake\n";
        $host = gethostname();
        AzService::uploadTest($filename, $host.'/database/');
        unlink($filename);

        echo "Uploading log file\n";
        AzService::uploadTest('protected/runtime/login.log', $host.'/logs/');
        AzService::uploadTest('protected/runtime/activity.log', $host.'/logs/');
        AzService::uploadTest('protected/runtime/application.log', $host.'/logs/');
        echo "Backup completed.\n";
    }

    /* This function is a low level database analyzer that provides statistics information on tables
     */
    public function actionDatabaseStatus() {
        $this->printVersionInfo();

        echo "Database and Project Statistics\n";
        $models = YtkUtil::getAllModel();
        echo "Number of Models: ".count($models)."\n";
        // manually remove those models which are not active records
        $models = array_diff($models, ["ContactForm", "LoginForm"]);
        foreach ($models as $model) {
            
            echo "$model Entry count: \t";
            echo $model::model()->countByAttributes([]);
            echo "\n";
        }

    }

    /* this function handles the request of internal communciation to provide all plant master data
     * to be shown in the GEA intranet
     */
    public function actionExportSite() {

        // these columns must be filled with data for usage in SharePoint Connect
        $columns = [
            'Title' => '',
            'Productionsite' => '',
            'Id' => '',
            'Address' => '',
            'Product Group(s)' => '',
            'SCP-MANAGER (L3)' => '',
            'PRODUCTION CONTROLLER' => '',
            'Address where' => '',
            'Locations: City' => '',
            'Country' => '',
            'Division' => '',
            'Locations: Country/Region' => '',
            'Locations: State' => '',
            'Region' => '',
            'Coordinates' => '',
            'Picture' => '',
            'Image location' => '',
            'Foundation Year' => '',
            'Total property (m²)' => '',
            'thereof Prod./Log. (m²)' => '',
            'Property owned' => '',
            'SCP-Employees (approx.)' => '',
            'ERP System' => '',
            'Location coordinates' => '',
        ];

        $plants = Plants::model()->findAll(Plants::filter("all", Plants::plant));
        $data = [array_combine(array_keys($columns), array_keys($columns))];
        foreach ($plants as $plant) {
            // skip dependent plants for now
            if ($plant->parent_plants_id != $plant->id)
                continue;
            $row = $columns;
            $row['Title'] = $plant->name;
            $row['Productionsite'] = '';
            $row['Id'] = $plant->L2ID;
            $row['Address'] = '';
            $row['Product Group(s)'] = '';
            $row['SCP-MANAGER (L3)'] =  PlantsContacts::model()->findAll('plants_id = :plantsId AND role LIKE :role ORDER BY role_leader DESC', [':plantsId' => $plant->id, ':role' => '%site controller%'])[0]['email'] ?? "";  // add plant contact
            $row['PRODUCTION CONTROLLER'] =  PlantsContacts::model()->findAll('plants_id = :plantsId AND role LIKE :role ORDER BY role_leader DESC', [':plantsId' => $plant->id, ':role' => '%site controller%'])[0]['email'] ?? "";// add plant contact
            $row['Address where'] = '';
            $row['Locations: City'] = $plant->city;
            $row['Country'] = $plant->country;
            $row['Division'] = $plant->divisionname;
            $row['Locations: Country/Region'] = '';
            $row['Locations: State'] = '';
            $row['Region'] = $plant->region;
            $row['Coordinates'] = "$plant->longitude / $plant->latitude";
            $row['Picture'] = '';
            $row['Image location'] = '';
            $row['Foundation Year'] = '';
            $row['Total property (m²)'] = PlantKpi::getKpiNewest(65, $plant->id)[0]->value ?? ""; // round(PlantKpi::getKpiAggregation($aggregator='sum', 65, $plant->id, 2019, 0), 1); // add KPI here 65
            $row['thereof Prod./Log. (m²)'] = '';
            $row['Property owned'] = '';        // add KPI here
            $row['SCP-Employees (approx.)'] = round(PlantKpi::getKpiAggregation($aggregator='sum', [17,18], $plant->id, 2020, 0), 1); // add KPI here 17+18
            $row['ERP System'] = ItTools::model()->findByAttributes(['plants_id' => $plant->id, 'category' => 'ERP'])->name ?? "";            // add KPI here
            $row['Location coordinates'] = '';

            // add the new data row to the dataset
            $data[] = $row;
        }
            
        // create the object for file generation
        $xlsx = SimpleXLSXGen::fromArray( $data ); //$books );
            
        // offer the file as a download
        if (!$xlsx->saveAs('export_sites_sharepoint.xlsx'))
            echo "Error while saving";
        echo "Thats all. Done";        
    }

    /**
     * This function walks through $table (with its respective model) and
     * $column (its attribute) and analyzed the content in terms of special 
     * characters. The function supports DevOps in finding critical data entries
     * that sliped through input filtering.
     */
    public function actionAnalyzeTable($table, $column) {
        $items = $table::model()->findAll();
        $char_list=[];

        $filters = [
            'default' => 'a-zA-Z0-9 ()%;:\-\+@.\/',
            'extended' => 'a-zA-Z0-9 ()%;:\-\+@.,&<>="*~\'\/\n\t\r',
        ];
        $filter = $filters['extended'];
        $valid_filter = '/['.$filter.']/';
        $invalid_filter = '/[^'.$filter.']/';

        $item_ids = [];
        foreach ($items as $item) {
            // purify
            $value = $item->$column;
            // delete all valid characters
            $rest = preg_replace($valid_filter, "", $value);
            // clean value from all invalid characters
            $value = preg_replace($invalid_filter, "", $value);
            
            // generate histogram of characters
            foreach (str_split($rest) as $c) {
                if (!isset($char_list[$c]))
                    $char_list[$c]=1;
                else
                    $char_list[$c]+=1;
            }

            // analyze how many records are effected
            if ($item->$column != $value) {
                $item_ids[] = $item->getPrimaryKey();
            }
            // print remainder
            // echo "$item->id: Cleaned '$rest'\n";
            
            // baseline for fixing errors in the db table
            // however, fixing special chars in a simple column does not work
            // if other columns are also subject to errors, as saving is not execute
            // as long the another column does not match the rules
            if (true) {
                $item->$column = $rest;
                if (!$item->validate()) {
                    echo "Item ".$item->getPrimaryKey()." was not fixed by regex replacement in $column\n";
                    print_r(json_encode($item->getErrors()));
                    echo "\n";
                }
            }
        }
        foreach ($char_list as $k => $c) { 
            if ($k!="")
                echo "Ord: ".ord($k)." , ".dechex(ord($k)).", Multi-Byte-Ord: ".mb_ord($k,"utf-8");
            echo " HTML:".CHtml::encode($k).": ($c) | ";
            echo "\n";
        }
        echo "Records (id/primary keys) in table $table which failed model-based validation:\n";
        echo implode(", ",$item_ids); echo " (".count($item_ids)."/".count($items).") items";
    }

    /**
     * Analyze the login statistics based on the logfile
     * The function compute monthly statistics on usage for reporting.
     * @param $year the year to be analyzed, defaults to current year
     * @param $month the number of the month to be analyzed, defaults to full year (all 12 month)
     * @param $logfilename allows to customize the logfile to be analyzed, defaults to the current logfile of the project
     * @param $verbose if set more output will be generated
     * @param list_users: if set, prints a list of all user accounts that logined in per month
     */
    function actionAnalyzeLogin($year=0, $month=0, $logfilename = 'protected/runtime/login.log', $verbose = false, $list_users = false) {

        $this->printVersionInfo();
        echo "Logfile Analyzer - Statistics\n";
        if ($month == 0) { // only one month mode 
             $start_month = 1; 
             $end_month = 12; 
        } else { 
            $start_month = $month; 
            $end_month = $month; 
        }
        if ($year == 0)
            $year = date("Y");
        // loop through the period to be analzed
        for ($month=$start_month; $month<=$end_month; $month++) {

            // SELECT THE TIME RANGE TO ANALYZE
            $start = strtotime("$year/".$month."/01"); 
            $end = strtotime("$year/".($month+1)."/01");

            // init and compute
            $login_cnt = 0;
            $users = [];

            // process the datafile
            $protocol = file_get_contents($logfilename);
            $lines = explode("\n", $protocol);

            // loog through all lines
            foreach ($lines as $line) {
                // tokenize the data lines
                $tokens = explode(" ", $line);
                // skip empty lines
                if (count($tokens)==0)
                    continue;
                // skip known lines without meaning for analysis
                if ($tokens[0] === "in")
                    continue;
                
                // first filed is a data
                $timestamp = strtotime($tokens[0]);
                // only process dates in desired range
                if ($timestamp < $start || $timestamp > $end )
                    continue;
                
                if ($verbose)
                    echo "Time ($tokens[0]) ".date("Y-m-d", $timestamp)."\n";
                
                // lookup successful login
                if (in_array('successful', $tokens))
                    $login_cnt++;
                else
                    continue;

                // register and count login attempts per user
                $user = $tokens[count($tokens)-1];
                if (array_key_exists($user, $users))
                    $users[$user]++;
                else
                    $users[$user]=1;
            }

            // print results
            echo "-----------------------------\n";
            echo "Time:            $year / $month\n";
            echo "Number of logins: $login_cnt\n";
            echo "Number of Users:  ".count($users)."\n";
            if ($list_users)
                echo "Users:            ".implode(", ",array_keys($users))."\n";
        }    
    }

    /**
     * This service generates a simple excel table listing
     * plant contacts over plants
     */
    public function actionExportContact($filename='contacts.xlsx') {
        $plants = Plants::model()->findAll(Plants::filter("all", Plants::plant));
        $data = [];
        foreach ($plants as $plant) {
            $line = [];
            $line['plant']=$plant->name;
            $line['division']=$plant->divisionname;
            // fill empty defaults into the table
            $line['sitemanager']='N/A';
            $line['productionmanager']='N/A';            
            $line['leanmanager']='N/A';  
            foreach ($plant->contacts as $c) {
                // populdate with the data we have
                if ($c->role == '["site manager"]')
                    $line['sitemanager']=$c->email;
                if ($c->role == '["site production manager"]')
                    $line['productionmanager']=$c->email;
                if ($c->role == '["site lean manager"]')
                    $line['leanmanager']=$c->email;
            }
            $data[] = $line;
        }
        $xlsx = SimpleXLSXGen::fromArray( $data );
                
        // offer the file as a download>
        if (!$xlsx->saveAs($filename))
            echo "Error while saving $filename";
    }

    /**
     * Dumps the machine list for each active plant into a separated file
     * 
     */
    public function actionMachinesByPlant() {
        $cnt = 0;
        $plants = Plants::model()->findAll(Plants::filter("all", Plants::plant));
        foreach ($plants as $plant) {
            // export transform into excel
            $ex = new YtkExport();
            $ex->fileformat = 'xlsx';
            $ex->dataProvider = new CActiveDataProvider('Machines', [
                'pagination' => array('pageSize' => 500),
                'criteria' => array(
                    'condition' => "plant_id=$plant->id",       // add/modify other filters here if requires, e.g. on years, plants, etc.
                ),
            ]);

            $data = $ex->dataProvider->getData();
            echo "Plant $plant->name has ".count($data)." machines\n";

            // if list is empty, skip
            if (count($data) == 0) {
                continue;
            }
            $cnt += count($data);
            
            $items = $ex->transformArray();
                
            // create the object for file generation
            $xlsx = SimpleXLSXGen::fromArray( $items );
                
            // save as PLANT_machines.xlsx to disk
            if (!$xlsx->saveAs($plant->name."_machines.xlsx"))
                echo "Error while saving for plant $plant->name\n";

        }
        echo "Exportet totally $cnt machines\n";
    }

    /**
     * Create a file with all email adresses from the database; this file can be used amongst others for
     * mailing lists but also on the Azure Cloud to check if all the users still exist within GEA's Azure AD
     */
    public function actionGetUserEmails() {
        $users = User::model()->findAll();
        echo "Found ".count($users)." user in database\n";
        file_put_contents("users.txt", implode(" ",
            array_column($users, "email"))
        );
    }

}
?>