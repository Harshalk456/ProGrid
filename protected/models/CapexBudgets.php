<?php

/**
 * This is the model class for table "capex_budgets".
 *
 * The followings are the available columns in table 'capex_budgets':
 * @property integer $capex_budget_id
 * @property integer $project_id
 * @property integer $month
 * @property integer $year
 * @property integer $estimated
 * @property integer $actual
 * @property integer $committed
 * @property integer $budgeted
 *
 * The followings are the available model relations:
 * @property CapexProjects $capexProject
 */
class CapexBudgets extends CActiveRecord
{
    /**
     * @return string the associated database table name
     */
    public function tableName()
    {
        return 'capex_budgets';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        return array(
            array('year, estimated', 'required'),
            array('month, year, estimated, actual, committed, budgeted', 'numerical', 'integerOnly' => true),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations()
    {
        return array(
            'capexProject' => array(self::BELONGS_TO, 'CapexProjects', 'project_id'),
        );
    }

    /**
     * @return array customized attribute labels (name => label)
     */
    public function attributeLabels()
    {
        return array(
            'month' => 'Month',
            'year' => 'Year',
            'estimated' => 'Estimated',
            'actual' => 'Actual',
            'committed' => 'Committed',
            'budgeted' => 'Budgeted',
        );
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return CapexBudgets the static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }
}
