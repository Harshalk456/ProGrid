<?php

/**
 * This is the model class for table "digiprojects".
 *
 * The followings are the available columns in table 'digiprojects':
 * @property integer $digiprojects_id
 * @property string $planner_id
 * @property string $name
 * @property string $desc
 * @property integer $doi
 * @property integer $plants_id
 * @property string $start_date
 * @property string $end_date
 * @property string $updated_at
 *
 * The followings are the available model relations:
 * @property Plants $plants
 */
class Digiprojects extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'digiprojects';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('planner_id, doi, plants_id, updated_at', 'required'),
			array('digiprojects_id, doi, plants_id', 'numerical', 'integerOnly' => true),
			array('planner_id', 'unique', 'on' => 'insert'),
			array('name, desc', 'length', 'max' => 2048),
			array('updated_at, start_date, end_date', 'date', 'format' => 'yyyy-M-d', 'allowEmpty' => true),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('digiprojects_id, planner_id, name, desc, doi, plants_id, start_date, end_date, updated_at', 'safe', 'on' => 'search'),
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
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'digiprojects_id' => 'Digiprojects',
			'planner_id' => 'Planner',
			'name' => 'Name',
			'desc' => 'Desc',
			'doi' => 'Doi',
			'plants_id' => 'Plants',
			'start_date' => 'Start Date',
			'end_date' => 'End Date',
			'updated_at' => 'Updated At',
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

		$criteria->compare('digiprojects_id',$this->digiprojects_id);
		$criteria->compare('planner_id',$this->planner_id,true);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('desc',$this->desc,true);
		$criteria->compare('doi',$this->doi);
		$criteria->compare('plants_id',$this->plants_id);
		$criteria->compare('start_date',$this->start_date,true);
		$criteria->compare('end_date',$this->end_date,true);
		$criteria->compare('updated_at',$this->updated_at,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Digiprojects the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
