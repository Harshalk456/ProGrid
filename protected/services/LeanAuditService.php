<?php

use Shuchkin\SimpleXLSX;
use Shuchkin\SimpleXLSXGen;

/**
 * LeanAuditService class
 * 
 * Service class for all LeanAudit related operations. The scope of the class is the handling of 
 * audit data documented in excel files. The formatting convention for 2022 is alignmed with OpEx team 
 * (J. Schuh) and covers OpEx version >5.2x. Alignment of the file format covers
 * - name of the data sheets from which data is extracts ("Central", "Dec_xxx", "Cover")
 * - the columns and offsets from the page where relevant data is read from
 * - specific data fields (e.g. cell "B4" from the cover sheet to extract information such as company name
 * - especially the data fields with the main outcome of the audit (computed by the excel sheet)
 * - the catalog of measured categories that are extracted from the department sheets
 * - a matching logic guess the correct plant from the audit's filename
 * This class matches the overall audit result to ProGrids KPI system. Moreover, an in-depth parser extracts
 * all department data in a way, that one can compile all audit data into a single report. 
 */
class LeanAuditService
{
    private const audit_dir = "C:\\fileshare\\leanaudit\\";

    public static function getAuditDir($year) {
        return self::audit_dir."\\$year\\";
    }

    // define the mapping between cells in OpEx sheet and the KPIs used by ProGrid. If the format of the excel file is changed, do it here
    const Mapper = [
        'AH8' => 58,
        'AH9' => 59,
        'AH10' => 60,
        'AH11' => 215,
        'AH12' => 61,
        'AH13' => 62,
        'AH14' => 214,
        'AH15' => 63,
        'AH16' => 54,
        'AH17' => 55,
        'AH18' => 57,
        'AH22' => Kpi::lean_score,
    ];

    // the available lean scores defined by Jens et al. for Lean Audit 2022
    const lean_score_ids = [
        "1" => "Lean Culture",
        "1.1" => "Lean Manager",
        "1.2" => "Further Lean Experts",
        "1.3" => "Employee's Lean Basic Know-how",
        "1.4" => "Lean Intensity",
        "1.5" => "Cascade in Shopfloor Management",
        "2" => "Support Admin",
        "2.1" => "Support of Production by other functions within Operations",
        "2.2" => "Support of Production by Order Management / Sales",
        "2.3" => "Support of Production by Engineering",
        "3" => "Targets",
        "3.1" => "Production and Logistics targets and key figures",
        "3.2" => "Target achievement and improvement",
        "3.3" => "Value stream mapping",
        "3.4" => "Share of value-adding / waste ",
        "4" => "Leadership and Cooperation",
        "4.1" => "Shopfloor management (Board & KPI)",
        "4.2" => "Shopfloor management (Soft Skills)",
        "4.3" => "Qualification matrix and cross training",
        "4.4" => "Team organization",
        "4.5" => "Work time model",
        "5" => "Order and Cleanliness",
        "5.1" => "Cleanliness of floors and walls",
        "5.2" => "Cleanliness of work place",
        "5.3" => "Order and cleanliness of tools",
        "5.4" => "Material",
        "5.5" => "Working clothes in the production departments",
        "6" => "Machinery and Technical Equipment",
        "6.1" => "Condition / maintenance of machinery, equipment and tools",
        "6.2" => "Availability of machinery and equipment efficiency",
        "6.3" => "Set-up processes",
        "6.4" => "Multi-machine operation / Multi place work",
        "7" => "Production Planning",
        "7.1" => "Confirmation during production process / ODA ",
        "7.2" => "Routings (BoL)",
        "7.3" => "Production planning",
        "7.4" => "Visualization of production planning with planned times",
        "7.5" => "Adherence to production planning",
        "8" => "Work Processes",
        "8.1" => "Layout development",
        "8.2" => "Manufacturing control",
        "8.3" => "Digitalization",
        "9" => "Logistic and Supply Chain",
        "9.1" => "Inventory at the point of use ",
        "9.2" => "Internal logistics",
        "9.3" => "Material availability",
        "9.4" => "Delivery service of our goods / How",
        "10" => "Warehouse and Shipping",
        "10.1" => "Goods receiving ",
        "10.2" => "Storage structure",
        "10.3" => "Storing / Order picking",
        "10.4" => "Warehouse KPI",
        "10.5" => "Shipping (dispatch) incl. Packaging",
        "11" => "Quality / Faults",
        "11.1" => "Work Standards, Standard Operating Procedures",
        "11.2" => "Inspections during manufacturing process",
        "11.3" => "Quality data: registration, evaluation and visualization",
        "11.4" => "Reaction to faults: quality improvement measures",
    ];

