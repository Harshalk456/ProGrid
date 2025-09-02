<?php

/**
 * This is the model class for table "usecases".
 *
 * The followings are the available columns in table 'usecases':
 * @property integer $usecases_id
 * @property string $name
 * @property string $description
 * @property string $department
 * @property string $tags
 * @property string $data_url
 * @property string $related_program
 * @property string $digi_stage
 * @property string $business_value
 * @property string $business_effort
 * @property string $production_cost
 * @property string $time
 * @property string $quality
 * @property string $flexibility
 * @property string $sustainability
 * @property string $scope
 * @property int $total_potential
 *
 * The followings are the available model relations:
 * @property UsecasesUsecases[] $usecasesUsecases
 * @property UsecasesUsecases[] $usecasesUsecases1
 */
class Usecases extends CActiveRecord
{
	public $department = "";
	public $scope = "";

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'usecases';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('name, description, digi_stage', 'required'),
			array('data_url, department, tags, related_program, business_value, business_effort, scope, total_potential', 'safe'),
			array('production_cost, time, quality, flexibility, sustainability', 'numerical', 'integerOnly' => true),
			array(
				'data_url', 
				'match', 
				'pattern' => '/^[a-zA-Z0-9\:\/_?\.\%\~\,\-!\&\+\=]+$/',
				'message' => 'The field contains forbidden characters. Allowed characters: :/_?.%~,-!&+='
            ),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('usecases_id, name, description, department, data_url, related_program, digi_stage, business_value, business_effort, production_cost, time, quality, flexibility, sustainability, scope, total_potential', 'safe', 'on' => 'search'),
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
			'source' => array(self::HAS_MANY, 'UsecasesUsecases', 'src_usecases_id'),
			'destination' => array(self::HAS_MANY, 'UsecasesUsecases', 'dest_usecases_id'),
			'implementations' => array(self::MANY_MANY, 'implementations', 'usecases_implementations(implementations_id, usecases_id)'),
			'projects' => array(self::MANY_MANY, 'projects', 'projects_usecases(projects_id, usecases_id)'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'usecases_id' => 'Usecases',
			'name' => 'Name',
			'description' => 'Description',
			'department' => 'Department',
			'tags' => 'Tags',
			'data_url' => 'Data Url',
			'related_program' => 'Related Program',
			'digi_stage' => 'Digi Stage',
			'business_value' => 'Business Value',
			'business_effort' => 'Business Effort',
			'production_cost' => 'Production Cost',
			'time' => 'Time',
			'quality' => 'Quality',
			'flexibility' => 'Flexibility',
			'sustainability' => 'Sustainability',
			'scope' => 'Scope',
			'total_potential' => 'Total Potential',
		);
	}

	// map digital maturity levels in digi_stage from value to string
	static public function getMaturityLevel() : array {
		return array(
			'0' => 'Infrastructure',
			'1' => 'Computerization',
			'2' => 'Connectivity',
			'3' => 'Transparency',
			'4' => 'Prediction',
			'5' => 'Prescription',
			'6' => 'Autonomation',
			'A' => 'Automation',
			'E' => 'Education',
			'L' => 'Lean',
			'S' => 'Sustainability',
			'C' => 'Cyber Security',
		);
	}

	// map Kpi impact levels (value) to string
	static public function getKpiImpactLevel() : array {
		return array(
			'0' => 'none',
			'1' => 'low',
			'2' => 'middle',
			'3' => 'high',
		);
	}

	public function getDigiStage()
	{
		$labels = self::getMaturityLevel();
		if (array_key_exists($this->digi_stage, $labels))
			return $labels[$this->digi_stage];
		else
			return "N/A";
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

		$criteria->compare('usecases_id', $this->usecases_id);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('description', $this->description, true);
		$criteria->compare('department', $this->department, true);
		$criteria->compare('data_url', $this->data_url, true);
		$criteria->compare('related_program', $this->related_program, true);
		$criteria->compare('digi_stage', $this->digi_stage, true);
		$criteria->compare('business_value', $this->business_value, true);
		$criteria->compare('scope', $this->scope, true);
		$criteria->compare('total_potential', $this->total_potential, true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Usecases the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
     * Transform data before savings; here we map array valued elements to 
	 * JSON strings for storing it in the database
     *
     * @return void
     */
    public function beforeSave()
    {
		// before saving the data entry we need to serialize the role array into json string
		if ($this->department == "")
			$this->department = [];
		$this->department = json_encode($this->department);
		if ($this->scope == "")
			$this->scope = [];
		$this->scope = json_encode($this->scope);

        return parent::beforeSave();
	}
	
	public function afterFind() {
		// if the conversion failed, we assign an empty array instead
		$this->department = json_decode($this->department) ?? [];
		// legacy data might be stored as plain strings
		$this->scope = json_decode($this->scope) ?? [];

		return parent::afterFind();
	}

	/*
	 * return an array with the available options for the data field departments
	 */
	public static function getDepartments() {
		return ['Machining', 'Assembly', 'Testing', 'Warehouse', 'Planning', 'Maintenance', 'Other', 'Plant', 'Global'];
	}

	/*
	 * return an array with the available options for the data field scope
	 */
	public static function getScopes() {
		return ['CTO', 'ETO', 'Projects', 'LC', 'HC', 'Digitalization', 'Collaboration', 'Automation', 'Education', 'Lean', 'Security', 'Mandatory'];
	}

	public static function getGlobalSavingPotential($digi_stage = null) {
		$condition = "1";	// base condition which can be easily appended with " AND x=y" statements
		// setup the parametric query based on the setting above
		if ($digi_stage)
			$condition.=" AND digi_stage=$digi_stage";
		$criteria = new CDbCriteria(array(
			'select' => "sum(total_potential) as result",
			'condition' => $condition,
		));		
		// we need an instance of this class to access the respective model information, i.e. the table scheme
		$rows = Usecases::model()->dbConnection->commandBuilder->createFindCommand(Usecases::model()->tableSchema, $criteria)->queryAll();

		// the result is a matrix but with only one element 
		return $rows[0]["result"] ?? 0;	// we set the result to 0 (default) if the query results in null
	}

	public function isStandalone() {
		if (count($this->destination) == 0 && count($this->source) == 0)
			return true;
		else
			return false;
	}
	
	public function isRoot() {
		if (count($this->destination) == 0 && count($this->source) > 0)
			return true;
		else
			return false;
	}

	/** 
	 * recursively travers the usecase dependency list and return all 
	 * dependent usecases and relations in the lists
	 * @param $usecase_list an array of Usecases instances to which the function appends usecases
	 * @param $relation_list an array of relation (UsecasesUsescases) objects to which the function appends
	 */
	public function traverseDependent(&$usecase_list, &$relations_list) {
		// add the current use case to the list
		$usecase_list[] = $this;
		// loop through all dependend usecases and execute the same
		foreach ($this->source as $uc) {
			// skip usecases that are already found
			if (in_array($uc, $usecase_list))
				continue;
			// recursively continue traversal
			$uc->destUsecases->traverseDependent($usecase_list, $relations_list);
			// store the relations of the dependency
			if (in_array($uc, $relations_list))
				continue;
			$relations_list[] = $uc;
		}
	}

	/**
	 * Same as traverseDependent but following the relations in opposite direction to load presessors
	 * @param $usecase_list an array of Usecases instances to which the function appends usecases
	 * @param $relation_list an array of relation (UsecasesUsescases) objects to which the function appends

	 */
	public function traversePrerequisits(&$usecase_list, &$relations_list) {
		// add the current use case to the list
		$usecase_list[] = $this;
		// loop through all dependend usecases and execute the same
		foreach ($this->destination as $uc) {
			// skip usecases that are already found
			if (in_array($uc, $usecase_list))
				continue;
			// recursively continue traversal
			$uc->srcUsecases->traversePrerequisits($usecase_list, $relations_list);
			// store the relations of the dependency
			if (in_array($uc, $relations_list))
				continue;
			$relations_list[] = $uc;
		}
	}

	public function getScopeText() {
		if (is_array($this->scope))
			return implode(", ", $this->scope);
	}

	public function getDepartmentText() {
		if (is_array($this->department))
			return implode(", ", $this->department);
	}
}
