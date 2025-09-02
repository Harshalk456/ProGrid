<?php

/**
 * This is the model class for table "layer".
 *
 * The followings are the available columns in table 'layer':
 * @property integer $layer_id
 * @property string $name
 * @property integer $plants_id
 * @property integer $level
 * @property string $dirindir
 * @property date $valid_from
 * @property date $valid_until
 *
 * The followings are the available model relations:
 * @property Gpr[] $gprs
 */
class Layer extends CActiveRecord
{
    // we must have our own static instance, otherweise we overwrite the connection
    // of the standard implementaion of CActiveRecord
    public static $db;
    /**
     * Override the default implementation to get the "right" database connection
     * from the application configuration component
     */
    public function getDbConnection()
    {
        if (self::$db!==null)
            return self::$db;
        else
        {
            // Create CDbConnection and set properties
            self::$db = new CDbConnection();
            foreach(Yii::app()->dbgpr as $key => $value)      // $note the db2 here which is hardcoded relation to the second database 
                self::$db->$key = $value;
        
            if (self::$db instanceof CDbConnection)
            {
                self::$db->setActive(true);
                return self::$db;
            }
            else
                throw new CDbException(Yii::t('yii', 'Class Layer requires a "dbgpr" CDbConnection application component.'));
        }
    }

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'layer';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('plants_id, level, dirindir, valid_from, valid_until', 'required'),
			array('plants_id, level', 'numerical', 'integerOnly' => true),
			array('dirindir', 'length', 'max' => 1),
			array('name', 'safe'),
			array('valid_from, valid_until', 'date', 'format' => 'yyyy-M-d'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('layer_id, name, plants_id, level, dirindir, valid_from, valid_until', 'safe', 'on' => 'search'),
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
			'gprs' => array(self::HAS_MANY, 'Gpr', 'layer_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'layer_id' => 'Layer',
			'name' => 'Name',
			'plants_id' => 'Plants',
			'level' => 'Level',
			'dirindir' => 'Dirindir',
			'valid_from' => 'Valid From',
			'valid_until' => 'Valid Until',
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

		$criteria->compare('layer_id',$this->layer_id);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('plants_id',$this->plants_id);
		$criteria->compare('level',$this->level);
		$criteria->compare('dirindir',$this->dirindir,true);
		$criteria->compare('valid_from', $this->valid_from, true);
		$criteria->compare('valid_until', $this->valid_until, true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Layer the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
