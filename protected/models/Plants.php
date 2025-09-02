<?php

/**
 * This is the model class for table "plants".
 *
 * The followings are the available columns in table 'plants':
 * @property integer $id
 * @property string $name
 * @property string $longname
 * @property string $region
 * @property string $city
 * @property string $country
 * @property string $country_code
 * @property string $local_currency
 * @property string $order_type
 * @property string $cost_level
 * @property string $purpose
 * @property double $latitude
 * @property double $longitude
 * @property string $ru
 * @property integer $parent_plants_id
 * @property integer $L2ID
 * @property integer $active
 * @property date $valid_from
 * @property date $valid_until
 * @property integer $lft
 * @property integer $rgt
 * @property integer $orga_level_id
 */
class Plants extends CActiveRecord
{
	// although these information are also part of the database, we use them as constants
	// in the model implementation to prevent magic numbers throughout the codebase
	const enterprise = 1;
	const globalfunction = 2;
	const division = 3;
	const BU = 4;
	const plant = 5;
	const subplant = 6;
	const department = 7;
	const scregion = 8;

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'plants';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('name, longname, city, country, ru, parent_plants_id, active, valid_from, valid_until, orga_level_id', 'required'),
			array('name, longname, region, city, country, country_code, local_currency, order_type, cost_level, purpose', 'length', 'max' => 2048),
			array('L2ID, parent_plants_id, active, lft, rgt, orga_level_id', 'numerical', 'integerOnly' => true),
			array('latitude, longitude', 'numerical', 'allowEmpty' => true, 'integerOnly' => false),
            array('valid_from, valid_until', 'date', 'format' => 'yyyy-M-d'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, name, longname, region, city, country, country_code, local_currency, order_type, cost_level, purpose, ru, parent_plants_id, L2ID, latitude, longitude, active, valid_from, valid_until, lft, rgt, orga_level_id', 'safe', 'on' => 'search'),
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
			'orga_level' => array(self::BELONGS_TO, 'OrgaLevels', 'orga_level_id'),
			'projects' => array(self::HAS_MANY, 'Projects', 'plant_id'),
			'ittools' => array(self::HAS_MANY, 'ItTools', 'plants_id'),
			'machines' => array(self::HAS_MANY, 'Machines', 'plant_id'),
			'productPlants' => array(self::HAS_MANY, 'ProductPlants', 'plant_id'),
			'bookedHours' => array(self::HAS_MANY, 'BookedHours', 'plants_id'),
			'contacts' => array(self::HAS_MANY, 'PlantsContacts', 'plants_id'),
			'capex_projects' => array(self::HAS_MANY, 'CapexProjects', 'plant_id'),
			'parent_plants' => array(self::BELONGS_TO, 'Plants', 'parent_plants_id'),
			'children' => array(self::HAS_MANY, 'Plants', 'parent_plants_id'),
			'implementations' => array(self::HAS_MANY, 'Implementations', 'plants_id'),
			// add a computed virtual member
			'sum_target' => array(self::STAT, 'Projects', 'plant_id', 'select' => 'SUM(cost_target)'), // can also be MIN(TaW) or SUM, MAX, AVG, COUNT
			'sum_actual' => array(self::STAT, 'Projects', 'plant_id', 'select' => 'SUM(cost_actual)'), // can also be MIN(TaW) or SUM, MAX, AVG, COUNT
			'ProjectCount' => array(self::STAT, 'Projects', 'plant_id', 'select' => 'COUNT(id)'),
		);
	}

	// the following function behave almost as relations but allow us
	// to use parameters of the current instance to properly select the items

	// sub-organization(s) are all those elements that are fully enclosed in this
	// items L-R interval
	public function getSuborga() {
		return self::findAll("rgt<$this->rgt AND lft>$this->lft");
	}

	// super-organization(s) are all those elements that fully enclosed with their 
	// L-R interval this item's scope
	public function getSuperorga() {
		return self::findAll("rgt>$this->rgt AND lft<$this->lft");
	}

	// get direct super orga unit by search all super units and sorting them by 
	// decending 'lft' attribute (to get the direct parent)
	public function getParent() {
		return self::find("rgt>$this->rgt AND lft<$this->lft ORDER BY lft DESC");
	}
	
	// get the division level object this object belongs to $this element
	public function getDivision() {
		return self::find("rgt>:rgt AND lft<:lft AND orga_level_id=:orga_level", 
			['rgt' => $this->rgt , 'lft' => $this->lft, 'orga_level' => Plants::division]
		);
	}
	// get the BU-level plant object that "owns" this element
	public function getBu() {
		return self::find("rgt>:rgt AND lft<:lft AND orga_level_id=:orga_level", 
			['rgt' => $this->rgt , 'lft' => $this->lft, 'orga_level' => Plants::BU]
		);
	}

	// get all sub orga elements of a certain orga_level
	private function getAllSiblings($orga_level) {
		return self::findAll(":rgt<$this->rgt AND :lft>$this->lft AND orga_level_id=:orga_level",
			['rgt' => $this->rgt , 'lft' => $this->lft, 'orga_level' => $orga_level]
		);
	}

	/* build the L-R data set for this model
	 */
	static public function buildLR() {
		// local helper for recurisve assignment of L,R numbers
		function walk($thisitem, $left=1) {
			// assign this items value
			$thisitem->lft = $left;
			foreach ($thisitem->children as $item) {
				// skip items with self reference
				if ($item->id == $item->parent_plants_id)
					continue;
				$left = walk($item, $left+1);
			}
			$thisitem->rgt = $left+1;
			if (!$thisitem->save())
				Yii::log(json_encode($thisitem->errors));

			return $thisitem->rgt;
		}

		// build the LR tree for all root models
		$models = Plants::model()->findAll('id = parent_plants_id');
		foreach ($models as $model) {
			// recursively tag the items with proper lft, rgt values
			walk($model);
		}
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'longname' => 'Longname',
			'region' => 'Region',
			'city' => 'City',
			'country' => 'Country',
			'country_code' => 'Country Code',
			'local_currency' => 'Local Currency',
			'order_type' => 'Order Type',
			'cost_level' => 'Cost Level',
			'purpose' => 'Purpose',
			'latitude' => 'Latitude',
			'longitude' => 'Longitude',
			'ru' => 'Reporting Unit',
			'parent_plants_id' => 'Parent Plant',
			'L2ID' => 'L2ID',
			'active' => 'Active',
			'valid_from' => 'Valid from',
			'valid_until' => 'Valid until',
			// it seems that we can also assign labels to virtal members
			'ProjectCount' => 'Projects',
			'sum_target' => 'Cost Target',
			'lft' => 'Left',
			'rgt' => 'Right',
			'orga_level_id' => 'Orga Level',
		);
	}

	/**
	 * Define the so-called named scopes, i.e. preconfigured serach filters.
	 * The scope 'active' can be appended as follows Plants::model()->scopeActive()->findAll();
	 * eg. Plants::model()->active()
	 */
	public function scopes()
	{
		return array(
			'active' => [
				'condition' => 'active = 1',
			],
			'parent' => [
				'condition' => 'id = parent_plants_id',
			],
			'plants' => [
				'condition' => 'orga_level_id = '.Plants::plant,
			]
		);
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
		// @todo Please modify the following code to remove attributes that should not be searched.

		$criteria = new CDbCriteria;
		$criteria->order = 'name ASC';

		$criteria->compare('id', $this->id);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('longname', $this->longname, true);
		$criteria->compare('region', $this->region, true);
		$criteria->compare('city', $this->city, true);
		$criteria->compare('country', $this->country, true);
		$criteria->compare('country_code', $this->country_code, true);
		$criteria->compare('local_currency', $this->local_currency, true);
		$criteria->compare('order_type', $this->order_type, true);
		$criteria->compare('cost_level', $this->cost_level, true);
		$criteria->compare('purpose', $this->purpose, true);
		$criteria->compare('latitude', $this->latitude, true);
		$criteria->compare('longitude', $this->longitude, true);
		$criteria->compare('ru', $this->ru, true);
		$criteria->compare('parent_plants_id', $this->parent_plants_id, true);
		$criteria->compare('L2ID', $this->L2ID, true);
		$criteria->compare('active', $this->active, true);
		$criteria->compare('valid_from', $this->valid_from, true);
		$criteria->compare('valid_until', $this->valid_until, true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Plants the static model class
	 */
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}

	/* Same as getDivisions() but prepends the entries "all" and "MPS" */
	public static function getDivisionsFilter() : array {
		return array_merge(['all', 'MPS'], self::getDivisions());
	}

	/** return an array of all divisions as extracted from the database 
	 * The function is a shorthand for filterColumns to get all divisions
	 */
	public static function getDivisions() : array {
		return self::filterColumn("all", "name", self::division);
	}

	/* return an array of all foreseen currencies */
	public static function getCurrencies() : array {
		return ['EUR', 'CAD', 'NZD', 'GBP', 'USD', 'BRL', 'DKK', 'INR', 'PLN', 'CZK', 'CHF', 'RUB', 'CNY'];
	}

	/* return an array of all foreseen order processing types */
	public static function getOrderTypes() : array {
		return ['CTO', 'CTO/ETO', 'ETO', 'ETO/Project', 'Project'];
	}

	/* return an array of all foreseen cost level types */
	public static function getCostLevelTypes() : array {
		return array('LC', 'HC');
	}

	public function getProjectCount()
	{
		return count($this->projects);
	}

	/**
	 * @return array of key-values to be used e.g. with a dropDownList to select from proper
	 * values to be passed to Plants::filter()
	 */
	static public function listFilter() : array {
		$result = ['all' => 'all'];
		foreach (['MPS', 'SPS'] as $item)
			$result[$item] = $item;
		foreach (self::getDivisionsFilter() as $item)
			$result[$item] = $item;
		foreach (self::getOrderTypes() as $item)
			$result[$item] = $item;
		foreach (self::getCostLevelTypes() as $item)
			$result[$item] = $item;

		return $result;
	}

	/**
	 * Select entities of type Plants efficiently by a selector logic call "filter". 
	 * The string-typed filters shall make it simple to select subsets from the table.
	 * There are two basic concepts for filtering, selecting the hierarchical scope e.g. a
	 * 	- all plants of a division
	 *  - all plants on a organizational (hierarchy) level such as plants, divisions
	 * as well as per-record based properties such as 
	 * 	- all plants in region EMEA
	 *  - all plants of order_type ETO
	 * 
	 * The following strings are handle
	 * - general quantors: all, allprod (all without Hygiene), SPS, MPS, inactive, none 	
	 * - name of enclosing organization accoring the the data structure espacially
	 * 	- function names: currently only GP and GSC
	 * 	- division names: (three letter abbrivation)
	 * 	- BU names (full name)
	 *  - number of the id: select exactly this plant (if it exists and has a matching orga_level)
	 * - peer groups (CTO, ETO, Project), LC, HC into subsects of plants
	 * - optionally: other criteria (not yet defined, e.g. regions)
	 * 
	 * If the filter is not recognized, the function returns a proper CDbCriteria that finds nothing
	 * 
	 * This function is a fully refactored version of getIdsFromClassification for better 
	 * performance with (L,R) data model. Use this function as core functions in driver 
	 * function filterXXX that implement convenient access to specific filter.
	 * 
	 * @param $filter string containing the filter specification, defaults to all
	 * @param $level [mixed] Either an int (as orga_level_id) or an array of orga_level_ids. 
	 *   Filter fill only select entries on the given level(s). Defaults to null selects all levels.
	 *
	 * @return an instance of CDbCriteria properly configured for find and dataProviders 
	 *  	on the model Plants 
	 * 
	 * @TODO The functions needs ajustments to properly work with MPS and SPS in case the database
	 * is changed.
	 */
	static public function filter(string $filter="all", $level=null) : CDbCriteria {
		// collect the conditions in an object
		$criteria = new CDbCriteria;
		$criteria->order = "name ASC";	

		// evaluate quantors a priori
		if ($filter === "all" || $filter === "active")
			$criteria->compare('active', '1');
			
		if ($filter === "inactive")
			$criteria->compare('active', '0');

		if ($filter === "allprod" || $filter === "active")
			$criteria->compare('active','1')->compare('parent_plants_id', '<>98');

		if ($filter === "MPS")
			$criteria->addColumnCondition(["active" => 1, "purpose" => "MPS"]);

		if ($filter === "SPS")
			$criteria->addColumnCondition(["active" => 1, "purpose" => "SPS"]);

		// test if filter is the name of a hierarchy element in the table
		$item = Plants::model()->findByAttributes(['name' => $filter]);
		if ($item !== null) {
			// if it is, filter for all its childs
			$criteria->addCondition("active=1 AND lft>$item->lft AND rgt<$item->rgt"); 
		}

		// thirdly test if $classification is a proper cost_level or order_type
		if (in_array($filter, self::getOrderTypes())) {
			$criteria->addColumnCondition(['active' => 1, 'order_type' => $filter]);
		}
		if (in_array($filter, self::getCostLevelTypes())) {
			$criteria->addColumnCondition(['active' => 1, 'cost_level' => $filter]);
		}

		// if filter is a number, we use it as primary key (i.e. in id column)
		if ((int)$filter > 0)
			$criteria->addColumnCondition(['id' => $filter]);
	
		// the last condition: if nothing was configured, we define the "none" filter
		if ($filter === "none" || $criteria->condition == "")
			$criteria->addCondition('FALSE');
	
		// limit search to the selected levels, if unset no additional condition is introduced
		if ($level !== null) {
			if (is_array($level))
				$criteria->addInCondition('orga_level_id', $level);
			else 
				$criteria->addColumnCondition(['orga_level_id' => $level]);
		}

		return $criteria;
	}

	/** filterKeyValue is the core function for extracting arbitraray key-value key-value pairs
	 *  where the key is the id of the entity and the value is the specific data of the model
	 *  This can be used e.g. for filling options for dropDownLists (shorthand for CHtml::listData)
	 *  @param $filter string selector as defined in the filter() function
	 *  @param $column name of the data column to extract. the column name must be readable 
	 * 			from model instances of type Plants
	 *  @param $level as defined in filter()
	 *  @return array with key => column pairs
	 */
	static public function filterKeyValue(string $filter, string $key, string $value, $level=null) {
		$plants = Plants::model()->findAll(self::filter($filter, $level));
		return array_combine(
			array_column($plants, $key),
			array_column($plants, $value)
		);
	}

	/** FilterColumn uses $filterKeyValue to create a mapping from the primary key 'id' to selected 
	 *  column e.g. for filling options for dropDownLists (shorthand for CHtml::listData)
	 *  @param $filter string selector as defined in the filter() function
	 *  @param $column name of the data column to extract. the column name must be readable 
	 * 			from model instances of type Plants
	 *  @param $level as defined in filter()
	 *  @return array with id => column pairs
	 */
	static public function filterColumn(string $filter, string $column, $level=null) {
		return self::filterKeyValue($filter, 'id', $column, $level);
	}

	/**
	 * A shorthand for directly receiving a dataProvider object with the same syntax 
	 * as used for the filter() function.
	 * @param $filter as defined in filter()
	 * @param $level as defined in filter()
	 * @param $options additional settings for the CDbCriteria object to be merged 
	 * 		with those from the filter() function. The criteria part is overwritten where e.g. the
	 *      pagination can be configured in $options
	 */
	static public function filterDataProvider(string $filter, $level=null, $options=[]) {
		$options['criteria'] = Plants::filter($filter, $level);
		return new CActiveDataProvider('Plants', $options);
	}


	/**
	 * The source of the function is almost a plain copy of the filter() but the column fields
	 * are prefixed with the table alias to be used in search operations that undergo a 
	 * LEFT JOIN where the plants model is JOINED to another model e.g. projects
	 * 
	 * The idea is to create in a similar way a function "join" that also returns a CDbCriteria
	 * instance that can be used together with other models to filter elements having 
	 * certain data in plants
	 * also, we want to refactor the set-based queries from the ClassificationEx functions 
	 */
	static public function filterJoin(string $filter, $level=null) {
		$criteria = new CDbCriteria;
		$criteria->with = ['plant'];
		$criteria->together = true;

		// evaluate quantors a priori
		if ($filter === "all" || $filter === "active")
			$criteria->addCondition('plant.active=1');
			
		if ($filter === "inactive")
			$criteria->addCondition('plant.active=0');


		if ($filter === "MPS")
			$criteria->addColumnCondition(["plant.active" => 1, "plant.purpose" => "MPS"]);

		if ($filter === "SPS")
		$criteria->addColumnCondition(["plant.active" => 1, "plant.purpose" => "SPS"]);

		// test if filter is a hierarchy element in the table
		$item = Plants::model()->findByAttributes(['name' => $filter]);
		if ($item !== null) {
			// if it is, filter for all its childs
			$criteria->addCondition("plant.active=1 AND plant.lft>$item->lft AND plant.rgt<$item->rgt");
		}

		// thirdly test if $classification is a proper cost_level or order_type
		if (in_array($filter, self::getOrderTypes())) {
			$criteria->addColumnCondition(['plant.active' => 1, 'plant.order_type' => $filter]);
		}
		if (in_array($filter, self::getCostLevelTypes())) {
			$criteria->addColumnCondition(['plant.active' => 1, 'plant.cost_level' => $filter]);
		}

		// if filter is a number, we use it as primary key (i.e. in id column)
		if ((int)$filter > 0)
			$criteria->addColumnCondition(['plant.id' => $filter]);

		// the last condition: if nothing was configured, we define the "none" filter
		if ($filter === "none" || $criteria->condition == "")
			$criteria->addCondition('FALSE');
	
		// limit search to the selected levels, if unset no additional condition is introduced
		if ($level !== null) {
			if (is_array($level))
				$criteria->addInCondition('plant.orga_level_id', $level);
			else 
				$criteria->addColumnCondition(['plant.orga_level_id' => $level]);
		}

		return $criteria;		
	}


	/**
	 * sum the saving objective (which is a KPI with ID=128) for this plants until end of the given year 
	 * Do not mixup this function with getSavingsTarget which computes the savings target of projects
	 * for this plant
	 * @param $year: The end-year (including this end year) until which saving targets are accumulated
	 * @return the saving target for the given year or 0 if the entry cannot be found
	 * 
	 * @todo: Consider to refactor this function in a generalized method in PlantKpi model. let the Kpi-model
	 *        Execute different statistical query e.g. sum over one or multiple years, over plant or plant 
	 * 		  groups, for one or multiple KPIs. Let the user choose which aggregation shall be empolyed
	 *        SUM, MIN, MAX, AVERAGE. Implement the computation entirely in the database.
	 */
	public function getCostSavingTarget($year)
	{
		return PlantKpi::getKpiAggregation('sum', Kpi::saving_target, $this->id, range(1900, $year));
	}

	/* compute the sum of targeted savings; on DoI5 we take actual savings into account */
	public function getSavingsTarget()
	{
		$target = 0;
		foreach ($this->projects as $prj) {
			$target += $prj->getSavingsValue();
		}
		return $target;
	}

	/* compute all savings before the end of the given year */
	public function getSavingsTargetForYear($year)
	{
		// sum for all savings with end-date in $year (e.g. for year=2020, end date is 31.12.2020)
		$var_sum = 0;
		$year += 1;	// we want the first day of the next year as end date
		$projects = Projects::model()->findAll(array(
			'condition' => 'plant_id=:plant_id AND end_date < :date',
			'params' => array(':plant_id' => $this->id, ':date' => "$year-01-01"), //"$year-12-31"),
		));
		foreach ($projects as $prj)
		{
			if ($prj->doi == 5)
				$var_sum += $prj->cost_actual;
			else
				$var_sum += $prj->cost_target;
		}
		return $var_sum;
	}

	public function getTargetDoi1()
	{
		$value = 0;
		foreach ($this->projects as $prj) {
			if ($prj->doi == 1)
				$value += $prj->cost_target;
		}
		return $value;
	}

	public function getTargetDoi2()
	{
		$value = 0;
		foreach ($this->projects as $prj) {
			if ($prj->doi == 2)
				$value += $prj->cost_target;
		}
		return $value;
	}

	/* We have an optional parameter until_year to restrict the query to projects before the end of that year
	 */
	public function getTargetDoi3($until_year = null)
	{
		$value = 0;
		foreach ($this->projects as $prj) {
			if ($prj->doi == 3)
				if ($until_year == null) {
					$value += $prj->cost_target;
				} else {
					if (strtotime($prj->end_date) <= strtotime("$until_year-12-31"))
						$value += $prj->cost_target;
				}
		}
		return $value;
	}

	public function getTargetDoi4()
	{
		$value = 0;
		foreach ($this->projects as $prj) {
			if ($prj->doi == 4)
				$value += $prj->cost_target;
		}
		return $value;
	}

	public function getTargetDoi5()
	{
		$value = 0;
		foreach ($this->projects as $prj) {
			if ($prj->doi == 5)
				$value += $prj->cost_actual;
		}
		return $value;
	}

	public function getSavingsActual()
	{
		$value = 0;
		foreach ($this->projects as $prj) {
			$value += $prj->cost_actual;
		}
		return $value;
	}

	/**
	 * Return the name of the divison if the entitiy is 
	 * part of a division
	 */
	public function getDivisionName(string $default="N/A") : string {
		$division = self::getDivision();
		if ($division)
			return $division->name;
		else
			return $default;
	}

	/**
	 * Return the name of the divison if the entitiy is 
	 * part of a division
	 */
	public function getBUName(string $default="N/A") : string {
		$bu = self::getBu();
		if ($bu)
			return $bu->name;
		else
			return $default;
	}	

	/**
	 * Determine if a plant has children entities associated
	 *
	 * @param integer $plantId
	 * 
	 * @return boolean
	 */
	public function plantHasChildren(int $plantId): bool
	{
		if ($this->findAllByAttributes(['parent_plants_id' => $plantId]) > 1) {
			return true;
		}

		return false;
	}

	/**
	 * Determine the number of locations of factories
	 * This KPI measures the current size of the production network 
	 * - counting the number of plants (orga_level = plant)
	 * - with distinct legal entity names (longname)
	 * - active set to 1 (i.e. is active)
	 * - corrected by the global constant plantNumberCorrection
	 * @return number of plants
	 */
	static public function getLocationCount() {
		// counting distinct items for the entry longname did not work with CDbCriteria

		return count(Plants::Model()->findAllBySql(
				"SELECT DISTINCT longname FROM plants WHERE active=1 ".
				"AND orga_level_id=".self::plant)) 
			+ Pmp::config('plantNumberCorrection');	// global production correction factor
	}
}
