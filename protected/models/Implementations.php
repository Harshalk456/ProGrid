<?php

/**
 * This is the model class for table "implementations".
 *
 * The followings are the available columns in table 'implementations':
 * @property integer $implementations_id
 * @property string $name
 * @property string $description
 * @property string $data_url
 * @property integer $plants_id
 * @property string $department
 * @property string $start_date
 * @property string $end_date
 * @property integer $effort_capacity
 * @property integer $effort_invest
 * @property integer $effort_annual
 * @property integer $savings_once
 * @property integer $savings_annual
 * @property string $savings_kpi
 * @property string $provider
 * @property integer $doi
 *
 * The followings are the available model relations:
 * @property Plants $plants
 */
class Implementations extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'implementations';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('name, plants_id', 'required'),
			array('description', 'length', 'max' => 2048),
			array('plants_id, effort_capacity, effort_invest, effort_annual, savings_once, savings_annual, doi', 'numerical', 'integerOnly' => true),
			array('data_url, department, start_date, end_date, savings_kpi, provider', 'safe'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('implementations_id, name, description, data_url, plants_id, department, start_date, end_date, effort_capacity, effort_invest, effort_annual, savings_once, savings_annual, savings_kpi, provider, doi', 'safe', 'on' => 'search'),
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
			'usecases' => array(self::MANY_MANY, 'usecases', 'usecases_implementations(implementations_id, usecases_id)'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'implementations_id' => 'Implementations',
			'name' => 'Name',
			'description' => 'Description',
			'data_url' => 'Data Url',
			'plants_id' => 'Plants',
			'department' => 'Department',
			'start_date' => 'Start Date',
			'end_date' => 'End Date',
			'effort_capacity' => 'Effort Capacity',
			'effort_invest' => 'Effort Invest',
			'effort_annual' => 'Effort Annual',
			'savings_once' => 'Savings Once',
			'savings_annual' => 'Savings Annual',
			'savings_kpi' => 'Savings Kpi',
			'provider' => 'Provider',
			'doi' => 'Doi',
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

		$criteria->compare('implementations_id',$this->implementations_id);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('data_url',$this->data_url,true);
		$criteria->compare('plants_id',$this->plants_id);
		$criteria->compare('department',$this->department,true);
		$criteria->compare('start_date',$this->start_date,true);
		$criteria->compare('end_date',$this->end_date,true);
		$criteria->compare('effort_capacity',$this->effort_capacity);
		$criteria->compare('effort_invest',$this->effort_invest);
		$criteria->compare('effort_annual',$this->effort_annual);
		$criteria->compare('savings_once',$this->savings_once);
		$criteria->compare('savings_annual',$this->savings_annual);
		$criteria->compare('savings_kpi',$this->savings_kpi,true);
		$criteria->compare('provider',$this->provider,true);
		$criteria->compare('doi',$this->doi);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Implementations the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
     * Safe delete for project related entities
     *
     * @param integer $id the id of the project
     *
     * @return boolean
     */
    public function safeDelete(int $id): bool
    {
        $transaction = Yii::app()->db->beginTransaction();

        try {

            if (UsecasesImplementations::model()->find('implementations_id=' . $id)) {
                UsecasesImplementations::model()->deleteAll('implementations_id = :implementations_id', array(':implementations_id' => $id));
            }

            $transaction->commit();
        } catch (Exception $e) {
            Yii::log($e->getMessage(), CLogger::LEVEL_ERROR, 'exception.MilestoneDelete');
            $transaction->rollBack();

            return false;
        }

        return true;
    }
}
