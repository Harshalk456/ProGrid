<?php

/**
 * This is the model class for table "user_policies".
 *
 * The followings are the available columns in table 'user_policies':
 * @property integer $user_policies_id
 * @property integer $user_id
 * @property string $assets
 * @property string $data
 *
 * The followings are the available model relations:
 * @property User $user
 */
class UserPolicies extends CActiveRecord
{
    // to make tag name searchable in admin view, empty variables need to be initialized and written in snake_case
	public $name_search = '';

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'user_policies';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('user_id', 'required'),
			array('user_id', 'numerical', 'integerOnly' => true),
			array('assets, data', 'safe'),

			array('assets', 'jsonValidator'),

			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('user_policies_id, user_id, assets, data, name_search', 'safe', 'on' => 'search'),
		);
	}

	public function jsonValidator()
	{
		json_decode($this->assets);
		if (json_last_error() != JSON_ERROR_NONE) {
			$this->addError('assets', 'The value must be a proper json string.');
		}
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		// NOTE: you may need to adjust the relation name and the related
		// class name for the relations automatically generated below.
		return array(
			'user' => array(self::BELONGS_TO, 'User', 'user_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'user_policies_id' => 'User Policies',
			'user_id' => 'User',
			'assets' => 'Assets',
			'data' => 'Data',
		);
	}

	static function getDataList() {
		return [
			"activity-phase" => "activity-phase",
			"daily-program-usage" => "daily-program-usage",
			"machine-usage" => "machine-usage",
			"daily-tool-usage" => "daily-tool-usage",
			"machine-daily-uptime" => "machine-daily-uptime",
			"daily-uptime" => "daily-uptime",
			"machine-group-daily-uptime" => "machine-group-daily-uptime",
			"time-series" => "time-series",
			"downtime-reason-category-write" => "downtime-reason-category-write",
			"downtime-reason-write" => "downtime-reason-write",
			"downtime-reason-record-write" => "downtime-reason-record-write",
			"downtime-reason-record" => "downtime-reason-record",
			"gateways" => "gateways",
			"gateways-write" => "gateways-write",
			"department-dashboard-targets-write" => "department-dashboard-targets-write",
			"alarm-rule" => "alarm-rule",
			"alarm-rule-write" => "alarm-rule-write",
			"alarm-message" => "alarm-message",
			"global-admin" => "global-admin",
			"site-admin" => "site-admin",
			"*" => "*",
		];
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

		if (!empty($this->name_search)) {
            $criteria->together = true;
            $criteria->with = ['user'];
            $criteria->compare('user.username', $this->name_search, true);
        }

		$criteria->compare('user_policies_id',$this->user_policies_id);
		$criteria->compare('user_id',$this->user_id);
		$criteria->compare('assets',$this->assets,true);
		$criteria->compare('data',$this->data,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return UserPolicies the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

		/**
     * Method used to validate certain fields before save
     *
     * @return void
     */
    public function beforeSave()
    {
		// before saving the data entry we need to serialize the role array into json string
		// $this->assets = Pmp::getSqlJson($this->assets);
		$this->data = Pmp::getSqlJson($this->data);

        return parent::beforeSave();
	}

	public function afterFind() {
		// $this->assets = Pmp::setSqlJson($this->assets);
		$this->data = Pmp::setSqlJson($this->data);

		return parent::afterFind();
	}

	/**
	 * convert the data of the user policies according to the data format 
	 * defined for IIoT usage. 
	 * @return array with the user policies as defined in the standard data format
	 */
	static public function generateUserPolicies() : array {
		$users = User::model()->findAll();
		// in the following we compile and format the userPolies structure
		$data = [];
		foreach ($users as $user) {
			if (count($user->policies) > 0) {
				$line = ['user' => $user->email, 'policy' => []];
				foreach ($user->policies as $policy) {
					// if we want to receive in JSON "asssets": {}, we must set 'assets' => new StdClass where if $policies->assets is empty
					if (count(json_decode($policy->assets, true)) > 0)
						$assets = json_decode($policy->assets, true);
					else
						$assets = new StdClass;	// this empty class will generate "{}" on json_encode rather than "[]" 
					$line['policy'][] = [
						'assets' => $assets, // json_decode($policy->assets, true),		
						'data' => $policy->data,
					];
				}
				$data[] = $line;
			}
		}
		// add the user "d9147423-530c-49f5-b0cb-676b6c08681d" for azure direct 
		// assess. As the username is NOT an email adress, it cannot be saved in the database
		// this hard-coded is acceptable as long as we need exectly one such non-conforment user
		$data[] = ["user" => "d9147423-530c-49f5-b0cb-676b6c08681d", "policy" => [[
			'assets' => new StdClass, // [ 'plant_id' => ['31'] ],
			"data" => ["*"],
		]]];
		return $data;		
	}
}
