<?php

/**
 * This is the model class for table "machine_details".
 *
 * The followings are the available columns in table 'machine_details':
 * @property integer $machines_id
 * @property integer $remaining_depreciation_time
 * @property integer $remaining_booked_value
 * @property integer $yearly_workorders
 * @property string $batch_size_range
 * @property string $average_batch_size
 * @property integer $shifts_number
 * @property string $operators_per_shift
 * @property string $hours_per_shift
 * @property integer $yearly_working_days
 * @property integer $avg_yearly_use
 * @property integer $avg_yearly_maintenance_cost
 * @property integer $year
 * @property string $created_at
 * @property string $updated_at
 *
 * The followings are the available model relations:
 * 
 * @property Machines $machines
 */
class MachineDetails extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'machine_details';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('remaining_depreciation_time, remaining_booked_value, yearly_workorders, batch_size_range, average_batch_size, shifts_number, operators_per_shift, hours_per_shift, yearly_working_days, avg_yearly_use, avg_yearly_maintenance_cost, year', 'required'),
			array('operators_per_shift, hours_per_shift', 'match', 'pattern' => '/^\s*[-+]?[0-9]*[.,]?[0-9]+([eE][-+]?[0-9]+)?\s*$/'),
			array('remaining_depreciation_time, remaining_booked_value, yearly_workorders, avg_yearly_use, yearly_working_days, avg_yearly_maintenance_cost', 'numerical', 'integerOnly' => true),
			array('operators_per_shift, hours_per_shift', 'length', 'max' => 10),
			array('year', 'length', 'min' => 4),
			//match any numbers in the format 123-12
			array('batch_size_range, average_batch_size', 'match', 'pattern' => '/^(\d+)[-](\d+)|(\d+)$/'),
			array('updated_at', 'safe', 'on' => 'update'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('machine_id, remaining_depreciation_time, remaining_booked_value, yearly_workorders, batch_size_range, average_batch_size, shifts_number, operators_per_shift, hours_per_shift, yearly_working_days, avg_yearly_use, avg_yearly_maintenance_cost, created_at, updated_at, plant_search, production_technology_search, year', 'safe', 'on' => 'search'),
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
			'machines' => array(self::BELONGS_TO, 'Machines', 'machines_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'machines_id' => 'Machine Id',
			'remaining_depreciation_time' => 'Remaining Depreciation Time',
			'remaining_booked_value' => 'Remaining Booked Value',
			'yearly_workorders' => 'Yearly Workorders',
			'batch_size_range' => 'Batch Size Range',
			'average_batch_size' => 'Average Batch Size',
			'shifts_number' => 'Shifts Number',
			'operators_per_shift' => 'Operators Per Shift',
			'hours_per_shift' => 'Hours Per Shift',
			'yearly_working_days' => 'Yearly Working Days',
			'avg_yearly_use' => 'Average use per year in hours',
			'avg_yearly_maintenance_cost' => 'Average Yearly Maintenance Cost',
            'year' => 'Year',
			'created_at' => 'Created At',
			'updated_at' => 'Updated At',
		);
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * 
	 * @param string $className active record class name.
	 * 
	 * @return MachineDetails the static model class
	 */
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}

    /**
	 * Before save hook to format data entered with comma
	 */
	public function beforeSave()
	{
		if (parent::beforeSave()) {
			$this->operators_per_shift = str_replace(",", ".", $this->operators_per_shift);
			$this->hours_per_shift = str_replace(",", ".", $this->hours_per_shift);

			return true;
		}

		return false;
	}
}
