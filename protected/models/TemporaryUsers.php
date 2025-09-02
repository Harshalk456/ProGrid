<?php

/**
 * This is the model class for table "temporary_users".
 *
 * The followings are the available columns in table 'temporary_users':
 * @property integer $temporary_user_id
 * @property string $username
 * @property string $token
 * @property string $role
 * @property integer $accessed
 * @property string $expiration_date
 * @property string $settings
 * @property string $created_at
 */
class TemporaryUsers extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'temporary_users';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('username, token, role, expiration_date, accessed, settings', 'required'),
			array('accessed', 'numerical', 'integerOnly' => true),
		);
	}

	/**
	 * Returns the static model of the specified AR class.
	 *
	 * @param string $className active record class name
	 * 
	 * @return TemporaryUsers the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * Get the id for the last entry in the 'temporary_users' table
	 *
	 * @return integer
	 */
	public function getLastUserId(): int
	{
		$id = 0;

		if ($this->exists()) {
			$lastEntry = $this->find(array('select' => 'temporary_user_id', 'order' => 'temporary_user_id DESC', 'limit' => 1));
			$id = $lastEntry->temporary_user_id;
		}

		return $id;
	}
}
