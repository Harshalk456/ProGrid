<?php

/**
 * This is the model class for table "it_tools".
 *
 * The followings are the available columns in table 'it_tools':
 * @property integer $id
 * @property integer $plants_id
 * @property string $name
 * @property string $longname
 * @property string $category
 * @property integer $erp_connected
 * @property integer $updated
 *
 * The followings are the available model relations:
 * @property Plants $plants
 */
class ItTools extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'it_tools';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('plants_id, category, erp_connected, updated', 'required'),
			array('plants_id, erp_connected, updated', 'numerical', 'integerOnly' => true),
			array('name,longname',
				'match',
				'pattern' => '/^[a-zA-ZäöüÄÖÜß0-9\:\`\'\'\’\;\~\,\-!@\.\$€%\&\*\(\)\+\=\<\>\/\'\"\”\„\s\r\n]+$/',
				'message' => 'The project name contains forbidden characters. Allowed characters: ~!@%&*().,$€+-\\"<>\''),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, plants_id, name, longname, category, erp_connected, updated', 'safe', 'on' => 'search'),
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
			'id' => 'ID',
			'plants_id' => 'Plants',
			'name' => 'Name',
			'longname' => 'Longname',
			'category' => 'Category',
			'erp_connected' => 'ERP Connected',
			'updated' => 'Updated',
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

		$criteria->compare('id', $this->id);
		$criteria->compare('plants_id', $this->plants_id);
		$criteria->compare('name', $this->name,true);
		$criteria->compare('longname', $this->longname,true);
		$criteria->compare('category', $this->category,true);
		$criteria->compare('erp_connected', $this->erp_connected);
		$criteria->compare('updated', $this->updated);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return ItTools the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
