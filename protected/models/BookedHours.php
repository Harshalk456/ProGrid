<?php

/**
 * This is the model class for table "booked_hours".
 *
 * The followings are the available columns in table 'booked_hours':
 * @property integer $id
 * @property integer $plants_id
 * @property integer $products_id
 * @property integer $production_technology_id
 * @property integer $year
 * @property double $value
 * @property integer $is_computed
 *
 * The followings are the available model relations:
 * @property ProductionTechnologies $productionTechnology
 * @property Producs $products
 * @property Plants $plants
 */
class BookedHours extends CActiveRecord
{
    /**
     * @return string the associated database table name
     */
    public function tableName()
    {
        return 'booked_hours';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('plants_id, products_id, production_technology_id, year, value, is_computed', 'required'),
            array('plants_id, products_id, production_technology_id, year, is_computed', 'numerical', 'integerOnly' => true),
            array('value, year', 'numerical'),
            array('plants_id, products_id,production_technology_id, year, value', 'safe', 'on' => 'update'),
            array('id, plants_id, products_id,production_technology_id, year, value', 'safe', 'on' => 'create'),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, plants_id, products_id, production_technology_id, year, value, is_computed', 'safe', 'on' => 'search'),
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
            'products' => array(self::BELONGS_TO, 'Products', 'products_id'),
            'productionTechnology' => array(self::BELONGS_TO, 'ProductionTechnologies', 'production_technology_id'),
        );
    }

    /**
     * @return array customized attribute labels (name => label)
     */
    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'plants_id' => 'Plants',
            'products_id' => 'Products',
            'production_technology_id' => 'Production Technology',
            'year' => 'Year',
            'value' => 'Value',
            'is_computed' => 'Is Computed',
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

        $criteria->compare('id', $this->id);
        $criteria->compare('plants_id', $this->plants_id);
        $criteria->compare('products_id', $this->products_id);
        $criteria->compare('production_technology_id', $this->production_technology_id);
        $criteria->compare('year', $this->year);
        $criteria->compare('value', $this->value);
        $criteria->compare('is_computed', $this->is_computed);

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
     * @return BookedHours the static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     *
     * @param integer $id the ID of the model to be loaded
     *
     * @return BookedHours the loaded model
     *
     * @throws CHttpException
     */
    public function loadModel($id)
    {
        $model = $this->findByPk($id);

        if ($model === null) {
            throw new CHttpException(404, 'The requested page does not exist.');
        }

        return $model;
    }

    /**
     * Take multiple booked hours entries and update them in the db
     *
     * @param array $bookedHours the array wit booked hours entries
     *
     * @return bool if the update was successful or not
     */
    public function updateMultipleEntries(array $bookedHours): bool
    {
        foreach ($bookedHours as $bookedHour) {
            if (isset($bookedHour['id'])) {
                $model = $this->loadModel($bookedHour['id']);
            } else {
                // we need to instantiate a new model
                $model = new BookedHours;
            }

            $model->attributes = $bookedHour;

            if (!$model->save()) {
                return false;
            }
        }
        return true;
    }

    /**
     * Method used to create multiple entries for booked hours
     * callable in other models and controllers
     *
     * @param array $additionalData an array with plant and product data
     * from the products form
     * @param array $technologyValues array with booked hours entries from form
     *
     * @return bool if the create was successful or not
     */
    public function createMultipleEntriesForProduct(array $additionalData, array $technologyValues): bool
    {
        foreach ($technologyValues as $technologyValue) {
            $model = new BookedHours;

            $technologyValue['plants_id'] = $additionalData['plant_id'];
            $technologyValue['products_id'] = $additionalData['product_id'];
            $technologyValue['is_computed'] = $additionalData['is_computed'];

            $model->attributes = $technologyValue;

            if (!$model->save()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Method used to get the sum of all the booked hours per plant
     *
     * @param integer $plantId
     * 
     * @return array
     */
    public function getTotalHoursForPlant(int $plantId): array
    {
        $result = Yii::app()->db->createCommand()
        ->select('SUM(value)')
        ->from('booked_hours')
        ->where('plants_id = :plantId', array(':plantId' => $plantId))
        ->queryColumn();

        return $result;
    }

    /**
     * Method used to return the booked hours sum by using 2 optional filters:
     * the production technology id and the plants ids
     *
     * @param string|null $productionTechnologyId
     * @param array $plantIds
     * 
     * @return array
     */
    public function getBookedHoursSumByProductionTechnologyPlantFilter(string $productionTechnologyId = '', array $plantIds = []) : array
    {
        $query = Yii::app()->db->createCommand()
        ->select('SUM(booked_hours.value) as value, pr_t.activity_name, pl.name')
        ->from('booked_hours')
        ->join('production_technologies pr_t', 'booked_hours.production_technology_id = pr_t.production_technology_id')
        ->join('plants pl', 'booked_hours.plants_id = pl.id');

        // If production technology id is not empty we append the where condition
        if (!empty($productionTechnologyId)) {
            $query->where('booked_hours.production_technology_id = :productionTechnologyId', [':productionTechnologyId' => $productionTechnologyId]);
        }

        // If the production technology is not empty, we must append the new  where condition with "AND"
        if (!empty($plantIds) && !empty($productionTechnologyId)) {
            $query->andWhere(['in', 'pl.id', $plantIds]);
        } else if (!empty($plantIds)) {
            // else we do a simple where query
            $query->where(['in', 'pl.id', $plantIds]);
        }
       
        return $query
            ->group('pl.name')
            ->order('pl.name ASC')
            ->queryAll();
    }
}
