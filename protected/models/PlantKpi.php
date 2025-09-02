<?php

/**
 * This is the model class for table "plant_kpi".
 *
 * The followings are the available columns in table 'plant_kpi':
 * @property integer $id
 * @property integer $plants_id
 * @property integer $kpi_id
 * @property integer $year
 * @property integer $month
 * @property double $value
 *
 * The followings are the available model relations:
 * @property Plants $plants
 */
class PlantKpi extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'plant_kpi';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('plants_id, kpi_id, year, value', 'required'),
			array('plants_id, kpi_id, year, month', 'numerical', 'integerOnly' => true),
			// validate uniqueness of the combination of the four attributes
			array('plants_id+kpi_id+year+month', 'application.extensions.uniqueMultiColumnValidator'),
			array('value', 'numerical'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, plants_id, kpi_id, year, month, value', 'safe', 'on' => 'search'),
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
			'plants' => array(self::BELONGS_TO, 'Plants', 'plants_id'),
			'kpi' => array(self::BELONGS_TO, 'Kpi', 'kpi_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'plants_id' => 'Plants',
			'kpi_id' => 'KPI',
			'year' => 'Year',
			'month' => 'Month',
			'value' => 'Value',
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

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('plants_id',$this->plants_id);
		$criteria->compare('kpi_id',$this->kpi_id);
		$criteria->compare('year',$this->year);
		$criteria->compare('month',$this->month);
		$criteria->compare('value',$this->value);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return PlantKpi the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * Create or update the PlantKpi that matches the given $kpi_id, $plants_id, $year, and $month
	 * with value 
	 * @param $onlyUpdate: set to true to prevent this function from creating new records
	 * @return the id of the record changed or created, null if the operations failed (e.g. because validation failed)
	 */
	static function setValue(int $kpi_id, int $plants_id, int $year, int $month, $value, bool $updateOnly=false) : int {
        // first, try to load a matching kpi before generating a new one
        $target = PlantKpi::model()->findByAttributes(['kpi_id' => $kpi_id, 'month' => $month, 'year' => $year, 'plants_id' => $plants_id]);
		// or create a new one, if no match entry can be found
		if (!isset($target)) {
			if ($updateOnly == true)
				return null;
            $target = new PlantKpi;
        	$target->plants_id = $plants_id;
        	$target->kpi_id = $kpi_id;
        	$target->year = $year;
			$target->month = $month;
		}
		// assign the actual value
        $target->value = $value;
        
        if ($target->save()) 
			return $target->id;

		return null;
	}

	/**
	 * Delete the KPI that matches the combination of KPI-id, plants, year, and month
	 *
	 * @return the id of the record was deleted, null if the record was not found
	 */
	static function dropValue(int $kpi_id, int $plants_id, int $year, int $month) : int {
        // first, try to load a matching kpi before generating a new one
        $target = PlantKpi::model()->findByAttributes(['kpi_id' => $kpi_id, 'month' => $month, 'year' => $year, 'plants_id' => $plants_id]);
		// or create a new one, if no match entry can be found
		if (!isset($target)) {
			return null;
		}
		// store the records id to be return if deletion succeds		
		$result = $target->id;

		// assign the actual value
		if ($target->delete())
			return $result;

		return null;
	}

	/**
	 * compute and return the sum of a given Kpi, identified by an applicate filter array 
	 * we also apply some formatting although this is not a perfect separation of model and view
	 * 
	 * Remark: This function is deprecated as it is only used by a PoC site, which is discontinued
	 */
	static function getKpiSum($filter)
	{
		$data = PlantKpi::model()->findAllByAttributes($filter);
		$sum = 0;
		foreach ($data as $d) 
			$sum +=$d->value;
		if ($sum > 1e9)
			return sprintf("%6.3f Mrd.", $sum/1e9);
		if ($sum > 1e5)
			return sprintf("%6.3f Mio.", $sum/1e6);
		return $sum;
	}

	/**
	 * Generate the string for the condition statement for getKpiAggregation and getKpiAggregationGroup
	 * from the mixed variables
	 * @param $plants, $kpis, $years, $months [mixed] as specified in getKpiAggregation()
	 * @return the condition string for SQL or null if the parameters are not consistent
	 */
	static private function aggregatorConditionBuilder($plants, $kpis, $years, $months) {
		// prepare the condition for the aggregator for the query
		$condition = '1';	// init the where condition with a true condition such that we can always append " AND x>1" ...
		// if plant parameter is omitted (e.g. null), we need to limit the search to active plants
		if ($plants === null) 
			$plants = Plants::filterColumn("all", 'id', Plants::plant);
		if (is_numeric($plants))
			$condition.= " AND plants_id=$plants";
		else if (is_string($plants))
			$plants = Plants::filterColumn($plants, 'id', Plants::plant);
		if (is_array($plants) && count($plants) === 0)
			return null;
		if (is_array($plants)) 
			$condition.= " AND plants_id IN (".implode(",", $plants).")";

		if (is_numeric($years))
			$condition.= " AND year=$years";
		if (is_array($years) && count($years) === 0)
			return null;
		if (is_array($years)) 
			$condition.= " AND year IN (".implode(",", $years).")";

		if (is_numeric($kpis))
			$condition.= " AND kpi_id=$kpis";
		if (is_array($kpis) && count($kpis) === 0)
			return null;
		if (is_array($kpis)) 
			$condition.= " AND kpi_id IN (".implode(",", $kpis).")";

		if (is_numeric($months))
			$condition.= " AND month=$months";
		if (is_array($months) && count($months) === 0)
			return null;
		if (is_array($months)) 
			$condition.= " AND month IN (".implode(",", $months).")";

		return $condition;
	}

	/**
	 * This helper function simplifies aggregation of KPIs from the database
	 * @param $aggregator is either sum, min, max, avg, count 
	 * @param $kpis select the kpi to aggregate with the same syntax as plants. eiter all (null), 
	 * 		  a specfic kpi (int value), or a list (array if ints)
	 * @param $plants [mixed] select the plant by id or selector, where null correspond to all active 
	 *        plants, a single numeric value to a specific plant, a string must be a valid selector for
	 * 		  Plants::filter(), and an array of ints to the plants_id in that list
	 * @param $years selects years in the same way as plants above: either all, a specific, or a given list
	 * @param $months selects the months to handle. Syntax is same as for plants and years. null 
	 * 		  specifies all month, a certain value the given month, and array a list of month.
	 * 		  In contrast to the other values, month defaults to 0 (not null), i.e. by default we
	 *        search for entries with month==0 (i.e. annual KPIs). If month shall be any, one must 
	 * 		  set the parameter explicitly to null.
	 * 
	 * If an empty array is passed for any selector ($kpis, $plants, $years, $month), the function returns 0
	 *        
	 * @return the function always returns a single number. The result is 0 if the filters cannot determine items or if the aggregation function is unknown.
	 * 
	 * Remark: In the current form, this function works only well for KPIs which month value is 0
	 * 		   as otherwise multiple instances might be aggregated
	 * @TODO:  The function creates a database error if empty arrays are passed for kpis, plants, years
	 */ 
	static function getKpiAggregation($aggregator='sum', $kpis=null, $plants=null, $years=null, $months=0) : float
	{
		$result = 0;
		// check for allowed aggregation function
		if (!in_array($aggregator, ['sum','min','max','avg','count']))
			return $result;

		// prepare the query 
		$condition = self::aggregatorConditionBuilder($plants, $kpis, $years, $months);
		if ($condition === null)
			return $result;

        // setup the parametric query based on the setting above
        $criteria = new CDbCriteria(array(
            'select' => "$aggregator(value) as result",
			'condition' => $condition,
        ));		
        // we use the static instance of the model to access the respective model information, i.e. the table scheme
        $rows = PlantKpi::model()->dbConnection->commandBuilder->createFindCommand(PlantKpi::model()->tableSchema, $criteria)->queryAll();

		// the result is a matrix but with only one element 
		return $rows[0]["result"] ?? 0;	// we set the result to 0 (default) if the query results in null
	}


	/** This function is a variant of the function getKpiAggregation where we allow to group the returned data
	 *  by plants_id, kpi_id, or year. 
	 *  @return an array with key-value pairs mapping the grouped entity to the results of the single aggregation query
	 */
	static function getKpiAggregationGroup($aggregator='sum', $kpis=null, $plants=null, $years=null, $months=0, $group="", $default=0) : array
	{
		$result = [];
		// check for allowed aggregation function
		if (!in_array($aggregator, ['sum','min','max','avg','count']))
			return $result;
		// check for allowed grouping field
		if (!in_array($group, ['','plants','kpi','year']))
			return $result;

		// prepare the query 
		$condition = self::aggregatorConditionBuilder($plants, $kpis, $years, $months);
		if ($condition === null)
			return $result;

        // setup the parametric query based on the setting above
        $criteria = new CDbCriteria(array(
            'select' => "$aggregator(value) as result, plants_id as plants, kpi_id as kpi, year, month",
			'condition' => $condition,
			'group' => $group,
        ));		
        // we use the static instance of the model to access the respective model information, i.e. the table scheme
        $rows = PlantKpi::model()->dbConnection->commandBuilder->createFindCommand(PlantKpi::model()->tableSchema, $criteria)->queryAll();

		// convert the grouped fields into a flat associative array
		if ($group === "year") {
			if (is_array($years))
				$result = array_fill_keys($years, $default);
			else
				$result = [$years => 0];

			foreach ($rows as $row)
				$result[$row['year']] = $row['result'];
		}
		if ($group === "plants") {
			if (is_array($plants))
				$result = array_fill_keys($plants, $default);
			else
				$result = [$plants => 0];

			foreach ($rows as $row)
				$result[$row['plants']] = $row['result'];
		}			
		if ($group === "kpi") {
			if (is_array($kpis))
				$result = array_fill_keys($kpis, $default);
			else
				$result = [$kpis => 0];

			foreach ($rows as $row)
				$result[$row['kpi']] = $row['result'];
		}			
		return $result;	// we set the result to 0 (default) if the query results in null
	}


	/**
	 * the following helper function produre formatted output to be used in dashboards and similar
	 */
	static function getKpiNewest(int $kpi_id, int $plant) {
		return PlantKpi::model()->findAllByAttributes(array('kpi_id' => $kpi_id, 'plants_id' => $plant), array('order' => 'year DESC'));
	}
	
	/**
	 * Get the newest kpi value for given $kpi_id and $plant_id
	 */
	static public function namedKpiValue(int $kpi_id, int $plant) {
		$items = PlantKpi::getKpiNewest($kpi_id, $plant);
		if (count($items))
			return $items[0]->value;
		return 0;
	}

	/**
	 * Get the latest kpi value for a given plant and decorate the output with KPI name and description tooltip 
	 * @param $decimals optional parameter (int) to force formatting of the number of the fractional digits
	 */
	static public function namedKpi(int $kpi_id, int $plant, $decimals=null) {
		$items = PlantKpi::getKpiNewest($kpi_id, $plant);
		$kpi = Kpi::model()->findByPk($kpi_id);
		if (count($items) === 0) {
			// if no entries are found, check the KPI entry
			if (isset($kpi))
				return CHtml::tag('span', array('data-toggle' => 'tooltip', 'title' => $kpi->description), "$kpi->name: N/A");            	
			// also the KPI does not exist; return a placeholder
			return "KPI$kpi_id N/A";
		}
		if (count($items)) {
			// format the value
			if ($decimals !== null)
				$value = number_format($items[0]->value, $decimals);
			else
				$value = $items[0]->value;

			return CHtml::tag('span', array('data-toggle' => 'tooltip', 'title' => $items[0]->kpi->description), 
				$items[0]->kpi->name.': <b>'.$value. "</b> (".$items[0]->year.")".' <i class="icon-info-sign"></i>');
		}
	}

	/**
	 * Determine the year of the latest entry for
	 * @param $kpi_id an actual kpi_id or array of kpi_id with the kpis to look for
	 * @param $plant_id an actual plant_id or array of plant_id with the plants to concider
	 * @return the year of the latest entry or 0 if no entry was found
	 */
	static public function getKpiNewestYear($kpi_id, $plant_id) : int {
		$kpis = PlantKpi::model()->findAllByAttributes([
			'kpi_id' => $kpi_id,
			'plants_id' => $plant_id
		], ['order' => 'year DESC', 'limit' => 1]);
		if (count($kpis)>0)
			return $kpis[0]->year;
		else
			return 0;

	}

	// convert the KPI entry to Euro if the kpi is stored in a LC
	public function getEuroValue() {
		// test if the related values needs conversion
		$kpi = Kpi::model()->findByPk($this->kpi_id);
		if ($kpi->unit != "LC")
			return $this->value;
		$plant = Plants::model()->findByPk($this->plants_id);
		// find a matching conversion
		$er = ExchangeRates::model()->findByAttributes(['year' => $this->year, 'month' => '1', 'VType' => 'Actual', 'CurrCode' => $plant->local_currency]);
		if ($er)
			// convert 
			return $er->AVGY * $this->value;
		else
			return 0;
	}

	// format the current KPI values based on the format that is stored in the KPIs master data
	// this function bridges the unit name stored in the KPI master data table to the type formatters 
	// in PmpFormatter. If there is a match, the formatter is applied. Moreover, a custom mapping of
	// formats is made when there is no general formatter (e.g. to format "LC" as "Cur")
	public function getformatValue() {
		// if no formatting is defined, we return the plain value
		if ($this->kpi->unit == "" || $this->kpi->unit==null)
			return $this->value;
		// look up if we have a proper formatter
		if (method_exists(Yii::app()->format, "format".$this->kpi->unit)) {
			// use this formatter
			$formatter = $this->kpi->unit;
			return Yii::app()->format->$formatter($this->value);
		}
		// for some types we map to formatter
		if ($this->kpi->unit == "%" || strtolower($this->kpi->unit) == "percent") {
			return number_format($this->value * 100, 2)." %";
		}
		// for some types we map to formatter
		if ($this->kpi->unit == "LC") {
			return Yii::app()->format->Cur($this->value);
		}
		return $this->value;
	}
}
