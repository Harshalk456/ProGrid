<?php

/**
 * GprLoader is a collection of helper functions for loading, parsing, and transforming
 * GPR source data provided as Excel or JSON data to ProGrids KPI data structure. 
 * The main services include
 * - loading and parsing of the source Excel file (as dumped from the respecitve sharePoint list)
 * - loading of cashed JSON structure
 * - computing GPR complient KPIs (mainly in a pivot style schema)
 * - mapping GPR KPIs to ProGrid KPI and writing to PlantKpi model
 * 
 * We have tuples of information for each KPI distributed in the code. Every additional KPI to be 
 * extracted must therefore implement the following
 * - the GPR name, e.g. "KFPHe_Book" in parse() function
 * - implicit in code, is how the parameter is extracted from source, in GPR is might be required that another
 *   column has a certain value, e.g. "VType" or "LayerStufe". Such condition must be tackeld in parse()
 * - direct and indirect areas may have different values in the column DirIndir (dir for e.g. manufacutring, 
 *   indir for supply chain)
 * - its related ProGrid KPI-id, e.g. 139 in writeKpi() function
 * - optionally, a mapping function transforming the value from GPR to ProGrid. By default values are just 
 *   write-through but one can pass a callbackto updateKpi() to transform the value float->float
 * 
 * The current implementation requires explicit lists for each KPI to store its values and
 * the implementation of parse() handles only a single year at once.
 * 
 * Overview of implemented KPIs
 * Booked hours:             GPR: 'KFPHe_Book', ProGrid-ID=139, level 4, VType: Actual
 * Budgeted hours:           GPR: 'KFPHe_Book', ProGrid-ID=138, level 4, VType: Budget
 * direct FTE:               GPR: 'KFGDe_FTEs', ProGrid-ID=17,  level 4, VType: Actual
 * direct FTE:               GPR: 'KFGDe_FTEs', ProGrid-ID=18,  level 4, VType: Actual   REMARK: Same GPR name but differnt settings in column "DirIndir"
 * CCC Budget                GPR: 'KFPHe_CCCo', ProGrid-ID=207, level 4, VType: Budget
 * Cost Center Costs:        GPR: 'KFPCe_CCCo', ProGrid-ID=134, level 4, VType: Actual   REMARK: Costs in Local Currency (!)
 * Cost Center Costs EUR:    GPR: 'KFPCe_CCCo', ProGrid-ID=208, level 4, VType: Actual   Same as Cost Center Cost but after conversion to Euro
 * Warrenty cost :           GPR: 'KFQHe_WarC', ProGrid-ID=152, level 2, VType: Actual
 * Quality cost:             GPR: 'KFQHe_Qual', ProGrid-ID=153, level 2, VType: Actual
 * Contingent_FTE            GPR: 'KFGDe_CoWs', ProGrid-ID=99,  level 4, VType: Actual
 * Inventory:                GPR: 'KFQHe_Inve', ProGrid-ID=154, level 2, VType: Actual   REMARK: Not clear yet: in GPR report the last inventory value is reported rather than average; we compute average here
 * Inventory WIP             GPR: 'KFQHe_WIP' , ProGrid-ID=155, level 2, VType: Actual   REMARK: Not clear yet: in GPR report the last inventory value is reported rather than average
 * Units produced            GPR: 'KFPOe_Prod'  ProGrid-ID=156, level 2, VType: Actual
 * Units on Time             GPR: 'KFPOe_Time'  ProGrid-ID=157, level 2, VType: Actual
 * Sick Leave hours          GPR: 'KFAHe_Sick', ProGrid-ID=179, level 4, VType: action, 
 * Sick Leave percent        GPR: 'KFAHc_SicP', ProGrid-ID=180, level 4, VType: ActTotYY     REMARK: type ActTotYY means we read the computed values; sourecs value are available under VType=actual but requires more treatment
 * Hours per Shift           GPR: 'KFGDe_HpSh', ProGrid-ID=181, level 4, VType: ActTotYY     REMARK: type ActTotYY means we read the computed values; sourecs value are available under VType=actual but requires more treatment
 * Workingdasys per year     GPR: 'KFGDe_Days', ProGrid-ID=182, level 4, VType: ActTotYY     REMARK: type ActTotYY means we read the computed values; sourecs value are available under VType=actual but requires more treatment
 * Theoretical attendance    GPR: 'KFAHc_ThAt', ProGrid-ID=183, level 4, VType: ActTotYY     REMARK: type ActTotYY means we read the computed values; sourecs value are available under VType=actual but requires more treatment
 * Order Intake              CORE:'CBI_OI',     ProGrid-ID=185, level 2, VType: Actual       
 * Order Backlog             CORE:'CBI_OB',     ProGrid-ID=186, level 2, VType: Actual       REMARK: the table in CORE seems to have a different name KF1_OoH (and KF1_OoH_cy). **TO BE VALIDATED**
 * Finished Goods            CORE:'KF3_FinGoods'ProGrid-ID=187, level 2, VType: actual 
 * Cost Goods Sold bf. Res   CORE:'KF3KF3_CoGS_bf_r_FinGoods'ProGrid-ID=188, level 2, VType: actual 
 * Flexibility               GPR: 'KFAHc_FlxP', ProGrid-ID=189, level 4, VType: ActTotYY     REMARK: type ActTotYY means we read the computed values; source value are available under VType=actual but requires more treatment. Formula: (Boro+Over+Hire+Outs)/(Attend_h + Outs)
 * Performance               GPR: 'KFPCe_Perf', ProGrid-ID=190, level 2, VType: Actual     
 * Lost days accidents       GPR: 'KFQHe_LDAc', ProGrid-ID=192, level 2, VType: Actual
 * Vacation                  GPR: 'KFAHe_Vaca', ProGrid-ID=202, level 4, VType: Actual
 * shifted oth. departments  GPR: 'KFAHe_Boro', ProGrid-ID=203, level 4, VType: Actual
 * overtime                  GPR: 'KFAHe_Over', ProGrid-ID=204, level 4, VType: Actual
 * hired personal            GPR: 'KFAHe_Hire', ProGrid-ID=205, level 4, VType: Actual
 * outsourced hours          GPR: 'KFPHe_Outs', ProGrid-ID=206, level 4, VType: Actual
 * maximum hours             GPR: 'KFPHe_Maxi', ProGrid-ID=209, level 4, VType: ActTotYY    REMARK: type ActTotYY means we read the computed values; sourecs value are available under VType=actual but requires more treatment
 * 
 * Computed KPI
 * Utilization vs. budgeted hours [%]. GPR KFPHc_UvP  , ProGrid-ID=140, level 4, VType: N/A Computed from ID 139,138
 * hourlyRate: cost Center cost per booked hours, ProGrid=137, level 4, computed from 139 and CCC (208)
 * Cust. Delivery. Perf.     GPR: 'KFPOc_CDPP'  ProGrid-ID=158,  computed
 * Attendence Hours          GPR: 'attend_h',   ProGrid-ID=191, computed level 4, VType: x
 *
 * Planned KPIs
 
 * Revised/Drops KPIs: This following KPI was extracted in an earlier version but now we compute this KPI in our PlantKPiServer class from source
 * Efficency of attendence   GPR: 'KFAHc_Effi', ProGrid-ID=184, level 4, VType: ActTotYY     REMARK: type ActTotYY means we read the computed values; sourecs value are available under VType=actual but requires more treatment
 * KFAHc_Effi cannot be read from monthly values as aggregation is not possible solely on the monthly numbers
 */

