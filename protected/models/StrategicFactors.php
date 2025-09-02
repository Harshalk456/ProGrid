<?php

/**
 * This is the model class for table "strategic_factors".
 *
 * The followings are the available columns in table 'strategic_factors':
 * @property integer $strategic_factor_id
 * @property string $shortname
 * @property string $name
 * @property string $description
 * @property string $category
 *
 * The followings are the available model relations:
 * @property PlantStrategicFactors[] $plantStrategicFactors
 */
class StrategicFactors extends CActiveRecord
{
	const SF_network_id = 15;

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'strategic_factors';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('shortname, name, description, category', 'required'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('strategic_factor_id, shortname, name, description, category', 'safe', 'on' => 'search'),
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
			'plantStrategicFactors' => array(self::HAS_MANY, 'PlantStrategicFactors', 'strategic_factor_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'strategic_factor_id' => 'Strategic Factor',
			'shortname' => 'Shortname',
			'name' => 'Name',
			'description' => 'Description',
			'category' => 'Category',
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

		$criteria->compare('strategic_factor_id',$this->strategic_factor_id);
		$criteria->compare('shortname',$this->shortname,true);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('category',$this->category,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return StrategicFactors the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
