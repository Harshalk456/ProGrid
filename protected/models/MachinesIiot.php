<?php

/**
 * This is the model class for table "machines_iiot".
 *
 * The followings are the available columns in table 'machines_iiot':
 * @property integer $machines_iiot_id
 * @property integer $machines_id
 * @property string $department
 * @property string $building
 * @property string $iiotDeviceId
 * @property string $displayName
 * @property string $iiotConnectivityType
 * @property string $iiotTopic
 * @property integer $iiotVirtualDevice
 * @property string $iiotMAC
 * @property string $iiotIp
 * @property string $iiotVlan
 * @property integer $iiotIsConnected
 * @property integer $iiotIsAvailable
 * @property integer $iiotIsIpReserved
 * @property integer $updated
 *
 * The followings are the available model relations:
 * @property Machines $machines
 */
class MachinesIiot extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'machines_iiot';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('machines_id, displayName', 'required'),
			array('machines_id, iiotVirtualDevice, iiotIsConnected, iiotIsAvailable, iiotIsIpReserved, updated', 'numerical', 'integerOnly'=>true),
			array('department, building, iiotDeviceId, iiotConnectivityType, iiotTopic, iiotMAC, iiotIp, iiotVlan', 'safe'),
			array('iiotMAC',
				'match',
				'pattern' => '/^[a-fA-F0-9:]+$/',
				'message' => 'The iiotMAC adress must only contain hex values and : ',
			),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('machines_iiot_id, machines_id, department, building, iiotDeviceId, displayName, iiotConnectivityType, iiotTopic, iiotVirtualDevice, iiotMAC, iiotIp, iiotVlan, iiotIsConnected, iiotIsAvailable, iiotIsIpReserved, updated', 'safe', 'on'=>'search'),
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
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'machines_iiot_id' => 'Machines IIoT',
			'machines_id' => 'Machines',
			'department' => 'Department',
			'building' => 'Building',
			'iiotDeviceId' => 'IIoT Device ID',
			'displayName' => 'Display Name',
			'iiotConnectivityType' => 'IIoT Connectivity Type',
			'iiotTopic' => 'IIoT Topic',
			'iiotVirtualDevice' => 'IIoT Virtual Device',
			'iiotMAC' => 'IIoT MAC',
			'iiotIp' => 'IIoT IP',
			'iiotVlan' => 'IIoT VLAN',
			'iiotIsConnected' => 'IIoT Is Connected',
			'iiotIsAvailable' => 'IIoT Is Available',
			'iiotIsIpReserved' => 'IIoT Is IP Reserved',
			'updated' => 'Updated on',
		);
	}

	public static function getTopicTypes() : array {
		return [
			'MDA',
			'Energy',
			'Welding',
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

		$criteria->compare('machines_iiot_id',$this->machines_iiot_id);
		$criteria->compare('machines_id',$this->machines_id);
		$criteria->compare('department',$this->department,true);
		$criteria->compare('building',$this->building,true);
		$criteria->compare('iiotDeviceId',$this->iiotDeviceId,true);
		$criteria->compare('displayName',$this->displayName,true);
		$criteria->compare('iiotConnectivityType',$this->iiotConnectivityType,true);
		$criteria->compare('iiotTopic',$this->iiotTopic,true);
		$criteria->compare('iiotVirtualDevice',$this->iiotVirtualDevice);
		$criteria->compare('iiotMAC',$this->iiotMAC,true);
		$criteria->compare('iiotIp',$this->iiotIp,true);
		$criteria->compare('iiotVlan',$this->iiotVlan,true);
		$criteria->compare('iiotIsConnected',$this->iiotIsConnected);
		$criteria->compare('iiotIsAvailable',$this->iiotIsAvailable);
		$criteria->compare('iiotIsIpReserved',$this->iiotIsIpReserved);
		$criteria->compare('updated',$this->updated);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return MachinesIiot the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * Saving role value as a json_encoded string
	 *
	 * @return void
	 */
	public function beforeSave()
    {
		$this->updated = time();

        return parent::beforeSave();
	}
}