class GprLoader {
    // internal structure of data after loading, matrix is a nested array of key-value pairs
    // where the keys are the header of the GPR source data
    public $matrix = [];

    // To limit memory consumption of the program, we limit the number of lines parsed from GPR
    public $maxElements = 50000;

    // @TODO we need a better structure for buffering the computed KPI; now we do it as standard member functions
    // this does not scale well as the number of KPIs grow; however, someKPI need special treatment, so it is
    // not yet clear if there is a procedure that matches all KPIs

    public $budgetedHours;      // key value store for budgeted hours, key: L2ID of plant, value the ours
    public $bookedHours;        
    public $difte;
    public $indifte;
    public $diftetemp;
    public $costCenterCost;
    public $costCenterCostEur;
    public $costCenterCostBudget;
    public $WarrentyCost;
    public $QualityCost;
    public $inventory;
    public $wip;
    public $unitsProduced;
    public $unitsOntime;
    public $sickLeave;
    public $hoursPerShift;
    public $yearlyWorkingDays;
    public $theoAttendence;
    public $orderIntake;
    public $orderBacklog;
    public $finishedGoods;
    public $cogsbfr;
    public $flexibility;
    public $performance;
    public $lostDaysAccidents;
    public $vacation;
    public $shiftedDepartments;
    public $overtime;
    public $hiredPersonal;
    public $outsourced;
    public $maximumHours;

