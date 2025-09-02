<?php

/**
 * This is the model class for table "projects_kpi".
 *
 * The followings are the available columns in table 'projects_kpi':
 * @property integer $id
 * @property integer $projects_id
 * @property string $kpi
 * @property string $initial
 * @property string $target
 * @property string $achieved
 * @property string $updated
 *
 * The followings are the available model relations:
 * @property Projects $projects
 */
class ProjectsKpi extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'projects_kpi';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('projects_id, kpi, updated', 'required'),
			array('id, projects_id', 'numerical', 'integerOnly' => true),
			array('initial, target, achieved', 'length', 'max' => 512),
			// some attributes shall be numbers for certain KPI types
			array('initial, target, achieved', 'validateKpi'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, projects_id, kpi, initial, target, achieved, updated', 'safe', 'on' => 'search'),
		);
	}

	/**
	 * validator function for the KPI. Some KPIs (for sustainability) require the content (e.g. the 
	 * attributes initial, target, achieved) to be a floating point number
	 */
	public function validateKpi($attribute) {
		// some sustainability KPIs only allow for numeric values
		if (in_array($this->kpi, ['Electric Energy', 'Fossile Energy', 'Water', 'Energy reduction [kWh] p.a.', 'Water reduction [m^3] p.a.',]))
		{
			if (!is_numeric($this->$attribute))
				$this->addError($attribute, "Attribute '$attribute' must be a number for KPI '$this->kpi' but it is equal to '".$this->$attribute."'");
		}
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'projects' => array(self::BELONGS_TO, 'Projects', 'projects_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'projects_id' => 'Projects',
			'kpi' => 'KPI',
			'initial' => 'Initial',
			'target' => 'Target',
			'achieved' => 'Achieved',
			'updated' => 'Updated',
		);
	}

	/** 
	 * provide the list of allowed kpi types
	 */
	static public function getKpis() {
		return array(
			'Productivity',
			'Lead time',
			'Quality',
			'Delivery performance',
			'Space',
			'Inventory',
			'Other',
			// 'CO2',		// deprecated as agreed with Dirk on 15.01.2025
			// 'Electric Energy',		// deprecated as agreed with Dirk on 15.01.2025
			// 'Fossile Energy',		// deprecated as agreed with Dirk on 15.01.2025
			// 'Water',		// deprecated as agreed with Dirk on 15.01.2025
			// 'Waste',
			// 'Pressured Air',
			'Energy reduction [kWh] p.a.',
			'Water reduction [m^3] p.a.',
			'OT Security',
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
		$criteria->compare('projects_id',$this->projects_id);
		$criteria->compare('kpi',$this->kpi,true);
		$criteria->compare('initial',$this->initial,true);
		$criteria->compare('target',$this->target,true);
		$criteria->compare('achieved',$this->achieved,true);
		$criteria->compare('updated',$this->updated,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return ProjectsKpi the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
