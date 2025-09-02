<?php

/**
 * This is the model class for table "user".
 *
 * The followings are the available columns in table 'user':
 * @property integer $id
 * @property string $username
 * @property string $password
 * @property string $email
 * @property array $role (array of role string)
 * @property string $settings
 */
class User extends CActiveRecord
{
	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'user';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		// NOTE: you should only define rules for those attributes that
		// will receive user inputs.
		return array(
			array('username, password, email, role', 'required'),
			array('username, password, email', 'length', 'max' => 128),
			array('settings', 'length', 'max' => 1024),
			array('username, email', 'unique', 'on' => 'insert', 'message' => 'This user or email already exists!'),
			array('email','email'),
			// The following rule is used by search().
			// @todo Please remove those attributes that should not be searched.
			array('id, username, password, email, role, settings', 'safe', 'on' => 'search'),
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
            'policies' => array(self::HAS_MANY, 'UserPolicies', 'user_id'),
		);
	}

	/**
	 * @return array customized attribute labels (name => label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'username' => 'Username',
			'password' => 'Password',
			'email' => 'Email',
			'role' => 'Role',
			'roleJson' => 'Role',
			'settings' => 'Settings',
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

		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('username',$this->username,true);
		$criteria->compare('password',$this->password,true);
		$criteria->compare('email',$this->email,true);
		$criteria->compare('role',$this->role,true);
		$criteria->compare('settings',$this->settings,true);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * Please note that you should have this exact method in all your CActiveRecord descendants!
	 * @param string $className active record class name.
	 * @return User the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

	/**
	 * Provide the virtual data member Name that is computed from the email adress
	 * by stripping domain name and remove dots "."
	 */
	public function getLongname() : string
	{
		$str = $this->email;
		if ($str == "" || $str == null)
			return "";
		$pieces = explode("@", $str);
		if (count($pieces)==0)
			return "N/A";
		$str = $pieces[0];
		$str = preg_replace('/[.]/', ' ', $str); // Removes dots
		$str = ucwords($str);	// capitalize first letter per word
		return $str;
	}


	// the setter and getter functions for the attribute "settings" must be symmetric as this
	// functions defines the encoding how the arary is stored in the database. we try with 
	// JSON array encoding; it sees straight forward and save to use.
	public function setSettings($values)
	{
		$this->settings = json_encode($values);
		if (!$this->save())
			Yii::log('User::setSettings: Failure while saving settings');
	}

	public function getSettings()
	{
		return json_decode($this->settings, true); // true flags uses conversion to associative arrays
	}

	// helper function to receive the current user from the respective yii user name
	public static function getUser()
    {
        $record = User::model()->findByAttributes(array('username' => Yii::app()->user->name));
		if ($record === null)
            return 0;
        else
            return $record;
	}

	/** 
	 * for displaying roles and saving it into the database, the array is
	 * encoded into a string object
	 */
	public function getRoleJson()
	{
		if (is_array($this->role))
			return json_encode($this->role);
		else if (is_string($this->role))	
			return $this->role;
		else 
			return "[]";
	}

	/**
     * Method used to validate certain fields before save
     *
     * @return void
     */
    public function beforeSave()
    {
		// before saving the data entry we need to serialize the role array into json string
		$this->role = $this->getRoleJson(); 

        return parent::beforeSave();
	}
	
	public function afterFind() {
		if (is_string($this->role)) {
			// handle single roles without json encoding (legacy settings)
			if (substr($this->role,0,1) != '[') {
				$this->role = [ $this->role ];
			}
			else 
				$this->role = json_decode($this->role);
		}
		// no role is possible but must be represented with an empty array
		if ($this->role == null)
			$this->role = [];

		return parent::afterFind();
	}

	// return for the current user the value of the setting $key or an empty string if this parameter
	// does not exist. getSettings is a read-only function that does not alter the database
	// If the requested key does not exist, the functions returns the value of $default instead wehere
	// the returned value defaults to an empty string.
	static function getSetting($key, $default="")
	{
		// get the key value storage
		$settings = User::getUser()->getSettings();
		// check if settings is nonempty and if the requested key exists
		if (isset($settings) && array_key_exists($key, $settings))
			return $settings[$key];
		else
			return $default;
	}


	// write for the current user the data in $value into the settings parameters and store it under 
	// $key. Old values will be overwritten
	static function setSetting($key, $value)
	{
		// get the key value storage
		$settings = User::getUser()->getSettings();
		// change the setting in the key-value array
		$settings[$key] = $value;
		// write the result into the data
		CARP::getUser()->setSettings($settings);
	}

	// return the array with the homeplants or an empty array if no such entry can be found
	// in the user settings.  
	static public function getHomeplant()
	{
		// test for ownership, i.e. is the plant
		$settings = json_decode(Yii::app()->user->settings, true);
		if (!isset($settings['rbac']))
			return [];
		$rbac = $settings['rbac'];
		if (!isset($rbac['homeplant']))
			return [];
		$plants = $rbac['homeplant'];
		return $plants;
	}
}