    // computed KPIs
    public $utilization;
    public $hourlyRate;
    public $customDeliveryPerf;
    public $sickLeavePerc;
    public $attendHours;

    // internal counter
    public $problemPlants = [];

    // map all string names from GPR source data on LayerStufe 4, which are not computed from other KPI
    private $allLevel4GprKf = [
        'KFGDe_HpSh' => 181,
        'KFGDe_FTEs' => 17, // we might want to further distinguish between directs and indirects based in column DirIndir
        'KFGDe_FTHR' => -1,
        'KFGDe_Days' => 182,
        'KFGDe_CoWs' => 99, // we might want to further distinguish between directs and indirects based in column DirIndir
        'KFAHe_Vaca' => -1,
        'KFAHe_Sick' => 179,
        'KFAHe_Boro' => -1,
        'KFAHe_Over' => -1,
        'KFAHe_Hire' => -1,
        'KFPHe_Book' => 139, // also mapped to 138 for budgeted attribute
        'KFPHe_PrPl' => -1,
        'KFPHe_PrPl_1' => -1,
        'KFPHe_PrPl_2' => -1,
        'KFPHe_PrPl_3' => -1,
        'KFPHe_PrPl_4' => -1,
        'KFPHe_PrPl_5' => -1,
        'KFPHe_PrPl_6' => -1,
        'KFPHe_Plan_1' => -1,
        'KFPHe_Plan_2' => -1,
        'KFPHe_Plan_3' => -1,
        'KFPHe_Plan_4' => -1,
        'KFPHe_Plan_5' => -1,
        'KFPHe_Plan_6' => -1,
        'KFPHe_Maxi' => -1,
        'KFPHe_Outs' => -1,
        'KFPCe_CCCo' => 134,
        'KFPCe_HrAp' => -1,
        'KFPCe_HrAv' => -1,
        'KFPCe_CoAb' => -1,
        'KFQHe_Inve' => 154,
        'KFQHe_WIP' => 155,
        'KFAHc_ThAt' => 183,
        'KFAHc_Effi' => -1,
        'KFPCe_Perf' => 190,
        'KFPHe_Maxi' => 209,
    ];
    private $allLevel2GprFf = [
        'KFPOe_Prod' => 156,
        'KFPOe_Time' => 157,
        'KFPOc_CDPP' => 158,
    ];
    private $allLevel2Core = [
        'CB_OI' => 185,
    ];


    /** Initialize internal storage for KPI aggregation
     */
    public function resetLists() {
        $this->budgetedHours = [];      
        $this->bookedHours = [];        
        $this->difte = [];
        $this->indifte = [];
        $this->diftetemp = [];
        $this->costCenterCost = [];
        $this->costCenterCostEur = [];
        $this->costCenterCostBudget = [];
        $this->WarrentyCost = [];
        $this->QualityCost = [];
        $this->inventory = [];
        $this->wip = [];
        $this->utilization = [];
        $this->hourlyRate = [];
        $this->unitsProduced = [];
        $this->unitsOntime = [];
        $this->customDeliveryPerf = [];
        $this->sickLeave = [];
        $this->sickLeavePerc = [];
        $this->orderIntake = [];
        $this->orderBacklog = [];
        $this->finishedGoods = [];
        $this->cogsbfr = [];
        $this->flexibility = [];
        $this->performance = [];
        $this->lostDaysAccidents = [];
        $this->vacation = [];
        $this->shiftedDepartments = [];
        $this->overtime = [];
        $this->hiredPersonal = [];
        $this->outsourced = [];

        $this->hoursPerShift = [];
        $this->yearlyWorkingDays = [];
        $this->theoAttendence = [];
        $this->attendHours = [];
        $this->maximumHours = [];
    }


