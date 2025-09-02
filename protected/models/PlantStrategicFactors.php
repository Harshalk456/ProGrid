<?php

/**
 * This is the model class for table "plant_strategic_factors".
 *
 * The followings are the available columns in table 'plant_strategic_factors':
 * @property integer $plant_strategic_factor_id
 * @property integer $plant_id
 * @property integer $strategic_factor_id
 * @property integer $year
 * @property integer $month
 * @property string $value
 *
 * The followings are the available model relations:
 * @property Plants $plant
 * @property StrategicFactors $strategicFactor
 */
class PlantStrategicFactors extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'plant_strategic_factors';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('plant_id, strategic_factor_id, year, value', 'required'),
			array('plant_id, strategic_factor_id, year, month', 'numerical', 'integerOnly' => true),
			// validate uniqueness of the combination of the four attributes
			array('plant_id+strategic_factor_id+year+month', 'application.extensions.uniqueMultiColumnValidator'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('plant_strategic_factor_id, plant_id, strategic_factor_id, year, month, value', 'safe', 'on' => 'search'),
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
			'strategicFactor' => array(self::BELONGS_TO, 'StrategicFactors', 'strategic_factor_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'plant_strategic_factor_id' => 'Plant Strategic Factor',
			'plant_id' => 'Plant',
			'strategic_factor_id' => 'Strategic Factor',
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

		$criteria->compare('plant_strategic_factor_id',$this->plant_strategic_factor_id);
		$criteria->compare('plant_id',$this->plant_id);
		$criteria->compare('strategic_factor_id',$this->strategic_factor_id);
		$criteria->compare('year',$this->year);
		$criteria->compare('month',$this->month);
		$criteria->compare('value',$this->value,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return PlantStrategicFactors the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/** return a formated results for the site strategic factor with $id for $plant_id */
	static public function namedSfValue($id, $plant_id)
	{
		$items = PlantStrategicFactors::model()->findAllByAttributes(['strategic_factor_id' => $id, 'plant_id' => $plant_id], ['order' => 'year DESC']);
		if (count($items)) {
			return "<b>" . $items[0]->value . "</b>";
		}
		return "N/A";
	}
}
