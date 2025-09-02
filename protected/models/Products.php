<?php

/**
 * This is the model class for table "products".
 *
 * The followings are the available columns in table 'products':
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property integer $product_group_id
 * @property integer $is_cost_configured
 * @property integer $quantity
 * @property integer $yearly_booked_hours
 *
 * The followings are the available model relations:
 *
 * @property ProductPlants[] $productPlants
 * @property ProductGroups $productGroup
 * @property BusinessUnits $businessUnit
 */
class Products extends CActiveRecord
{
    // Constants representing the database column names
    const COL_PRODUCT_ID = 'id';
    const COL_PRODUCT_NAME = 'name';
    const COL_PRODUCT_DESCRIPTION = 'description';
    const COL_PRODUCT_PRODUCT_GROUP_ID = 'product_group_id';
    const COL_PRODUCT_IS_COST_CONFIGURED = 'is_cost_configured';
    const COL_PRODUCT_QUANTITY = 'quantity';
    const COL_PRODUCT_VALUE = 'value';
    const COL_PRODUCT_YEARLY_BOOKED_HOURS = 'yearly_booked_hours';

    public $product_group_search = '';
    public $business_unit_search = '';

    /**
     * @return string the associated database table name
     */
    public function tableName()
    {
        return 'products';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('name, description, quantity, yearly_booked_hours', 'required'),
            array('product_group_id, is_cost_configured, quantity, yearly_booked_hours', 'numerical', 'integerOnly' => true),
            array('description', 'length', 'max' => 256),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, name, description, product_group_id, is_cost_configured, quantity, yearly_booked_hours, destination, product_group_search, business_unit_search', 'safe', 'on' => 'search'),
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
            'productPlants' => array(self::HAS_MANY, 'ProductPlants', 'product_id'),
            'productGroup' => array(self::BELONGS_TO, 'ProductGroups', 'product_group_id'),
            'bookedHours' => array(self::HAS_MANY, 'BookedHours', 'products_id'),
        );
    }

    /**
     * @return array customized attribute labels (name => label)
     */
    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'product_group_id' => 'Product Group',
            'is_cost_configured' => 'Is Cost Configured',
            'quantity' => 'Annual Quantity',
            'yearly_booked_hours' => 'Yearly Booked Hours per Product Group',
            // Custom labels unrelated to model
            'plant_name' => 'Plant Name',
            'leading_plant_code' => 'Leading Plant Code',
            'plant_region' => 'Region',
            'plant_country' => 'Country',
            'plant_division' => 'Division',
            'businessUnit.name' => 'Business Unit',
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
        $criteria = new CDbCriteria;

        // table needs to be aliased due to column ambguity error
        $criteria->alias = 'pr';
        $criteria->together = true;
        // $criteria->with = array('productGroup', 'businessUnit');

        $criteria->compare('pr.id', $this->id, true);
        $criteria->compare('pr.name', $this->name, true);
        $criteria->compare('pr.description', $this->description, true);
        $criteria->compare('product_group_id', $this->product_group_id);
        $criteria->compare('productGroup.product_group_name', $this->product_group_search, true);
        // $criteria->compare('businessUnit.name', $this->business_unit_search, true);
        $criteria->compare('is_cost_configured', $this->is_cost_configured);
        $criteria->compare('quantity', $this->quantity, true);
        $criteria->compare('yearly_booked_hours', $this->yearly_booked_hours, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     *
     * @param string $className active record class name.
     *
     * @return Products the static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    /**
     * Method used to get the products for a specific plant
     *
     * @param integer $plantId
     *
     * @return array
     */
    public function getProductsForPlant(int $plantId): array
    {
        $result = Yii::app()->db->createCommand()
            ->select('*')
            ->from('products p')
            ->join('product_plants prp', 'p.id = prp.product_id')
            ->where('prp.plant_id = :plantId', array(':plantId' => $plantId))
            ->queryAll();

        return $result;
    }

    /**
     * Method used to get the destination booked hours for
     * the products belonging to a plant
     *
     * @param integer $plantId
     * @param string $technologyId
     *
     * @return array
     */
    public function getProductsTechnologiesForPlant(int $plantId, string $technologyId = ""): array
    {
        $condition = 'bh.plants_id = :plantId';
        $param = array(':plantId' => $plantId);

        if ($technologyId) {
            $condition = 'bh.plants_id = :plantId AND bh.production_technology_id = :production_technology_id';
            $param = array(':plantId' => $plantId, ':production_technology_id' => $technologyId);
        }

        return Yii::app()->db->createCommand()
            ->select('p.id, p.name, bh.value, pt.activity_name, pt.production_activity, bh.year')
            ->from('products p')
            ->join('booked_hours bh', 'p.id = bh.products_id')
            ->join('production_technologies pt', 'bh.production_technology_id = pt.production_technology_id')
            ->where($condition, $param)
            ->queryAll();
    }
}
