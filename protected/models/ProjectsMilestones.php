<?php

/**
 * This is the model class for table "projects_milestones".
 *
 * The followings are the available columns in table 'projects_milestones':
 * @property integer $id
 * @property integer $project_id
 * @property integer $milestone_no
 * @property string $deliverables
 * @property string $target
 * @property string $expected
 * @property int $status
 * @property string $changed
 *
 * The followings are the available model relations:
 * @property Projects $project
 */
class ProjectsMilestones extends CActiveRecord
{
    /**
     * @return string the associated database table name
     */
    public function tableName()
    {
        return 'projects_milestones';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules()
    {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('project_id, changed, milestone_no, deliverables, target', 'required'),
            array('id, project_id, milestone_no, status', 'numerical', 'integerOnly' => true),
            array('expected', 'date', 'format' => 'yyyy-M-d', 'allowEmpty' => true),
            array('expected, target', 'validateDate'),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, project_id, milestone_no, deliverables, target, expected, status, changed', 'safe', 'on' => 'search'),
        );
    }

    /* custom validation rules that checks if milestone dates are within the duration of the project
     */
    public function validateDate($attribute)
    {
        // function is called but has no consequences
        if ($this->$attribute < $this->project->start_date)
            $this->addError($attribute,"Milestones must lie after project start ".$this->project->start_date);
        if (($this->$attribute > $this->project->end_date) && $this->project->end_date !== date('0000-00-00'))
            $this->addError($attribute,"Milestones must lie before project end ".$this->project->end_date);
    }

    /**
     * @return array relational rules.
     */
    public function relations()
    {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'project' => array(self::BELONGS_TO, 'Projects', 'project_id'),
        );
    }

    /**
     * @return array customized attribute labels (name => label)
     */
    public function attributeLabels()
    {
        return array(
            'id' => 'ID',
            'project_id' => 'Project',
            'milestone_no' => 'Milestone No',
            'deliverables' => 'Deliverables',
            'target' => 'Target Date',
            'expected' => 'Expected Date',
            'status' => 'Status',
            'changed' => 'Changed Date',
        );
    }

    /* Generate html Markup for the project status
     * return: the formatted HTML string
     * TODO: Move this function to a utility class, e.g. pmp.php under protected/components/
     */
    public static function getStatusMarkup($status)
    {
        if ($status == 1) {
            return CHtml::tag('span', array('class' => 'label label-success'), 'on track');
        }

        if ($status == 2) {
            return CHtml::tag('span', array('class' => 'label label-warning'), 'behind schedule');
        }

        if ($status == 3) {
            return CHtml::tag('span', array('class' => 'label label-important'), 'action needed');
        }

        return CHtml::tag('span', array('class' => 'muted'), 'N/A');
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
        $criteria->compare('project_id', $this->project_id);
        $criteria->compare('milestone_no', $this->milestone_no);
        $criteria->compare('deliverables', $this->deliverables, true);
        $criteria->compare('target', $this->target, true);
        $criteria->compare('expected', $this->expected, true);
        $criteria->compare('status', $this->status, true);
        $criteria->compare('changed', $this->changed, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return ProjectsMilestones the static model class
     */
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }
}
