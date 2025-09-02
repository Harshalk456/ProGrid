<?php

/**
 * This is the model class for table "projects".
 *
 * The followings are the available columns in table 'projects':
 * @property integer $id
 * @property integer $plant_id
 * @property string $name
 * @property string $projects_types_id
 * @property string $change_date
 * @property string $start_date
 * @property string $end_date
 * @property string $tmo_effective_date
 * @property string $desc_initial
 * @property string $desc_approach
 * @property string $desc_objectives
 * @property string $data_url
 * @property integer $cost_target
 * @property integer $cost_actual
 * @property integer $doi
 * @property string $invest_planned
 * @property string $invest_realized
 * @property string $notes
 * @property integer $active
 *
 * The followings are the available model relations:
 * @property Plants $plant
 * @property ProjectsTags $tags
 */
class Projects extends CActiveRecord
{
    // to make tag name searchable in admin view, empty variables need to be initialized and written in snake_case
	public $tag_search = '';

    /**
     * @return string the associated database table name
     */
    public function tableName()
    {
        return 'projects';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('plant_id, name, projects_types_id, change_date, start_date, doi', 'required'),
            array('plant_id, projects_types_id, cost_target, cost_actual, doi, invest_planned, invest_realized, active', 'numerical', 'integerOnly' => true),
            array('data_url, desc_initial, desc_approach, desc_objectives, notes', 'length', 'max' => 2048),
            array('change_date, start_date', 'date', 'format' => 'yyyy-M-d'),
            array('end_date, tmo_effective_date', 'date', 'format' => array('yyyy-M-d', '0000-00-00')),
			array('name',
				  'match',
				  'pattern' => '/^[a-zA-ZäöüÄÖÜß0-9\:\`\'\'\’\;\~\,\-!@\.\$€%\&\*\(\)\+\=\<\>\/\'\"\”\„\s\r\n]+$/',
				  'message' => 'The project name contains forbidden characters. Allowed characters: ~!@%&*().,$€+-\\"<>\''),
			array(
				'desc_initial, desc_approach, desc_objectives, invest_planned, invest_realized', 
				'match', 
				'pattern' => '/^[a-zA-ZäöüÄÖÜß0-9\:\`\'\'\’\;\~\,\-!@\.\$€%\&\*\(\)\+\=\<\>\/\'\"\”\„\s\r\n]+$/',
				'message' => 'The field contains forbidden characters. Allowed characters: ~!@%&*().,$€+-\\"<>\''
            ),
			array(
				'data_url', 
				'match', 
				'pattern' => '/^[a-zA-Z0-9\:\/_?\.\%\~\,\-!\&\+\=]+$/',
				'message' => 'The field contains forbidden characters. Allowed characters: :/_?.%~,-!&+='
            ),
            // The end date field must be after the start date
			array('end_date', 'endDateFieldValidator', 'with' => 'start_date'),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, plant_id, name, projects_types_id, change_date, start_date, end_date, desc_initial, desc_approach, desc_objectives, data_url, cost_target, cost_actual, doi, invest_planned, invest_realized, notes, tag_search, active', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations()
    {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'plant' => array(self::BELONGS_TO, 'Plants', 'plant_id'),
            'projectsTypes' => array(self::BELONGS_TO, 'ProjectsTypes', 'projects_types_id'),
            'milestones' => array(self::HAS_MANY, 'ProjectsMilestones', 'project_id'),
            'kpi' => array(self::HAS_MANY, 'ProjectsKpi', 'projects_id'),
            'tags' => array(self::HAS_MANY, 'ProjectsTags', 'projects_id'),
            'usecases' => array(self::MANY_MANY, 'usecases', 'projects_usecases(projects_id, usecases_id)'),
        );
    }

