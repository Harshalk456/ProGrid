<?php

/**
 * This is the model class for table "enablers_digitechnologies".
 *
 * The followings are the available columns in table 'enablers_digitechnologies':
 * @property integer $enablers_digitechnologies_id
 * @property integer $enablers_id
 * @property integer $digitechnologies_id
 *
 * The followings are the available model relations:
 * @property Enablers $enablers
 * @property Digitechnologies $digitechnologies
 */
class EnablersDigitechnologies extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'enablers_digitechnologies';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('enablers_id, digitechnologies_id', 'required'),
			array('enablers_id, digitechnologies_id', 'numerical', 'integerOnly' => true),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('enablers_digitechnologies_id, enablers_id, digitechnologies_id', 'safe', 'on' => 'search'),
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
			'enablers' => array(self::BELONGS_TO, 'Enablers', 'enablers_id'),
			'digitechnologies' => array(self::BELONGS_TO, 'Digitechnologies', 'digitechnologies_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'enablers_digitechnologies_id' => 'Enablers Digitechnologies',
			'enablers_id' => 'Enablers',
			'digitechnologies_id' => 'Digitechnologies',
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

		$criteria->compare('enablers_digitechnologies_id',$this->enablers_digitechnologies_id);
		$criteria->compare('enablers_id',$this->enablers_id);
		$criteria->compare('digitechnologies_id',$this->digitechnologies_id);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return EnablersDigitechnologies the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
