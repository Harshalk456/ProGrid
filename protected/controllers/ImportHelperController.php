<?php

class ImportHelperController extends Controller
{
    public $layout = '//layouts/column1';
	/**
	 * Declares class-based actions.
	 */
	public function actions()
	{
		return array(
			// page action renders "static" pages stored under 'protected/views/site/pages'
			// They can be accessed via: index.php?r=site/page&view=FileName
			// 'page' => array(
			// 	'class' => 'CViewAction',
			// ),
		);
	}

	public function filters() 
	{
		return array(
			'accessControl',
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions' => [''],
				'users' => ['*'],
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions' => ['index','PlantMatcher','LoadLean','Processor','LoadItlandscape','ConvertLoi'],
				'expression' => 'UserIdentity::hasRole("superadmin")',
			),
			array('deny',  // deny all users
				'users' => ['*'],
			),
		);
    }

    /* one time convert to extract the cost data from the deprecated projects_loi structuer
     * move data into the revised structure with loi cost_target, inventory_target
     * The function successfully converted data on 17.06.2020 and goes out-of-scope with the
     * expected removal of the data model from the projects.
     */
    public function actionConvertLoi($dryrun = True)
    {
        echo "ConvertLoi - Dryrun\n\n";
        $projects = Projects::model()->findAll();
        foreach ($projects as $prj) {
            echo "$prj->id $prj->name\n";
            foreach ($prj->loi as $loi) {
                // determine LoI from data
                if ($loi->cost_level1 > 0)
                    { echo "DoI1"; $prj->doi = 1; }
                if ($loi->cost_level2 > 0)
                    { echo "DoI2"; $prj->doi = 2; }
                if ($loi->cost_level3 > 0)
                    { echo "DoI3"; $prj->doi = 3; }
                if ($loi->cost_level4 > 0)
                    { echo "DoI4"; $prj->doi = 4; }
                if ($loi->cost_level5 > 0)
                    { echo "DoI5"; $prj->doi = 5; }
                if ($loi->subtype == "c")
                    $prj->cost_target = $loi->cost_target;
                if ($loi->subtype == "i")
                    $prj->inventory_target = $loi->cost_target;
            }
            echo "               LOI: $prj->doi \n";
            echo "       cost target: $prj->cost_target \n";
            echo "  inventory target: $prj->inventory_target \n";
            echo "\n";
        }
        echo "\nConvertLoi - Finalized\n";
    }

    // have an impo
    public function actionProcessor()
    {
        // a quite crude input page: provide an input field an a button that sends the content to the server as ajax request
        $str = <<<EOD
        <div class="row">
            <div class="span5">
                <p>Input</p>
                <textarea class="span5" rows="25" type="text" id="plants"></textarea>
            </div>
            <div class="span5">
                <p>Results:</p>
                <pre id="result"></pre>
            </div>
        </div>
       
        <button class="btn" id="send">Test</button>
        <button class="btn" id="loadlean">Import Lean</button>
        <button class="btn" id="ittools">Import IT Landscape</button>
        <button class="btn" id="convertloi">Convert LoI</button>
        <script>
        $('#send').on('click', function() {
            var text = $('#plants')[0].value;
            param = {plants: text};
            $.get('index.php?r=ImportHelper/PlantMatcher', param, function(data) {
                $('#result').html(data);
                });
        });
        $('#loadlean').on('click', function() {
            var text = $('#plants')[0].value;
            param = {plants: text};
            $.get('index.php?r=ImportHelper/LoadLean', param, function(data) {
                $('#result').html(data);
                });
        });
        $('#ittools').on('click', function() {
            var text = $('#plants')[0].value;
            param = {plants: text};
            $.get('index.php?r=ImportHelper/LoadItLandscape', param, function(data) {
                $('#result').html(data);
                });
        });
        $('#convertloi').on('click', function() {
            var text = $('#plants')[0].value;
            param = {plants: text};
            $.get('index.php?r=ImportHelper/convertloi', param, function(data) {
                $('#result').html(data);
                });
        });                         
        </script>
EOD;
        $this->renderText($str);
    }
    
    // handle an ajax request which goes through the content of plants line by line and
    // try to match the strings to plants
    // returns a triplet of id, name, and ru number
    public function actionPlantMatcher($plants="")
    {
        $str = "help";
        if ($plants==="")
        {
            echo "Nothing to process";
            return;
        }
        // convert content to an array of lines
        $data = explode("\n",$plants);
        foreach ($data as $item) {
            $plant = $this->getPlantByRuString($item, 80);
            if (isset($plant) || $plant!=null)
                echo "$plant->id\n"; //\t$plant->name\t$plant->ru\n";
            else
                echo "\t$item not recognized\n";
        }
    }

    // handle an ajax request wto generate lean scores from the list
    public function actionLoadLean($plants="")
    {
        if ($plants==="")
        {
            echo "Nothing to process";
            return;
        }
        // convert content to an array of lines
        $data = explode("\n", $plants);
        foreach ($data as $item) {
            $line = explode(";", $item);
            // test if we received the expected number of data
            $plant = $this->getPlantByRuString($line[0]);
            if (isset($plant) || $plant!=null) {
                echo "$plant->id $plant->name $plant->ru: SCORES:";
                $kpi_index = 53;    // this is hardcoded from the database; first lean kpi
                $year = 2018;
                foreach (array_slice($line,1) as $li) {
                    // generate the respective entry in the kpi table
                    $entry = new PlantKpi();
                    $entry->plants_id = $plant->id;
                    $entry->kpi_id = $kpi_index;

                    $entry->year = $year;    // manully set based on import data saet
                    $entry->month = 0;      // annual kpi
                    $entry->value = $li;    // the actual information 
                    
                   if (!$entry->save())
                       echo "Error while saving";

                    echo $li;
                    // loot through the kpi and fill index from 54 to 63
                    if ($year<2020)
                        $year+=1;
                    else
                        break;
                }
                echo "\n";
            }
            else
                echo "$item not recognized\n";
        }
    }

    /* special purpose imported to handle a dataset derived from the IT quick assessment
     */
    public function actionLoadItlandscape($plants="")
    {
        if ($plants==="")
        {
            echo "Nothing to process";
            return;
        }
        // convert content to an array of lines
        $data = explode("\n", $plants);
        foreach ($data as $item) {
            $line = explode(";", $item);
            if (count($line) != 11) {
                echo "Did not found expected number of data items in: $item";
                continue;
            }
            $plant = $this->getPlantByRuString($line[0]);
            echo "$plant->id $plant->name $plant->ru: ERP: ";
            if (isset($plant) || $plant!=null) {
                $tools_cats = ['ERP', 'ERP', 'MES', 'WMS', 'CAQ', 'PDM/PLM', 'SCADA', 'EDI', 'Tool Management', 'PM'];
                foreach (array_slice($line,1) as $idx => $li) {
                    $li=trim($li);
                    echo "$idx: '$li' |";
                    if ($li==="0" || $idx==1)
                        continue;   // skip if tool is empty and also the ERP column
                    $entry = new ItTools();
                    if ($idx == 0)  // this column has the erp name
                    {
                        $entry->name = $li; 
                        $entry->erp_connected = 2;
                    }
                    else {
                        $entry->name = "";
                        $entry->erp_connected = $li;                        
                    }
                    // generate the respective entry in the kpi table
                    $entry->plants_id = $plant->id;
                    $entry->longname = "";
                    $entry->updated = time();
                    $entry->category = $tools_cats[(int)$idx];
                    
//                    print_r($entry);
                    // Dryrun?
                    if (!$entry->save())
                        echo "Error while saving";

//                    echo $li;
                }
                echo "\n";

            }
            else
                echo "$item not recognized\n";
        }
    }

	/**
	 * This is the default 'index' action that is invoked
	 * when an action is not explicitly requested by users.
	 */
	public function actionIndex()
	{
        $str = "<pre>This is the index page of the ImportHelper controller.\n</pre>";

        $this->renderText($str);
    }

    /** In the following we define the operations provded by the import helper framework. It is a collection
     *  of useful tools to prepare data for importing.
     */


    // try to load the plant data model from the namestring which includes the ru as text
    // it turns out that there are plants that share a common ru number (i.e. niederahr/oelde/oelde-skids)
    // and also westmoreland and Galesville. Therefore, we must additionally try to match company names
    // REMARKs on table plants and names: The columns name, RU, locations are partially inconsistent: 
    // There may be two plants under the same name (Den Bosch with its former BA-E and BA-S plants with 
    // different ru) or multiple plants under the same ru number (e.g. Oelde, Oelde-Skids, Niederahr).
    // In ht edatabase, the only unique index is the id (which has to counterpart in GEA reporting)
    function getPlantByRuString($mystr, $threshold=80)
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
}