    /**
     * @return array customized attribute labels (name => label)
     */
    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'plant_id' => 'Plant',
            'name' => 'Project Name',
            'projects_types_id' => 'Project Type',
            'change_date' => 'Report date',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'tmo_effective_date' => 'TMO Effective Date',
            'desc_initial' => 'Initial Situation',
            'desc_approach' => 'Approach',
            'desc_objectives' => 'Objectives',
            'data_url' => 'Data Url',
            'cost_target' => 'Cost Reduction Target',
            'cost_actual' => 'Cost Reduction Actual',
            'doi' => 'DoI',
            'doiMarkup' => 'DoI',
            'invest_planned' => 'Planned investments',
            'invest_realized' => 'Realized investments',
            'notes' => 'Notes',
            'active' => 'Active',
        );
    }

    public function getDoIMarkup()
    {
        $doi = array(
            0 => 'N/A',
            1 => '1: Actions identified; potential evaluated',
            2 => '2: Potentials verified; decision to implement',
            3 => '3: Measures initiated (work in progress)',
            4 => '4: Implementation completed',
            5 => '5: Full P&L effect',
        );
		
		if ($this->doi > 0 && $this->doi < 6) {
            return $doi[$this->doi];
        } else {
            return $doi[0];
        }
    }

    // add virtual attribute "isSealed" to the model which is true
    // if DoI=5 and "DoI5 Approval" Tag is set for the project
    public function getIsSealed() {
        if ($this->doi != 5 )
            return false;
        foreach ($this->tags as $tag)
        {
            if ($tag->tag === "5" && $tag->category == "approval")
                return true;
        }
        return false;
    }

    /* determine the number of categorization tags of this
     * model and return an string with the evaulations
     * This function was modify to comply with the refactoring from (free) tags to usecase, this actually checking for
     * linked usecase rather than tags as the exclusivity is on the usecases.
     */
    public function getTagSanity() {
        $tags = [];
        foreach ($this->usecases as $t) {
            if ($t->digi_stage == 'L')
                $tags[] = $t->name;
        }
        
        $msg = "";
        $intersect = array_intersect($tags, self::getClassificationTags());
        // check if the projects has at most one of the must-have category tags (as they are XOR)
        if (count($intersect) > 1)
            $msg.= "Too many classification tags (".count($intersect)."). Only one out of the following is allowed ".implode(", ",$intersect);
        // check if the project has at least one of the must-have category tags
        else if (count($intersect) == 0)
            $msg.= "Need to set at least one classification tag!";
        return $msg;
    }

    /**
     * Retrieves a list of models based on the current search/filter conditions.
     *
     * Typical usecase:
     * - Initialize the model fields with values from filter form.
     * - Execute this method to get CActiveDataProvider instance which will filter
     * models according to data in model fields.
     * - Pass data provider to CGridView, CListView or any similar widget.
     *
     * @return CActiveDataProvider the data provider that can return the models
     * based on the search/filter conditions.
     */
    public function search()
    {
        $criteria = new CDbCriteria;
        // Due to the have many relationship already defined in the model, if we add the with->tags criteria
        // the application will query by default all the data that has a tag associated.
        // If the tag input and the sealed input are populated, we add the tags as criteria for the query 
        if (!empty($this->tag_search)) {
            $criteria->together = true;
            $criteria->with = ['tags'];
            $criteria->compare('tags.tag', $this->tag_search, true);
        }

        $criteria->compare('id', $this->id);
        $criteria->compare('plant_id', $this->plant_id);
        $criteria->compare('name', $this->name, true);
        $criteria->compare('projects_types_id', $this->projects_types_id);
        $criteria->compare('tags.tag', $this->tag_search, true);
        $criteria->compare('change_date', $this->change_date, true);
        $criteria->compare('start_date', $this->start_date, true);
        $criteria->compare('tmo_effective_date', $this->tmo_effective_date, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'pagination' => [
                'PageSize' => 10,
            ],
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return Projects the static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    /**
     * Add the virtual attribute "tag" that is a string formed by the tags assigned to the project
     */
    public function getTag()
    {
        $res = "";
        $sep = "";
        foreach ($this->tags as $t) 
        {
            if ($t->category == "approval") {
                $res .= $sep."Doi$t->tag";
                $sep = "; ";
            }
        }
        return $res;
    }

    public function getDoiHistory()
    {
        $res = "";
        $sep = "";
        foreach ($this->tags as $t) 
        {
            if ($t->category == "doi_history") {
                $res .= $sep."DoI$t->tag $t->change_date";
                $sep = "; ";
            }
        }
        return $res;
    }

    /* return the project saving (target/actual) based on current DoI */
    public function getSavingsValue()
    {
        if ($this->doi == 5) {
            return $this->cost_actual;
        } else {
            return $this->cost_target;
        }
    }

    /**
     * Compute the sum of cost_target for all projects.
     * The current state of implementation is more a proof-of-concept than a serious approach
     * to compute something meaningful. However, this structure is more efficient to compute
     * KPIs for all projects than the statistical queries introduced in the model Plants.
     *
     * TODO: Extend this computational approach to all for filtering before computing the sum,
     *          e.g. filter for a single plant, a division, or similar properties
     */
    private static function getSumTargetCost()
    {
        $criteria = new CDbCriteria(array(
            'select' => 'SUM(cost_target) as ci_target',
        ));
        // we use the static instance of this class to access the respective model information, i.e. the table scheme
        $rows = Projects::model()->dbConnection->commandBuilder->createFindCommand(Projects::model()->tableSchema, $criteria)->queryAll();

        return $rows[0]['ci_target'];
    }

    // get the virtual project status as evaluation of the status of all milestones
    // the status can be 0,1,2,3 which is the max(milestone->status)
    public function getStatus()
    {
        $status = 0; // status is undefine if there are no milestones

        foreach ($this->milestones as $milestone) {
            $status = max($status, $milestone->status);
        }

        return $status;
    }

    /**
     * apply a plausibility check to the tmo_effective_date
     * we focus on detecting empty dates and unrealistic years
     */
    public function getIsTmoDateValid() {
        if ($this->tmo_effective_date == null)
            return false;
        if ($this->tmo_effective_date == "")
            return false;
        if ($this->tmo_effective_date == "0000-00-00")
            return false;
        $year = date('Y', strtotime($this->tmo_effective_date));
        if ($year < 2020 || $year > 2100)
            return false;
        $month = date('m', strtotime($this->tmo_effective_date));
        if ($month < 1 || $month > 12)
            return false;
        $day = date('d', strtotime($this->tmo_effective_date));
        if ($day < 1 || $day > 31)
            return false;
        return true;
    }

    /**
     * Method used to validate certain fields before save
     *
     * @return void
     */
    public function beforeSave()
    {
        if (!$this->isNewRecord) {
            // load the original version of this record
            $curr = self::findByPk($this->id);
            // automatically compute the date of latest change if not modified by user
            if ($this->change_date == $curr->change_date) {
                $this->change_date = date("Y-m-d");
            }
            // keeping track of changes in doi for analysis: Log the change and create respective tags
            if ($this->doi != $curr->doi) {
                $msg = "Change DoI from $curr->doi to $this->doi for id $this->id";
                Yii::log($msg, 'info', 'activity.Project.doi');
                // create a record with change data in ProjectTags
                $tag = new ProjectsTags;
                $tag->projects_id = $this->id;
                $tag->category = 'doi_history';
                $tag->tag = $this->doi;
                $tag->change_date = 0;
                $tag->save();
            }
		}

		// Stripping spaces and quotes from the beginning and end of strings
		$this->name = trim($this->name, ' "');
		$this->desc_initial = trim($this->desc_initial, ' "?');
		$this->desc_approach = trim($this->desc_approach, ' "?');
		$this->desc_objectives = trim($this->desc_objectives, ' "?');

		// Setting a default for active field
		$this->active = true;

        return parent::beforeSave();
    }

    /**
     * Return an array with the standarized tags used for classification of projects
     * in GEA reporting categories, e.g. TMO tool
     */
    static public function getClassificationTags()
    {
        return array(
            'Process Optimization Machining',
            'Process Optimization Assembly',
            'Process Optimization Logistics',
            'Process Optimization Administration',
            'Digitalization',
            'Automation Welding',
            'Automation Others',
            'Quality Optimization',
            'Warehouse Optimization',
            'Continuous Improvement',
        );
    }

    /**
     * Return an array with the technical tags defined by OpEx team to classify
     * projects
     */    
    static public function getTechnicalTags() {
        return array(
            '5S',
            'balancing',
            'flow-pull-takt',
            'kanban',
            'layout optimization',
            'robotics',
            'standarization',
            'visual management', 
        );
    }

    /** this function encapsulated the computation and summation of savings over projects;
     *  for now, we use a dataProvider (on model Plants) as interface to received the set of projects we use
     *  for the computation. However, a more abstracted filtering rule is the natural extension
     * 
     *  @param $dataProvider is an object of CActiveDataProvider filled with models of type Plants
     *  @param $proejct_types is an array of projects types to be taken into account. It defaults to 
     *         null which means all types where an empty array means no projects
     *  @param $saving_kpis (array) with the kpi_ids of the saving values to be tackled
     *  @return The function returns the results as key-value array; one can use the php function
     *  extract() on the results which renders all key-values in the local namespace as variables
     */
    public static function computeSavings($dataProvider, $project_types = null, $saving_kpis = [Kpi::saving_target, Kpi::fof_target])
    {
        // a constant to control the time of the potential evaluation, i.e. "until the end of this year".
        $year = Pmp::currentYear;
        $year_e = $year + 1;
        $yearend = strtotime("$year_e-01-01");  // the first day of the next year filters for all projects of this year

        // generated data from php query code to be shown as KPI and in the chart
        // clone the search conditions from the given dataProvider (without modifying it page size)
        $criteria = $dataProvider->getCriteria();
        $plants = Plants::model()->findAll($criteria);

        $doi = array_fill(1, 6, 0); // fill six zero values to index 1..6
        $doi_keys = array(
            'total',
            'DoI1',
            'DoI2',
            'DoI3',
            'DoI4',
            'DoI5',
        );
        $potential = 0;
        $validated_doi5 = 0;
        $plan = 0;
        $realize = 0;
        // compute the six items: doi1 ... doi5 and total (under column index 6)
        // as well as planed and realized investments
		$project_cnt = 0;
		$projects = [];
        foreach ($plants as $plant) {
            foreach ($plant->projects as $project) {
                // skip projects with doi=0
                if ($project->doi == 0)
                    continue;
                // check for the project type to count. Skip if project_type is and not in the list
                if ($project_types !== null && is_array($project_types) && !in_array($project->projects_types_id, $project_types))
                    continue;
                $project_cnt += 1;
                $projects[] = $project;

                if ($project->doi >= 1 && $project->doi <= 4) {
                    $doi[$project->doi] += $project->cost_target;
                    $doi[6] += $project->cost_target;
                } else if ($project->doi == 5) {
                    $doi[5] += $project->cost_actual;
                    $doi[6] += $project->cost_actual;
                }

                // sum potential only for this year
                if ($project->doi != 0 && strtotime($project->end_date) < $yearend) {
                    if ($project->doi == 5) {
                        $potential += $project->cost_actual;
                    } else {
                        $potential += $project->cost_target;
                    }
                }

                // sum projects with doi 5 and an doi5 approval  tag
                if ($project->doi == 5) {
                    foreach ($project->tags as $tag) {
                        if ($tag->tag == "2" && $tag->category == "approval")
                            $validated_doi5 += $project->cost_actual;
                    }
                }              

                // compute the planned and realized investment for all projects
                $plan += $project->invest_planned;
                $realize += $project->invest_realized;
            }
        }

        // for displaying in waterfall chart, we need to additionally add invisible stacked bars
        // (the offsets) with the sum of the columns to the left of the actual to generate the 
        // effect of the waterfall
		$offset = array_fill(0, 6, 0);
		
        for ($i = 4; $i > 0; $i--) {
            $offset[$i] = $offset[$i + 1] + $doi[$i+1];
        }

        // we need to combine the computed data with the key to conform with the data format
        $doi = array_combine($doi_keys, [$doi[6],$doi[1],$doi[2],$doi[3],$doi[4],$doi[5]]);

        // compute the saving target for the current filter selection
		$saving_target = 0;

        // this is quite a compromise in terms of performance to compute the target but is should work
        // to generate the required filtering
        $saving_entry = PlantKpi::model()->findAllByAttributes([
            'plants_id' => array_column($plants, 'id'),
            'kpi_id' => $saving_kpis,
            'year' => range(2018, $year),
            'month' => 0,
        ]);
        foreach ($saving_entry as $entry) {
            $saving_target += $entry->value;
        }

        return array(
            'plan' => $plan,
            'realize' => $realize,
            'offset' => $offset,
            'doi' => $doi,
            'project_cnt' => $project_cnt,
            'projects' => $projects,            // an array with the projects processed, e.g. for passing to breakDownSavingsDoi
            'saving_target' => $saving_target,
            'potential_by_year' => $potential,
            'validated_savings' => $validated_doi5, // return the sum of Doi5 projects with DoI5 approval tag
        );
    }

    /** compute the saving table from $projects broken down to units and doi where
     * $units can be 'division', 'BU', 'plant', or 'tag'
     * @param projects  an array of model Projects
     * @param unit a string specifying how the projects shall be aggregated (can be division, BU, plant, tag)
     * @param kpi_id id of model KPI that is used to load the target value for each plant
     *
     * @return an array of the computed results with column_header and division
     * with the data columns for
     * Remark: This function is a unified version of a number of presessor versions for division, bu, and tags
     */
    public static function breakDownSavingsDoi($projects, $unit = 'division', $kpi_id=[Kpi::saving_target], $showmps=1)
    {
        if ($projects === null) {
            $projects = [];
        }
		
        // create a nested array that will holds the data to be visualized
        // @TODO the second columns is "identified potential" for $unit==division or BU but "# Projects" in $unit==tag
        $col_header = array($unit, 'Saving Target', 'Identified Potential', 'DoI1', 'DoI2', 'DoI3', 'DoI4', 'DoI5');

        if ($unit === 'division') {
            // query the orga structure for the list of all divisions
            $divs = CHtml::listData(Plants::model()->active()->findAllByAttributes(['orga_level_id' => Plants::division]), 'name', 'name');
            $rows = array_keys($divs);
        } else if ($unit === 'BU') {
            // rows in BU mode
            $bu = CHtml::listData(Plants::model()->active()->findAllByAttributes(['orga_level_id' => Plants::BU]), 'name', 'name');
            $rows = array_keys($bu);
        } else if ($unit === 'plant') {
            // rows in plant mode
            $plant = CHtml::listData(Plants::model()->active()->findAllByAttributes(['orga_level_id' => Plants::plant]), 'name', 'name');
            $rows = array_keys($plant);
        } else if ($unit === 'tag') {
            // rows in tag mode, where this tag list is a one-to-one copy from the dropdown in Projects/view.php . Can be done more elegantly (without DRY) but works for now
            $rows = Projects::getClassificationTags();
            $rows[] = 'unclassified';
            $col_header[1] = "# Projects";
        } else {
            return [];
        }

        // fill the resulting data array with empty data
		$data = [];
		
        foreach ($rows as $row) {
            $data[$row] = array_fill(0, 7, 0);
        }

        // distribute the data from the project to that table
        foreach ($projects as $project) {
            if ($unit === 'division') {
                if ($project->plant->getDivision() === null)
                    continue;
                $unit_key = $project->plant->getDivision()->name;
            } else if ($unit === 'BU') {
                if ($project->plant->getBU() === null)
                    continue;
                $unit_key = $project->plant->getBU()->name;
            } else if ($unit === 'plant') {
                if ($project->plant->name === null)
                    continue;
                $unit_key = $project->plant->name;
            } else {
				$unit_key = 'unclassified';
				
                // for classification we loop over the usecase classification (rather than tags as of version 2.4.1)
                foreach ($project->usecases as $usecase) {
                    // look up the ten predefined tags we are interested in and skip the others
                    if (in_array($usecase->name, $rows)) {
                        $unit_key = $usecase->name;
                        break;
                    }
                }
            }

            // compute the sums for the respective columns
            if ($project->doi > 0 && $project->doi < 6) {
                if ($project->doi == 5) {
                    $data[$unit_key][$project->doi + 1] += $project->cost_actual;
                    $data[$unit_key][1] += $project->cost_actual;
                } else {
                    $data[$unit_key][$project->doi + 1] += $project->cost_target;
                    $data[$unit_key][1] += $project->cost_target;
                }
            }
            // count the number of projects in first column
            $data[$unit_key][0] += 1;
        }
        
        // get the saving target values for the respectives units; in unsupported modes (including tag mode),
        // an empty array is return, thereby no data is written to the output field
        $unit_targets = Projects::computeSavingTargets($unit, 2020, Pmp::currentYear, $kpi_id, $showmps);
        foreach ($unit_targets as $k => $v) {
            $data[$k][0] = $v;
        }
    
        return array(
            'columnHeader' => $col_header,
            'division' => $data,
        );
    }

    /**
     * compute the input arrays for the burn up chart based on savings and expected project ends
     *
     * configure the range of the diagram; we might even want to make this configurable settings
     * @param $projects array of models Projects to be analyzed
     * @param range_start  start of analyze in month from this month (the past is represented by negative numbers)
     * @param $range_end   end of analysis in month from now
     */
    public static function computeSavingDevelopment($projects, $division_filter = 'all', $range_start = -6, $range_end = 12)
    {
        // create labels for relative time in month
        $labels = array_fill(0, $range_end - $range_start + 1, 0);

        // create the labels in month/year format for the time span given
		$start = date_create()->modify('first day of this month')->modify($range_start . ' month');
        $year_start = (int)$start->format("Y");  // we save year and month of the first entry to be used below
        $month_start = (int)$start->format("n"); // "n" gives month as a number without leading 0

        for ($i = 0; $i <= $range_end - $range_start; $i++) {
            $starttime = strtotime($start->format("Y-m-d"));
            $labels[$i] = date("M/y", $starttime);
            $start = $start->modify('+1 month');
        }

        // 2) compute start date for evaulation (currently now-6 month)
        $starttime = time() - 3600 * 24 * 30 * (-$range_start); // minus 6 month; only an estimate of the start date; we may want to go for a calender based method...
        // TODO compute this date with date_create/modify based on month

        // 3) sum all savings before this date as starting point
        $potential_sum = 0;
        $doi3_sum = 0;
        $doi4_sum = 0;
        $doi5_sum = 0;
		$index = 0;
		
        foreach ($projects as $project) {
            $end_date = strtotime($project->end_date); // convert the end date to unix style time (i.e. an int representing seconds to epoch)
            // if the end_date is beyond the current starttime of the interval, we need to skip and fill one or more intervals
			// compute the sum and correct the index; we may need to go over several index positions
			
            while ($end_date > $starttime) {
                // write results to $potential
                $potential[$index] = $potential_sum;
                $doi3[$index] = $doi3_sum;
                $doi4[$index] = $doi4_sum;
                $doi5[$index] = $doi5_sum;
                // recompute starttime: TODO: Replace this increament by a date operation that computes month properly
                $starttime += 3600 * 24 * 30;
                // increase index
				$index += 1;
				
                if ($index > ($range_end - $range_start)) {
                    goto end;
                }
            }
            // after moving forward, we sum the values of this project for targets/actual

            // determine which increment is relevant actual or target
            $increment = $project->getSavingsValue();

            // on any level, we increase the potential by the increment
            $potential_sum += $increment;
            // additional aggregate doi3 and doi4 and higher
            if ($project->doi >= 3) {
                $doi3_sum += $increment;
            }

            // additional aggregate doi4 and higher
            if ($project->doi >= 4) {
                $doi4_sum += $increment;
            }

            // as well as for doi5
            if ($project->doi == 5) {
                $doi5_sum += $increment;
            }
		}
		
        // if we did not yet reach the end of the timeline after all projects are travesed, we need to fill remaining columns
        // with the values of the last written column until the end of the reporting period
        for (; $index <= ($range_end - $range_start); $index += 1) {
            $potential[$index] = $potential_sum;
            $doi3[$index] = $doi3_sum;
            $doi4[$index] = $doi4_sum;
            $doi5[$index] = $doi5_sum;
        }
        end: // label to leave the loop from the inner statement (goto required as we cannot do a two-scope break)

        // TODO: Optimize Filtering: Currently, we filter for all savings
        $plants = Plants::model()->findAll(Plants::filter($division_filter, Plants::plant));

        // compute the saving target for the current filter selection
        $years = range(2020, 2026);  // we want to customize the target line in the future but for now we go for the 5-years program
        $target = array_fill_keys($years, 0); // init savings for all years with 0
        foreach ( $years as $year ) {
            foreach ($plants as $plant) {
                $target[$year] += $plant->getCostSavingTarget($year);
            }
        }

        // compute the target as a stepfunction which increases over the years
        // determine year/month at the beginning of the loop
        for ($index = 0; $index <= $range_end - $range_start; $index++) {
            $saving_target[$index] = $target[$year_start];
            // iterate
            $month_start++;
            if ($month_start > 12) {
                $month_start = 1;
                $year_start++;
            }
        }

        return array(
            'potential' => $potential,
            'doi3' => $doi3,
            'doi4' => $doi4,
            'doi5' => $doi5,
            'labels' => $labels,
            'saving_target' => $saving_target,
        );
    }

    /**
     * @param $unit 'division' or 'BU' to control for which entitiy we have to group the results
     * @param yearstart int: first year (included) of the time period to sum
     * @param yearend int: last year (included) of the time period to sum
     * @param kpi_id array of ints: all kpis over which to sum
     * @return an array mapping division name to saving target; return array is empty if an unknown $unit is passed
     * Remark: This is a new reference implementation that lets the database do the computation work
     *         for summing columns as required.
     */
    private static function computeSavingTargets($unit, $yearstart, $yearend, $kpi_id, $showmps=1)
    {
        $res = [];
        // determine on which orga level we group the results
        if ($unit === 'division') 
            $org_level = Plants::division;
        else if ($unit === 'BU')
            $org_level = Plants::BU;
        else if ($unit === 'plant')
            $org_level = Plants::plant;
        else
            return $res;

        $criteria = new CDbCriteria;
        $criteria->select = 'rgt as r, lft as l, (SELECT `name` FROM `plants` WHERE rgt>=r AND lft<=l AND orga_level_id=:org_level) as units, SUM(value) as saving_target';
        $criteria->addCondition("year>=:yearstart AND year<=:yearend");
        // $criteria->addInCondition('kpi_id', $kpi_id);
        $criteria->addCondition('kpi_id IN '.Ytk::array_sql($kpi_id));
        $criteria->addCondition('plants.active=1');
        if ($showmps == 0)
            $criteria->addCondition('plants.purpose NOT LIKE "MPS"');
        $criteria->join = 'LEFT JOIN Plants ON Plants.id=plants_id';
        $criteria->group = 'units';
        $criteria->params = ['yearstart' => $yearstart, 'yearend' => $yearend, 'org_level' => $org_level];

        // we use the static instance of the model PlantKpi to get the name of the table 
		$rows = Yii::app()->db->commandBuilder->createFindCommand(PlantKpi::model()->tableSchema, $criteria)->queryAll();
        // map unit names to values to deliver data as defined by the interface
        foreach ($rows as $r) {
            $res[$r['units']] = $r['saving_target'];
        }

        return $res;
    }

    /** we compute the saving based on the saving development's method, i.e. on monthly buckets
     *  configuration parameter (can be any duration but this one fits for tmo data transfer). Each project
     *  savings is distributed into 12 equal values of saving that are distribute into 12 month buckets starting
     *  with the tmo_effective date 
     *  The distribution of savings from projects must be conservative i.e. all savings must be distributed into a 
     *  bucket such that the sum of all project savings is equal to the saving potentials displayed in ProGrid. Therefore,
     *  we use a rule-based estimtation methods for projects with improper data (e.g. unfinished project with doi<=3 and 
     *  end_date in the past) to be mapped to certain periods in the future.
     *  @param $projects an array of model Projects containing the saving data to distribute.
     *  @param $start_year the first month of this years makes the first bucket to fill with savings
     *  @param $end_year the last month of the year makes the last bucket to fill
     *  @return the computed nested array with the forecast for TMO
     *          The return value ($tmo) is a nested array where the outer array uses plants_id as key 
     *          in the inner array each containts the actual/forecast savings for each month since 
     *          $start_year unti lend of $end_year
     */
    public static function computeTmoForecast($projects, $start_year = Pmp::currentYear, $end_year = Pmp::currentYear+2 ) {
       $bucket_cnt = ($end_year - $start_year) * 12;
       $tmo = [];
       $warnings = [];

       // assumptions for our forecase model
       $doi5_delay = 3; // three month from now if no tmo_effective_date set on doi5
       $doi4_delay = 6; // six month from now or end_date if no tmo_effective_date set and project is finished (doi4) or if doi3 has a proper end_date in the future
       $doi3_delay = 12; // twelf month from project now or end_date if no tmo_effective_date set and project is finished (doi4)

       // loop through projects to distribute savings to plants; we might want to apply filtering in the future
       foreach ($projects as $prj) {
            // skip inactive projects
            if ($prj->doi == 0)
               continue;
            // completed projects are forecased based on tmo_effective_date
            if ($prj->doi == 5) {
                if ($prj->getIsTmoDateValid()) {
                    $ts = strtotime($prj->tmo_effective_date);
                } else {
                    $warnings[] = "Project id=$prj->id on DoI $prj->doi has an invalid tmo_effective_date. We assume payoff to start in $doi5_delay month!";
                    $ts = time() + 30*24*3600 * $doi5_delay;
                }
            } else if ($prj->doi == 4) {    // projects with doi=4 use project_end date if this is meaningful
                if ($prj->getIsTmoDateValid()) 
                    $ts = strtotime($prj->tmo_effective_date);
                else
                    $ts = time() + 30*24*3600 * $doi4_delay; 
            } else { // project not yet finished. We compute a forecast
                // for unfinished projects, we use project end_date if it is in the future
                if (strtotime($prj->end_date) > time()) {   // planned end_date in the future
                    $ts = strtotime($prj->end_date) + 30*24*3600 * $doi4_delay; // assume planned end_date with buffer
                } else {
                    $ts = time() + 30*24*3600 * $doi3_delay;    // apply doi3_delay buffer from today
                    // $warnings[] = "Project id=$prj->id on DoI $prj->doi is unfinshihed but has an end_date in the past. We cannot compute payoff period";
                    // continue;
                }
            }
            
           // determine effective 12 month period from 1. date of next month after tmo_effective_date
// !!!!           $ts = strtotime($prj->tmo_effective_date);
            $year = (int)date("Y", $ts);
            $month = (int)date("m", $ts);
            // compute relative month since reference data (for indexing)
            // the +1 relates to booking the savings with the beginning of the next month
            $relMonth = ($year - $start_year) * 12 + $month + 1;

            // if no entry for the current plant exists in $tmo, we create a new one
            if (!isset($tmo[$prj->plant_id])) {
                $tmo[$prj->plant_id] = array_fill(1, $bucket_cnt, 0);
                // add two fields for the savings omited before and after the selected period
                $tmo[$prj->plant_id]['before'] = 0;
                $tmo[$prj->plant_id]['after'] = 0;
                // add some meta information for rendering
                $tmo[$prj->plant_id]['id'] = $prj->plant_id;
                $tmo[$prj->plant_id]['name'] = $prj->plant->name;
            }
            // determine relevant 1/12 of saving and add the saving to the respective buckets
            foreach (range(0,11) as $offset) {
                // savings before starting data go into "before" bucket
                if ($relMonth + $offset < 1)
                    $tmo[$prj->plant_id]['before'] += $prj->getSavingsValue() / 12;
                // same with savings after end of period
                else if ($relMonth + $offset > $bucket_cnt)
                    $tmo[$prj->plant_id]['after'] += $prj->getSavingsValue() / 12;
                else
                    // write to the actual month
                    $tmo[$prj->plant_id][$relMonth + $offset] += $prj->getSavingsValue() / 12;
            }
        }

        echo "Number of warnings from improper tmo_effective_date while processing the projects ".count($warnings).PHP_EOL;
        // print_r($warnings);
        return $tmo;
    }

    /**
     * Safe delete for project related entities
     *
     * @param integer $id the id of the project
     *
     * @return boolean
     */
    public function safeDelete(int $id): bool
    {
        $transaction = Yii::app()->db->beginTransaction();

        try {
            if (ProjectsKpi::model()->find('projects_id=' . $id)) {
                ProjectsKpi::model()->deleteAll('projects_id = :projects_id', array(':projects_id' => $id));
            }

            if (ProjectsMilestones::model()->find('project_id=' . $id)) {
                ProjectsMilestones::model()->deleteAll('project_id = :project_id', array(':project_id' => $id));
            }

            if (ProjectsTags::model()->find('projects_id=' . $id)) {
                ProjectsTags::model()->deleteAll('projects_id = :projects_id', array(':projects_id' => $id));
            }

            if (ProjectsUsecases::model()->find('projects_id=' . $id)) {
                ProjectsUsecases::model()->deleteAll('projects_id = :projects_id', array(':projects_id' => $id));
            }

            $transaction->commit();
        } catch (Exception $e) {
            Yii::log($e->getMessage(), CLogger::LEVEL_ERROR, 'exception.ProjectDelete');
            $transaction->rollBack();

            return false;
        }

        return true;
    }

    /**
     * Validate end date field if it has a value, 
     * to be after the start date
     *
     * @return void
     */
    public function endDateFieldValidator()
	{
        if (!empty($this->end_date) 
        && $this->end_date !== '0000-00-00'
        && $this->start_date >= $this->end_date) {
			$this->addError('end_date', 'End date must be after start date.');
		}
	}
}
