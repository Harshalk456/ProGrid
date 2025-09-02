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

use Shuchkin\SimpleXLSX;

class UsecasesCommand extends CConsoleCommand
{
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
                // skip the first two lines
                if ($id <2)
                    continue;
                // load the file header
                if ($id == 2) {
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
            echo "$k |";
            // look up if this usecases exists; we want to do so with id but for now we use the title
            $usecase = Usecases::model()->findByAttributes(['name' => $m['Use Case Name']]);
            if ($usecase) {
                echo "Found usecase $usecase->usecases_id title $usecase->name in the database. It will be replaced by the incoming data.\n";
            }
            else 
                $usecase = new Usecases;
            
            // map the plain data fields to the model
            $usecase->name = $m['Use Case Name'];
            $usecase->description = $m['Use Case Description'];
            $usecase->department = [$m['Department']];              // not finished; this may be an array!
            $usecase->data_url = "";
            $usecase->related_program = $m['Related Program'];
            $usecase->digi_stage = $m['Industry 4.0 maturity level'];
            $usecase->business_value = $m['Qualitative Benefits'];
            $usecase->business_effort = $m['Qualitative Effort'];
            // map scope related columns into the array structure
            $scope = [];
            if ($m['CTO'] != "") $scope[] = 'CTO';
            if ($m['ETO'] != "") $scope[] = 'ETO';
            if ($m['Projects'] != "") $scope[] = 'Projects';
            if ($m['High Cost'] != "") $scope[] = 'HC';
            if ($m['Low Cost'] != "") $scope[] = 'LC';
            if ($m['Digitalisation'] != "") $scope[] = 'Digitalization';
            if ($m['Collaboration'] != "") $scope[] = 'Collaboration';
            if ($m['Automation'] != "") $scope[] = 'Automation';
            $usecase->scope = $scope;
            $usecase->production_cost = $m['Production Cost'];
            $usecase->time = $m['Time'];
            $usecase->quality = $m['Quality'];
            $usecase->flexibility = $m['Flexibility'];
            $usecase->sustainability = $m['Sustainability'];
            if (isset($m['Quantified Value']))
                $usecase->total_potential = (int)$m['Quantified Value'];
            // create the list of tags
            $tags = [];
            if ($m['Cluster Tag 1'] != "") $tags[] = $m['Cluster Tag 1'];
            if ($m['Cluster Tag 2'] != "") $tags[] = $m['Cluster Tag 2'];
            if ($m['Cluster Tag 3'] != "") $tags[] = $m['Cluster Tag 3'];
            $usecase->tags = json_encode($tags);

            if (!$usecase->save()) {
                echo "Failed to save usecase ".$m['Use Case Name']."\n";
                print_r($usecase->getErrors());
            }
            else {
                echo "Mapped usecase as follows: \$mapping['".$m['Use Case No.']."'] = $usecase->usecases_id;\n";
                $mapping[$m['Use Case No.']] = $usecase->usecases_id;
            }
        }
        print_r($mapping);
        // data processing for usecases dependencies; loop again over usecases
        foreach ($matrix as $m) {
            // in a second step we create all dependencies for this loaded usecase
            $deps = explode(";", $m['Depends on']);
            foreach ($deps as $d) {
                $d = trim($d);
                if ($d == "")
                    continue;
                echo "Dependecy: $d\n";
                // now we need to create all dependency entries for the depends on and supported by column
                $uu = new UsecasesUsecases;
                // look up source and destination pk
                try {
                    $uu->src_usecases_id = $mapping[$d] ?? 0;
                    $uu->dest_usecases_id = $mapping[$m['Use Case No.']] ?? 0;
                    $uu->relation = 'depends';
                    if (!$uu->save()) {
                        echo "Savings Dependency failed\n";
                        print_r($uu->getErrors());
                    }
                }
                catch ( Exception $e) {
                    echo "ERROR handling depends: Occured while inserting data\n";
                }
            }
            $sup = explode(";", $m['Supported by']);
            foreach ($sup as $d) {
                $d = trim($d);
                if ($d=="")
                    continue;
                echo "Supported: $d\n";
                // now we need to create all dependency entries for the depends on and supported by column
                $uu = new UsecasesUsecases;
                // look up source and destination pk
                try {
                    $uu->src_usecases_id = $mapping[$d] ?? 0;
                    $uu->dest_usecases_id = $mapping[$m['Use Case No.']] ?? 0;
                    $uu->relation = 'supports';
                    if (!$uu->validate())
                        echo "Error while validating dependency: ".json_encode($uu->attributes)."\n";
                    else if (!$uu->save()) {
                        echo "Savings Dependency failed\n";
                        print_r($uu->getErrors());
                    }
                }
                catch ( Exception $e) {
                    echo "ERROR handling Support-by: Occured while inserting data\n";
                }
            }
            // creating the dependencies as specified
        }
        return true;            
    }

}
?>