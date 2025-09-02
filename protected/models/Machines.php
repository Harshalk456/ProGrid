<?php

/**
 * This is the model class for table "machines".
 *
 * The followings are the available columns in table 'machines':
 * @property integer $machine_id
 * @property integer $plant_id
 * @property integer $production_technology_id
 * @property string $machine_name
 * @property string $description
 * @property integer $fabrication_year
 * @property string $control_type
 * @property string $windows_version
 * @property integer $is_dnc_connected
 * @property string $cam_system
 * @property integer $original_capex
 * @property integer $width
 * @property integer $length
 * @property string $created_at
 * @property string $updated_at
 *
 * The followings are the available model relations:
 * @property Plants $plant
 * @property ProductionTechnologies $productionTechnology
 * @property MachineTags $tags
 * @property MachineDetails $machineDetails
 */
class Machines extends CActiveRecord
{
	// Machine currency symbol
	const SYMBOL_CURRENCY_EURO = '€';

	// to make plant name searchable in admin view, empty variables need to be initialized and written in snake_case
	public $plant_search = '';
	public $production_technology_search = '';

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'machines';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('plant_id, production_technology_id, machine_name, fabrication_year, control_type, windows_version, is_dnc_connected, cam_system, original_capex, width, length', 'required'),
			array('plant_id, production_technology_id, fabrication_year, is_dnc_connected, original_capex, width, length', 'numerical', 'integerOnly' => true),
			array('description', 'length', 'max' => 250),
			//match any numbers in the format 123-12
			array('updated_at', 'safe', 'on' => 'update'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('machine_id, plant_id, production_technology_id, machine_name, description, fabrication_year, control_type, windows_version, is_dnc_connected, cam_system, original_capex, width, length, created_at, updated_at, plant_search, production_technology_search', 'safe', 'on' => 'search'),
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
			'productionTechnology' => array(self::BELONGS_TO, 'ProductionTechnologies', 'production_technology_id'),
			'tags' => array(self::HAS_MANY, 'MachinesTags', 'machines_id'),
            'machineDetails' => [self::HAS_MANY, 'MachineDetails', 'machines_id'],
			'iiot' => [self::HAS_MANY, 'MachinesIiot', 'machines_id'],
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'machine_id' => 'Machine Id',
			'plant_id' => 'Plant',
			'production_technology_id' => 'Production Technology',
			'machine_name' => 'Machine Name',
			'description' => 'Description',
			'fabrication_year' => 'Fabrication Year',
			'control_type' => 'Control Type',
			'windows_version' => 'Windows Version',
			'is_dnc_connected' => 'Is Dnc Connected',
			'cam_system' => 'CAM System',
			'original_capex' => 'Original CAPEX Value',
			'width' => 'Machine Width',
			'length' => 'Machine Length',
			'created_at' => 'Created At',
			'updated_at' => 'Updated At',
			//Custom labels added
			'max_annual_capacity' => 'Maximum anual capacity with current shift model',
			'utilized_hours' => 'Utilized hours',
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
		$criteria->together = true;
		$criteria->with = array('productionTechnology', 'plant');
		$criteria->order = 'plant.name ASC';

		$criteria->compare('plant.name', $this->plant_search, true);
		$criteria->compare('productionTechnology.activity_name', $this->production_technology_search, true);
		$criteria->compare('plant_id', $this->plant_id);
		$criteria->compare('production_technology_id', $this->production_technology_id, true);
		$criteria->compare('machine_name', $this->machine_name, true);
		$criteria->compare('description', $this->description, true);
		$criteria->compare('fabrication_year', $this->fabrication_year, true);
		$criteria->compare('control_type', $this->control_type, true);
		$criteria->compare('windows_version', $this->windows_version, true);
		$criteria->compare('is_dnc_connected', $this->is_dnc_connected);
		$criteria->compare('cam_system', $this->cam_system, true);
		$criteria->compare('original_capex', $this->original_capex, true);
		$criteria->compare('width', $this->width, true);
		$criteria->compare('length', $this->length, true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * 
	 * @param string $className active record class name.
	 * 
	 * @return Machines the static model class
	 */
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}

	/** 
     * Method used to add the virtual field tagsJson that lists all tags as key-value pairs 
	 *  and encode them as a json string
	 */ 
	public function getTagsJsonString() 
    {
		return json_encode($this->getTagsJson());
	}

    /**
     * Method used to return the machine tags as an array
     *
     * @return array
     */
	public function getTagsJson(): array 
    {
		$result = [];
		// customize here how JSON data is generated either from tags or from the related machiens_iiot record		<------------------------------------
		foreach ($this->iiot as $i => $iiot) {
			if ($iiot->iiotTopic == "MDA") {
				$result["displayName"] = $iiot->displayName;
				$result["iiotDeviceId"] = $iiot->iiotDeviceId;
				$result["building"] = $iiot->building;
				$result["department"] = $iiot->department;
			}
		}

		foreach ($this->tags as $tag) {
			// $result[$tag->key] = $tag->value;
		}
		// $result['plant_id'] = $this->plant_id;
		$result['plant_name'] = $this->plant->name;
		// $result['machine_id'] = $this->machine_id;
		return $result;
	}

	/**
	 * Method that returns all the machines for a certain plant
	 *
	 * @param integer $plantId
	 * @param string $technologyId
	 * 
	 * @return array the records found. An empty array if none
	 */
	public function getAllMachinesForPlants(int $plantId, string $technologyId = "", string $yearFilter = ""): array
	{
        $query = Yii::app()->db->createCommand()
        ->select()
        ->from('machines m')
        ->join('machine_details md', 'md.machines_id = m.machine_id')
        ->where('m.plant_id = :plant_id', [':plant_id' => $plantId]);

        if ($yearFilter) {
            $query ->andWhere('md.year = :year', [':year' => $yearFilter]);
        }

		if ($technologyId) {
            $query->andWhere('m.production_technology_id = :production_technology_id', [':production_technology_id' => $technologyId]);
		} 

        // declaring a variable for the sake of legibility
        $machines = $query
        ->order('m.machine_name ASC')
        ->group('m.machine_name')
        ->queryAll();

		return $machines;
	}

	/**
	 * Method used to get the list of production activities for 
	 * machines for a certain plant
	 *
	 * @param integer $plantId
	 * 
	 * @return array
	 */
	public function getProductionActivitiesForMachinesByPlant(int $plantId): array
	{
		$productionActivities = [];
		$machines = self::model()->findAllByAttributes(array('plant_id' => $plantId));

		foreach ($machines as $machine) {
			$productionActivities[] = $machine->productionTechnology->production_activity;
		}

		return array_unique($productionActivities);
	}

	/**
	 * Get machines for plant list using "IN" query
	 *
	 * @param array $machines
	 * 
	 * @return array
	 */
	public function getMachinesForPlants(array $machines): array
	{
		return Yii::app()->db->createCommand()
        ->select('*')
        ->from('machines m')
        ->where(['in', 'm.plant_id', $machines])
        ->queryAll();
	}

	static public function getMachineTags($dataProvider) {
		// prepare data for export as json string
		$mycols = [
			'machine_id', 
			'machine_name', 
			'plant_id', 
			'plant.name', 
			'tagsJson',
		];
		
		// after generating the data, we provide it as download
		$ex = new YtkExport();
		$ex->dataProvider = $dataProvider;
		$ex->columns = $mycols;
			
		$data = $ex->transformArray();
		$json = [];
		foreach ($data as $id => $line) {
			if ($id === 0)
				$keys = $line;
			else {
				$json[] = array_combine($keys, $line);
			}
		}
		return $json;
	}
}