    /** open datafile $filename in Excel XLSX format and read its full content into the classes data buffer
     *  @param $filename path, name, and extensions of the file to open
     *  @return true, if parsing was successful.
     */
    public function loadXlsxGpr($filename) : bool {
        if ($xlsx = SimpleXLSX::parse($filename) ) {
        
            $header = [];
            foreach ($xlsx->rows() as $id => $r)
            {
                // load the file header
                if ($id == 0) {
                    $header = $r;
                    continue;
                }
                $line = array_combine($header, $r);
                $line['sourceType'] = 'GPR'; // this is not needed for GPR lets us uniquely identify records from CORE afterwards
                $this->matrix[] = $line;
                // limite the size of the data
                if ($id > $this->maxElements)
                    break;
            }
            return true;            
        } else {
            echo SimpleXLSX::parseError();
            echo "ERROR";
            return false;
        }
    }

    /** open datafile $filename in Excel XLSX format and read its full content into the classes data buffer
     *  This function is specialized on read the data from GEA's "CORE" system (which is a name of a datasystem)
     *  
     *  @param $filename path, name, and extensions of the file to open
     *  @return true, if parsing was successful.
     */
    public function loadXlsxCORE($filename) : bool {
        if ($xlsx = SimpleXLSX::parse($filename) ) {
        
            $header = [];
            // load the spreadsheet with the name 'core_dump'
            $sheetindex = array_search('core_dump', $xlsx->sheetNames());
            if ($sheetindex != false)
                $sheetindex = 0;
            foreach ($xlsx->rows($sheetindex) as $id => $r)
            {
                // load the file header
                if ($id == 0) {
                    $header = $r;
                    print_r($header);
                    // we need to modify the CORE headers to conform with the GPR headers; replace "Fiscal year" by "Year"
                    $pos = array_search('Fiscal year', $r);
                    echo $pos;
                    if ($pos != false)
                        $header[$pos] = 'Year';
                    continue;
                }
                // we need to add the column "LayerStufe" which is implicitly always 2 for CORE data
                $line = array_combine($header, $r);
                $line['LayerStufe'] = 2;
                $line['sourceType'] = 'CORE';   // this is needed for CORE to process CORE daat different than GPR data
                $this->matrix[] = $line;
                // limite the size of the data
                if ($id > $this->maxElements)
                    break;
            }
            return true;            
        } else {
            echo SimpleXLSX::parseError();
            echo "ERROR";
            return false;
        }
    }

    /** save the current data matrix in json syntax to a textfile
     *  Once data is parsed properly into memory, loading/saving
     *  JSON is much faster than the excel parser.
     */
    public function saveJsonGpr($filename) {
        if (is_array($this->matrix))
            file_put_contents($filename, json_encode($this->matrix));
    }

    public function savePhpGpr($filename) {
        if (is_array($this->matrix)) {
            // export the data strucutre in matrix a php data file
            $php_dump = "<?php return ".var_export($matrix,true).";";
            file_put_contents($filename, $php_dump);            
        }
    }