    /**
     * Open and parse an Lean Audit file for audits compatible with 2022 and audit version 5.24
     * Configure as follows. Although the data is mapped to PlantKpi objects, there models are
     * only return but not saved. If related objects exist in the database, their value is updated
     * yet not saved to the database.
     * 
     * @param $filename is the name of the excel file to be parsed
     * @param $plants_id is the progrid id of the plant which data shall be updated
     * @param $year given the year of the audit undertaken
     * @return an array of arrays containing the extracted cover data as key values-pairs and
     *          an array of PlantKpi objects with extracted lean scores on success or false on error.
     */
    static public function parseAuditFile($filename, $plants_id, $year) {
        // load the file
        if ($xlsx = SimpleXLSX::parse($filename) ) {
            // search for the desired sheets "Total_Evaluation"
            foreach ($xlsx->sheetNames() as $sheetId => $sheetName) {
                // parse the cover sheet and print the data to screen
                if ($sheetName == "Cover") {
                    $cover_data = [
                        "Location" => $xlsx->getCell($sheetId, 'B4'),
                        "Audit-No" => $xlsx->getCell($sheetId, 'G4'),
                        "Head of Operation" => $xlsx->getCell($sheetId, 'B6'),
                        "Date of Audit" => $xlsx->getCell($sheetId, 'G6'),
                    ];
                }
                if ($sheetName == 'Central') {
                    // read additional infos into $cover_data structure
                    $cover_data['lean_manager_remark'] = $xlsx->getCell($sheetId, 'M12');
                    $cover_data['furhter_lean_experts_remark'] = $xlsx->getCell($sheetId, 'M13');
                    $cover_data['basic_lean_knowhow_remark'] = $xlsx->getCell($sheetId, 'M14');
                }
                // parse the evaluation sheet and extract the FTE figures documented there
                if (substr($sheetName, 0, 4) == "Dec_") {
                    $cover_data["FTE_$sheetName"] = $xlsx->getCell($sheetId, 'L5');
                }                
                // parse the evaluation sheet and extract the KPIs
                if ($sheetName == "Total_Evaluation") {
                    $KPIs = [];
                    foreach (self::Mapper as $cell => $kpi_id) {
                        // check if this KPI exists in the database
                        $kpi_value = PlantKpi::model()->findByAttributes(
                            ['kpi_id' => $kpi_id, 'year' => $year, 'month' => 0, 'plants_id' => $plants_id]
                        );

                        if ($kpi_value == null)
                            $kpi_value = new PlantKpi;
                        $kpi_value->kpi_id = $kpi_id;
                        $kpi_value->year = $year;
                        $kpi_value->month = 0;
                        $kpi_value->plants_id = $plants_id;
                        // only numbers can be inserted as KPIs; otherwise we skip
                        if (!is_numeric($xlsx->getCell($sheetId, $cell)))
                            continue;
                        $kpi_value->value = round($xlsx->getCell($sheetId, $cell), 2);
                        $KPIs[] = $kpi_value;
                    }
                }
                
            }
            return [
                'cover' => $cover_data,
                'kpis' => $KPIs,
            ];
            
        } else {
            echo SimpleXLSX::parseError();
            echo "ERROR";
            return false;
        }
    }


    /** 
     * try to guess the progrid plant-id from the beginning of the filename. 
     * We rank all plants by quality of name matching and return the best
     * match higher than threshold. 
     * @param filename is the string to parse for the plant name
     * @param threshold is the level of matching required to return the best match
     * @return the sought plant model or null if no such model was found
     * @todo:  Concider to refactor into the model class Plants.
     */
    static public function matchPlantsName($filename, $threshold=70) {
        // extra the filename from a path
        $basename = basename($filename);
        // get only the part before the first underscore
        $token = explode('_', $basename);
        $factory_name = $token[0];
        // try to find the best match for our plant
        $plant = null;
        $models = Plants::filterColumn('all', 'name', Plants::plant);
        $results = [];
        foreach ($models as $id => $name) {
            $matching = 0;
            similar_text($factory_name, $name, $matching);
            // looking up company name from filename in Plants table
            if ($matching > $threshold) {
                $plant_id = $id;
                echo "Seached for ".$factory_name." | Found In DB: $name ($id) | Matching $matching %\n";
                $plant = Plants::model()->findByPk($id);
                $results[$id] = $matching;
                // break;
            }
        }
        // sort results by quality of name matching
        arsort($results);
        if (count($results) > 0)
            return Plants::model()->findByPk(array_keys($results)[0]);
        else
            return null;
        return $plant;
    }

