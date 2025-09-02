<?php

/**
 * This is the model class for table "usecases_usecases".
 *
 * The followings are the available columns in table 'usecases_usecases':
 * @property integer $usecases_usecases_id
 * @property integer $src_usecases_id
 * @property integer $dest_usecases_id
 * @property string $relation
 *
 * The followings are the available model relations:
 * @property Usecases $srcUsecases
 * @property Usecases $destUsecases
 */
class UsecasesUsecases extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'usecases_usecases';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('src_usecases_id, dest_usecases_id', 'required'),
			array('src_usecases_id, dest_usecases_id', 'numerical', 'integerOnly' => true),
			array('src_usecases_id+dest_usecases_id', 'application.extensions.uniqueMultiColumnValidator'),
			array('src_usecases_id', 'checkCycle'),
			array('dest_usecases_id', 'compare', 'compareAttribute' => 'src_usecases_id', 'operator' => '!=', 'message' => 'Usecase cannot have a relations with itself!'),
			array('relation', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('usecases_usecases_id, src_usecases_id, dest_usecases_id, relation', 'safe', 'on' => 'search'),
		);
	}

	/**
	 *  Method to prevent that one can define mutual dependencies, i.e. having both entries (1->2) 
	 *  and (2->1) for source and destination
	 *
	 * @param $attribute
	 * @param $params
	 * 
	 * @return void
	 */
    public function checkCycle($attribute, $params)
    {
		$model = self::model()->find('src_usecases_id = ? AND dest_usecases_id = ?', array($this->dest_usecases_id, $this->src_usecases_id));
	
		if($model != null) {
			$this->addError('src_usecases_id', "This dependencies exists with reversed order of source and destination");
		}
	}	

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'srcUsecases' => array(self::BELONGS_TO, 'Usecases', 'src_usecases_id'),
			'destUsecases' => array(self::BELONGS_TO, 'Usecases', 'dest_usecases_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'usecases_usecases_id' => 'Usecases Usecases',
			'src_usecases_id' => 'Src Usecases',
			'dest_usecases_id' => 'Dest Usecases',
			'relation' => 'Relation',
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

		$criteria->compare('usecases_usecases_id',$this->usecases_usecases_id);
		$criteria->compare('src_usecases_id',$this->src_usecases_id);
		$criteria->compare('dest_usecases_id',$this->dest_usecases_id);
		$criteria->compare('relation',$this->relation,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return UsecasesUsecases the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
