<?php

/**
 * This is the model class for table "digitechnologies".
 *
 * The followings are the available columns in table 'digitechnologies':
 * @property integer $digitechnologies_id
 * @property string $name
 * @property string $description
 * @property string $data_url
 * @property string $category
 * @property string $provider
 */
class Digitechnologies extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'digitechnologies';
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
			array('data_url, provider', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('digitechnologies_id, name, description, data_url, category, provider', 'safe', 'on' => 'search'),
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
			'digitechnologies_id' => 'Digi Technologies',
			'name' => 'Name',
			'description' => 'Description',
			'data_url' => 'Data Url',
			'category' => 'Category',
			'provider' => 'Provider',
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

		$criteria->compare('digitechnologies_id',$this->digitechnologies_id);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('data_url',$this->data_url,true);
		$criteria->compare('category',$this->category,true);
		$criteria->compare('provider',$this->provider,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Digitechnologies the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
