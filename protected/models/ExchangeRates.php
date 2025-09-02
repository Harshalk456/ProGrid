<?php

/**
 * This is the model class for table "exchange_rates".
 *
 * The followings are the available columns in table 'exchange_rates':
 * @property integer $exchange_rates_id
 * @property string $VType
 * @property integer $year
 * @property integer $month
 * @property string $CurrCode
 * @property double $AVGY		// average ex-rate for year
 * @property double $AGGM		// @FIXME: This seem to be a type and should be AVGM (average month) as in GPR sources
 * @property double $PE
 */
class ExchangeRates extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'exchange_rates';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('VType, year, month, CurrCode', 'required'),
			array('year, month', 'numerical', 'integerOnly' => true),
			array('AVGY, AGGM, PE', 'numerical'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('exchange_rates_id, VType, year, month, CurrCode, AVGY, AGGM, PE', 'safe', 'on' => 'search'),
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
			'exchange_rates_id' => 'Exchange Rates',
			'VType' => 'Vtype',
			'year' => 'Year',
			'month' => 'Month',
			'CurrCode' => 'Curr Code',
			'AVGY' => 'Avgy',
			'AGGM' => 'Aggm',
			'PE' => 'Pe',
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

		$criteria->compare('exchange_rates_id',$this->exchange_rates_id);
		$criteria->compare('VType',$this->VType,true);
		$criteria->compare('year',$this->year);
		$criteria->compare('month',$this->month);
		$criteria->compare('CurrCode',$this->CurrCode,true);
		$criteria->compare('AVGY',$this->AVGY);
		$criteria->compare('AGGM',$this->AGGM);
		$criteria->compare('PE',$this->PE);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return ExchangeRates the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}
}
