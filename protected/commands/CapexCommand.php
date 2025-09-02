<?php

/** This class implements function related to the GPR SharePoints site, namely
 *  to download data dumps from GPR, CORE, and SOFI into json files, to process
 *  such downloads, and to import the downloaded data as KPIs into ProGrid's 
 *  database.
 */

use Shuchkin\SimpleXLSX;

class CapexCommand extends CConsoleCommand {

    private function getPlantByRuString($mystr, $threshold=80)
    {
        if ($mystr == "" || $mystr == null)
            return null;

        $ru = [];
        // try to find a five digits substring to identify the plant by its ru
        // CAREFUL: the value received in $ru is an array of arrays
        $res = preg_match_all('/\d{5}/', $mystr, $ru);
        if ($res <= 0)
        {
            // if the plant name is prefixed with two capital letters and a space, this is a country code
            // we remove this prefix before searching
            if ( preg_match('/^[A-Z]{2} /', $mystr, $ru ) > 0)
                $mystr = substr($mystr, 3);

            // no numbers 5 digit number in string; look up the pure name for one-to-one match
            $models = Plants::model()->findAllByAttributes(array('name' => $mystr));
            // one match? that's our candidate
            if (count($models) == 1)
                return $models[0];

            // if no perfect match, we look for a substring (e.g. because only half of the name was given)
            $models = Plants::model()->findAll(array(
                'condition' => "name LIKE \"%$mystr%\"",
            )); 
            // one match? that's our candidate
            if (count($models) == 1)
                return $models[0];
                
            // search for best match in all canidates (including an empty list)
            // get plants names as name-id list
            $candidates = CHtml::listData(Plants::model()->findAll(),'name','id');
            $result = [];
            foreach ($candidates as $candidate => $id) {
                $match = 0;
                similar_text($mystr, $candidate, $match);
                $result[$candidate] = $match;
            }
            $best = array_search(max($result), $result);
            // echo "Identified $best\n";
            if ($result[$best] > $threshold)
                return Plants::model()->findByPk($candidates[$best]);

            return null;
        }

        $search = [];
        $res = preg_match('/(\D+)-\d{5}/', $mystr, $search);
      
        if ($res<1)
            return null;
        // we need to skip entries that do not match this mattern

        // the ru number is good but not unique amongst GEA planst; we try additionally to match the plant name

        // try to find a plant which ru number matches to five digits from the string
        $models = Plants::model()->findAllByAttributes(array('ru' => $ru[0]));
        if (count($models) == 1)
            return $models[0];
        foreach ($models as $model) {
            $matching = 0;
            similar_text($search[1], $model->name, $matching);
            // echo "  looking up company name in matching ru for $search[1]. Matching $matching% for $model->name \n";
            if ($matching > 80)
                return $model;
        }
        // if no plant matches our request, we can try to look up the plant name to find a match
        $models = Plants::model()->findAllByAttributes(array('name' => $search[1]));
        if (count($models) == 1)
            return $models[0];

        foreach ($models as $model) {
            // we may have multiple numbers, try to get the right one
            // echo "  found name: $model->name  with $model->ru\n";
            foreach ($ru[0] as $thisru) 
                if (strpos($model->ru, $thisru) !== false)
                    return $model;
        }

        return null;
    }     


    private function printVersionInfo() {
        echo "ProGrid Command Line Tools, v".Yii::app()->params['versionString']."\n";
    }

    /**
     * This is a simple template function to generate new services 
     */
    public function actionIndex($filename) 
    {
        // this is a growing table, that we possibly want to persist in a file rather than maintain manually
        $mapping = [];

        $matrix = [];
        $this->printVersionInfo();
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
                $matrix[] = $line;
                // limite the size of the data
                if ($id > 5000)
                    break;
            }
            echo "Complated Loading. Received the following data matrix\n";
            echo "Number of columns: ".count($header)."\n";
            echo "Number of data rows: ".count($matrix)."\n";
            echo "Headers are: ".implode(", ", $header)."\n";
            // echo "First data line contains\n";
            // print_r($matrix[0]);
            echo "Thats all. Done.\n";
        } else {
            echo SimpleXLSX::parseError();
            echo "ERROR";
            return false;
        }
        // data processing for usecases
        foreach ($matrix as $k => $m) {

            // print the items we found
            // echo $m['ProjectID'].":\t";
            // echo $m['Site']."\t";
            // echo $m['ProjectDescription']."\t";
            // echo $m['2024 Estimation']."\t";
            // echo $m['2025 Budget']."\t";
            // echo $m['2026 MTP']."\t";
            // echo $m['2027 MTP']."\t";
            // echo $m['Comments']."\t";
            $capexProject = new CapexProjects;
            $plant = $this->getPlantByRuString($m['Site'], 80);
            
            if ($plant) {
                if (levenshtein($m['Site'], $plant->name) > 0) {
                    echo levenshtein($m['Site'], $plant->name)." ||\t";
                    echo "Matched ".$m['Site']." to plant $plant->id $plant->name\n";
                }
                $capexProject->plant_id = $plant->id;
            }
            else {
                echo "Failed to match ".$m['Site']."\t SKIPPING THIS ENTRY\n"; 
                continue;
            }

            $capexProject->project_internal_id = $m['ProjectID'];
            $capexProject->project_description = $m['ProjectDescription'];
            $capexProject->status = 0;
            $capexProject->approval_status = "pending";
            $capexProject->category = 0;
            $capexProject->eapproval_number = "";
            $capexProject->project_volume = (int)(($m['2024 Estimation'] + $m['2025 Budget'] + $m['2026 MTP'] +$m['2027 MTP'])*1000);
            $capexProject->area = $m['Function'];
            $capexProject->cost_center = "";
            $capexProject->comment = $m['Comments'];
            $capexProject->documentation_url = "";
            $capexProject->priority = 0;
            $capexProject->created_at = date("Y-m-d");
            $capexProject->updated_at = date("Y-m-d");

            echo "Validation gives: ".( $capexProject->validate() ? "ok" : "failed");
            $capexProject->save();

            // now we have the ID, we can create the entries for the yearly budgets
            $capexBudget = new CapexBudgets;
            $capexBudget->project_id = $capexProject->capex_project_id;
            $capexBudget->year = 2024;
            $capexBudget->estimated = (int)$m['2024 Estimation']*1000;
            $capexBudget->save();
            $capexBudget = new CapexBudgets;
            $capexBudget->project_id = $capexProject->capex_project_id;
            $capexBudget->year = 2025;
            $capexBudget->estimated = (int)$m['2025 Budget']*1000;
            $capexBudget->save();
            $capexBudget = new CapexBudgets;
            $capexBudget->project_id = $capexProject->capex_project_id;
            $capexBudget->year = 2026;
            $capexBudget->estimated = (int)$m['2026 MTP']*1000;
            $capexBudget->save();
            $capexBudget = new CapexBudgets;
            $capexBudget->project_id = $capexProject->capex_project_id;
            $capexBudget->year = 2027;
            $capexBudget->estimated = (int)$m['2027 MTP']*1000;
            $capexBudget->save();

            // $capexBudget->month = 0;
            // $capexBudget->actual = 0;
            // $capexBudget->committed = 0;
            // $capexBudget->budgeted = 0;


            // print_r($capexProject->getErrors());
            echo "\n";
            // break;
          // creating the dependencies as specified
        }
        return true;            
    }

}   
?>