    /** loads a GPR or CORE reports from JSON. This data format is mainly used, if  
     * 
     */
    public function loadJsonGpr($filename) : bool {
        try {
            $raw = file_get_contents($filename);
            $this->matrix = json_decode($raw, true);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /** loads a GPR or CORE reports from PHP source.
     *  The php source must contain a statement that returns the data as nested array
     *  (as generted in the savePhpGpr)
     */
    public function loadPhpGpr($filename) : bool {
        try {
            $this->matrix = include($filename);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /** helper function for extracting a certain KPI from a column. 
     *  Mathematically speaking, the selected value is added (aggregated).
     *  @param table, the key value pair to write to
     *  @param data, the row of the data matrix to read from
     *  @param L2ID, the plant identifier (GPR master data) to map the result to
     *  @param kpi_name, the GPR KPI name (i.e. the name of the column to read from)
     *  @param applyCurrencyConversion, if set to true, the exchange rate is looked up for year/month from local currency to Euro
     */    
    function extractionHelper(&$table, $data, string $L2ID, string $kpi_name, $applyCurrencyConversion=false) {
        // test if required plant entry in table already exists; if not we create
        // a new entry for plant
        if (!array_key_exists($L2ID, $table))
            $table[$L2ID] = 0;
        // check, if this KPI exists in $data before reading it
        if (isset($data[$kpi_name])) {
            // by default the value is simply aggregated
            if (!$applyCurrencyConversion)
                $table[$L2ID] += (float)$data[$kpi_name];
            else {
                // with active currency conversion we need to lookup exchange rates on monthly values
                // get month and year
                $year = (int)$data['Year'];
                $month = (int)substr($data['Title'], 5, 2);
                // get currency
                $curr = $data['Curr'];
                // lookup exchange rate
                $exRate = ExchangeRates::model()->findByAttributes(['year' => $year, 'month' => $month, 'VType' => $data['VType'], 'CurrCode' => $curr]);

                if (isset($exRate)) {
                    // transform value before aggregation
                    $table[$L2ID] += (float)$data[$kpi_name] * $exRate->AGGM;
                }
                else {
                    echo "No ExRate for $L2ID $kpi_name $year $month $curr\n";
                    echo ".";
                }
            }
        }
    }

    /** helper function for series data where only the last entry is relevant 
     *  Mathematically speaking, the values are aggreated for each month as 
     *  eventually only specific (e.g. last value) is important
     *  @param table, the key value pair to write to; the sequence version stores an array as value with one entry for every month
     *  @param data, the row of the data matrix to read from
     *  @param L2ID, the plant identifier (GPR master data) to map the result to
     *  @param kpi_name, the GPR KPI name (i.e. the name of the column to read from)
     *  @param applyCurrencyConversion, if set to true, the exchange rate is looked up for year/month from local currency to Euro
     */    
    function extractionHelperSeries(&$table, $data, string $L2ID, string $kpi_name, $applyCurrencyConversion=false) {
        // check, if this KPI exists in $data before reading it
        if (isset($data[$kpi_name])) {
            // test if required plant entry in table already exists; if not we create
            // a new entry for plant
            if (!array_key_exists($L2ID, $table))
                $table[$L2ID] = [];            // get month and year
            $year = (int)$data['Year'];
            $month = (int)substr($data['Title'], 5, 2);
            // aggregate for each month 
            if (!$applyCurrencyConversion)
                $table[$L2ID][$month] = ($table[$L2ID][$month] ?? 0) + (float)$data[$kpi_name];
            else {
                // with active currency conversion we need to lookup exchange rates on monthly values
                // get currency
                $curr = $data['Curr'];
                // lookup exchange rate
                $exRate = ExchangeRates::model()->findByAttributes(['year' => $year, 'month' => $month, 'VType' => $data['VType'], 'CurrCode' => $curr]);

                if (isset($exRate)) {
                    // transform value before aggregation
                    $table[$L2ID][$month] = ($table[$L2ID][$month] ?? 0) + (float)$data[$kpi_name] * $exRate->AGGM;
                }
                else {
                    echo "No ExRate for $L2ID $kpi_name $year $month $curr\n";
                    echo ".";
                }
            }
        }
    }


    /** The parse function implements the input mapping from GPR file, therefore, the name tokens
     *  used in GPR are used to identify the columns
     */
    public function parse(int $year) {
        // walk through all lines of the data structure to extrac the data
        foreach ($this->matrix as $id => $data) {
            // skip all entries that do not match our schema; careful: year is a string in the source table
            if ($data['Year'] !== "$year")
                continue;

            // get the plant identification code; skip lines without identifiable plant
            $L2ID = $data['L2ID'];
            if ($L2ID == null) {
                // echo "Skipping row, no L2ID found".PHP_EOL;
                continue;
            }

            // we process data from CORE AND GPR separately. The structure looks similar but they reflect different data structure
            if (isset($data['sourceType']) && $data['sourceType']=="CORE") {
                // most data that we want to read, relates to the data from month=12
                if ((int)$data['Posting period'] == 12) {
                    // CORE data parser; in CORE file format, all data is LayerStufe2
                    if ($data['VType'] === "Actual") {
                        $this->extractionHelper($this->orderIntake, $data, $L2ID, 'KF1_OI');    // in core different column name compared to GPR-KPI definition
                        $this->extractionHelper($this->orderBacklog, $data, $L2ID, 'KF1_OoH');  // in core different column name compared to GPR-KPI definition
                        $this->extractionHelper($this->finishedGoods, $data, $L2ID, 'KF3_FinGoods');
                        $this->extractionHelper($this->cogsbfr, $data, $L2ID, 'KF5_CoGS bf# r');
                    }
                }
            } else { // GPR data parser
                // process all items of layer 2 items
                if ((int)$data['LayerStufe'] == 2) {
                    if ($data['VType'] === "Actual") {
                        // get booked hours
                        $this->extractionHelper($this->WarrentyCost, $data, $L2ID, 'KFQHe_WarC', true);       // CHECK THIS FOR Currency conversion?
                        $this->extractionHelper($this->QualityCost, $data, $L2ID, 'KFQHe_Qual', true);   
                        // get inventory and WIP; we use the "series" loader, as data needs different treatment
                        $this->extractionHelperSeries($this->inventory, $data, $L2ID, 'KFQHe_Inve', true);
                        $this->extractionHelperSeries($this->wip, $data, $L2ID, 'KFQHe_WIP', true);
                        // get the production figures
                        $this->extractionHelper($this->unitsProduced, $data, $L2ID, 'KFPOe_Prod');
                        $this->extractionHelper($this->unitsOntime, $data, $L2ID, 'KFPOe_Time');
                        // determine performance value
                        $this->extractionHelper($this->performance, $data, $L2ID, 'KFPCe_Perf', true);
                        // determine lost days accidents
                        $this->extractionHelper($this->lostDaysAccidents, $data, $L2ID, 'KFQHe_LDAc');
                    }
                }

                // behind this, we only work with layer 4 items; careful: must cast this column to int before using
                if ((int)$data['LayerStufe'] == 4) {
                    if ($data['VType'] === "Actual") {
                        // get booked hours
                        $this->extractionHelper($this->bookedHours, $data, $L2ID, 'KFPHe_Book');
                        // get the diret and indiret FTE
                        if ($data['DirIndir'] == 'Dir')
                            $this->extractionHelper($this->difte, $data, $L2ID, 'KFGDe_FTEs');
                        else
                            $this->extractionHelper($this->indifte, $data, $L2ID, 'KFGDe_FTEs');
                        $this->extractionHelper($this->diftetemp, $data, $L2ID, 'KFGDe_CoWs');
                        // get Cost Center Costs
                        $this->extractionHelper($this->costCenterCost, $data, $L2ID, 'KFPCe_CCCo');
                        $this->extractionHelper($this->costCenterCostEur, $data, $L2ID, 'KFPCe_CCCo', true);
                        // get Sick Leave hours
                        $this->extractionHelper($this->sickLeave, $data, $L2ID, 'KFAHe_Sick');

                        // compute attendence hours. The following lines aggregate attendence hours from totally six columns
                        $this->extractionHelper($this->vacation, $data, $L2ID, 'KFAHe_Vaca');
                        $this->extractionHelper($this->shiftedDepartments, $data, $L2ID, 'KFAHe_Boro');
                        $this->extractionHelper($this->overtime, $data, $L2ID, 'KFAHe_Over');
                        $this->extractionHelper($this->hiredPersonal, $data, $L2ID, 'KFAHe_Hire');
                        $this->extractionHelper($this->outsourced, $data, $L2ID, 'KFPHe_Outs');
                    }
                    if ($data['VType'] === "Budget") {
                        // get budgeted hours
                        $this->extractionHelper($this->budgetedHours, $data, $L2ID, 'KFPHe_Book');
                        // get the budget for the cost center
                        $this->extractionHelper($this->costCenterCostBudget, $data, $L2ID, 'KFPCe_CCCo', true);
                    }
                    // for some KPIs we read the ActTotYY values which reflect computed values (where Computation is done in GPR source)
                    if ($data['VType'] === "ActTotYY") {
                        // get computed Sick Leave in percent
                        $this->extractionHelper($this->sickLeavePerc, $data, $L2ID, 'KFAHc_SicP');
                        // get plant wide hours per shift
                        $this->extractionHelper($this->hoursPerShift, $data, $L2ID, 'KFGDe_HpSh');
                        // get working days per year
                        $this->extractionHelper($this->yearlyWorkingDays, $data, $L2ID, 'KFGDe_Days');
                        // get computed theoretical attendence (computation from GPR)
                        $this->extractionHelper($this->theoAttendence, $data, $L2ID, 'KFAHc_ThAt');
                        // get computed maximum hours (computation from GPR)
                        $this->extractionHelper($this->maximumHours, $data, $L2ID, 'KFPHe_Maxi');
                        // get flexibity (computation from GPR)
                        $this->extractionHelper($this->flexibility, $data, $L2ID, 'KFAHc_FlxP');
                    }
                }
            } // END GPR Parser
        }
    }

    /**
     * ComputeKpi is the core function that compute KPI from other KPI, e.g. as ratio or sum of two 
     * other values.
     * The actual computation is simple, however, dealing with special conditions can cause problems.
     * Mathematically, the input data of such computations are array of values and the computations
     * is done element wise. One condition relates to deal with messing data in the operands. Another
     * challange relates to dealing with a formal definition of such computation schema, such that
     * the formula can be stored in a database itself.
     * The first generation of this scheme makes explicit computations based on available arrays
     */
    public function computeKpi() {
        // compute utilization: booked / budgeted hours
        foreach ($this->budgetedHours as $l2id => $budgetedHours)
        {
            if (key_exists($l2id, $this->bookedHours) && $budgetedHours != 0.0)
                $this->utilization[$l2id] = $this->bookedHours[$l2id] / $budgetedHours;
        }
        // compute hourly rates (in Euro)
        foreach ($this->bookedHours as $l2id => $bookedHours)
        {
            if (key_exists($l2id, $this->costCenterCostEur) && $bookedHours != 0.0)
                $this->hourlyRate[$l2id] = $this->costCenterCostEur[$l2id] / $bookedHours;
        }
        // compute delivery performance
        foreach ($this->unitsProduced as $l2id => $unitsProduced)
        {
            if (key_exists($l2id, $this->unitsOntime) && $unitsProduced != 0.0)
                $this->customDeliveryPerf[$l2id] = $this->unitsOntime[$l2id] / $unitsProduced;
        }
    }


    /** use a key value table mapping L2ID to kpi-values to write such data into the PlantKpi table
     *  @param table [array] the key-value map to read from
     *  @param $kpi_id progrids KPI-id to write to
     *  @param $year the year the values relate to
     *  @param $month the month of the KPI, 0 for 
     *  @param transformator is a callback function taking a single parameter and returns a value
     *         that is call for each KPI-value before writing it to the database. can be a lambda, 
     *         plain function, or class method
     *  @return number of problems occured while writing
     */
    private function updateKpi($table, $kpi_id, $year, $month=0, $transformator=null) : int {
        $problems = 0;
        foreach ($table as $id => $bh) {
            // look up the L2ID 
            $plant = Plants::model()->findByAttributes(['L2ID' => $id]);
            if (!$plant) {
                Yii::log("GPRLoader: Cannot find L2ID=$id in Plants for KPI-id $kpi_id year/month $year/$month",'error');
                $this->problemPlants[$id] = ($this->problemPlants[$id] ?? 0) + 1;
                $problems++;
                continue;
            }
            // try to load an existing entry before creating a new one
            $item = PlantKpi::model()->findByAttributes(['year' => $year, 'kpi_id' => $kpi_id, 
                'plants_id' => $plant->id, 'month' => $month]) ?? new PlantKpi;
            $item->kpi_id = $kpi_id;

            // is transformator method a class method?
            if ($transformator && method_exists($this, $transformator)) 
            {
                $item->value = $this->{$transformator}($bh);
            } // is $tranformatotr a plain callback function
            else if ($transformator && is_callable($transformator))
                $item->value = $transformator($bh);
            else
                $item->value = $bh;
            $item->plants_id = $plant->id;
            $item->year = $year;
            $item->month = $month;
            if (!$item->save()) {
                $this->problemPlants[$id] = ($this->problemPlants[$id] ?? 0) + 1;
                $problems++;
            }
        }
        return $problems;      
    }
    
    private static function monthAverage ($v) { 
        return $v/12.0;
    }
    private static function toPercent($v) { 
        return $v*100.0;
    }
    // this transformator expects $v to be an array and returns the entry with the highest key (e.g. the last month)
    private static function lastItem($v) { 
        return $v[max(array_keys($v))];
    }

    // the writing engine that write KPI into the database in table PlantKpi
    public function writeKpi($year) {
        // this local configuration shall be merge with a class wide processesing configuration
        // label... text to be printed on the screen
        // list... the name of the class array member that shall be processes
        // kpi... the kpi to which the data shall be mapped
        // transform ... optional parameter, a callback function to apply a number transformation to the KPI before writing it to the database
        $config = [
            ['label' => "booked_hours:   ", "list" => "bookedHours", "kpi" => 139], 
            ['label' => "budgeted_hours: ", "list" => "budgetedHours", "kpi" => 138], 
            ['label' => "difte:          ", "list" => "difte", "kpi" => 17, "transform" => "monthAverage"], 
            ['label' => "indifte:        ", "list" => "indifte", "kpi" => 18, "transform" => "monthAverage"], 
            ['label' => "diftetemp       ", "list" => "diftetemp", "kpi" => 99, "transform" => "monthAverage"], 
            ['label' => "costCenterCost: ", "list" => "costCenterCost", "kpi" => 134], 
            ['label' => "CCC Eur:        ", "list" => "costCenterCostEur", "kpi" => 208], 
            ['label' => "ccc Budget:     ", "list" => "costCenterCostBudget", "kpi" => 207], 
            ['label' => "warrenty Cost:  ", "list" => "WarrentyCost", "kpi" => 152], 
            ['label' => "quality Cost:   ", "list" => "QualityCost", "kpi" => 153], 
            ['label' => "inventory:      ", "list" => "inventory", "kpi" => 154, "transform" => "lastItem"], 
            ['label' => "wip:            ", "list" => "wip", "kpi" => 155, "transform" => "lastItem"], 
            ['label' => "utilization:    ", "list" => "utilization", "kpi" => 140, "transform" => "toPercent"],
            ['label' => "sick leave hours", "list" => "sickLeave", "kpi" => 179],     // convert to percent?
            ['label' => "hours rate:     ", "list" => "hourlyRate", "kpi" => 137], 
            ['label' => "Units Produced  ", "list" => "unitsProduced", "kpi" => 156], 
            ['label' => "Units on Time   ", "list" => "unitsOntime", "kpi" => 157], 
            ['label' => "Delivery Perf.  ", "list" => "customDeliveryPerf", "kpi" => 158, "transform" => "toPercent"], 
            ['label' => "sick leave perc ", "list" => "sickLeavePerc", "kpi" => 180], 
            ['label' => "Hours per Shift ", "list" => "hoursPerShift", "kpi" => 181], 
            ['label' => "Days per year   ", "list" => "yearlyWorkingDays", "kpi" => 182], 
            ['label' => "Theo.Attendence ", "list" => "theoAttendence", "kpi" => 183], 
            ['label' => "maximum Hours   ", "list" => "maximumHours", "kpi" => 209], 
            ['label' => "Attendence      ", "list" => "attendHours", "kpi" => 191], 
            ['label' => "Order Intake    ", "list" => "orderIntake", "kpi" => 185], 
            ['label' => "Order Backlog   ", "list" => "orderBacklog", "kpi" => 186], 
            ['label' => "Finished Goods  ", "list" => "finishedGoods", "kpi" => 187], 
            ['label' => "Cost of Goods br", "list" => "cogsbfr", "kpi" => 188], 
            ['label' => "Flexibility     ", "list" => "flexibility", "kpi" => 189], 
            ['label' => "Performance     ", "list" => "performance", "kpi" => 190], 
            ['label' => "Lost days acci. ", "list" => "lostDaysAccidents", "kpi" => 192], 
            ['label' => "vacation        ", "list" => "vacation", "kpi" => 202], 
            ['label' => "shift oth. dep. ", "list" => "shiftedDepartments", "kpi" => 203], 
            ['label' => "overtime        ", "list" => "overtime", "kpi" => 204], 
            ['label' => "hired personal  ", "list" => "hiredPersonal", "kpi" => 205], 
            ['label' => "outsourced hours", "list" => "outsourced", "kpi" => 206], 
        ];
        // we use the configuration from the arary to loop through the items
        foreach ($config as $c) {
            $transform = null;    // we need default values for the optional values to prevent a stateful behaviour using the last value instead of the default value
            extract($c);
            echo "Problems from $label: ".$this->updateKpi($this->$list, $kpi, $year, 0, $transform ?? null)." / ".count($this->$list).PHP_EOL;
        }

        echo "Plants L2IDs with writing problem: ".json_encode($this->problemPlants).PHP_EOL;
    }

    /**
     * @return an array with all year in the current data block
     */
    public function getYears() {
        if (is_array($this->matrix)) {
            if (isset($this->matrix[0]['Year']))
                return array_unique(array_column($this->matrix, 'Year'));
            else if (isset($this->matrix[0]['Fiscal year']))
                return  array_unique(array_column($this->matrix, 'Fiscal year'));
        }
        return [];
    }
}
