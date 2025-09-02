<?php

/**
 * This is the model class for table "projects_usecases".
 *
 * The followings are the available columns in table 'projects_usecases':
 * @property integer $projects_usecases_id
 * @property integer $projects_id
 * @property integer $usecases_id
 *
 * The followings are the available model relations:
 * @property Usecases $usecases
 * @property Projects $projects
 */
class ProjectsUsecases extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'projects_usecases';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('projects_id, usecases_id', 'required'),
			array('projects_id, usecases_id', 'numerical', 'integerOnly'=>true),
			array('projects_id+usecases_id', 'application.extensions.uniqueMultiColumnValidator'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('projects_usecases_id, projects_id, usecases_id', 'safe', 'on'=>'search'),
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
			'usecases' => array(self::BELONGS_TO, 'Usecases', 'usecases_id'),
			'projects' => array(self::BELONGS_TO, 'Projects', 'projects_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'projects_usecases_id' => 'Projects Usecases',
			'projects_id' => 'Projects',
			'usecases_id' => 'Usecases',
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

		$criteria->compare('projects_usecases_id',$this->projects_usecases_id);
		$criteria->compare('projects_id',$this->projects_id);
		$criteria->compare('usecases_id',$this->usecases_id);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return ProjectsUsecases the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
