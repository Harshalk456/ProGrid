<?php

/**
 * This is the model class for table "enablers".
 *
 * The followings are the available columns in table 'enablers':
 * @property integer $enablers_id
 * @property string $name
 * @property string $description
 * @property string $data_url
 * @property string $category
 * @property string $process_owner
 * @property integer $progress
 */
class Enablers extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'enablers';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('name, description, category', 'required'),
			array('progress', 'numerical', 'integerOnly' => true),
			array('data_url, process_owner', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('enablers_id, name, description, data_url, category, process_owner, progress', 'safe', 'on' => 'search'),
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
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'enablers_id' => 'Enablers',
			'name' => 'Name',
			'description' => 'Description',
			'data_url' => 'Data Url',
			'category' => 'Category',
			'process_owner' => 'Process Owner',
			'progress' => 'Progress',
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

		$criteria->compare('enablers_id',$this->enablers_id);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('data_url',$this->data_url,true);
		$criteria->compare('category',$this->category,true);
		$criteria->compare('process_owner',$this->process_owner,true);
		$criteria->compare('progress',$this->progress);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Enablers the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
