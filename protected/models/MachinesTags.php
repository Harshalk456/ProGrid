<?php

/**
 * This is the model class for table "machines_tags".
 *
 * The followings are the available columns in table 'machines_tags':
 * @property integer $machines_tags_id
 * @property integer $machines_id
 * @property string $key
 * @property string $value
 *
 * The followings are the available model relations:
 * @property Machines $machines
 */
class MachinesTags extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'machines_tags';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('machines_id, key, value', 'required'),
			array('machines_id', 'numerical', 'integerOnly' => true),
			array('key', 'match',
				'pattern' => '/^[a-zA-Z0-9.\-_]+$/',	// we allow letters and numbers, sign, dot, and underscore
				'message' => 'The machine tags key or value contains forbidden characters.'
			),
			array('value', 'match',
				'pattern' => '/^[a-zA-Z0-9.\-_ ]+$/',	// we allow letters and numbers, sign, dot, and underscore
				'message' => 'The machine tags key or value contains forbidden characters.'
			),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('machines_tags_id, machines_id, key, value', 'safe', 'on' => 'search'),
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
			'machines' => array(self::BELONGS_TO, 'Machines', 'machines_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'machines_tags_id' => 'Machines Tags',
			'machines_id' => 'Machines',
			'key' => 'Key',
			'value' => 'Value',
		);
	}

	static function getTagList() {
		return [
			'cnc',
			'department',
			'building',
			'iiotDeviceId',
			'displayName',
		];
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

		$criteria->compare('machines_tags_id',$this->machines_tags_id);
		$criteria->compare('machines_id',$this->machines_id);
		$criteria->compare('key',$this->key,true);
		$criteria->compare('value',$this->value,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return MachinesTags the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