    /**
     * Extract Lean Audit Data from $filename and store the data in a 
     * nested array $results which can be used in multiple calls to 
     * this function to aggregate data from more than one audit file
     * 
     * The plant name and its meta data is looked up in the ProGrid 
     * database based on the  prefix of the filename. The part before 
     * the first underscore "_" is extracted and used to match an
     * appropriate plant from the model Plants.
     * @param $filename, the excel xlsx file according to Jen Schuh's Standard (version 5.22) with the audit data
     * @param $year, the year for which the data is inserted. 
     * @param $results is a nested array where the extracted data is appended.
     * @return true, if successful
     */
    static public function parseAuditSummary(string $filename, int $year, array &$results) {
        // try to open the file
        if ($xlsx = SimpleXLSX::parse($filename) ) {
            // determine file properties only once
            $filehash = hash_file('md5', $filename);
            $filedate = date("Y-m-d", filemtime($filename));
            // try to find the matching plant from filename
            $plant = self::matchPlantsName($filename);
            // search for the desired sheets "Total_Evaluation"
            foreach ($xlsx->sheetNames() as $sheetId => $sheetName) {
                // parse the cover sheet and print the data to screen
                if ($sheetName == "Cover") {
                    $cover_data = [
                        "Location" => $xlsx->getCell($sheetId, 'B4'),
                        "Audit-No" => $xlsx->getCell($sheetId, 'G4'),
                        "Head of Operation" => $xlsx->getCell($sheetId, 'B6'),
                        "Date of Audit" => $xlsx->getCell($sheetId, 'G6'),
                    ];
                    continue;
                }
                // parse the evaluation sheet and extract the KPIs
                if (substr($sheetName, 0, 4) == "Dec_" || $sheetName == "Central") {
                    $data = [];
                    // the following assignments also defines which columns are in the result table
                    $data['location'] = $cover_data['Location'];
                    $data['file_name'] = $filename;
                    $data['file_hash'] = $filehash;
                    $data['file_date'] = $filedate;
                    $date['upload_date'] = date("Y-m-d");
                    $data['year'] = $year;
                    $data['plant_id'] = $plant->id ?? "N/A";
                    $data['plant_shortname'] = $plant->name ?? "N/A";
                    $data['division'] = $plant->divisionName ?? "N/A";
                    $data['BU'] = $plant->buName ?? "N/A";
                    $data['sheet'] = $sheetName;
                    $data['dep_name'] = $xlsx->getCell($sheetId, 'D4');
                    $data['dep_type'] = $xlsx->getCell($sheetId, 'O1');
                    // fill the remaining columns with the extracted data
                    foreach (self::lean_score_ids as $id => $name) {
                        $data["id$id"] = "";
                    }

                    // new implementation for using the rows() features to access data much(!) faster
                    foreach ($xlsx->rows($sheetId) as $id => $r) {
                        // build in stopped for ill-formated excel files                        
                        if ($id > 100)
                            break;
                        $ID = $r[0];            // column A
                        $Criteria = $r[1];      // column B
                        $sum_ID = $r[3];        // column D
                        $score = $r[11];        // column L
                        // if the label in the group column is a valid ID use this
                        if (in_array($sum_ID, array_keys(self::lean_score_ids))) {
                            $data["id$sum_ID"] = $score;
                        } else if ($ID != "") { 
                            // insert only valid values into result (e.g. skip "n.a." or not-a-number NaN)
                            if ($score == "" || $score == "#DIV/0!" || strtolower($score) == "n.a.")
                                continue;
                            $data["id$ID"] = $score;
                        }
                    }

                    if (count($data) > 10 && $data['dep_type'] != "0")
                        $results[] = $data;
                }  
            }
            return true;
            
        } else {
            echo SimpleXLSX::parseError();
            echo "ERROR";
            return false;
        }        
    }

    /**
     * @return key-value list of (plants_id, filenames) from the 
     *  source dir used for reading and storing the audit files */
    static public function getFilenames($year) {
        $filenames = glob(self::getAuditDir($year)."*.xlsx");

        $fileinfo = [];
        foreach ($filenames as $filename) {
            $plant = LeanAuditService::matchPlantsName(basename($filename));
            if ($plant)
                $fileinfo[$plant->id] = $filename;
        }
        return $fileinfo;
    }

    /** walk through all files and compile the audit */
    static public function compileReport($filenames, $year, $outfile) {
        // run the same process as on command line
        $result = [];
        foreach ($filenames as $filename) {
            echo "Parsing: ".basename($filename)." ...\n";
            if (!self::parseAuditSummary($filename, $year, $result)) {
                echo "error while parsing $filename\n";
            }
        }
        if (count($result) > 0) {
            // generate the output file header
            $header = array_keys($result[0]);
            $result = array_merge([array_combine($header, $header)], $result);
        
            // create the object for file generation
            $xlsx = SimpleXLSXGen::fromArray( $result );
                
            // offer the file as a download
            if (!$xlsx->saveAs($outfile))
                echo "Error while saving results\n";
        }
            echo "Error: No Data found\n";
    }
}
