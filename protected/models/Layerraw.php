<?php

/**
 * This is the model class for table "layerraw".
 *
 * The followings are the available columns in table 'layerraw':
 * @property integer $layerraw_id
 * @property string $name
 */
class Layerraw extends CActiveRecord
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
                throw new CDbException(Yii::t('yii', 'Class Layerraw requires a "dbgpr" CDbConnection application component.'));
        }
    }

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'layerraw';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('name', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('layerraw_id, name', 'safe', 'on'=>'search'),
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
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'layerraw_id' => 'Layerraw',
			'name' => 'Name',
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

		$criteria->compare('layerraw_id',$this->layerraw_id);
		$criteria->compare('name',$this->name,true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Layerraw the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
