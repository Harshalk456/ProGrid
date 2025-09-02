<?php

/**
 * This is the model class for table "kpi".
 *
 * The followings are the available columns in table 'kpi':
 * @property integer $id
 * @property string $shortname
 * @property string $name
 * @property string $description
 * @property string $category
 * @property string $unit
 * @property string $type
 */
class Kpi extends CActiveRecord
{
	// the following constants list the "magic numbers" used in the implemenation of ProGrid to 
	// access specific KPIs in the the AR-model/tables Kpi and PlantsKpi. clearly, hardcoding
	// primary keys from the database is not best practise. However, it is better than making 
	// reference to the plain numbers directly in the implementation.
	// We use the original shortname of the kpi as constant name here and add annotations if 
	// the name is changed in later versions
	const lean_score = 53;
	const saving_target = 128;
	const cost_center_cost_target = 159;
	const fof_target = 210;
    const tmo_savings_actual = 211;
    const tmo_savings_forecast = 212;
	const savings_achievement = 213;
	const cogs_target = 240;
	const cogs_achievement = 241;

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'kpi';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('shortname, name, description, category', 'required'),
			array('shortname, name, description, category, unit, type', 'length', 'max' => 2048),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, shortname, name, description, category, unit, type', 'safe', 'on' => 'search'),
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
			'id' => 'ID',
			'shortname' => 'Shortname',
			'name' => 'Name',
			'description' => 'Description',
			'category' => 'Category',
			'unit' => 'Unit',
			'type' => 'Type',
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

		$criteria->compare('id',$this->id);
		$criteria->compare('shortname',$this->shortname,true);
		$criteria->compare('name',$this->name,true);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('category',$this->category,true);
		$criteria->compare('unit',$this->unit,true);
		$criteria->compare('type',$this->type,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return Kpi the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/* Return a string with the name of a KPI by name and decorate it with the description as a tooltop
	 */
	static function getKpiMarkup(int $id) : string
	{
		$kpi = Kpi::model()->findByPk($id);
		if (isset($kpi))
			return CHtml::tag('span', array('data-toggle' => 'tooltip', 'title' => $kpi->description), "$kpi->name");	//  <i class=\"icon-info-sign\"></i>
		return "";
	}

	/**
	 * Look up the shortname (or if not yet) the longname for a given kpi_id.
	 * If no matching kpi is found, a generic expressen "kpi" append by the number is return
	 * @param kpi_id to look up
	 * @return the name of the kpi as string or a generic name.
	 */
	public static function getKpiName($kpi_id) {
        $item = Kpi::model()->findByPk($kpi_id);
        if (isset($item))
            if ($item->shortname != "")
                return $item->shortname;
            else
                return $item->name;
        else
            return "kpi".$kpi_id;
    }

	/* The is a shortcut to listData for creating a list of all KPI categories
	 * Returns a key-value list to be used with a dropDown menu control
	 */
	static public function listCategories() {
		    // render the dropdown
			$categories = CHtml::listData(Kpi::model()->findAll(array(
				'distinct' => false,	// remove double entries from the list
			)), 'category','category');
			// add one more option to filter for all items
			$categories[0] = 'all';
			return $categories;
	}
}
