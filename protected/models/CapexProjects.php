<?php

/**
 * This is the model class for table "capex_projects".
 *
 * The followings are the available columns in table 'capex_projects':
 * @property integer $capex_project_id
 * @property integer $plant_id
 * @property string $project_internal_id
 * @property string $project_description
 * @property string $status
 * @property string $approval_status
 * @property string $category
 * @property integer $eapproval_number
 * @property integer $project_volume
 * @property string $area
 * @property integer $cost_center
 * @property string $comment
 * @property string $documentation_url
 * @property string $priority
 * @property string $created_at
 * @property string $updated_at
 *
 * The followings are the available model relations:
 * @property Plants $plant
 * @property CapexBudgets $budget
 */
class CapexProjects extends CActiveRecord
{
    /**
     * @return string the associated database table name
     */
    public function tableName()
    {
        return 'capex_projects';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('plant_id, project_description, status, category, project_volume', 'required'),
            array('project_internal_id, project_description, comment', 'type', 'type' => 'string'),
            array('plant_id, eapproval_number, project_volume, cost_center', 'numerical', 'integerOnly' => true),
            array('project_description, comment, documentation_url', 'length', 'max' => 256),
            // The total sum of these fields must be 100
			array('eapproval_number', 'eapprovalAndProjectValidation', 'with' => 'project_internal_id'),
            array('eapproval_number', 'safe', 'on' => 'update'),
            array('area, priority', 'safe'),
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
            'budgets' => array(self::HAS_MANY, 'CapexBudgets', 'project_id'),
			'sum_estimate' => array(self::STAT, 'CapexBudgets', 'project_id', 'select' => 'SUM(estimated)', 'condition' => 'month IS NULL'),
        );
    }

    /**
     * @return array customized attribute labels (name => label)
     */
    public function attributeLabels()
    {
        return array(
            'capex_project_id' => 'Capex Project',
            'plant_id' => 'Plant',
            'project_internal_id' => 'Capex Project Internal ID',
            'project_description' => 'Capex Project Description',
            'status' => 'Status',
            'approval_status' => 'Approval Status',
            'category' => 'Category',
            'eapproval_number' => 'Eapproval Number',
            'project_volume' => 'Project Volume',
            'area' => 'Area',
            'cost_center' => 'Cost Center',
            'comment' => 'Comment',
            'documentation_url' => 'Technical Documentation URL',
            'priority' => 'Priority',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        );
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return CapexProjects the static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    /**
     * Method used to make sure that when the eapproval number is added,
     * the capex project id (from controlling) also is to be added
     *
     * @return void
     */
    public function eapprovalAndProjectValidation()
    {
        if ($this->eapproval_number && !$this->project_internal_id) {
			$this->addError('project_internal_id', 'When adding the eapproval number, Capex Project Internal ID must also be added.');
		}
    }
}
