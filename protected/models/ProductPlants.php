<?php

/**
 * This is the model class for table "product_plants".
 *
 * The followings are the available columns in table 'product_plants':
 * @property integer $product_plant_id
 * @property integer $product_id
 * @property integer $plant_id
 * @property integer $leading_plant_code
 *
 * The followings are the available model relations:
 *
 * @property Plants $plant
 * @property Products $product
 */
class ProductPlants extends CActiveRecord
{
    /**
     * @return string the associated database table name
     */
    public function tableName()
    {
        return 'product_plants';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('leading_plant_code', 'required'),
            array('leading_plant_code','numerical', 'integerOnly' => true),
            array('product_id, plant_id, leading_plant_code', 'safe', 'on' => 'update'),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('product_plant_id, product_id, plant_id, leading_plant_code', 'safe', 'on' => 'search'),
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
            'plant' => array(self::BELONGS_TO, 'Plants', 'plant_id'),
            'product' => array(self::BELONGS_TO, 'Products', 'product_id'),
        );
    }

    /**
     * @return array customized attribute labels (name => label)
     */
    public function attributeLabels()
    {
        return array(
            'product_plant_id' => 'Product Plant',
            'product_id' => 'Product',
            'plant_id' => 'Plant',
            'leading_plant_code' => 'Leading Plant Code',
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

        $criteria = new CDbCriteria;

        $criteria->compare('product_plant_id', $this->product_plant_id);
        $criteria->compare('product_id', $this->product_id);
        $criteria->compare('plant_id', $this->plant_id);
        $criteria->compare('leading_plant_code', $this->leading_plant_code);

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
     * @return ProductPlants the static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }
}
